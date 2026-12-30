#!/usr/bin/env node
/**
 * Save a copy of a library template: everything a store receives when it imports it.
 *
 *   node tools/save-copy.js <slug> [<slug> …]      writes library-copies/<slug>.json
 *
 * Read-only: it asks the subsite for its export with the same public calls a store's importer uses,
 * plus the public product list. A copy restores or compares a design; it is not a layout file
 * (themes/<theme>/layout.php), which can also be filled with another store type's content.
 * Photos are listed by address, not downloaded.
 *
 * A file is written only when the export is complete. Exit code 1 if any template failed.
 */
const fs = require('fs');
const path = require('path');

const LIBRARY = 'https://glowplylibrary.com';
const OUT = path.resolve(__dirname, '..', 'library-copies');

async function text(url, init) {
  for (let i = 0; ; i++) {
    try {
      const res = await fetch(url, { ...init, signal: AbortSignal.timeout(40000) });
      if (!res.ok) throw new Error(`HTTP ${res.status}`);
      return await res.text();
    } catch (e) {
      if (i === 2) throw new Error(`${url}: ${e.message}`);
    }
  }
}

async function save(slug) {
  if (!/^[a-z0-9-]+$/.test(slug)) throw new Error('not a template slug');
  const url = `${LIBRARY}/${slug}/`;
  const ask = async (action, args = {}) => {
    const body = await text(`${url}wp-admin/admin-ajax.php`, { method: 'POST', body: new URLSearchParams({ action, ...args }) });
    try { return JSON.parse(body); } catch { throw new Error(`${action}: no JSON in the answer`); }
  };
  const [pageIds, home, ids, settings, presets, variables, selectors, products, categories] = await Promise.all([
    ask('breakdance_design_lib_get_ids_of_posts_and_pages_to_export'),
    ask('breakdance_design_lib_get_homepage_id'),
    ask('breakdance_design_lib_get_ids_of_templates_to_export'),
    ask('breakdance_get_global_settings_for_design_library'),
    ask('breakdance_get_design_presets_for_design_library'),
    ask('breakdance_get_variables_for_design_library'),
    ask('breakdance_get_oxy_selectors_for_design_library'),
    text(`${url}wp-json/wc/store/v1/products?per_page=100`).then(JSON.parse),
    text(`${url}wp-json/wc/store/v1/products/categories?per_page=100`).then(JSON.parse),
  ]);
  if (!Array.isArray(pageIds) || !pageIds.length) throw new Error('no pages in the export');
  const pages = await Promise.all(pageIds.map(async (id) => ({ id, ...(await ask('breakdance_design_lib_get_post_data', { id })) })));
  const templates = {};
  for (const [kind, list] of Object.entries(ids)) {
    templates[kind] = await Promise.all(list.map(async (id) => ({ id, ...(await ask('breakdance_design_lib_get_template_data', { id })) })));
  }
  const all = [...pages, ...Object.values(templates).flat()];
  const empty = all.filter((x) => !x.breakdanceData && !x.isFallback).map((x) => x.id);
  if (empty.length) throw new Error(`no design in item(s) ${empty.join(', ')}`);

  const copy = {
    slug, url, saved_at: new Date().toISOString(), home_id: home.id,
    pages, templates, settings, presets, variables, selectors,
    categories: categories.map((c) => ({ name: c.name, slug: c.slug, count: c.count, image: c.image && c.image.src })),
    products: products.map((p) => ({
      name: p.name, price: p.prices.price, regular_price: p.prices.regular_price, minor_unit: p.prices.currency_minor_unit,
      short_description: p.short_description, description: p.description,
      categories: p.categories.map((c) => c.slug), images: p.images.map((i) => i.src),
    })),
  };
  copy.photos = [...new Set(JSON.stringify(copy).replace(/\\+\//g, '/').match(/https?:\/\/[^"'\\\s)]+\.(?:jpe?g|png|webp|avif|svg)/gi) || [])];
  fs.mkdirSync(OUT, { recursive: true });
  fs.writeFileSync(path.join(OUT, `${slug}.json`), `${JSON.stringify(copy, null, 1)}\n`);
  const n = Object.entries(templates).map(([k, v]) => `${v.length} ${k.replace('Ids', '')}`).join(', ');
  return `${pages.length} pages, ${n}, ${products.length} products, ${copy.photos.length} photos`;
}

(async () => {
  const slugs = process.argv.slice(2);
  if (!slugs.length) { console.log(fs.readFileSync(__filename, 'utf8').split('*/')[0]); process.exit(1); }
  let next = 0;
  await Promise.all(Array.from({ length: 3 }, async () => {
    while (next < slugs.length) {
      const s = slugs[next++];
      try { console.log(`${s}: ${await save(s)}`); } catch (e) { process.exitCode = 1; console.error(`${s}: FAILED, ${e.message}`); }
    }
  }));
})();
