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

Then do BUILD-PROMPT's "Before you report" browser checks:
- desktop and 390px;
- each alternative palette;
- a test import into a store.

Every library website must be live, not in maintenance mode: WooCommerce's coming-soon mode and Breakdance's maintenance mode both off. A new subsite starts in coming-soon mode; the data step turns it off. Check every page logged out.

Library websites keep the English site language, so the builder canvas is left to right and Breakdance's alignment buttons do what they say; each page reads right to left through `direction: rtl` on its content wrappers. The 42 new-design subsites (blogs 97-138) ran in Arabic from 2026-11-20 and were switched back on 2026-11-22 (owner's call), because the right-to-left canvas made "left" land on the right. So WooCommerce's own text (add to cart, sale, cart and shop wording) is English in library previews and Arabic on stores. The main library site (blog 1) was set to Arabic as well and went back to English the same day. The builder stays English because every library site has `glowply_admin_lang` set to `en` (glowply-builder-patch shows the builder in Arabic when that option is missing; on stores glowply-dashboard sets it per user).

The `empty` step (`tools/empty-states.php`, options under `empty_states` in theme.json) handles the home page while a store has no products. Stores start with none: no template brings sample products (decided 2026-11-20).
- With no products at all, visitors see `empty_title` / `empty_state` and the store owner gets an add-product button.
- A first row of featured products falls back to the newest products while nothing is featured, with a hint for the owner about the «مميز» star. A first row that already shows the newest products points straight at the message.
- The sale row and category tiles hide for visitors while empty, and show the owner a short how-to.

Every empty-state block is referenced from the home page itself, never from inside another block. A store imports Global Blocks newest first and remaps only the ids of blocks it has already imported. So a block that points at an older block keeps the library's id, and shows nothing on the store. That's why the fallback block carries its own copy of the message, switched by `:has(li.product)` rules. Demos built before 2026-11-20 were brought to the same state in place by `tools/empty-states-direct.php`, a one-off run on each subsite.

The shop, category and search pages' empty state is store-wide, in glowply-dashboard (`storefront-empty-states.php`).

`check-file` refuses a demo file that breaks a rule: a slug without the theme prefix, colours outside the lightness rules, a missing text slot, or a product pointing at a missing photo or category.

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
| `nesma`, «نسمة» | fashion: built by hand before the theme/demo split, as glowplylibrary.com/nesma-fashion/ (blog 97)<br>beauty: `demos/beauty.json`, glowplylibrary.com/nesma-beauty/ (blog 100)<br>handmade: `demos/handmade.json`, glowplylibrary.com/nesma-handmade/ (blog 101)<br>kids' clothes: `demos/kidswear.json`, glowplylibrary.com/nesma-kidswear/ (blog 127)<br>flowers: `demos/flowers.json`, glowplylibrary.com/nesma-flowers/ (blog 120)<br>accessories: `demos/accessories.json`, glowplylibrary.com/nesma-accessories/ (blog 132) |
| `lamaa`, «لمعة» | perfume: built by hand before the theme/demo split, as glowplylibrary.com/lamaa-perfume/ (blog 98)<br>jewelry: `demos/jewelry.json`, glowplylibrary.com/lamaa-jewelry/ (blog 99)<br>watches: `demos/watches.json`, glowplylibrary.com/lamaa-watches/ (blog 102)<br>women's fashion: `demos/womens.json`, glowplylibrary.com/lamaa-womens/ (blog 126)<br>decor: `demos/decor.json`, glowplylibrary.com/lamaa-decor/ (blog 124)<br>leather: `demos/leather.json`, glowplylibrary.com/lamaa-leather/ (blog 131)<br>makeup: `demos/makeup.json`, glowplylibrary.com/lamaa-makeup/ (blog 133) |
| `souq`, «سوق» | general: `demos/general.json`, glowplylibrary.com/souq-general/ (blog 103)<br>electronics: `demos/electronics.json`, glowplylibrary.com/souq-electronics/ (blog 109), AI photos<br>tools: `demos/tools.json`, glowplylibrary.com/souq-tools/ (blog 110), AI photos<br>books: `demos/books.json`, glowplylibrary.com/souq-books/ (blog 113)<br>kitchen: `demos/kitchen.json`, glowplylibrary.com/souq-kitchen/ (blog 118)<br>clothes: `demos/clothes.json`, glowplylibrary.com/souq-clothes/ (blog 122), mostly AI photos<br>baby: `demos/baby.json`, glowplylibrary.com/souq-baby/ (blog 130), AI photos<br>sports: `demos/sports.json`, glowplylibrary.com/souq-sports/ (blog 137) |
| `forn`, «فرن» | bakery: `demos/bakery.json`, glowplylibrary.com/forn-bakery/ (blog 104)<br>coffee: `demos/coffee.json`, glowplylibrary.com/forn-coffee/ (blog 129) |
| `shaare`, «شارع» | casual: `demos/casual.json`, glowplylibrary.com/shaare-casual/ (blog 105)<br>automotive: `demos/auto.json`, glowplylibrary.com/shaare-auto/ (blog 111)<br>shoes: `demos/shoes.json`, glowplylibrary.com/shaare-shoes/ (blog 117)<br>mobile: `demos/mobile.json`, glowplylibrary.com/shaare-mobile/ (blog 123), AI photos<br>hobbies: `demos/hobbies.json`, glowplylibrary.com/shaare-hobbies/ (blog 128)<br>sunglasses: `demos/sunglasses.json`, glowplylibrary.com/shaare-sunglasses/ (blog 134)<br>perfume: `demos/perfume.json`, glowplylibrary.com/shaare-perfume/ (blog 135), AI photos |
| `taqa`, «طاقة» | supplements: `demos/supplements.json`, glowplylibrary.com/taqa-supplements/ (blog 106)<br>gaming: `demos/gaming.json`, glowplylibrary.com/taqa-gaming/ (blog 112), AI photos<br>sportswear: `demos/sportswear.json`, glowplylibrary.com/taqa-sportswear/ (blog 121), AI photos<br>sneakers: `demos/sneakers.json`, glowplylibrary.com/taqa-sneakers/ (blog 136), AI photos |
| `shattour`, «شطّور» | baby: `demos/baby.json`, glowplylibrary.com/shattour-baby/ (blog 107)<br>toys: `demos/toys.json`, glowplylibrary.com/shattour-toys/ (blog 114)<br>pets: `demos/pets.json`, glowplylibrary.com/shattour-pets/ (blog 115) |
| `beit`, «بيت» | furniture: `demos/furniture.json`, glowplylibrary.com/beit-furniture/ (blog 108)<br>garden: `demos/garden.json`, glowplylibrary.com/beit-garden/ (blog 116)<br>appliances: `demos/appliances.json`, glowplylibrary.com/beit-appliances/ (blog 125), AI photos<br>candles: `demos/candles.json`, glowplylibrary.com/beit-candles/ (blog 138) |
| `gahez`, «جاهز» | store: `demos/store.json`, glowplylibrary.com/gahez-store/ (blog 119). The zero-effort design: no photo slots, copy true for every store, the store name from Breakdance's `site_title` dynamic data, and the site title «اسم متجرك» as the sample name. See [ZERO-EFFORT-PATH.md](../../ZERO-EFFORT-PATH.md) |
