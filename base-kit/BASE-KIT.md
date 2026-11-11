# Base kit

Template guideline, chapter 2. **Draft 0.2, 2026-11-02.** Every open decision was settled on 2026-11-02 (see "Decisions in this draft"). When building starts, this folder moves into glowply-dashboard as `template-guideline/base-kit/`, next to chapters 1 and 3 (see "Where the code lives").

This chapter lists the storefront features every Glowply store template shares. For each one it says:
- whether a template must ship it;
- what WooCommerce and Breakdance already give;
- what Glowply has to build;
- what the merchant controls.

**A first part is built locally, not shipped** (2026-11-02): the setup tool's seed abilities, the storefront stylesheet's first pass, the MCP agent guide, the media tools and three bug fixes: gallery order, Purchase pixel, variation threshold (see "Not built yet"). glowply-builder-patch has no repo yet, and nothing is on the test site. The rest is not built. The chapter rests on a code reading, done on 2026-11-01, of stock Breakdance 3.0.1 (`glowply-builder`), WooCommerce 10.7 and the Glowply plugins. Four reviewers checked it against the code the same day, and it also draws on a review of four EasyOrders themes. Almost nothing was checked in a browser; those places say "unverified". Code paths are relative to `wp-content/plugins/`. Chapter 1 ([Colours](../colors/COLORS.md)) covers colour, and chapter 3 ([Typography](../typography/TYPOGRAPHY.md)) covers type.

## The model

**Templates differ in look, never in shopping behaviour.** A shopper who has used one Glowply store can use them all:
- the cart drawer opens the same way;
- checkout asks the same fields (six in Egypt, five for Saudi stores);
- the buy box has one button;
- every claim comes from the merchant's real data.

| Status | Meaning |
| --- | --- |
| core | Every store has it, from the template or from a Glowply site-wide widget. It can still render nothing when its data is empty: a product with no reviews shows no stars. |
| optional | Every template supports it. It renders nothing until real data or a setting turns it on, with a merchant switch where possible. For homepage sections, optional means a template may include it and the merchant can hide it. |
| later | Not for launch. Listed so nobody builds a fake version. |
| skip | Not built, in any template. |
| never | A fake version of a real feature (a per-visitor timer, an invented visitor count). Banned by the honesty rules. |

### Where behaviour lives

| Layer | Holds |
| --- | --- |
| Glowply site-wide widgets | Fixed UI printed on `wp_footer` and set in Quick Customization: the WhatsApp button, the phone bottom nav, the sticky buy bar, and the floating-layer rules. |
| Glowply elements | Server-rendered elements that read settings and have no design controls. Today: SiteLogo, SocialIcons, LanguageSwitcher. New, not built yet: AnnouncementBar, StoreContact, PaymentBadges, StorePolicies, HeroImage. HeroImage is the exception: it declares image fields so the content editor can change them. Each sets its type from chapter 3's type tokens. |
| Glowply storefront stylesheet | One stylesheet for every WooCommerce and Breakdance internal (drawer, buy box, stepper, notices, cart, checkout, card), on logical properties and `--store-*` tokens, keyed off fixed contract classes. It is the same stylesheet chapter 1 lists, and it also carries chapter 3's type rules. It lives in glowply-builder-patch's `storefront-style` module and holds Breakdance and WooCommerce overrides only (decision 25). Its first pass is built locally, not shipped (backlog 1–7). |
| Display conditions | Breakdance's own stock-status, stock-quantity and on-sale conditions, plus new Glowply ones: "setting on", "product has reviews", "has policy text", "a product has sold", "has products" (a row's own query). |
| Glowply filters | Strings, the currency label, the sale badge, product tabs, the Order now redirect. |
| Settings cards | Store policies, Product page, Announcement, Bottom nav, Contact, free delivery. |

What templates do:
- arrange approved pieces: `bd-woo` markers, Glowply elements and the kit's sections;
- use the tokens: colour (chapter 1), type (chapter 3) and the four layout tokens (below);
- bring a content pack for each category of store they serve (below).

What they never bring: hand-made add-to-cart links, a custom checkout, timers, rules for WooCommerce internals, or products and categories.

The kit assumes WooCommerce styles mode stays "enabled", as chapter 1 does. The quantity stepper, the hover image and the badge position only exist in that mode.

### Content packs

Settled 2026-11-02 (decision 19). A content pack is one category of store's content for a design:
- which homepage sections show;
- their copy, in Egyptian Arabic;
- their section photos;
- sample products that live only on the template's own demo site, so the picker preview looks full.

**Imports bring no products or categories into a store.** So the catalogue rules below stand: empty rows hide, a category row needs a picker, and category tiles and the nav come from the merchant's real categories.

### Which stores get the kit

Settled 2026-11-02 (decision 20). **New kit pieces apply only to new-format stores:** stores whose template is new-format, meaning the option `glowply_template_colors` exists (chapter 1, "Delivery"). That covers the storefront stylesheet, the new elements and widgets, the new Store Setup paths, and the currency-label and sale-badge filters. Old-format stores stay on today's code.
- The storefront stylesheet tests more strictly: `glowply_template_colors` must hold a template file with status `authored` or `imported`. A store mid-import (`importing`) doesn't count.

The exception: fixes for broken behaviour ship to every store (list extended 2026-11-02):
- the gallery order;
- the Purchase pixel;
- the variation threshold;
- retiring `glowply-checkout-form`;
- the front-end bar offset (backlog 24);
- converting Arabic-Indic digits in phone fields;
- hiding the floating WhatsApp button on cart and checkout (decision 27; it covers the checkout buttons);
- SiteLogo's store-name fallback.

The Egyptian mobile-number check stays new-format only: it is a new validation that could block orders. Everything else in the kit stays new-format only.

### Terms used here

| Term | Meaning |
| --- | --- |
| html-to-page | The Breakdance MCP tool that turns HTML and CSS into builder elements (Container, Text, Image, Link) and global classes. It only ever adds. |
| edit-post | The MCP tool that inserts, updates, moves or deletes elements in an existing tree, and sets their properties. |
| `parent_id` | The element html-to-page builds into. |
| `bd-woo` marker | An attribute in html-to-page HTML that becomes a real WooCommerce element: `bd-woo="mini-cart"`, `"search"`, `"shop"`, `"gallery"` and others. |
| recipe | A fixed sequence of MCP calls the kit defines once and every template build repeats. |
| native loop card | The product card WooCommerce prints in Breakdance's Products List, Shop page and Related Products elements. |
| quick add | The add-to-cart button on a card. |
| fragments | WooCommerce's AJAX refresh of the cart count and drawer contents. |
| zone sweep | Glowply's shipping code (`glowply-dashboard/shipping-rates.php`) that switches off every shipping method except Glowply's own. |
| front-end bar | Glowply's bar at the top of the storefront for logged-in staff. |
| Purchase, AddToCart, InitiateCheckout | Pixel events sent by `glowply-pixels`. |
| new-format store | A store whose template is new-format: the option `glowply_template_colors` exists (chapter 1, "Delivery"). Other stores are old-format. |
| content pack | One category of store's homepage sections, copy and photos for a design (see "Content packs"). |

### Layout tokens

Settled 2026-11-02 (decision 13). Four fixed-id Variables, seeded by the setup tool's third ability, `glowply/seed-template-layout` (glowply-builder-patch's `template-seed` module, next to the colour and type abilities; built locally, not shipped, backlog 50). Each Variable's id is its CSS name without the dashes: `store-card-ratio`, `store-media-ratio`, `store-section-space`, `store-radius`.

| Token | Job | Default |
| --- | --- | --- |
| `--store-card-ratio` | Product card image shape | `1/1`; `4/5` for fashion |
| `--store-media-ratio` | Product page gallery shape | `1/1` |
| `--store-section-space` | Space between page sections | per template |
| `--store-radius` | Cards, buttons, fields | per template |

- **The tool works like the colour and type tools.** It takes the shared Glowply Variables lock, upserts only its own four ids and keeps every other id. Any global-settings path it writes is its own leaf path, deep-merged by path, never a whole subtree.
- **Input:** `{template, card_ratio, media_ratio, section_space, radius, dry_run?}`. Both ratios default to `1/1` and are "W/H" between 1/4 and 4/1. Lengths are px, rem, em, vw, vh or %; one well-formed `clamp()`, `min()`, `max()` or `calc()` is allowed. Any refusal writes nothing, and a re-run with the same values is a no-op.
- **Templates use the tokens and never set their values.** The setup tool writes them.
- **Store Setup offers no card-shape choice at launch.**

### Language and strings

- **Storefronts default to Arabic, right to left, at `/`** (decided 2026-11-01). English is an optional second language at `/en/` through Glowply Translate. The kit still works in LTR for stores that add English.
  - Today, locally and on the test site, Glowply Translate defaults to English with Arabic at `/ar/` (production base clone unverified). Those stores keep it; the Arabic default is for new-format templates and new stores, and for each design's authoring site, where the owner sets it (build step 0).
  - The import sets the Arabic default only on a store's first import (onboarding). Template Library re-imports never change the default language (decision 23).
- **`dir` follows the default language.** The local test (2026-11-01, below) confirmed that with Arabic as the default, `/` prints `<html dir="rtl" lang="ar">` and `is_rtl()` is true. WordPress adds `dir` only when its core Arabic files are installed (chapter 3, "Language"). They are installed locally; the production base clone is unverified, so check it before the pilot (backlog 51). The drawer flip and the pagination arrows depend on it.
- **Shopper-facing strings are final on the server** (decision 22). Three sources:
  - **WooCommerce's Arabic language pack,** installed on purpose on the base clone (backlog 42), for WooCommerce's own words. Its Arabic is formal.
  - **Store texts** (`glowply-dashboard/content-editor/store-texts.php`) and a **gettext/filter layer** at priority 1000 keyed on `$TRP_LANGUAGE`, as `glowply-dashboard/woocommerce-single-address.php` does. They override the pack where a word carries the Egyptian voice (buttons, checkout, empty states), and fill the words the pack misses.
  - **Breakdance's storefront strings,** in that same layer. glowply-builder-patch's Breakdance Arabic covers only the builder.

  Nothing else translates them: fresh clones have no TranslatePress translations, and `arabic-localization.js` is admin-only. The layer also covers WooCommerce's screen-reader price texts ("Original price was…", "Price range: … through").
- **Store texts already cover most cart and checkout words:** view cart, checkout, continue shopping, the cart page's empty message, return to shop, the coupon strings, and payment titles. Not covered yet:
  - the drawer's title and its empty line;
  - notices;
  - the thank-you texts.
- **Copy voice is Egyptian Arabic,** as in the dashboard and checkout.
- **Templates ship Arabic copy only** (decision 35). A store that adds English translates its own copy with Glowply Translate.
- **Digits and currency:** Western digits everywhere, with the currency label after the number (decision 21; see "Sale badge and price format").
- **Physical left/right only where a `[dir]` rule flips it.**

## The kit at a glance

### Header and site-wide

| Feature | Status | Exists today | Glowply builds | Merchant controls |
| --- | --- | --- | --- | --- |
| Header (3 layouts) | core | SiteLogo; mini-cart and search markers | layouts A–C; category nav in drag order | logo; categories |
| Announcement bar | core | nothing usable | AnnouncementBar element | messages, links, on/off |
| Product search | core | Search Form element | Arabic matching; Search pixel event; no autocomplete at launch | nothing yet |
| Mobile menu drawer | core | MenuBuilder (physical side) | kit drawer and script | categories |
| Sticky header | core | CSS sticky; front-end bar breaks the offset | offset fix | nothing |
| Phone bottom nav | core | nothing | site-wide widget | on/off, items |
| Floating buttons | core | WhatsApp widget; one collision rule | one offset system | WhatsApp settings |
| Footer | core | SocialIcons, SiteLogo, Glowply badge | StoreContact; policy links | contact, social, words |
| Payment and COD badges | core | Kashier's own icons at checkout only | PaymentBadges from enabled gateways | automatic |
| Language switcher | optional | element; TranslatePress floater | hidden under 2 languages; native names, no flags | on/off |
| Account, order tracking | later | tracking needs the order email | lookup by order number and phone | — |
| Wishlist, compare | skip | — | — | — |

### Homepage and catalogue

| Feature | Status | Exists today | Glowply builds | Merchant controls |
| --- | --- | --- | --- | --- |
| Hero, optional phone image | core | Section background; lazy image | HeroImage; phone image picker | hide; text; image |
| Category tiles | core | term loop (sorts by name) | drag-order query; exclusion and no-image rules | categories; hide |
| Product rows | core | Products List | presets; hide when empty; category picker | hide; heading |
| Brand story | core | Section, image, text | nothing | hide; text; image |
| Shop and category archive | core | Shop page marker | Arabic strings; empty state | per page; out of stock |
| Category circles | optional | MCP pattern | drag-order query | hide; categories |
| Product filters | optional | Faceted Filters | Arabic headings; only above a category count | nothing |
| Collection tile beside a row | optional | two-column layout | tile inside the grid later | hide; image; text |
| Marquee band | optional | MarqueeText (shrinks on phones) | CSS band | hide; text |
| Promo banner | optional, hidden | static Section | nothing | reveal; text; image |
| Testimonials | optional, hidden | testimonial elements | add and remove items | reveal; text |
| Screenshot reviews | optional, hidden | Swiper repeater | add and remove images | reveal; images |
| Before/after | optional, hidden | ImageComparison | Arabic labels | reveal; images |
| About and contact pages | optional | plain pages | StoreContact | text |
| Countdown | later | fixed or per-visitor timer only | SaleCountdown; sale dates | — |
| Tabbed category carousel, shop the look, blog | later | — | pickers | — |
| Newsletter block | skip | — | — | — |

### Product card

| Feature | Status | Exists today | Glowply builds | Merchant controls |
| --- | --- | --- | --- | --- |
| One card everywhere | core | native loop card | card CSS | — |
| Image ratio | core | 1:1 crop, 300px | `--store-card-ratio`; 600px uncropped | nothing |
| Second image on hover | core | toggle on Products List and Shop page only | hook for Related Products | gallery |
| Sale badge | core | `.onsale`; store text replaces it whole; no badge on product pages | «خصم 25%» from 5%; product-page badge | badge wording |
| Price format | core | `wc_price` with "EGP" | «ج.م», «ر.س» or «د.إ» after the number; no wrapping | nothing |
| Quick add | core | AJAX button for simple products; variable products link to the product page | loading and added states; drawer | button texts |
| Quick look | skip | switched off in Breakdance (`isQuicklookEnabled()` returns false) | — | — |

### Product page

| Feature | Status | Exists today | Glowply builds | Merchant controls |
| --- | --- | --- | --- | --- |
| Gallery | core | Swiper; main photo shows last | order fix in place (built locally, not shipped); CSS | photos, order |
| Photo follows the option | core | no swap | sync script | photo per option |
| Option chips, colour dots | core | dropdowns | chips renderer | automatic |
| Price and sale | core | Product Price | one badge; one price | prices |
| Shipping cost line | core | `glowply-ship-pnote` | class instead of inline style; the only delivery-price line | shipping-note switch |
| Quantity stepper | core | physical sides; plain English labels | logical CSS; Arabic labels | nothing |
| Add to cart | core | classic POST; drawer opens only with the kit's recipe | loading state; strings | button text |
| Order now mode | optional | nothing | store-wide switch; redirect; notice suppressed | the switch (Product page card) |
| Sticky buy bar (phone) | core | CSS pattern in the MCP skills | Glowply script | on/off (Product page card) |
| Delivery, COD, returns lines | core | delivery price, COD switch | StorePolicies; policies card | policies card |
| Accepted payment methods | core | nothing on the product page | from enabled gateways | automatic |
| Details and policy tabs | core | Product Tabs | tabs filter | description; policies |
| Reviews and rating | core | empty section shows; tab reads "Reviews (0)" | hide the list at 0; keep a first-review link | review settings |
| Stock states | core | WooCommerce text; sold-out simple products print no button | low and sold-out states only | stock, threshold |
| Related products | core | native loop | Arabic heading; hover image | categories |
| Breadcrumbs | core | Woo Breadcrumb | Arabic "Home" | nothing |
| Ask on WhatsApp | optional | not product-aware | prefill; inline link | WhatsApp on/off |
| Share buttons | optional | Social Share Buttons, no copy link | copy link | on/off (Product page card) |
| Short description | optional | no editor field | shown only when a product has one | nothing today |
| Upsells, delivery-time estimate, size guide | later | no picker or data | pickers, fields | — |
| Order form on the product page | skip | — | — | — |
| Product meta (SKU, tags) | skip | — | — | — |
| Fake urgency (per-visitor timers, visitor counts, «X sold») | never | — | — | — |

### Cart and checkout

| Feature | Status | Exists today | Glowply builds | Merchant controls |
| --- | --- | --- | --- | --- |
| Cart drawer | core | MiniCart, no defaults | recipe; RTL; tokens | words |
| Add-to-cart feedback | core | differs by surface | drawer everywhere; no added-to-cart notice | words |
| Coupon field | core | WooCommerce | RTL styling | codes; words |
| Cart page | core | Woopageshoppingcart | fallback page | words |
| Empty cart | core | English drawer line | designed states | words |
| Checkout (six fields in Egypt) | core | locked Glowply form | one element; accept Arabic digits | words; prices |
| Slim checkout header | core | page condition | kit header, on the checkout form and order-pay | nothing |
| Payment methods | core | WooCommerce list (hides the radio for one method); Kashier brand icons | row styling | Payments page |
| Notices | core | styled with physical sides, or bare on marker-built product pages; English except checkout field errors | token CSS; Arabic | nothing |
| Pixel funnel contract | core | glowply-pixels (Purchase also fires for unpaid online orders) | Purchase on paid orders only (built locally, not shipped); Search and Contact events | pixel IDs |
| Free-delivery bar | optional | no threshold | threshold; renderer | amount |
| Cart product row | optional | cross-sells, always empty | Products List row | hide |
| Upsells in drawer or checkout | later | nothing | renderer | — |

### Pages: policies, 404, search, thank-you

| Feature | Status | Exists today | Glowply builds | Merchant controls |
| --- | --- | --- | --- | --- |
| Policy pages | core | WooCommerce's English drafts | policies card; four generated Arabic pages | answers; text |
| Order received | core | `thankyou.php` | receipt CSS; next steps | words (later) |
| Search results | core | shop template | search and empty states | nothing yet |
| 404 | core | English blog-style fallback | kit 404 template | nothing yet |

## Feature notes

### Header layouts

- **Three approved layouts** from the same parts. Each is one component whose root carries one scheme class. The row that holds the logo is default or alternate, through its own class or the root's (chapter 1 rule 8). A row inside it may carry its own scheme class, such as a dark brand row with no logo (decision 48).
  - **A, store default:** logo at inline-start, categories in the middle, search and cart at inline-end.
  - **B, fashion and beauty:** centred logo, two rows.
  - **C, large catalogue:** on phones a search row stays visible under the bar.
  - **No switch for merchants** (decision 10). Each template uses one of the three.
- **Logo:** `GlowplyElements\SiteLogo` inserted with edit-post, never an `<img>`. `max-width` caps it on phones (about 40×140px).
  - Until the merchant uploads a logo, it prints the store name as text, not the Glowply mark (decision 36). The text is title-md in the heading font (chapter 3). This fallback reaches every store (decision 20).
  - Today it prints the bundled Glowply mark (`glowply-elements/elements/SiteLogo/ssr.php`), and the store name only when that file is missing.
- **Category nav:** top-level categories in the merchant's drag order, without the default category, plus a "More" item.
  - The term-loop marker sorts by name, count, slug or id only (`glowply-builder/plugin/mcp/design/markers/loop.php`).
  - WooCommerce applies drag order only with `orderby` `menu_order`, so the nav needs the loop's PHP query mode with that setting.
- **Every header carries the mini-cart marker.** No "Offers" link without a real sale query.

### Announcement bar

- **The element:** `GlowplyElements\AnnouncementBar` reads a new `announcement` key in `glowply_site_elements`: on/off, up to 3 messages per language, and a link per message.
  - Nothing prints when it is off or empty, and templates ship it empty.
- **Motion:** a fade rotation, not a marquee.
  - fixed height;
  - pauses on hover and focus;
  - shows only the first message under reduced motion.

  That CSS lives in the element, because html-to-page can't import `prefers-reduced-motion`.
- **Colour:** accent and on-accent only (chapter 1).
- **Type:** text-sm in the text font, weight 400, the UI line-height (chapter 3).
- **Length:** about 40 Arabic characters per message fit at 390px. That was judged before the font catalog, and the fit depends on the font. Re-measure it at 390px (358px of text after the 16px gutters) in the widest catalog font before the element's limit is set (backlog 51).

### Mobile menu drawer

- **One kit drawer, opening from inline-start.** MenuBuilder's off-canvas side is physical, so it is wrong in one of a bilingual store's two languages.
- **Behaviour:** a Glowply script adds a focus trap, Escape to close, scroll lock and `aria-expanded`. It also fires a `glowply:drawer-open` event that the floaters and the bottom nav listen for.
- **Contents:**
  - categories with a subcategory accordion
  - «كل المنتجات»
  - search
  - language (only with 2 or more languages)
  - WhatsApp
  - policy links

  Backdrop: `var(--store-scrim)`.

### Floating layers

- **Top.** The front-end bar (50px, 46px at ≤600px, z-index 99998; shown to logged-in users with `edit_posts`) never sets `--wp-admin--admin-bar--height`.
  - So sticky headers, drawers and backdrops sit under it (code reading).
  - Fix it in `glowply-dashboard/mu/glowply-frontend-admin-bar.php`, including Header_Builder's zeroed copy at ≤600px. The fix reaches every store (decision 20).
- **Bottom.**
  - **Today:** `glowply-elements/floating-controls.php` has one rule. At ≤1024px, when a bottom TranslatePress floater is present, it lifts Back to top and a right-hand WhatsApp button. The default WhatsApp side is left, so the default button gets no lift.
  - **The kit** (decision 15): the bottom nav and the sticky buy bar write `--glowply-bottom-ui`. floating-controls reads it to lift every floater, the TranslatePress one included. Body padding keeps the Glowply badge visible.
  - These rules stay in `floating-controls.php`, outside the storefront stylesheet (decision 25).
- **Ladder** (lowest first):
  1. page
  2. sticky header
  3. bottom nav and buy bar
  4. floating buttons
  5. drawers and mini cart
  6. modals
  7. front-end bar

  **Today's order is broken:**
  - the TranslatePress floater (99999) sits above everything, the front-end bar included;
  - the WhatsApp button (9998) covers the mini cart, the mobile menu and the search modal (all 1000).

  Floaters hide while any overlay is open.
- **Phones get one corner button,** WhatsApp by default, on a logical side.
  - When the bottom nav is on and has WhatsApp, the floating WhatsApp button hides on phones (decision 26). Desktop keeps the floating button.
  - Back to top is Breakdance's own element placed by the template, desktop only. It is one of rule 16's two exceptions; the header's `position: sticky` is the other.
  - The TranslatePress floater is off on phones when the drawer has the switcher.
- **No WhatsApp floater on the cart and checkout pages** (decision 27), the same pages the bottom nav leaves. On phones it would cover the full-width place-order button. This reaches every store (decision 20).

### Phone bottom navigation

- **A site-wide widget,** `glowply-elements/bottom-nav.php` (new). It shows at ≤767px, is not part of any template, and the merchant can switch it off.
- **Items:**
  - Shop
  - Categories (opens the drawer)
  - Search
  - Cart, with a live count (fragments)
  - WhatsApp, only when a number is set. While it shows, the floating WhatsApp button hides on phones (decision 26).

  Each item can be switched off. Items open the template's parts through events, falling back to plain links.
- **Where it hides:** on cart and checkout, in the builder and in the Store Setup preview. On product pages it gives way to the sticky buy bar.
- **Labels by `$TRP_LANGUAGE`:** تسوّق، الأقسام، بحث، السلة، واتساب. They are text-sm in the text font (chapter 3), so the cart's count bubble is at least 22px.
- **Unverified:** there is no `viewport-fit=cover`, so the iPhone safe area reads 0.

### Footer, contact and payment badges

- **`StoreContact` (new):** phone, email, address and hours from a contact card, as `tel:`, `mailto:` and `wa.me` links. Nothing prints when they're empty. A phone link typed into the template would be locked in the content editor forever.
- **Policy links:** StorePolicies' links mode (new) lists only the generated policy pages that exist, in the footer and the drawer. Templates never type policy URLs: they insert it with edit-post, and leave its slot until it is built.
- **`PaymentBadges` (new):** one badge per enabled gateway, with COD first as Arabic text. The same renderer feeds the buy box.
  - Kashier's brands come from its enabled gateways (`kashier/includes/class-wc-gateway-*.php`): Visa, Mastercard and Meeza cards, the Meeza wallet, valU, Souhoola, Aman, Contact and bank instalments.
  - Kashier's checkout rows already print these icons. The stylesheet decides whether they stay.
- **SocialIcons** prints only configured accounts. Its inline colours ignore tokens today. Chapter 1 adds a «ألوان المتجر» (store colours) mode that new-format stores start on.
- **Attribution:** the Glowply badge only. SiteLogo prints the store name as text until a logo is uploaded (decision 36).
- **Phones:** footer columns become `<details>`. Numbers and emails go in `<bdi dir="ltr">`.

### Search

- **The element:** the Search Form element through `bd-woo="search"` (products only), with `dir="auto"` on the input.
  - Its mode (inline or modal) is one value for every breakpoint, so the header search uses modal mode at every breakpoint: one instance, no hidden duplicates (decision 40).
- **No autocomplete at launch** (decision 40). The search modal submits to the results page.
  - Autocomplete runs a plain `WP_Query`, so hidden and sold-out products could show (code reading). If it is turned on later, add a `pre_get_posts` guard scoped to its AJAX action.
- **Results use the shop template.** Never ship a Breakdance "search" template: its fallback is an English blog page.
  - The page shows «نتائج البحث عن «…»», the real count and the same grid.
  - The empty state offers categories and WhatsApp.
- **Arabic normalisation in `posts_search`:**
  - أ/إ/آ→ا
  - ة→ه
  - ى→ي
  - strip tashkeel
  - Arabic-Indic digits

  Without it, «احمر» never finds «أحمر».

### Hero

- **One message, one primary button,** at most about 80vh on desktop.
- **Recommended:** `GlowplyElements\HeroImage`, a `<picture>` built from desktop and phone image fields. It loads eagerly with `fetchpriority="high"` and gives the content editor a «صورة الموبايل» picker.
  - The phone image is optional (decision 33). Without it, HeroImage uses the desktop image.
- **Until it exists:** an Image element, made a media attachment and switched from lazy to eager by edit-post. `object-position` sets the phone crop. The Section background is not an option: it has no alt text and loads late.
- **Text on the photo** only in `store-scheme-media` with the scrim. Use `inset: 0`, never `inset-inline-*`.

### The product card and rows

- **One card:** the native loop card (Products List, Shop page, Related Products and the cart row), restyled by the stylesheet. Its hooks carry store texts, the badge filter and the AddToCart pixel attributes.
  - `bd-loop="products"` cards keep the button's store text and pixel attributes, because the add-to-cart marker calls WooCommerce's loop button.
  - They lose the sale badge, the hover image and the card's built-in part toggles, so the kit doesn't use them for product lists.
- **Rows:** newest, featured, on sale and best sellers (real `total_sales`) only, because imports bring no products or categories (decision 19). A category row needs a picker. Empty rows hide, once they can:
  - **Empty rows can't hide yet.** Nothing hides a row's Section when its query finds no products, so on an empty store it shows only its heading. That needs a Glowply "has products" display condition that runs the row's own query (backlog 17), on every product-row Section (recipe, backlog 39). Until it exists, the build agent lists for the owner which sections would show only a heading on an empty store (see "Storefront stylesheet contracts" 7).
  - Products List has no best-seller or category preset, so those rows use its query mode.
  - **The best-sellers row stays hidden until at least one product has `total_sales` above 0** (decision 41, honesty rule 11). A query ordered by `total_sales` still returns every product when nothing has sold, so "empty rows hide" alone doesn't cover it.
- **Category tiles:** no empty or default category, at most 8, no counts, and a fallback when a category has no image. Same drag-order query as the nav.
- **Image:**
  - `aspect-ratio: var(--store-card-ratio)` on the default page background (`--store-bg` in default sections, `--store-surface` in alternate ones, where cards are the default background), never on the alternate colour (chapter 1: white packshots must not show as boxes), with `contain` for packshots;
  - thumbnails uncropped at 600px or more;
  - the hover image is a native toggle on Products List and Shop page only, so Related Products needs a Glowply hook.
- **Quick add:** WooCommerce's AJAX button for simple products. Variable products link to the product page. It stays visible on touch screens and opens the drawer once the recipe sets "open on add". Quick look doesn't exist: Breakdance hard-codes it off.
  - In Order now mode, card buttons open the product page instead: no add-to-cart from cards (decision 28).

### Sale badge and price format

- **One badge format:** «خصم 25%», floored. «لحد 30%» uses the largest real variation discount. No badge below 5%, and no amount-saved variant at launch (decision 31).
- **Today:** the store-texts filter at priority 1001 replaces the whole badge with the merchant's fixed text, and no marker prints a badge on the product page.
- **Fix:**
  - the merchant's wording becomes a template with a percent placeholder, and that filter changes to match;
  - the product page gets a sale-badge field (backlog 18).
- **Placement, colour and type:** inline-start, no uppercase or letter-spacing (it breaks Arabic joining), on `--store-accent` / `--store-on-accent`, text-sm in bold (chapter 3). The storefront stylesheet removes WooCommerce's uppercase and letter-spacing. `--store-sale` stays the colour of the sale price text (chapter 1).
- **Currency** (decision 21): WooCommerce's EGP symbol is the literal "EGP". A storefront filter prints the Arabic label on Arabic pages: «ج.م» for EGP, «ر.س» for SAR, «د.إ» for AED.
  - Western digits everywhere; Arabic-Indic digits are not offered at launch
  - the label after the number, with a space
  - `,` for thousands
  - no decimals when the amount is whole, otherwise 2
  - `nowrap`
- **Variable products** show «من X ج.م», never a range and the chosen price together. Sale price first, struck price after.
- **One formatter for every amount:** cards, cart, delivery bar, notices, announcement.

### Gallery and option photos

- **The gallery markers** give a Swiper with zoom, lightbox and thumbnails. It flips on `dir="rtl"`; the arrows and lightbox are unverified.
- **The main photo shows last.** Stock `product_gallery` appends the featured image after the gallery (`glowply-builder/plugin/dynamic-data/fields/woocommerce/woocommerce-product-gallery.php`), and the product editor saves slot 1 as the featured image (code reading).
  - **Fixed in place, built locally, not shipped:** glowply-builder-patch's `product-gallery` module swaps the stock `product_gallery` field, on `wp_loaded` at 20, for a subclass that puts the product image first and drops repeats. There is no new field, so templates and the `bd-woo="gallery"` markers need no rebinding. "Exclude Product Image" works as before; `product_gallery_image` is untouched.
  - It is a bug fix, so it reaches every store (decision 20) once glowply-builder-patch ships. It needs 3.0.1: the 2.6 fork on production keeps the bug until then.
  - Option photos must be slides whenever the photo sync is on.
- **CSS:**
  - `--store-media-ratio` on the default page background (`--store-bg` in default sections, `--store-surface` in alternate ones), never on the alternate colour, `contain` (built locally, not shipped). The `bd-woo="gallery"` marker's Swiper takes it only through the `store-gallery` class (build step 4); WooCommerce's own Product Images element needs nothing;
  - dots instead of thumbnails on phones;
  - the thumbnail strip hidden when there is one image;
  - the first slide eager.
- **The photo follows the option.** WooCommerce swaps images only in its own gallery markup, so a Glowply script slides to the matching photo on `found_variation` and back on `reset_data`.

### Option chips

- **A renderer on `woocommerce_dropdown_variation_attribute_options_html`,** below priority 9999 (Breakdance's swatch-style stripper). The real `<select>` stays, hidden, so WooCommerce still drives the price, stock and button.
- **`role="radio"` chips.** Unavailable combinations are struck through, never hidden.
  - That only works up to 30 variations (`woocommerce_ajax_variation_threshold`). The product editor allows 100, so the threshold rises to 100 (decision 37). It is a bug fix, so it reaches every store. Built locally, not shipped: glowply-dashboard `functions.php`, on the local `breakdance-3.0.1` branch. Shipping it before 3.0.1 means applying it on main.
- **Colour dots** come from a PHP copy of the product editor's colour library, matched by Arabic or English name. Unknown names show as text. Options are local attributes, so swatch plugins wouldn't see the colours.
- **Label and fallbacks:** «المقاس: M», with the value in `<bdi>`. Very many values fall back to the styled select. No preselection the merchant didn't set.

### Buy box: one button

- **One primary button,** on `--store-button`. No wishlist, compare or share icons above the fold.
- **Add to cart** (the default) is a classic POST. Breakdance opens the drawer on the page that answers the POST (`woocommerce/mods/add-to-cart.php`), but only once the kit's mini-cart recipe sets `open_cart_on_add`. Add a loading state.
- **Order now** (optional, store-wide, for single-product and landing-style stores; decision 28):
  - the same button's label is «اطلب دلوقتي»;
  - it posts with a flag, and `woocommerce_add_to_cart_redirect` goes straight to checkout, without the cart drawer;
  - card buttons open the product page: no add-to-cart from cards in this mode;
  - suppress the "added to your cart" notice, which would otherwise print on checkout;
  - AddToCart then prints on checkout with InitiateCheckout;
  - items already in the cart stay.
- **Stepper:**
  - **Today:** physical sides (`glowply-builder/plugin/woocommerce/css/breakdance-woocommerce.css`) and plain English labels from the `breakdance_quantity_input_*_label` filters.
  - **The kit:** logical sides, 44px targets at the button's height, and «قلّل الكمية» / «زوّد الكمية» through those filters. In RTL the stepper is mirrored, with − at the right (decision 30).
  - WooCommerce already caps it at real stock.

### Sticky buy bar

- **Phones only,** rendered by a Glowply script on product pages. Templates add no markup.
- **Contents:** the price, then the button. On variable products it reads «اختار المقاس / اللون» and scrolls back to the options.
- **Behaviour:** it appears once the main button leaves the screen (IntersectionObserver), writes `--glowply-bottom-ui`, replaces the bottom nav, and hides when the product is sold out.
- **Left out:** the shipping note, the stepper (it overflowed at 390px in the competitor review) and stock claims.

### Delivery, COD, returns and policy tabs

- **`StorePolicies`** prints only lines with data:
  - the delivery price, only while the shipping note is off («يبدأ من» when governorates differ, «مجاني» only when every price is 0);
  - «الدفع عند الاستلام متاح» when COD is on;
  - open-package, exchange and returns lines from the policies card;
  - the payment methods line.
- **One delivery-price line per page.** `glowply-dashboard/shipping-rates.php` already adds a shipping note to the price with the same rules. It needs a class on `--store-text-muted` instead of its inline style, and a flag that keeps it out of the sticky bar.
- **No delivery days on product pages at launch.** Delivery days exist nowhere today. The policies card collects them for the policy pages only, and a product-page estimate is later.
- **Product tabs:** a Glowply `woocommerce_product_tabs` filter.
  - Adds «الشحن والتوصيل», «الاستبدال والاسترجاع» and «الدفع عند الاستلام» from the card.
  - Shows the reviews tab without a count.
  - Drops "Additional information": for Glowply products it only repeats the options, since the editor saves every option as visible and has no weight or size fields. A «المواصفات» tab waits for real spec fields.
  - Phones get an accordion.
- **Never the MCP skill's sample trust copy** ("Free shipping over $75", card logos).
- **"Open the package"** appears in the lines and the policy text only when the merchant's answers say so (decision 39). Whether Bosta enforces it is unverified.

### Reviews and stock

- **Reviews at 0:** the rating line already hides. The reviews section doesn't, and it holds the only review form, so hiding it would block the first review.
  - At 0 reviews, hide the list and the stars and keep a «اكتب أول تقييم» link that opens the form (decision 34).
  - A Glowply "product has reviews" condition drives this.
- **"Verified owners only" stays off.** It blocks every shopper who isn't logged in, and COD shoppers have no accounts. Star fill direction in RTL is unverified.
- **Stock** uses the `low_amount` format, with the kit hiding its plain "In stock" line:
  - «فاضل 3 قطع بس» at the merchant's threshold;
  - when sold out, a muted «نفدت الكمية» button rendered by Glowply (a sold-out simple product prints no form or button) and «اسألنا على واتساب».
- **Don't add `bd-woo="stock"` to simple products.** The add-to-cart part already prints the stock line, so it would show twice.

### Cart drawer and add-to-cart feedback

- **The mini-cart marker sets no defaults.** The kit recipe sets:
  - sidebar style
  - the sidebar position (`design.cart.sidebar_position`), always explicitly `"right"`, in left-to-right terms: the stylesheet mirrors it, so on Arabic pages the drawer opens from the left, the cart's inline-end side. Never `"left"`, and never unset: left unset, it prints the `--left` class while the panel sits right, and the stylesheet's RTL flip keys off that class
  - checkout as the primary button
  - open on add
  - continue shopping to the shop
  - count hidden when empty; the count bubble is text-sm (chapter 3), so it is at least 22px
  - toggle subtotal hidden
  - full screen on phones

  The drawer's title ("Cart") goes into the string layer.
- **Every add opens the drawer.** Pin AJAX archive adds on with `pre_option_`, the way the checkout file pins its options.
  - WooCommerce's "added to your cart" notice is hidden when the drawer opens (decision 32), so a product-page add doesn't give double feedback.
- **Physical sides:** the panel side and the badge nudge (`glowply-builder/plugin/elements/essential/MiniCart/css.twig`), `text-align:left` (`MiniCart/default.css`) and the toggle subtotal's `margin-right`. The stylesheet flips the panel side, the text alignment and the subtotal margin. It doesn't flip the badge nudge: in right to left it pins an overlapping count 2px from the left edge (see "Storefront stylesheet contracts" 6).
  - The close button already follows `dir` (its setting only changes flex order). Flipping it again would undo that.
- **Live content** goes on `woocommerce_widget_shopping_cart_before_buttons`, inside the refreshed fragment. The `after_footer` slots go stale.
- **Empty drawer:** its English line becomes a store text, plus a «تسوّق دلوقتي» link on `woocommerce_after_mini_cart`, printed only when the cart is empty.
- **Not in the drawer:** a coupon field or a timer.

### Cart page and coupon

- **The cart page stays** (Woopageshoppingcart, by recipe) as the fallback, because empty checkouts redirect there.
  - Hide "Update cart": the quantity script already updates the cart on change.
  - Full-width checkout button.
- **Coupon:** behind a text link on phones, input `dir="auto"`. Discounts show only as WooCommerce's own row.
- **Empty cart:** an icon, one line, a shop button and a product row. The optional cart row reads «ممكن يعجبك كمان», never "customers also bought".

### Checkout and payment

- **The form is fixed in code** (`glowply-dashboard/woocommerce-checkout-fields.php`, decided 2026-10-03/04): six fields in Egypt; five for Saudi stores, with a typed city and no governorate. Templates never add, remove or reorder fields.
- **One element: Woopagecheckout, by recipe.** The one CheckoutBuilder template moves to it. CheckoutBuilder:
  - removes WooCommerce's default coupon and login prompts;
  - splits payment into a child element;
  - re-implements order-received.
- **Phones:**
  - one column;
  - the summary first and collapsible;
  - the place-order button full width and 52px or taller;
  - phone and email `dir="ltr"`.
- **Slim header** by a page condition, on the checkout form and order-pay: logo and «رجوع للسلة».
  - The condition also matches order-received and order-pay, which are endpoints of the checkout page. Order-received keeps the store header, because the cart is empty by then. Order-pay uses the same slim header as checkout (decision 38).
- **Payments:** exactly the methods switched on in the Payments page (COD, plus Kashier or Moyasar). WooCommerce already hides the radio when there is one method, so Glowply only styles the lone row. Ticks are drawn with a mask.
- **«هتدفع عند الاستلام»** only when COD applies. No padlock copy.
- **AnalyticsWP's "How did you hear about us" field** is off by default. Switched on, it bypasses the field lock, so pin its option to `disable`.

### Pixel funnel contract

- **Two AddToCart paths** in `glowply-pixels/tracking.php`: classic adds, printed on the next page, and the `added_to_cart` event with the button's `data-product_id` and `data-quantity`.
  - So cards use WooCommerce's loop button, the product page and Order now stay classic POSTs, and checkout stays classic and redirects to order-received.
  - Any new way to add follows one of the two paths.
- **Today Purchase fires for every order status except failed and cancelled,** so it also fires for unpaid online orders. Kashier returns the shopper to order-received even when payment fails (code reading).
- **The fix: paid orders only** (decision 46), built locally, not shipped. Purchase fires once, when `$order->is_paid()` (processing or completed). COD orders go to processing, so they still count at checkout. It is a bug fix, so it reaches every store (decision 20).
  - Trade-off: Kashier marks an order paid only by webhook, so a shopper who reaches the thank-you page before the webhook arrives sends Purchase only on a later view; Aman and on-hold orders rarely send it. A server-side Purchase event is the later fix.
  - The same change fixes a fatal when the order-received URL carries a refund ID.
- **Merchant help** says Purchase counts placed COD orders, not delivered ones.

### Free-delivery bar (optional)

- **When it renders:** only when a real "free delivery over" amount exists and shipping really quotes 0 above it. Never just because shipping is unset.
- **How:** one renderer on the drawer, cart-totals and checkout-review hooks. `wc_price` amounts, success tokens, filling from inline-start.
- **Blocked today:**
  - the zone sweep disables WooCommerce's free-shipping method;
  - Glowply's own method (`glowply_city_rate`, reading the `glowply_shipping` option) has no threshold.

  The fix is a `free_over` amount in `glowply_shipping`, honoured by `glowply_city_rate`, which also makes free-shipping coupons work.

### Sections that ship hidden

- **Only on pages.** The merchant can reveal or hide only root Sections on a page's own post. Header, footer and every template post (product, archive, 404) are refused. A Section holding cart, checkout, account, shop or a product's add-to-cart button is locked.
- **What ships hidden:** testimonials, screenshot reviews, before/after and any section naming an offer, all with `settings.advanced.draft`.
- **No placeholder items** (rule 3, decision 12). These sections ship with no items. The content editor edits existing text and images only, so they are only useful once the editor can add and remove items (backlog 36).
- **Overwrite every default.** edit-post inserts each element's sample content:
  - Fancy Testimonial arrives with an English quote that names Breakdance;
  - Countdown Timer arrives set to 2038 with English labels.
- **Section rules:**
  - Screenshots: 9:16, `contain`, names and numbers blurred.
  - Before/after only where it means something, labelled «قبل / بعد», never with its hotlinked fallback images.
  - A marquee is a Glowply CSS band, one per page.

### Policy pages

- **Today** only WooCommerce's English drafts exist; Glowply creates none.
- **A Store policies card** asks for:
  - delivery days per region
  - the exchange and return window and conditions
  - who pays return shipping
  - COD rules
  - whether shoppers may open the package
- **Four generated pages** (decision 39): «الشحن والتوصيل», «الاستبدال والاسترجاع», «سياسة الخصوصية» and «الشروط والأحكام».
  - Arabic only at launch, in Egyptian Arabic.
  - Editable rich text, a live delivery-price table from `glowply_shipping` and a "last updated" date.
  - Generation sets the terms, returns and privacy page options.
  - A legal review of the generated wording is needed before launch. The owner arranges it; it doesn't block building templates.
- **Linked** from the footer, checkout and product tabs; never the main nav.

### Order received, 404 and archive

- **Order received:**
  - receipt CSS;
  - a "what happens next" block with COD steps the merchant confirms («هنكلمك نأكد الطلب»);
  - the heading and COD instructions become store texts;
  - order numbers stay LTR.

  For a guest order with an email, opened more than 10 minutes later, WooCommerce shows an English email-verification form instead of the receipt. The string layer covers it.
- **404:** a kit template of Breakdance's 404 type with copy, search, categories, a product row and WhatsApp. The status stays 404.
- **Archive:** Arabic for every WooCommerce string, and no rating sort without reviews. Pagination arrows follow `is_rtl()`. It is true on Arabic-default stores (local test, 2026-11-01). On English-default stores with Arabic at `/ar/` it may be false (unverified).

## Rules for templates

A template **must**:

1. Follow chapter 1 (colour tokens, schemes, logo and photo placement) and chapter 3 (type tokens, catalog fonts, and its lint before every html-to-page call).
2. On pages, build every section as a root `EssentialElements\Section` inserted with edit-post, with the scheme class on the Section, filled by html-to-page through `parent_id`. Headers, footers and product, archive and 404 templates keep chapter 1's top-level scheme element. Align text with inner elements or the template's own classes, never with the Section's Layout alignment control: the storefront stylesheet overrides it (see "Storefront stylesheet contracts").
3. On pages, ship sections whose content must be real (reviews, screenshots, before/after, offers) hidden with `settings.advanced.draft`, and with no placeholder items.
4. Use one approved header layout with SiteLogo, the search marker and the mini-cart marker.
5. Insert Glowply elements with edit-post: SiteLogo, SocialIcons, LanguageSwitcher and the new elements.
6. Use `bd-woo` markers for product parts, with the `store-gallery` class on the gallery marker, and the native loop card for every product list.
7. Place cart, checkout and the slim checkout header with the kit recipes.
8. Have exactly one primary button in the buy box.
9. Bind product rows only to newest, featured, on sale, best sellers or category loops.
10. Make every image a media-library attachment and the hero image eager.
11. Handle direction with flex and grid order, symmetric positioning, and logical properties other than `inset-inline-*` (html-to-page rewrites those to left/right).
12. Bring Egyptian Arabic copy for each of its content packs (decision 19), and no English copy: a store that adds English translates its own copy with Glowply Translate (decision 35). Leave WooCommerce and Breakdance strings to Glowply.
13. Use only tokens on WooCommerce parts.
14. Overwrite every default an inserted element brings.
15. Pass a real-browser check (the MCP preview has no JavaScript or cart) against the matrix below:
    - 390px in Arabic RTL and in English LTR, plus desktop;
    - as a shopper and as a logged-in owner.

A template **never**:

16. Adds fixed or floating UI. Glowply owns the floating layers. The header's `position: sticky` and Breakdance's desktop Back to top are the exceptions.
17. Ships both Add to cart and Order now; wishlist; compare; a newsletter form; or an order form on the product page.
18. Ships an `<img>` logo, typed contact details, payment logo images or hotlinked images.
19. Binds anything to a product or category id, or links to a category or product URL. Calls to action point only to `/shop/` or to pages the template itself ships (decision 42).
20. Ships `#` links, demo contacts, "Powered by", or English in CSS `content:`.
21. Ships a "search" template, CheckoutBuilder, or WooCommerce's English policy drafts.
22. Breaks an honesty rule.

| Test product | Checks |
| --- | --- |
| Variable, a photo per option, one sold-out combination | chips, photo follows, struck option, sticky "choose" |
| Simple, on sale | badge on card and page, price order, quick add opens the drawer |
| Simple, no gallery | one-image gallery, no thumbnail strip |
| No reviews | no stars, first-review link only |
| Low stock / sold out | low-stock line / sold-out button, no buy bar |

Also check the empty cart and drawer, a checkout error, order received, 404, and search with and without results.

## Honesty rules

These bind every template and every agent-built section.

1. **Timers:** none, except one counting to a real WooCommerce sale end, rendered on the server and hidden at zero. Never per-visitor timers or far-future dates.
2. **No invented activity:** no visitor counts, "X sold", "X added today" or fake purchase pop-ups.
3. **Reviews:**
   - no seeded, placeholder or repeated reviews or testimonials;
   - "verified buyer" only from an order;
   - merchant screenshots are labelled and never counted in the stars.
4. **Discounts:**
   - one sale-badge format, floored, from 5% (decision 31); never -0% or -1%;
   - old prices only when real;
   - no uniform fake discounts.
5. **Stock text** only from real managed stock.
6. **Payment logos** only for methods switched on.
   - No card or PayPal logos on COD-only stores, and no padlocks or SSL seals.
   - Never InstaPay: it is a manual transfer, not a storefront payment method.
7. **Free delivery** only from a real threshold.
8. **Delivery times** only from the merchant's ranges, worded as usual times.
9. **Policies** only from the merchant's answers.
10. **Offers** match a real sale or coupon. "Today only" only when it ends today.
11. **"Best sellers" or "customers also bought"** only when computed from orders.
12. **Contact details and social links** only when set. The WhatsApp greeting never claims a live agent.
13. **Empty data renders nothing:** no zeros, empty hearts or «Reviews (0)».
14. **Real photos only:** licensed stock, never another brand's photos, and no AI-generated images at launch (decision 45).
15. **No claims about the business in template copy:**
    - founding year
    - customer or order counts
    - star averages
    - «100% original»
    - awards
    - delivery speed

    The brand story ships generic or hidden, and nothing carries copy from another category of store.

## Building with the MCP

0. **The build site** (decision 24). Each design is built on its own `*.myglowply.com` site, cloned from the base clone. nxndbdndndtest.myglowply.com stays the sandbox. glowplylibrary.com multisite subsites aren't used for new templates.
   - It has `define('GLOWPLY_ALLOW_AGENTS', true)` in `wp-config.php` (glowply-builder-patch's vendor-suppression module blocks the MCP otherwise). Customer clones must not inherit it.
   - Its Elements Manager must not disable any element the recipes insert. Disabled elements are hidden from the MCP too, and edit-post refuses them.
   - With agents on, glowply-builder-patch's `mcp-guide` module adds Glowply's rules to the MCP's own instructions (built locally, not shipped). Where a kit piece isn't built yet, it tells the agent to leave the slot and tell the owner.
   - Modern Normalize stays as the site has it (off; decision 47). Templates set margins on their own classes.
   - **Arabic default, before any page.** `/` prints `<html dir="rtl" lang="ar">`, and English is published at `/en/` for the left-to-right check. Check it in a browser: `preview-post` prints no `<html>`. A clone starts English-default and no MCP tool changes Glowply Translate, so the owner sets its default language to Arabic (WordPress core's Arabic files must be installed for `dir="rtl"`). An authoring clone isn't a store, so this needs no migration (backlog 44).
   - **Leftovers.** The agent lists what the clone already holds with `search-posts` and `is_builder` true, once with no post type and once with `post_type` `["breakdance_template", "breakdance_header", "breakdance_footer", "breakdance_popup", "breakdance_block"]` ("any" leaves templates out). Nothing that isn't part of this design may stay, but the owner approves each removal: deletes are permanent.
1. **Seed,** before building any page:
   1. chapter 1's colour seed (`glowply/seed-template-colors`) and its checks;
   2. chapter 3's type seed (`glowply/seed-template-type`) and its `get-css-variables` check, after the colour seed;
   3. the layout seed (`glowply/seed-template-layout`) with the template's four layout values, the same check for its four ids, and then `glowply/template-seed-status` reporting no problems.
2. **Sections:**
   1. insert empty root Sections on pages with edit-post (`glowply-builder/plugin/mcp/tools/tree.php`);
   2. reset their `.section-container` defaults, and leave the Layout alignment alone (rule 2);
   3. set the scheme class, and the draft flag where needed. The class goes in `properties.meta.classes` as the selector id (equal to its name; the path html-to-page uses), not `settings.advanced.classes`. `get-post-tree` must show that id and `preview-post` must print the class on the Section; if not, the agent stops and tells the owner;
   4. html-to-page into each with `parent_id`, after `node check-type.mjs --lint` passes on the HTML (chapter 3). Every other html-to-page call is linted the same way.
3. **Header and footer:**
   - html-to-page for the layout;
   - Glowply elements by edit-post `insert`;
   - the mini-cart marker plus the property recipe, with `design.cart.sidebar_position` always set to `"right"` (left-to-right terms; mirrored on Arabic pages);
   - the search marker, in modal mode (decision 40).
4. **Product and archive templates:** `bd-woo` markers, and `bd-woo="shop"` for the archive. The `bd-woo="gallery"` marker keeps the stock gallery field (the order fix works in place) and carries the `store-gallery` class.
5. **Pages:** home. The 404 template is built like step 4's templates (top-level scheme elements, no root Sections). Policy pages come from the generator.
6. **Cart and checkout:** Woopageshoppingcart and Woopagecheckout by edit-post, each on WooCommerce's own Cart or Checkout page (found with `search-posts`) in a root Section with `store-scheme-default`; no Breakdance template for them. An optional product row goes in its own Section below the cart. The slim checkout header has no working recipe yet (a page condition also matches order-received, which keeps the store header, and stores the authoring site's page id): the agent leaves it and tells the owner.
7. **Images:** replace every `from:url` image with a media attachment. html-to-page can't import media, and URL images probably get no image pen in the content editor (inference).
   - glowply-builder-patch's `media-import` module (built locally, not shipped; backlog 52) adds two abilities: `glowply/import-image` `{url, alt}` for each licensed photo (its https address; Arabic alt text) and `glowply/placeholder-image` `{width, height}`. Both return an attachment id, and the same input returns the same one. edit-post puts it in the image control as `{"id": N}`, and `get-media-sizes` confirms it.
   - Until the stock-photo licence is in place, build with placeholder images. Licensed photos are swapped in per content pack (decision 45). Never AI-generated images (honesty rule 14).
8. **Hero:** switch it from lazy to eager.
9. **Defaults:** overwrite every inserted element's sample content.
10. **Verify** (rule 15), then run the template linter once it exists. It covers chapter 1's colour checks and chapter 3's type checks on the built data.

| MCP gap | Workaround |
| --- | --- |
| No markers for cart, checkout or Glowply elements, and the marker registry has no filter | edit-post recipes. Markers would need a hook point or a builder-patch step, since glowply-builder stays stock |
| Mini-cart marker sets no defaults | property recipe |
| html-to-page never emits Section or Header_Builder | Sections by edit-post; CSS sticky |
| `<picture>` is folded into a Text element as raw HTML (a URL image, not an Image element) | HeroImage |
| Every image is forced to lazy (`fetchpriority` passes through) | switch lazy off by edit-post |
| `inset-inline-*` rewritten to left/right | flex/grid order; `[dir]` rules in the stylesheet |
| Only exact breakpoints import | motion lives in Glowply elements |
| edit-post inserts Breakdance's sample content | overwrite every default (rule 14) |
| Elements Manager hides disabled elements from the MCP | keep needed elements enabled on the build site |
| MCP patterns use hex, physical sides and card logos | translate to tokens; never copy trust samples |
| MCP guides' type advice (the `font` shorthand, uppercase, letter-spacing, Latin fonts, nothing on Arabic) | ignore it; chapter 3's rules win |
| The design-library import tools and design-system-init would wipe the seeded tokens; the stock ecommerce design pass sets global colours, fonts, buttons and Woo styles | never use them; the agent guide marks them "don't use" and skips that pass |
| How edit-post sets a scheme class on a Section; whether `[dir]` selectors survive import | the class goes in `properties.meta.classes` (step 2.3), checked with get-post-tree and preview-post; both unverified live, test first |
| html-to-page only hotlinks URL images, and no stock tool adds a file to the media library | Glowply's `glowply/import-image` and `glowply/placeholder-image` (step 7) |
| Nothing hides a product-row Section when its query is empty | Glowply's "has products" condition (backlog 17); until then the agent lists the affected sections for the owner (contract 7) |

### Storefront stylesheet contracts

The storefront stylesheet (built locally, not shipped) keys off 1–6. Contract 7 covers a missing Glowply piece until it lands. Every build follows them.

1. **`store-gallery` class.** The `bd-woo="gallery"` marker builds a plain Swiper. Put `store-gallery` on that marker, or on one wrapper around the gallery and its thumbnails, so `--store-media-ratio` applies. WooCommerce's own Product Images element needs nothing.
2. **Section alignment.** The stylesheet's `.section-container { text-align: start }` also overrides a Section's own Layout alignment. Align text with inner elements or the template's own classes, never with that control (rule 2).
3. **Mini cart.** The recipe sets `design.cart.sidebar_position` to `"right"`, in left-to-right terms. The stylesheet mirrors it, so on Arabic pages the drawer opens from the left, the cart's inline-end side. Never `"left"`, and never unset: left unset, it prints the `--left` class while the panel sits right, and the RTL flip keys off that class.
4. **FAQ border.** Its colour comes from the tokens and beats a template's own FAQ border colour. Accepted: templates use tokens.
5. **Form fields.** Their line-height comes from the tokens and beats an element's own. Fine: templates set no builder typography (chapter 3 rule 16).
6. **Mini-cart count bubble.** If the recipe overlaps the count (`design.link.quantity.overlap`), it leaves `design.link.quantity.right_nudge` unset: right to left forces `left: 2px` and ignores that value (`top_nudge` still applies).
7. **Empty product rows.** A product-row Section can't hide when its row is empty yet: on an empty store it shows only its heading. That waits for Glowply's "has products" display condition, which runs the row's own query (backlog 17, recipe in backlog 39). Until it exists, the agent lists for the owner which sections would show only a heading on an empty store. Imports bring no products, so every new store starts empty.

## Platform gaps found

These sit outside templates but block or weaken the kit. Each has a backlog item below.

| Gap | Fix |
| --- | --- |
| Gallery shows the main photo last | fixed in place by glowply-builder-patch's `product-gallery` module (built locally, not shipped); the 2.6 fork keeps the bug until 3.0.1 and builder-patch ship |
| Gallery ignores option photos | sync script |
| No swatches; options are local attributes | chips renderer |
| Struck-out options only work up to 30 variations; the editor allows 100 | raise the threshold to 100, on every store (built locally, not shipped) |
| Stepper has physical sides and English labels | stylesheet; label filters |
| No sale badge on product pages; the store text replaces the badge whole | badge field; percentage template |
| No policy data (days, returns, open package, COD rules) | Store policies card |
| No free-delivery threshold; free-shipping coupons do nothing | `free_over` in `glowply_shipping` |
| Cross-sell and upsell pickers are switched off | pickers (later) |
| Phone validation rejects Arabic-Indic digits; no Egyptian mobile check | convert digits, on every store; `01[0125]` + 8 digits, new-format only |
| Purchase fires for unpaid online orders | paid orders only (decision 46; built locally, not shipped); a server-side Purchase event later |
| No Search or Contact pixel events | glowply-pixels |
| Verified-owner reviews block every guest | a review link per order (later) |
| Front-end bar doesn't set the admin-bar offset | glowply-dashboard fix, on every store |
| TranslatePress floater sits above everything | one z-index ladder |
| "EGP" label; English WooCommerce strings | string layer; WooCommerce's Arabic pack |
| Autocomplete ignores catalogue visibility | autocomplete off at launch; a scoped guard if it is turned on later |
| SiteLogo prints the Glowply mark until a logo is uploaded | print the store name as text (decision 36), on every store |
| Content editor can't hide header parts, add items or edit links | settings cards; add and remove. Link editing comes later (content-editor backlog), so template links point only to `/shop/` or the template's own pages (decision 42) |
| No sale dates or short description in the product editor | fields (later) |
| The retired `glowply-checkout-form` is still active locally and validates its own fields, which would block every order if one were required | deactivate it on every store (production state unverified) |

## Where the code lives

The same split as chapters 1 and 3. Store-facing product logic goes in glowply-dashboard. Anything that writes Breakdance's data, overrides its CSS or changes its builder UI goes in glowply-builder-patch, so every Breakdance upgrade re-checks it. Glowply's own elements and site-wide widgets go in glowply-elements. glowply-builder (stock Breakdance) stays stock.

| Piece | Home | Why |
| --- | --- | --- |
| This chapter | glowply-dashboard `template-guideline/base-kit/`, moved with chapters 1 and 3 | The one shared copy. |
| The string layer (gettext and filters at 1000), the currency-label and sale-badge filters, the new store texts | glowply-dashboard | Store texts live there (`content-editor/store-texts.php`, which already filters the badge at 1001), and so does the layer's precedent, `woocommerce-single-address.php`. |
| The settings cards and the policy page generator | glowply-dashboard | The settings pages, page help and `arabic-localization.js` live there. |
| `free_over`, the shipping note's class and skip flag | glowply-dashboard `shipping-rates.php` | Glowply's shipping lives there. |
| The front-end bar offset | glowply-dashboard `mu/glowply-frontend-admin-bar.php` | The bar lives there. |
| Both TranslatePress switchers on tokens: the floater's style-vars filter, and an override for the shortcode switcher the LanguageSwitcher element prints | glowply-dashboard | As chapter 1 lists it. The shortcode switcher prints its variables inline and has no filter, so the override sits beside the floater's filter. |
| The storefront stylesheet (first pass built locally, not shipped) | glowply-builder-patch, `storefront-style` module | It overrides Breakdance's and WooCommerce's CSS. Those overrides only (decision 25). |
| The layout ability, `glowply/seed-template-layout` (built locally, not shipped) | glowply-builder-patch, `template-seed` module, with the colour and type abilities | All three write Breakdance's Variables under the shared Glowply Variables lock. |
| The gallery-order fix (built locally, not shipped) | glowply-builder-patch, `product-gallery` module | It swaps Breakdance's stock `product_gallery` dynamic-data field for a subclass, in place. |
| The agent guide: this chapter's rules for the MCP agent (built locally, not shipped) | glowply-builder-patch, `mcp-guide` module | It extends Breakdance's MCP instructions and tool descriptions through stock filters. Update it as kit pieces land. |
| The media tools, `glowply/import-image` and `glowply/placeholder-image` (built locally, not shipped) | glowply-builder-patch, `media-import` module | MCP abilities on the authoring site, behind the same switch as the setup tool's. |
| The variation threshold (built locally, not shipped) | glowply-dashboard `functions.php` | A store default. |
| AnnouncementBar, StoreContact, PaymentBadges, StorePolicies, HeroImage; SiteLogo's store-name fallback | glowply-elements `elements/` | SiteLogo, SocialIcons and LanguageSwitcher live there. |
| The bottom nav (`bottom-nav.php`, new), the sticky buy bar, the WhatsApp changes, and the floating-layer rules in `floating-controls.php` | glowply-elements | The WhatsApp widget and the floating-layer rules already live there. |
| The pixel fix (built locally, not shipped) and the Search and Contact events | glowply-pixels `tracking.php` | The funnel lives there. |

Anything not listed follows the same test.

**Order of shipping.** glowply-builder-patch belongs to the Breakdance 3.0.1 port, which is committed locally and not shipped. It also needs its own repo (an owner action, below). Its pieces reach stores only after both. That includes the gallery-order fix: the 2.6 fork on production keeps the bug until then.

## Not built yet

New kit pieces reach new-format stores only, and fixes for broken behaviour reach every store (decision 20). The items marked "every store" below are the ones that decision names.

Items marked **built locally, not shipped** exist in local code only (2026-11-02). glowply-builder-patch has no repo yet, and nothing is on the test site.

**Storefront stylesheet** (glowply-builder-patch `storefront-style` module, Breakdance and WooCommerce overrides only; together with chapter 1's "Defaults no setting reaches" and chapter 3's type rules). **First pass built locally, not shipped.** It prints straight after Breakdance's `breakdance-woocommerce.css`, on every storefront page and the builder canvas, never in wp-admin; old-format pages stay byte-identical. Type tokens fall back to Breakdance's own values, so a colour-only store keeps today's type (except notices, which go to weight 400). The contracts it creates are in "Storefront stylesheet contracts".
1. Cart drawer: RTL and tokens. Built locally, not shipped.
2. Notices with logical icons. Built locally, not shipped, except bare notices on marker-built product pages.
3. Stepper and the "Clear" link. Built locally, not shipped.
4. Gallery and card: ratios from the layout tokens, hover image, badge, prices, quick add states. Ratios, badge and prices built locally, not shipped.
5. Cart, coupon and empty states. Cart and coupon built locally, not shipped.
6. Checkout, payment rows, masked ticks, receipt. Masked ticks and the form-field type rules built locally, not shipped.
7. Accordion, breadcrumbs, collapse rules for empty parts. Accordion, breadcrumbs, tabs and FAQ built locally, not shipped.

Still to build in the stylesheet:
- option chips;
- quick-add loading and added states;
- the Related Products hover image;
- phone dots and the single-image thumbnail strip;
- receipt and payment-row styling;
- designed empty states;
- collapse rules for empty parts;
- bare notices on marker-built pages;
- the Icon element's solid and outline defaults;
- the old SVG star and stock icons;
- `--store-radius` on the native product card, WooCommerce buttons and form fields.

**Floating layers** (outside the stylesheet, decision 25)

8. Floating layers: the ladder, `--glowply-bottom-ui`, hiding while an overlay is open (glowply-elements `floating-controls.php`).
9. The TranslatePress switchers on tokens, both in glowply-dashboard (chapter 1): the floater through the `trp_floating_language_switcher_style_vars` filter, and the shortcode switcher the LanguageSwitcher element prints, whose inline variables have no filter.

**Glowply elements, widgets and scripts**

Each sets its type from chapter 3's `--store-*` type tokens, as its "Which token each part uses" table says. Each also needs a fallback where those tokens don't exist: the WhatsApp button runs on every store, and a store whose type Variables didn't arrive stays on today's font path (chapter 3).

10. AnnouncementBar, StoreContact, PaymentBadges, StorePolicies (with its policy-links mode), HeroImage. SiteLogo's store-name fallback (every store).
11. Bottom nav widget.
12. Drawer script and events.
13. Chips renderer, with its own CSS, and option photo sync.
14. Sticky buy bar script.
15. Free-delivery renderer.
16. WhatsApp: product prefill, inline link, logical side; hidden on cart and checkout (every store), and on phones while the bottom nav shows WhatsApp.
17. Display conditions: "setting on", "has reviews", "has policy text", "a product has sold", and "has products", which runs a product row's own query so an empty row's Section hides (storefront contract 7). Stock and sale conditions already exist.
18. Gallery order (every store): **built locally, not shipped**, fixed in place by glowply-builder-patch's `product-gallery` module, with no new field and no rebinding. It needs 3.0.1; the 2.6 fork keeps the bug until then. Still to build: a product-page sale-badge field.

**Settings cards** (each with EN and AR page help, and admin strings in `arabic-localization.js`)

19. Store policies.
20. Product page («صفحة المنتج»): Order now switch, sticky bar, share, WhatsApp link (decision 29).
21. Announcement, Bottom nav, Contact.
22. "Free delivery over" on the Shipping page and in Store Setup.

**Data features and platform fixes**

23. `free_over` in `glowply_shipping`, honoured by `glowply_city_rate`, so free-shipping coupons also work.
24. Front-end bar offset (every store).
25. String layer at 1000 (decision 22): Breakdance's storefront strings; WooCommerce words the pack misses or that carry the Egyptian voice; screen-reader prices; currency (decision 21); stepper labels; drawer title; the email-verification form.
26. Store texts: drawer empty line, search placeholder and empty state, thank-you texts, 404.
27. Sale badge percentage template: «خصم 25%», floored, from 5%.
28. Product tabs filter.
29. Added-to-cart notice hidden whenever the drawer opens (decision 32). Order now: the redirect straight to checkout, the notice suppressed, card buttons opening the product page (decision 28).
30. Phone digits converted (every store) and the Egyptian mobile check (new-format only: a new validation could block orders).
31. Pixels: Purchase on paid orders only (decision 46; every store), **built locally, not shipped**. Still to build: Search and Contact events, and later a server-side Purchase event.
32. Arabic search normalisation. The autocomplete guard waits until autocomplete is turned on (decision 40).
33. Shipping note class and skip flag.
34. Store defaults: AJAX archive adds, `low_amount` stock format, 600px thumbnails, AnalyticsWP field pinned off. The variation threshold at 100 (decision 37; every store): **built locally, not shipped**, on glowply-dashboard's local `breakdance-3.0.1` branch; shipping it before 3.0.1 means applying it on main.
35. Policy page generator: the four Arabic pages (decision 39).
36. Content editor: optional phone image picker; add and remove items.
37. Category picker for rows.
38. Retire `glowply-checkout-form` (every store).

**MCP recipes and linter**

The agent guide (glowply-builder-patch `mcp-guide` module) is **built locally, not shipped**. It carries this chapter's rules to the MCP agent, and points at the pieces below that aren't built yet; update it as each one lands.

39. Recipes:
    - root Sections
    - Glowply element inserts
    - mini-cart properties, `design.cart.sidebar_position` `"right"` included
    - cart and checkout elements, on WooCommerce's own Cart and Checkout pages in a root Section with `store-scheme-default`
    - slim header
    - the "has products" condition on every product-row Section, once it exists (item 17); until then, the list of heading-only sections for the owner
    - images to media, with `glowply/import-image` and `glowply/placeholder-image` (item 52)
    - eager hero
    - overwriting defaults
40. Linter: rules 2–11 and 16–21 above, plus chapter 1's colour checks and chapter 3's type checks on the built data. Timers: no evergreen timers or fixed dates.

**Arabic default** (decision 18). Local state on 2026-11-01 (the production base clone is unverified, backlog 51):
- Glowply Translate defaults to `en_US`, with `en_US` and `ar` both published and no subdirectory for the default language;
- `WPLANG` is empty;
- WordPress core's Arabic files are installed, but no WooCommerce Arabic pack.

41. **New stores get Arabic as the default language, set by the import, not the base clone.** Glowply Translate's settings come with the clone, but the design arrives later through the import. Old library templates are English source text translated into Arabic, so an Arabic-default store would show their English as its Arabic.
    - Templates are authored in Arabic, so a new-format import implies Arabic, and no language field is needed (decision 23).
    - The import sets `default-language` to `ar` only on a store's first import (onboarding), and publishes only Arabic unless the merchant adds English. Template Library re-imports never change the default language (item 44).
    - Old templates keep `en_US` until they are retired from the picker. Once they are, the base clone can switch too.
42. **Install the WooCommerce Arabic language pack** on the base clone, deliberately, since updates are blocked (`GLOWPLY_ALLOW_UPDATES`) (decision 22). Its Arabic is formal, so the string layer and store texts only override the words that carry the Egyptian voice (buttons, checkout, empty states). Breakdance has no storefront Arabic, so its strings stay in the string layer.
43. **Keep auto-language off by default on Arabic-default stores.** When on, it sends visitors whose browser prefers English to `/en/` (`glowply-elements/auto-language.php`), and many Egyptian phones are set to English.
44. **Never switch an existing store's default language without a migration.** Tested 2026-11-01:
    - old `/ar/…` URLs return 404 (only pages get WordPress's accidental slug redirect);
    - Glowply Translate names its tables after the default language (`trp_dictionary_{default}_{lang}`), so existing translations stop being read;
    - a switching store needs a glowply-seo regex redirect (`/ar/(.*)` → `/$1`) and a translation migration.

**Local test, 2026-11-01.** The default was switched to Arabic for 22 minutes, then restored byte-for-byte. Results:
- **Works:**
  - `<html dir="rtl" lang="ar">`, `is_rtl()`, locale `ar` and the canonical on `/`; English at `/en/` with correct hreflang;
  - Glowply's checkout labels in Egyptian Arabic, and the footer badge;
  - WordPress core strings;
  - customer emails, which follow the order's language and switch to RTL through `switch_to_locale`;
  - every piece of Glowply code that reads the default language reads it live;
  - header, grids, footer, tabs and breadcrumbs mirror.
- **Breaks** (backlog 45–49):

45. **`text-align:left` on every Section.** Breakdance's Section element CSS forces it (`glowply-builder/plugin/elements/essential/Section/default.css:15`), so every section's text sits left on an RTL page.
    - The storefront stylesheet sets `.section-container { text-align: start }`. Built locally, not shipped, with the fixes below. It also overrides a Section's own Layout alignment, so templates align text through inner elements (rule 2).
    - It also fixes the other physical rules the test showed:
      - notices (`breakdance-woocommerce.css:708, 763, 912, 920, 977`)
      - the quantity stepper (`:1834, :1842`)
      - the sort select's chevron
      - the phone tabs dropdown's chevron (`custom-tabs@1/tabs.css:107`)
      - the phone menu's dropdown arrows (`awesome-menu@1/responsive.twig:1`)
      - the nav arrow glyphs
      - WooCommerce's 12 `text-align: left` rules, which become start (`breakdance-woocommerce.css:92, 315, 330, 363, 920, 1114, 1208, 1216, 1850, 3192, 3393, 4472`; chapter 3)
      - the `word-break: break-all` on variation values in the cart, mini-cart and orders (`:1746`), which splits Arabic words; it becomes normal (chapter 3)
46. **WooCommerce and Breakdance storefront strings stay English.** WooCommerce has no `.mo` or `.l10n.php`. glowply-builder-patch's Breakdance Arabic is builder-only by design (`modules/i18n/module.php:13-16`), so menu, search, back-to-top, tab and countdown labels stay English. English sentences inside RTL text also put their full stop at the front (".Your cart is currently empty"). The fix is the WooCommerce pack (item 42) and the string layer (backlog 25).
    - **A side effect:** switching the locale made WordPress try to fetch WooCommerce's Arabic pack by itself. It left `woocommerce-ar.zip` in the docroot and `wp-admin/`, and a `.po` without a `.mo` (trigger not identified; removed after the test). The pack must be installed deliberately (item 42), and stray downloads stopped (backlog 51).
47. **Floaters collide in RTL.** `.gwa-left` uses `align-items:flex-start`, which in RTL moves the WhatsApp button under the language floater (`glowply-elements/whatsapp-widget.php:78`), and floating-controls never moves it.
    - The floater labels itself "Arabic" with a Saudi flag. Show native names only («العربية», «English»), with no flags (decision 43).
48. **SEO tags.**
    - Remove the duplicate `en-US`/`en` hreflang (Glowply Translate `hreflang_remove_locale`).
    - Set x-default to Arabic in the head too; the sitemap already does.
    - `og:locale` prints `ar`, but should be `ar_AR` (`glowply-seo/src/MetaTags/OpenGraph.php:97`).
49. **Admin emails go by the site default, not the owner's dashboard language.** Glowply Translate picks the recipient's profile locale, then `WPLANG`, then the default, and never reads `glowply_admin_lang`. An English-dashboard owner would get Arabic admin emails (code reading). Left as it is (decision 44): nothing to build.

**Setup tool**

50. **The layout ability** (glowply-builder-patch `template-seed` module): `glowply/seed-template-layout` creates the four layout Variables with fixed ids and the template's values (decision 13). It takes the shared Glowply Variables lock and upserts only its own ids. The colour and type abilities are chapter 1's and chapter 3's items.
    - **Built locally, not shipped** (2026-11-02), with the colour and type abilities and a read-only `glowply/template-seed-status`. They register only when `GLOWPLY_ALLOW_AGENTS` is true and Breakdance's MCP module is loaded. Input is under "Layout tokens".
    - Tested with the module's local checks; not yet over a live MCP connection (item 51).

**Checks still to run**

51. Before the pilot:
    - **Production base clone:** WordPress core's Arabic files (WordPress adds `dir` only with them; chapter 3) and Glowply Translate's default. Locally the files are installed and `dir="rtl"` was confirmed.
    - **The stray WooCommerce pack download** (item 46): find what triggered it before the pack is installed on purpose. The import's Arabic default could set it off on every new store.
    - **Announcement bar length:** re-measure "about 40 characters" at 390px (358px of text) in the widest catalog font, before AnnouncementBar's limit is set.
    - **RTL in a browser:** gallery arrows and lightbox, star fill direction, and pagination arrows under `/ar/` on English-default stores.
    - **iPhone safe area:** there is no `viewport-fit=cover`, so it reads 0 under the bottom nav and the buy bar.
    - **MCP recipes:** that a scheme class set by edit-post in `properties.meta.classes` reaches the Section and survives a save; whether `[dir]` selectors survive html-to-page; whether URL images get the content editor's image pen.
    - **The retired `glowply-checkout-form`:** active locally; its production state is unverified.
    - **The built pieces, live:** the seed abilities and the media tools over a live MCP connection, and the image import from a real public https host; a seeded store by eye, and on phones; Firefox and Safari checkbox ticks; Swiper zoom inside `.store-gallery` and Swiper RTL arrows; select2 in RTL; the stylesheet in a logged-in builder canvas.

**Media tools**

52. **`glowply/import-image` and `glowply/placeholder-image`** (glowply-builder-patch `media-import` module). **Built locally, not shipped** (2026-11-02). Same switch as the setup tool: `manage_options`, registered only when `GLOWPLY_ALLOW_AGENTS` is true and Breakdance's MCP module is loaded (MCP tools `glowply-import-image`, `glowply-placeholder-image`). Each returns `{id, url, width, height, reused, alt}`; templates use the id.
    - **Import** `{url, alt, title?}`: one https image, sideloaded like any upload (WordPress makes the sizes and scales anything over 2560 px). Refused: http, private, local and other non-public addresses and redirects to them, redirects to http, more than 15 MB (filter `glowply_media_import_max_bytes`), anything that isn't really a JPEG, PNG or GIF (WebP and AVIF where the image editor supports them), more than 8000 px a side or 30 megapixels, and alt text with no Arabic letter. The source URL is kept in `_glowply_source_url`, and the same URL returns the same attachment without downloading.
    - **Placeholder** `{width, height, label?}`: a neutral grey PNG, 100 to 4000 px a side, alt «صورة مؤقتة», marked `_glowply_placeholder` and `_glowply_placeholder_key` (`<w>x<h>|<text>`), so placeholders can be found and swapped for licensed photos later (decision 45). The same size and label return the same placeholder.
    - Tested locally against the site itself. Not yet over a live MCP connection or from a real stock-photo host (item 51). Two calls at once with the same input can each make an attachment (no lock).

## Effects on other chapters

- **Chapter 1 (Colours).** COLORS.md took these in on its 2026-11-02 revision. The list stays as a record of what this chapter asked for:
  - **Sections.** Its `<section class="store-scheme-…">` examples assume html-to-page keeps a section. It emits a Container, which the merchant can't hide. On pages, the top-level element is an `EssentialElements\Section` inserted with edit-post, carrying the scheme class and filled by html-to-page through `parent_id`. Its width and padding defaults are reset; its "Text Colors" stay untouched (chapter 1 rule 11).
  - **Sections step** recognises Section elements, so it works as it is. Seeding still comes first, so the scheme selector exists before a Section takes its class.
  - **Announcement bar.** Its two options (a highlight section or a Notification Bar) give way to the AnnouncementBar element, still on accent.
  - **Header.** Chapter 1's Header Builder advice doesn't apply when headers are html-to-page Containers. The logo row stays default or alternate (chapter 1 rule 8).
  - **Header schemes** (decision 48, 2026-11-02). A header layout's root carries one scheme class; a row inside it, such as chapter 1's dark brand row with no logo, may carry its own. This reconciles the two chapters.
  - **Stylesheet.** Its "Not built yet" item 7 and this chapter's stylesheet are one piece of work, in glowply-builder-patch's `storefront-style` module, for Breakdance and WooCommerce overrides only (decision 25). The floating-layer rules stay in glowply-elements.
  - **Glowply's own pieces.** That table gains the bottom nav, sticky buy bar, StoreContact, PaymentBadges and AnnouncementBar.
  - **Where the code lives.** Its table gives glowply-elements only the WhatsApp preset and the social-icons mode. This chapter adds `bottom-nav.php`, the sticky buy bar, five elements and SiteLogo's store-name fallback there (see "Where the code lives").
  - **Tokens and images.** The four layout tokens join the `--store-` prefix as fixed-id Variables, seeded by `glowply/seed-template-layout` (decision 13). Its rule 16 gains: every image is a media attachment.
  - **Delivery.** Its "new-format" test (the option `glowply_template_colors` exists) is also the gate for this chapter's new pieces (decision 20).
- **Chapter 3 (Typography).** Its "Effects on other chapters" for this chapter are applied here (2026-11-02): the type seed in build step 1, the type tokens with fallbacks for the new elements and widgets, count bubbles, the announcement re-measure (backlog 51) and the physical-rules list (backlog 45). Its digits and currency notes match decision 21.

## Decisions in this draft

Items marked 2026-11-02 were settled by Claude on the owner's instruction to settle everything ("just do everything we need to do"). The owner can reverse any of them.

1. **Look, not behaviour.** Templates differ in look, never in shopping behaviour. Behaviour lives in Glowply code; templates arrange approved pieces and use the tokens.
2. **Status levels:** core, optional, later, skip, never.
3. **One call to action per buy box:** Add to cart, then the drawer. An optional store-wide Order now mode, for single-product and landing-style stores, replaces it and goes to checkout by classic POST. Never both. It must be built.
4. **No order form on the product page.** It duplicates checkout, bypasses InitiateCheckout and the thank-you page, and conflicts with the 2026-10-03/04 checkout decision.
5. **Upsells:** in the drawer and at checkout, later. Cart product row, optional. Product-page upsells, later (the pickers are switched off).
6. **Free-delivery bar:** optional, only with a real threshold, which doesn't exist yet.
7. **Newsletter: skipped at launch.** Glowply has no list, export, consent or sending, and shoppers follow brands on WhatsApp and Instagram. Revisit if Glowply adds email marketing.
8. **Countdown: later,** and only one tied to a real sale end date. Fake urgency (per-visitor timers, visitor counts, "X sold", fake reviews, uniform fake discounts, tiny percentage badges): never.
9. **Skip or later:**
   - Skip: wishlist, compare, quick look, product meta.
   - Later: account and tracking links, tabbed carousel, shop the look, blog, delivery-time estimate, size guide.
   - Short description: optional.
   - Variable products in grids link to the product page; there is no quick look (confirmed 2026-11-02).
10. **Three approved header layouts;** templates pick one. Merchants get no switch between them (2026-11-02).
11. **Phone bottom nav: core,** as a Glowply site-wide widget (not per template) the merchant can switch off.
12. **Hideable page sections** are root Sections filled through `parent_id`. Real-content sections ship hidden, with no placeholder items.
13. **Layout tokens** (2026-11-02): four, kept few. `--store-card-ratio` defaults to 1/1 (4/5 for fashion), `--store-media-ratio` is 1/1, and `--store-section-space` and `--store-radius` are set per template. They are fixed-id Variables seeded by a third setup-tool ability, `glowply/seed-template-layout`. Store Setup offers no card-shape choice at launch.
14. **Direction and language:**
    - RTL and LTR both work;
    - physical sides only under `[dir]`;
    - strings are final on the server;
    - the voice is Egyptian Arabic.
15. **One floating-layer system:** the front-end bar's offset, `--glowply-bottom-ui`, one z-index ladder, and floaters hidden under overlays.
16. **Images** become media attachments, and the hero loads eagerly.
17. **WooCommerce styles mode stays "enabled",** as in chapter 1.
18. **Storefronts default to Arabic, right to left, at `/`** (decided 2026-11-01). English is an optional second language at `/en/`. Templates are authored in Arabic, and existing English-default stores keep their setup.

**Settled 2026-11-02:**

19. **Content packs.** A content pack is which homepage sections show, their Egyptian Arabic copy, their section photos, and sample products that live only on the template's own demo site, so the picker preview looks full. Imports bring no products or categories into a store, so the catalogue rules stand: empty rows hide, category rows need a picker.
20. **New kit pieces only on new-format stores** (the option `glowply_template_colors` exists): the storefront stylesheet, the new elements and widgets, the new Store Setup paths, and the currency-label and sale-badge filters. Old-format stores stay on today's code. Fixes for broken behaviour ship to every store: the gallery order, the Purchase pixel, the variation threshold, retiring `glowply-checkout-form`, the front-end bar offset, converting Arabic-Indic digits in phone fields, hiding the floating WhatsApp button on cart and checkout, and SiteLogo's store-name fallback (list extended 2026-11-02). The Egyptian mobile-number check stays new-format only, since a new validation could block orders. Everything else in the kit stays new-format only.
21. **Digits and currency.** Western digits everywhere. The label follows the number with a space: «ج.م» for EGP, «ر.س» for SAR, «د.إ» for AED. "," for thousands. Arabic-Indic digits are not offered at launch.
22. **Strings.** WooCommerce's Arabic pack, installed on purpose, plus Glowply overrides for the words that carry the Egyptian voice, plus Breakdance's storefront strings in the string layer.
23. **Import language.** The import sets Arabic as the default only on a store's first import (onboarding). Template Library re-imports never change the default language. Templates are authored in Arabic, so a new-format import implies Arabic.
24. **Authoring sites.** Each design is built on its own `*.myglowply.com` site, cloned from the base clone. nxndbdndndtest.myglowply.com stays the sandbox. glowplylibrary.com multisite subsites aren't used for new templates.
25. **Storefront stylesheet scope.** glowply-builder-patch's `storefront-style` module holds Breakdance and WooCommerce overrides only. The floating-layer rules stay in glowply-elements' `floating-controls.php`. The TranslatePress switchers go through glowply-dashboard, the floater by its style-vars filter (chapter 1).
26. **One WhatsApp entry on phones.** When the bottom nav is on and has WhatsApp, the floating WhatsApp button hides on phones. Desktop keeps the floating button.
27. **No WhatsApp floater on cart and checkout.** The floating WhatsApp button hides on those pages.
28. **Order now.** The label is «اطلب دلوقتي». Card buttons open the product page (no add-to-cart from cards), and the product-page button goes straight to checkout without the cart drawer.
29. **A new «صفحة المنتج» (Product page) settings card** holds the Order now switch, the sticky bar, share and the WhatsApp link.
30. **The stepper is mirrored in RTL,** with − at the right.
31. **Sale badge:** «خصم 25%», floored, shown only at 5% or more. No amount-saved variant at launch.
32. **WooCommerce's added-to-cart notice hides when the cart drawer opens.**
33. **The hero phone image is optional.** Without it, HeroImage uses the desktop image.
34. **First review:** at 0 reviews, the «اكتب أول تقييم» link opens the form.
35. **Template copy is Arabic only.** A store that adds English translates its own copy with Glowply Translate. No English template copy at launch.
36. **SiteLogo prints the store name as text** until a logo is uploaded, not the Glowply mark. The footer badge stays the one attribution.
37. **Variations:** `woocommerce_ajax_variation_threshold` rises to 100, the editor's maximum. It is a bug fix, so it applies to every store.
38. **Order-pay uses the slim checkout header,** the same as checkout.
39. **Policy pages:** four pages generated from the merchant's answers: «الشحن والتوصيل», «الاستبدال والاسترجاع», «سياسة الخصوصية» and «الشروط والأحكام». Arabic only at launch, in Egyptian Arabic. "Open the package" appears only when the merchant's answers say so. A legal review of the generated wording is needed before launch; it doesn't block building templates.
40. **Search: no autocomplete at launch.** The search modal submits to the results page. The header search uses modal mode at every breakpoint: one instance, no hidden duplicates.
41. **The best-sellers row** stays hidden until at least one product has `total_sales` above 0 (honesty rule 11).
42. **Template links.** Calls to action point only to `/shop/` or to pages the template itself ships, never to category or product URLs. Merchant link editing comes later (content-editor backlog).
43. **Language switcher:** native names only («العربية», «English»), with no flags.
44. **Admin email language** is left as it is (backlog 49).
45. **Photos:** licensed stock, under a licence that covers use in templates delivered to customer stores. No AI-generated images at launch (honesty rule 14). Until the licence is in place, designs are built with placeholder images, and photos are swapped in per pack.
46. **Purchase pixel: paid orders only.** Purchase fires once, when `$order->is_paid()`; COD orders reach processing, so they still count at checkout. The trade-off: Kashier marks orders paid only by webhook, so a shopper who reaches the thank-you page before the webhook arrives sends Purchase only on a later view, and Aman and on-hold orders rarely send it. A server-side Purchase event is the later fix.
47. **Modern Normalize stays as the site has it** (off). Templates set margins on their own classes. The import doesn't carry Breakdance site settings, and each design is built on a clone of the same base stores come from.
48. **Header schemes.** A header layout's root carries one scheme class. A row inside it, such as a dark brand row with no logo, may carry its own scheme class. This reconciles this chapter with chapter 1.

## Open decisions

None right now. Every base-kit question raised so far is answered in "Decisions in this draft"; new ones go here.

### Owner actions before launch

These aren't decisions. Each is something only the owner can do. These five touch the base kit. Other open owner actions are in [TO-GO-OVER.txt](../TO-GO-OVER.txt) and [THEMES-ROADMAP.txt](../THEMES-ROADMAP.txt).

1. **Arrange the legal review** of the generated policy wording (decision 39). It is needed before launch and doesn't block building templates.
2. **Buy the stock-photo licence** (decision 45). Until then, designs are built with placeholder images.
3. **Create the `Glowply/glowply-builder-patch` repo.** The storefront stylesheet and the scheme CSS printer, the gallery fix, the setup tool, the media tools and the agent guide live there (built locally), so none of them reaches a store without it.
4. **Set `define('GLOWPLY_ALLOW_AGENTS', true);`** in the `wp-config.php` of nxndbdndndtest.myglowply.com, and of each design's authoring site as it is created (build step 0). This one is needed before the first build.
5. **Set Glowply Translate's default language to Arabic** on each design's authoring site, before the agent builds any page (build step 0). No MCP tool can.
