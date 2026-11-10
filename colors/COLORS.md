# Colours

Template guideline, chapter 1. **Draft 0.2, 2026-11-01; revised 2026-11-02.** Nothing in production reads these files yet. The pieces this design depends on that aren't built or shipped yet are listed under "Not built yet". When building starts, this folder moves into glowply-dashboard as `template-guideline/colors/` (see "Where the code lives"). Chapter 2 ([Base kit](../base-kit/BASE-KIT.md)) and chapter 3 ([Typography](../typography/TYPOGRAPHY.md)) build on this one.

The 2026-11-02 revision records that day's decisions and takes in chapter 2's "Effects on chapter 1" and chapter 3's "Effects on other chapters". A second pass the same day records what was built locally that day (the setup tool, the storefront stylesheet and the MCP guide section; none is shipped) and the day's last colour decisions.

| File | What it is |
| --- | --- |
| `glowply-colors.json` | The single source of truth: colour names, their jobs, the rules that derive them, section schemes, checks, and how they plug into Breakdance. |
| `template-colors.example.json` | What one template ships: its own palettes and up to 4 extra colours. |
| `colors-engine.js` | The one implementation of the rules. A plain script that runs in node and in the browser, so the checker, the import and Store Setup all use the same code. |
| `check-colors.mjs` | The checker. Runs the engine for every palette and scheme, checks contrast and the file format, writes the CSS and a preview page. With `--seed`, it writes the setup tool's input: what the tool stores, plus the scheme class names and global-settings links it writes. |
| `fixtures/current-store-setup-palettes.json` | Today's 8 Store Setup palettes, run through the new rules. |
| `fixtures/dark-tone-test.json` | Three dark palettes, which keep dark support tested while dark templates are on hold. |
| `fixtures/stress-test.json` | Ten colours that broke the first draft in review (mid-tones, saturated buttons, pastel and pure black/white). |

```bash
node template-guideline/colors/check-colors.mjs template-guideline/colors/template-colors.example.json
```

It prints pass/warn/fail per palette and writes two files:
- `out/preview.html`: every palette × every scheme, in Arabic
- `out/<template>.css`: the CSS a store with that palette gets

## The model

1. A **palette** supplies 4 **inputs**: brand, button, accent, background.
2. **Rules** derive 26 **tokens** from them (`--store-bg`, `--store-text`, `--store-on-button`, ...). Contrast is built into the rules, so text and labels are always readable.
3. Each section picks one **scheme** (default, alternate, brand, highlight, on-a-photo). The scheme re-derives the tokens for that section only.
4. Templates use **only tokens**. They never contain a colour value.

Names are fixed; values are not. Every template ships its own palettes. The merchant picks one of them, or changes the inputs, and everything recolours with nothing to review.

The prefix is `--store-`, not `--gp-`. `--gp-bg`, `--gp-text`, `--gp-accent`, `--gp-border` and others are already Glowply's admin and builder-chrome colours, and in the builder they would shadow the store's.

Chapter 3's type tokens (`--store-text-sm`, `--store-font-body`, ...) and chapter 2's four layout tokens (`--store-card-ratio`, `--store-media-ratio`, `--store-section-space`, `--store-radius`) share the prefix. They aren't colours. So a check that means colour goes by the ids the colour file seeds, never by the prefix.

## Inputs

| Input | Merchant sees | Can change |
| --- | --- | --- |
| `brand` | اللون الأساسي, Brand colour | yes |
| `button` | لون الأزرار, Buttons | yes |
| `accent` | لون التمييز, Accent | yes |
| `bg` | لون الخلفية, Background | from a row of swatches, never a colour picker (see "Background choices") |

## Background choices

Decided 2026-11-01. Every background tested stays readable (pure yellow and near-black included), because the rules adapt text and buttons to it. So the limits here are about looks.

The main risk is product photos. Stores here usually shoot products on white, so on a background far from white each photo shows as a white box. Measured as colour difference from white:
- Naseej's cream is 2.2, and a 4% brand tint is 2.6; both blend in.
- An 8% tint is 5.1, just visible.
- Pink, mint or lemon backgrounds come to about 11.
- Grey or pure yellow comes to about 20, and near-black to 82.

**The Colours step offers up to 6 background swatches (usually 3–4), in this order:**

| Swatch | Label | Colour |
| --- | --- | --- |
| The template's original background | خلفية القالب, Template background | its first palette's `bg` |
| Plain | أبيض, White (أسود, Black, on a dark template) | `#FFFFFF` (`#111111`) |
| A hint of the brand | لمسة خفيفة من لونك, A hint of your colour | 4% of the brand colour mixed into plain (6% on dark) |
| More of the brand | لمسة أوضح من لونك, More of your colour | 8% (12% on dark) |
| The template's other palette backgrounds | من باليتة «…», From the … palette | each palette's `bg` |

Near-duplicates are dropped, keeping the earlier swatch, and the row stops at 6.

- **Product photos stay safe on the page background.** On a light template, a brand tint appears only while white product photos wouldn't show as boxes on it (colour difference from white at most 6).
  - In practice that limit only removes a near-pure blue's 8% tint. A pale brand can lose one or both tints anyway, as near-duplicates of white or of the template background.
  - Cards and the alternate section are about 3.5 further from white than the page, so product photos sit on the page background itself (rule 8).
- **A tint follows the brand.** The merchant's pick is saved as a choice (`{kind: 'brandTint', amount: 0.08}`), not a colour, so a later brand change moves the background with it. `engine.backgroundSwatches()` builds the row, and `engine.resolveBackground()` turns a saved choice back into a colour; a choice that no longer exists returns nothing, and Store Setup falls back to the template background.
- **No colour picker, and no switching between light and dark.** A light template's photos, decoration and shadows weren't designed for a dark page.
- **No separate section-background control.** The alternate section's colour is worked out from the background, which replaces today's free "section background" picker.
- **The logo card leaves the background alone.**
- **No custom colour field for now.** It can come later if merchants ask, light-only and close to white.
- **A new checker warning** tells template authors when a light palette's own background is more than 6 from white.

## Tokens

| Token | Job | May be used for |
| --- | --- | --- |
| `--store-bg` | Page and section background | background |
| `--store-surface` | Cards, form fields, panels, image placeholders | background |
| `--store-text` | Headings, body text, icons | text, icon |
| `--store-text-muted` | Captions, details, old prices, placeholders | text, icon |
| `--store-border` | Dividers and card outlines (decorative) | border |
| `--store-border-strong` | Outlines people must see: fields, checkboxes, outline buttons | border |
| `--store-brand` | Brand-filled shapes and bands | background |
| `--store-on-brand` | Text and icons on a brand fill | text, icon |
| `--store-brand-text` | The brand colour as text or icon (store name, prices, eyebrows), adjusted to be readable | text, icon |
| `--store-button` | Primary buttons (a fill, never text) | background, border |
| `--store-on-button` | Label and icon on a primary button | text, icon |
| `--store-button-hover` | Primary button on hover and press | background, border |
| `--store-accent` | Badges, announcement bar | background |
| `--store-on-accent` | Text and icons on an accent fill | text, icon |
| `--store-link` | Links inside body copy (underlined there); the button colour made readable | text, icon |
| `--store-focus` | Keyboard focus ring | outline, border, shadow |
| `--store-success`, `--store-warning`, `--store-error` | Status text and icons | text, icon, border |
| `--store-success-soft`, `--store-warning-soft`, `--store-error-soft` | Notice backgrounds | background |
| `--store-sale` | Sale price | text |
| `--store-rating` | Review stars | icon |
| `--store-shadow` | Box and text shadows; already includes its 16% opacity | shadow |
| `--store-scrim` | Dark layer over photos that carry text; already includes its 60% opacity | overlay |

Every fill has an `on-` partner. Status, star and scrim colours belong to Glowply, not the palette, so a red brand never hides an error. The shadow is Glowply's near-black with a hint (20%) of the brand. Neutral "info" notices (empty cart, coupon prompt) use surface and text.

## Section schemes

A scheme is how one section looks. The section gets the scheme's class and nothing else colour-related. Everything inside reads tokens, and the class redefines them. The template chooses each section's look; merchants can't switch it (see "Decisions in this draft").

| Scheme | Class | Background |
| --- | --- | --- |
| Default (عادي) | `store-scheme-default` | `bg` |
| Alternate (خلفية تانية) | `store-scheme-alt` | the default surface; cards inside turn to the default background |
| Brand (بلون البراند) | `store-scheme-inverse` | `brand`; the button falls back to accent, then text, when the button colour would vanish on the brand |
| Highlight (بلون التمييز) | `store-scheme-highlight` | `accent` |
| On a photo (على صورة) | `store-scheme-media` | transparent; a scrim layer sits on the photo |

Two terms used from here on:
- **A brand section** is any section with `store-scheme-inverse`. The class name is historical: the section is brand-coloured, and it's dark only when the brand is.
- **A dark band** is any section that can turn dark: a brand section, a highlight section with a dark accent, or an on-a-photo section.

A heading always uses `--store-text`, and the scheme decides what `--store-text` is, so dark text on a dark band cannot happen. Schemes nest: a product card in the page background (`store-scheme-default`) inside a brand section works.

Brand and accent keep the same value in every scheme. So a brand-filled shape vanishes inside a brand section, and an accent badge vanishes inside a highlight section; rule 7 forbids both.

On-a-photo is checked against both extremes under the scrim:
- **A white photo** (packshots often are), the worst case for text. It is checked at the AA minimum only, because reaching 7:1 would need a scrim so dark it hides the photo.
- **A black photo**, the worst case for buttons and focus rings. A dark button switches to a light one here.

## Building a template with the MCP

**Before you build** (on the template's own authoring site: a `*.myglowply.com` site cloned from the base clone, set up as chapter 2's build step 0 says):
1. Write the template's colour file (see "A template's colour file"). Pass `check-colors.mjs` with no failures, and make the seed: `node check-colors.mjs my-template.json --seed seed.json`.
2. Call the setup tool's colour ability, the MCP ability `glowply/seed-template-colors` (MCP tool `glowply-seed-template-colors`; built locally, not shipped), with `{seed, dry_run?, replace_template?}`. The seed carries the colour file, its first palette's Variable values and scheme CSS, the five scheme class names (`selectors`) and the colour global-settings links (`globalSettings`: `{var-<cssName>}` links plus literals). It:
   - upserts one Variable per token and extra in the "Glowply" collection, with id = css name = label;
   - creates the 5 scheme class selectors, with id = class name;
   - writes the 63 colour global-settings paths (62 `{var-*}` links and the `buttons.secondary.outline` literal);
   - stores the colour file in `glowply_template_colors` as `{file, version, source: '', status: 'authored', fetched_at: null, imported_at: null}` (version: see "On the template site");
   - writes the first palette's scheme CSS into `glowply_store_scheme_css`;
   - records what it wrote in `glowply_template_seed` (see "What the store keeps").

   The tool runs in PHP and can't run the engine, so the engine's output travels in the seed.
   - **A refusal writes nothing.** Every check runs first, as a dry run. It refuses a malformed seed, a seed made before 2026-11-02 (no `selectors` or `globalSettings`: make it again), and a Variable or class selector that already uses one of the names under another id. A site holds one template, so a seed for another template id is refused unless `replace_template` is true. `dry_run: true` returns what it would write.
   - **A re-run is a no-op.** Unchanged parts aren't saved again, so the same seed adds no revision. Breakdance's own saves regenerate the global CSS; post CSS caches are never cleared.

   **The setup tool** is one glowply-builder-patch module, `template-seed` (built locally 2026-11-02, not shipped), with three seed abilities: `glowply/seed-template-colors` (this chapter), `glowply/seed-template-type` (chapter 3) and `glowply/seed-template-layout` (chapter 2's layout tokens), plus the read-only `glowply/template-seed-status`. They need `manage_options` and are registered only while `GLOWPLY_ALLOW_AGENTS` is true and Breakdance's MCP module is loaded. All three seed abilities take the shared Glowply Variables lock, and all three follow one merge rule (decided 2026-11-02):
   - **Variables are upserted by id.** `saveVariables()` replaces the whole list, so each ability reads the current Variables fresh, adds or replaces only its own ids, and keeps every other id.
   - **Global settings are deep-merged by path.** Each ability writes only its own leaf paths and never replaces a whole subtree, or the whole settings string. The colour and type abilities write into the same objects: `buttons.primary.typography.color` sits next to the type ability's button weight, and `woocommerce.other.sale_badge.background` next to its badge size. A whole-object write would wipe the other ability's links.

   **The lock** is `glowply_bp_with_variables_lock(callable)`, and it is re-entrant. Where the MCP module is loaded it delegates to Breakdance's `breakdance_mcp_with_design_lock`; elsewhere it claims the same `breakdance_mcp_design_lock` row, so agent writes and Store Setup saves queue on one lock. After 15 seconds of waiting it returns the WP_Error `glowply_variables_busy`. The module also exports two functions for Store Setup's save: `glowply_bp_upsert_variables()` and `glowply_bp_refresh_design_store()`.

   **The status ability** (`{include_values?}`) reports each part (colours, type, layout) as present, missing, renamed, changed or shadowed, the global-settings paths that differ, the scheme selectors, whether `variables.css` prints every id, the lock state, and a plain-words problems list.
3. Check the result. Stop if anything is missing: a page built before seeding keeps raw, unlinked `var(--store-*)` values, and a missing selector makes its class vanish silently.
   - Call `get-css-variables` and check that every colour Variable in the seed (the 26 tokens and the extras) exists with its id equal to its css name.
   - Call `get-css-selectors` with the five scheme class names and check that each exists with its id equal to its name.
   - Call `glowply/template-seed-status` and check its `colors` part: no Variables missing, renamed, changed or shadowed, no differing global-settings paths and no scheme-selector problems. Its problems list names the type and layout seeds until they run; it must be empty after the layout seed (chapter 2, "Building with the MCP", step 1).
4. Chapter 3's type seed and chapter 2's layout seed follow, each with its own check. Seed before building any page, so every scheme selector exists before a Section takes its class.

**While you build:**
- **Ignore the MCP guides' colour advice.** Their examples are full of hex colours, physical sides and card logos. The Glowply MCP guide section carries this chapter's rules into them (builder-patch module `mcp-guide`, built locally 2026-11-02, not shipped; chapter 3, "Wiring into Breakdance", 6).
- **On pages, every section is a root Section.** Insert an `EssentialElements\Section` at the page root with edit-post, give it exactly one scheme class, written exactly as in the table, and fill it with html-to-page through `parent_id` (chapter 2's recipe). html-to-page turns a `<section>` into a Container, which the merchant can't hide.
  - Reset the Section's width and padding defaults (`.section-container`). Leave its "Text Colors" alone (rule 11).
  - Never add the MCP's css prefix to scheme classes.
- **Headers, footers, popups, and product, archive and 404 templates** have no root Sections. Their top-level elements are html-to-page Containers directly under the root, each with exactly one scheme class.
  - Headers use one of chapter 2's three approved layouts. A layout's root carries one scheme class, and a row inside it may carry its own (decided 2026-11-02). The layout's root is `store-scheme-default` or `store-scheme-alt`, since the logo row sits in it (rule 8). For a dark header look, add a brand row (`store-scheme-inverse`) inside the layout, with no logo.
  - Headers are Containers, not the Header Builder element, so its overlay (transparent) mode doesn't come up. Don't lay a header over the hero photo any other way either: its text and logo would sit on the photo with no scrim (rule 6).
  - A footer is often `store-scheme-inverse`, and then it carries no logo.
  - The store logo goes only in default or alternate sections. Merchants upload one logo, usually dark, and it would vanish on a dark band (see "Decisions in this draft").
- For a dark, luxury look on a light template, use brand sections: a hero section or the footer. A brand section is only as dark as the palette's brand, and the merchant can change that, so design it to work light too.
- **The announcement bar is the AnnouncementBar element** (chapter 2; not built yet), on accent / on-accent. It replaces the two earlier options, a highlight section or a Notification Bar.
- Product grids stay in default or alternate sections. Products shown inside a brand or highlight section sit on a `store-scheme-default` card, which frames white product photos.
- Text on a photo: give the section `store-scheme-media`, and put a full-cover layer with `background-color: var(--store-scrim)` between the photo and the text. Add no opacity (the token already has it) and no gradient (the check assumes an even 60%). Position the layers with `inset: 0`, never `inset-inline-*`, which html-to-page rewrites to left and right.
- **Images.** html-to-page brings images in from their URLs. Replace each with a media-library attachment, and switch the hero image from lazy to eager (chapter 2's recipe). Once the HeroImage element exists, the hero uses it instead.
- An element that carries a scheme class gets its background and text colour from the scheme. Don't set either on it.

Two section contents, each sent with html-to-page into a root Section through `parent_id`. The Sections carry the scheme classes (`store-scheme-inverse`, then `store-scheme-media`), so the HTML has no `<section>` wrapper:

```html
<h2>وصل حديثاً</h2>
<div class="store-scheme-default card">…a card in the page background, inside the brand section…</div>
<style>
.card { border-radius: var(--store-radius); box-shadow: 0 4px 16px var(--store-shadow); }
</style>
```

```html
<div class="hero">
  <img class="hero-photo" src="…" alt="…">
  <div class="hero-scrim"></div>
  <div class="hero-content"><h1>…</h1><a class="hero-cta" href="/shop/">تسوقي دلوقتي</a></div>
</div>
<style>
.hero { position: relative; }
.hero-photo { position: absolute; inset: 0; }
.hero-scrim { position: absolute; inset: 0; background-color: var(--store-scrim); }
.hero-content { position: relative; }
.hero-cta { background-color: var(--store-button); color: var(--store-on-button); }
</style>
```

Each class gets its own rule: html-to-page turns a comma list into a separate custom selector, not the classes it names. Template links point only to `/shop/` or to pages the template ships (chapter 2).

## Rules for templates

A template **must**:

1. Use only `var(--store-*)` and its own `var(--store-x-*)` extras for colour, including shadows and gradients. The only other values allowed are `transparent`, `currentColor` and `inherit`. No hex, `rgb()`, named colours, `--bde-palette-*`, and none of Breakdance's own Brand/Text/Headings/Links/Background picks.
2. Use each token only for the jobs listed above (`--store-text` as a background fails).
3. Give every top-level section exactly one scheme class: on pages, a root Section (chapter 2's recipe); in headers, footers, popups, and product, archive and 404 templates, an element directly under the root. In a header that element is the layout's root, and a row inside it may carry its own scheme class. Set no background or text colour on any element that carries a scheme class.
4. Put text on a fill only in that fill's `on-` partner (`--store-on-button` on `--store-button`).
5. Underline links inside body text.
6. Put text on photos only inside `store-scheme-media`, with the scrim layer. No cards, fields or notices on photos.
7. Put no brand fills in brand sections and no accent fills in highlight sections. A nested scheme element counts as its own section here: a brand badge on a `store-scheme-default` card inside a brand section is fine.
8. Keep product photos and the logo safe:
   - Product grids go in default or alternate sections.
   - Product photos sit on the page background: directly in default sections, or on cards in alternate sections (whose cards are the page background). Inside a brand or highlight section, they go on a `store-scheme-default` card.
   - The store logo goes only in default or alternate sections.

   Merchants' product photos are usually shot on white, their one logo is usually dark, and any dark band can hide them.
9. Use status colours only for status.
10. Set the colour props of elements that carry their own fixed colours (see "Defaults no setting reaches") to tokens. Until the Glowply storefront stylesheet ships (built locally, not shipped), that means every row of that table, except Social Icons, which may keep platform colours. Once it ships, only the rows it doesn't cover remain: the Icon element's solid/outline styles and variation swatches. `get-element-schemas` shows each element's colour props.
11. Leave these alone:
    - Breakdance's global-settings colours (the setup tool owns them);
    - its Typography colours and `forms.fields.borders`;
    - Breakdance's own section colour feature, and the Section element's "Text Colors";
    - `set-element-variable-overrides`, `insert-css-variables` and `delete-css-variables` on any `store-*` name.

    Change a section's look only with its scheme class.
12. Never define `.store-scheme-*` rules or `:root` store values in its own CSS. Glowply owns those.
13. Be a light template (`"tone": "light"`). Dark templates are on hold; see "Decisions in this draft".
14. Ship 3–4 palettes. The first is the original design. Each needs an id and Arabic and English names. Each palette's `bg` must be light: a relative luminance of at least 0.6, which is a format check. It should also be within 6 of white (the checker warns above that), or white product photos show as boxes.
15. Keep extras to 4. Each needs:
    - a name of the form `--store-x-*`;
    - a `scope` (`scheme` or `global`), a label and a job;
    - a `use`: `decorative`, `text`, `fill` (plus `on`, the core token its label uses) or `border`;
    - a rule built from inputs, core tokens, earlier extras and fixed colours, so a merchant's custom colours recolour it too. Literal colours are allowed only for decorative extras.
16. Use photos that suit every one of its palettes. Every image is a media-library attachment, never a URL image (chapter 2).
17. Pass `check-colors.mjs` with no failures.

## A template's colour file

```json
{
  "format": "glowply-template-colors/0.1",
  "template": "naseej",
  "tone": "light",
  "extras": {
    "chip": { "cssName": "store-x-chip", "scope": "scheme", "label": { "ar": "خلفية التصنيفات", "en": "Category chip" },
              "job": "Category chips above the product grid", "use": "fill", "on": "text",
              "rule": { "rule": "mix", "a": "token:bg", "b": "input:brand", "amount": 0.08 } }
  },
  "palettes": [
    { "id": "original", "name": { "ar": "نيلي", "en": "Indigo" },
      "inputs": { "brand": "#1F2A44", "button": "#2E4A7D", "accent": "#E9D3A6", "bg": "#FBF8F2" } }
  ]
}
```

`pins` may fix a derived default-scheme token to an exact value, for example a designer's surface. Pins are still checked, and `bg` can't be pinned (it's an input).

The `template` id is a lowercase slug (`a-z`, `0-9`, `-`), unique across all templates. It can't be taken from the template's address, because a `*.myglowply.com` template site has no path.

## Delivery: how the colour file reaches a store

Decided 2026-11-01: **each template's own site serves its colour file, and the store fetches it during the import.** Breakdance already delivers a template's global settings and Variables this way, so the palettes and the colour file always come from the same site at the same moment.

The alternatives, and why not:
- **Cloning doesn't help.** Every store is a clone of one base site. Its design arrives later through the import, and Template Library can import again.
- **A field in the template feed** would be a second copy to keep in sync. The feed is cached on each store for up to 25 hours, and today three layers strip unknown fields: the library's feed editor, the import and the template record.
- **Shipping the files inside a Glowply plugin** would mean a fleet-wide deploy for every new or changed template.

### On the template site

- The setup tool's colour ability writes the colour file into the option `glowply_template_colors`, with status `authored`.
- glowply-dashboard answers the admin-ajax action `glowply_template_colors_for_design_library` with `{file, version}`. The version is the SHA-1 of `wp_json_encode(file, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)`, computed by the setup tool and stored beside the file. The handler must answer with that stored version, never one it recomputes. A site with no colour file answers `{legacy: true}`.
- Like Breakdance's own export handlers, it is unauthenticated, and it answers only while the site's design library is switched on (`checkDesignLibraryAccess()`, including its optional password). It sends `Cache-Control: no-store`.

### During the import (the 3.0.1 `import.js`)

| Import step | New work |
| --- | --- |
| Library check (read-only, before anything is written) | The store's own `glowply_onboarding_template_colors` action fetches the file from the template site, server to server. The result decides the path, below. |
| Site settings | New-format: the Variables and selectors imports become required. Then `glowply_onboarding_store_template_colors` re-fetches the file (the server never trusts the browser's copy) and checks the version is unchanged. It checks that every colour Variable the file names (the 26 tokens and the extras) and the five scheme selectors arrived. It saves the file (status `importing`) and the scheme CSS for the first palette, as computed by the browser's engine. The same action also checks chapter 3's 18 type Variables and captures `glowply_template_type` (chapter 3, "How Store Setup uses this", step 1), and the first time a colour file is stored it sets the social icons' store-colours mode. Old-style: the same action clears both options. |
| Save (last step) | Marks the file `imported` and binds it to the saved template record. Store Setup and the CSS printer ignore a file whose import never finished. |

What the library check's answer means:
- **A file:** the template is new-format. The browser runs the engine on it, and a broken file stops the import here, before anything is written. New-format templates are authored in Arabic, so on a store's first import (onboarding) this answer also means Arabic becomes the default language (chapter 2). A Template Library re-import never changes the default language (decided 2026-11-02).
- **"Not here":** `{legacy: true}`, or WordPress's `0` for an unknown action (as on library subsites). The template is old-style.
- **A network error:** the import stops with its usual retry. A template known to be new-format never imports without its colours.

Every write is a plain overwrite, so the import's "retry runs everything again" stays safe.

### What the store keeps

| Option | Holds |
| --- | --- |
| `glowply_template_colors` | `{file, version, source, status, fetched_at, imported_at}`; status is `authored`, `importing` or `imported` |
| `glowply_store_scheme_css` | `{template, palette, css}`, printed only while `template` matches the colour file and its status is `authored` or `imported`. The setup tool, the import and Store Setup write it; glowply-builder-patch's `storefront-style` module prints it (built locally, not shipped; see "Wiring into Breakdance" 4) |
| `glowply_store_setup_colors` | the merchant's choice `{template, palette, inputs, background}` from Store Setup, ignored when its template id doesn't match. `background` is the swatch choice, turned back into `inputs.bg` on every load |

All three are normal options, so they survive the clone and the fresh-clone reset. If the base site's own design is new-format, its colour file arrives with every new store. The template-id binding stops one design's choices leaking into the next. Re-importing the same template also deletes `glowply_store_setup_colors`, because the import has just overwritten the values it describes (chapter 3).

A template's authoring site also keeps `glowply_template_seed` (autoload off): the setup tool's record of what each seed ability last wrote (`{colors, type, layout}`). The seed abilities write it and `glowply/template-seed-status` reads it. The import never reads it.

**New-format and old-format stores** (decided 2026-11-02). A store is new-format when `glowply_template_colors` exists. The setup tool and a new-format import write it, a clone of a new-format site carries it, and an old-style import clears it. The new pieces in chapters 1–3 apply only to new-format stores: the scheme CSS, the storefront stylesheet, the new elements and widgets and their new options, the new Store Setup paths, and chapter 2's currency-label and sale-badge filters. Old-format stores stay on today's code. Bug fixes (chapter 2 names them) still ship to every store.

### Security

- The store fetches only from an address that is in its own server-side copy of the template feed, over https, on `glowplylibrary.com` or `*.myglowply.com`. The host list can be changed by a filter.
- It uses `wp_safe_remote_post` with a 25-second timeout, as Breakdance does.
- The file is shape-checked in PHP, then validated by the engine (`engine.validate()`: template id, launch tone, palettes, extras and pins, the same rules the checker uses) and derived before anything is written.
- There is no signing. You turned it down in October, and nothing else here uses it. The colour file is public data, like the palettes Breakdance already serves.

### Where the code lives

- The template-site handler and the store actions go in glowply-dashboard, which runs on every `*.myglowply.com` site. Each new template is built on its own `*.myglowply.com` site, cloned from the base clone; nxndbdndndtest.myglowply.com stays the sandbox (decided 2026-11-02). glowplylibrary.com subsites aren't used for new templates, so glowply-websites-manager gets no handler: an old template served there answers WordPress's `0`, which means old-style.
- Only the 3.0.1 import gets these steps. Production's 2.6 onboarding never imports new-format templates.
- The onboarding page loads `colors-engine.js` and `glowply-colors.json`, so the browser can derive the first palette.
- The template feed doesn't change. A display-only "new" badge could come later, but nothing should trust it.

### Test first

One store fetching from another `*.myglowply.com` site, through the server's firewall (cPFence has blocked requests before). Breakdance's own import from breakdancemcp.myglowply.com worked, so the route is open, but a new action name should be tried early. It is the first item in "Checks still to run" (under "Not built yet").

## How store setup uses this

1. **Which template.** The colour file's `template` id is the key for everything below: palettes, saved choices and scheme CSS. Delivery (above) decides whether a template is new-format, before the import writes anything. "The `store-*` Variables exist" is only a consistency check.
2. **Colours step.**
   - Shows this template's palettes, not a shared set. "Customise" edits brand, button and accent, and offers the background swatch row (see "Background choices"), rebuilt whenever the brand colour changes.
   - The logo card sets brand, button and accent only, and keeps the background.
   - When the button rule had to swap a merchant's button colour, the Buttons row shows the colour actually used. Below it goes one line from `inputs.button.swappedNote` in `glowply-colors.json`, picked by the derive note's `swap.to`. For example: «لون الأزرار قريب جدًا من لون الخلفية، فاستخدمنا لونك الأساسي». This only happens for near-invisible picks such as near-white on white; pastels stay as picked.
3. **Preview.**
   - Inject the engine's whole CSS. Today's `:root{… !important}` would lose to the scheme classes inside sections.
   - The "where is this colour used" ring takes its token list from `engine.dependents()`, per scheme, and sets its marker on `:root` and on each `.store-scheme-*` class.
   - After a live change, call `GlowplyDarkLogo.apply()`.
4. **Save** (a new endpoint; the old one only accepts the five old roles).
   - Values come from `engine.variables()`, which keeps the scrim's and shadow's opacity. They go into the fixed Variables by id through `\Breakdance\Variables\saveVariables()`, which keeps a revision and regenerates the global CSS. Pass the current collections or they are wiped.
   - The scheme CSS goes into `glowply_store_scheme_css`, and the merchant's choice into `glowply_store_setup_colors`.
   - Also set `glowply_store_setup_brand`, which the launch popup checks.
   - Take the shared Glowply Variables lock, and join the one save queue with the fonts step (chapter 3, "How Store Setup uses this", step 5). The MCP design lock alone isn't enough: it only exists while the MCP module is loaded, and merchant stores run with the MCP off. The lock lives in glowply-builder-patch, next to the setup tool, which takes the same lock. The save calls `glowply_bp_upsert_variables()` inside `glowply_bp_with_variables_lock()` (both built locally, not shipped; see "Building a template with the MCP"), and retries on `glowply_variables_busy`.
   - No page is rewritten.
5. **Custom colours.** Derive with `dropFailingPins`, so a designer's pin stays only while it still passes.
6. **No warnings.** Contrast warnings were removed from this screen on 2026-10-18, because they guessed where each colour lands and raised false alarms. The rules know where every colour goes:
   - A label is always readable. It falls back to pure black or white, which reaches at least 4.58:1 on any colour.
   - Text on cards and notices stays readable in every scheme.
   - No merchant colour is ever nudged for its label.
   - The button-swap line above isn't a warning. It appears only when the store really isn't using the merchant's pick.
7. **Global settings on new-format stores.** Breakdance's Global Settings colour controls (Colors, Buttons, Forms, WooCommerce) would either do nothing (the remap overrides them) or break schemes (literal button colours). They are hidden on new-format stores in both of the Global Settings panel's modes, content and advanced (decided 2026-11-02).
   - The mode is the site option `glowply_gs_panel_mode` (glowply-dashboard `global-settings-panel-page.php`). The shop owner can switch it from the panel, so hiding the controls in content mode alone would leave them one click away.
   - There is no admin bypass. Like every visibility setting, it applies site-wide.
   - Chapter 3 hides the font controls the same way.
8. **Old-format stores** (no `glowply_template_colors`; see "What the store keeps") keep today's Colours path (palette slots, role guessing, `--bdp-*` mirrors) and today's code, for as long as any store uses an old template (decided 2026-11-02). No migration is planned.

## Wiring into Breakdance

This rests on a code reading of stock Breakdance 3.0.1 and a review against that code. The scheme CSS was also tested in headless Chrome against Breakdance's real CSS (2026-11-01). Nothing has run on a live site yet; "Checks still to run" (under "Not built yet") lists what must.

### 1. Variables

- Each token and extra is one Breakdance Variable in a "Glowply" collection, with id = css name = label (`store-bg`). Readable ids work: neither PHP nor the builder checks for UUIDs. The builder and the MCP mint random UUIDs, so only the setup tool creates these.
- Elements store links (`{var-store-bg}`), and Breakdance prints `var(--store-bg)`. A link to an id that doesn't exist is dropped silently, colour and all.
- **Rename guard.** Editing a variable's label in the builder (the Variables panel, or the Edit button on any variable in a colour picker) regenerates its css name, and every scheme breaks. Glowply's content mode does not hide that button. So:
  - a `breakdance_variables` filter forces css name = label = id for the Glowply collection;
  - the builder hides the Edit button on those variables;
  - value edits made there are overwritten by the next Store Setup save.
- Fixed ids make content portable. Imports copy pages without touching links.

### 2. Scheme selectors

The MCP converter turns each class into a Breakdance selector and stores only the selector's id on the element. An element whose selector id is missing on a site loses the class silently. So the setup tool creates all five scheme selectors with fixed ids (id = class name). The converter then reuses them by name, and a section keeps its scheme on any store, including sections from a shared sections library. Readable selector ids still need a test in the builder, and so does how edit-post sets a scheme class on a root Section (chapter 2).

### 3. Global settings

The setup tool's colour ability writes `globalSettings` from the JSON (carried in the seed) into each template once, as `{var-store-*}` links:
- body text, headings, links and background
- primary and secondary buttons, and form fields
- WooCommerce colours: notices, sale badge, stars, tables, account boxes and payment box

This is what makes untouched Breakdance and WooCommerce parts follow the palette. It writes only these leaf paths, deep-merged by path, because chapter 3's type ability writes other leaves of the same objects (see "Building a template with the MCP").

- **Secondary buttons must be set.** WooCommerce re-points every outline button (the product-loop Add to cart, apply coupon, update cart) at the brand colour on each WooCommerce element and checkout wrapper. That beats the scheme remap, and on a coral palette the Add to cart label read 2.99:1. Setting `buttons.secondary` (outline, field-border outline, text label, button colour on hover) makes Breakdance write the colours on the buttons themselves, which wins.
- **Buttons need text with background.** Always set a button's text colour together with its background, or Breakdance forces white. `typography.color_hover` is required too.
- **Not yet written through the builder.** The WooCommerce paths exist in the control tree but haven't been written through the builder yet (`_unconfirmed`; see "Checks still to run").
- **Left unset on purpose.** The Typography colours (they print later and override) and `forms.fields.borders`. The scheme classes rebuild field borders assuming Breakdance's default 1px solid.

### 4. Section schemes, and the trap they avoid

Breakdance declares most of its colour variables once at `:root`. CSS resolves a variable that points at another variable at the place where it is declared. So a section that only redefined `--store-text` would leave headings, body text, links, outline buttons, labels and WooCommerce notices on page colours. Measured in the browser test: a brand section's heading was 1.38:1. Primary buttons and field fills follow anyway, because Breakdance prints those settings on the elements themselves.

So each scheme class carries:
- its token values;
- the **remap**: 96 Breakdance colour variables re-pointed at the tokens. This is the list of colour variables a section can show; deliberate exclusions are listed in the JSON. Notice icons, select arrows and password eyes are included; they are variables, not fixed colours;
- the **composites**: field-border shorthands and the focus glow, which combine a colour with other parts. They are re-declared whole so they re-resolve inside the section, in scheme classes only;
- the section's own `background-color` and `color`.

The remap is also printed once at `html:root`, for variables no global setting reaches. The browser test showed `html:root` gives identical results whether Glowply's CSS loads before or after Breakdance's; plain `:root` did not.

With the remap, every tested element in a brand section took the section's colours: headings, text, links, both button styles, fields, labels, notices and the payment box, including inside the checkout's `.bde-global-css-vars` wrappers.

**Where it lives.** Glowply prints the scheme CSS from an option, on the front end and in the builder canvas (a normal page request that runs `wp_head`). It is not stored as Variables, so the builder's colour picker lists only the 26 tokens.
- **The printer** is glowply-builder-patch's `storefront-style` module (`scheme-css.php`; decided 2026-11-02, built locally the same day, not shipped). It shares the storefront stylesheet's new-format gate, and it reaches the template's authoring site in the same install as the stylesheet. Store Setup and the import still write the option.
- **Where it prints.** One `<style id="glowply-store-schemes">` holding the CSS byte for byte, at `wp_head` one priority after Breakdance's asset placeholder (`BREAKDANCE_ASSETS_PRIORITY` + 1, read at `init`: 1000001 on 3.0.1). So it lands straight after all of Breakdance's CSS (the storefront stylesheet, global settings, selectors, Variables and post CSS), and in the canvas after the builder's live CSS too.
- **When.** Only on new-format stores (the stylesheet's own rule, shared as `glowply_bp_storefront_is_new_format_raw()`), only while the option's `template` equals the colour file's id and its `css` isn't empty, and never in wp-admin. Its own filter, `glowply_store_scheme_css_enabled`, is separate from `glowply_storefront_style_enabled`, which turns off the stylesheet only. Old-format, unseeded, importing and mismatched stores print nothing, so their pages stay byte-identical.
- **Refused:** CSS containing `</` is never printed, even when the filter forces it on, because it could close the `<style>` element. The refusal is logged at level error (`glowply_bp_log`) once a day per CSS, not on every page view.

**Sections step.** On pages, every section is a root Section element carrying its scheme class (chapter 2's recipe). The Sections step (hide and show) already recognises Section elements, so it works as it is. Seeding still comes first, so the scheme selector exists before a Section takes its class.

### 5. Defaults no setting reaches

These colours are hard-coded in Breakdance's element CSS. Each needs either the Glowply storefront stylesheet (built locally, not shipped) or the template setting the element's own colour props to tokens. On a light template a missed part is a near-invisible off-palette white. On a dark page it's a white slab, which is one reason dark templates wait for this stylesheet.

**The storefront stylesheet** (decided 2026-11-02; built locally the same day, not shipped):
- It is glowply-builder-patch's `storefront-style` module, and it covers Breakdance and WooCommerce overrides only.
- It is one piece of work with chapter 2's stylesheet list and chapter 3's type rules.
- It loads only on new-format stores: `glowply_template_colors` holds a non-empty `file` with status `authored` or `imported` (`importing` doesn't count). The filter `glowply_storefront_style_enabled` can turn it off. It never loads in wp-admin. Old-format pages stay byte-identical with the module on.
- It prints through Breakdance's own default-stylesheets list, straight after `breakdance-woocommerce.css`, on every storefront page and in the builder canvas iframe. So it wins ties with WooCommerce's CSS by order, and a template's own element settings still beat it. If Breakdance drops that list, it falls back to `wp_enqueue_style`.
- It covers this table's rows except Social Icons (platform colours may stay), the Icon element's solid/outline styles and variation swatches. It also draws the checkbox and radio ticks with a mask and puts WordPress block buttons on the button tokens (both below).
- The floating-layer rules stay in glowply-elements' `floating-controls.php`, and the TranslatePress switchers go through glowply-dashboard (see "Glowply's own storefront pieces").

| Where | Hard-coded today | Token |
| --- | --- | --- |
| Mobile menu panel, dropdowns, link separators | `#fff`, `#eee` | bg, border |
| Menu and mini-cart backdrops | black at 25–30% | scrim |
| Header search (Search Form) | all hex: white field, grey borders and text | surface, border-strong, text, text-muted |
| Tabs (separators, pills), accordions, FAQ border | greys, indigo tint, `#000` | border, surface |
| Text Breakdance colours with its brand: active tab label, current page number, Simple Counter, form, comment and post links | the button colour, which is only guaranteed visible, not readable as text | link |
| Slider arrows and dots | `#2563eb` | button |
| Mini cart panel and subtotal | `#fff`, `#4b5563` | bg, text-muted |
| Quantity +/− buttons | `#6b7280`, `#f5f5f5` | text-muted, surface |
| Gallery zoom button and zoomed backdrop | greys, `#fff` | surface, text, bg |
| Breakdance form select arrow | grey inside an SVG image | text |
| Social Icons element | platform colours | platform colours may stay; otherwise button / on-button |
| Icon element, solid/outline styles | black (solid) or white (outline) background; the glyph keeps the text colour | solid: button fill with an on-button glyph (re-derived per scheme, so safe in brand sections); outline: bg fill with a text glyph |
| Notification Bar (templates use the AnnouncementBar element instead) | per-type greys and blues | accent, on-accent |
| Star Rating element | `orange` / `lightgrey` | rating, border |
| Price slider | indigo tint | surface |
| Variation swatches (only with a swatch plugin) | white, greys, grey-900 tooltip | surface, border, text |

Known gaps that CSS variables can't fix:
- **Checkbox and radio ticks** are white inside an SVG image, so they are invisible on a light button colour. The storefront stylesheet draws them with a mask in on-button (built locally, not shipped). A browser that doesn't paint pseudo-elements on inputs keeps Breakdance's white tick.
- **The product review popup** forces a light look with `!important`.
- **Stock-status icons** put their colour inside an SVG image, so stock status uses the notice colours.
- **The Star Rating element's partial stars** use an SVG `stop-color` attribute; whether `var()` works there is unverified (see "Checks still to run").

Site settings this relies on:
- WooCommerce styles mode stays "enabled", which drops WooCommerce's own purple-and-grey CSS.
- WordPress block CSS still loads, so blocks inside product descriptions would keep `#32373c` buttons. The storefront stylesheet maps `.wp-block-button__link` to the button tokens (decided 2026-11-02; built locally, not shipped). A colour set on the block itself stays, and the outline style takes the secondary-button look.
  - Breakdance's block-CSS bloat option isn't used. It also dequeues `wp-block-library-theme`, `breakdance-global-block-css` and `wc-blocks-style` (`bloat-eliminator-actions.php`).
  - Block buttons are rare anyway: glowply-dashboard forces the classic editor (`classic-editor.php`), so they only arrive in imported or pasted content.

### 6. Glowply's own storefront pieces

The WhatsApp button, social icons and badge rows were decided on 2026-11-01; `storefrontPieces` in `glowply-colors.json` holds their token mapping and labels. The last five rows are chapter 2's new pieces, not built yet. Where chapter 2 doesn't fix a colour, the plan was first proposed here; all three such plans are approved as written (decided 2026-11-02). Like every new piece, the plans here apply only on new-format stores (see "What the store keeps"). Old-format stores keep today's behaviour.

| Piece | Today | Plan |
| --- | --- | --- |
| WhatsApp button | one saved colour from three presets in Site Elements (WhatsApp green by default, Glowply green, dark); a white icon; a white bubble with dark text | WhatsApp green stays the default: shoppers here recognise it at a glance, and many order through it. A fourth preset, «لون الأزرار» ("Your button colour"), uses button / on-button and is saved as a mode, so it follows palette changes. Its icon uses on-button, because a pastel button would hide a white icon. The bubble follows the page's surface / text. Stores that saved a colour keep it. |
| Social icons | one store-wide mode in Site Elements: «ألوان المنصات» (platform colours) or «لون واحد» (one colour) | A third mode, «ألوان المتجر» ("Store colours"): filled icons use button / on-button, plain icons use text. These are re-derived per section, so the icons stay visible in a brand-coloured footer, where X's `#000000` and TikTok's `#111111` vanish. New-format stores start on this mode: the import sets it once, the first time a colour file is stored, so a merchant's later switch sticks. |
| Language switcher element (TranslatePress shortcode) | TranslatePress navy on white | its variables point at surface / text / border, so it follows the section's scheme. TranslatePress prints them inline and has no filter for them, so glowply-dashboard overrides them, beside the floater's filter. TranslatePress isn't part of the storefront stylesheet (decided 2026-11-02). |
| TranslatePress floating switcher | navy on white | `trp_floating_language_switcher_style_vars` filter → surface / text / border (glowply-dashboard) |
| Dark-logo swap | reads the background behind the logo, and swaps in the dark-background version if one exists. Since v1.80.0 merchants upload one logo, so there usually isn't one, and a dark logo vanishes on a dark band. | No new logo treatment: templates keep the logo out of dark bands. The script still serves stores that kept an old dark-background version. It looks for the first opaque background behind the logo, so it must treat `store-scheme-media` (transparent) as dark (glowply-elements `dark-logo.php`). |
| "Made with Glowply" badge | page colours, printed after the footer, outside it | A small script copies the scheme class of the section right above it, so under a brand-coloured footer it continues the footer instead of showing as a light strip. The pink heart stays. |
| AnnouncementBar element (chapter 2) | nothing usable | accent fill with on-accent text and links, as chapter 2 says |
| StoreContact element (chapter 2) | nothing | no colours of its own: its text and links follow the section's scheme, so it works in a brand-coloured footer |
| PaymentBadges element (chapter 2) | Kashier's own icons, at checkout only | gateway logos keep their own colours (see below); the COD badge, Arabic text, uses surface / text with a border |
| Phone bottom nav (chapter 2) | nothing | It sits outside every section, so it uses the page's default-scheme tokens: bg, a border on its top edge, text for icons and labels. The cart count is a badge: accent / on-accent. |
| Sticky buy bar (chapter 2) | nothing | default-scheme tokens like the bottom nav; its button is button / on-button, like the buy box |

These stay Glowply-branded or neutral on purpose:
- the front-end admin bar (owners only)
- the unpaid-store and database-error pages
- platform-coloured social icons and payment logos
- the badge's heart
- the product photo lightbox

The default Glowply logo leaves this list. Until a logo is uploaded, SiteLogo will print the store name as text instead of the Glowply mark (chapter 2, decided 2026-11-02; not built yet). It fixes broken behaviour, so it ships to every store, not only new-format ones. That text inherits the section's text colour.

## What the checker covers

For every palette it derives every token in every scheme, then runs:
- **29 pairs in each scheme where they apply.** Most use WCAG 2.x contrast. Four use OKLab colour difference instead, because contrast ignores hue (a pink badge on white is clearly visible at only 1.3:1):
  - "the button must not vanish into the section";
  - "a brand fill must not melt into the section";
  - "an accent fill must not melt into the section";
  - on light templates, "the page background is close enough to white that product photos don't show as boxes".
- **3 photo checks** over a dark photo.
- **Format checks** on the template file: inputs, pins, extras' rules, palette count, template id and tone. These are the same `engine.validate()` rules the import uses. Only light templates are accepted for launch. Files under `fixtures/` that set `"fixture": true` are exempt from the tone and palette-count rules; the flag anywhere else is a format error. A malformed file is reported, not crashed on.
- **A note** wherever a rule moved a colour further than a designer might expect, for example "link moved 24% to stay readable".
- **The background swatch row** each palette would give a merchant, in the console and the preview.

All fixtures pass with no failures. Warnings remain where they're useful:
- A grey or pale coral badge sits on the alternate section.
- In the stress test, mid-tone brands put brand-section text below the 7:1 target (it still passes 4.5:1).

A sweep of 4,096 button colours on white, cream and dark pages also passes in every scheme, with no unreadable label or hover. Only the near-invisible picks (8 to 16 per page) get swapped.

Not covered yet: how a built template **uses** tokens (literal colours in element trees, a text token as a background, a section without a scheme, a prefixed scheme class). That is the template linter, which reads the built Breakdance data.

## Decisions in this draft

Decisions dated 2026-11-02 were settled by Claude on the owner's instruction to settle every open question before building starts. The owner can reverse any of them.

- **WCAG 2.x contrast ratios**, not APCA. Text 4.5:1 minimum (7:1 target for main text); fields, focus rings and stars 3:1.
- **A button only has to stay visible, judged by colour difference** (minimum 5, decided 2026-11-01). WCAG doesn't require a labelled button's fill to contrast with the page: the label identifies it.
  - Brightness contrast ignores hue. Under it, every pastel button was swapped for the brand colour, even a pink one plainly visible on white (difference 13.4, contrast 1.47:1).
  - Now only near-invisible picks are swapped, and Store Setup says so in one line.
  - On photos, the button is still judged by contrast against the dark-photo backdrop.
- **Labels never fail.** If the template's ink can't reach 4.5:1 on a fill, the label is pure black or white. Hover darkens the button, the usual convention, keeping the label readable and the hover visibly different. It lightens instead only when darkening can't do both (near-black buttons, saturated mid tones). Cards and notices move away from the text when a mid-tone section would otherwise cap it.
- **Values are computed when saving**, not with CSS `color-mix()`. The builder shows real colours, contrast is checked on actual values, and older phones need nothing new.
- **One engine, in JavaScript.** It covers derivation, checks, format rules, Variable values, CSS and the dependency map. PHP only stores and prints. Where PHP needs computed values (the setup tool), they arrive in the checker's seed. The cost: re-deriving server-side (a bulk migration after a rule change) needs node or a PHP port.
- **Scheme CSS is printed from an option**, not stored as Variables, so the colour picker only lists the 26 tokens.
- **Fixed ids for Variables and scheme selectors**, created by the setup tool's colour ability. The same ability owns the colour global-settings links.
- **Mixing is per-channel sRGB**, like today's Store Setup code. Note the argument order: `mix(a, b, amount)` means *amount of b into a*, while `glowply_store_setup_brand_mix` weights its first argument.
- **Status, star and scrim colours are fixed** by Glowply; status and star colours are adjusted per scheme only for contrast. The shadow is Glowply's near-black with 20% of the brand, the same in every scheme.
- **Delivery: the template's own site serves its colour file** and the store fetches it during the import's read-only check, before anything is written. It comes from the same source, at the same moment, as the palettes it describes, and needs no feed change and no plugin deploy per template (decided 2026-11-01; see "Delivery").
- **The background is a swatch row, not a colour picker** (decided 2026-11-01; see "Background choices"). Every background is readable; the swatches protect looks. A merchant can't pick a lemon or grey page, or a brand tint that would put product photos in boxes, and can't turn a light template dark. A template's own palette backgrounds are the designer's call, with a warning above 6 from white.
- **Light templates only at launch** (decided 2026-11-01). Three things break on a dark page today:
  - **The logo.** Merchants upload one logo, usually dark, so it vanishes.
  - **Product photos.** White packshots become white boxes, a colour difference of about 80 from the page, and a dark template has no light frame to put them on.
  - **Built-in parts.** About ten of them stay white until the storefront stylesheet (built locally, not shipped) and the pieces' token work ship: the mobile menu, header search, mini cart, zoom backdrop, quantity buttons, review popup, language switchers and the WhatsApp bubble. The review popup stays a known gap even then.

  The dark look comes from brand sections on a light template instead. The rules, the `tone: "dark"` format and the dark test palettes stay, so dark templates can follow once four things are in place: that stylesheet on stores, a second logo upload for dark backgrounds, a light photo-frame pattern, and demand (perfume and electronics are the likely categories). The checker enforces this through `launchTones` in `glowply-colors.json`.
- **Logos stay out of dark bands** (decided 2026-11-01). Merchants upload one logo, usually dark, so templates put it only in default or alternate sections (rule 8).
  - No automatic logo treatment (white silhouette or plate). A silhouette blanks out JPEG and colourful logos, and the automatic version wasn't worth its complexity now.
  - If dark templates come, Store Setup gets an optional second upload: one logo for light backgrounds and one for dark. The existing dark-logo script already switches between the two.
- **No section-look switch for merchants, for now** (decided 2026-11-01). The template chooses each section's look, and the simple builder only hides and shows sections. A switch could come later; the fixed-id scheme classes would make it a one-value change.
- **The WhatsApp button, social icons and badge can follow the store colours** (decided 2026-11-01; see "Glowply's own storefront pieces").
  - WhatsApp keeps its green by default and gains a «لون الأزرار» preset.
  - Social icons gain an «ألوان المتجر» mode, which new-format stores start on.
  - The badge copies the scheme of the section above it.
- **Review stars are a fixed Glowply amber on every store** (decided 2026-11-01). The amber is `#B7791F`, darkened or lightened per section only as far as 3:1 needs.
  - Shoppers read amber stars as a rating at a glance; that's the convention on Noon, Amazon and Jumia.
  - Breakdance's default yellow measures 1.4–1.5:1 on light cards.
  - Brand-coloured stars turn red (reading like an error or a sale) or muddy on some brands.
  - Text-coloured stars read as ordinary icons.
  - WooCommerce shows stars only once a product has reviews, so a new store shows none. A per-template choice of black stars could come later if a designer asks.
- **The code splits between two plugins** (decided 2026-11-01; see "Where the code lives"). Store-facing product logic goes in glowply-dashboard, anything that reaches into Breakdance goes in glowply-builder-patch, and stock Breakdance stays stock.
- **New pieces reach new-format stores only** (decided 2026-11-02, for chapters 1–3). A store is new-format when `glowply_template_colors` exists (see "What the store keeps"). The scheme CSS, the storefront stylesheet, the new elements and widgets and their new options, and the new Store Setup paths run only there. Old-format stores stay on today's code; bug fixes ship to every store.
- **The Global Settings colour controls are hidden on new-format stores in both panel modes**, content and advanced, with no admin bypass (decided 2026-11-02; see "How store setup uses this", step 7). Pointing them to the Colours step instead was dropped. The shop owner can switch the panel to advanced mode, so hiding them in content mode alone wouldn't protect the schemes.
- **WordPress block buttons follow the button tokens** (decided 2026-11-02). The storefront stylesheet maps `.wp-block-button__link` to them. Breakdance's block-CSS bloat option isn't used, because it also drops other block and WooCommerce block styles.
- **One setup tool with three abilities** (decided 2026-11-02). The glowply-builder-patch module `template-seed` holds `glowply/seed-template-colors`, `glowply/seed-template-type` and `glowply/seed-template-layout`. All three take the shared Glowply Variables lock. Each writes only its own Global Settings leaf paths, deep-merged by path, and never a whole subtree. Variables are upserted by id, and every other id is kept. Built locally the same day, not shipped, with a fourth, read-only ability, `glowply/template-seed-status`.
- **The storefront stylesheet covers Breakdance and WooCommerce only** (decided 2026-11-02). It is the glowply-builder-patch module `storefront-style`. The floating-layer rules stay in glowply-elements' `floating-controls.php`, and the TranslatePress switchers go through glowply-dashboard, starting from the floater's style-vars filter. Built locally the same day, not shipped.
- **Each new template is authored on its own `*.myglowply.com` site** (decided 2026-11-02), cloned from the base clone. nxndbdndndtest.myglowply.com stays the sandbox. glowplylibrary.com subsites aren't used for new templates, so glowply-websites-manager needs no colour-file handler.
- **Layout tokens share the `--store-` prefix** (chapter 2, decided 2026-11-02). The four of them are fixed-id Variables, seeded by `glowply/seed-template-layout`. They aren't colours, so colour checks go by the colour file's ids.
- **The Colours step's strings are approved as written** (decided 2026-11-02): the swatch labels, the button-swap lines and the role notes in `glowply-colors.json`.
- **The colour plans for three of chapter 2's pieces are approved as written** (decided 2026-11-02; see "Glowply's own storefront pieces"): the PaymentBadges COD badge on surface / text with a border, the phone bottom nav's cart count on accent / on-accent, and the sticky buy bar on default-scheme tokens with a button / on-button button.
- **A header layout's root carries one scheme class, and a row inside it may carry its own** (decided 2026-11-02). A dark header look is a brand row inside the layout, with no logo, not a separate top-level element. This matches chapter 2's header layouts.
- **The scheme CSS printer lives in glowply-builder-patch's `storefront-style` module** (decided 2026-11-02), not glowply-dashboard. It has the stylesheet's new-format gate and ships with it to the authoring site. Store Setup and the import still write the option. Built locally the same day, not shipped.

## Where the code lives

Decided 2026-11-01. The test is whether a piece reaches into Breakdance's internals. Store-facing product logic goes in glowply-dashboard, which already runs on every store and template site. Anything that writes Breakdance's data, overrides its element CSS or changes its builder UI goes in glowply-builder-patch, so every Breakdance upgrade re-checks it.

| Piece | Home | Why |
| --- | --- | --- |
| `glowply-colors.json`, the engine, the checker, the test files and this chapter | glowply-dashboard `template-guideline/colors/` (this folder, moved as-is) | The one shared copy. Store Setup and delivery need it on every store. |
| Store Setup's new Colours path (its save writes the scheme CSS option), hiding the Global Settings colour controls in both panel modes, the badge script, the TranslatePress switchers on tokens | glowply-dashboard | Store Setup, the Global Settings panel and the badge already live there. The TranslatePress changes are filters and CSS, not Breakdance. |
| Delivery: the template-site handler and the store's two import actions (the store action also captures chapter 3's type values) | glowply-dashboard, next to the existing onboarding actions | Template sites (`*.myglowply.com`) and stores both run it. |
| The new `import.js` steps | glowply-builder-patch, onboarding module | The import lives there. |
| The setup tool (module `template-seed`: `glowply/seed-template-colors`, beside chapter 3's type ability and chapter 2's layout ability), the shared Glowply Variables lock, the rename guard, the storefront stylesheet and the scheme CSS printer (module `storefront-style`), the template linter, the MCP guide section | glowply-builder-patch | They write Breakdance's Variables, selectors and global settings, override its element CSS, hook its MCP, or change its builder UI. A `glowply/*` MCP ability survives the agent safety switch, which removes only `breakdance/*` abilities. |
| The WhatsApp button's store-colour preset, the social icons' store-colours mode, and the dark-logo script's `store-scheme-media` fix (`dark-logo.php`) | glowply-elements | Those pieces and their Site Elements settings live there. |
| Chapter 2's new pieces on the colour tokens: AnnouncementBar, StoreContact, PaymentBadges, the bottom nav (`bottom-nav.php`) and the sticky buy bar | glowply-elements (their settings cards: glowply-dashboard) | Where chapter 2 puts each piece. Each runs only on new-format stores. |
| glowply-builder (stock Breakdance) | nothing | No new hook points: the rename guard uses Breakdance's own `breakdance_variables` filter. |

An earlier draft of chapter 2's "Effects on chapter 1" said this chapter gives glowply-elements nothing. That was already out of date on 2026-11-01: the WhatsApp preset and the social-icons mode live there. Chapter 2 now says so too.

**How they connect:**
- **The engine loads by name.** glowply-dashboard registers the engine and `glowply-colors.json` as a script, and builder-patch's import loads it by that name, so there is still one copy.
- **The lock lives in builder-patch.** The setup tool takes it, and so does Store Setup's new save in glowply-dashboard. That save runs only on new-format stores, which have 3.0.1 and builder-patch anyway.
- **The scheme CSS printer lives in builder-patch too** (decided 2026-11-02), in the storefront stylesheet's module: same new-format gate, and it ships with the stylesheet to the authoring site. glowply-dashboard's Store Setup save and the import only write the option it prints.
- **A wiring check runs on every Breakdance upgrade.** The core file names about 160 Breakdance variables and settings: the 96 remapped variables, the 6 composites and the global-settings paths. A builder-patch tool, `tools/check-color-wiring.php`, confirms they all still exist in each new Breakdance release, as one more step in `UPGRADING.md`. It also covers chapter 3's type paths: the global-settings typography and WooCommerce paths, the `--bde-*` line-height variables and the MCP guide filters.

**Order of shipping:**
- **builder-patch needs its own GitHub repo first,** created by you, and it must be registered in WP Pusher on every store, the base clone included, before 3.0.1 ships. That was already true for the 3.0.1 port; these pieces ride along. Check how it actually reaches stores first: in October, glowply-builder lagged behind `main` on stores while glowply-dashboard arrived within a day.
- **The pilot needs 3.0.1 before the fleet does.** The authoring sites need 3.0.1 and builder-patch for the setup tool, and the pilot stores need them for the new import and Store Setup.
- **The glowply-dashboard pieces can land earlier.** They do nothing until a store has a new-format colour file, which only happens on 3.0.1.
- **The glowply-elements pieces are new options,** so they're safe to ship any time. Like every new piece, they run only on new-format stores (see "What the store keeps"): an old-format store has no `--store-*` values for "store colours" to use. Also check how glowply-elements reaches stores: the deploy notes name WP Pusher pulls for glowply-dashboard and glowply-builder only.

## Not built yet

1. **The setup tool** (glowply-builder-patch module `template-seed`). **Built locally 2026-11-02, not shipped**: builder-patch has no repo yet, and nothing is on the test site. It holds the colour ability `glowply/seed-template-colors`, chapter 3's `glowply/seed-template-type`, chapter 2's `glowply/seed-template-layout`, the read-only `glowply/template-seed-status`, the shared Variables lock and the two functions exported for Store Setup (see "Building a template with the MCP"). Tested locally: 102 checks, real two-process lock contention and a byte-equal restore. Not yet run over a live MCP connection or in a live builder (see "Checks still to run"). The seed is built too: `check-colors.mjs --seed`, which now also carries `selectors` and `globalSettings`.
2. **The scheme CSS printer** (glowply-builder-patch module `storefront-style`, `scheme-css.php`; moved from glowply-dashboard, decided 2026-11-02). **Built locally 2026-11-02, not shipped** (see "Wiring into Breakdance" 4). The setup tool's colour ability already writes the option; on stores the import and Store Setup's save write it (items 3 and 4), and they should validate the CSS server-side before saving, since the printer refuses only `</`. Tested locally: function checks, and page renders of home, shop, product, cart, 404, `/ar/` and the builder canvas, logged in and out (exact bytes, straight after Breakdance's CSS, and byte-identical pages wherever it prints nothing). Not yet checked in a real browser or a live builder (see "Checks still to run").
3. **Delivery.**
   - The template-site handler `glowply_template_colors_for_design_library` (glowply-dashboard).
   - The store actions `glowply_onboarding_template_colors` and `glowply_onboarding_store_template_colors` (glowply-dashboard). The second also checks chapter 3's type Variables and captures `glowply_template_type` (chapter 3's Not built yet, "The import's type steps").
   - The new `import.js` steps: the library check, required Variables and selectors imports, storing the file, and binding it at save (glowply-builder-patch).
   - Loading the engine into the onboarding page by its registered name.
   - Clearing `glowply_store_setup_colors` at import, a same-template re-import included (glowply-dashboard).
4. **Store Setup's new path:** endpoint, Colours step, preview, consumer ring (glowply-dashboard). Its save takes the shared Variables lock and joins one save queue with the fonts step (chapter 3).
5. **The rename guard:** the `breakdance_variables` filter and hiding the Edit button (glowply-builder-patch).
6. **Hiding the Global Settings colour controls** on new-format stores, in both panel modes (content and advanced), with no admin bypass (glowply-dashboard).
7. **The Glowply storefront stylesheet**, the "Defaults no setting reaches" table (glowply-builder-patch module `storefront-style`). **Built locally 2026-11-02, not shipped**, as one piece of work with chapter 2's stylesheet list and chapter 3's type rules. It loads only on new-format stores, and maps WordPress block buttons (`.wp-block-button__link`) to the button tokens. Still unbuilt where colours are concerned:
   - the Icon element's solid/outline defaults;
   - the old SVG star and stock-status icons;
   - variation swatches (only with a swatch plugin);
   - styling for bare notices on marker-built pages.
8. **The template linter** and **the colour-wiring check** (glowply-builder-patch `tools/`). The linter reads the built Breakdance data, so it also carries chapter 3's built-data type checks (literal sizes in element controls) and chapter 2's linter rules (its Not built yet, "MCP recipes and linter"). The wiring check also covers chapter 3's type paths.
9. **Store colours for the WhatsApp button and social icons** (glowply-elements): the preset, the mode, the on-button icon and the bubble colours. The first new-format import sets the social mode once (glowply-dashboard's store action).
10. **The badge script** that copies the footer's scheme class (glowply-dashboard).
11. **The dark-logo script** treating `store-scheme-media` (transparent) as dark (glowply-elements `dark-logo.php`).
12. **The TranslatePress switchers on tokens** (glowply-dashboard), new-format stores only:
    - the floater, through the `trp_floating_language_switcher_style_vars` filter;
    - the language switcher element's shortcode switcher, whose inline variables have no filter.
13. **This chapter's rules in the MCP guide section** (glowply-builder-patch module `mcp-guide`). Built locally 2026-11-02, not shipped: `guide.md` carries the colour rules, and the module appends it to the stock guides through stock filters, only where `GLOWPLY_ALLOW_AGENTS` is set. Update it as this chapter changes.
14. **Chapter 2's new pieces on the colour tokens,** as they are built: AnnouncementBar, StoreContact, PaymentBadges, the bottom nav and the sticky buy bar (see "Glowply's own storefront pieces").
15. **Checks still to run:**
    - **First: the cross-site colour-file fetch through cPFence** (see "Test first"). One `*.myglowply.com` store posts to another `*.myglowply.com` site's `admin-ajax.php` with the action `glowply_template_colors_for_design_library`. It needs no handler yet: a request that gets through the firewall gets WordPress's `0` (status 400) for an action it doesn't know, and a blocked one gets a 403.
    - Readable Variable and selector ids in a live builder: the setup tool creates them, html-to-page reuses the selectors by name, and the builder shows and saves them without minting new ids.
    - How edit-post sets a scheme class on a root Section (chapter 2), and that the class survives a save.
    - The WooCommerce global-settings colour paths (`_unconfirmed` in `glowply-colors.json`): write them through the builder, including the two targets listed but not mapped (`destructive_buttons`, `quantity_input`). Then render a checkout page and compare the variables inside `#payment`'s `.bde-global-css-vars` wrapper with the page root.
    - The Star Rating element's partial stars: whether `var()` works in the SVG `stop-color` attribute.
    - Run the colour seed end to end: on an authoring site, then through an import onto a test store. Nothing in the wiring has run on a live site yet.
    - How glowply-builder-patch and glowply-elements actually reach stores (see "Order of shipping").
    - The setup tool over a live MCP connection, and in a live builder: the three button colour paths, which the builder stores as `{breakpoint_base: …}` while the seed writes plain strings (the CSS is the same).
    - The storefront stylesheet and the scheme CSS printer on a real seeded store, by eye and on phones (sections taking the scheme colours); the stylesheet's mask ticks in Firefox and Safari; both in a logged-in live builder canvas; and the printer's `<style>` under LiteSpeed's CSS optimisation on production.

## Open decisions

None. The two choices still left in the 2026-11-01 text, how to handle the Global Settings colour controls and how block buttons get the button colour, were settled on 2026-11-02 (see "Decisions in this draft"). New ones go here.
