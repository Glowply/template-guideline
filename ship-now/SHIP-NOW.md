# Ship AI templates now

Written 2026-11-08. This is the short path: Claude builds a store template through the Breakdance MCP, and today's import and today's Store Setup handle it with **no new platform code**. The chapters in this folder describe the fuller system for later. For templates built now, this file wins where they disagree. Things deliberately left for later are in [TO-GO-OVER.txt](../TO-GO-OVER.txt).

This page holds the rules and why each exists. Templates are built on glowplylibrary.com subsites; the steps are in [BUILD-PROMPT.md](BUILD-PROMPT.md) for a new theme and [themes/README.md](themes/README.md) for a new demo of an existing theme. [global-settings.json](global-settings.json) holds the colour and font settings each template starts from.

## What a store needs

| Need | Why | Today |
| --- | --- | --- |
| **Breakdance 3.0.1 and glowply-builder-patch** | The MCP builds pages from elements that only exist in 3.0 (Text, Image, Text Link). A store on 2.6 shows them empty. The 3.0.1 import brings the template's global settings, presets, variables and classes. | Customer stores got Breakdance 3.0.1.2 on 2026-11-08, and glowply-builder-patch after it. The library subsites run 3.0.1 and builder-patch too. |
| **An Arabic storefront** | Templates are written in Arabic, right to left. | Stores default to English, with Arabic only at `/ar/`. After importing an Arabic template, set the store's default language to Arabic in Glowply Translate and install WooCommerce's Arabic language pack (updates are blocked, so install it on purpose). By hand for the pilot. |
| **A listing that only reaches 3.0.1 stores** | The picker reads one shared feed on every store. A 2.6 store that imports an AI template breaks. | Met since customer stores moved to 3.0.1 on 2026-11-08. New demos still go into the feed deactivated until the switch-over ([THEMES-ROADMAP.txt](../THEMES-ROADMAP.txt) section 6). |

## Rules

### 1. Colours: five named palette colours

Send [global-settings.json](global-settings.json) with `breakdance/set-global-settings` before building anything. Change only its six hex values. Store Setup knows what each colour is for from its **label**, so keep every name, label and link exactly as written. A label such as "Brand" would be read as the button colour.

| Write in CSS | Job | Must be | Store Setup shows it as |
| --- | --- | --- | --- |
| `var(--bde-palette-text)` | headings, body text, icons | dark | «لون الكلام» Text |
| `var(--bde-palette-button)` | buy buttons and actions, with a white label | HSL lightness 80% or less | «لون الأزرار» Buttons |
| `var(--bde-palette-footer)` | the footer and any other dark band, with white text | dark | «اللون الأساسي» Brand colour |
| `var(--bde-palette-accent)` | sale badges, the announcement bar, small highlights, with Text on top | HSL lightness above 60% | «لون التمييز» Accent |
| `var(--bde-palette-surface)` | the alternate section and card backgrounds, with Text on top | HSL lightness 82–95% | «خلفية الأقسام» Section background |
| `var(--bde-background-color)` | the page background | white or near-white | not changed by Store Setup |

- **No other colours.** The only exceptions are `#FFFFFF` for text and icons on a Footer or Button fill, and black or white with transparency (`#00000014`) for borders, shadows and photo overlays.
- **No colour variables of our own** (`:root{--x:…}`). Store Setup can't read Breakdance Variables.
- **Text on a Footer or Button fill is always white. Text on Accent or Surface is always Text.** Never put Text-coloured headings on a Footer band.
- **All five must show on the home page.** Store Setup's preview lists only the colours it finds there.

### 1b. The template's own palettes

Each template ships its original colours plus **2 to 4 palettes designed for it**. They go in the same palette, as spare sets of five, numbered after the palette (the original counts as 1):

| Entry name | Holds |
| --- | --- |
| `bde-palette-text-2`, `-button-2`, `-footer-2`, `-accent-2`, `-surface-2` | palette 2 |
| the same names ending in `-3`, `-4`, `-5` | palettes 3 to 5 |

- **Every entry in a set has the same label, the palette's name: "Sand / رملي".** Store Setup shows the part with Arabic letters in Arabic, and the other part in English.
- **A set needs all five colours,** or Store Setup skips it.
- **Each set follows the same "must be" column as the live colours above,** and the template has to look right in every set.
- **Nothing ever links to a numbered entry.** Store Setup copies a set into the five live colours when the merchant picks it. A link to a numbered colour would stop following the palette.
- **When a template has its own sets, Store Setup offers them instead of the 8 ready-made palettes.** A template without sets keeps the ready-made ones.
- [global-settings.json](global-settings.json) already holds two example sets. The palette list is replaced as a whole, so always send the live colours and the sets in one call.

This needs glowply-dashboard 1.113.0, pushed to `main` on 2026-11-08 (`7591363`); stores get it through the usual auto-deploy. On an older store, the sets do nothing, and the store offers the 8 ready-made palettes.

### 2. Fonts

Never write `font-family`. Headings take the heading font and everything else the body font, both from global settings, and Store Setup's fonts step changes both. Sizes and weights are free.

### 3. Sections

Every home-page section is a **root `EssentialElements\Section`**, added with `edit-post`. Its content then goes in with `html-to-page`, using that Section as `parent_id`. Store Setup's Sections step can only hide root Sections.

Set each Section's background on the Section itself, to `var(--bde-background-color)`, `var(--bde-palette-surface)` or `var(--bde-palette-footer)`, or `var(--bde-palette-accent)` for the announcement strip.

### 4. Logo and store details

- The logo is `GlowplyElements\SiteLogo` in the header, inserted with `edit-post`. Keep it on light sections, because merchants upload one logo and it is usually dark.
- Social links use `GlowplyElements\SocialIcons`.
- Never type a store name, phone number, email or social link into the template.

### 5. Photos

- Every photo is an attachment in the library subsite's media library, set on the Image with `edit-post`. Never use `<img src="https://…">`, because the content editor offers a linked image as text, not as a photo the merchant can swap.
- Sources: Pixabay through its API first; Pexels is allowed too. A new theme imports them with WP-CLI (BUILD-PROMPT step 6); a demo file lists their photo ids and the data step imports them.
- Photos must be licensed: no AI images, and no text or watermarks inside the picture.
- Stores load these photos from the library subsite, so it has to stay up.

### 6. Arabic and right to left

- Copy is Egyptian Arabic, written for this store type. Address the shopper the same way throughout.
- Breakdance's Section CSS forces `text-align: left`, so give every content wrapper `text-align: start`.
- Don't use `inset-inline-start/end`: the converter rewrites them to `left`/`right`. Use `margin-inline`, `padding-inline` and `gap`. For anything positioned absolutely, choose `right` or `left` on purpose; in Arabic the start side is the right.

### 7. Phones and breakpoints

- Copy every media query exactly from `get-breakpoints`; any other query is dropped.
- Design for the phone first. Nothing may scroll sideways at 390px.
- Cap the hero's height so products show on the first screen.
- Modern Normalize stays on.

### 8. No site-specific ids

- Product rows use `bd-woo="products"` (set the count and columns with `edit-post`) or `bd-loop="products"` with `bd-limit`, `bd-orderby` or `bd-featured`, never product or category ids.
- **Every product row needs an empty state.** Templates on their own subdomain bring no sample products, so a new store's rows start empty, and WooCommerce then prints "No products found" in English. Set the row's `content.content.advanced.when_empty` to a small Global Block with one Arabic line.
- Links go only to pages every store has: home, shop, cart, checkout, account.

### 9. Shop pages

- Build the product page and the shop page as templates (`create-template` plus `bd-woo` markers).
- Cart, checkout and account keep WooCommerce's own elements (`Woopageshoppingcart`, `Woopagecheckout`, `Woopageaccount`) inside a root Section. Glowply's code owns the checkout fields.
  - They must be builder pages at the slugs `cart`, `checkout` and `my-account`.
  - The store's pre-import cleanup permanently deletes its own copies of these pages, and the library exports only pages that hold builder data.
  - A plain WooCommerce page is skipped, and the store is left without it. This happened to «نسمة»'s first import on 2026-11-10.

## Build steps

The full steps are in [BUILD-PROMPT.md](BUILD-PROMPT.md) (a new theme) and [themes/README.md](themes/README.md) (a new demo). In short:

0. **Library subsite.** Created on glowplylibrary.com with WP-CLI. Breakdance's one-time setup is triggered before anything else, then the settings: theme off, Modern Normalize on, and the design-library export switches on.
1. **Colours and fonts.** Send `global-settings.json` with the template's values.
2. **Photos.** Import them into the subsite's media library (rule 5).
3. **Demo content.** EGP, 3 categories and 6 products, so the design previews like a real store. Stores never get these.
4. **Header and footer.** Create them with `create-template`, shown everywhere. Add the logo, menu and social icons with `edit-post`, then the rest with `html-to-page`.
5. **Home.** Create the page with `create-post`. For each section, add a root Section with `edit-post`, then fill it with `html-to-page`. Then run `set-home-page`.
6. **Product, shop, cart, checkout and account** (rule 9). No theme builds a 404 page yet, so stores show the default one ([TO-GO-OVER.txt](../TO-GO-OVER.txt)).
7. **Check.** Work through the checklist below.
8. **Publish.** The demo goes into the feed deactivated (the build-demo `feed` step, or `glowply/add-website` with `active: false`) and gets its thumbnail, both without asking ([OWNER-RULES.txt](../OWNER-RULES.txt) rule 2). It's activated after the owner's sign-off. Never push template-guideline to GitHub until the owner says so (rule 1).

## Done checklist

Store Setup and the content editor aren't on the library, so check these on a store after a test import. Open Store Setup (`/?glowply-store-setup=1`) and look only; don't save anything:
- [ ] The Colours step shows five colours, one per job.
- [ ] The palette cards are the template's original plus its own sets, under their Arabic names.
- [ ] Each palette recolours the whole page, with nothing left in the template's own colours.
- [ ] Text stays readable on every band with every palette.
- [ ] Switching the font pair changes both headings and body text.
- [ ] An uploaded logo appears in the header.
- [ ] The Sections step lists every home section, and hiding one hides it.
- [ ] In the content editor (`?glowply-edit=1`), every text and every photo can be changed.

On the library subsite and on the test store, in Arabic, at 390px and on desktop:
- [ ] Right to left, nothing scrolls sideways, and products show on the first screen.
- [ ] Every word is written for this store type: no English, and no copy left over from another type.
- [ ] No AI images, text inside photos or watermarks.
- [ ] No demo phone numbers or emails, no `#` links, no typed-in social links.
- [ ] One sale-badge style, and every price in one format.
- [ ] No reviews block, timers, visitor counts or invented numbers.
- [ ] Payment logos only for methods the store takes, or none.
- [ ] Policy links in the footer, not the main menu.
- [ ] One main button on the product page, and cart and checkout work on a phone.

## Proof on the test site (2026-11-08)

A one-page proof, built with these rules, is the home page of nxndbdndndtest (page 335): four root Sections (page background, accent, section background, brand colour), the logo element, a product row and a media-library photo.

**Confirmed:**
- Store Setup reads the five colours with the right jobs: Text, Buttons, Brand (the Footer entry), Accent and Section background, and leaves the page background alone.
- Previewing ready-made palettes (hovering «بحري» and «وردي ناعم») recolours every part of the page: text, both buttons, the accent strip, the section background and the brand band. Nothing was saved.
- The content editor offers all 12 texts and the photo, and treats the four Sections as hideable sections.
- Headings use the heading font and everything else the body font, both from global settings.
- At 390px nothing scrolls sideways, and logged-out visitors see the whole page.
- The converter keeps `var(--bde-palette-…)` as written in every class.

**Not confirmed yet:**
- **Template palettes in the real Store Setup.** The test site's Glowply Dashboard predates 1.113.0 (its Store Setup files are from late October), so it still offered the 8 ready-made palettes.
- **The accent sale badge.** The site has no products, so the row printed WooCommerce's English "No products found" (see the empty-state rule).
- **Right to left from the store language.** The site is still English, so the proof sets `direction: rtl` in its own classes; a real template relies on the store being Arabic.
- **Uploading a logo and switching fonts.** Both would have saved changes.

Also seen: Store Setup on the test site reopens on colours saved there before (a blue brand colour), because no template was imported. A real import starts fresh. The admin-only "pro-only features" banner is because the test site runs unlicensed stock Breakdance.

## Proof on a library subsite (2026-11-08)

Built the same page on a new glowplylibrary.com subsite: blog 96, `https://glowplylibrary.com/ship-now-proof/`, hidden from search engines; page 10 is its home page.
- **How:** WP-CLI through the library's connection, which runs each Breakdance tool on the subsite (`wp --url=…/ship-now-proof/ --user=glowply eval …`). The library's own connection reaches only the main site. One build script ran the whole page with no warnings.
- **Setup:** the subsite needed Breakdance's theme takeover switched on (a new subsite gets WordPress's default theme) and Modern Normalize on. Both are one settings call.
- **Confirmed:**
  - colours, fonts, the logo, the media-library photo (served from the subsite's own uploads) and the CSS files under `uploads/sites/96/` all render;
  - applying the same override Store Setup uses (the «بحري» palette's values on `:root`) recolours every part of the page;
  - nothing scrolls sideways at 390px.
- **Not testable there:** Store Setup and the content editor (glowply-dashboard isn't on the library).
- **Before a store can import from it:** turn on the subsite's full-site import (Breakdance's Design Library setting, off by default), and give it a feed entry, which every store's picker reads.
- **First import came through incomplete.** The store got the pages, logo, product row and photo, but no colour settings and no classes, so everything showed in Breakdance's defaults.
  - The library side had lost both: the subsite's global settings and classes options were deleted after the build, and the import copied that faithfully.
  - Breakdance's one-time subsite setup ran at the same second as the import's requests (its fallback templates were created twice at 16:55:12). The setup code itself doesn't touch those options, and I didn't find what deleted them.
  - Fixed by setting the colours again and rebuilding the page. The library then served both over the web.
  - **Rules for every library build:** open the new subsite's dashboard once before building. Before listing it, check over the web that it serves its global settings and classes, by posting `action=breakdance_get_global_settings_for_design_library` and `action=breakdance_get_oxy_selectors_for_design_library` to `/<subsite>/wp-admin/admin-ajax.php`. Both must come back non-empty.

## End to end: library to store (2026-11-08)

The proof page was imported from the library subsite into a 3.0.1 store (tesadasdtest.myglowply.com, which runs glowply-dashboard 1.113.0) through the normal Template Library, after a feed entry was added on glowplylibrary.com. On the second import:
- **The page matches the library page exactly:** the colours on all four Sections, the buttons, text and band; Alexandria headings and IBM Plex body text; the logo; the photo (loaded from the library); and the class stylesheet.
- **Store Setup's Colours step offers exactly the template's palettes:** «ألوان القالب», «رملي» and «زيتوني», with no shared palettes. The five colours map to the right jobs, and hovering each palette recolours the whole preview with its own five values. Nothing was saved.
- **The content editor offers all 12 texts and the photo, with 4 hideable sections.** Nothing scrolls sideways at 390px.
- **Found:** Store Setup remembers a merchant's colours per template, and a re-import of the same template keeps them. After the first, broken import it had worked out fallback colours (dark grey `#23262B`, a light grey mixed from it, and its default section background) and saved them. They survived the re-import, so Store Setup reopened on them instead of the template's colours. Picking «ألوان القالب» puts the template's colours back. Normal merchants re-importing keep their own colours, which is intended. Keep it in mind when testing.

## Known limits of this path

- **Template palettes need glowply-dashboard 1.113.0** (rule 1b). A store still on an older version offers the 8 ready-made palettes instead.
- **Custom colours.** Text on Footer and Button fills is always white, so a merchant who picks a light brand or button colour gets low contrast. The ready-made palettes are fine, except Coral's buttons (white on `#F26B5B` is about 3:1), which is an existing issue. The full colour system fixes this later.
- **Font sizes.** Arabic fonts render at different sizes, and switching fonts in Store Setup doesn't re-tune them.
- **No sample products.** The importer names the products CSV after the first folder in the template's URL, and a template on its own subdomain has none. So new stores start without demo products: the automatic import skips them rather than adding WooCommerce's generic ones. A five-line fix is listed in TO-GO-OVER.txt.
- **Moving to the full system later.** Each ship-now template will need converting from palette colours to the `--store-*` tokens.
