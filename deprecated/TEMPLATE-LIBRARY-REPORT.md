> **Deprecated 2026-11-11.** Kept for the record only; see [README.md](README.md) for what replaced it.

# The template library: what Glowply should do next

Report, 2026-11-01, updated 2026-11-02 with the decisions settled that day. It sums up the findings and decisions of the template work so far. The detailed specs are chapter 1 ([Colours](colors/COLORS.md)), chapter 2 ([Base kit](base-kit/BASE-KIT.md)) and chapter 3 ([Typography](typography/TYPOGRAPHY.md)). When building starts, this report moves into glowply-dashboard with the chapters, as part of `template-guideline/`.

## Recommendation in one paragraph

**Stop using the design library as the source of new templates.** Replace it with a small set of Glowply-owned templates that Claude builds through the Breakdance MCP to a written contract. **Keep glowplylibrary.com online** until existing stores no longer load images from it.

Launch with **4 designs, each shown with 6 business-type content packs**: Egyptian-Arabic copy, licensed photos and a choice of homepage sections. Every store is **Arabic, right to left, by default**. Ship in phases: a pilot first (one fashion design with two packs), then the launch set, then retire the old templates from the picker.

## 1. Why the current library has to go

| Problem | Evidence |
| --- | --- |
| Built for another market | 30 third-party demo sites, written in English and laid out left to right. Arabic is a translation layer on top. |
| Store Setup can't recolour them reliably | Store Setup guesses each colour's role from the template author's labels. Only 2 of about 30 templates were ever checked by hand. 14 templates keep a hidden copy of their colours (`--bdp-*`) that never changes, and buttons and shop parts hold fixed colours. |
| Built on a feature Breakdance is retiring | The library relies on Breakdance's colour palette, which Breakdance 3.0.1 deprecates in favour of Variables. |
| Every store depends on the library staying online | Images are never copied into stores. They load from glowplylibrary.com forever. |
| Unbalanced and messy | 20 of 29 store templates are fashion. There are duplicate names, and an internal test ("test template 3") is live in every customer's picker. |
| Fragile import | Duplicate pages, a window where a failed import leaves a store with no pages, and the shop page being recreated. |

## 2. What replaces it: a template system, not a pile of templates

**Principle: templates differ in look, never in shopping behaviour.** Cart, checkout, product page and every claim (delivery, stock, reviews, payment methods) work the same in every store. Templates change the look only.

**The contract has three chapters, all drafted:**
- **Chapter 1, Colours:**
  - Every template uses the same fixed colour names (`--store-*`), computed from 4 merchant inputs: brand, button, accent, background.
  - Each section gets one of 5 section looks: default, alternate, brand, highlight, on a photo.
  - Each template ships 3–4 palettes.
  - A checker guarantees readable text, so Store Setup recolours any template with no per-template review.
- **Chapter 2, Base kit:** the features every store shares.
  - **Shared pages:** shop, product, cart and checkout, built once, plus four policy pages generated from the merchant's answers.
  - **The shopping kit:**
    - cart drawer
    - free-delivery bar
    - sticky buy bar on phones
    - delivery and cash-on-delivery information on the product page
    - payment badges from the methods actually switched on
  - **15 honesty rules:** no fake timers, visitor counts, reviews or discounts.
  - **What templates must and must never do.**
- **Chapter 3, Typography:**
  - Every template uses the same fixed type names (`--store-*`): two font roles, heading and text, plus sizes, line-heights and weights.
  - Fonts come from a catalog of 12 Arabic fonts. Each one is measured, so a size looks the same whatever font fills it.
  - When a merchant changes a font, Store Setup rewrites 9 values and the design holds, with nothing to review.
  - A checker tests each template's type file, and a lint checks the HTML and CSS a template sends to the builder.

**Decided so far** (by 2026-11-01):
- **Arabic, right to left, is the storefront default, at `/`.** English is an optional second language at `/en/`. Tested locally on 2026-11-01: it works at platform level, with fixes listed in section 6.
- **Light templates only at launch.** The dark look comes from dark sections on a light template.
- **Each template's own site serves its colour file,** and the store fetches it during the import.
- **Colour details:** the background is a row of swatches, not a colour picker. Review stars are a fixed amber. Logos stay out of dark bands. Merchants get no switch for section looks, for now.
- **Fonts:** a catalog of 12 measured fonts in two roles. Font files come from Google through Breakdance's own link. There is no separate English font at launch, because every catalog font includes English letters. Markazi Text replaces Amiri in the Classic pair.
- **One button per buy box.** An optional store-wide "order now" mode is for single-product stores.
- **The code splits in two:** store-facing logic goes in glowply-dashboard, anything that reaches into Breakdance goes in glowply-builder-patch, and stock Breakdance stays stock.
- **Not built:** newsletter, wishlist, compare, an order form on the product page, or any fake urgency.

**Settled 2026-11-02** by Claude, on your instruction to settle everything. Each one is reversible:
- **Launch size:** the pilot is 1 design (fashion) × 2 packs. The launch set is 4 designs × 6 packs (section 3).
- **How distinct designs are:** a shared base with real variety (headers, cards, product-page layouts, section styles), not fully separate designs.
- **Photography:** licensed stock, under a licence that covers use in templates delivered to customer stores. No AI-generated images at launch. Until the licence is bought, designs are built with placeholder images, and the photos are swapped in per pack.
- **Who approves designs:** you.
- **Old templates leave the picker at the launch set** (section 5).
- **Content packs bring no products or categories into a store** (section 3).
- **Existing stores stay on today's code.** New kit pieces apply only to new-format stores (section 5). Fixes for broken behaviour ship to every store; section 5 lists them.
- **Digits and currency:** Western digits everywhere, with "," for thousands. The label follows the number after a space: «ج.م» for EGP, «ر.س» for SAR, «د.إ» for AED. Arabic-Indic digits aren't offered at launch.
- **Layout tokens:** four fixed-id Variables. `--store-card-ratio` defaults to 1/1 (4/5 for fashion), `--store-media-ratio` is 1/1, and `--store-section-space` and `--store-radius` are set per template. Store Setup offers no card-shape choice at launch.
- **One setup tool with three abilities** (colours, type and layout), in one builder-patch module (section 6).
- **Where templates are authored:** each design on its own `*.myglowply.com` site (section 4).
- **Language at import:** the import sets Arabic as the default only on a store's first import, during onboarding. Re-importing from the Template Library never changes the default language.
- **Template copy is Arabic only,** in Egyptian Arabic. A store that adds English translates its own copy with Glowply Translate.
- **Template links** go only to `/shop/` or to pages the template itself ships, never to a category or a product. Letting merchants edit links comes later.
- **Policy pages:** four pages generated from the merchant's answers: «الشحن والتوصيل», «الاستبدال والاسترجاع», «سياسة الخصوصية» and «الشروط والأحكام». They are in Arabic only at launch, in Egyptian Arabic. A legal review of the wording comes before launch.
- **Order now** is labelled «اطلب دلوقتي». In that mode, cards open the product page, and the product page's button goes straight to checkout, without the cart drawer.
- **Sale badge:** «خصم 25%», floored, shown only at 5% or more.
- **WhatsApp:** when the phone bottom bar has WhatsApp, the floating WhatsApp button hides on phones. It also hides on the cart and checkout pages.
- **Global Settings colour and font controls are hidden** on new-format stores, in both panel modes, with no admin bypass.
- **No quick look and no search autocomplete at launch.** Variable products in grids link to the product page, and search goes to the results page.
- **Purchase pixel:** it fires for paid orders only. The trade-off is in section 6.

Each chapter's "Decisions in this draft" holds the rest. Chapter 3's check by native readers is the one item still open (section 8).

## 3. Shape of the catalogue: designs × business-type packs

- **A design** is the look: header style, product-card style, product-page layout, homepage sections, palettes, fonts.
- **A content pack** is a business type: which homepage sections show, their Egyptian-Arabic copy and their licensed photos. Its sample products live only on the template's own demo site, so the picker preview looks full.
- **An import brings no products or categories into a store** (decided 2026-11-02). The merchant adds their own. Until they do, empty product rows stay hidden, and category rows wait for the merchant to pick categories (chapter 2).
- **The picker asks "what do you sell?" first,** then shows each design filled with that business's content.

How a pack's copy, photos and section choices reach a store, and the picker's new first step, aren't specified yet. Both are Phase 2 work, needed for the pilot's two packs.

This is how the market leader works. EasyOrders shows **18 themes × 144 business-type demos** in 21 categories, and every demo of a theme shares exactly the same code. Content carries the variety, and content is the cheap part to make.

**Launch set (decided 2026-11-02):**

| Designs (4), covering store shapes | Content packs (6) |
| --- | --- |
| Small brand-led catalogue, lifestyle photos | Clothes and fashion «ملابس وأزياء» |
| Editorial / premium | Beauty and care «تجميل وعناية» |
| Large catalogue, category-led, search-first | Home furnishings and decor «مفروشات وديكور» |
| Food and sweets | Accessories and gifts «إكسسوارات وهدايا» |
| | Food and sweets «أكل وحلويات» |
| | Kids' products «منتجات أطفال» |

The four design shapes are the ones the first draft proposed. Its optional fifth design (kids, playful) is dropped, and kids' products are a pack instead.

**Check against data before Phase 3:** which old templates merchants pick (glowply.com already logs template choices), which of those stores stay active, and what the first customers actually sell. If the data points elsewhere, change the packs before building them.

**Where we can beat EasyOrders.** All of their demos are English and use a Latin font. Their themes also use fake urgency (timers, visitor counts), placeholder copy carried over from other categories, and payment logos for methods stores don't take. We beat them by being:
- Arabic-first, with Egyptian copy;
- honest about every claim;
- consistent in quality across every design and pack.

## 4. How a template gets made

1. **Design** the pages as an HTML/CSS prototype. You approve it before anything is built.
2. **Prepare the design's authoring site.**
   - Breakdance 3.0.1 and glowply-builder-patch installed.
   - Breakdance's MCP switched on for that site only (`GLOWPLY_ALLOW_AGENTS`).
   - Never the "Universal Abilities" add-on, which gives shell and PHP access.
   - Breakdance set up by opening the dashboard once.
   - Its default language set to Arabic, by you (section 7, "Before building").
   - No element the recipes use switched off in the Elements Manager.
   - The fixed tokens seeded with fixed IDs by the setup tool's three abilities, in order: colours, type, layout. Each is checked with `get-css-variables`, and after the layout seed the setup tool's read-only status ability reports no problems, before any page is built.
3. **Build with the MCP using the kit's recipes:**
   - real Section blocks the merchant can hide;
   - Glowply's own logo, contact and payment elements;
   - Egyptian-Arabic copy only, with links only to `/shop/` or the template's own pages;
   - the type lint (`check-type.mjs --lint`) before every html-to-page call, and none of the stock MCP guides' type or colour advice;
   - every image imported into the media library with Glowply's image tools (placeholders until the photo licence is in place);
   - the hero image loading first.
4. **Check:** the colour checker, the type checker and the template linter, then a real-browser pass at phone width in Arabic and English, against a fixed set of test products.
5. **Publish:** add it to the template feed with its content packs. The sample products stay on the demo site, for the picker preview. The owner switches on the authoring site's Breakdance design library (Settings › Design Library › "Turn This Website Into a Design Set"; `is_copy_from_frontend_enabled`) and records any library password with the feed entry. The agent can't, because `set-settings` is off-limits.

**Each design is built on its own `*.myglowply.com` site,** cloned from the base clone (decided 2026-11-02). nxndbdndndtest.myglowply.com stays the sandbox. glowplylibrary.com multisite subsites aren't used for new templates. The multisite worked when tested on 2026-11-01, but it needs a network super admin, one connection per subsite, and the IDs seeded on each subsite. Separate sites need none of that, and they already run glowply-dashboard, where the colour-file handler goes.

## 5. What happens to the old library and existing stores

- **Remove "test template 3" from the production picker now.** Not done yet (2026-11-02).
- **Keep offering the old templates until the new launch set is live,** then remove them from the picker (decided 2026-11-02).
- **Keep glowplylibrary.com online.** Every store built from it loads its images from there. Turning it off would break those stores. A one-off media migration (copying the images into each store and rewriting the links) is the only way to retire it.
- **Existing stores keep English as their default language.** Switching an existing store breaks its `/ar/` links and orphans its translations, so it needs redirects and a translation migration. New stores start Arabic, set by the import on their first import. Re-importing from the Template Library never changes a store's default language.
- **Existing stores stay on today's code** (decided 2026-11-02). New kit pieces apply only to stores whose template is new-format, meaning it brought a colour file (`glowply_template_colors`). That covers the storefront stylesheet, the new elements and widgets, Store Setup's new paths, and the new currency label and sale badge. Fixes for broken behaviour are the exception: they ship to every store.
  - **Every store:**
    - the gallery order, the Purchase pixel and the variation threshold (Phase 0);
    - retiring the old checkout plugin, `glowply-checkout-form`;
    - the front-end bar's offset;
    - Arabic-Indic digits in phone fields turned into Western digits;
    - the floating WhatsApp button hidden on the cart and checkout pages, where it covers the checkout buttons;
    - SiteLogo printing the store name until a logo is uploaded.
  - **New-format only:** the Egyptian mobile-number check, because a new validation could block orders, and everything else in the kit.
- **The in-builder sections library** (glowplylibrary.com/sections) is a separate dependency. Replace it later with the new section library.

## 6. Platform work needed before the first new template ships

Each chapter's "Not built yet" list has the full scope and the plugin each piece goes in, and ends with the checks still to run before the pilot. The table sums it up and says which phase builds it (section 7).

| Area | Work | Phase |
| --- | --- | --- |
| Setup tool | One setup tool with three MCP abilities, in one glowply-builder-patch module (`template-seed`): `glowply/seed-template-colors`, `glowply/seed-template-type` and `glowply/seed-template-layout`. All three take one shared lock on the Variables. Each writes only its own Variables and global-settings paths, merged path by path, and keeps everything else. **Built locally, not shipped** (2026-11-02), with a fourth, read-only ability, `glowply/template-seed-status`, that reports what each part holds and lists problems in plain words. | 1 |
| Colours | The scheme CSS and its printer (the printer **built locally, not shipped**, 2026-11-02: glowply-builder-patch module `storefront-style`, beside the stylesheet); Store Setup's new Colours path; the import step that fetches each template's colour file, and the handler on the template site that serves it; the rename guard; the template linter and the colour wiring check; store colours for the WhatsApp button and social icons; the badge script; the dark-logo script treating photo sections as dark; both TranslatePress switchers on the colour tokens (the floater through its filter) | 1 |
| Typography | Store Setup's new Text & fonts path; the import capturing the template's fonts, falling back to today's path; the fixes to today's font path for old templates; one save queue shared with the Colours step; the MCP guide section (**built locally, not shipped**: glowply-builder-patch module `mcp-guide`); Glowply's elements on the type tokens | 1 |
| Layout | The four layout tokens as fixed-id Variables, seeded by the setup tool's layout ability. **Built locally, not shipped.** | 1 |
| Global Settings panel | Colour and font controls hidden on new-format stores, in both panel modes; the builder's Brand → Typography panel too, if store owners can reach it | 1 |
| Storefront stylesheet | Breakdance and WooCommerce overrides only: store colours and type tokens on every WooCommerce and Breakdance part, the card and gallery ratio tokens on the loop-card image and the product gallery, and WordPress block buttons mapped to the button tokens. Right-to-left fixes: Breakdance forces left-aligned text in every section, plus notices, quantity stepper, menu and tab arrows. The floating-layer rules stay with the floating buttons in glowply-elements. **Built locally, not shipped** (2026-11-02), as glowply-builder-patch module `storefront-style`, on new-format stores only. Still to build: option chips, quick-add loading and added states, the Related Products hover image, phone dots and the single-image thumbnail strip, receipt and payment-row styling, designed empty states, collapse rules, bare notices on marker-built pages, the Icon element's solid and outline defaults, the old SVG star and stock icons, and `--store-radius` on the native product card, WooCommerce buttons and form fields (the layout seed links no global settings and templates write no CSS for WooCommerce internals, so nothing applies it there yet). | 1 |
| Arabic | The WooCommerce Arabic language pack, installed on purpose; a string layer for the words that carry the Egyptian voice, Breakdance's strings and the words the pack misses; new store texts for the drawer, search, thank-you page and 404; prices as «1,250 ج.م» and the sale badge as «خصم 25%»; the import sets Arabic as default on a store's first import only, with auto-language off by default; the language switcher shows native names («العربية», «English») with no flags; SEO language tags fixed. Also check that the production base clone has WordPress's own Arabic files, which right-to-left needs, and stop the stray download of the WooCommerce pack seen in the local test. | 1 |
| Glowply elements | Announcement bar, contact details, payment badges, store policies, hero image with an optional phone version. SiteLogo prints the store name until a logo is uploaded (every store, section 5). | 1 |
| Widgets | Phone bottom bar, sticky buy bar, the mobile menu drawer's script, and one system for floating buttons (WhatsApp currently slides under the language switcher in Arabic): the front-end bar's offset, and the WhatsApp button hiding on cart and checkout and on phones when the bottom bar has WhatsApp. The offset and the cart and checkout hiding ship to every store (section 5). | 1 |
| Settings cards | The cards the Phase 1 pieces read: store policies (the store policies element reads it), Product page («صفحة المنتج»: sticky bar, share, WhatsApp link; its Order now switch comes with that mode), announcement, bottom bar and contact | 1 |
| MCP recipes | The kit's fixed MCP call sequences: root Sections, Glowply element inserts, the mini-cart's settings, cart and checkout, the slim checkout header, images to the media library, the eager hero, overwriting every default. The two image tools they use, importing a licensed photo and making a placeholder, are **built locally, not shipped** (2026-11-02: glowply-builder-patch module `media-import`) | 1 |
| Data | A "free delivery over" amount and its bar; option chips and colour swatches; the gallery photo following the chosen option; the policy page generator. Built with the shared pages, which use them first. | 2 |
| Shop behaviour | Also built with the shared pages and the pilot design, which use them first: display conditions (a setting is on, the store has products, a product has reviews, policy text exists, a product has sold); the product tabs filter; a sale-badge field on the product page; the added-to-cart notice hidden when the drawer opens; the delivery-price note's class; store defaults (AJAX adds on archives, the low-stock wording, 600px thumbnails, AnalyticsWP's field pinned off); Arabic search matching; Search and Contact pixel events; Arabic digits accepted in phone numbers (every store), with the Egyptian mobile check (new-format only; section 5); WhatsApp's product prefill and inline link; the category picker for product rows; the content editor's phone-image picker and adding and removing items | 2 |
| Bug fixes found along the way | The product gallery shows the main photo last; the Purchase pixel fires for unpaid online orders; sold-out options are struck out only up to 30 variations, while the editor allows 100 (raise the limit to 100); a retired checkout plugin is still active locally (production unchecked). **The first three are built locally, not shipped** (below); retiring the plugin isn't done yet. | 0 |

**Phase 0 fixes, built locally, not shipped (2026-11-02):**
- **Gallery order:** fixed in place by glowply-builder-patch module `product-gallery`. It swaps Breakdance's stock `product_gallery` field for one that puts the product image first and drops repeats. There is no new field, and templates and the gallery markers need no rebinding. It needs Breakdance 3.0.1 and glowply-builder-patch, so production's 2.6 fork keeps the bug until those ship.
- **Purchase pixel** (glowply-pixels): it fires for paid orders only (decided 2026-11-02), and cash on delivery still counts at checkout. The trade-off: Kashier marks an order paid only by its webhook, so a shopper who reaches the thank-you page before the webhook sends Purchase only on a later view (a server-side Purchase event is the proper fix later). A refund ID in the order-received URL no longer causes a fatal error.
- **Variation threshold** (glowply-dashboard): raised to 100 on every store. It sits on the local `breakdance-3.0.1` branch; shipping it before 3.0.1 means applying it on `main`.

## 7. Phases

**Before building.** These come before Phase 1 code can ship, and before the first template is built:
- **Two repos, created by you:** `Glowply/glowply-builder-patch` and `Glowply/glowply-certificates`. Both plugins were changed for Breakdance 3.0.1 and have no repo, so their code has nowhere to be committed, including builder-patch's five modules built on 2026-11-02 (section 6; the scheme CSS printer sits in the stylesheet's module). builder-patch then needs registering in WP Pusher on every store before 3.0.1 ships.
- **Breakdance 3.0.1 and glowply-builder-patch shipped** to the authoring sites and the pilot stores. The 3.0.1 port is committed locally only: glowply-builder, glowply-dashboard and glowply-elements sit on unpushed `breakdance-3.0.1` branches. Production stays on the 2.6 fork, whose import never brings in new-format templates. Phase 1 can be built and tested locally before this; the pilot can't run without it.
- **`GLOWPLY_ALLOW_AGENTS` on authoring sites only.** Without `define('GLOWPLY_ALLOW_AGENTS', true);` in `wp-config.php`, glowply-builder-patch keeps the Breakdance MCP off. Never on the base clone, so customer stores don't inherit it.
- **Each design on its own `*.myglowply.com` site,** cloned from the base clone and prepared as in section 4.
- **The authoring site's default language set to Arabic, by you,** before any page is built. A clone starts English-default and no MCP tool changes Glowply Translate. WordPress's own Arabic files must be installed for right to left. An authoring site isn't a store, so this needs no migration.

| Phase | What | Done when |
| --- | --- | --- |
| 0. Now, alongside Phase 1 | Remove "test template 3" from the picker; remove Universal Abilities from the test site; fix the gallery-order, Purchase-pixel and variation bugs on every store; retire the old checkout plugin. **The three bug fixes are built locally, not shipped** (2026-11-02, section 6); the rest isn't done yet. | done in days, except the gallery fix: it lives in glowply-builder-patch, which reaches stores only with 3.0.1, so production's 2.6 fork keeps the bug until then. |
| 1. Foundations | Move the guideline into glowply-dashboard. Build the setup tool's three abilities (built locally, not shipped, with a status ability); the storefront stylesheet (colours, type, the card and gallery ratios, right to left; built locally, not shipped, except the items section 6 lists) and the scheme CSS printer (built locally, not shipped, in the same module); Store Setup's Colours and Text & fonts paths, with the shared lock (built locally with the setup tool) and save queue; the import changes (colour file, fonts, Arabic on the first import); hiding the Global Settings colour and font controls; the string layer and Arabic pack; the linter, wiring check, MCP guide section (built locally, not shipped) and MCP recipes, with the image import and placeholder tools (built locally, not shipped). Also the elements and widgets the pilot needs, with the settings cards they read: announcement bar, contact details, payment badges, store policies, hero image, the phone bottom bar, the sticky buy bar, the drawer script and the floating-button system. | a blank store passes the right-to-left and Store Setup checks, and the setup tool's three abilities run end to end on an authoring site |
| 2. Pilot | Native readers check the type sizes first. The shared pages, with the data features and the shop behaviour in section 6 built alongside them: option chips and swatches, the gallery following the option, the free-delivery amount and bar, the policy page generator. How a pack reaches a store, and the picker's "what do you sell?" step. Then one design (fashion) with two content packs, built with the MCP and run through onboarding and Store Setup end to end; 5–8 target merchants try it | merchants can tell it apart and would use it; we know how long a design and a pack take |
| 3. Launch set | The remaining three designs and the packs; licensed photos in every pack; the legal review of the policy pages; the Order now mode; retire old templates from the picker | 4 designs × 6 packs live |
| 4. Clean-up | Media migration for old stores, then glowplylibrary.com retired; new section library; dark templates if demand appears | no store depends on the old library |

## 8. What's left for you

Every product decision in this report is settled (see "Decided so far" in section 2). Claude made the 2026-11-02 ones on your instruction; to reverse one, say which. What's left needs you, or native readers.

**Your actions:**
1. **Create the repos** `Glowply/glowply-builder-patch` and `Glowply/glowply-certificates`. Claude doesn't create plugin repos.
2. **Switch the MCP on for authoring:** add `define('GLOWPLY_ALLOW_AGENTS', true);` to nxndbdndndtest's `wp-config.php`, and to each design's authoring site.
3. **Approve each push.** Nothing is committed or pushed without your OK, and that includes shipping Breakdance 3.0.1.
4. **Remove "test template 3"** from the production picker. Not done yet (Phase 0).
5. **Remove Universal Abilities** from the test site. Not done yet (Phase 0).
6. **Buy the stock-photo licence,** one that covers use in templates delivered to customer stores. Designs use placeholder images until then.
7. **Arrange a legal review** of the four generated policy pages before launch. It doesn't block building templates.
8. **Unblock what was built on 2026-11-02.** The setup tool, the storefront stylesheet (with the scheme CSS printer), the MCP guide, the image tools and the gallery fix are glowply-builder-patch modules. They ship only once you create `Glowply/glowply-builder-patch` (action 1) and Breakdance 3.0.1 with glowply-builder-patch reaches the authoring site (and the stores, for the gallery fix). The MCP guide, the setup tool's abilities and the image tools also need `define('GLOWPLY_ALLOW_AGENTS', true);` in that site's `wp-config.php` (action 2).
9. **Set each authoring site's default language to Arabic** in Glowply Translate, before any page is built (section 7, "Before building"). The agent can't: no MCP tool changes it.

**A check for native readers:** two or three native Arabic readers compare `typography/tools/type-sheet.html` at 14, 16 and 18px and confirm the corrected sizes look equal. The same check settles whether the tightest line-heights should also leave room for tanween. Do it before the pilot; it doesn't block building. It is chapter 3's one open decision.

**Phase 0 fixes:** the gallery-order, Purchase-pixel and variation fixes are built locally, not shipped (section 6). Retiring the old checkout plugin isn't done yet. Each one comes to you as a push to approve: the Purchase pixel in glowply-pixels, the variation limit in glowply-dashboard, and the gallery fix with glowply-builder-patch (action 8).

## 9. Risks

- **Photography and copy quality decide whether the templates look premium.** That is where competitors' demos fail, and it doesn't come from code.
- **The photo licence.** Every pack's photos ship into customer stores, so the licence must cover that use. Until it is bought, designs use placeholders, and no pack is finished.
- **The policy pages need a legal review before launch.** Which consumer rules apply hasn't been checked. The pages are generated from the merchant's answers, so a change the review asks for goes into the generator, not into each template.
- **Breakdance's right-to-left gaps:** fixable in one stylesheet, but they touch every page.
- **MCP limits:**
  - it can only add elements, never rebuild them;
  - there are no shortcuts for cart, checkout or Glowply elements;
  - every image arrives hotlinked and must be imported into the media library (Glowply's image tools, built locally, not shipped).

  The recipes cover these, but every template build depends on them, and some recipe steps are still untested.
- **The colour file has to cross the server firewall.** A store fetches it from the template's site, and cPFence has blocked requests between sites before. This hasn't been tried yet. If it's blocked, every new-format import fails, so it is tested as soon as the handler is on a live site.
- **Existing stores' dependency on glowplylibrary.com** until the media migration is done.
- **Scope.** Phases 1–2 hold most of the platform work. Phase 1 now carries the colour, type and layout foundations plus the elements and widgets the pilot needs, so it is the biggest phase. The pilot is the check that the plan is realistic before building the launch set.
