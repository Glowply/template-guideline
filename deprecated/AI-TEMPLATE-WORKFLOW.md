> **Deprecated 2026-11-11.** Kept for the record only; see [README.md](README.md) for what replaced it.

# How Claude builds store templates through the Breakdance MCP

Draft, 2026-11-03. This is the working method: who does what, in which order, with which tools, and how we know a template is right. The rules a template must follow are in the three chapters ([Colours](colors/COLORS.md), [Base kit](base-kit/BASE-KIT.md), [Typography](typography/TYPOGRAPHY.md)). Why we are replacing the old library is in the [report](TEMPLATE-LIBRARY-REPORT.md). This draft doesn't repeat either; it links to them.

## The idea in short

- **Claude builds each template inside a real Breakdance site,** using the Breakdance MCP: the set of tools Breakdance gives AI agents to read and edit a site. It builds pages, headers and product templates in the builder, through tool calls instead of clicks. It does not generate a file that we import.
- **It builds to a written contract.** Every template uses the same colour, type and layout names (`--store-*`), so Store Setup can recolour and refont any template with no review per template.
- **You stay in control at two gates:** you approve the design before anything is built, and you sign off the finished design with its content packs before anything goes in the picker.
- **One design, one site.** Each design is built on its own `*.myglowply.com` site, which later serves as its demo and the source stores import from.

## Who does what

| | You (owner) | Claude | Glowply's tooling |
| --- | --- | --- | --- |
| Before | Pick the design shape and first business type; approve the prototype | Draws the prototype; writes the design's colour, type and layout files | Colour and type checkers on this computer |
| Site | Approve the pushes that put the tools on the site; set Arabic as default; create the test products; connect Claude | Proposes the pushes; checks the site is clean and Arabic | — |
| Build | Answer when Claude stops and asks | Writes the design's colours, fonts and spacing into the site, then builds every page and template | Seed tools, image tools, Glowply's rules loaded into every session |
| Check | Look over the browser pass if Claude has no browser | Reads back every change; runs the checks; the browser pass if it has a browser | Checkers, seed status |
| Packs | Upload the licensed photos; add each pack's sample products; sign off | Writes each pack's copy, picks its sections, places its photos | Image tools |
| Publish | Turn the site into a design set; add it to the template feed | — | — |

## What Claude works with

**Breakdance's own MCP tools** (stock, from Breakdance 3.0.1). The ones a template build uses:
- *Read the site:* `site-info`, `get-breakpoints`, `get-element-slugs`, `get-element-schemas`, `get-css-variables`, `get-css-selectors`, `search-posts`, `get-post-tree`, `get-media-sizes`.
- *Build:* `create-post`, `create-template` and `set-template-conditions` (header, footer, product, shop and 404 templates), `set-home-page`, `html-to-page` (turns HTML and CSS into builder elements), `edit-post` (inserts and changes single elements), `insert-stylesheet`, `set-element-conditions`.
- *Check:* `preview-post` and `preview-element` (show how something renders), `get-post-css-files`.

**Glowply's tools** (glowply-builder-patch, built locally, not shipped yet):
- `glowply/seed-template-colors`, `glowply/seed-template-type`, `glowply/seed-template-layout`: write the design's colours, fonts and spacing into the site with fixed names, so stores can change them later.
- `glowply/template-seed-status`: read-only; says what is loaded and lists problems in plain words.
- `glowply/import-image` and `glowply/placeholder-image`: put a photo from a public https link, or a grey placeholder of the right size, into the media library. Breakdance's MCP can't upload images; without these, every image would load from another site.
- **Glowply's rules, loaded automatically.** When the MCP is on, builder-patch adds Glowply's rules to the instructions Breakdance gives every agent ([guide.md](../app/public/wp-content/plugins/glowply-builder-patch/modules/mcp-guide/guide.md)). They override Breakdance's own design advice (hex colours, Latin fonts, left/right layouts), which would break Store Setup and right-to-left pages.

**On this computer:** the colour checker (`check-colors.mjs`) and the type checker and lint (`check-type.mjs`). The MCP can't read local files, so build sessions run in Claude Code on this computer, opened in the glowply-customer folder. Claude runs the checkers here and passes their output to the seed tools.

**Never used:**
- `set-settings`: a template import doesn't carry site settings.
- The design library tools and Breakdance's design-system setup: they overwrite the design's colours and fonts.
- `insert-css-variables`, `delete-css-variables` and `set-element-variable-overrides` on store names.
- `set-woocommerce-template` and `delete-woocommerce-template`: a template import doesn't carry WooCommerce file overrides.
- Any tool that gives shell, PHP or file access: the Universal Abilities add-on, and Agent Connector's own shell tools. Agent Connector is only the connection.

## The process

### 1. Brief (you)

Pick which of the four design shapes this is (report section 3), the first business type, and any references or things to avoid. A few lines is enough.

Claude proposes the template id, a short Latin name such as `naseej`. It names the design's folder, its site (`naseej.myglowply.com`) and everything Claude loads into it.

### 2. Prototype (Claude, before the builder)

Claude draws the design as plain HTML and CSS: home page, shop, product page, header, footer and the 404 page, at phone and desktop width, in Arabic, already written with the `--store-*` names and placeholder images.

The product card, the buy box, the cart drawer, cart and checkout are drawn by Glowply's shared stylesheet. They look the same in every design apart from colours, fonts, corner radius and card shape. The prototype shows them that way, so what you approve can be built.

Alongside it, the design's three files:
- **colours:** 3–4 palettes from the four merchant inputs (brand, button, accent, background); the colour checker must pass every palette;
- **type:** a font pair from the 12-font catalog; the type checker must pass;
- **layout:** card shape (square, or 4:5 for fashion), photo shape, section spacing and corner radius.

They live in `template-guideline/templates/<template-id>/` (`colors.json`, `type.json`, `layout.json`), so any step can be re-run.

Claude sends you a private link to the prototype that opens on your computer and your phone. You reply in the same session with changes, and Claude revises until you approve. Iterating here is cheap; changing the built site later is slow.

**Gate 1: you approve the prototype.** Nothing is built before this.

### 3. Prepare the site (you, once per design)

1. **Clone a new site** named after the template id (for example `naseej.myglowply.com`) from the base clone, the ready-made site new stores are copied from.
2. **Put Breakdance 3.0.1 and glowply-builder-patch on it.** Today they exist only on this computer. Claude proposes the exact pushes: which repos and branches, and how only this site gets them while customer stores stay on 2.6. You approve each one.
3. **Switch the MCP on:** add `define('GLOWPLY_ALLOW_AGENTS', true);` to the site's `wp-config.php`. Without it, builder-patch keeps the MCP off. Never on the base clone, so customer stores don't inherit it.
4. **Arabic first:**
   - In Glowply Translate, make Arabic the default language and keep English as the second language, at `/en/`.
   - WordPress's own Arabic language files must be installed, or pages won't switch to right to left.
   - No MCP tool can do this.
5. **Elements Manager:** leave every element switched on. The MCP can't see or insert an element that is switched off.
6. **Test products:** create them in wp-admin › Products. Claude needs them to preview the shop and product pages while it builds, and the MCP can't create products. They stay on this site only. You need:
   - a product with sizes or colours, a photo for each option, and one combination sold out;
   - a simple product on sale;
   - a simple product with no gallery;
   - one with no reviews;
   - one with low stock, and one sold out.
7. **Connect Claude:**
   - Go to Breakdance › Settings › Agents & MCP and install Agent Connector.
   - Tick "Allow agents to access this site over MCP", leave "Design Library Tools" off, and save.
   - Connect the site to Claude Code on this computer from the same tab.

   Agent Connector's latest release needed WordPress 7.0 when tested on 2026-11-01; the sandbox runs 7.0.2. If it won't install or activate, Claude can't connect, so treat that as blocking.

Claude then checks the site: Arabic at `/` and English at `/en/`, and nothing left over from the clone. It lists anything that isn't part of this design and asks before removing it, because deletes are permanent.

### 4. Load the design's colours, fonts and spacing (Claude)

Claude runs the three seed tools in order:
1. colours, with the seed file the colour checker makes from `colors.json`;
2. type, with the seed file the type checker makes from `type.json`;
3. layout, with its four values.

The colours first go in as a test run that changes nothing, and Claude compares the result with the local file before writing. Then it checks that every `--store-*` value and the five section looks exist with the right names, and that the seed status reports no problems. If anything is missing, it stops.

On the first design only, Claude also tests the two recipe steps no one has run live yet (see Known MCP limits), before building anything else.

### 5. Build (Claude)

In this order, because later parts reuse earlier ones:
1. Header and footer
2. Shop template
3. Product template
4. Home page
5. Cart and checkout, on WooCommerce's own pages
6. 404 template

**Templates and pages are built differently:**
- **Templates** (header, footer, shop, product, 404) get no Sections. Claude sends each one with `html-to-page` straight into the template, and every top-level element it sends carries exactly one of the five section looks. A header is one top-level element; a row inside it, such as a dark brand row, may carry its own look.
- **Pages** (home, cart, checkout) are made of Sections, so the merchant can hide any of them later. Claude inserts each empty Section with `edit-post`, gives it one of the five section looks (default, alternate, brand, highlight, on a photo), then fills it.

**For every part, the same steps:**
1. Write the HTML and CSS, then run the type lint and the no-colour-literal check on it locally. Both must pass.
2. Send it with `html-to-page`.
3. Read the warnings, then read back the structure and how it renders (`get-post-tree`, `preview-post`). Fix with `edit-post`.
4. Insert what HTML can't express with `edit-post`: Glowply's logo and social elements, the mini cart's settings, the cart and checkout elements.
5. Replace every image with a placeholder from the media library (step 6), and make the hero image load first.
6. Overwrite every default an inserted element brings (sample quotes, English labels).

**Claude stops and asks you** when an input is missing, a check fails, something would be deleted, or the rules need a Glowply piece that isn't built yet. In that last case it leaves the slot empty and notes it in the build log; it never imitates the missing piece in HTML.

### 6. Images

During the build, every image is a grey placeholder at the slot's exact size (`glowply/placeholder-image`).

For each content pack, Claude lists the photo slots: the size of each and what it should show. You pick the licensed photos, then either upload them to the site's media library in wp-admin or give Claude a public https link to each file. Claude puts each one in its slot with Arabic alt text.

Photos must be licensed for use in customer stores: never AI-generated, watermarked or from another brand.

### 7. Check (Claude)

**Around every `html-to-page` and `insert-stylesheet` call:** the type lint and the no-colour-literal check before; the warnings, the structure and the preview after (step 5).

**When the design is built, a browser pass:** Arabic and English, at phone width (390px) and on desktop, as a shopper and as the store owner. It covers:
- the test products from step 3;
- the empty cart, a checkout error and the order-received page;
- the 404 page, and search with and without results.

The preview tool runs no JavaScript and has no cart, so this pass needs a real browser. If Claude has none in that session, it hands you the checklist.

### 8. Content packs

A design is shown in 6 business types. For each one:
- Claude writes the Egyptian-Arabic copy, picks which home sections show, and places that pack's photos (step 6).
- Each pack's sample products live only on the demo site, so the picker preview looks full. The MCP can't create products, so you add them in wp-admin from a list Claude writes (names, prices, which photo).

**Not decided yet:** how a pack is stored, how one demo site shows six packs' different products, and how a pack reaches a store. That is Phase 2 work, needed before the pilot's two packs (report section 3).

**Gate 2: you sign off the design with each content pack** (copy, sections and photos). Nothing goes in the picker before this.

### 9. Publish (you)

1. Turn the site into a design set: Breakdance › Settings › Design Library › "Turn This Website Into a Design Set". Claude can't, because `set-settings` is off-limits.
2. Add the design and its packs to the template feed.

## How a build session runs (proposed)

**One design takes several Claude sessions.** A session's memory fills up long before a whole store is built. Proposed split:
1. prototype and the three files;
2. site check and loading the colours, fonts and spacing (on the first design, also the two untested recipe steps);
3. header and footer;
4. shop and product templates;
5. home page;
6. cart, checkout, 404 and the checks;
7. one content pack per session: copy, home sections and photos.

**Each session ends with a build log** in `template-guideline/templates/<template-id>/BUILD-LOG.md`: what is built (with post and element ids), what is left, and every open question. The next session starts by reading the log and the site's structure, so nothing depends on memory.

**Starting a session:** you open Claude Code in the glowply-customer folder and paste a short prompt naming the template id, the site and the session. Glowply's rules already load from the MCP, so the prompt doesn't repeat them. For example:

> Run session 4 (shop and product templates) of template `naseej` on naseej.myglowply.com. Read `template-guideline/templates/naseej/BUILD-LOG.md` first, and stop and ask me before deleting anything.

## Known MCP limits and how we work around them

| Limit | Workaround |
| --- | --- |
| html-to-page never builds a Section, so the merchant couldn't hide it | on pages, Claude inserts each Section with `edit-post` first, then fills it |
| No HTML shortcut for cart, checkout or Glowply elements | `edit-post` recipes |
| Images only load from their original web address | Glowply's image tools put them in the media library |
| Every image is set to load lazily | Claude switches the hero image to load first |
| Inserted elements come with Breakdance's sample content | Claude overwrites every default |
| `inset-inline-*` is rewritten to left/right, which breaks right to left | Claude uses flex and grid order and other logical properties instead |
| The preview runs no JavaScript and shows no cart | a real-browser pass at the end |
| No tool creates products or changes the default language | you do these once per site (step 3) |
| Breakdance's own guides advise hex colours, Latin fonts and global styles | Glowply's rules override them in every session |
| Two recipe steps are untested live: putting a section look on a Section, and whether direction rules survive the import | tested on the first design, before building anything else (step 4) |

## Before the first template can be built

**Blocking:**
1. **Ship glowply-builder-patch** with the tools above. It is built and tested locally, but has no repo yet. You create `Glowply/glowply-builder-patch`; then it can go on the authoring site.
2. **Breakdance 3.0.1 on the authoring site.** The 3.0.1 port exists only on unpushed local branches (step 3.2).
3. **The site prepared** as in step 3.

**Not blocking the first build, but needed before a template is finished:**
- the photo licence (placeholders until then);
- the Glowply elements a template needs that aren't built yet: announcement bar, contact details, payment badges, phone bottom bar, sticky buy bar;
- the display conditions that hide empty rows ("has products", "a product has sold");
- the slim checkout header, policy links and the product tabs filter;
- the template linter, which checks the built site against the colour and type rules;
- how content packs reach a store (step 8);
- for the pilot's test import:
  - the import changes: the template site serving its colour file, and the store taking its fonts and setting Arabic;
  - Store Setup's new Colours and Text & fonts paths;
  - a test store that also runs 3.0.1 and glowply-builder-patch, because production's 2.6 fork never imports new-format templates (report sections 6–7).

Until each piece exists, Claude leaves its slot empty and lists it in the build log. The report's section 6 has the full list.

## The pilot

**One fashion design with two content packs,** on its own site, run end to end: brief, prototype, build, packs, then import into a test store through onboarding and Store Setup.

What we learn from it:
- how long a design takes, and how long a pack takes;
- how often Claude had to stop and ask, and why;
- which recipe steps failed or were missing.

This draft is then updated before the other three designs.

## Open questions for you

1. **Between sessions:** proposed, you start each session with the prompt above after a glance at the last build log. Or would you rather Claude start the next one straight away, and look only at the two gates?
2. **The browser pass:** should Claude get a browser on the authoring sites, so it does the pass itself, or do you do it from its checklist?
3. **Where the design files and build logs live:**
   - Today they sit in `template-guideline/` on this computer.
   - The report (Phase 1) and the rules Claude reads every session say the folder moves into glowply-dashboard.
   - Proposed instead: a private repo, because anything in glowply-dashboard ships inside every store's plugin folder.
   - Your answer updates the report and those rules too.
