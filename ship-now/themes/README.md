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
- To swap a photo on a built demo, change its id, `width` or `crop` in the demo file, then run `data` and, for a photo that's on the page itself, `layout`. `data` imports a photo again only when its size or crop in the file changed, or when the one it has is over 500 KB or a PNG; a photo that is still too heavy is listed under `heavy`. The old file stays in the subsite's media.
- A removed css rule stays live after a restyle: to undo one, write a rule that replaces it.
- To rename a product, rename it on the subsite first (`wp post update <id> --post_title=…`): `data` finds products by name, and would add a second one.
- A change to the kit reaches a built demo only when its `layout` step runs again.
- Product photos on cards load as 300×300 squares, on the library and on stores, and a template can't change that setting on a store. Keep cards near square and about 300px wide or less, and choose product photos whose subject sits in the middle.
- On a store, a category without a photo gets an embedded grey picture (`data:image/svg…`), not an empty image. `{{nophoto}}` covers both.
- A store without a logo shows its name in `.glogo-name`, which the kit sizes to stay on two lines at 390px.

## Saved copies

`library-copies/<slug>.json` holds everything a store receives when it imports that template: pages, header, footer, blocks, styles, colours and fonts, plus the sample products and the addresses of the photos. `node tools/save-copy.js <slug> …` writes or refreshes one; it only reads the library.

Saved on 2026-12-30: the 17 templates added to the library between 10 and 17 December, which had no source in this repo. They use 12 layouts (Abeer, Atheer, Dar Aloud and Sakina share one; Rawnaq, Nada and Luneva share another). A copy can restore or compare a design. To make a new store type from it, it needs a layout file. Most of their photos have no recorded source, so don't reuse them.

## The layout list

The Overview page of Glowply Websites (on the library's main site, from glowply-websites-manager 1.13.0) shows which layout each design is built on. The library can't see these files, so send it the list after adding a theme, a demo file or a saved copy, once the design is in the feed:

```
node tools/layout-list.js            # check the list
node tools/layout-list.js command    # print the command, then run it with the library's wp-cli tool
```

It replaces one option on the main site (`gwm_layout_records`) and nothing else. A design built by hand before demo files existed is named in its theme.json under `hand_built`.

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
- Photos are chosen by [PHOTOS.md](../PHOTOS.md): what to pick, what to avoid, sizes per slot and alt text. Each one is `{"pixabay": <id>}` (preferred), `{"pexels": <id>, "width": 1600}` or an AI photo `{"ai": "google/nano-banana-2.1", "prompt": "…", "url": "<fal link>"}`, plus `alt` and `credit`. For a small object in a wide photo, add `"crop": [left, top, width, height]`, each 0 to 1 of the photo: `data` keeps only that part, and `width` stays the whole photo's size before the cut. Look at each one at full size before using it, and record the photographer in `credit`.
- A Pixabay photo's file link is looked up on this computer when the `data` command is printed (the key in `~/.glowply/stock-keys.env` never leaves it). The link is short-lived, so run that command straight away.
- Text is Egyptian Arabic, written for this store type. Rule 9 still applies: no invented reviews, timers, delivery promises or discounts.
- At least four products are featured, because the collection row shows four. At least one is on sale, for the sale row.

## Themes

| Theme | Demos |
| --- | --- |
| `nesma`, «نسمة» | fashion: built by hand before the theme/demo split, as glowplylibrary.com/nesma-fashion/ (blog 97)<br>beauty: `demos/beauty.json`, glowplylibrary.com/nesma-beauty/ (blog 100)<br>handmade: `demos/handmade.json`, glowplylibrary.com/nesma-handmade/ (blog 101)<br>kids' clothes: `demos/kidswear.json`, glowplylibrary.com/nesma-kidswear/ (blog 127)<br>flowers: `demos/flowers.json`, glowplylibrary.com/nesma-flowers/ (blog 120)<br>accessories: `demos/accessories.json`, glowplylibrary.com/nesma-accessories/ (blog 132)<br>wedding: `demos/wedding.json`, glowplylibrary.com/nesma-wedding/ (blog 172), in the feed since 2026-12-31 |
| `lamaa`, «لمعة» | perfume: built by hand before the theme/demo split, as glowplylibrary.com/lamaa-perfume/ (blog 98)<br>jewelry: `demos/jewelry.json`, glowplylibrary.com/lamaa-jewelry/ (blog 99)<br>watches: `demos/watches.json`, glowplylibrary.com/lamaa-watches/ (blog 102)<br>women's fashion: `demos/womens.json`, glowplylibrary.com/lamaa-womens/ (blog 126)<br>decor: `demos/decor.json`, glowplylibrary.com/lamaa-decor/ (blog 124)<br>leather: `demos/leather.json`, glowplylibrary.com/lamaa-leather/ (blog 131)<br>makeup: `demos/makeup.json`, glowplylibrary.com/lamaa-makeup/ (blog 133)<br>homewear (robes, pyjamas, slippers): `demos/homewear.json`, glowplylibrary.com/lamaa-homewear/ (blog 173), two AI photos, in the feed since 2026-12-31 |
| `souq`, «سوق» | general: `demos/general.json`, glowplylibrary.com/souq-general/ (blog 103)<br>electronics: `demos/electronics.json`, glowplylibrary.com/souq-electronics/ (blog 109), AI photos<br>tools: `demos/tools.json`, glowplylibrary.com/souq-tools/ (blog 110), AI photos<br>books: `demos/books.json`, glowplylibrary.com/souq-books/ (blog 113)<br>kitchen: `demos/kitchen.json`, glowplylibrary.com/souq-kitchen/ (blog 118)<br>clothes: `demos/clothes.json`, glowplylibrary.com/souq-clothes/ (blog 122), mostly AI photos<br>baby: `demos/baby.json`, glowplylibrary.com/souq-baby/ (blog 130), AI photos<br>sports: `demos/sports.json`, glowplylibrary.com/souq-sports/ (blog 137)<br>building and finishing: `demos/building.json`, glowplylibrary.com/souq-building/ (blog 175), in the feed since 2026-12-31 |
| `forn`, «فرن» | bakery: `demos/bakery.json`, glowplylibrary.com/forn-bakery/ (blog 104)<br>coffee: `demos/coffee.json`, glowplylibrary.com/forn-coffee/ (blog 129) |
| `shaare`, «شارع» | casual: `demos/casual.json`, glowplylibrary.com/shaare-casual/ (blog 105)<br>automotive: `demos/auto.json`, glowplylibrary.com/shaare-auto/ (blog 111)<br>shoes: `demos/shoes.json`, glowplylibrary.com/shaare-shoes/ (blog 117)<br>mobile: `demos/mobile.json`, glowplylibrary.com/shaare-mobile/ (blog 123), AI photos<br>hobbies: `demos/hobbies.json`, glowplylibrary.com/shaare-hobbies/ (blog 128)<br>sunglasses: `demos/sunglasses.json`, glowplylibrary.com/shaare-sunglasses/ (blog 134)<br>perfume: `demos/perfume.json`, glowplylibrary.com/shaare-perfume/ (blog 135), AI photos |
| `taqa`, «طاقة» | supplements: `demos/supplements.json`, glowplylibrary.com/taqa-supplements/ (blog 106)<br>gaming: `demos/gaming.json`, glowplylibrary.com/taqa-gaming/ (blog 112), AI photos<br>sportswear: `demos/sportswear.json`, glowplylibrary.com/taqa-sportswear/ (blog 121), AI photos<br>sneakers: `demos/sneakers.json`, glowplylibrary.com/taqa-sneakers/ (blog 136), AI photos |
| `shattour`, «شطّور» | baby: `demos/baby.json`, glowplylibrary.com/shattour-baby/ (blog 107)<br>toys: `demos/toys.json`, glowplylibrary.com/shattour-toys/ (blog 114)<br>pets: `demos/pets.json`, glowplylibrary.com/shattour-pets/ (blog 115)<br>party supplies: `demos/party.json`, glowplylibrary.com/shattour-party/ (blog 174), in the feed since 2026-12-31 |
| `beit`, «بيت» | furniture: `demos/furniture.json`, glowplylibrary.com/beit-furniture/ (blog 108)<br>garden: `demos/garden.json`, glowplylibrary.com/beit-garden/ (blog 116)<br>appliances: `demos/appliances.json`, glowplylibrary.com/beit-appliances/ (blog 125), AI photos<br>candles: `demos/candles.json`, glowplylibrary.com/beit-candles/ (blog 138) |
| `attar`, «عطّار» | beauty: `demos/beauty.json`, glowplylibrary.com/attar-beauty/ (blog 140), in the feed. Designed with the Impeccable skill (2026-11-22): paper-toned page set in theme.json/layout.php (`#F7F2E9`), shop-sign hero with an arched photo on a shelf line, arched category niches, framed-label headings, mounted product cards with the short description, one framed trust notice, no eyebrows.<br>Real-store check, 2026-11-23, on donotremovetest:<br>· the import passed every step;<br>· both rough passes loaded, with no sideways scroll, cut-off text or broken images;<br>· the featured-row fallback, the sale row, the hero product tag and the no-photo product cards hold up;<br>· the header store name was cut to 40 characters by Store Setup, and photo-less category tiles become grey arches (both in [TO-GO-OVER.txt](../../TO-GO-OVER.txt));<br>· the hero, the story panel, the strip and the footer line stay beauty copy until the merchant replaces them. |
| `masaa`, «مسا» | candles: `demos/candles.json`, glowplylibrary.com/masaa-candles/ (blog 142), in the feed. From the 2026-11-23 skill-combo test (combo C, unslop then Impeccable's commands, built with the design limits lifted), brought back inside the five palette colours: first-screen hero with the handwritten headline on the photo's quiet side and a one-time "lights up" entrance, portrait room tiles with handwritten names, the care tips on a dark Footer-colour band with Accent numerals, decks instead of eyebrows. **Two rule exceptions for the owner to decide:** the heading font is Aref Ruqaa (not one of the six pairs), and product, tip and trust titles use `font-family: var(--bde-body-font-family)` so they stay in the body font (Breakdance's own variable, so Store Setup's font switch still reaches them). Also open: the reduced-motion fallback for the hero entrance was dropped by the converter (it only imports breakpoint media queries) |
| `gahez`, «جاهز» | store: `demos/store.json`, glowplylibrary.com/gahez-store/ (blog 119). The zero-effort design: no photo slots, copy true for every store, the store name from Breakdance's `site_title` dynamic data, and the site title «اسم متجرك» as the sample name. See [ZERO-EFFORT-PATH.md](../../ZERO-EFFORT-PATH.md) |
| `khotwa`, «خطوة» | footwear: `demos/footwear.json`, glowplylibrary.com/khotwa-footwear/ (blog 176), in the feed since 2026-12-31. Built on the layout kit: a dark full-width shoe photo with one large headline, wide category tiles, and a three-step guide to measuring a foot |
| `rawnaq`, «رونق» | body care: `demos/care.json`, glowplylibrary.com/rawnaq-care/ (blog 177), in the feed since 2026-12-31. Built on the layout kit. A bathroom shelf put in order. Everything sits in rounded blocks: a hero made of one large light card (text beside a portrait photo) next to two stacked dark photo banners; small square category tiles in a tight row beside an Accent block; product cards that are Surface blocks themselves, with solid buttons; a three-part band (before, in and after the shower) set in very large Kufi words. Noto Kufi Arabic over Tajawal, 18px corners, deep teal with warm sand. |
| `luneva`, «لونيفا» | makeup: `demos/makeup.json`, glowplylibrary.com/luneva-makeup/ (blog 178), in the feed since 2026-12-31. Built on the layout kit. A dressing table seen from above. Everything is centred: the store name, a dark satin hero with a large headline, round category tiles that sit half on the satin and half on the warm cream page, square product cards with outlined pill buttons, a centred footer. Its own band is a five-photo mosaic with a tall round-ended centre and a tip for choosing a shade in daylight. Readex Pro over Tajawal, circles and 14px corners, dusty rose-brown on cream. |
| `nada`, «ندى» | skincare: `demos/routine.json`, glowplylibrary.com/nada-routine/ (blog 179), in the feed since 2026-12-31. Built on the layout kit. Morning light on a white shelf. A calm split hero, text beside a photo shaped like a drop: three wide round corners and one tight one. The same drop shape returns on the step photos, the sale badge and the product photos. Straight after the hero comes its own band, a four-step routine whose photos step down like water. Categories are a plain list of large names with a small photo, one line each. IBM Plex Sans Arabic throughout, soft Surface buttons, sage green on near-white. |
| `louz`, «لوز» | handbags: `demos/handbags.json`, glowplylibrary.com/louz-handbags/ (blog 180), in the feed since 2026-12-31. Built on the layout kit. A leather-goods atelier in wine. Two tall photos stand on a flat wine hero, one full height and one hanging lower, beside a light Readex Pro headline; three portrait product cards beside their own heading; a rose band with three bags drawn to one scale that shows what fits in each size; category tiles with the name under the photo; the sale as a compact two-column list with a small photo per line. No rounded corners, filled buttons. |
| `naqsh`, «نقش» | jewellery and accessories: `demos/accessories.json`, glowplylibrary.com/naqsh-accessories/ (blog 181), in the feed since 2026-12-31. Built on the layout kit. A jewellery box on an ivory page. A deep emerald frame, inset in the page and drawn round with one thin champagne line, holds a dark photo and a very large Markazi headline; category photos sit in emerald mounts with the name under them; a care band led by one big maxim; small calm square cards; the sale inside a thin line box with its title set on the line. Square corners softened by 3px, quiet outline buttons. |
| `layan`, «ليان» | women's clothes: `demos/boutique.json`, glowplylibrary.com/layan-boutique/ (blog 182), in the feed since 2026-12-31. Built on the layout kit. A quiet womenswear boutique in espresso and taupe. A wide portrait hero melts into a pale Surface ground, with the headline sitting beside the person; four product cards with underlined text buttons; a styling band that shows a blazer worn two ways and offers help with the third; tall rounded category tiles carrying a white label plate; three square sale cards in a rounded accent panel. Soft 16px corners. |
| `khazana`, «خزانة» | family clothes: `demos/family.json`, glowplylibrary.com/khazana-family/ (blog 183), in the feed since 2026-12-31. Built on the layout kit. A family's shared wardrobe, sunny and tidy. The hero is two cupboard doors: a flat Accent half with the text, a photo half beside it, a handle on each side of the seam. Category tiles are drawers (photo above, label with a handle below); headings are centred; a mosaic of uneven banners holds one flat tile that explains choosing children's sizes by height, beside a measuring tape. IBM Plex Sans Arabic throughout, 12px corners, navy with sky blue. |
| `nabd`, «نبض» | casual wear and hoodies: `demos/active.json`, glowplylibrary.com/nabd-active/ (blog 184), in the feed since 2026-12-31. Built on the layout kit. Soft, warm and layered, like a paper collage. A light rounded frame holds the hero: the photo melts into it as if it were cut out, with a heavy Cairo headline beside it. Category tiles with a thick white cut-paper edge lie over the frame's bottom edge, and solid Footer-colour name plates lie over the tiles. The sale row sits beside a solid Button-colour panel; a band with two photos explains loose or regular fit. 22px corners, solid product buttons, coral red with a black footer. |
| `raseen`, «رصين» | menswear: `demos/menswear.json`, glowplylibrary.com/raseen-menswear/ (blog 185), in the feed since 2026-12-31. Built on the layout kit. Composed menswear in greys. One giant Alexandria word fills the light grey hero beside a man's photo that melts into the grey; the header shares the same grey, so the top of the page is one sheet. A black band right under it lists the categories as wide rows (small photo, name, link). Square corners, underlined text buttons on the products, one muted accent. The closing band says what to wear to work, in the evening and at the weekend. |
| `abeer`, «عبير» | incense and oud: `demos/oud.json`, glowplylibrary.com/abeer-oud/ (blog 186), in the feed since 2026-12-31<br>gifts: `demos/gifts.json`, glowplylibrary.com/abeer-gifts/ (blog 187), in the feed since 2026-12-31<br>everyday perfumes: `demos/fragrances.json`, glowplylibrary.com/abeer-fragrances/ (blog 199), in the feed since 2026-12-31<br>luxury perfumes and oils: `demos/luxury.json`, glowplylibrary.com/abeer-luxury/ (blog 200), in the feed since 2026-12-31<br>home scents: `demos/home-scents.json`, glowplylibrary.com/abeer-home-scents/ (blog 201), in the feed since 2026-12-31<br>musk and oud oil: `demos/musk.json`, glowplylibrary.com/abeer-musk/ (blog 202), in the feed since 2026-12-31. These four are the store types of abeer-perfumes, atheer-perfumes, sakina-home and dar-aloud with new photos. They took their place in the feed on 2026-12-31; the old four are inactive, still online, and saved in `library-copies/`. Built on the layout kit. From the library's December template abeer-perfumes (the layout atheer-perfumes, dar-aloud and sakina-home also use): a warm cream page, a large two-colour Alexandria headline beside a big Accent circle that holds a tall photo with a small one laid over its corner, a dark strip of six words, rounded category tiles with the name under them, product rows of four, a dark band with advice beside a square photo. 20px corners on photos and buttons. |
| `hala`, «هالة» | hair care: `demos/haircare.json`, glowplylibrary.com/hala-haircare/ (blog 188), in the feed since 2026-12-31. Built on the layout kit. From the library's December template rawnaq-beauty (the layout nada-skincare and luneva-beauty also use): a pale rounded panel with a white pill label, a very large heavy Cairo headline, a pill-shaped button and a tall photo, two dark photo banners stacked beside it, a row of small rounded category tiles with the name under them, then product rows of four, the second on a pale band. White page, 20px corners on panels, 14px on photos. |
| `asas`, «أساس» | everyday basics: `demos/basics.json`, glowplylibrary.com/asas-basics/ (blog 189), in the feed since 2026-12-31. Built on the layout kit. From the library's December template asas-essentials: a very light full-width photo of a clothes rail with the text on its empty side, a dark and an outlined button, tall category tiles with a small white label and arrow in the lower corner, small quiet headings in IBM Plex Sans Arabic, product rows of four with tall photos, a near-black footer. Black, greys and white, 10px corners. |
| `talla`, «تالا» | abayas and scarves: `demos/abaya.json`, glowplylibrary.com/talla-abaya/ (blog 190), in the feed since 2026-12-31. Built on the layout kit. From the library's December template talla-fashion: a dark rounded panel with one very large sand-coloured word, and an upright portrait photo that covers the word's foot and is cut off by a floating dark strip of three facts; small centred category tiles with a white name pill inside the photo; a rounded dark band, half text and half photo; cards with pill buttons. Markazi Text over IBM Plex Sans Arabic, browns and sand on white, 20px corners. |
| `toota`, «توتة» | newborn clothes and gifts: `demos/newborn.json`, glowplylibrary.com/toota-newborn/ (blog 191), in the feed since 2026-12-31. Built on the layout kit. From the library's December template toota-kids: a full-width flat-lay photo with a small headline and a wavy line under its last words, category tiles climbing over the photo's lower edge with a white name block inside each, a row of three cream fact boxes, white product cards on a cream band with the button lying across the photo's lower edge, and a lilac panel that lists what to put in a newborn gift. Readex Pro over Tajawal, olive, cream and lilac, 14px corners. |
| `madina`, «مدينة» | streetwear: `demos/streetwear.json`, glowplylibrary.com/madina-streetwear/ (blog 192), in the feed since 2026-12-31; its hero has not been looked at on an iPhone. Built on the layout kit. From the library's December template raseen: one giant black word across a pale grey floor with a walking figure in front of it, small captions pinned in the corners; a black band of category cards, each a small upright photo with its name and link; square-cornered products with the button laid on the photo; a grey band with one figure and a two-line headline between the two product rows; black footer. Alexandria, black, white and warm greys, no rounded corners. |
| `yasmin`, «ياسمين» | dresses: `demos/dresses.json`, glowplylibrary.com/yasmin-dresses/ (blog 193), in the feed since 2026-12-31. Built on the layout kit. From the library's December template layan-womens: a thin dark line at the top, a wide photo with the person on the left and a two-line serif headline on the plain wall to the right; tall category photos with a white name plate and an arrow; four square-cornered products a row; a warm grey band with a headline beside two tall photos; a very large store name across the foot. Markazi Text, near-black and stone, no rounded corners. |
| `dafa`, «دفا» | bedding: `demos/bedding.json`, glowplylibrary.com/dafa-bedding/ (blog 194), in the feed since 2026-12-31. Built on the layout kit. From the library's December template khazana-fashion: a hero split in half, a photo beside a powder-blue panel with three one-word lines; centred thin headings; square-cornered category photos with the name at the foot; six small products in a row with an outlined button under them; a mosaic of one large, two small and one wide photo tile with short advice; four larger products on sale. Readex Pro and Tajawal, ink, linen white and powder blue. |
| `mashya`, «مشية» | women's shoes: `demos/heels.json`, glowplylibrary.com/mashya-heels/ (blog 195), in the feed since 2026-12-31. Built on the layout kit. From the library's December template khotwa-shoes: a tall dark hero with the shoes on the left and a very large bold two-line headline on the right; rounded category photos with the name and an arrow at the foot; square rounded products, four a row, with an orange tag; a stone band and a tall black footer. Cairo and Almarai, black, stone and orange, 16px corners. |
| `sada`, «صدى» | travel bags: `demos/travel.json`, glowplylibrary.com/sada-travel/ (blog 196), in the feed since 2026-12-31. Built on the layout kit. From the library's December template louz-bags: a wide photo with a light, centred headline on its right side, tall category tiles with a white name and a round arrow, a row of three large outlined-button cards, a row of four, and a dark three-column footer. Square corners, a lot of white, near-black ink with one warm tan. |
| `harka`, «حركة» | casual: `demos/casual.json`, glowplylibrary.com/harka-casual/ (blog 197), in the feed since 2026-12-31. Built on the layout kit. From the library's December template nabd-sportswear: a framed light photo with a bold two-line headline, tiles with a dark label straight under it, centred rows of four with the add button on the photo, a two-photo band, a how-to-wear-it pair and one wide dark photo. White, warm light grey, near-black and one rust red. |
| `kharaz`, «خرز» | handmade beads: `demos/beads.json`, glowplylibrary.com/kharaz-beads/ (blog 198), in the feed since 2026-12-31. Built on the layout kit. From the library's December template naqsh-jewelry: a framed dark photo with a quiet serif headline, three tall tiles with a large name low on the left, two centred rows of square photos, and a dark footer closed by the store's name in very large letters. Warm off-white, deep green-black and a thin gold line. |
