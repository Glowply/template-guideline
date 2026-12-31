#!/usr/bin/env node
/**
 * Tell the library which layouts, demo files and saved copies this project holds.
 *
 *   node tools/layout-list.js            print the list, to check it
 *   node tools/layout-list.js command    print the WP-CLI command that sends it
 *
 * Run the printed command with the library's wp-cli tool. It replaces the option
 * gwm_layout_records on the main site, which the Overview page of Glowply Websites
 * reads (glowply-websites-manager, inc/class-overview-page.php). It touches nothing else.
 * Send it again whenever a theme, a demo file or a saved copy is added.
 *
 * What counts:
 * - a layout: a folder in themes/ with a layout.php;
 * - a design on it: each file in themes/<theme>/demos/, plus the slugs in theme.json's
 *   "hand_built" (designs built on the layout before demo files existed). A demo file with
 *   "deleted" is left out: its site is gone, the file stays so it can be built again;
 * - a saved copy: each file in library-copies/.
 */
const fs = require('fs');
const path = require('path');
const zlib = require('zlib');
const crypto = require('crypto');

const ROOT = path.resolve(__dirname, '..');
const LIBRARY = 'https://glowplylibrary.com/';

const readJson = (file) => JSON.parse(fs.readFileSync(file, 'utf8'));
const jsonFiles = (dir) => (fs.existsSync(dir) ? fs.readdirSync(dir).filter((f) => f.endsWith('.json')).sort() : []);

function readLayout(id) {
  const dir = path.join(ROOT, 'themes', id);
  const theme = readJson(path.join(dir, 'theme.json'));
  const demosDir = path.join(dir, 'demos');
  const demos = jsonFiles(demosDir).map((file) => readJson(path.join(demosDir, file))).filter((demo) => !demo.deleted);
  const designs = demos.map((demo) => ({ slug: demo.slug, demo_file: true }));
  for (const slug of theme.hand_built || []) designs.push({ slug, demo_file: false });
  return { id, name: theme.name, name_en: theme.name_en, designs };
}

function readRecord() {
  const themesDir = path.join(ROOT, 'themes');
  const ids = fs.readdirSync(themesDir).filter((id) => fs.existsSync(path.join(themesDir, id, 'layout.php'))).sort();
  const record = {
    updated: new Date().toISOString(),
    layouts: ids.map(readLayout),
    saved_copies: jsonFiles(path.join(ROOT, 'library-copies')).map((file) => file.replace(/\.json$/, '')),
  };

  // A design belongs to one layout. Twice means a copied demo file still has the old slug, and
  // the page would count it under the wrong layout, so nothing is sent until that is put right.
  const seen = new Map();
  for (const layout of record.layouts) {
    for (const { slug } of layout.designs) {
      if (!slug) throw new Error(`${layout.id}: a demo file has no slug`);
      if (seen.has(slug)) throw new Error(`${slug} is in both ${seen.get(slug)} and ${layout.id}`);
      seen.set(slug, layout.id);
    }
  }
  return record;
}

/** One command. The checksum refuses a copy with a wrong character, as in build-demo.js. */
function sendCommand(record) {
  const packed = zlib.deflateRawSync(Buffer.from(JSON.stringify(record), 'utf8'), { level: 9 }).toString('base64');
  const md5 = crypto.createHash('md5').update(packed).digest('hex');
  return `--url=${LIBRARY} --user=glowply eval '$p = "${packed}"; `
    + `if (md5($p) !== "${md5}") { WP_CLI::error("The text was damaged while copying. Nothing was saved."); } `
    + '$r = json_decode(gzinflate(base64_decode($p)), true); '
    + 'update_option("gwm_layout_records", $r, false); '
    + `echo count(get_option("gwm_layout_records")["layouts"]), " layouts saved";'`;
}

if (require.main === module) {
  const record = readRecord();
  if (process.argv[2] === 'command') {
    console.log(sendCommand(record));
  } else {
    const designs = record.layouts.flatMap((layout) => layout.designs);
    for (const layout of record.layouts) console.log(`${layout.name_en}: ${layout.designs.map((d) => d.slug + (d.demo_file ? '' : ' (no demo file)')).join(', ')}`);
    console.log(`\n${record.layouts.length} layouts, ${designs.filter((d) => d.demo_file).length} demo files, ${designs.length} designs, ${record.saved_copies.length} saved copies`);
  }
}
module.exports = { readRecord };
