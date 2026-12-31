# Themes and demos

A **theme** is a layout built once: `themes/<theme>/layout.php` (home, header, footer, product, shop and cart pages, with every Arabic string a `{{placeholder}}`) and `theme.json` (its fonts, and the text and photo slots a demo must fill).

A **demo** is one store type in that theme: `themes/<theme>/demos/<name>.json`. It holds content only:
- photos;
- Arabic text for every slot;
- three categories;
- six products;
- the original palette plus two to four alternative palettes.

Each demo becomes its own glowplylibrary.com subsite and its own entry in the template feed. Demos of one theme share the layout; what makes each unique is its content.

## Building a demo

Write the demo file first, then, from `ship-now/`:

```
node tools/build-demo.js check-file themes/lamaa/demos/jewelry.json
node tools/build-demo.js command themes/lamaa/demos/jewelry.json create   # run with the library's wp-cli tool
node tools/build-demo.js setup   themes/lamaa/demos/jewelry.json
node tools/build-demo.js command themes/lamaa/demos/jewelry.json data     # run with wp-cli
node tools/build-demo.js command themes/lamaa/demos/jewelry.json layout   # run with wp-cli
node tools/build-demo.js command themes/lamaa/demos/jewelry.json empty    # run with wp-cli: empty states (below)
node tools/build-demo.js check   themes/lamaa/demos/jewelry.json
node tools/build-demo.js command themes/lamaa/demos/jewelry.json feed     # run with wp-cli: adds it deactivated
```

**Sending the printed commands.** `data`, `layout` and `empty` print several commands, separated by blank lines. All but the last carry one part of the code each and answer `part N of M ok`; the last one joins the parts, checks them and runs them.
- Send the parts in any order, or at the same time. Send the last command once every part has answered ok.
- A part that was changed while copying is refused (`Part N was damaged while copying. Send it again.`), and the last command runs nothing if a part is missing. Resend only that part.
- Demos built in one go can share code. Print the first demo's step with `--keep-code`, and the others with `--code-from=<the first demo's blog id>`: they then print one or two commands. It works only while the shared file is unchanged. At the end run `command <first demo> forget-code`.

Then do BUILD-PROMPT's "Before you report" browser checks:
- desktop and 390px;
- each alternative palette;
- a test import into a store.

Every library website must be live, not in maintenance mode: WooCommerce's coming-soon mode and Breakdance's maintenance mode both off. A new subsite starts in coming-soon mode; the data step turns it off. Check every page logged out.

Library websites keep the English site language, so the builder canvas is left to right and Breakdance's alignment buttons do what they say; each page reads right to left through `direction: rtl` on its content wrappers. The 42 new-design subsites (blogs 97-138) ran in Arabic from 2026-11-20 and were switched back on 2026-11-22 (owner's call), because the right-to-left canvas made "left" land on the right. Since 2026-11-23 the library's public pages are Arabic anyway, like stores: the must-use plugin `glowply-library-front-arabic.php` (source in `tools/library-mu/`) switches the locale to `ar` for public page views on every subsite except the main site (blog 1), so WooCommerce's own text (add to cart, sale badge, cart and shop wording) and the document direction match what a store shows, and the template thumbnails are captured that way. wp-admin, the builder app (`?breakdance=…`), its canvas iframe (`?breakdance_iframe=1`), AJAX, REST, cron and WP-CLI stay English. The currency still reads `EGP` because WooCommerce has no Arabic symbol for it; stores show `EGP` too. The builder stays English because every library site has `glowply_admin_lang` set to `en` (glowply-builder-patch shows the builder in Arabic when that option is missing; on stores glowply-dashboard sets it per user).

The `empty` step (`tools/empty-states.php`, options under `empty_states` in theme.json) handles the home page while a store has no products. Stores start with none: no template brings sample products (decided 2026-11-20).
- With no products at all, visitors see `empty_title` / `empty_state` and the store owner gets an add-product button.
- A first row of featured products falls back to the newest products while nothing is featured, with a hint for the owner about the «مميز» star. A first row that already shows the newest products points straight at the message.
- The sale row and category tiles hide for visitors while empty, and show the owner a short how-to.

Every empty-state block is referenced from the home page itself, never from inside another block. A store imports Global Blocks newest first and remaps only the ids of blocks it has already imported. So a block that points at an older block keeps the library's id, and shows nothing on the store. That's why the fallback block carries its own copy of the message, switched by `:has(li.product)` rules. Demos built before 2026-11-20 were brought to the same state in place by `tools/empty-states-direct.php`, a one-off run on each subsite.

The shop, category and search pages' empty state is store-wide, in glowply-dashboard (`storefront-empty-states.php`).

`check-file` refuses a demo file that breaks a rule: a slug without the theme prefix, colours outside the lightness rules, a missing text slot, or a product pointing at a missing photo or category.

## The layout kit

`tools/layout-kit.php` builds what every store page needs (header, footer, product page, shop page, cart, checkout and account pages, product cards, trust row), so a new theme only describes what makes it different. A theme that uses it has `"kit": true` in theme.json, and a short `layout.php` that sets `$kit`: the header type, card shape, radius, home sections and its own CSS. The options and shared classes are listed at the top of the kit; `khotwa` is the example to copy.

- A second `layout` run on a demo that is already built only refreshes its styles, the page's own photos and its product-row settings (`{"restyled": …}`). A changed text needs the builder or `ability run breakdance/edit-post` on that one element; changed structure needs a new subsite.
- To swap a photo on a built demo, change its id or `width` in the demo file, then run `data` and, for a photo that's on the page itself, `layout`. `data` imports a photo again only when its size in the file changed, or when the one it has is over 500 KB or a PNG; a photo that is still too heavy is listed under `heavy`. The old file stays in the subsite's media.
- A removed css rule stays live after a restyle: to undo one, write a rule that replaces it.
- To rename a product, rename it on the subsite first (`wp post update <id> --post_title=…`): `data` finds products by name, and would add a second one.
- A change to the kit reaches a built demo only when its `layout` step runs again.
- Product photos on cards load as 300×300 squares, on the library and on stores, and a template can't change that setting on a store. Keep cards near square and about 300px wide or less, and choose product photos whose subject sits in the middle.
- On a store, a category without a photo gets an embedded grey picture (`data:image/svg…`), not an empty image. `{{nophoto}}` covers both.
- A store without a logo shows its name in `.glogo-name`, which the kit sizes to stay on two lines at 390px.

## Saved copies

`library-copies/<slug>.json` holds everything a store receives when it imports that template: pages, header, footer, blocks, styles, colours and fonts, plus the sample products and the addresses of the photos. `node tools/save-copy.js <slug> …` writes or refreshes one; it only reads the library.

Saved on 2026-12-30: the 17 templates added to the library between 10 and 17 December, which had no source in this repo. They use 12 layouts (Abeer, Atheer, Dar Aloud and Sakina share one; Rawnaq, Nada and Luneva share another). A copy can restore or compare a design. To make a new store type from it, it needs a layout file. Most of their photos have no recorded source, so don't reuse them.

## The real-store check

[OWNER-RULES.txt](../../OWNER-RULES.txt) rule 7: a theme is judged on a store, not on its demo. Before a new theme or a layout change goes to the owner, run it once per theme (its demos share the layout), from `ship-now/`:

```
node tools/real-store-check.js run themes/attar/demos/beauty.json https://donotremovetest.myglowply.com/ --ssh donotrem1@209.112.89.220
```

The test store is donotremovetest.myglowply.com (owner's SSH key, added 2026-11-23; WordPress in `public_html`). With `--ssh`, the run signs itself in with a one-time WP-CLI magic link (`wp login create`, the store's wp-cli-login-server plugin), so no password is involved. On a store without SSH access, run `node tools/real-store-check.js login <store-url>` once instead, sign in yourself in the window it opens, close it, and leave out `--ssh`.

`run` does three things:
1. **Import.** It imports the theme into the store with the picker's own importer (`GlowplyOnboarding.importer.run()`, glowply-builder-patch's onboarding module). That's the exact code a merchant's pick runs, and it works for inactive feed entries.
2. **Rough content.** It fills the store with [real-store/rough-store.json](../real-store/rough-store.json), in two passes:
   - `bare`: a long Latin name, no logo, three products, one of them with no photo;
   - `busy`: a short Arabic name and twelve products, two featured and one on sale.
3. **Look.** Logged out, it captures home, shop, a product, the cart and my-account at 1440 and 390, and writes `real-store/runs/<slug>-<date>/report.md` with full-page screenshots. That folder isn't committed.

The report flags what a script can see:
- sideways scroll, and the element causing it;
- text cut off, and the store's name shortened in the page's text;
- broken images and placeholder photos;
- English on the page;
- empty-looking sections;
- Store Setup's saved-font override, which an import doesn't clear;
- non-200 pages.

Whether the store still looks cared for is your call, from the screenshots.

- **Only on a test store.** It deletes only products and categories it made (SKU and slug `rough-…`), and refuses to run on a store that has products of its own. It leaves the last pass's store name, brand name and products in place, and records the old name in the report.
- **Pick options:**
  - `--pass bare` or `--pass busy` runs one pass;
  - `--no-import` reloads the content on the template the store already has;
  - `shoot <url> …` runs only the logged-out checks, on any page, without signing in or changing anything.
- **The signed-in profile** lives in `~/.glowply/real-store-chrome`. Close any Chrome window using it before a run.

## Rules for demo files

- First check the category fits the theme ([BRIEF.md](../BRIEF.md), "Does a new demo fit an existing design?"): its shoppers decide the way the theme was designed for, and every block gets honest content. If it doesn't fit, loosen the layout for the whole group or propose a new theme; don't bend the copy.
- `slug` starts with the theme name and a dash (`lamaa-jewelry`). Breakdance derives the class prefix from it, and the layout's classes use that prefix.
- Photos are chosen by [PHOTOS.md](../PHOTOS.md): what to pick, what to avoid, sizes per slot and alt text. Each one is `{"pixabay": <id>}` (preferred), `{"pexels": <id>, "width": 1600}` or an AI photo `{"ai": "google/nano-banana-2.1", "prompt": "…", "url": "<fal link>"}`, plus `alt` and `credit`. Look at each one at full size before using it, and record the photographer in `credit`.
- A Pixabay photo's file link is looked up on this computer when the `data` command is printed (the key in `~/.glowply/stock-keys.env` never leaves it). The link is short-lived, so run that command straight away.
- Text is Egyptian Arabic, written for this store type. Rule 9 still applies: no invented reviews, timers, delivery promises or discounts.
- At least four products are featured, because the collection row shows four. At least one is on sale, for the sale row.

## Themes

| Theme | Demos |
| --- | --- |
| `nesma`, «نسمة» | fashion: built by hand before the theme/demo split, as glowplylibrary.com/nesma-fashion/ (blog 97)<br>beauty: `demos/beauty.json`, glowplylibrary.com/nesma-beauty/ (blog 100)<br>handmade: `demos/handmade.json`, glowplylibrary.com/nesma-handmade/ (blog 101)<br>kids' clothes: `demos/kidswear.json`, glowplylibrary.com/nesma-kidswear/ (blog 127)<br>flowers: `demos/flowers.json`, glowplylibrary.com/nesma-flowers/ (blog 120)<br>accessories: `demos/accessories.json`, glowplylibrary.com/nesma-accessories/ (blog 132)<br>wedding: `demos/wedding.json`, glowplylibrary.com/nesma-wedding/ (blog 172), inactive in the feed until sign-off |
| `lamaa`, «لمعة» | perfume: built by hand before the theme/demo split, as glowplylibrary.com/lamaa-perfume/ (blog 98)<br>jewelry: `demos/jewelry.json`, glowplylibrary.com/lamaa-jewelry/ (blog 99)<br>watches: `demos/watches.json`, glowplylibrary.com/lamaa-watches/ (blog 102)<br>women's fashion: `demos/womens.json`, glowplylibrary.com/lamaa-womens/ (blog 126)<br>decor: `demos/decor.json`, glowplylibrary.com/lamaa-decor/ (blog 124)<br>leather: `demos/leather.json`, glowplylibrary.com/lamaa-leather/ (blog 131)<br>makeup: `demos/makeup.json`, glowplylibrary.com/lamaa-makeup/ (blog 133)<br>homewear (robes, pyjamas, slippers): `demos/homewear.json`, glowplylibrary.com/lamaa-homewear/ (blog 173), two AI photos, inactive in the feed until sign-off |
| `souq`, «سوق» | general: `demos/general.json`, glowplylibrary.com/souq-general/ (blog 103)<br>electronics: `demos/electronics.json`, glowplylibrary.com/souq-electronics/ (blog 109), AI photos<br>tools: `demos/tools.json`, glowplylibrary.com/souq-tools/ (blog 110), AI photos<br>books: `demos/books.json`, glowplylibrary.com/souq-books/ (blog 113)<br>kitchen: `demos/kitchen.json`, glowplylibrary.com/souq-kitchen/ (blog 118)<br>clothes: `demos/clothes.json`, glowplylibrary.com/souq-clothes/ (blog 122), mostly AI photos<br>baby: `demos/baby.json`, glowplylibrary.com/souq-baby/ (blog 130), AI photos<br>sports: `demos/sports.json`, glowplylibrary.com/souq-sports/ (blog 137)<br>building and finishing: `demos/building.json`, glowplylibrary.com/souq-building/ (blog 175), inactive in the feed until sign-off |
| `forn`, «فرن» | bakery: `demos/bakery.json`, glowplylibrary.com/forn-bakery/ (blog 104)<br>coffee: `demos/coffee.json`, glowplylibrary.com/forn-coffee/ (blog 129) |
| `shaare`, «شارع» | casual: `demos/casual.json`, glowplylibrary.com/shaare-casual/ (blog 105)<br>automotive: `demos/auto.json`, glowplylibrary.com/shaare-auto/ (blog 111)<br>shoes: `demos/shoes.json`, glowplylibrary.com/shaare-shoes/ (blog 117)<br>mobile: `demos/mobile.json`, glowplylibrary.com/shaare-mobile/ (blog 123), AI photos<br>hobbies: `demos/hobbies.json`, glowplylibrary.com/shaare-hobbies/ (blog 128)<br>sunglasses: `demos/sunglasses.json`, glowplylibrary.com/shaare-sunglasses/ (blog 134)<br>perfume: `demos/perfume.json`, glowplylibrary.com/shaare-perfume/ (blog 135), AI photos |
| `taqa`, «طاقة» | supplements: `demos/supplements.json`, glowplylibrary.com/taqa-supplements/ (blog 106)<br>gaming: `demos/gaming.json`, glowplylibrary.com/taqa-gaming/ (blog 112), AI photos<br>sportswear: `demos/sportswear.json`, glowplylibrary.com/taqa-sportswear/ (blog 121), AI photos<br>sneakers: `demos/sneakers.json`, glowplylibrary.com/taqa-sneakers/ (blog 136), AI photos |
| `shattour`, «شطّور» | baby: `demos/baby.json`, glowplylibrary.com/shattour-baby/ (blog 107)<br>toys: `demos/toys.json`, glowplylibrary.com/shattour-toys/ (blog 114)<br>pets: `demos/pets.json`, glowplylibrary.com/shattour-pets/ (blog 115)<br>party supplies: `demos/party.json`, glowplylibrary.com/shattour-party/ (blog 174), inactive in the feed until sign-off |
| `beit`, «بيت» | furniture: `demos/furniture.json`, glowplylibrary.com/beit-furniture/ (blog 108)<br>garden: `demos/garden.json`, glowplylibrary.com/beit-garden/ (blog 116)<br>appliances: `demos/appliances.json`, glowplylibrary.com/beit-appliances/ (blog 125), AI photos<br>candles: `demos/candles.json`, glowplylibrary.com/beit-candles/ (blog 138) |
| `attar`, «عطّار» | beauty: `demos/beauty.json`, glowplylibrary.com/attar-beauty/ (blog 140), inactive in the feed until sign-off. Designed with the Impeccable skill (2026-11-22): paper-toned page set in theme.json/layout.php (`#F7F2E9`), shop-sign hero with an arched photo on a shelf line, arched category niches, framed-label headings, mounted product cards with the short description, one framed trust notice, no eyebrows.<br>Real-store check, 2026-11-23, on donotremovetest:<br>· the import passed every step;<br>· both rough passes loaded, with no sideways scroll, cut-off text or broken images;<br>· the featured-row fallback, the sale row, the hero product tag and the no-photo product cards hold up;<br>· the header store name was cut to 40 characters by Store Setup, and photo-less category tiles become grey arches (both in [TO-GO-OVER.txt](../../TO-GO-OVER.txt));<br>· the hero, the story panel, the strip and the footer line stay beauty copy until the merchant replaces them. |
| `masaa`, «مسا» | candles: `demos/candles.json`, glowplylibrary.com/masaa-candles/ (blog 142), inactive in the feed until sign-off. From the 2026-11-23 skill-combo test (combo C, unslop then Impeccable's commands, built with the design limits lifted), brought back inside the five palette colours: first-screen hero with the handwritten headline on the photo's quiet side and a one-time "lights up" entrance, portrait room tiles with handwritten names, the care tips on a dark Footer-colour band with Accent numerals, decks instead of eyebrows. **Two rule exceptions for the owner to decide:** the heading font is Aref Ruqaa (not one of the six pairs), and product, tip and trust titles use `font-family: var(--bde-body-font-family)` so they stay in the body font (Breakdance's own variable, so Store Setup's font switch still reaches them). Also open: the reduced-motion fallback for the hero entrance was dropped by the converter (it only imports breakpoint media queries) |
| `gahez`, «جاهز» | store: `demos/store.json`, glowplylibrary.com/gahez-store/ (blog 119). The zero-effort design: no photo slots, copy true for every store, the store name from Breakdance's `site_title` dynamic data, and the site title «اسم متجرك» as the sample name. See [ZERO-EFFORT-PATH.md](../../ZERO-EFFORT-PATH.md) |
| `khotwa`, «خطوة» | footwear: `demos/footwear.json`, glowplylibrary.com/khotwa-footwear/ (blog 176), not in the feed yet. Built on the layout kit: a dark full-width shoe photo with one large headline, wide category tiles, and a three-step guide to measuring a foot |
