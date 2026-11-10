#!/usr/bin/env node
/**
 * Glowply colour checker, DRAFT.
 *
 * For every palette of every template colour file given, it derives all tokens
 * in every section scheme (through colors-engine.js, the same engine Store Setup
 * would load), checks the contrast pairs and the file format, and writes:
 *   out/<template>.css     the CSS a store with that palette gets (one block per palette)
 *   out/preview.html       every palette x scheme rendered with Arabic sample content
 *
 *   node check-colors.mjs template-colors.example.json [more.json ...] [--out dir]
 *   node check-colors.mjs my-template.json --seed seed.json
 *
 * --seed writes what the Glowply setup tool stores on a template's authoring
 * site: the colour file plus its first palette's computed Variable values and
 * section-scheme CSS. The setup tool runs in PHP and can't run the engine, so
 * the engine's output travels with it. So do the five scheme class names and
 * the global-settings links (breakdance.globalSettings as {var-<cssName>}, plus
 * globalSettingsLiterals), so the tool needs no copy of glowply-colors.json.
 * Only for one passing template file.
 *
 * Exits 1 when any palette fails a check or a file breaks the format rules.
 */
import { readFileSync, writeFileSync, mkdirSync } from 'node:fs';
import { createRequire } from 'node:module';
import { dirname, join, resolve, sep } from 'node:path';
import { fileURLToPath } from 'node:url';

const HERE = dirname(fileURLToPath(import.meta.url));
const CORE = JSON.parse(readFileSync(join(HERE, 'glowply-colors.json'), 'utf8'));
const GlowplyColors = createRequire(import.meta.url)('./colors-engine.js');
const engine = GlowplyColors.create(CORE);

/* ---------------------------------------------------------------------------
 * Format rules: the engine's (shared with the import and Store Setup), plus
 * where a test file may live, which only the checker knows.
 * ------------------------------------------------------------------------ */

function validateTemplate(tpl, file) {
    const underFixtures = resolve(file).split(sep).includes('fixtures');
    const problems = engine.validate(tpl, { fixture: tpl?.fixture === true && underFixtures });
    if (tpl?.fixture && !underFixtures) problems.unshift('"fixture" is only allowed for files under fixtures/');
    return problems;
}

/* ---------------------------------------------------------------------------
 * Preview page.
 * ------------------------------------------------------------------------ */

const esc = s => String(s).replace(/[&<>"]/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));

function sampleSection(schemeName, extras) {
    const def = CORE.schemes[schemeName];
    const thread = 'thread' in extras ? '<div class="thread"></div>' : '';
    const chip = 'chip' in extras ? '<span class="chip">مفارش</span><span class="chip">مخدات</span>' : '';
    const media = schemeName === 'media' ? '<div class="photo"></div><div class="scrim"></div>' : '';
    // No cards, fields or notices on photos (see the media scheme in glowply-colors.json).
    const extrasBlock = schemeName === 'media' ? '' : `
    <div class="card">
      <span class="badge">خصم 20%</span>
      <strong>مفرش كتان</strong>
      <span class="stars" aria-label="4 من 5">★★★★☆</span>
      <span><s class="muted">450 ج.م</s> <b class="sale">360 ج.م</b></span>
      <input placeholder="رقم الموبايل">
    </div>
    <div class="note ok">اتضاف للسلة</div>
    <div class="note bad">رقم الموبايل مش صحيح</div>`;
    return `
<section class="sample ${def.class}">${media}
  <div class="inner">
    <p class="eyebrow">${esc(def.label.ar)} · ${esc(def.label.en)}</p>
    <h3>خامات طبيعية لبيتك</h3>${thread}
    <p>قماش ناعم وألوان هادية تناسب كل ركن في بيتك. <a href="#">شوف كل المنتجات</a></p>
    <p class="muted">تفاصيل المقاسات في صفحة المنتج</p>
    <div class="row"><button class="primary">اشتري دلوقتي</button><button class="outline">تفاصيل أكتر</button></div>
    ${chip ? `<div class="row">${chip}</div>` : ''}${extrasBlock}
  </div>
</section>`;
}

const PREVIEW_CSS = `
* { box-sizing: border-box; }
body { margin: 0; font: 15px/1.6 "Segoe UI", Tahoma, system-ui, sans-serif; background: #ECECEC; color: #1A1A1A; }
header.top { padding: 16px; }
h1 { font-size: 20px; margin: 0 0 4px; }
h2 { font-size: 17px; margin: 0; }
.palette { margin: 16px; padding: 16px; background: #FFFFFF; border-radius: 12px; }
.inputs { display: flex; flex-wrap: wrap; gap: 8px; margin: 8px 0 12px; }
.sw { display: flex; align-items: center; gap: 6px; font-size: 12px; direction: ltr; }
.sw i { width: 20px; height: 20px; border-radius: 4px; border: 1px solid #0002; display: inline-block; }
.grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 12px; }
.sample { position: relative; border-radius: 10px; overflow: hidden; }
.sample .inner { position: relative; padding: 16px; display: grid; gap: 8px; }
.sample h3 { margin: 0; font-size: 20px; color: var(--store-text); }
.sample p { margin: 0; }
.eyebrow { color: var(--store-brand-text); font-size: 12px; font-weight: 700; }
.muted { color: var(--store-text-muted); }
.sample a { color: var(--store-link); text-decoration: underline; }
.row { display: flex; flex-wrap: wrap; gap: 8px; }
button { font: inherit; padding: 8px 14px; border-radius: 8px; cursor: pointer; }
button.primary { background: var(--store-button); color: var(--store-on-button); border: 1px solid var(--store-button); }
button.primary:hover { background: var(--store-button-hover); }
button.outline { background: transparent; color: var(--store-text); border: 1px solid var(--store-border-strong); }
button:focus-visible, input:focus-visible { outline: 3px solid var(--store-focus); outline-offset: 2px; }
.card { background: var(--store-surface); border: 1px solid var(--store-border); border-radius: 8px; padding: 10px; display: grid; gap: 6px; box-shadow: 0 4px 16px var(--store-shadow); }
.badge { justify-self: start; background: var(--store-accent); color: var(--store-on-accent); font-size: 12px; padding: 2px 8px; border-radius: 99px; }
.sale { color: var(--store-sale); }
.stars { color: var(--store-rating); letter-spacing: 2px; }
input { font: inherit; padding: 6px 10px; border-radius: 6px; border: 1px solid var(--store-border-strong); background: var(--store-surface); color: var(--store-text); }
input::placeholder { color: var(--store-text-muted); }
.note { padding: 6px 10px; border-radius: 6px; font-size: 13px; }
.note.ok { background: var(--store-success-soft); color: var(--store-success); }
.note.bad { background: var(--store-error-soft); color: var(--store-error); }
.thread { height: 2px; width: 56px; background: var(--store-x-thread); }
.chip { background: var(--store-x-chip); color: var(--store-text); padding: 2px 10px; border-radius: 99px; font-size: 13px; }
.photo { position: absolute; inset: 0; background: linear-gradient(135deg, #FFFFFF, #E9DCC6 55%, #B9C6D3); }
.scrim { position: absolute; inset: 0; background: var(--store-scrim); }
table { border-collapse: collapse; font-size: 12px; margin-top: 12px; direction: ltr; }
td, th { padding: 2px 8px; text-align: left; border-bottom: 1px solid #EEE; }
.fail { color: #B00020; font-weight: 700; } .warn { color: #8A5A00; }
`;

function previewHtml(blocks) {
    return `<!doctype html>
<html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Glowply colours preview</title><style>${PREVIEW_CSS}${blocks.map(b => b.css).join('\n')}</style></head>
<body><header class="top"><h1>معاينة ألوان glowply (مسودة)</h1>
<p>كل باليتة × كل شكل للقسم. الألوان محسوبة من glowply-colors.json.</p></header>
${blocks.map(b => b.html).join('\n')}
</body></html>`;
}

/* ---------------------------------------------------------------------------
 * Main.
 * ------------------------------------------------------------------------ */

const args = process.argv.slice(2);
const outIdx = args.indexOf('--out');
const outDir = resolve(outIdx >= 0 ? args.splice(outIdx, 2)[1] : join(HERE, 'out'));
const seedIdx = args.indexOf('--seed');
const seedPath = seedIdx >= 0 ? resolve(args.splice(seedIdx, 2)[1] ?? '') : null;
const files = args.length ? args : [join(HERE, 'template-colors.example.json')];
mkdirSync(outDir, { recursive: true });

let failed = false;
const blocks = [];

for (const file of files) {
    let tpl;
    try {
        tpl = JSON.parse(readFileSync(resolve(file), 'utf8'));
    } catch (e) {
        console.log(`\n${file}\n  FORMAT  cannot read: ${e.message}`);
        failed = true;
        continue;
    }
    const extras = tpl.extras ?? {};
    console.log(`\n${tpl.template} (${file})`);
    const problems = validateTemplate(tpl, file);
    for (const p of problems) console.log(`  FORMAT  ${p}`);
    if (problems.length) failed = true;
    if (!Array.isArray(tpl.palettes)) continue;
    // File and class names stay safe even when the id itself broke the format rules.
    const safeId = String(tpl.template ?? 'template').toLowerCase().replace(/[^a-z0-9-]+/g, '-');

    let css = '';
    for (const p of tpl.palettes) {
        const pid = String(p?.id ?? '?');
        let schemes, notes, results;
        try {
            ({ schemes, notes } = engine.derive(p.inputs, extras, p.pins));
            results = engine.check(schemes, extras, { tone: tpl.tone });
        } catch (e) {
            console.log(`  ${pid.padEnd(10)} FAIL  ${e.message}`);
            failed = true;
            continue;
        }
        const fails = results.filter(r => r.status === 'fail');
        const warns = results.filter(r => r.status === 'warn');
        if (fails.length) failed = true;
        console.log(`  ${pid.padEnd(10)} ${fails.length ? 'FAIL' : 'ok  '}  ${results.length - fails.length - warns.length} pass, ${warns.length} warn, ${fails.length} fail`);
        for (const r of [...fails, ...warns])
            console.log(`      ${r.status.padEnd(4)} ${r.scheme.padEnd(9)} ${r.fg} on ${r.bg}: ${r.metric === "deltaE" ? "colour difference " + r.ratio.toFixed(1) : r.ratio.toFixed(2) + " (min " + r.min + ")"}`);
        // Only the default scheme's nudges are news: inside the other schemes moving colours is the point.
        for (const n of notes.filter(n => n.scheme === 'default')) console.log(`      note default   ${n.token}: ${n.text}`);
        // The background row Store Setup would offer a merchant who starts from this palette.
        const backgrounds = engine.backgroundSwatches(tpl, p.inputs.brand);
        console.log(`      backgrounds    ${backgrounds.map(s => `${s.value} ${s.label.en}`).join(' | ')}`);

        const scope = `.pal-${safeId}-${pid.replace(/[^a-z0-9-]+/gi, '-')}`;
        css += `/* ${tpl.template} / ${pid} */\n${engine.css(schemes, extras)}\n`;
        const swatches = Object.entries(p.inputs).map(([k, v]) => `<span class="sw"><i style="background:${v}"></i>${k} ${v}</span>`).join('');
        const bgRow = backgrounds.map(s => `<span class="sw"><i style="background:${s.value}"></i>${esc(s.label.ar)} ${s.value}</span>`).join('');
        const rows = [...fails, ...warns].map(r => `<tr class="${r.status}"><td>${r.status}</td><td>${r.scheme}</td><td>${r.fg} on ${r.bg}</td><td>${r.metric === 'deltaE' ? 'difference ' + r.ratio.toFixed(1) : r.ratio.toFixed(2)}</td><td>${r.metric === 'deltaE' ? '' : 'min ' + r.min}</td></tr>`).join('');
        blocks.push({
            css: engine.css(schemes, extras, { scope }),
            html: `<div class="palette ${scope.slice(1)}"><h2>${esc(tpl.template)} · ${esc(p.name?.ar ?? pid)} (${esc(p.name?.en ?? pid)})</h2>
<div class="inputs">${swatches}</div>
<div class="inputs"><b>اختيارات الخلفية:</b>${bgRow}</div>
<div class="grid">${Object.keys(CORE.schemes).map(s => sampleSection(s, extras)).join('')}</div>
<table><tr><th colspan="5">${results.length - fails.length - warns.length} checks pass${rows ? '; below: the rest' : ''}</th></tr>${rows}</table></div>`,
        });
    }
    writeFileSync(join(outDir, `${safeId}.css`), css);
}

writeFileSync(join(outDir, 'preview.html'), previewHtml(blocks));
console.log(`\nWrote ${join(outDir, 'preview.html')}`);

if (seedPath) {
    const tpl = files.length === 1 ? JSON.parse(readFileSync(resolve(files[0]), 'utf8')) : null;
    const refuse = !tpl ? 'give exactly one template file'
        : failed ? 'fix the failures above first'
        : tpl.fixture ? 'test fixtures are not templates'
        : null;
    if (refuse) {
        console.log(`Seed not written: ${refuse}.`);
        failed = true;
    } else {
        const first = tpl.palettes[0];
        const { schemes } = engine.derive(first.inputs, tpl.extras ?? {}, first.pins);
        const globalSettings = {};
        for (const [path, token] of Object.entries(CORE.breakdance.globalSettings)) {
            globalSettings[path] = `{var-${CORE.tokens[token].cssName}}`;
        }
        Object.assign(globalSettings, CORE.breakdance.globalSettingsLiterals ?? {});
        writeFileSync(seedPath, JSON.stringify({
            format: CORE.setupTool.seedFormat,
            coreVersion: CORE.version,
            file: tpl,
            palette: first.id,
            variables: engine.variables(schemes, tpl.extras ?? {}),
            schemeCss: engine.css(schemes, tpl.extras ?? {}, { variables: false }),
            selectors: Object.values(CORE.schemes).map(s => s.class),
            globalSettings,
        }, null, 2));
        console.log(`Wrote the seed for ${tpl.template} / ${first.id}: ${seedPath}`);
    }
}
process.exit(failed ? 1 : 0);
