// Builds the verification sheet from a measurement file (uses its derived sizes and minimums as-is).
//   node type-sheet-gen.mjs measured.json type-sheet.html
// Per font, in a 360px column:
//   - size check: the same words in Tajawal 16px and in this font at its corrected size, on one baseline
//   - 2-line heading, weight 700 (400 for Lalezar), 32px x size factor, heading minimum (overflow visible:
//     headings are never clipped: in some fonts their descenders hang below the line box)
//   - 3-line paragraph, 400, 16px x size factor, body minimum, overflow:hidden like a line-clamped excerpt
//   - forced pair: a line of deep marks over a line of tall marks at the body minimum, overflow:hidden
// Tinted bands are the line boxes, so ink entering the next line box is visible.
import fs from 'node:fs';
const [, , src, out] = process.argv;
const data = JSON.parse(fs.readFileSync(src, 'utf8'));
const F = data.formula;
const fam = (f) => "'" + f + "'";
const links = data.fonts.map((r) => `<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=${r.f.replace(/ /g, '+')}${r.weights.length > 1 ? ':wght@' + r.weights.join(';') : ''}&display=block">`).join('\n');
const PARA = 'قطن مصري ناعم بألوان هادية وتصميم بسيط، وملمسه مريح جداً طول السنة. إِنَّ آلَة الخياطة دقيقة، والتشطيب نضيف من كل ناحية.';
const HEAD = 'أطقم الشتاء الجديدة وصلت إليك';
const DEEP = 'شحنٌ مجانيٌّ لكلِّ مكانٍ في جيبك';
const TALL = 'توصيل مجاناً جداً، إِنَّ آلَة لأَنَّ';
const CMP = 'قطن مصري 360 ج.م';
const cards = data.fonts.map((r) => {
  const d = r.derived, w = r.ink.w700 ? 700 : 400;
  const bodyPx = d.px16, headPx = Math.round(32 / d.scale * 10) / 10;
  const blh = (bodyPx * d.bodyMin).toFixed(2), hlh = (headPx * d.headingMin).toFixed(2);
  return `
<section class="card" data-f="${r.f}">
  <div class="lbl"><b>${r.f}</b> &middot; &times;${d.sizeFactor} &middot; body ${bodyPx}px/${d.bodyMin} &middot; head ${headPx}px/${d.headingMin}${w === 400 ? ' (400)' : ''}</div>
  <div class="cmp"><span style="font:400 16px/1 ${fam('Tajawal')}">${CMP}</span><i>Tajawal 16 &harr; ${bodyPx}</i><span style="font:400 ${bodyPx}px/1 ${fam(r.f)}">${CMP}</span></div>
  <h2 class="blk head" style="font-family:${fam(r.f)};font-weight:${w};font-size:${headPx}px;line-height:${d.headingMin};--lh:${hlh}px">${HEAD}</h2>
  <p class="blk clip" style="font-family:${fam(r.f)};font-size:${bodyPx}px;line-height:${d.bodyMin};--lh:${blh}px">${PARA}</p>
  <p class="blk clip pair" style="font-family:${fam(r.f)};font-size:${bodyPx}px;line-height:${d.bodyMin};--lh:${blh}px">${DEEP}<br>${TALL}</p>
  <div class="btns"><span class="btn" style="font-family:${fam(r.f)};font-size:${bodyPx}px;font-weight:${w}">اطلب الآن</span><span class="btn ref" style="font-family:${fam('Tajawal')};font-size:16px;font-weight:700">اطلب الآن</span><i>button: 40px high, flex-centred, line-height 1.3; this font | Tajawal</i></div>
  <div class="chk">E ${r.E} &middot; Ed ${r.Ed} &middot; Eh ${d.Eh} &middot; lines: <span class="n"></span></div>
</section>`;
}).join('');

const html = `<!doctype html>
<html lang="ar" dir="rtl"><head><meta charset="utf-8">
<title>Type verification sheet</title>
${links}
<style>
  :root { --ink: #111; --muted: #5f6573; --band: #eaf0ff; --line: #d9deea; --bg: #fff; }
  * { box-sizing: border-box; }
  body { margin: 0; padding: 16px; background: var(--bg); color: var(--ink); font-synthesis: none; }
  header { direction: ltr; font: 13px/1.5 Tahoma, sans-serif; margin: 0 0 12px; color: var(--muted); max-width: 1560px; }
  header b { color: var(--ink); }
  .grid { display: grid; grid-template-columns: repeat(4, 380px); gap: 12px; align-items: start; }
  .card { width: 380px; padding: 8px 10px; border: 1px solid var(--line); border-radius: 6px; }
  .lbl { direction: ltr; text-align: left; font: 11px/1.4 Tahoma, sans-serif; color: var(--muted); margin-bottom: 6px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .lbl b { color: var(--ink); font-size: 12px; }
  .cmp { display: flex; align-items: baseline; justify-content: space-between; gap: 6px; padding: 2px 0 8px; border-bottom: 1px dashed var(--line); margin-bottom: 10px; white-space: nowrap; }
  .cmp i { direction: ltr; font: 10px Tahoma, sans-serif; color: var(--muted); font-style: normal; }
  .blk { width: 360px; margin: 0 0 12px; font-weight: 400;
         background: repeating-linear-gradient(to bottom, var(--band) 0 var(--lh), transparent var(--lh) calc(2 * var(--lh))); }
  .clip { overflow: hidden; }
  .pair { white-space: nowrap; }
  .btns { display: flex; align-items: center; gap: 8px; margin: 0 0 8px; }
  .btns i { direction: ltr; font: 10px Tahoma, sans-serif; color: var(--muted); font-style: normal; }
  .btn { position: relative; display: inline-flex; align-items: center; height: 40px; padding: 0 14px; line-height: 1.3; background: #1d6b45; color: #fff; border-radius: 8px; white-space: nowrap; }
  .btn::after { content: ""; position: absolute; inset-inline: 0; top: 50%; border-top: 1px solid rgba(255,255,255,.55); }
  .chk { direction: ltr; text-align: left; font: 10px Tahoma, sans-serif; color: var(--muted); }
</style></head>
<body>
<header><b>Type verification sheet</b> (Chrome ${data.meta.ua.match(/Chrome\/([\d]+)/)[1]}, Windows). Each card is a 360px text column. Heading: weight 700, 32px &times; size factor, heading minimum. Paragraph: 400, 16px &times; size factor, body minimum, clipped like a line-clamped excerpt. Last block forces a line of deep marks over a line of tall marks at the body minimum. Tinted bands are line boxes. Buttons are 40px high and flex-centred; the white hairline marks the box centre.
Body min = max(${F.bodyFloor}, ceil0.05(Ed + ${F.bodyGap})). Heading min = max(${F.headingFloor}, ceil0.05(max(E@400, E@700) + ${F.headingGap})). Size factor = 1 / mean(letter body, alef, sentence width ratios to Tajawal).</header>
<div class="grid">${cards}
</div>
<pre id="out" hidden></pre>
<script>
(async () => {
  await Promise.all([...document.querySelectorAll('.card')].flatMap((c) => [400, 700].map((w) => document.fonts.load(w + ' 32px "' + c.dataset.f + '"', ${JSON.stringify(PARA + HEAD + DEEP + TALL + CMP)}))));
  await document.fonts.ready;
  const res = [];
  for (const c of document.querySelectorAll('.card')) {
    const [h, p] = c.querySelectorAll('.blk');
    const n = (el) => Math.round(el.getBoundingClientRect().height / parseFloat(getComputedStyle(el).lineHeight));
    c.querySelector('.n').textContent = 'heading ' + n(h) + ', paragraph ' + n(p);
    res.push([c.dataset.f, n(h), n(p), document.fonts.check('400 16px "' + c.dataset.f + '"', 'س')]);
  }
  document.getElementById('out').textContent = JSON.stringify(res);
  document.body.dataset.ready = '1';
})();
</script>
</body></html>`;
fs.writeFileSync(out, html);
console.log('wrote ' + out);
