# Template Guideline Report

Exported from the living doc on 2026-11-11: https://claude.ai/artifact/CQzDiA4B8KZt6hG7cugYTi. Edit the doc, then refresh this file so the two match.

## Summary

Glowply is replacing its old design library with a new set of store templates that Claude builds through the Breakdance MCP. All 8 designs and all 22 Phase 1 demos exist, at least one for each of the 21 store categories (2026-11-13). All 22 are live in the picker; the owner signed off the last 9 on 2026-11-13.

The `template-guideline` folder holds everything behind this. It has its own repo, [Glowply/template-guideline](https://github.com/Glowply/template-guideline). It carries two tracks:

- **Ship-now** (`ship-now/`): what we build with today. It uses Breakdance's existing palette slots and today's Store Setup, so it needs no new platform code. Where it disagrees with the chapters, ship-now wins.
- **The full system** (the chapters in `colors/`, `typography/` and `base-kit/`): a fuller colour, type and feature contract for later. It is mostly designed and partly built locally, but none of it is shipped.

A scope review on 2026-11-08 found the full system overbuilt for a small team. The direction since then: ship designs on the simple path, cut or defer the extras, and write only the short practical rules that are still missing.

## Why we are rebuilding

The old library and the first unguided MCP build both break the tools merchants rely on.

**The old library (glowplylibrary.com):**

- 30 complete-site templates, 20 of them fashion.
- English source text translated to Arabic, so stores render left to right by default.
- Each template has its own colour setup, so Store Setup has to guess which colour does which job. Every template needed a manual palette review.
  - Images are never copied into stores. Every existing store still loads its photos from glowplylibrary.com, so the old subsites must stay online even after they leave the picker.

**The first MCP build, «Naseej» (2026-10-31 audit):**

- Colours were free-form Variables, so Store Setup could reach only 4 of them.
- The logo was typed text, not the SiteLogo element, so uploading a logo changed nothing.
- Sections were Containers, so the "hide sections" step found 0 of them.
- Hotlinked images, category loops with another site's ids, dark headings on dark bands.
- It also leaked into the live picker as "test template 3".

The lesson: building with the MCP works, but only inside a written contract that matches Store Setup, the content editor and the checkout. The guideline is that contract.

**The competitor (EasyOrders, reviewed 2026-11-01 and 2026-11-10):** 18 layouts × 144 demos in 21 categories. They win on breadth and lose on care: all demos are English with Latin fonts, and they show fake timers, identical fake reviews, copy borrowed from other store types, AI images with watermarks, and payment logos on cash-on-delivery stores. Our edge is native Arabic right to left and honest, consistent content.

## Our thinking: the principles and main decisions

**Principles**

1. **A template system, not a pile of templates.** Every design follows the same contract, so Store Setup, the content editor and checkout work on all of them with no per-template review.
2. **Names are fixed, values are not.** Each colour and font has a fixed name with one job. Each template brings its own values and its own palettes.
3. **Merchants get a few controls, not a colour per element.** Pick a palette or change a few main colours; everything else follows. Section looks are fixed by the template (the section-look switch is parked).
4. **Arabic right to left first.** Storefronts default to Arabic at `/`, English optional at `/en/` (decided 2026-11-01). Copy is Egyptian Arabic, written for the store type.
5. **Honest content.** No invented reviews, timers, visitor counts, discounts, delivery promises or payment logos. One badge style, one price format.
6. **Small scale, not enterprise** (your call, 2026-11-08). The smallest version that is correct; polish, tooling and machinery wait until a real store needs them.
7. **Templates differ in look, never in behaviour.** Cart, checkout, account and the buy box behave the same on every design.

**Main decisions**

| Area | Decision | Date |
| --- | --- | --- |
| Storefront language | Arabic RTL default; set by hand on pilot stores for now | 2026-11-01 |
| Library site language | The library subsites keep the English site language, so the builder canvas is left to right and its alignment buttons do what they say. WooCommerce's own text is English in previews and Arabic on stores. They ran in Arabic from 2026-11-20 and were switched back | 2026-11-22 |
| Colours (ship-now) | Five labelled palette colours (Text, Button, Footer, Accent, Surface) plus the page background; alternatives stored as numbered palette sets | 2026-11-08 |
| Per-template palettes | Store Setup shows the template's own palettes instead of the 8 shared ones; shipped in glowply-dashboard 1.113.0 | 2026-11-08 |
| Fonts | 6 approved Arabic pairs; fonts stay on Breakdance's Google link | 2026-11-01 |
| Photos | Licensed stock first (Pixabay through its API; Pexels too). AI images from Nano Banana 2.1 on fal.ai only when stock has nothing that fits a slot. No visible brands, brand look-alikes or text; rules in ship-now/PHOTOS.md and OWNER-RULES.txt rule 3 | 2026-11-02, 2026-11-08, 2026-11-12 |
| Structure | Every home section is a root Section, so merchants can hide it | 2026-11-08 |
| Theme × demo model | A design is built once; demos re-fill it per category with photos, copy and palettes only | 2026-11-10 |
| Library content | Categories and their weights come from EasyOrders' catalogue; nothing carried over from the old library | 2026-11-10 |
| Dark templates | On hold; light templates only at launch | 2026-11-01 |

Many decisions dated 2026-11-02 in the chapters were Claude's calls after you asked to settle everything. They are reversible and haven't all been reviewed by you.

## What each file is for

Read the top-level files first, then `ship-now/`, which is what building uses today. The chapters are the later plan and reference.

**Top level: strategy and tracking**

| File | What it is for | Status |
| --- | --- | --- |
| `TEMPLATE-GUIDELINE-REPORT.md` | This report: what the guideline is, our thinking, every file, where we're heading. Exported from the living doc; refreshed whenever the doc or the folder changes | Current (2026-11-11) |
| `OWNER-RULES.txt` | The owner's standing rules for every build: push only when told (the automatic builder pushes by itself); feed entry and thumbnail are automatic; stock photos first, fal.ai only when stock has nothing that fits; never delete a template; every library site is live; nothing is activated without sign-off, except what the automatic builder made and checked; every theme is judged on a real store; the block list (no smoking, underwear or lingerie templates); build to the number on the Store categories page and stop there; every design in a category has its own layout | Current (2026-12-31). Six categories still repeat a layout: perfumes (4 on Abeer), fashion (2 on Lamaa), gifts (2 on Nesma), toys (2 on Shattour), food (2 on Forn), tools (2 on Souq). Seven replacements on other layouts are built and wait, switched off, for the owner |
| `THEMES-ROADMAP.txt` | The library plan: why the old library goes, 21 categories from EasyOrders, 8 designs, 22 Phase 1 and 41 Phase 2 demos, the switch-over, risks, open questions | Current (2026-11-10, updated 2026-11-11) |
| `TO-GO-OVER.txt` | The parking lot: urgent live-site fixes, cuts to approve, missing pieces to write, text to fix, items for later | Current (2026-11-08, updated since) |
| `ZERO-EFFORT-PATH.md` | Proposal for Basel's zero-effort signup path: «جاهز», a design with nothing to replace (no photo slots, copy true for every store, the store name filled in by dynamic data), what it must survive, the picker card and a two-step Store Setup flow, the work in other repos, six decisions, and how to measure it | Proposal (2026-11-15), for review. The design is built on the library (gahez-store, blog 119), inactive |
| `deprecated/` | The old strategy report (`TEMPLATE-LIBRARY-REPORT.md`) and working method (`AI-TEMPLATE-WORKFLOW.md`), both written for the full system. Its README says what replaced each file and where their still-valid points went. | Archived 2026-11-11; don't build from it |

**`ship-now/`: what we build with today**

| File | What it is for |
| --- | --- |
| `AUTO-BUILD.md` | What the daily scheduled task does by itself: builds the templates the Store categories page asks for, checks them, switches them on and pushes. Its tools are `next-templates.js` (what to build), `find-photos.py`, `build-demo.js run` and `page-check.js` |
| `SHIP-NOW.md` | The rules and why each exists, a short version of the build steps on a library subsite, the done checklist (Store Setup checks run on a test store after import), and the proofs from 2026-11-08 |
| `BRIEF.md` | The form you fill in per design: 13 fields (name, store type, the categories it serves, buyers, how they decide, feel, references, colours, fonts, photos, form of address, things to avoid), the five structure dimensions (elements, order, shape, composition, scale and density), a check that the design really differs from the existing ones, and a check that a new demo's category fits its design, with Nesma as the example |
| `BUILD-PROMPT.md` | The instruction sheet for the building session: steps, 9 rules, the default home page, layout defaults, the self-check list and the report format |
| `PHOTOS.md` | How to choose photos for a theme or demo: sources and licences, what to pick, images to avoid, sizes per slot, Arabic alt text, and a five-point check |
| `global-settings.json` | The colour and font settings every template starts from; only its hex values change |
| `themes/README.md` | How themes and demos work, the build-demo commands, the empty-states step and the rules for demo files |
| `themes/nesma/` | «نسمة»: `layout.php` (pages with `{{placeholder}}` text), `theme.json` (fonts, text and photo slots, empty-state settings) and `demos/beauty.json` |
| `themes/lamaa/` | «لمعة»: the same, with `demos/jewelry.json` |
| `tools/build-demo.js` | Checks a demo file and prints the commands that create the subsite, load data and layout, add empty states, check the export and add it to the feed (deactivated). Looks up Pixabay photo links on this computer, where the API key stays |
| `tools/demo-data.php` | Loads settings, colours, fonts, photos (Pixabay, Pexels or AI files from fal.ai), EGP, 3 categories and 6 products on a subsite |
| `tools/empty-states.php` | Makes the home page work with no products: visitors get a message and the owner an add-product button, a featured first row falls back to the newest products, empty rows hide for visitors, and the owner sees how to fill them. Every block is referenced from the home page, so it survives a store import |
| `tools/empty-states-direct.php` | One-off, 2026-11-20: brought the 22 live demos to the same state as `empty-states.php`, in place (nothing deleted) |
| `tools/run-ability.js` | Turns one Breakdance ability call into a WP-CLI command for a library subsite |

**`colors/`: chapter 1, the full colour system (later)**

| File | What it is for |
| --- | --- |
| `COLORS.md` | 4 merchant inputs (brand, button, accent, background) derive 26 `--store-*` tokens; 5 section looks; delivery, Store Setup and Breakdance wiring; what's built and not |
| `glowply-colors.json` | The source of truth: token names, jobs, rules, section looks, checks, wiring |
| `colors-engine.js` | The one implementation of the rules, used in node and the browser |
| `check-colors.mjs` | Checks every palette × section look for contrast and format; writes CSS and a preview page into `out/` |
| `template-colors.example.json`, `fixtures/` | One template's colour file (Naseej) and test palettes |

**`typography/`: chapter 3, the full font system (later)**

| File | What it is for |
| --- | --- |
| `TYPOGRAPHY.md` | Two font roles, a 12-font catalog, per-font size factors and line-height minimums, 18 type Variables |
| `glowply-type.json`, `type-engine.js`, `check-type.mjs` | The catalog, the rules and the checker |
| `template-type.example.json` | One template's type file |
| `tools/` | Font measuring tools and the type sheet for native readers. The measuring is done. |

**`base-kit/`: chapter 2, shared store features**

| File | What it is for |
| --- | --- |
| `BASE-KIT.md` | Every shared piece (header, product card, product page, cart, checkout, policies), rules, honesty rules, platform bugs found, and 52 backlog items |

There is no README yet; this report can serve as one until it's written.

## Two tracks: ship-now today, the full system later

We build with ship-now now because it works with code that is already on stores. The full system stays as the plan for when its limits start to hurt.

|  | Ship-now (today) | Full system (later) |
| --- | --- | --- |
| Colours | 5 labelled Breakdance palette colours + page background; alternatives as numbered palette sets | 4 merchant inputs derive 26 `--store-*` tokens; 5 section looks with automatic contrast |
| Custom colours | Text on Footer and Button fills is always white, so a light pick loses contrast | Text colours chosen automatically; contrast always passes |
| Fonts | 6 pairs; switching doesn't re-tune sizes | Per-font size factors and line-height minimums keep sizes even |
| Delivery | Normal Breakdance import from the library subsite | Colour and type files fetched at import (a planned reversal would ship them inside glowply-dashboard instead) |
| New platform code | None beyond glowply-dashboard 1.113.0 (template palettes) | Store Setup's new path, import steps, storefront stylesheet, linter and more |
| Status | Two designs built; proved end to end on 2026-11-08 | Mostly designed; parts built locally; nothing shipped |

**How a design is built today:**

1. You fill in `BRIEF.md`.
2. A Claude session follows `BUILD-PROMPT.md`: it creates a library subsite, triggers Breakdance's setup, sends the settings and colours, imports Pixabay photos, loads demo products, then builds header, footer, home, product, shop, cart, checkout and account pages.
3. It runs the self-check: the export returns colours and classes, every section is hideable, no hand-typed colours or fonts, no fake or English content, 390px checked, every alternative palette checked.
4. It reports, and the demo goes into the picker feed deactivated.
5. You review: the full design for a new theme; photos and copy only for a new demo.

**Moving later:** each ship-now template will need converting from palette colours to `--store-*` tokens, by a converter or a rebuild. That's an open item in `TO-GO-OVER.txt`.

## Where we are heading

The target is 22 demos across 21 categories, built from 8 designs, before the old library is switched off. After that, 41 demos, then more only where merchants' picks show demand.

The full plan, with what's left and in what order, is in the [Template Library Expansion Plan](https://claude.ai/artifact/XzeJe5F88pYnibebrytpB8). As of 2026-11-13, all 22 Phase 1 demos are built and live in the picker, and the old library is inactive. As of 2026-11-20, all 41 Phase 1 and Phase 2 demos are built (Phase 2: blogs 120-138, 16 of them active in the picker, 3 waiting for sign-off).

**Phases** (from `THEMES-ROADMAP.txt`):

1. **Phase 1, 22 demos:** every EasyOrders category gets one demo, fashion gets two. This is the condition for the switch-over.
2. **Phase 2, 41 demos:** each category grows to about a quarter of EasyOrders' depth.
3. **Phase 3:** deeper only where the picker shows demand.

**The 8 designs** (each must differ in structure, not just colour):

| Design | Feel | Signature | Phase 1 demos | Status |
| --- | --- | --- | --- | --- |
| «نسمة» Nesma | soft, airy | split hero, photo category tiles, 3:4 cards, brand story | 3 | Done: fashion (blog 97), beauty (100), handmade (101) |
| «لمعة» Lamaa | luxe, editorial, deep tones | full-bleed dark hero, centred logo, collection rows, 4:5 cards | 3 | Done: perfume (98), jewelry (99), watches (102) |
| «شارع» Shareh | bold, big type | oversized headline on Accent, category chips, 1:1 cards | 3 | Done: casual (105), automotive (111), shoes (117) |
| «سوق» Souq | catalogue first | category menu, wide search, banners, dense grids | 5 | Done: general (103), electronics (109), tools (110), books (113), kitchen (118) |
| «بيت» Beit | roomy, lifestyle | "shop by room" tiles, 4:3 cards, materials-and-care block | 2 | Done: furniture (108), garden (116) |
| «طاقة» Taqa | energetic, sporty | product hero with benefits, "by goal" tiles, FAQ | 2 | Done: supplements (106), gaming (112) |
| «شطّور» Shattour | playful, rounded | rounded cards, CSS accent shapes, "by age" tiles | 3 | Done: baby (107), toys (114), pets (115) |
| «فرن» Forn | food | big food hero, menu-style categories, occasion block | 1 | Done: bakery (104) |

**Order of work:** finish «لمعة», then each remaining design with its first demo, then the rest of the Phase 1 demos, then the switch-over, then Phase 2. A design is about one long session plus your review. A demo is mostly photo hunting and copy, and demos can run in parallel sessions.

**Switch-over:** new demos go into the feed deactivated as they pass checks. When Phase 1 is complete, one call deactivates the 28 old templates (plus supa, samba and elements) and another activates the 22 new ones. Reversing the two calls undoes it. Old subsites are deactivated, never deleted, because live stores still load their photos from them. On 2026-12-31 the owner had the 30 old entries deleted from the Glowply Websites list; their subsites stay online. The list as it was is saved on the library main site in the `gwm_backup_20261231_before_delete_old` option.

**Left out for now:** dark designs, food ordering features (delivery areas, time slots, minimum order), digital code delivery, and EasyOrders' dropshipping extras.

## Status, blockers and open questions

The build path works and two designs exist. What stands between us and the switch-over is mostly platform fixes and a few product calls, not more guideline writing.

**Done**

- Ship-now path proved end to end, library subsite to a real store (2026-11-08).
- Template palettes in Store Setup: glowply-dashboard 1.113.0.
- Feed tools in glowply-websites-manager 1.10.0: list, add and activate entries (2026-11-10).
- Breakdance 3.0.1.2 on main and deployed (2026-11-08); the glowply-builder-patch repo exists.
- «نسمة» built; «لمعة» split into theme and demo files, with perfume and jewelry demos.
- Empty states survive a store import (2026-11-20). On a store with no products, the first product row showed its heading over an empty row: no message for visitors, no add-product button for the owner. Cause: the row pointed at a fallback block, which pointed at the older message block. A store imports Global Blocks newest first and remaps only ids it has already imported, so that inner reference kept the library's id. Now every block is referenced from the home page, and the fallback block carries its own copy of the message. All 22 live demos were fixed in place.
- No template brings sample products into a store any more (decided 2026-11-20): every new store starts empty and shows the empty states. glowply-dashboard 1.120.0 (e4edfdb), on the fleet since 2026-11-20 with 1.120.1.

**Must fix before the switch-over** (from `THEMES-ROADMAP.txt` and `TO-GO-OVER.txt`)

- [ ] Update glowply-elements on the library (Social Icons is missing; logo placeholder size).
- [ ] Clear a saved font choice when a different template is imported (seen on a test store 2026-11-10).
- [ ] Decide what happens when a live store imports a new template: today its home, cart, checkout, account and shop pages are permanently deleted.
- [ ] Current library templates leave stores with no My account page.
- [x] Picker categories: the 21 categories, in Arabic, so merchants can filter. Done 2026-11-20 in glowply-builder-patch 1.4.3. Every category is labelled in the signup form's wording and order, in a card under «اختار نوع نشاطك». The generic "ecommerce" pill is gone, and lamaa-watches and souq-general are re-tagged watches and general.
- [ ] One thumbnail recipe for every entry.
- [ ] Remove "test template 3" from the live feed.
- [ ] Block public access to the onboarding log.
- [ ] Ship the platform bug fixes: gallery order, Purchase pixel on unpaid orders, Arabic digits in phone fields, overlapping floating buttons.
- [ ] Show prices with «ج.م», not "EGP". Stores still printed "EGP" on 2026-11-26 (sadasdtest, glowply-dashboard 1.133.4): BASE-KIT decision 21's storefront filter isn't shipped.
- [ ] Store speed floor (measured 2026-11-26, slow 4G). Every page waits 0.9–1.6 s for the server with no page cache, and jQuery plus the translate, analytics and order-attribution scripts block rendering. A plain product page already lands at 2.4–2.8 s LCP, so no template can meet a 2.5 s budget alone. The fix is a page cache, or deferring those scripts store-wide. Details in `TO-GO-OVER.txt` and custom-sites `BUILD-NOTES.md`.

**Writing still missing** (all short): a README, homepage section menu, layout numbers, copy voice, icon/motion/SEO/accessibility basics, a content pack format, and a template update policy. Plus the small fixes to `BRIEF.md` and `BUILD-PROMPT.md`: use the brief's form of address, product-page delivery and cash-on-delivery info, empty states for category tiles, and the social-icons conflict.

**Cuts waiting for your approval:** the slim-down list in `TO-GO-OVER.txt` section 2 (bottom nav, free-delivery bar, "Order now" mode, hidden review sections, and similar).

**Open questions for you**

1. Switch when all 22 Phase 1 demos are in, or as soon as there are enough to cover current signups?
2. A live store importing a new template loses its pages: warn, block or allow?
3. Sample products: decided 2026-11-20, start stores empty. No template brings products, and the "Load sample products" button brings none either.
4. Copy template images into stores on import: now, or after the switch?
5. Keep the sections library and glowply-academy in the picker?
6. Delivery of colour and type files for the full system: keep fetching from the template site, or ship them in glowply-dashboard?

**Next steps I suggest:** fix the import page-loss and font-reset problems, then build «شارع» as the third design, while demos of existing designs run in parallel.
