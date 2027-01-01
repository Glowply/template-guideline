#!/usr/bin/env node
/**
 * Look at a built demo the way a shopper does, logged out, before it goes in the picker.
 *
 *   node tools/page-check.js themes/toota/demos/party.json            all of it
 *   node tools/page-check.js themes/toota/demos/party.json home       only home | shop | product | cart | palettes
 *
 * Opens home, shop, a product (one on sale, if there is one) and the cart at 1440 and 390, and the home page in every
 * alternative palette at 1440. Full-page pictures and a report go to real-store/runs/pages-<slug>/
 * (not committed). Exit code 1 when a page has a problem a script can see: not HTTP 200, sideways
 * scroll, text cut off, a photo that did not load, a placeholder photo, English words, an empty
 * section, button text too pale to read, product names, the related products heading or the
 * description and reviews labels on the left of a right-to-left page, or a basket icon, an old price
 * or an add to cart button that touches what's next to it. Look at the pictures too: a script can't
 * tell whether a page looks good, or whether a photo's subject got cut.
 *
 * Two tabs at a time, one Chrome. PAGE_LIMIT=<seconds> (default 240) is how long it may take in all.
 */
const fs = require('fs');
const os = require('os');
const path = require('path');
const { execFileSync } = require('child_process');
const { launchChrome, CDP, newPage, checkJs, SETTLE_JS } = require('./real-store-check.js');

const ROOT = path.resolve(__dirname, '..');
const LIBRARY = 'https://glowplylibrary.com/';
const GROUPS = ['home', 'shop', 'product', 'cart', 'palettes'];
const ROLES = ['text', 'button', 'footer', 'accent', 'surface'];

/** The jobs: one page at one width, in one palette. */
function jobsFor(demo, groups) {
  const base = `${LIBRARY}${demo.slug}/`;
  const jobs = [];
  for (const g of groups.filter((x) => x !== 'palettes')) {
    for (const width of [1440, 390]) jobs.push({ name: g, width, url: { home: base, shop: `${base}shop/`, product: null, cart: `${base}cart/` }[g], base });
  }
  if (groups.includes('palettes')) demo.palettes.forEach((colours, i) => { if (i) jobs.push({ name: `palette-${i + 1}`, width: 1440, url: base, base, colours }); });
  return jobs;
}

/** Every photo loaded? Waits up to 25 s, because a slow connection is not a broken page. */
const PHOTOS_JS = `(async () => {
  const im = [...document.images].filter((i) => i.getAttribute('src'));
  im.forEach((i) => { i.loading = 'eager'; });
  const t = Date.now();
  while (Date.now() - t < 25000 && im.some((i) => !i.complete)) await new Promise((r) => setTimeout(r, 200));
  await Promise.all(im.filter((i) => i.complete && i.naturalWidth).map((i) => i.decode().catch(() => {})));
  return im.filter((i) => !i.complete || !i.naturalWidth).map((i) => i.currentSrc || i.src);
})()`;

/** Buttons whose text can't be read on their own colour (contrast under 3 to 1). */
const PALE_JS = `(() => {
  const rgb = (c) => (c.match(/[\\d.]+/g) || []).map(Number);
  const lum = ([r, g, b]) => { const f = (v) => { v /= 255; return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4); }; return 0.2126 * f(r) + 0.7152 * f(g) + 0.0722 * f(b); };
  const out = [];
  for (const b of document.querySelectorAll('a[class*="btn"], a[class*="button"], button, .button')) {
    const r = b.getBoundingClientRect(), cs = getComputedStyle(b), bg = rgb(cs.backgroundColor), fg = rgb(cs.color);
    const text = (b.innerText || '').trim();
    if (!text || r.width < 2 || bg.length < 3 || (bg.length > 3 && bg[3] < 0.95) || cs.backgroundImage !== 'none') continue;
    const [x, y] = [lum(fg), lum(bg)].sort((p, q) => q - p);
    const ratio = (x + 0.05) / (y + 0.05);
    if (ratio < 3) out.push(text.slice(0, 30) + ' ' + ratio.toFixed(1) + ':1');
  }
  return [...new Set(out)].slice(0, 5);
})()`;

/** Product names and the related products heading on the left of a right-to-left page: the builder's own styles do that. */
const LEFT_JS = `(() => {
  const out = [];
  for (const el of document.querySelectorAll('.woocommerce-loop-product__title, section.related > h2, .bde-wooproducttitle, .bde-accordion__title')) {
    const cs = getComputedStyle(el), box = el.getBoundingClientRect(), r = document.createRange();
    r.selectNodeContents(el);
    if (box.width > 1 && cs.direction === 'rtl' && cs.textAlign === 'left' && box.right - r.getBoundingClientRect().right > 8) out.push(el.innerText.trim().slice(0, 40));
  }
  // The text under such a label is closed, so its place can't be measured: its alignment can.
  for (const el of document.querySelectorAll('.bde-accordion__panel-content')) {
    const cs = getComputedStyle(el);
    if (cs.direction === 'rtl' && cs.textAlign === 'left') out.push('text under ' + el.closest('.bde-accordion__content-wrapper').querySelector('.bde-accordion__title').textContent.trim());
  }
  return [...new Set(out)];
})()`;

/** No space between the basket icon and its total or count, the old price and the new one, or the quantity box and the add to cart button. */
const TIGHT_JS = `(() => {
  const out = [];
  const text = (el) => { const r = document.createRange(); r.selectNodeContents(el); return r.getBoundingClientRect(); };
  const touch = (a, b) => {
    const gap = Math.max(a.left, b.left) - Math.min(a.right, b.right);
    return a.width > 1 && b.width > 1 && Math.min(a.bottom, b.bottom) > Math.max(a.top, b.top) && gap > -3 && gap < 3;
  };
  for (const t of document.querySelectorAll('.bde-mini-cart-toggle')) {
    const part = (n) => t.querySelector('.bde-mini-cart-toggle__' + n), icon = part('icon'), total = part('subtotal'), count = part('counter');
    if (icon && total && touch(icon.getBoundingClientRect(), text(total))) out.push('basket icon and total');
    if (icon && count && touch(icon.getBoundingClientRect(), count.getBoundingClientRect())) out.push('basket icon and count');
  }
  for (const d of document.querySelectorAll('del')) {
    const n = d.parentElement.querySelector(':scope > ins');
    if (n && touch(text(d), text(n))) out.push('old and new price ' + d.innerText.trim() + ' ' + n.innerText.trim());
  }
  for (const f of document.querySelectorAll('form.cart')) {
    const box = f.querySelector('.quantity'), button = f.querySelector('.single_add_to_cart_button');
    if (!box || !button) continue;
    const a = box.getBoundingClientRect(), b = button.getBoundingClientRect();
    if (a.width < 2 || b.width < 2) continue;
    const gap = Math.max(Math.max(a.left, b.left) - Math.min(a.right, b.right), Math.max(a.top, b.top) - Math.min(a.bottom, b.bottom));
    if (gap < 3) out.push('quantity box and add to cart button');
  }
  return [...new Set(out)];
})()`;

async function look(cdp, job, dir, allow) {
  const page = await newPage(cdp);
  const say = (bad, height) => ({ name: job.name, width: job.width, height, bad });
  try {
    const phone = job.width < 768;
    await cdp.send('Emulation.setFocusEmulationEnabled', { enabled: true }, page.sessionId);
    await cdp.send('Emulation.setDeviceMetricsOverride', { width: job.width, height: phone ? 844 : 900, deviceScaleFactor: 1, mobile: phone }, page.sessionId);
    await cdp.send('Emulation.setTouchEmulationEnabled', { enabled: phone }, page.sessionId);
    if (!job.url) {
      await page.goto(`${job.base}shop/`);
      job.url = await page.eval(`(document.querySelector('li.product:has(del) a[href*="/product/"]') || document.querySelector('li.product a[href*="/product/"]') || {}).href || ''`);
      if (!job.url) return say(['no product on the shop page'], 0);
    }
    await page.goto(job.url);
    await page.eval("[...document.images].forEach((i) => { i.loading = 'eager'; })");
    await page.eval(SETTLE_JS, 90000);
    const late = await page.eval(PHOTOS_JS, 40000);
    if (job.colours) {
      const css = `*{transition:none!important}:root,body{${ROLES.map((r) => `--bde-palette-${r}:${job.colours[r]}!important`).join(';')}}`;
      await page.eval(`(async () => { const s = document.createElement('style'); s.textContent = ${JSON.stringify(css)}; document.head.append(s); await new Promise((r) => setTimeout(r, 400)); })()`);
    }
    const f = await page.eval(checkJs(allow, ''));
    const pale = await page.eval(PALE_JS);
    const left = await page.eval(LEFT_JS);
    const tight = await page.eval(TIGHT_JS);
    const { cssContentSize } = await cdp.send('Page.getLayoutMetrics', {}, page.sessionId);
    const height = Math.min(Math.ceil(cssContentSize.height), 16000);
    const shot = await cdp.send('Page.captureScreenshot', { format: 'jpeg', quality: 82, captureBeyondViewport: true, clip: { x: 0, y: 0, width: job.width, height, scale: 1 } }, page.sessionId);
    fs.writeFileSync(path.join(dir, `${job.name}-${job.width}.jpg`), Buffer.from(shot.data, 'base64'));
    const bad = [];
    if (f.status && f.status !== 200) bad.push(`HTTP ${f.status}`);
    if (f.sideways) bad.push(`sideways scroll ${f.sideways}px: ${f.sticking.map((s) => `${s.el} by ${s.by}`).join(', ')}`);
    f.clipped.forEach((c) => bad.push(`text cut off in ${c.el}: «${c.text}»`));
    late.forEach((u) => bad.push(`photo not loaded: ${u}`));
    f.broken.filter((b) => !late.includes(b)).forEach((b) => bad.push(`broken photo: ${b}`));
    if (f.placeholders) bad.push(`${f.placeholders} placeholder photos`);
    if (Object.keys(f.english).length) bad.push(`English: ${Object.keys(f.english).slice(0, 12).join(', ')}`);
    f.empty.forEach((e) => bad.push(`empty section ${e.el}, ${e.height}`));
    pale.forEach((p) => bad.push(`pale button text: ${p}`));
    if (left.length) bad.push(`on the left, should be on the right (${left.length}): ${left.slice(0, 3).join(' | ')}`);
    if (tight.length) bad.push(`no space between (${tight.length}): ${tight.slice(0, 4).join(' | ')}`);
    return say(bad, height);
  } catch (e) {
    return say([`could not be opened: ${e.message}`], 0);
  } finally {
    await page.close().catch(() => {});
  }
}

async function pageCheck(demo, groups = GROUPS) {
  const dir = path.join(ROOT, 'real-store', 'runs', `pages-${demo.slug}`);
  fs.mkdirSync(dir, { recursive: true });
  const profile = path.join(os.homedir(), '.glowply', `page-check-${process.pid}`);
  const { proc, ws } = await launchChrome({ headless: true, profile });
  const stop = () => { try { process.platform === 'win32' ? execFileSync('taskkill', ['/PID', String(proc.pid), '/T', '/F'], { stdio: 'ignore' }) : proc.kill(); } catch (e) {} };
  const limit = setTimeout(() => { stop(); console.error('page-check: out of time (PAGE_LIMIT)'); process.exit(1); }, Number(process.env.PAGE_LIMIT || 240) * 1000);
  const results = [];
  try {
    const cdp = new CDP(ws);
    await cdp.open();
    // The brand's own Latin name and the currency are not English left on the page.
    const allow = ['EGP', 'Glowply', ...demo.title.split(/\s+/), ...(demo.text ? JSON.stringify([demo.text, demo.products, demo.categories]).match(/[A-Za-z][A-Za-z'’-]{2,}/g) || [] : [])];
    const queue = jobsFor(demo, groups);
    await Promise.all([1, 2].map(async () => { while (queue.length) results.push(await look(cdp, queue.shift(), dir, allow)); }));
    cdp.close();
  } finally {
    clearTimeout(limit);
    stop();
    await new Promise((r) => setTimeout(r, 500));
    try { fs.rmSync(profile, { recursive: true, force: true, maxRetries: 5, retryDelay: 300 }); } catch (e) {}
  }
  results.sort((a, b) => `${a.name}${a.width}`.localeCompare(`${b.name}${b.width}`));
  return { dir, results, ok: results.every((r) => !r.bad.length) };
}

if (require.main === module) {
  const [file, ...groups] = process.argv.slice(2);
  if (!file || groups.some((g) => !GROUPS.includes(g))) { console.error(`node tools/page-check.js <demo.json> [${GROUPS.join(' ')}]`); process.exit(2); }
  pageCheck(JSON.parse(fs.readFileSync(file, 'utf8')), groups.length ? groups : GROUPS).then(({ dir, results, ok }) => {
    for (const r of results) console.log(`${r.name} @${r.width}: ${r.bad.join(' | ') || 'clean'}`);
    console.log(`pictures: ${dir}`);
    process.exit(ok ? 0 : 1);
  }).catch((e) => { console.error(e.message); process.exit(1); });
}
module.exports = { pageCheck, LEFT_JS, TIGHT_JS };
