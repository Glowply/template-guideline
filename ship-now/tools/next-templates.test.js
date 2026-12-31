// node --test tools/next-templates.test.js : the rules of what to build next, without reading any server.
const test = require('node:test');
const assert = require('node:assert');
const { choose, BLOCKED } = require('./next-templates.js');

const layouts = ['a', 'b', 'c'].map((id) => ({ id, designs: [{ slug: `${id}-one` }] }));
const design = (slug, type, on = true) => ({ slug, name: slug, on, types: [type] });
const need = (key, root, add = 1) => ({ key, root, en: key, ar: 'اسم', stores: 5, have: 0, target: add, add });
const gap = (needs, more = {}) => ({ ok: true, unmatched: [], add_total: needs.reduce((n, x) => n + x.add, 0), needs, ...more });

test('waits while a design is not matched to a category', () => {
  const r = choose(gap([need('shoes-bags', 'shoes-bags', 9)], { unmatched: ['https://x/y/'] }), [], layouts, 3);
  assert.equal(r.ready, false);
  assert.match(r.why, /1 designs are not matched/);
});
test('waits when the design list could not be read', () => assert.equal(choose(gap([need('toys', 'toys')], { ok: false }), [], layouts, 3).ready, false));
test('waits when a design in the picker has no known layout', () => assert.equal(choose(gap([need('toys', 'toys')]), [design('z-one', 'toys')], layouts, 3).ready, false));
test('says so when nothing is needed', () => assert.match(choose(gap([]), [], layouts, 3).why, /has the templates it needs/));

test('a layout used in the type is not free, whether that design is on or off', () => {
  const r = choose(gap([need('toys', 'toys')]), [design('a-one', 'toys'), design('b-one', 'toys', false)], layouts, 3);
  assert.deepEqual(r.picks[0].free_layouts, ['c']);
});
test('a layout used in another type is free', () => assert.deepEqual(choose(gap([need('toys', 'toys')]), [design('a-one', 'shoes')], layouts, 3).picks[0].free_layouts, ['a', 'b', 'c']));
test('no free layout: skipped, with the reason', () => {
  const r = choose(gap([need('toys', 'toys')]), ['a-one', 'b-one', 'c-one'].map((s) => design(s, 'toys')), layouts, 3);
  assert.equal(r.ready, false);
  assert.match(r.skipped[0].why, /needs a new layout/);
});

test('one pick a category, in the order given, and no more than asked for', () => {
  const r = choose(gap([need('shoes-bags', 'shoes-bags', 9), need('toys', 'toys'), need('electronics', 'electronics')]), [], layouts, 2);
  assert.deepEqual(r.picks.map((p) => p.type), ['shoes', 'toys']);
});
test('blocked categories are never picked, in English or Arabic', () => {
  const smoke = { ...need('hookah-supplies', 'hookah-supplies'), ar: 'شيشة ومعسل وفحم' };
  const r = choose(gap([smoke, { ...need('corner', 'toys'), ar: 'سجاير' }]), [], layouts, 3);
  assert.equal(r.picks.length, 0);
  assert.equal(r.skipped.length, 2);
  for (const w of ['Vape shop', 'lingerie', 'ملابس داخلية', 'فيب']) assert.ok(BLOCKED.test(w), w);
  for (const w of ['perfume عطور', 'homewear ملابس بيت', 'candles شموع']) assert.ok(!BLOCKED.test(w), w);
});
test('homewear is allowed, with its limits spelled out', () => assert.match(choose(gap([need('lingerie-homewear', 'fashion-clothing', 2)]), [], layouts, 3).picks[0].only, /nobody wearing/));
test('a category at the top with no picker type is skipped, with what to do', () => assert.match(choose(gap([need('digital-products', 'digital-products')]), [], layouts, 3).skipped[0].why, /no picker type/));
