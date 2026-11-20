# Zero-effort path: «جاهز»

A proposal written on 2026-11-15, for the owner and Basel to review.

**Status (2026-11-15):** the design is built on the library so it can be seen: glowplylibrary.com/gahez-store/ (blog 119), files in `ship-now/themes/gahez/`. It uses this brief's proposed defaults for the open decisions.

**Status (2026-11-20):**
- The feed entry «جاهز · أي متجر» was activated outside this work, so «جاهز» also shows as an ordinary picker card.
- Instead of a picker card, the path is a start screen before the picker: «تحب تبدأ إزاي؟». It's in glowply-builder-patch 1.4.0 (Youssef, 2026-11-17). Path 1, «ابدأ بيع دلوقتي», imports the general template and ends on Store Setup's done view. Path 2, «ظبّط الشكل», opens the picker.
- Path 1 imported souq-general until builder-patch 1.4.2, which points it at «جاهز».
- The start screen no longer says the template's title ("Glowply Website"). It shows the signup store name once the store has applied it, otherwise the store's address (builder-patch 1.4.2).
- Signup asks for «اسم متجرك» (the name, which becomes the site title on the store's first login) and «عنوان متجرك» (the subdomain) separately (glowply-core 2.43.0, glowply-dashboard 1.118.1).
- Test import into the sandbox store, a store with no products, on 2026-11-20:
  - What survives the import: the `site_title` tokens, the category chips query, the header's name-or-logo switch, and the empty sale row and category tiles.
  - One problem it found: the first product row showed nothing. The empty-states tool points that row at a fallback block that holds the message in a nested block, and the import drops nested blocks.
  - The fix: «جاهز»'s first row now points straight at the message block. On re-import, visitors see «لسه بنجهّز منتجاتنا» and the owner sees «أضف أول منتج».
  - Rebuilding «جاهز» with `empty-states.php` would undo that fix until the shared tool is fixed; `layout.php` says so.
- Latin store names in the header are cut at their end on phones («Glowply We…»), not their start.

Basel's idea is one path in signup that gives the merchant a store needing no customisation at all: no photos to replace and no text to rewrite.

The AI demos are much easier to own than the old library. But each one still arrives with a hero photo, banners, category tiles and copy written for one store type. Each of those is a job the merchant must do before the store is theirs. Many merchants never do it, and their store keeps showing someone else's photos.

## The rule

Nothing on the page needs replacing. Everything a shopper sees is one of these:
- **The merchant's own data:** the store name, a logo if they upload one, their products and their delivery settings.
- **Wording that's true for every store.**

The merchant still adds products, because a store with nothing in it can't sell, and sets up delivery. Those are the path's only two steps.

## Content list

| Block | What it shows | Where it comes from |
| --- | --- | --- |
| Header logo | The logo. With no logo uploaded, the store name as text | `GlowplyElements\SiteLogo`, plus the store name (`site_title` dynamic data) beside it. With no logo uploaded the element shows Glowply's default logo, so «جاهز»'s CSS hides that and shows the name instead. Once a logo is uploaded, the logo shows and the name hides. This applies only to «جاهز»; other stores keep today's logo behaviour (owner's call, 2026-11-15) |
| Header links, search, cart | الرئيسية and المنتجات, the search box, the mini cart | Fixed. Pages every store has (BUILD-PROMPT rule 4) |
| Hero | «أهلاً بيك في» over the store name as the headline, one line, and a button to `/shop/` | The store name is Breakdance's `site_title` dynamic data, so it fills itself in on import and no store name is typed. The rest is fixed |
| Category chips | The merchant's categories, as text chips | Terms loop with `bd-hide-empty`. Hidden while the store has no categories |
| Products | The newest products, with «شوف الكل» | The merchant's products. Empty state from `tools/empty-states.php` |
| Sale row | Products on sale | Hidden for visitors while nothing is on sale |
| How to order | Three steps: اختار المنتج، ضيفه للسلة، أكّد طلبك | Fixed. True for every store |
| Footer | The store name, the page links, WhatsApp and social icons where they're set, one fixed line | The store name is dynamic data. The icons come from the merchant's site elements |

These blocks are left out:
- the announcement strip, brand story, banners and category photos;
- any other photo slot;
- trust lines that depend on the merchant's settings, such as returns or help on WhatsApp.

**Draft copy.** It's in Egyptian Arabic and addresses the shopper in the masculine singular, as most Egyptian stores do (decision 4).

| Slot | Draft |
| --- | --- |
| Hero eyebrow | أهلاً بيك في |
| Hero line | اختار اللي يعجبك واطلبه أونلاين في خطوات بسيطة. |
| Hero button | تسوّق دلوقتي |
| Products heading, link | منتجاتنا · شوف الكل |
| Sale heading | عليها خصم |
| How-to heading | تطلب إزاي؟ |
| How-to steps | اختار المنتج · ضيفه للسلة · أكّد طلبك |
| Footer line | شكراً إنك بتتسوق معانا. |
| Empty state, title | لسه بنجهّز منتجاتنا |
| Empty state, line | ارجع لنا تاني قريب. |

**The one exception to rule 9.** BUILD-PROMPT rule 9 says copy is written for one store type. «جاهز» is the exception: its copy is written for every store type. Check each line with one question: is it true for any store?

## Design brief

| Field | Answer |
| --- | --- |
| Design name (Arabic / English) | «جاهز» / Gahez (proposed, decision 5) |
| Subsite slug | gahez-store (proposed) |
| Store type | Any. The merchant chose not to pick a design |
| Categories it serves | All 21. It has no block that only some categories can fill |
| Who buys there | Shoppers who arrive from the store's Instagram, Facebook or WhatsApp link and already know the store |
| How they decide | They mostly know what they want: find the product, see the price, order. The page's job is to get them there fast |
| Feel | Clean, confident, quick |
| References | |
| Colours | Propose 4 palettes that suit any category (decision 2) |
| Font pair | Propose one from BUILD-PROMPT rule 2. Type carries this design, and the heading font must also show Latin store names well |
| Photos | None in the layout. Product photos are the merchant's. The library subsite gets 6 neutral demo products only so its preview isn't empty |
| How copy addresses the shopper | Masculine singular («اختار، اطلب») unless decided otherwise (decision 4) |
| Anything to avoid | Anything that reads as a form or an order page, filler copy, and any line that isn't true for every store |

| Dimension | Answer |
| --- | --- |
| 1. Elements | Header, a hero made only of type, category chips, one product grid, a sale row, a three-step "how to order" row, footer. No photo slots |
| 2. Order | Hero, chips, products, sale, how to order. Products start on the first phone screen |
| 3. Shape | One radius (12px proposed). 1:1 product cards, since any category can use them. Chips as pills. Filled buttons |
| 4. Composition | Text dominates. The store name is the largest thing on the page, start-aligned on a Surface band, with an Accent shape drawn in CSS for interest. Names and prices sit under the product photos. The how-to steps are three numbered cards |
| 5. Scale and density | 4 / 3 / 2 products per row. A big store name (proposed: about 56px on desktop, 34px on phones) that wraps cleanly. The hero is at most 40svh on phones. Tight sections, so products come early |

**Is it a different design?** Yes. It's the only design with no photos in its layout, and it differs from all 8 others in its elements and composition. The swap test has nothing to swap but colours and fonts.

## What it must survive

- **Any store name:** 3 to 40 or more characters, Arabic or Latin, one word or six. The hero headline wraps to two or three lines at most and never overflows at 390px.
- **No logo:** the header shows the store name as text, cut with an ellipsis when it's long (120px wide on phones, 260px on desktop). Any uploaded logo works too, drawn from the start edge.
- **Header alignment:** the logo or name and the cart line up with the page content's edges (the search bar on phones).
- **Any number of products:** none (visitors see the message, the owner gets the add-product button), 1, 3, or many. A sparse grid must still look deliberate.
- **Products without photos:** they show a clean Surface tile, not WooCommerce's grey placeholder.
- **No categories:** the chips are hidden. WooCommerce's default category (Uncategorized, غير مصنف) never shows as a chip.
- **Nothing on sale:** the sale row is hidden.
- **The basics:** every palette, 390px and right to left.

## The path

**Where it lives.** The first card in the template picker (`glowply-builder-patch/modules/onboarding/assets/picker.js`), above the designs. The picker is the step right after the account is created, so to the merchant this is still part of signup. There are two choices:
- «متجر جاهز على طول»: no design to pick and nothing to change. Add your products and start selling.
- The designs, as today.

A question on glowply.com/start-now/ would also work. But that page lives in another repo (glowply-core), and the answer would have to travel through provisioning to the new store. The picker is recommended (decision 1).

**What happens:**
1. The merchant picks «متجر جاهز». It imports like any other template: same import, same feed.
2. Store Setup runs only its first two steps, first product and delivery, and the bar reads «الخطوة ١ من ٢». Today's flow has 7 steps: product, delivery, then logo, colours, images, text and fonts, and sections.
3. The done screen offers the look steps (logo, colours) for later, without pushing them.

**Switching to a design later.** The merchant can pick a design from the picker at any time. Today a template import permanently deletes the store's home, cart, checkout, my-account and shop pages (THEMES-ROADMAP section 8). A «جاهز» store loses nothing by that, because none of those pages was edited, and its products, orders and delivery settings stay.
- Test this before launch.
- The roadmap's open question 2 (warn, block or allow) must allow it for «جاهز» stores (decision 6).

## Work outside template-guideline

This work goes in other repos, each with its own approval:
- **glowply-builder-patch, the onboarding picker:** the path card. The feed entry shows there instead of in the grid, through a flag on the entry or a category key the pills skip.
- **glowply-dashboard, Store Setup:** the two-step flow for this template, and its done screen.
- **glowply-main, provisioning:** check that the store name from signup becomes the site title, since the header, hero and footer depend on it. Optionally, copy the signup phone into the WhatsApp button.
- **template-guideline tools:**
  - `build-demo.js` needs every category to point at a photo. A theme with no photo slots works, using the demo's product photos.
  - `empty-states.php` puts its "newest products" fallback on the first row. «جاهز»'s first row already shows the newest products, so an owner with no products also sees the hint about the «مميز» star. Skip the fallback when the row already shows all products.

## Decisions for the owner and Basel

1. **Where the choice lives:** the picker's first card (recommended), or a question on /start-now/.
2. **Colours:** one default palette for everyone, one of 4 colours the merchant taps on the card, or a palette chosen by business type. One default is the smallest change, but every «جاهز» store looks alike until the merchant changes it.
3. **Logo:** skip it in this path, since the store name shows instead, or keep one optional logo step.
4. **Form of address** in the copy.
5. **The name:** is it «جاهز»?
6. **Switching later:** may a «جاهز» store import a design later without the page-loss warning?

## How we'll know it works

Compare «جاهز» with the designed path over the first few dozen signups:
- time from account to first product;
- the share who add a first product;
- the share with an order within 14 days;
- how many later switch to a design.

glowply.com already logs template choices.

## Build order, once approved

1. **Design** (built 2026-11-15 for review, see Status). Build «جاهز» as a theme on its own library subsite, with BUILD-PROMPT and this brief. Set the subsite's title to «اسم متجرك», so the preview reads naturally. Place the `site_title` tokens with `edit-post` after `html-to-page`, and check that they resolve on the library and after a test import. The owner reviews the design in full with Basel (OWNER-RULES rule 6).
2. **Test import** into a store, including a later switch to another design.
3. **Path.** The picker card and the short Store Setup flow.
4. **Measure.**
