#!/usr/bin/env node
/**
 * Build one demo of a theme on its own glowplylibrary.com subsite.
 *
 *   node tools/build-demo.js check-file <demo.json>        validate the demo file against its theme
 *   node tools/build-demo.js command <demo.json> <step>     print the WP-CLI command for a step
 *   node tools/build-demo.js setup <demo.json>              run Breakdance's one-time setup on the subsite
 *   node tools/build-demo.js check <demo.json>              read what the subsite exports to stores
 *   node tools/build-demo.js run <demo.json> [step …]       do the steps from this computer, over SSH
 *
 * `run` with no step does create, setup, data, layout, empty, check and feed, and stops at the first
 * step that fails. With steps it does only those (`run <demo> data layout`). Two more steps run only
 * when they are named: `thumb` takes the picker's picture of the home page and puts it on the feed
 * entry; `on` runs the whole page check (page-check.js) and switches the entry on only if it is clean;
 * `off` switches it off. The site and everything in it stay.
 * It needs the library's SSH login (user@host) in ~/.glowply/library-ssh.txt, and that computer's key.
 *
 * Steps, in order (run each printed command with the library's wp-cli tool):
 *   command create    create the subsite (main site)
 *   setup             trigger Breakdance's setup before anything else
 *   command data      settings, colours + fonts, photos, EGP, categories, products (tools/demo-data.php)
 *   command layout    home, header, footer, product, shop, cart pages (themes/<theme>/layout.php)
 *   command empty     empty states for the home page's product rows and category tiles (tools/empty-states.php)
 *   check             export list, palette, classes
 *   command feed      add the demo to the template feed, deactivated (main site)
 *
 * data, layout and empty print several commands: run them all, in order. Add --keep-code or
 * --code-from=<blog id> to send code that several demos share only once (see evalWith).
 *
 * A demo file holds content only; the layout lives in themes/<theme>/layout.php.
 * Paths are relative to ship-now/.
 */
const fs = require('fs');
const path = require('path');
const zlib = require('zlib');

const LIBRARY = 'https://glowplylibrary.com';
const ROOT = path.resolve(__dirname, '..');
const ROLES = ['text', 'button', 'footer', 'accent', 'surface'];
const LABELS = { text: 'Text', button: 'Button', footer: 'Footer', accent: 'Accent', surface: 'Surface' };

function load(demoPath) {
  const demo = JSON.parse(fs.readFileSync(demoPath, 'utf8'));
  const themeDir = path.join(ROOT, 'themes', demo.theme || '');
  const theme = JSON.parse(fs.readFileSync(path.join(themeDir, 'theme.json'), 'utf8'));
  return { demo, theme, themeDir, url: `${LIBRARY}/${demo.slug}/` };
}

/** Every demo file but this one and those it shares its photos with on purpose (`same_photos_as`, in either file). */
function otherDemos(demo) {
  const themes = path.join(ROOT, 'themes');
  return fs.readdirSync(themes).map((t) => path.join(themes, t, 'demos')).filter((d) => fs.existsSync(d))
    .flatMap((d) => fs.readdirSync(d).filter((f) => f.endsWith('.json')).map((f) => JSON.parse(fs.readFileSync(path.join(d, f), 'utf8'))))
    .filter((o) => o.slug !== demo.slug && !(demo.same_photos_as || []).includes(o.slug) && !(o.same_photos_as || []).includes(demo.slug));
}

/** HSL lightness in %, the measure BUILD-PROMPT's colour rules use. */
function lightness(hex) {
  const n = [1, 3, 5].map((i) => parseInt(hex.slice(i, i + 2), 16) / 255);
  return ((Math.max(...n) + Math.min(...n)) / 2) * 100;
}
const RULES = {
  text: [(l) => l < 25, 'dark (under 25%)'],
  button: [(l) => l <= 80, 'lightness 80% or less'],
  footer: [(l) => l < 25, 'dark (under 25%)'],
  accent: [(l) => l > 60, 'lightness above 60%'],
  surface: [(l) => l >= 82 && l <= 95, 'lightness 82-95%'],
};

function problems({ demo, theme }) {
  const p = [];
  if (!/^[a-z0-9-]+$/.test(demo.slug || '')) p.push('slug: lowercase letters, digits and dashes only');
  if (!(demo.slug || '').startsWith(`${demo.theme}-`)) p.push(`slug must start with "${demo.theme}-" (Breakdance takes the class prefix from it)`);
  if (!demo.title) p.push('title: the English site title');
  if (!demo.picker || !demo.picker.name) p.push('picker.name: the Arabic name stores see');

  const pal = demo.palettes || [];
  if (pal.length < 3 || pal.length > 5) p.push('palettes: the original plus 2-4 alternatives');
  pal.forEach((set, i) => {
    if (i > 0 && !/^[^/]+ \/ .*\p{Script=Arabic}/u.test(set.name || '')) p.push(`palettes[${i}].name: "English / عربي"`);
    for (const r of ROLES) {
      const v = set[r];
      if (!/^#[0-9A-Fa-f]{6}$/.test(v || '')) { p.push(`palettes[${i}].${r}: #RRGGBB`); continue; }
      const [ok, rule] = RULES[r];
      if (!ok(lightness(v))) p.push(`palettes[${i}].${r} ${v}: must be ${rule}, is ${lightness(v).toFixed(1)}%`);
    }
  });

  const photos = demo.photos || {};
  for (const role of Object.keys(theme.photos)) if (!photos[role]) p.push(`photos.${role}: the theme needs it (${theme.photos[role]})`);
  for (const [role, ph] of Object.entries(photos)) {
    const isAi = typeof ph.ai === 'string' && /^https:\/\//.test(ph.url || '') && !!ph.prompt;
    if ([Number.isInteger(ph.pixabay), Number.isInteger(ph.pexels), isAi].filter(Boolean).length !== 1) {
      p.push(`photos.${role}: one source: a "pixabay" or "pexels" id, or "ai" (the model) with its "prompt" and generated "url"`);
    }
    if (!/\p{Script=Arabic}/u.test(ph.alt || '')) p.push(`photos.${role}.alt: Arabic alt text`);
    if (!ph.credit) p.push(`photos.${role}.credit: the photographer`);
    const c = ph.crop;
    if (c !== undefined && !(Array.isArray(c) && c.length === 4 && c.every((n) => n >= 0 && n <= 1) && c[2] > 0 && c[3] > 0 && c[0] + c[2] <= 1.0001 && c[1] + c[3] <= 1.0001)) {
      p.push(`photos.${role}.crop: [left, top, width, height], each 0-1 of the photo, inside it`);
    }
  }

  // PHOTOS.md section 3: no photo in two demos, unless this one names the other in `same_photos_as`.
  const idOf = (ph) => (ph.pixabay ? `pixabay ${ph.pixabay}` : ph.pexels ? `pexels ${ph.pexels}` : ph.ai ? ph.prompt : '');
  const mine = new Map(Object.entries(photos).map(([role, ph]) => [idOf(ph), role]));
  for (const other of otherDemos(demo)) {
    for (const ph of Object.values(other.photos || {})) if (idOf(ph) && mine.has(idOf(ph))) p.push(`photos.${mine.get(idOf(ph))}: ${other.slug} already uses this photo`);
  }

  // Owner rule 8, the block list.
  const { BLOCKED } = require('./next-templates.js');
  // «دخان» alone is allowed: incense smoke is no tobacco.
  const words = JSON.stringify([demo.picker, demo.text, demo.categories, demo.products, Object.values(photos).map((ph) => ph.alt)]).replace(/دخان/g, '');
  if (BLOCKED.test(words)) p.push(`"${words.match(BLOCKED)[0]}" is on the owner's block list (OWNER-RULES.txt rule 8)`);

  const cats = demo.categories || [];
  if (cats.length !== 3) p.push('categories: three');
  const slugs = new Set(cats.map((c) => c.slug));
  cats.forEach((c, i) => { if (!photos[c.photo]) p.push(`categories[${i}].photo "${c.photo}" is not in photos`); });
  const prods = demo.products || [];
  if (prods.length !== 6) p.push('products: six');
  if (prods.filter((x) => x.featured).length < 4) p.push('products: at least four featured (the collection row shows four)');
  if (!prods.some((x) => x.sale)) p.push('products: at least one on sale (the sale row)');
  prods.forEach((x, i) => {
    if (!slugs.has(x.category)) p.push(`products[${i}].category "${x.category}" is not a category`);
    if (!photos[x.photo]) p.push(`products[${i}].photo "${x.photo}" is not in photos`);
    if (x.sale && !(x.sale < x.price)) p.push(`products[${i}].sale must be below the price`);
  });

  const text = demo.text || {};
  for (const k of Object.keys(theme.text)) if (!text[k]) p.push(`text.${k}: ${theme.text[k]}`);
  for (const k of Object.keys(text)) if (!(k in theme.text)) p.push(`text.${k}: not used by the ${demo.theme} theme`);
  return p;
}

/** The set-global-settings payload: the shared contract with this demo's palettes and the theme's fonts. */
function globalSettings({ demo, theme }) {
  const base = JSON.parse(fs.readFileSync(path.join(ROOT, 'global-settings.json'), 'utf8'));
  const settings = base.settings;
  const colors = [];
  demo.palettes.forEach((set, i) => {
    for (const r of ROLES) {
      colors.push({ label: i === 0 ? LABELS[r] : set.name, cssVariableName: `bde-palette-${r}${i === 0 ? '' : `-${i + 1}`}`, value: set[r].toUpperCase() });
    }
  });
  settings.colors.palette.colors = colors;
  settings.typography = { heading_font: theme.fonts.heading, body_font: theme.fonts.body };
  return { settings };
}

const b64 = (s) => Buffer.from(s, 'utf8').toString('base64');
// Raw deflate + base64, read back with gzinflate(): keeps the layout command about a quarter of the size.
const packed = (s) => zlib.deflateRawSync(Buffer.from(s, 'utf8'), { level: 9 }).toString('base64');
// Whole-line comments and indentation are left out to keep the printed command short.
const phpFile = (file) => fs.readFileSync(file, 'utf8').replace(/\r\n/g, '\n').replace(/^<\?php\s*/, '')
  .replace(/^\/\*\*[\s\S]*?\*\/\s*/, '').replace(/^[ \t]*\/\/.*\n/gm, '').replace(/^[ \t]+/gm, '');
// The printed commands are copied by hand into the library's WP-CLI tool, and one wrong character
// in a long one breaks it. So the payload is printed as short parts, each checked when it arrives
// (send a damaged part again), then a last command that runs only when every part matches.
// The parts wait in options on the demo's own subsite, and the last command removes them.
//
// `own` is this demo's or theme's code, `shared` the code every demo runs. To send the shared code
// once for several demos: print the first with --keep-code (its subsite keeps the code), the others
// with --code-from=<that subsite's blog id>, and finish with `command <first demo> forget-code`.
const PART = 2400;
const md5 = (s) => require('crypto').createHash('md5').update(s).digest('hex');
const codeName = (shared) => `glowply_build_code_${md5(shared).slice(0, 12)}`;
const evalWith = (url, data, own, shared, opts) => {
  if (opts.direct) return { url, php: `<?php\n$demo = json_decode(base64_decode("${b64(JSON.stringify(data))}"), true);\n${own}\n${shared}` };
  const on = `--url=${url} --user=glowply eval`;
  const from = shared ? opts.codeFrom : 0;
  const all = packed([JSON.stringify(data), own, from ? '' : shared].join('\0'));
  const parts = all.match(new RegExp(`.{1,${PART}}`, 'g'));
  const lines = parts.map((p, i) => `${on} '$p = "${p}"; if (md5($p) !== "${md5(p)}") { WP_CLI::error("Part ${i + 1} was damaged while copying. Send it again."); } update_option("glowply_build_part_${i + 1}", $p, false); echo "part ${i + 1} of ${parts.length} ok";'`);
  const read = from ? ` $k = (string) get_blog_option(${from}, "${codeName(shared)}", ""); if (md5($k) !== "${md5(shared)}") { WP_CLI::error("Blog ${from} does not hold this code. Nothing ran."); }` : '';
  const keep = shared && opts.keepCode ? ` update_option("${codeName(shared)}", $k, false);` : '';
  lines.push(`${on} '$s = ""; foreach (range(1, ${parts.length}) as $i) { $s .= get_option("glowply_build_part_" . $i, ""); } if (md5($s) !== "${md5(all)}") { WP_CLI::error("A part is missing or old. Nothing ran."); } list($d, $c, $k) = explode(chr(0), gzinflate(base64_decode($s)), 3);${read} foreach (range(1, ${parts.length}) as $i) { delete_option("glowply_build_part_" . $i); }${keep} $demo = json_decode($d, true); eval($c . $k);'`);
  return lines.join('\n\n');
};

const STOCK_KEYS = path.join(require('os').homedir(), '.glowply', 'stock-keys.env');

/**
 * Pixabay photos get their file link here, on this computer, because the API key stays
 * here. The link is short-lived, so run the printed data command straight away.
 */
async function withPixabayUrls(photos) {
  const ids = Object.values(photos).filter((ph) => Number.isInteger(ph.pixabay));
  if (!ids.length) return photos;
  const line = fs.existsSync(STOCK_KEYS) && fs.readFileSync(STOCK_KEYS, 'utf8').match(/^PIXABAY_API_KEY=(.+)$/m);
  if (!line) throw new Error(`PIXABAY_API_KEY not found in ${STOCK_KEYS}`);
  const out = {};
  for (const [role, ph] of Object.entries(photos)) {
    if (!Number.isInteger(ph.pixabay)) { out[role] = ph; continue; }
    const res = await fetch(`https://pixabay.com/api/?key=${encodeURIComponent(line[1].trim())}&id=${ph.pixabay}`);
    const hit = res.ok ? ((await res.json()).hits || [])[0] : null;
    if (!hit || !hit.largeImageURL) throw new Error(`photos.${role}: Pixabay photo ${ph.pixabay} not found (HTTP ${res.status})`);
    out[role] = { ...ph, url: hit.largeImageURL };
  }
  return out;
}

async function command(ctx, step, opts) {
  const { demo, themeDir, url } = ctx;
  switch (step) {
    case 'create':
      return `site create --slug=${demo.slug} --title="${demo.title}" --private --porcelain`;
    case 'data':
      return evalWith(url, { global_settings: globalSettings(ctx), photos: await withPixabayUrls(demo.photos), categories: demo.categories, products: demo.products }, '', phpFile(path.join(ROOT, 'tools', 'demo-data.php')), opts);
    case 'layout':
      return evalWith(url, { text: demo.text }, phpFile(path.join(themeDir, 'layout.php')), ctx.theme.kit ? phpFile(path.join(ROOT, 'tools', 'layout-kit.php')) : '', opts);
    case 'empty':
      return evalWith(url, { text: demo.text, empty: ctx.theme.empty_states }, '', phpFile(path.join(ROOT, 'tools', 'empty-states.php')), opts);
    case 'forget-code':
      return `--url=${url} --user=glowply eval 'global $wpdb; foreach ($wpdb->get_col($wpdb->prepare("SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like("glowply_build_") . "%")) as $n) { delete_option($n); echo $n . " removed\\n"; } echo "done";'`;
    case 'feed': {
      const entry = { name: demo.picker.name, url, active: false, categories: demo.picker.categories || ['ecommerce'] };
      return `--user=glowply eval '$e = json_decode(base64_decode("${b64(JSON.stringify(entry))}"), true); $r = wp_get_ability("glowply/add-website")->execute($e); echo wp_json_encode(is_wp_error($r) ? ["error" => $r->get_error_message()] : $r, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);'`;
    }
    default:
      throw new Error('step must be create, data, layout, empty, feed or forget-code');
  }
}

async function post(url, action) {
  const res = await fetch(`${url}wp-admin/admin-ajax.php`, { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: `action=${action}` });
  return { status: res.status, body: await res.text() };
}

async function check({ url, demo }) {
  const list = await post(url, 'breakdance_design_lib_get_ids_of_posts_and_pages_to_export');
  const gs = await post(url, 'breakdance_get_global_settings_for_design_library');
  const sel = await post(url, 'breakdance_get_oxy_selectors_for_design_library');
  const uniq = (re, s) => [...new Set(s.match(re) || [])];
  return {
    export_list: list.body,
    palette_entries: uniq(/bde-palette-[a-z]+(-[0-9])?/g, gs.body).length,
    fonts: uniq(/gfont-[a-z]+/g, gs.body),
    classes: uniq(new RegExp(`${demo.theme}-[a-z-]+`, 'g'), sel.body).length,
    font_family_in_classes: (sel.body.match(/font-family/g) || []).length,
    colours_in_classes: uniq(/#[0-9A-Fa-f]{3,8}\b/g, sel.body),
  };
}

const SSH_FILE = path.join(require('os').homedir(), '.glowply', 'library-ssh.txt');

/** Runs one WP-CLI command on the library server; `php` goes in on stdin (for `eval-file -`). */
function wp(args, php) {
  const login = fs.readFileSync(SSH_FILE, 'utf8').trim();
  if (!/^[\w.-]+@[\w.-]+$/.test(login)) throw new Error(`${SSH_FILE}: one line, user@host`);
  const r = require('child_process').spawnSync('ssh', ['-o', 'BatchMode=yes', '-o', 'ConnectTimeout=20', '-o', 'ServerAliveInterval=20', login, `cd ~/public_html && wp ${args}`], { input: php || '', encoding: 'utf8', timeout: 540000, maxBuffer: 32 << 20 });
  if (r.error) throw r.error;
  if (r.status !== 0) throw new Error(`wp exit ${r.status}: ${(r.stderr || r.stdout || '').trim().slice(-1500)}`);
  return r.stdout.trim();
}

const RUN_STEPS = ['create', 'setup', 'data', 'layout', 'empty', 'check', 'feed'];
const ASKED_STEPS = ['thumb', 'on', 'off'];

/** Runs PHP on the main site as the library's user and reads the JSON it prints. `$d` is `data`. */
function mainSite(data, php) {
  const out = wp(`--url=${LIBRARY} --user=glowply eval-file -`, `<?php\n$d = json_decode(base64_decode("${b64(JSON.stringify(data))}"), true);\n${php}`);
  const r = JSON.parse(out.slice(out.indexOf('{')));
  if (r.error) throw new Error(r.error);
  return r;
}

/** Owner rule 2: the home page, logged out, full page at 1440, as the picker's picture of this demo. */
async function thumb({ url, demo }) {
  const { pageCheck } = require('./page-check.js');
  const { dir } = await pageCheck(demo, ['home']);
  const name = `screencapture-glowplylibrary-${demo.slug}.jpg`;
  const login = fs.readFileSync(SSH_FILE, 'utf8').trim();
  const sent = require('child_process').spawnSync('scp', ['-q', '-o', 'BatchMode=yes', path.join(dir, 'home-1440.jpg'), `${login}:${name}`], { encoding: 'utf8', timeout: 120000 });
  if (sent.status !== 0) throw new Error(`thumb: the picture was not sent: ${sent.stderr}`);
  try {
    const id = wp(`--url=${LIBRARY} --user=glowply media import ~/${name} --porcelain`);
    if (!/^\d+$/.test(id)) throw new Error(`thumb: ${id.slice(-300)}`);
    return mainSite({ url, id: Number(id) }, `
$m = new Glowply_Websites_Manager(); $image = wp_get_attachment_url($d['id']); $done = '';
foreach (['inactive', 'active'] as $list) {
    $entries = $list === 'active' ? $m->read_active() : $m->read_inactive();
    foreach ($entries as $i => $e) {
        if (untrailingslashit(strtolower($e['url'] ?? '')) !== untrailingslashit(strtolower($d['url']))) { continue; }
        $entries[$i]['meta']['thumbnailUrl'] = $image;
        $done = ($list === 'active' ? $m->write_active($entries) : $m->write_inactive($entries)) ? $list : '';
        break 2;
    }
}
echo wp_json_encode($done ? ['picture' => $image, 'entry' => $done] : ['error' => 'thumb: no feed entry for ' . $d['url']], JSON_UNESCAPED_SLASHES);`);
  } finally {
    require('child_process').spawnSync('ssh', ['-o', 'BatchMode=yes', login, `rm -f ~/${name}`], { timeout: 60000 });
  }
}

/** Switches the feed entry on, after the whole page check came back clean and the entry has its picture. */
async function switchOn({ url, demo }) {
  // Owner rule 10: one layout per design in a picker type.
  const { readDesigns } = require('./next-templates.js');
  const layoutOf = new Map(require('./layout-list.js').readRecord().layouts.flatMap((l) => l.designs.map((d) => [d.slug, l.id])));
  const designs = readDesigns();
  const types = (designs.find((d) => d.slug === demo.slug) || { types: [] }).types;
  const twin = designs.find((d) => d.on && d.slug !== demo.slug && layoutOf.get(d.slug) === demo.theme && d.types.some((t) => types.includes(t)));
  if (twin) throw new Error(`on: not switched on, ${twin.slug} has the same layout in the same store type (rule 10)`);

  const { pageCheck } = require('./page-check.js');
  const { results, ok } = await pageCheck(demo);
  if (!ok) throw new Error(`on: not switched on, the page check found:\n${results.filter((r) => r.bad.length).map((r) => `${r.name} @${r.width}: ${r.bad.join(' | ')}`).join('\n')}`);
  return setActive(url, true);
}

/** Switches a feed entry on or off. On needs the entry's picture. */
function setActive(url, on) {
  return mainSite({ url, on }, `
$find = static fn() => current(array_filter(wp_get_ability('glowply/list-websites')->execute([])['entries'], static fn($e) => untrailingslashit($e['url']) === untrailingslashit($d['url'])));
$e = $find();
if (!$e || ($d['on'] && !$e['thumbnailUrl'])) { echo wp_json_encode(['error' => $e ? 'on: the entry has no picture yet, run thumb first' : 'not in the feed yet, run feed first']); return; }
$r = wp_get_ability('glowply/set-websites-active')->execute(['urls' => [$e['url']], 'active' => $d['on']]);
echo wp_json_encode(is_wp_error($r) ? ['error' => $r->get_error_message()] : ['on' => $find()['active'], 'name' => $e['name']], JSON_UNESCAPED_UNICODE);`);
}

async function run(ctx, steps) {
  for (const step of steps) if (![...RUN_STEPS, ...ASKED_STEPS].includes(step)) throw new Error(`run: no step "${step}" (${[...RUN_STEPS, ...ASKED_STEPS].join(', ')})`);
  for (const step of steps.length ? steps : RUN_STEPS) {
    const t = Date.now();
    let out;
    if (step === 'setup') {
      const r = await post(ctx.url, 'breakdance_get_design_set');
      if (r.status !== 200) throw new Error(`setup: HTTP ${r.status}`);
      out = 'HTTP 200';
    } else if (step === 'check') {
      out = JSON.stringify(await check(ctx));
    } else if (step === 'thumb') {
      out = JSON.stringify(await thumb(ctx));
    } else if (step === 'on') {
      out = JSON.stringify(await switchOn(ctx));
    } else if (step === 'off') {
      out = JSON.stringify(setActive(ctx.url, false));
    } else {
      const c = await command(ctx, step, { direct: true });
      out = typeof c === 'string' ? wp(c) : wp(`--url=${c.url} --user=glowply eval-file -`, c.php);
      // The build steps answer in JSON and say what went wrong in it, with exit code 0.
      if (step !== 'create') {
        let j;
        try { j = JSON.parse(out.slice(out.indexOf('{'))); } catch (e) { throw new Error(`${step}: no JSON in the answer: ${out.slice(-600)}`); }
        const bad = j.error || (Array.isArray(j.errors) && j.errors.length && j.errors) || (j.heavy && Object.keys(j.heavy).length && { heavy: j.heavy });
        if (bad) throw new Error(`${step}: ${JSON.stringify(bad).slice(0, 1500)}`);
      } else if (!/^\d+$/.test(out)) throw new Error(`create: ${out.slice(-400)}`);
    }
    console.log(`${ctx.demo.slug} ${step} ${((Date.now() - t) / 1000).toFixed(0)}s ${out.replace(/\s+/g, ' ').slice(0, 700)}`);
  }
}

async function main() {
  const args = process.argv.slice(2);
  const [cmd, demoPath, step] = args.filter((a) => !a.startsWith('--'));
  const from = args.find((a) => a.startsWith('--code-from='));
  const opts = { keepCode: args.includes('--keep-code'), codeFrom: from ? Number(from.split('=')[1]) : 0 };
  if (from && !(opts.codeFrom > 1)) throw new Error('--code-from needs the blog id of the subsite that kept the code');
  if (!cmd || !demoPath) { console.log(fs.readFileSync(__filename, 'utf8').split('*/')[0]); process.exit(1); }
  const ctx = load(demoPath);
  const bad = problems(ctx);
  if (cmd === 'check-file') { console.log(bad.length ? bad.map((x) => `- ${x}`).join('\n') : 'ok'); process.exit(bad.length ? 1 : 0); }
  if (bad.length && cmd === 'command') { console.error(`Fix the demo file first:\n${bad.map((x) => `- ${x}`).join('\n')}`); process.exit(1); }
  if (cmd === 'command') { process.stdout.write(await command(ctx, step, opts)); return; }
  if (cmd === 'setup') { const r = await post(ctx.url, 'breakdance_get_design_set'); console.log(`setup: HTTP ${r.status}`); return; }
  if (cmd === 'run') { if (bad.length) { console.error(`Fix the demo file first:\n${bad.map((x) => `- ${x}`).join('\n')}`); process.exit(1); } await run(ctx, args.filter((a) => !a.startsWith('--')).slice(2)); return; }
  if (cmd === 'check') { console.log(JSON.stringify(await check(ctx), null, 2)); return; }
  throw new Error(`unknown command ${cmd}`);
}
main().catch((e) => { console.error(e.message); process.exit(1); });
