// Runner for measure-fonts.html.
//   node measure-fonts.mjs [out.json]        (default: measured-new.json next to this file)
// Windows Chrome path below; change CHROME on another machine. measured.json is the run the
// catalog in glowply-type.json comes from: re-measure into a new file and compare, never overwrite it.
// 1. Drives headless Chrome (fresh --user-data-dir every run, deleted afterwards) with --dump-dom
//    and --virtual-time-budget=15000, reads the JSON the page wrote into <pre id=out>.
// 2. Reads each font's vertical metrics (head/hhea/OS/2) from the TTF Google Fonts serves to a
//    non-browser user agent (weight 400; parsed in memory, nothing saved).
// 3. Derives the size factor and line-height minimums and writes out.json. Refuses to overwrite.
import { spawnSync } from 'node:child_process';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath, pathToFileURL } from 'node:url';

const HERE = path.dirname(fileURLToPath(import.meta.url));
const CHROME = 'C:/Program Files/Google/Chrome/Application/chrome.exe';
const PAGE = path.join(HERE, 'measure-fonts.html');
const OUT = path.resolve(HERE, process.argv[2] || 'measured-new.json');
if (fs.existsSync(OUT)) { console.error('Refusing to overwrite ' + OUT + ' - pass a new filename.'); process.exit(2); }

// Formula constants. bodyGap was 0.35 in the first proposal; side-by-side tuning sheets showed
// 0.35 reads loose, 0 lets forced pairs sit tight, and 0.15 keeps every pair apart (2026-11-01).
export const FORMULA = {
  reference: 'Tajawal',
  designBodyPx: 16,
  bodyFloor: 1.6, bodyGap: 0.15,       // body min = max(bodyFloor, ceil05(Ed + bodyGap))
  headingFloor: 1.3, headingGap: 0.1,   // heading min = max(headingFloor, ceil05(Eh + headingGap)), Eh = max(E@400, E@700)
};

// ---------- 1. measure in Chrome ----------
const profile = path.join(HERE, 'prof-measure-' + Date.now() + '-' + Math.floor(Math.random() * 1e6));
const run = spawnSync(CHROME, [
  '--headless=new', '--dump-dom', '--virtual-time-budget=15000',
  '--user-data-dir=' + profile, '--no-first-run', '--no-default-browser-check', '--disable-extensions',
  pathToFileURL(PAGE).href,
], { encoding: 'utf8', maxBuffer: 64 * 1024 * 1024, timeout: 400000 });
console.log('chrome exit ' + run.status + (run.signal ? ' signal ' + run.signal : '') + (run.error ? ' error ' + run.error.message : '') + ', dom ' + (run.stdout || '').length + ' chars');
try { fs.rmSync(profile, { recursive: true, force: true }); } catch {}
const dom = run.stdout || '';
const mm = dom.match(/<pre id="out">([\s\S]*?)<\/pre>/);
if (!mm) { console.error('No <pre id=out> in dumped DOM. stderr:\n' + (run.stderr || '').slice(0, 2000)); process.exit(1); }
const raw = mm[1].replace(/&quot;/g, '"').replace(/&#39;/g, "'").replace(/&lt;/g, '<').replace(/&gt;/g, '>').replace(/&amp;/g, '&');
if (!raw.startsWith('{')) { console.error('Page did not finish: ' + raw.slice(0, 500)); process.exit(1); }
const data = JSON.parse(raw);
const bad = data.fonts.filter((r) => !r.notFallback || r.loaded.includes(false));
if (bad.length) { console.error('Fonts not loaded: ' + bad.map((r) => r.f).join(', ')); process.exit(1); }

// ---------- 2. vertical metrics from the font file ----------
async function verticalMetrics(family) {
  const css = await (await fetch('https://fonts.googleapis.com/css2?family=' + family.replace(/ /g, '+') + ':wght@400', { headers: { 'User-Agent': 'curl/8.0' } })).text();
  const url = (css.match(/url\((https:[^)]+\.ttf)\)/) || [])[1];
  if (!url) return { error: 'no ttf url' };
  const buf = Buffer.from(await (await fetch(url)).arrayBuffer());
  const n = buf.readUInt16BE(4), t = {};
  for (let i = 0; i < n; i++) { const o = 12 + i * 16; t[buf.toString('latin1', o, o + 4)] = buf.readUInt32BE(o + 8); }
  const upm = buf.readUInt16BE(t.head + 18);
  const hh = { asc: buf.readInt16BE(t.hhea + 4), desc: buf.readInt16BE(t.hhea + 6), gap: buf.readInt16BE(t.hhea + 8) };
  const os = t['OS/2'];
  const typo = { asc: buf.readInt16BE(os + 68), desc: buf.readInt16BE(os + 70), gap: buf.readInt16BE(os + 72) };
  const win = { asc: buf.readUInt16BE(os + 74), desc: buf.readUInt16BE(os + 76) };
  const useTypo = !!(buf.readUInt16BE(os + 62) & 0x80);
  const r3 = (v) => Math.round(v * 1000) / 1000;
  return {
    upm, hhea: hh, typo, win, useTypoMetrics: useTypo,
    hheaLH: r3((hh.asc - hh.desc + hh.gap) / upm),      // macOS/iOS line-height:normal
    typoLH: r3((typo.asc - typo.desc + typo.gap) / upm),
    winLH: r3((win.asc + win.desc) / upm),
    // ascent/descent the line box uses on Apple (hhea) and Android/Linux (typo if USE_TYPO_METRICS else hhea)
    appleAscEm: r3(hh.asc / upm), appleDescEm: r3(-hh.desc / upm),
    androidAscEm: r3((useTypo ? typo.asc : hh.asc) / upm), androidDescEm: r3(-(useTypo ? typo.desc : hh.desc) / upm),
    src: url,
  };
}
for (const r of data.fonts) {
  try { r.vm = await verticalMetrics(r.f); } catch (e) { r.vm = { error: String(e) }; }
}

// ---------- 3. derive ----------
const ceil05 = (v) => Math.ceil(v * 20 - 1e-9) / 20;
const body = (r) => (r.seen + r.heh + r.meem) / 3;
const ref = data.fonts.find((r) => r.f === FORMULA.reference);
for (const r of data.fonts) {
  const parts = { body: body(r) / body(ref), alef: r.alef / ref.alef, width: r.arW / ref.arW };
  const scale = (parts.body + parts.alef + parts.width) / 3;
  const Eh = Math.max(r.E, r.E700 ?? 0);
  r.derived = {
    bodyAvg: Math.round(body(r) * 10) / 10,
    parts: Object.fromEntries(Object.entries(parts).map(([k, v]) => [k, Math.round(v * 1000) / 1000])),
    scale: Math.round(scale * 1000) / 1000,
    sizeFactor: Math.round(1 / scale * 1000) / 1000,          // multiply a Tajawal-designed size by this
    px16: Math.round(FORMULA.designBodyPx / scale * 10) / 10,   // corrected px for a 16px Tajawal design
    E: r.E, Ed: r.Ed, Ex: r.Ex, Eh: Math.round(Eh * 1000) / 1000,
    bodyMin: Math.max(FORMULA.bodyFloor, ceil05(r.Ed + FORMULA.bodyGap)),
    headingMin: Math.max(FORMULA.headingFloor, ceil05(Eh + FORMULA.headingGap)),
    inkOverNormal: Math.round((r.Ed - r.normalLH) * 1000) / 1000,  // >0: ink taller than line-height:normal (Chrome/Windows)
    inkOverHhea: r.vm && r.vm.hheaLH ? Math.round((r.Ed - r.vm.hheaLH) * 1000) / 1000 : null,
  };
  // Clip-safe line-height: a line box of height L puts half-leading around the font's ascent A and
  // descent D, so the ink stays inside it only if (L + A - D)/2 >= inkAsc and (L - A + D)/2 >= inkDesc.
  // Checked for the Windows metrics Chrome used here (fontAsc/fontDesc) and hhea (Apple; Android uses
  // typo when USE_TYPO_METRICS is set, and typo == hhea in every font here).
  const metricSets = { win: [r.fontAsc / 100, r.fontDesc / 100] };
  if (r.vm && r.vm.upm) metricSets.apple = [r.vm.appleAscEm, r.vm.appleDescEm];
  const need = (ink) => {
    let n = 0;
    for (const [A, D] of Object.values(metricSets)) n = Math.max(n, 2 * ink.maxAsc / 100 - (A - D), 2 * ink.maxDesc / 100 + (A - D));
    return Math.round(n * 1000) / 1000;
  };
  const hInk = r.ink.w700 ? r.ink.w700.plain : r.ink.w400.plain;
  r.derived.clipSafeBody = need(r.ink.w400.diac);
  r.derived.clipSafeHeading = need(hInk);
  // Optical offset in a single-line box (button, badge): box centre minus the centre of the
  // alef-top..yeh-bottom ink span, in em. Positive = text sits low, negative = sits high.
  r.derived.opticalOffset = Object.fromEntries(Object.entries(metricSets).map(([k, [A, D]]) =>
    [k, Math.round(((A - D) / 2 - (r.alef - r.yehD) / 200) * 1000) / 1000]));
}
data.formula = FORMULA;
fs.writeFileSync(OUT, JSON.stringify(data, null, 1));
console.log('wrote ' + OUT + ' (' + data.meta.ua.match(/Chrome\/[\d.]+/)[0] + ', ' + data.meta.ms + ' ms in page)');
console.log('font | scale | factor | px16 | E | E700 | Ed | Ex | bodyMin | headMin | clipBody | clipHead | normalLH(win) | hheaLH | typo? | optical win/apple');
for (const r of data.fonts) {
  const d = r.derived;
  console.log([r.f, d.scale, d.sizeFactor, d.px16, r.E, r.E700, r.Ed, r.Ex, d.bodyMin, d.headingMin, d.clipSafeBody, d.clipSafeHeading, r.normalLH, r.vm.hheaLH, r.vm.useTypoMetrics, d.opticalOffset.win + '/' + d.opticalOffset.apple].join(' | '));
}
