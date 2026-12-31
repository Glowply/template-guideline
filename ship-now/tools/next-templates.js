#!/usr/bin/env node
/**
 * Which templates to build next, by the owner's rules 8, 9 and 10.
 *
 *   node tools/next-templates.js [how many, default 3]
 *   node tools/next-templates.js 3 --start      the automatic builder: also marks a run as started
 *   node tools/next-templates.js --done         the automatic builder: its run is over
 *
 * Reads, and changes nothing:
 *   glowply.com             how many templates each store category still needs (next-templates.php)
 *   glowplylibrary.com      the designs in the picker, on and off
 *   this project            which layout every design is built on
 *
 * Prints JSON: {ready, why, needed, picks: [...], skipped: [...]}. Build only when `ready` is true.
 * A pick is one category that needs a template, the picker type it goes under, the layouts no design of
 * that type uses yet, and the designs already there. A category gets one pick a run, so a day's designs
 * are for different shops.
 *
 * --start answers "not ready" while another run is going: the mark (~/.glowply/auto-build.lock) counts
 * for four hours, so a run that broke off doesn't stop the next day's.
 *
 * The two SSH logins (user@host, one line each) are in ~/.glowply/main-ssh.txt and library-ssh.txt.
 */
const fs = require('fs');
const os = require('os');
const path = require('path');
const { spawnSync } = require('child_process');
const { readRecord } = require('./layout-list.js');

/** Rule 8, the owner's block list. Only the owner changes it. */
const BLOCKED = /smok|hookah|shisha|vape|vaping|tobacco|cigar|lingerie|underwear|شيش[ةه]|معسل|دخان|تدخين|سجاي|فيب|لانجيري|ملابس داخلية/i;
/** A category that mixes blocked and allowed things: only the allowed ones, in these words. */
const ONLY = { 'lingerie-homewear': 'Robes, pyjamas and slippers only, with nobody wearing them (rule 8). No lingerie, no underwear.' };

/** The picker type (the feed's category) of each category at the top of the tree, and of those that differ from their parent. */
const TYPE = {
  'health-pharmacy': 'health', 'beauty-personal-care': 'skincare', 'food-grocery': 'dessert', 'education-training': 'education',
  'accessories-jewelry': 'jewelry', 'fashion-clothing': 'fashion', 'shoes-bags': 'shoes', electronics: 'technology',
  'home-furniture': 'homedecor', 'gifts-handmade': 'handmade', automotive: 'automotive', 'books-stationery': 'books',
  'pet-supplies': 'pets', 'tools-equipment': 'tools', services: 'services', 'agriculture-animal-feed': 'garden',
  'building-finishing': 'tools', toys: 'toys', perfume: 'perfumes', 'party-supplies': 'toys', 'kids-clothing': 'kids',
};

const slugOf = (url) => new URL(url).pathname.split('/').filter(Boolean)[0] || '';

function ssh(file, command, input) {
  const at = path.join(os.homedir(), '.glowply', file);
  const login = fs.readFileSync(at, 'utf8').trim();
  if (!/^[\w.-]+@[\w.-]+$/.test(login)) throw new Error(`${at}: one line, user@host`);
  const r = spawnSync('ssh', ['-o', 'BatchMode=yes', '-o', 'ConnectTimeout=30', login, `cd ~/public_html && ${command}`], { input: input || '', encoding: 'utf8', timeout: 120000, maxBuffer: 16 << 20 });
  if (r.error || r.status !== 0) throw new Error(`${file}: ${(r.error && r.error.message) || r.stderr.trim().slice(-400) || `exit ${r.status}`}`);
  return JSON.parse(r.stdout.slice(r.stdout.indexOf('{')));
}

function readGap() {
  return ssh('main-ssh.txt', 'wp eval-file -', fs.readFileSync(path.join(__dirname, 'next-templates.php'), 'utf8'));
}

/** Every full design in the picker's list, on or off: {slug, type, name, on}. */
function readDesigns() {
  const { websites } = ssh('library-ssh.txt', 'wp --url=https://glowplylibrary.com/ --user=glowply eval-file -',
    '<?php $r = wp_get_ability("glowply/list-websites")->execute([]); echo wp_json_encode(is_wp_error($r) ? ["websites" => null] : ["websites" => $r["entries"] ?? null]);');
  if (!Array.isArray(websites)) throw new Error('the library did not give its list of designs');
  return websites.filter((w) => w.type === 'complete_site').map((w) => ({ slug: slugOf(w.url), name: w.name, on: w.active, types: w.categories.filter((c) => c !== 'ecommerce') }));
}

/** The rules, apart from any reading, so they can be tested. */
function choose(gap, designs, layouts, howMany) {
  const layoutOf = new Map(layouts.flatMap((l) => l.designs.map((d) => [d.slug, l.id])));
  const out = { ready: false, why: '', needed: gap.add_total, picks: [], skipped: [] };
  if (!gap.ok) return { ...out, why: `glowply.com could not read the design list: ${gap.error || 'no answer'}` };
  // An unmatched design is counted nowhere, so every number would ask for more than is needed.
  if (gap.unmatched.length) return { ...out, why: `${gap.unmatched.length} designs are not matched to a store category yet (the daily "Glowply store categories" task does it)`, unmatched: gap.unmatched };
  const lost = designs.filter((d) => d.on && !layoutOf.has(d.slug)).map((d) => d.slug);
  if (lost.length) return { ...out, why: `no layout is recorded for: ${lost.join(', ')}`, unknown_layout: lost };

  const taken = {}; // picker type → layouts given out in this run
  for (const need of gap.needs) {
    if (out.picks.length >= howMany) break;
    const only = ONLY[need.key];
    if (!only && BLOCKED.test(`${need.key} ${need.en} ${need.ar}`)) { out.skipped.push({ key: need.key, why: 'on the owner\'s block list' }); continue; }
    const type = TYPE[need.key] || TYPE[need.root];
    if (!type) { out.skipped.push({ key: need.key, why: `no picker type for the new category "${need.root}": add it (AUTO-BUILD.md, "A new category")` }); continue; }
    const there = designs.filter((d) => d.types.includes(type));
    const used = new Set([...there.map((d) => layoutOf.get(d.slug)).filter(Boolean), ...(taken[type] || [])]);
    const free = layouts.map((l) => l.id).filter((id) => !used.has(id));
    if (!free.length) { out.skipped.push({ key: need.key, why: `every layout is already used in "${type}": it needs a new layout` }); continue; }
    out.picks.push({ ...need, type, ...(only ? { only } : {}), free_layouts: free, there: there.map((d) => `${d.slug} (${layoutOf.get(d.slug) || '?'}${d.on ? '' : ', off'}) ${d.name}`) });
  }
  return { ...out, ready: out.picks.length > 0, why: out.picks.length ? '' : (gap.add_total ? 'nothing that may be built: see skipped' : 'every category has the templates it needs') };
}

const LOCK = path.join(os.homedir(), '.glowply', 'auto-build.lock');
const running = (now = Date.now()) => fs.existsSync(LOCK) && now - fs.statSync(LOCK).mtimeMs < 4 * 3600e3;

if (require.main === module) {
  const start = process.argv.includes('--start');
  if (process.argv.includes('--done')) { fs.rmSync(LOCK, { force: true }); console.log('run closed'); process.exit(0); }
  if (start && running()) { console.log(JSON.stringify({ ready: false, why: `another run started at ${fs.readFileSync(LOCK, 'utf8')} and is not over`, picks: [] })); process.exit(0); }
  try {
    const howMany = Math.min(5, Math.max(1, Number(process.argv[2]) || 3));
    const answer = choose(readGap(), readDesigns(), readRecord().layouts, howMany);
    if (start && (answer.ready || answer.skipped.length)) fs.writeFileSync(LOCK, new Date().toISOString());
    console.log(JSON.stringify(answer, null, 1));
  } catch (e) {
    console.log(JSON.stringify({ ready: false, why: e.message, picks: [] }));
    process.exit(1);
  }
}
module.exports = { choose, readDesigns, BLOCKED, TYPE };
