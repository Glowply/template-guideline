#!/usr/bin/env node
/**
 * The real-store check (OWNER-RULES.txt rule 7): import a theme into a test
 * store the way the template picker does, fill the store with rough sample
 * content (real-store/rough-store.json), then look at it logged out at 1440
 * and 390 and report what broke.
 *
 *   node tools/real-store-check.js login <store-url>
 *       Opens Chrome on the store's sign-in page with the check's own profile
 *       (~/.glowply/real-store-chrome-<store host>). Sign in yourself (or open an
 *       Agent Connector login link in it), then close the window. The tool
 *       never sees a password; later runs reuse that signed-in profile.
 *
 *   With --ssh user@host the run signs itself in with a one-time WP-CLI
 *   magic login link made over SSH (your own key; needs wp-cli-login-server
 *   on the store), so no login step is needed. --wp-path: the WordPress
 *   folder on that host (default public_html).
 *
 *   node tools/real-store-check.js run <demo.json | library-url> <store-url> [--pass bare|busy|all] [--no-import] [--ssh user@host[:port] [--wp-path public_html]]
 *       1. Imports the template: on the store's own picker page it calls
 *          window.GlowplyOnboarding.importer.run() (glowply-builder-patch,
 *          onboarding/assets/import.js), the same code a merchant's pick
 *          runs, without the picker's analytics events. Works for inactive
 *          feed entries: it only needs the library URL.
 *       2. For each pass: deletes the products and categories it made last
 *          time (SKU rough-*, slug rough-*), creates the pass's ones, sets the
 *          store name and the «لسه معنديش» brand name in place of a logo.
 *          It refuses to run on a store that has products it didn't make.
 *       3. Logged out (a fresh browser context), home, shop, a product, the
 *          cart with one item and my-account at 1440 and 390: a full-page
 *          screenshot of each, and the automatic checks below.
 *       Writes real-store/runs/<slug>-<date>/report.md with the screenshots.
 *
 *   node tools/real-store-check.js shoot <url> [<url> …]
 *       Only step 3, on any pages (a library demo, a store): no sign-in, no
 *       changes anywhere.
 *
 * Automatic checks (what a script can see; the "does it still look cared
 * for" judgement stays with whoever reads the screenshots):
 *   - sideways scroll, and the elements sticking out;
 *   - text cut off: overflow hidden or an ellipsis on the element, or text
 *     running past an ancestor that clips it;
 *   - the store's name shortened in the page's own text (a character
 *     limit somewhere, not CSS: found «…Home S» on the first run);
 *   - broken images, and how many images are a placeholder (img only:
 *     a placeholder drawn in CSS, like empty category tiles, isn't counted);
 *   - Latin words on the page that aren't the store's or a product's name
 *     (on stores WooCommerce's own wording is Arabic, so English is a leak);
 *   - sections that render as empty boxes;
 *   - Store Setup's saved-font override (#glowply-store-fonts) on the page:
 *     a font choice outlives an import (TO-GO-OVER.txt), so the fonts in
 *     the screenshots may not be the theme's;
 *   - a non-200 page, or a page that sent the visitor to sign in.
 *
 * Needs Chrome and Node 22 or later (built-in WebSocket). CHROME=<path>
 * overrides the Chrome location. Paths are relative to ship-now/.
 */
'use strict';

const fs = require('fs');
const os = require('os');
const path = require('path');
const { spawn } = require('child_process');

const ROOT = path.resolve(__dirname, '..');
const LIBRARY = 'https://glowplylibrary.com';
// One Chrome profile per store, so a sign-in window left open on one store
// never blocks a run on another. `shoot` uses its own, signed in nowhere.
const profileFor = (store) => path.join(os.homedir(), '.glowply', 'real-store-chrome-' + (store ? new URL(store).host : 'shoot'));
const ROUGH = path.join(ROOT, 'real-store', 'rough-store.json');
const WIDTHS = [1440, 390];
const CHROME =
  process.env.CHROME ||
  [
    'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
    'C:\\Program Files (x86)\\Google\\Chrome\\Application\\chrome.exe',
    '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
    '/usr/bin/google-chrome',
  ].find((p) => fs.existsSync(p));

const sleep = (ms) => new Promise((r) => setTimeout(r, ms));
const withSlash = (u) => (u.endsWith('/') ? u : u + '/');

/* ------------------------------------------------------------ Chrome + CDP */

async function launchChrome({ headless, profile, url }) {
  if (!CHROME) throw new Error('Chrome not found; set CHROME=<path to chrome>');
  fs.mkdirSync(profile, { recursive: true });
  const portFile = path.join(profile, 'DevToolsActivePort');
  try { fs.unlinkSync(portFile); } catch (e) {}
  const args = [`--user-data-dir=${profile}`, '--no-first-run', '--no-default-browser-check', '--lang=ar'];
  if (headless) args.push('--headless=new', '--remote-debugging-port=0', '--hide-scrollbars', '--mute-audio');
  args.push(url || 'about:blank');
  const proc = spawn(CHROME, args, { stdio: 'ignore' });
  if (!headless) return { proc };
  for (let i = 0; i < 200; i++) {
    if (fs.existsSync(portFile)) {
      const [port, wsPath] = fs.readFileSync(portFile, 'utf8').trim().split(/\r?\n/);
      if (port && wsPath) return { proc, ws: `ws://127.0.0.1:${port}${wsPath}` };
    }
    await sleep(100);
  }
  proc.kill();
  throw new Error('Chrome did not start. Is another Chrome using ' + profile + '? Close it and retry.');
}

class CDP {
  constructor(url) {
    this.url = url;
    this.id = 0;
    this.pending = new Map();
    this.handlers = new Set();
  }
  open() {
    return new Promise((resolve, reject) => {
      this.ws = new WebSocket(this.url);
      this.ws.onopen = () => resolve();
      this.ws.onerror = () => reject(new Error('Could not connect to Chrome'));
      this.ws.onmessage = (m) => {
        const msg = JSON.parse(m.data);
        if (msg.id && this.pending.has(msg.id)) {
          const { resolve: ok, reject: fail, method } = this.pending.get(msg.id);
          this.pending.delete(msg.id);
          if (msg.error) fail(new Error(method + ': ' + msg.error.message));
          else ok(msg.result);
        } else if (msg.method) {
          for (const h of this.handlers) h(msg);
        }
      };
    });
  }
  send(method, params = {}, sessionId) {
    const id = ++this.id;
    this.ws.send(JSON.stringify({ id, method, params, ...(sessionId ? { sessionId } : {}) }));
    return new Promise((resolve, reject) => this.pending.set(id, { resolve, reject, method }));
  }
  waitFor(method, sessionId, timeout = 60000) {
    return new Promise((resolve, reject) => {
      const h = (msg) => {
        if (msg.method === method && msg.sessionId === sessionId) { done(); resolve(msg.params); }
      };
      const t = setTimeout(() => { done(); reject(new Error('Timed out waiting for ' + method)); }, timeout);
      const done = () => { clearTimeout(t); this.handlers.delete(h); };
      this.handlers.add(h);
    });
  }
  close() { try { this.ws.close(); } catch (e) {} }
}

async function newPage(cdp, browserContextId) {
  const { targetId } = await cdp.send('Target.createTarget', { url: 'about:blank', ...(browserContextId ? { browserContextId } : {}) });
  const { sessionId } = await cdp.send('Target.attachToTarget', { targetId, flatten: true });
  await cdp.send('Page.enable', {}, sessionId);
  await cdp.send('Runtime.enable', {}, sessionId);
  return {
    sessionId,
    targetId,
    async goto(url, timeout = 90000) {
      const loaded = cdp.waitFor('Page.loadEventFired', sessionId, timeout);
      const r = await cdp.send('Page.navigate', { url }, sessionId);
      if (r.errorText) throw new Error(r.errorText + ' — ' + url);
      await loaded;
    },
    async eval(expression, timeout = 60000) {
      const run = cdp.send('Runtime.evaluate', { expression, awaitPromise: true, returnByValue: true }, sessionId).then((r) => {
        if (r.exceptionDetails) {
          const ex = r.exceptionDetails.exception;
          throw new Error((ex && (ex.description || ex.value)) || r.exceptionDetails.text);
        }
        return r.result.value;
      });
      return Promise.race([run, sleep(timeout).then(() => { throw new Error('Timed out in the page after ' + timeout / 1000 + 's'); })]);
    },
    close() { return cdp.send('Target.closeTarget', { targetId }); },
  };
}

/* ------------------------------------------------------- the page checks */

const SETTLE_JS = `(async () => {
  const s = (ms) => new Promise((r) => setTimeout(r, ms));
  for (let y = 0; y < document.documentElement.scrollHeight; y += Math.round(innerHeight * 0.8)) { scrollTo(0, y); await s(150); }
  scrollTo(0, 0);
  await s(500);
  await Promise.all([...document.images].filter((i) => !i.complete).map((i) => new Promise((r) => { i.addEventListener('load', r); i.addEventListener('error', r); setTimeout(r, 15000); })));
  if (document.fonts && document.fonts.ready) await document.fonts.ready;
  await s(300);
  return true;
})()`;

function checkJs(allowLatin, storeName) {
  return `(() => {
  const allow = new Set(${JSON.stringify(allowLatin.map((w) => w.toLowerCase()))});
  const storeName = ${JSON.stringify(storeName || '')};
  const vw = document.documentElement.clientWidth;
  // The page's own box: on a phone Chrome zooms out to fit anything wider, so
  // screen coordinates shift; the root element keeps the real screen width.
  const H = document.documentElement.getBoundingClientRect();
  const outside = (r) => r.right > H.right + 1 || r.left < H.left - 1;
  const nav = performance.getEntriesByType('navigation')[0];
  const out = {
    url: location.href,
    status: nav && nav.responseStatus ? nav.responseStatus : 0,
    signIn: /wp-login\\.php/.test(location.href),
    sideways: 0, sticking: [], clipped: [], clamped: [], broken: [], slow: [], placeholders: 0, english: {}, srEnglish: 0, empty: [], nameCut: [],
    storeFonts: !!document.getElementById('glowply-store-fonts'),
  };
  const isVisible = (el) => {
    const r = el.getBoundingClientRect();
    if (r.width < 1 || r.height < 1) return false;
    const cs = getComputedStyle(el);
    return cs.visibility !== 'hidden' && cs.display !== 'none' && Number(cs.opacity) > 0.01;
  };
  // Screen-reader-only text and skip links: 1px boxes, clipped boxes, or parked off screen.
  const srOnly = (el) => {
    for (let a = el, i = 0; a && a !== document.body && i < 4; a = a.parentElement, i++) {
      const r = a.getBoundingClientRect();
      const cs = getComputedStyle(a);
      if ((r.width <= 2 && r.height <= 2) || (cs.clip && cs.clip !== 'auto') || /inset\\(50%|rect\\(0/.test(cs.clipPath)) return true;
      if (cs.position === 'absolute' || cs.position === 'fixed') {
        if (r.right < H.left || r.left > H.right || r.bottom < H.top) return true;
      }
    }
    return false;
  };
  const label = (el) => {
    let s = el.tagName.toLowerCase();
    if (el.id) s += '#' + el.id;
    const c = [...el.classList].filter((x) => !/^(is-|has-)/.test(x)).slice(0, 2).join('.');
    if (c) s += '.' + c;
    return s;
  };
  const snippet = (el) => (el.innerText || el.textContent || '').replace(/\\s+/g, ' ').trim().slice(0, 90);

  const sw = document.documentElement.scrollWidth;
  if (sw > vw + 1) out.sideways = sw - vw;

  const all = [...document.body.querySelectorAll('*')].filter((el) => !el.closest('script,style,noscript,template,svg,[aria-hidden="true"]'));
  const clips = (cs) => /hidden|clip/.test(cs.overflowX) || /hidden|clip/.test(cs.overflowY);
  for (const el of all) {
    if (!isVisible(el)) continue;
    const r = el.getBoundingClientRect();
    if (out.sideways && outside(r)) {
      const p = el.parentElement && el.parentElement.getBoundingClientRect();
      if ((!p || !outside(p)) && out.sticking.length < 8) out.sticking.push({ el: label(el), by: Math.round(Math.max(r.right - H.right, H.left - r.left)) + 'px', text: snippet(el).slice(0, 50) });
    }
    const ownText = [...el.childNodes].some((n) => n.nodeType === 3 && n.textContent.trim());
    if (!ownText || srOnly(el)) continue;
    const cs = getComputedStyle(el);
    const clamp = cs.webkitLineClamp && cs.webkitLineClamp !== 'none';
    if (clamp && el.scrollHeight > el.clientHeight + 2) { out.clamped.push({ el: label(el), text: snippet(el) }); continue; }
    if ((/hidden|clip/.test(cs.overflowX) || cs.textOverflow === 'ellipsis') && el.scrollWidth > el.clientWidth + 2) { out.clipped.push({ el: label(el), how: 'own width', text: snippet(el) }); continue; }
    if (/hidden|clip/.test(cs.overflowY) && el.scrollHeight > el.clientHeight + 4) { out.clipped.push({ el: label(el), how: 'own height', text: snippet(el) }); continue; }
    let a = el.parentElement;
    for (let i = 0; a && a !== document.body && i < 8; i++, a = a.parentElement) {
      const acs = getComputedStyle(a);
      if (!clips(acs)) continue;
      const ar = a.getBoundingClientRect();
      if (r.right > ar.right + 2 || r.left < ar.left - 2 || r.bottom > ar.bottom + 2) {
        out.clipped.push({ el: label(el), how: 'cut by ' + label(a), text: snippet(el) });
      }
      break;
    }
  }

  for (const img of document.images) {
    if (!isVisible(img)) continue;
    const src = img.currentSrc || img.src || '';
    if (/placeholder/i.test(src)) out.placeholders++;
    else if (!src || (img.complete && img.naturalWidth === 0)) out.broken.push(src || label(img));
    else if (!img.complete) out.slow.push(src);
  }

  const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
  const seen = (word) => { if (!allow.has(word.toLowerCase())) out.english[word] = (out.english[word] || 0) + 1; };
  for (let n = walker.nextNode(); n; n = walker.nextNode()) {
    const p = n.parentElement;
    if (!p || p.closest('script,style,noscript,template,[aria-hidden="true"]') || !isVisible(p)) continue;
    const words = n.textContent.match(/[A-Za-z][A-Za-z'’-]{2,}/g) || [];
    if (srOnly(p)) { words.forEach((w) => { if (!allow.has(w.toLowerCase())) out.srEnglish++; }); continue; }
    words.forEach(seen);
  }
  document.querySelectorAll('input[placeholder],textarea[placeholder]').forEach((i) => {
    if (isVisible(i)) (i.placeholder.match(/[A-Za-z][A-Za-z'’-]{2,}/g) || []).forEach(seen);
  });

  // The store's name shortened in the page's own text (a character limit, not CSS):
  // visible text that starts like the name but stops before its end.
  if (storeName.length > 12) {
    const head = storeName.slice(0, 10);
    const w2 = document.createTreeWalker(document.body, NodeFilter.SHOW_ELEMENT);
    for (let el = w2.nextNode(); el; el = w2.nextNode()) {
      if (el.children.length && [...el.children].some((c) => (c.innerText || '').includes(head))) continue;
      const t = (el.innerText || '').replace(/\\s+/g, ' ').trim();
      if (!t.startsWith(head) || t.includes(storeName) || !isVisible(el) || srOnly(el)) continue;
      const cut = t.replace(/[.…]+$/, '');
      if (storeName.startsWith(cut)) out.nameCut.push({ el: label(el), shown: t, chars: cut.length });
    }
    out.nameCut = out.nameCut.slice(0, 5);
  }

  const media = 'img,svg,video,iframe,canvas,picture,input,select,textarea,button';
  const hasPaint = (el) => [el, ...el.querySelectorAll('*')].some((x) => getComputedStyle(x).backgroundImage !== 'none');
  for (const sec of document.querySelectorAll('section, .bde-section')) {
    if (!isVisible(sec)) continue;
    const h = sec.getBoundingClientRect().height;
    if (h < 48) continue;
    if ((sec.innerText || '').trim()) continue;
    if ([...sec.querySelectorAll(media)].some(isVisible)) continue;
    if (hasPaint(sec)) continue;
    out.empty.push({ el: label(sec), height: Math.round(h) + 'px' });
  }
  out.clipped = out.clipped.slice(0, 25);
  out.clamped = out.clamped.slice(0, 25);
  return out;
})()`;
}

async function shoot(cdp, contextId, url, width, file, allowLatin, storeName) {
  const page = await newPage(cdp, contextId);
  try {
    const mobile = width < 768;
    await cdp.send('Emulation.setDeviceMetricsOverride', { width, height: mobile ? 844 : 900, deviceScaleFactor: 1, mobile }, page.sessionId);
    await cdp.send('Emulation.setTouchEmulationEnabled', { enabled: mobile }, page.sessionId);
    await page.goto(url);
    await sleep(1200);
    await page.eval(SETTLE_JS, 90000);
    const found = await page.eval(checkJs(allowLatin, storeName));
    const { cssContentSize } = await cdp.send('Page.getLayoutMetrics', {}, page.sessionId);
    const height = Math.min(Math.ceil(cssContentSize.height), 16000);
    // A page exactly as tall as the window comes out shifted sideways in the picture, with a blank
    // strip on the left. One pixel less window avoids it.
    const windowHeight = mobile ? 844 : 900;
    if (height <= windowHeight) await cdp.send('Emulation.setDeviceMetricsOverride', { width, height: height - 1, deviceScaleFactor: 1, mobile }, page.sessionId);
    const shot = await cdp.send('Page.captureScreenshot', { format: 'jpeg', quality: 78, captureBeyondViewport: true, clip: { x: 0, y: 0, width, height, scale: 1 } }, page.sessionId);
    fs.writeFileSync(file, Buffer.from(shot.data, 'base64'));
    return { ...found, width, height, file };
  } finally {
    await page.close().catch(() => {});
  }
}

/* --------------------------------------------- store: import + content */

// Runs in the signed-in store page. REST calls with the cookie + a fresh
// wp_rest nonce from WordPress's own rest-nonce action.
const API_JS = `window.__rsApi = window.__rsApi || (async (method, route, body) => {
  if (!window.__rsNonce) {
    const ajax = (window.glowplyOnboarding && window.glowplyOnboarding.ajaxUrl) || (location.origin + '/wp-admin/admin-ajax.php');
    const n = await (await fetch(ajax + '?action=rest-nonce', { credentials: 'same-origin' })).text();
    if (!n || n === '0' || n.length > 20) throw new Error('Not signed in as an admin (no REST nonce). Run the login step.');
    window.__rsNonce = n.trim();
  }
  const base = (document.querySelector('link[rel="https://api.w.org/"]') || {}).href || (location.origin + '/wp-json/');
  const r = await fetch(base + route, { method, credentials: 'same-origin', headers: { 'X-WP-Nonce': window.__rsNonce, 'Content-Type': 'application/json' }, body: body ? JSON.stringify(body) : undefined });
  const t = await r.text();
  let j; try { j = JSON.parse(t); } catch (e) { j = t; }
  if (!r.ok) { const e = new Error(method + ' ' + route + ' → ' + r.status + ' ' + String((j && j.message) || t).slice(0, 200)); e.status = r.status; throw e; }
  return j;
})`;

async function api(page, method, route, body) {
  return page.eval(`${API_JS}; window.__rsApi(${JSON.stringify(method)}, ${JSON.stringify(route)}, ${JSON.stringify(body || null)})`, 180000);
}

/**
 * --ssh: a one-time WP-CLI magic login link (wp login create, from the
 * wp-cli-login-server plugin) for the store's first administrator, made over
 * SSH with the caller's own key. No password is involved and the link is
 * never printed; it expires after 5 minutes and works once.
 */
function sshLoginLink(target, wpPath) {
  const { execFileSync } = require('child_process');
  const m = /^([^@\s]+@[^:\s]+)(?::(\d+))?$/.exec(target || '');
  if (!m) throw new Error('--ssh takes user@host or user@host:port');
  const remote = `cd ${wpPath} && wp login create "$(wp user list --role=administrator --field=ID --orderby=ID --number=1)" --expires=300 --url-only`;
  const out = execFileSync('ssh', ['-o', 'BatchMode=yes', '-o', 'ConnectTimeout=20', '-p', m[2] || '22', m[1], remote], { encoding: 'utf8', stdio: ['ignore', 'pipe', 'pipe'] });
  const link = out.trim().split(/\r?\n/).pop();
  if (!/^https?:\/\//.test(link)) throw new Error('wp login create gave no link: ' + out.trim().slice(0, 200));
  return link;
}

async function openSignedIn(cdp, store, opts = {}) {
  const page = await newPage(cdp);
  if (opts.ssh) {
    console.log('Signing in with a one-time login link over SSH …');
    await page.goto(sshLoginLink(opts.ssh, opts.wpPath || 'public_html'));
  }
  await page.goto(store + '?breakdance=onboarding-app#/templates');
  const at = await page.eval('location.href');
  if (/wp-login\.php/.test(at)) throw new Error('The check\'s Chrome profile is not signed in to ' + store + '. Run: node tools/real-store-check.js login ' + store);
  for (let i = 0; i < 100; i++) {
    if (await page.eval('!!(window.GlowplyOnboarding && window.GlowplyOnboarding.importer)')) return page;
    await sleep(200);
  }
  throw new Error('The picker page loaded but its importer did not (is glowply-builder-patch on this store?)');
}

async function runImport(page, template) {
  const provider = { name: template.name, url: template.url, type: 'complete_site', fullSiteImportEnabled: true, categories: ['ecommerce'], meta: { thumbnailUrl: '' } };
  const js = `(async () => {
    const im = window.GlowplyOnboarding.importer;
    const steps = [];
    try {
      await im.BD.designProviders();
      const r = await im.run(${JSON.stringify(provider)}, { step: (k) => steps.push(k) });
      return { ok: true, steps, homepage: r.homepage && r.homepage.postId, pages: (r.pages || []).length, warnings: r.warnings || [] };
    } catch (e) {
      return { ok: false, steps, error: String(e && e.message), step: e && e.step, code: e && e.code, changedSite: !!(e && e.changedSite) };
    }
  })()`;
  return page.eval(js, 15 * 60 * 1000);
}

async function applyPass(page, rough, passName) {
  const pass = rough.passes[passName];
  const log = [];
  const products = await api(page, 'GET', 'wc/v3/products?per_page=100&status=any&_fields=id,sku,name');
  const foreign = products.filter((p) => !String(p.sku || '').startsWith('rough-'));
  if (foreign.length) {
    throw new Error(`The store has ${foreign.length} product(s) the check didn't make (${foreign.slice(0, 3).map((p) => p.name).join('، ')}…). It only runs on a test store with no products of its own.`);
  }
  if (products.length) {
    await api(page, 'POST', 'wc/v3/products/batch', { delete: products.map((p) => p.id) });
    log.push(`deleted ${products.length} product(s) from the last run`);
  }
  const cats = await api(page, 'GET', 'wc/v3/products/categories?per_page=100&_fields=id,slug');
  for (const c of cats.filter((c) => c.slug.startsWith('rough-'))) await api(page, 'DELETE', `wc/v3/products/categories/${c.id}?force=true`);

  const catIds = {};
  for (const c of pass.categories) {
    const made = await api(page, 'POST', 'wc/v3/products/categories', { name: c.name, slug: `rough-${passName}-${c.key}` });
    catIds[c.key] = made.id;
  }

  // Reuse photos the store already sideloaded on an earlier run.
  const photoIds = {};
  for (const file of [...new Set(pass.products.map((p) => p.photo).filter(Boolean))]) {
    const base = file.replace(/\.[a-z]+$/i, '');
    const found = await api(page, 'GET', `wp/v2/media?search=${encodeURIComponent(base)}&per_page=10&_fields=id,source_url`);
    const hit = found.find((m) => String(m.source_url).includes(base));
    if (hit) photoIds[file] = hit.id;
  }

  const create = pass.products.map((p, i) => ({
    name: p.name,
    sku: `rough-${passName}-${i + 1}`,
    type: 'simple',
    status: 'publish',
    regular_price: String(p.price),
    ...(p.sale_price ? { sale_price: String(p.sale_price) } : {}),
    featured: !!p.featured,
    categories: [{ id: catIds[p.category] }],
    images: p.photo ? [photoIds[p.photo] ? { id: photoIds[p.photo] } : { src: rough.photo_base + p.photo }] : [],
    short_description: p.short_description || '',
  }));
  const res = await api(page, 'POST', 'wc/v3/products/batch', { create });
  const failed = (res.create || []).filter((r) => r.error);
  if (failed.length) throw new Error('Some products were not created: ' + failed.map((f) => f.error.message).join('; '));
  log.push(`created ${res.create.length} products in ${pass.categories.length} categor${pass.categories.length === 1 ? 'y' : 'ies'}`);

  await api(page, 'POST', 'wp/v2/settings', { title: pass.store_name });
  try {
    await api(page, 'POST', 'glowply/v1/store-setup/brand-name', { text: pass.store_name });
    log.push(`store name and brand name (no logo): ${pass.store_name}`);
  } catch (e) {
    log.push(`store name set; brand name not set (${e.message}), so the header shows whatever logo the store has`);
  }
  const first = res.create.find((r) => r.permalink) || {};
  return { log, firstProduct: first.permalink || '', firstProductId: first.id || 0 };
}

/* ----------------------------------------------------------- the report */

function findingLines(f) {
  const lines = [];
  if (f.status && f.status !== 200) lines.push(`page answered ${f.status}`);
  if (f.signIn) lines.push('sent the visitor to sign in');
  if (f.sideways) lines.push(`scrolls sideways by ${f.sideways}px: ` + f.sticking.map((s) => `\`${s.el}\` +${s.by}${s.text ? ` «${s.text}»` : ''}`).join(', '));
  f.clipped.forEach((c) => lines.push(`text cut off (${c.how}): \`${c.el}\` «${c.text}»`));
  if (f.clamped.length) lines.push(`${f.clamped.length} text block(s) shortened on purpose (line clamp), e.g. «${f.clamped[0].text}»`);
  f.broken.forEach((b) => lines.push(`broken image: ${b}`));
  f.slow.forEach((b) => lines.push(`photo still loading after 15 seconds, so it's missing from the picture: ${b}`));
  if (f.placeholders) lines.push(`${f.placeholders} placeholder photo(s)`);
  const eng = Object.entries(f.english).sort((a, b) => b[1] - a[1]);
  if (eng.length) lines.push('English on the page: ' + eng.slice(0, 15).map(([w, n]) => (n > 1 ? `${w} ×${n}` : w)).join(', '));
  if (f.srEnglish) lines.push(`${f.srEnglish} English word(s) only screen readers hear (skip link, price labels)`);
  (f.nameCut || []).forEach((n) => lines.push(`store name cut to ${n.chars} characters: \`${n.el}\` «${n.shown}»`));
  f.empty.forEach((e) => lines.push(`empty-looking section \`${e.el}\` (${e.height})`));
  if (f.storeFonts) lines.push('Store Setup font override present: fonts may not be the theme\'s');
  return lines;
}

function allowedLatin(rough, passName) {
  const words = new Set(['EGP', 'Glowply']);
  const pass = passName && rough.passes[passName];
  const texts = pass ? [pass.store_name, ...pass.products.map((p) => p.name)] : [];
  texts.forEach((t) => (t.match(/[A-Za-z][A-Za-z'’-]{2,}/g) || []).forEach((w) => words.add(w)));
  return [...words];
}

async function shootAll(cdp, pages, dir, allowLatin, prefix, storeName) {
  const { browserContextId } = await cdp.send('Target.createBrowserContext', { disposeOnDetach: true });
  const results = [];
  try {
    for (const p of pages) {
      for (const w of WIDTHS) {
        const file = path.join(dir, `${prefix}${p.key}-${w}.jpg`);
        process.stdout.write(`  ${p.key} @${w} … `);
        try {
          const r = await shoot(cdp, browserContextId, p.url, w, file, allowLatin, storeName);
          const lines = findingLines(r);
          console.log(lines.length ? `${lines.length} finding(s)` : 'clean');
          results.push({ page: p, ...r, lines });
        } catch (e) {
          console.log('failed: ' + e.message);
          results.push({ page: p, width: w, file: '', lines: ['could not load: ' + e.message] });
        }
      }
    }
  } finally {
    await cdp.send('Target.disposeBrowserContext', { browserContextId }).catch(() => {});
  }
  return results;
}

function writeReport(dir, head, sections) {
  const md = [head.join('\n'), ''];
  for (const s of sections) {
    md.push(`## ${s.title}`, '');
    if (s.notes && s.notes.length) md.push(...s.notes.map((n) => `- ${n}`), '');
    for (const r of s.results) {
      md.push(`### ${r.page.key} @${r.width}${r.url ? ` — ${r.url}` : ''}`);
      md.push(r.lines.length ? r.lines.map((l) => `- ${l}`).join('\n') : '- nothing the script can see');
      if (r.file) md.push('', `![${r.page.key} ${r.width}](${path.basename(r.file)})`);
      md.push('');
    }
  }
  const file = path.join(dir, 'report.md');
  fs.writeFileSync(file, md.join('\n'));
  return file;
}

function runDir(slug) {
  const stamp = new Date().toISOString().slice(0, 16).replace(/[:T]/g, '-');
  const dir = path.join(ROOT, 'real-store', 'runs', `${slug}-${stamp}`);
  fs.mkdirSync(dir, { recursive: true });
  return dir;
}

/* ------------------------------------------------------------- commands */

function resolveTemplate(arg) {
  if (/^https?:\/\//.test(arg)) {
    const url = withSlash(arg);
    return { name: new URL(url).pathname.replace(/\//g, '') || 'template', url, slug: new URL(url).pathname.replace(/\//g, '') || 'template' };
  }
  const demo = JSON.parse(fs.readFileSync(path.resolve(ROOT, arg), 'utf8'));
  if (!demo.slug) throw new Error(arg + ' has no slug');
  return { name: (demo.picker && demo.picker.name) || demo.slug, url: `${LIBRARY}/${demo.slug}/`, slug: demo.slug };
}

async function cmdLogin(store) {
  if (!store) throw new Error('usage: login <store-url>');
  store = withSlash(store);
  await launchChrome({ headless: false, profile: profileFor(store), url: store + 'wp-login.php?redirect_to=' + encodeURIComponent(store + 'wp-admin/') });
  console.log(`Chrome is open on ${store} with the check's own profile (${profileFor(store)}).`);
  console.log('Sign in there yourself, or open an Agent Connector login link in that window, then close Chrome.');
}

async function withBrowser(store, fn) {
  const { proc, ws } = await launchChrome({ headless: true, profile: profileFor(store) });
  const cdp = new CDP(ws);
  try {
    await cdp.open();
    return await fn(cdp);
  } finally {
    cdp.close();
    proc.kill();
  }
}

async function cmdShoot(urls) {
  if (!urls.length) throw new Error('usage: shoot <url> [<url> …]');
  const rough = JSON.parse(fs.readFileSync(ROUGH, 'utf8'));
  const dir = runDir('shoot');
  const pages = urls.map((u, i) => ({ key: `page${i + 1}`, url: u }));
  const results = await withBrowser(null, (cdp) => shootAll(cdp, pages, dir, allowedLatin(rough, null), ''));
  const file = writeReport(dir, ['# Page check', '', `Logged out, ${new Date().toISOString()}. No store was changed.`], [{ title: 'Pages', results }]);
  console.log('\nReport: ' + file);
}

async function cmdRun(templateArg, store, opts) {
  if (!templateArg || !store) throw new Error('usage: run <demo.json | library-url> <store-url> [--pass bare|busy|all] [--no-import] [--ssh user@host[:port] [--wp-path public_html]]');
  store = withSlash(store);
  const template = resolveTemplate(templateArg);
  const rough = JSON.parse(fs.readFileSync(ROUGH, 'utf8'));
  const passes = opts.pass === 'all' || !opts.pass ? Object.keys(rough.passes) : [opts.pass];
  passes.forEach((p) => { if (!rough.passes[p]) throw new Error('no pass "' + p + '" in rough-store.json'); });
  const dir = runDir(template.slug);
  const head = [`# Real-store check: ${template.name}`, '', `- Template: ${template.url}`, `- Store: ${store}`, `- Run: ${new Date().toISOString()}`];
  const sections = [];

  await withBrowser(store, async (cdp) => {
    const admin = await openSignedIn(cdp, store, opts);
    const before = await api(admin, 'GET', 'wp/v2/settings').catch(() => ({}));
    head.push(`- Store name before the run: ${before.title || '(unknown)'} (the run leaves the last pass's name and brand name in place)`);

    if (opts.import !== false) {
      console.log(`Importing ${template.url} into ${store} …`);
      const r = await runImport(admin, template);
      if (!r.ok) {
        head.push('', `**Import failed** at step "${r.step}" (${r.code || 'no code'}): ${r.error}. ${r.changedSite ? 'The store was partly changed.' : 'Nothing on the store changed.'}`);
        writeReport(dir, head, sections);
        throw new Error('Import failed at ' + r.step + ': ' + r.error);
      }
      head.push(`- Import: done (${r.steps.filter((s, i, a) => a.indexOf(s) === i).join(' → ')}), home page ${r.homepage}, ${r.pages} page(s)${r.warnings.length ? ', warnings: ' + r.warnings.join(', ') : ''}`);
      console.log('Imported.');
    } else {
      head.push('- Import: skipped (--no-import); the store keeps its current template');
    }

    for (const passName of passes) {
      console.log(`Pass "${passName}": loading the rough content …`);
      const applied = await applyPass(admin, rough, passName);
      // Logged-out add-to-cart for the cart page goes through the URL parameter.
      const pages = [
        { key: 'home', url: store },
        { key: 'shop', url: store + 'shop/' },
        ...(applied.firstProduct ? [{ key: 'product', url: applied.firstProduct }] : []),
        ...(applied.firstProductId ? [{ key: 'cart', url: store + 'cart/?add-to-cart=' + applied.firstProductId }] : []),
        { key: 'my-account', url: store + 'my-account/' },
      ];
      const results = await shootAll(cdp, pages, dir, allowedLatin(rough, passName), passName + '-', rough.passes[passName].store_name);
      sections.push({ title: `Pass "${passName}": ${rough.passes[passName].about}`, notes: applied.log, results });
    }
    await admin.close().catch(() => {});
  });

  const file = writeReport(dir, head, sections);
  const total = sections.reduce((n, s) => n + s.results.reduce((m, r) => m + r.lines.length, 0), 0);
  console.log(`\n${total} finding(s). Report: ${file}`);
}

async function main() {
  const [cmd, ...rest] = process.argv.slice(2);
  const flags = {};
  const args = [];
  for (let i = 0; i < rest.length; i++) {
    if (rest[i] === '--pass') flags.pass = rest[++i];
    else if (rest[i] === '--no-import') flags.import = false;
    else if (rest[i] === '--ssh') flags.ssh = rest[++i];
    else if (rest[i] === '--wp-path') flags.wpPath = rest[++i];
    else args.push(rest[i]);
  }
  if (cmd === 'login') return cmdLogin(args[0]);
  if (cmd === 'run') return cmdRun(args[0], args[1], flags);
  if (cmd === 'shoot') return cmdShoot(args);
  console.error('usage:\n  node tools/real-store-check.js login <store-url>\n  node tools/real-store-check.js run <demo.json | library-url> <store-url> [--pass bare|busy|all] [--no-import] [--ssh user@host[:port] [--wp-path public_html]]\n  node tools/real-store-check.js shoot <url> [<url> …]');
  process.exitCode = 1;
}

if (require.main === module) {
  main().catch((e) => {
    console.error('\n' + e.message);
    process.exitCode = 1;
  }).finally(() => {
    // Chrome's connection sometimes never reports closing, which kept a finished check running.
    if (process.argv[2] !== 'login') setTimeout(() => process.exit(), 1000);
  });
} else {
  module.exports = { launchChrome, CDP, newPage, checkJs, SETTLE_JS, profileFor };
}
