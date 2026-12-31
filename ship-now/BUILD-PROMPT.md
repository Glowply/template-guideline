# Instructions: build one Glowply store design

Give these to the Claude session that builds a template, together with a filled-in [BRIEF.md](BRIEF.md). Written 2026-11-08 from the ship-now proof (library subsite → real store, verified end to end). [SHIP-NOW.md](SHIP-NOW.md) explains why each rule exists.

This file is for building a **new theme**. A new **demo** of an existing theme (same layout, another store type) needs only a demo file and `tools/build-demo.js`: see [themes/README.md](themes/README.md). A new theme is finished by splitting it the same way: `themes/<theme>/layout.php` + `theme.json`.

---

## Your job

Build one complete store design for Glowply on its own glowplylibrary.com subsite, from the brief. Glowply merchants are small Egyptian brands who are not technical. Each store is imported from your subsite, and the merchant then changes colours, fonts, logo, texts, photos and sections with Glowply's Store Setup and content editor. So every rule below exists because breaking it breaks one of those tools on every store that imports your design.

Work in Arabic, right to left, phone first. Write all copy in Egyptian Arabic for the store type in the brief.

## How to work on the library

- **Connection:** you're connected to glowplylibrary.com's main site. Breakdance's tools act on whichever site the request reaches, so run them on your subsite through WP-CLI: `node tools/run-ability.js <ability> <params.json> <subsite-url>` prints the command; pass it to `agent-connector-for-wp/wp-cli`. For a long build, put several tool calls in one PHP script and run it once (see "Build").
- **Use WP-CLI only for:** `site create`, `media import`, demo content (`wp wc`, `wp option update`), running Breakdance abilities on your subsite, and read-only checks. Never use the shell, file, PHP-eval or login-link tools, and never touch another subsite or the main site.
- **Read Breakdance's guides first:** call `breakdance/get-instructions` and `breakdance/get-ecommerce-instructions` before building. **Where they disagree with this file, this file wins.** The differences are listed under "Rules".
- **Stop and ask** when an input is missing, a check fails, or something would be deleted (deletes are permanent). When a rule needs a Glowply element the library doesn't have, leave its slot empty and list it in the report; never imitate it in HTML.

## Steps

**Before step 1, check the category** ([OWNER-RULES.txt](../OWNER-RULES.txt) rules 9 and 10): it still needs a design by the number on the Store categories page, and the layout you're about to use isn't used in that category yet. If either fails, stop and say so.

1. **Check the block list, then read the brief.** We don't build smoking or underwear/lingerie templates ([OWNER-RULES.txt](../OWNER-RULES.txt) rule 8): stop and say so. Ask only questions that block the build. Pick sensible defaults for the rest and list them in your report.
2. **Create the subsite:** `site create --slug=<design-slug> --title="<English name>" --private --porcelain`.
3. **Trigger Breakdance's subsite setup before anything else.** POST `action=breakdance_get_design_set` to `https://glowplylibrary.com/<slug>/wp-admin/admin-ajax.php`. Any admin request runs the one-time setup; if it runs mid-build, the first proof showed colours and classes can be lost.
4. **Settings** (`breakdance/set-settings`): `theme.theme_disabled: true`, `advanced.modern_normalize_enabled: true`, and `design_library` with `copy_from_frontend_enabled`, `relies_on_global_settings`, `relies_on_design_presets` and `full_site_import_enabled` all `true`. Stores can't import the design without the last four. Breakdance's own note says to change no settings; that note is for stores, and this is the library.
5. **Colours and fonts:** send [global-settings.json](global-settings.json) with your values (rule 1). The original palette and 2–4 alternative sets go in one call. Send only the file's `settings` object; leave out its `_how` note. `set-global-settings` merges into what is stored, so to remove a key, send it as `null`.
6. **Photos** from Pixabay (rule 5):
   - The key is `PIXABAY_API_KEY` in `C:\Users\Dell\.glowply\stock-keys.env`. Load it from there; never print it or copy it into the project.
   - Search `https://pixabay.com/api/?key=…&q=<English words>&image_type=photo&safesearch=true&per_page=50`, adding `&orientation=vertical` or `horizontal` to suit the slot. Search in English only: the API has no Arabic.
   - Each hit gives `pageURL`, `tags`, `user` and `largeImageURL` (at most 1280 px on the long side). Larger files need full API access, which we don't have yet. So use landscape photos, which come out 1280 px wide, for wide heroes.
   - Import each with `media import "<largeImageURL>" --porcelain` straight away, then set its Arabic alt text. The API asks you to cache results, not re-query, and a stored download link may stop working.
   - Keep a list of attachment id, Pixabay page URL and photographer for the report.
   - Stay under 100 requests a minute.
7. **Demo content,** so the design previews like a real store: currency EGP with 0 decimals and the symbol after the price (`woocommerce_currency`, `woocommerce_price_num_decimals`, `woocommerce_currency_pos: right_space`), 3 product categories with one photo each, and 6 products with Arabic names and short descriptions: 4 featured, 2 on sale. Stores never receive these; they only make your subsite look full.
8. **Build** (see "Build" for what to build): the header, the footer, the home page, the single product template and the shop template.
9. **Self-check:** run the "Before you report" checklist. Fix what fails.
10. **Report** in the format at the end.

## Rules

### 1. Colours: five named palette colours, nothing else

Only these, from [global-settings.json](global-settings.json):

| CSS | Job | Must be |
| --- | --- | --- |
| `var(--bde-palette-text)` | headings, body text, icons | dark |
| `var(--bde-palette-button)` | buy buttons and actions, white label | HSL lightness 80% or less |
| `var(--bde-palette-footer)` | footer and other dark bands, white text | dark |
| `var(--bde-palette-accent)` | badges, the announcement strip, small highlights, Text on top | HSL lightness above 60% |
| `var(--bde-palette-surface)` | alternate sections and cards, Text on top | HSL lightness 82–95% |
| `var(--bde-background-color)` | the page | white or near-white |

- Keep the labels and names in the file exactly. Store Setup reads the labels to know each colour's job.
- The only other colours allowed are `#FFFFFF` for text and icons on Footer or Button fills, and black or white with transparency for borders, shadows and photo overlays.
- **Differs from Breakdance's guide:** never declare colour variables (`:root { --x: … }`). Store Setup can't read them.
- Text on a Footer or Button fill is white. Text on Accent or Surface is Text.
- All five colours must appear on the home page.
- **Alternative palettes:** sets named `bde-palette-<role>-2` … `-5`, every entry in a set labelled with that palette's name, "English / عربي". Each set must follow the "Must be" column, and the design must look right in every set. Never reference a numbered entry anywhere.

### 2. Fonts

- **Differs from Breakdance's guide:** never write `font-family`. Fonts come from `typography.heading_font` and `typography.body_font` in global settings, so Store Setup can switch them.
- Use one of these pairs (heading + body):
  - IBM Plex Sans Arabic + IBM Plex Sans Arabic
  - Noto Kufi Arabic + Tajawal
  - Cairo + Almarai
  - Readex Pro + Tajawal
  - Alexandria + IBM Plex Sans Arabic
  - Markazi Text + IBM Plex Sans Arabic

### 3. Page structure

- **Differs from Breakdance's guide:** every home-page section is a root `EssentialElements\Section`, inserted with `edit-post`. Its content then goes in with `html-to-page`, using that Section's id as `parent_id`. Store Setup can only hide root Sections.
- Set each Section's background on the Section itself (`design.background.color`) to one of the palette colours, and its vertical padding on the Section too (56px desktop, 36px phone is the default).
- Headers, footers and templates don't need root Sections.

### 4. Logo, store details, links

- The logo is `GlowplyElements\SiteLogo`, inserted with `edit-post`. Put it on a light background only: merchants upload one logo, usually dark.
- Social links use `GlowplyElements\SocialIcons`. The library's glowply-elements (0.3.0 on 2026-11-08) doesn't have it yet; until it is updated, leave social links out and say so in the report.
- Never type a store name, phone number, email, address or social link. The merchant's own settings provide them.
- **The header fits any store name, in full.**
  - Most stores have no logo, so the header shows the store's name, Latin or Arabic.
  - At 390px, a 40-character Latin name (Store Setup's limit, for example «Maison Lumière Handmade Candles & Home S») wraps onto at most two lines. The cart and menu stay on the first screen beside or below it, and nothing is cut off or hidden.
  - A two-letter name («نور») must not leave the header looking empty.
- Links go only to pages every store has: `/`, `/shop/`, `/cart/`, `/checkout/`, `/my-account/`.

### 5. Photos

- **Differs from Breakdance's guide:** every image is a media-library attachment. Write `<img src>` with any placeholder in `html-to-page`, then set the Image to `{"from":"media_library","media":{"id":N}}` with `edit-post`. The content editor only lets merchants swap library images.
- **Choose every photo by [PHOTOS.md](PHOTOS.md):** sources and licences, what to pick, what to avoid, sizes per slot and Arabic alt text. Pixabay comes first, through its API (step 6).
- Every image arrives set to load lazily. Set the hero image to load first.

### 6. Shop parts

- **Product rows on pages:** `<div bd-woo="products"></div>`, then set `content.content.product_count`, `content.content.show_products` (featured / sale / all) and `design.layout.products_per_row` with `edit-post`.
- **Every product row needs an empty state.** New stores start with no products, and WooCommerce then prints English text. Set `content.content.advanced.when_empty` to a small Global Block holding one Arabic line.
- **Category tiles:** a `bd-loop="terms"` loop on `product_cat` with `bd-hide-empty`. Never use category or product ids.
- **Category tiles look finished without a photo.**
  - Merchants rarely give a category a picture, so a photo-less tile is a new store's normal look, not an edge case.
  - Design that state on purpose: for example, the category name set large on a palette surface, in the tile's shape. Never show a grey box with an image icon.
  - The tiles must also hold up with one category on its own and with a long name («حاجات تانية للبيت والهدايا والمناسبات»).
  - The real-store check found the grey-arch version on «عطّار».
- **Product cards take whatever photos the merchant uploads.**
  - Fix the photo frame's ratio and crop with `object-fit: cover`, so wide, tall and square photos sit in one even row.
  - A product with no photo gets a tidy frame on a palette surface.
  - Long names (two lines and more) and Latin names don't push the price or the button out of line with the cards beside them.
- **Product page:** a `breakdance_template` with `template_type: "product"`, built from one `bd-woo="product"` wrapper and the part markers. One main button. Follow the gallery sizing rules in Breakdance's guide. The wrapper puts its children inside WooCommerce's `div.product`, so put a two-column grid on `.<prefix>pdp > .product`, not on the wrapper.
- **Shop page:** a template with `template_type: "all-product-archives"`, built around `bd-woo="shop"`. Its heading is `bd-bind="archive_title"` with `bd-params='{"disable_prefix":"true"}'`; without that it reads "Archives: …" or "Category: …".
- **Cart, checkout and account pages:** a store permanently deletes its own copies before an import and keeps the template's, but the library only exports builder pages. So turn the subsite's `cart`, `checkout` and `my-account` pages into builder pages. Empty their WordPress content, which holds WooCommerce's block markup. Then add a heading and one `EssentialElements\Woopageshoppingcart`, `Woopagecheckout` or `Woopageaccount` element. Keep the slugs. Glowply owns the checkout fields; don't rebuild them.
- **Header:** `bd-woo="mini-cart"` and `bd-woo="search"`, never hand-built.
- **Inserted elements bring Breakdance's sample content.** Overwrite every default they come with (sample text, English labels).

### 7. Arabic, right to left, phones

- Every content wrapper gets `text-align: start` (Breakdance's Section CSS forces left), and `direction: rtl` while the authoring subsite's language is English.
- Library subsites keep the English site language, so the builder canvas is left to right and its alignment buttons do what they say (owner's call, 2026-11-22, after two days in Arabic). Public pages still load in Arabic, like stores, through the library's must-use plugin `glowply-library-front-arabic.php` (since 2026-11-23; source in `tools/library-mu/`), so WooCommerce's own text is Arabic in previews and thumbnails while wp-admin and the builder stay English. Every library site has `glowply_admin_lang` = `en`, so the builder stays English.
- Don't use `inset-inline-start/end`: the converter rewrites them to left/right. Use `margin-inline`, `padding-inline` and `gap`. For anything positioned absolutely, choose `right` or `left` on purpose (in Arabic, start is the right).
- Copy every `@media` query exactly from `get-breakpoints`.
- Nothing may scroll sideways at 390px.
- The hero is at most 70svh on phones, so products show on the first screen.

### 8. Classes

- Prefix every class with the subsite's `css_prefix` from `site-info`. It's unique per design.
- Use flat single-class selectors only.

### 9. Honest content

- No reviews, ratings, timers, visitor counts, "sold" numbers or discounts you invented.
- No payment logos.
- No "free delivery over X" or delivery times. Those are the merchant's to set.
- One sale-badge style, and prices in WooCommerce's single format.
- Write copy for this store type only, never generic copy borrowed from another type.

## Build

Default home page, top to bottom. Where the brief's Structure section sets elements, order, shape, composition or scale and density, follow the brief instead:

1. **Announcement strip** (Accent): one static line, nothing time-limited.
2. **Hero** (page background, or a photo with a dark overlay and white text): one headline, one short line, one button to `/shop/`.
3. **Category tiles** (terms loop).
4. **Product row**, featured or newest (Surface or page background).
5. **Brand story:** a photo and two or three sentences about the kind of brand this design suits (Surface).
6. **A second product row**, on sale, with an empty state.
7. **Trust row:** three short honest lines (easy ordering, help on WhatsApp, returns per the store's policy), no numbers.

**Header** (`breakdance_header`, everywhere, light background): the logo, links to pages every store has (rule 4), search and mini cart. On phones, a menu button, or one line that scrolls sideways inside itself when there are only three or four links.

**Footer** (`breakdance_footer`, everywhere, Footer colour): store links, social icons, and a short line about the store, written so the merchant can edit it.

**Layout defaults:**
- product grids: 4 columns on desktop, 3 on tablet, 2 on phones;
- card image ratio 3:4 for fashion, 1:1 otherwise;
- one corner radius across the design;
- headings 40/28/20px on desktop, about 75% of that on phones;
- body text 16px, line height 1.7–1.8;
- headings line height 1.3–1.4.

**Batching:** build each page with one script that runs the tools in sequence (create, Sections, logo, `html-to-page` per Section, image and product-row updates). Stop on the first error. After each `html-to-page`, read its warnings and check the result with `get-post-tree` and `preview-post`. Rebuilding a page means deleting its root elements and running the script again on the same page id.

## Before you report

- [ ] The site is live, not in maintenance mode. WooCommerce's coming-soon mode and Breakdance's maintenance mode are both off, so a logged-out visitor sees the home, product, shop and cart pages. A new subsite starts in coming-soon mode; turn it off with `wp option update woocommerce_coming_soon no`.
- [ ] `breakdance_get_global_settings_for_design_library` and `breakdance_get_oxy_selectors_for_design_library`, POSTed to the subsite's `admin-ajax.php`, both return non-empty data. The first must include your palette.
- [ ] `breakdance_design_lib_get_ids_of_posts_and_pages_to_export`, POSTed the same way, lists the home, cart, checkout and my-account pages.
- [ ] Every home section is a root Section with a palette background, and all five colours appear on the home page.
- [ ] No `font-family`, no colour variables, no hex colours except the allowed ones (search your CSS).
- [ ] No typed store details, `#` links, invented numbers, payment logos or English text.
- [ ] Every image is from the media library, and every product row has an Arabic empty state.
- [ ] Desktop and 390px both checked in the browser: nothing scrolls sideways, and products show on the first phone screen.
- [ ] Each alternative palette, applied by overriding the five `--bde-palette-*` values on `:root` in the browser, still reads well everywhere. Turn transitions off first (`*{transition:none!important}`), or buttons read as their old colour.
- [ ] For a new theme or a layout change: the real-store check ([OWNER-RULES.txt](../OWNER-RULES.txt), rule 7). The theme imported into a test store with rough sample content still works and looks cared for at 1440 and 390, including the header with the long name, the photo-less category tile and the product cards (rules 4 and 6) (`node tools/real-store-check.js run …`).

## Report format

1. **Subsite:** URL, blog id, css_prefix.
2. **What you built:** each page or template with its id, and the home sections in order.
3. **Palettes:** the five values for the original and for each alternative set, with names.
4. **Fonts:** the pair you chose.
5. **Photos:** attachment id, Pixabay (or Pexels) page URL and photographer for each.
6. **Checklist:** each line pass or fail, and what you fixed.
7. **Defaults you chose,** and anything left for the owner (demo products, sign-off). The thumbnail and the inactive feed entry are done for you ([OWNER-RULES.txt](../OWNER-RULES.txt)).
8. **Screenshots:** home on desktop and at 390px.
