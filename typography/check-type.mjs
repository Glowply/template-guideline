#!/usr/bin/env node
/**
 * Glowply type checker, DRAFT.
 *
 * Checks the font catalog itself, then each template type file given: the format
 * rules, the minimum sizes and line-heights, and what Store Setup would write for
 * the template's own fonts and for every shared pair. Writes:
 *   out/<template>-type.html   the template's fonts and every pair, phone and desktop, in Arabic
 *
 *   node check-type.mjs template-type.example.json [more.json ...] [--out dir]
 *   node check-type.mjs my-template.json --seed seed.json
 *   node check-type.mjs --lint page.html [more.html|.css ...]
 *
 * --seed writes what the Glowply setup tool (glowply/seed-template-type) stores on a
 * template's authoring site: every type Variable with its value, plus the global
 * settings it links. Only for one passing template file.
 * --lint checks the HTML/CSS a template sends to html-to-page against the template rules.
 *
 * Exits 1 when the catalog, a template file or a linted file fails.
 */
import { readFileSync, writeFileSync, mkdirSync } from 'node:fs';
import { createRequire } from 'node:module';
import { dirname, join, resolve, basename } from 'node:path';
import { fileURLToPath } from 'node:url';

const HERE = dirname(fileURLToPath(import.meta.url));
const CORE = JSON.parse(readFileSync(join(HERE, 'glowply-type.json'), 'utf8'));
const GlowplyType = createRequire(import.meta.url)('./type-engine.js');
const engine = GlowplyType.create(CORE);

const args = process.argv.slice(2);
const flag = name => { const i = args.indexOf(name); return i >= 0 ? args.splice(i, 2)[1] : null; };
const outDir = resolve(flag('--out') || join(HERE, 'out'));
const seedPath = flag('--seed');
const lintAt = args.indexOf('--lint');
const lintFiles = lintAt >= 0 ? args.splice(lintAt).slice(1) : [];
const files = args;

let failed = false;
const tag = { pass: '  ok  ', warn: ' WARN ', fail: ' FAIL ' };
const say = (level, text) => { if (level === 'fail') failed = true; console.log(tag[level] + text); };

/* ---------------------------------------------------------------------------
 * The catalog: every font and pair must be usable by the engine.
 * ------------------------------------------------------------------------ */

function checkCatalog() {
    const problems = [];
    for (const [slug, f] of Object.entries(CORE.fonts)) {
        const where = `${slug} (${f.family})`;
        if (slug !== 'gfont-' + f.family.toLowerCase().replace(/[^a-z0-9]/g, '')) problems.push(`${where}: slug is not Breakdance's gfont- form`);
        if (!f.roles.length || f.roles.some(r => !CORE.roles[r])) problems.push(`${where}: unknown role`);
        if (f.roles.includes('body') && !(f.weights.includes(400) && f.weights.some(w => w > 400))) problems.push(`${where}: a body font needs 400 and a bolder weight`);
        if (!(f.sizeFactor >= 0.7 && f.sizeFactor <= 1.4)) problems.push(`${where}: sizeFactor ${f.sizeFactor} out of 0.7-1.4`);
        if (!(f.leading.body >= 1.6 && f.leading.tight >= 1.3)) problems.push(`${where}: leading below the 1.6 / 1.3 floors`);
        for (const w of f.weights) if (!f.kb[w] || !f.googleKb?.[w]) problems.push(`${where}: no file size for weight ${w}`);
        if (f.roles.includes('body') && f.harakat !== 'ok') problems.push(`${where}: a font that detaches harakat can't be a body font`);
    }
    for (const p of CORE.pairs) {
        if (!engine.font(p.heading)?.roles.includes('heading')) problems.push(`pair ${p.id}: ${p.heading} can't be a heading font`);
        if (!engine.font(p.body)?.roles.includes('body')) problems.push(`pair ${p.id}: ${p.body} can't be a body font`);
    }
    console.log(`\nCatalog: ${Object.keys(CORE.fonts).length} fonts (${engine.fontsFor('body').length} body-capable), ${CORE.pairs.length} pairs`);
    if (problems.length) problems.forEach(p => say('fail', p));
    else say('pass', 'every font and pair is complete');
}

/* ---------------------------------------------------------------------------
 * A template type file.
 * ------------------------------------------------------------------------ */

const BPS = ['phone', 'tablet', 'desktop'];
const fam = slug => engine.font(slug)?.family || slug;

function pageKb(values) {
    // Arabic + Latin files Breakdance's Google link sends for the weights one page can use:
    // body 400 + strong, heading weight. A variable font is one file, counted once.
    const faces = new Set([`${values['store-font-body']}|400`, `${values['store-font-body']}|${values['store-font-body-strong']}`, `${values['store-font-heading']}|${values['store-font-heading-weight']}`]
        .map(face => { const [s, w] = face.split('|'); return CORE.fonts[s].googleVariable ? `${s}|${CORE.fonts[s].weights[0]}` : face; }));
    let kb = 0;
    for (const face of faces) { const [s, w] = face.split('|'); const k = CORE.fonts[s].googleKb[w]; kb += k.arabic + k.latin; }
    return Math.round(kb);
}

function checkTemplate(file) {
    let tpl;
    try { tpl = JSON.parse(readFileSync(file, 'utf8')); }
    catch (e) { say('fail', `${file}: not readable JSON (${e.message})`); return null; }
    const id = typeof tpl?.template === 'string' ? tpl.template : basename(file);
    console.log(`\nTemplate "${id}" (${file})`);
    const problems = engine.validate(tpl);
    if (problems.length) { problems.forEach(p => say('fail', p)); return null; }
    console.log(`  fonts: heading ${fam(tpl.fonts.heading)} ${tpl.weights.heading}, text ${fam(tpl.fonts.body)} (strong ${tpl.weights.bodyStrong})`);

    const { results, switches } = engine.check(tpl);
    results.forEach(r => say(r.level, r.text));

    console.log('\n  Sizes (CSS px, then looks-like px in brackets), template fonts:');
    const v0 = switches[0].values;
    for (const bp of BPS) {
        const z = engine.sizes(tpl, v0, bp);
        console.log(`    ${bp.padEnd(8)}` + Object.entries(z).map(([k, s]) => `${k.replace('store-', '')} ${s.css}${s.css !== s.looks ? ` (${s.looks})` : ''}`).join(', '));
    }

    console.log('\n  What Store Setup writes (factor h/b, leading body/ui/heading, weight h/strong, page KB):');
    for (const s of switches) {
        const v = s.values;
        console.log(`    ${s.label.padEnd(18)} ${fam(v['store-font-heading'])} / ${fam(v['store-font-body'])}`.padEnd(68) +
            `${v['store-font-heading-scale']}/${v['store-font-body-scale']}  ${v['store-leading-body']}/${v['store-leading-ui']}/${v['store-leading-heading']}  ${v['store-font-heading-weight']}/${v['store-font-body-strong']}  ${pageKb(v)} KB`);
    }
    return { tpl, switches };
}

/* ---------------------------------------------------------------------------
 * Preview page: each switch, phone and desktop, sizes resolved to px.
 * ------------------------------------------------------------------------ */

const esc = s => String(s).replace(/[&<>"]/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));

function previewBlock(tpl, label, v, bp) {
    const z = engine.sizes(tpl, v, bp);
    // Single quotes: these go inside style="…" attributes.
    const H = engine.stack(v['store-font-heading']).replaceAll('"', "'"), B = engine.stack(v['store-font-body']).replaceAll('"', "'");
    const t = (id, role, weight, lead) => `font-family:${role === 'h' ? H : B};font-size:${z[id].css}px;font-weight:${weight};line-height:${lead}`;
    const hw = v['store-font-heading-weight'], sw = v['store-font-body-strong'];
    const lb = v['store-leading-body'], lu = v['store-leading-ui'], lh = v['store-leading-heading'];
    return `<div class="col ${bp}">
  <div class="tag">${esc(label)} · ${bp}</div>
  <div style="${t('store-title-xl', 'h', hw, lh)}">تشكيلة الموسم الجديدة</div>
  <p style="${t('store-text-lg', 'b', 400, lb)}">قطن مصري ناعم بألوان هادية، وتصميم بسيط يليق بأي أوضة نوم.</p>
  <div style="${t('store-title-lg', 'h', hw, lh)}">وصل حديثاً</div>
  <div class="card">
    <span class="badge" style="${t('store-text-sm', 'b', sw, lu)}">خصم 25%</span>
    <div style="${t('store-text-base', 'b', 400, lu)}">طقم مفرش كتان مع 2 كيس مخدة</div>
    <div style="${t('store-text-base', 'b', sw, lu)}">1,250 ج.م <s style="${t('store-text-sm', 'b', 400, lu)}">1,650 ج.م</s></div>
    <button style="${t('store-text-base', 'b', sw, lu)}">أضف للسلة</button>
  </div>
  <div style="${t('store-title-sm', 'h', hw, lh)}">بيانات التوصيل</div>
  <label style="${t('store-text-sm', 'b', sw, lu)}">رقم الموبايل</label>
  <input style="${t('store-text-field', 'b', 400, lu)}" value="01012345678">
  <p style="${t('store-text-base', 'b', 400, lb)}">مقاس الطقم 240 في 260 سم ووزنه 1,800 جرام، وفيه كيسين مخدة. القماش خفيف جداً وسهل تنسّقه مع أي ديكور.</p>
</div>`;
}

function writePreview(tpl, switches) {
    const families = Object.values(CORE.fonts).map(f => `family=${f.family.replace(/ /g, '+')}:wght@${f.weights.join(';')}`).join('&');
    const rows = switches.map(s => {
        const v = s.values;
        const label = `${s.label}: ${fam(v['store-font-heading'])} / ${fam(v['store-font-body'])}`;
        return `<section><h2 class="row">${esc(label)}</h2><div class="cols">${previewBlock(tpl, label, v, 'phone')}${previewBlock(tpl, label, v, 'desktop')}</div></section>`;
    }).join('\n');
    const html = `<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><title>${esc(tpl.template)} type</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?${families}&display=swap">
<style>
body{margin:0;padding:24px;background:#fff;color:#1d1d1f;font:14px/1.5 system-ui,sans-serif}
h1,.row{font:600 15px/1.4 system-ui,sans-serif;direction:ltr;text-align:left;margin:28px 0 8px}
.cols{display:flex;gap:24px;align-items:flex-start}
.col{border:1px solid #ddd;border-radius:8px;padding:16px;font-synthesis:none}
.col>*{margin:0 0 12px}.phone{width:358px}.desktop{flex:1}
.tag{font:12px system-ui,sans-serif;color:#777;direction:ltr;text-align:left}
.card{border:1px solid #eee;border-radius:8px;padding:12px;display:grid;gap:6px;max-width:260px}
.badge{justify-self:start;background:#E9D3A6;padding:2px 8px;border-radius:4px}
button{justify-self:stretch;background:#2E4A7D;color:#fff;border:0;border-radius:6px;padding:10px}
input{display:block;width:100%;box-sizing:border-box;padding:8px 10px;border:1px solid #999;border-radius:6px}
</style></head><body>
<h1>${esc(tpl.template)}: the template's fonts and every shared pair, as Store Setup would set them. Sizes are resolved for the phone (ratio ${tpl.scale.ratio.phone}) and desktop (ratio ${tpl.scale.ratio.desktop}) breakpoints.</h1>
${rows}
</body></html>`;
    mkdirSync(outDir, { recursive: true });
    const p = join(outDir, `${tpl.template}-type.html`);
    writeFileSync(p, html);
    console.log(`\n  Preview: ${p}`);
}

/* ---------------------------------------------------------------------------
 * Seed for the setup tool.
 * ------------------------------------------------------------------------ */

function seed(tpl, values) {
    const shaped = engine.variables(values, { all: true });
    const variables = {};
    for (const [id, value] of Object.entries(shaped)) variables[id] = { type: CORE.tokens[id].type, value };
    const gs = {};
    for (const [path, v] of Object.entries(CORE.breakdance.globalSettings.links)) gs[path] = v;
    gs[CORE.breakdance.globalSettings.baseSize] = { breakpoint_base: { number: tpl.scale.base, unit: 'px', style: tpl.scale.base + 'px' } };
    const r = CORE.breakdance.globalSettings.ratio;
    gs[r.path] = { [r.breakpoints.desktop]: tpl.scale.ratio.desktop, [r.breakpoints.tablet]: tpl.scale.ratio.tablet, [r.breakpoints.phone]: tpl.scale.ratio.phone };
    return { format: CORE.setupTool.seedFormat, coreVersion: CORE.version, file: tpl, variables, globalSettings: gs };
}

/* ---------------------------------------------------------------------------
 * Lint.
 * ------------------------------------------------------------------------ */

function lintFile(file) {
    let text;
    try { text = readFileSync(file, 'utf8'); } catch (e) { say('fail', `${file}: not readable (${e.message})`); return; }
    const found = engine.lint(text, { css: /\.css$/i.test(file) });
    console.log(`\nLint ${file}: ${found.filter(f => f.level === 'fail').length} fail, ${found.filter(f => f.level === 'warn').length} warn`);
    for (const f of found) say(f.level, `${f.selector}${f.prop ? ` { ${f.prop}: ${f.value} }` : ''}  ${f.message}`);
}

/* ---------------------------------------------------------------------------
 * Run.
 * ------------------------------------------------------------------------ */

checkCatalog();
const checked = files.map(f => checkTemplate(f)).filter(Boolean);
checked.forEach(c => writePreview(c.tpl, c.switches));
lintFiles.forEach(lintFile);

if (seedPath) {
    if (files.length !== 1 || checked.length !== 1 || failed) {
        say('fail', '--seed needs exactly one template file that passes');
    } else {
        const s = seed(checked[0].tpl, checked[0].switches[0].values);
        writeFileSync(resolve(seedPath), JSON.stringify(s, null, 2));
        console.log(`\nSeed: ${resolve(seedPath)} (${Object.keys(s.variables).length} Variables, ${Object.keys(s.globalSettings).length} global settings)`);
    }
}
if (!files.length && !lintFiles.length) console.log('\nUsage: node check-type.mjs template.json [--seed seed.json] [--out dir] [--lint page.html ...]');
console.log(failed ? '\nFAILED' : '\nAll checks passed');
process.exit(failed ? 1 : 0);
