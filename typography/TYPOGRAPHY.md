# Typography

Template guideline, chapter 3. **Draft 0.1, 2026-11-01; decisions updated 2026-11-02.** One decision is still open, and it doesn't block building (see "Open decisions"). Nothing in production reads these files yet. The pieces this design depends on that don't exist yet, or are built locally but not shipped, are listed under "Not built yet". When building starts, this folder moves into glowply-dashboard as `template-guideline/typography/`, next to chapter 1 ([Colours](../colors/COLORS.md)). Chapter 2 is the [Base kit](../base-kit/BASE-KIT.md).

| File | What it is |
| --- | --- |
| `glowply-type.json` | The single source of truth: the two font roles, the catalog of 12 fonts with their measured numbers, the type tokens, the rules for a template's type file, the lint for template CSS, and how it all plugs into Breakdance. |
| `template-type.example.json` | What one template ships: its two fonts, weights, line-heights and scale (Naseej's, converted to these rules). |
| `type-engine.js` | The one implementation of the rules. A plain script that runs in node and in the browser, so the checker, the seed and Store Setup all use the same code. |
| `check-type.mjs` | The checker. Checks the catalog, then each template file, and prints what Store Setup would write for every shared pair. With `--seed` it writes what the setup tool stores; with `--lint` it checks the HTML/CSS a template sends to html-to-page. |
| `tools/measure-fonts.html`, `tools/measure-fonts.mjs` | Measure every font in Chrome: how big it looks and how tall its letters reach. |
| `tools/measured.json` | The measurement run the catalog's numbers come from. |
| `tools/type-sheet-gen.mjs`, `tools/type-sheet.html` | The sheet that checks those numbers by eye: every font at its corrected size and minimum line-heights. |

```bash
node template-guideline/typography/check-type.mjs template-guideline/typography/template-type.example.json
```

It prints pass/fail per rule, the size every token comes to on phone, tablet and desktop, and what Store Setup would write for the template's fonts and each shared pair. It also writes `out/<template>-type.html`: the template's fonts and every pair, in Arabic, at phone and desktop sizes.

## The model

1. There are two **font roles**: headings and text. Each is one token: `--store-font-heading` and `--store-font-body`.
2. Fonts come from a **catalog** of 12 Arabic fonts that also include English letters. For each font the catalog holds the weights Glowply loads and two measured numbers: how big the font looks, and how much line-height its letters need.
3. **Sizes** are 9 tokens built on Breakdance's base size and ratio, so they already change per breakpoint. Each size is multiplied by its font's **size factor**, so text looks the same size whatever font fills the role.
4. **Line-heights** and **weights** are tokens too.
5. Templates use **only tokens** for type. When a merchant changes a font, Store Setup rewrites 9 Variables by id, and sizes, line-heights and weights follow with nothing to review.

Names are fixed; values are not. Every template picks its own pair from the catalog. The merchant can keep it, pick a shared pair, or pick any catalog font for either role.

Each size multiplied by its font's size factor is what keeps a design intact through a font change. At the same 16px, Alexandria looks 17% bigger than Tajawal and Markazi Text 22% smaller. Today, switching fonts in Store Setup keeps sizes tuned for the old font.

## Font roles

| Role | Token | Used for | Merchant sees |
| --- | --- | --- | --- |
| Heading | `--store-font-heading` | Titles: the hero, section and page titles, the product page title, h1–h6, the logo text when there is no logo image | خط العنوان, Heading font |
| Text | `--store-font-body` | Everything else: running text and every piece of UI (menus, buttons, prices, chips, badges, labels, fields) | خط النص, Text font |

- **Two roles only.** Store Setup already has two pickers, merchants understand "a font for titles and a font for text", and every extra role adds font files to every page.
- **UI always uses the text font.** Buttons, prices, menus and fields can't move to the heading font. Each size carries its own font's size factor, and the heading font has no small sizes.

## The font catalog

Every template font and every merchant pick comes from this list. Body fonts can fill either role; heading fonts only the heading.

| Font | Roles | Weights | Size factor | Looks like Tajawal 16 at | Min line-height, text / tight | Notes |
| --- | --- | --- | --- | --- | --- | --- |
| Tajawal | text, heading | 400, 500, 700 | 1.000 | 16.0px | 1.60 / 1.35 | The reference. Lightest files (9 KB per Arabic weight). No equal-width digits, no ٫ ٬ and no accented Latin beyond Latin-1. |
| Cairo | text, heading | 400, 500, 700 | 0.929 | 14.9px | 1.65 / 1.45 | Egyptian designer. Equal-width digits. Heavy: Google sends one 120 KB file holding every weight. |
| Almarai | text, heading | 400, 700 | 0.938 | 15.0px | 1.80 / 1.40 | No 500. Heavier Arabic file (31 KB). |
| Alexandria | text, heading | 400, 500, 700 | 0.852 | 13.6px | 1.95 / 1.60 | The biggest-looking face. Naseej's heading font. |
| IBM Plex Sans Arabic | text, heading | 400, 500, 700 | 1.033 | 16.5px | 1.75 / 1.45 | Naseej's text font. Equal-width digits. About 60 KB per weight. |
| Readex Pro | text, heading | 400, 500, 700 | 0.923 | 14.8px | 1.75 / 1.50 | Calm and wide. No equal-width digits. |
| Fustat | text, heading | 400, 500, 700 | 0.993 | 15.9px | 1.60 / 1.45 | Egyptian designers. |
| Noto Kufi Arabic | heading | 700 | 0.872 | 14.0px | 1.90 / 1.55 | Kufi. The heaviest file: 151 KB, every weight in one. |
| Changa | heading | 700 | 0.977 | 15.6px | 1.85 / 1.55 | Square Kufi. Draws shadda with a haraka as a separate mark. |
| El Messiri | heading | 700 | 0.966 | 15.5px | 1.65 / 1.35 | Curved and elegant. Draws shadda with a haraka as a separate mark. |
| Markazi Text | heading | 700 | 1.288 | 20.6px | 1.60 / 1.30 | Classic Naskh. The smallest-looking face. No ٪. |
| Baloo Bhaijaan 2 | heading | 700 | 1.054 | 16.9px | 1.80 / 1.45 | Rounded and playful. |

All 12 are free (SIL Open Font License) and come from Google Fonts. Every one draws both Western and Arabic-Indic digits, and English letters.

**What the numbers are.**
- **Size factor:** the number a size is multiplied by so the font looks as big as Tajawal at that size. It is 1 divided by the average of three ratios of the font to Tajawal: letter height (س ه م), alef height, and the width of a fixed Arabic sentence.
- **Text line-height minimum:** the height of the font's letters in plain and vowelled store text (مجاناً, شحنٌ مجانيٌّ), plus 0.15. Never below 1.6.
- **Tight line-height minimum:** the taller of the font's 400 and 700 letter heights in plain, unvowelled text, plus 0.1. Never below 1.3.

Both minimums round up to 0.05. The text minimum keeps vowelled lines apart; the tight minimum keeps only plain lines apart. With tanween (حديثاً، مجاناً), a two-line heading or button at the tight minimum can bring marks within about 0.1em of the line above in IBM Plex, Almarai, Alexandria and Readex Pro. At 1.3, the letters alone are taller than the line in 14 of the 23 fonts measured, which is why each font carries its own minimum.

**How they were checked.** Two full runs in Chrome gave identical numbers. On the verification sheet (`tools/type-sheet.html`), every catalog font looked the size of Tajawal at its corrected size except Markazi Text, which reads slightly large (open decision 1). No line touched the next, with headings checked unvowelled only. Only Chrome on Windows has been measured; iPhone and Android are unverified (see "Not built yet").

**Measured, not offered.** Eleven more fonts are in `tools/measured.json`:
- Noto Sans Arabic: big files, and nothing it adds over Cairo or Tajawal.
- Rubik: designed for Latin first.
- Mada: looks large and heavy at the corrected size.
- Zain: draws Arabic-Indic digits as Western ones.
- Beiruti: condensed.
- Vazirmatn: no reason to prefer it here.
- Amiri: a 98 KB Arabic file for one weight, and headings need 1.7. Classic now uses Markazi Text.
- Noto Naskh Arabic: Android's own fallback font, so it carries no identity.
- Lalezar: one weight, 67 KB.
- Reem Kufi: draws kaf as keheh, and lacks ٪ ٫ ٬.
- Lemonada: draws shadda as a separate mark, and its Arabic is so large that a 16px design needs 12.5px.

Alan Sans had its files checked but was never measured: it is new, with a heavy English file.

**Adding a font.**
1. Measure it: add it to `tools/measure-fonts.html` and run `node tools/measure-fonts.mjs measured-<date>.json`.
2. Check its files: its weights, both digit sets, how it draws shadda with a haraka, its accented Latin, and the file sizes.
3. Look at it on the sheet.
4. Add it to `fonts` in `glowply-type.json` and run the checker.

## Shared pairs

Store Setup shows these after the template's own pair. Today's five pairs stay, with one change (Classic) and one addition (Playful).

| Pair | Heading | Text | One page's font files |
| --- | --- | --- | --- |
| الأساسي, Essential | IBM Plex Sans Arabic | IBM Plex Sans Arabic | about 124 KB |
| الجريء, Bold | Noto Kufi Arabic | Tajawal | about 188 KB |
| التجاري, Commercial | Cairo | Almarai | about 217 KB |
| الكلاسيكي, Classic | Markazi Text (was Amiri) | IBM Plex Sans Arabic | about 190 KB |
| الهادئ, Calm | Readex Pro | Tajawal | about 122 KB |
| المرح, Playful (new) | Baloo Bhaijaan 2 | Tajawal | about 109 KB |

File sizes count the Arabic and English files that Breakdance's Google link sends for the three faces a page can use (text 400, text bold, heading), with Naseej's weights. A variable font comes as one file holding every weight. Browsers download only the files a page actually uses.

## Tokens

| Token | Job | Who sets it |
| --- | --- | --- |
| `--store-font-heading` | The heading font | Store Setup |
| `--store-font-body` | The text font | Store Setup |
| `--store-title-xl` | The hero title, once per page | fixed |
| `--store-title-lg` | Section titles, page titles, h1 | fixed |
| `--store-title-md` | The product page title, h2, the logo text | fixed |
| `--store-title-sm` | Small headings: the cart drawer title, checkout sections, h3–h6 | fixed |
| `--store-text-xl` | The product page price and order totals: the one number a page makes big | fixed |
| `--store-text-lg` | Lead paragraphs, the one big buy button, place order | fixed |
| `--store-text-base` | Body text and most UI | fixed |
| `--store-text-sm` | Badges, labels, meta, breadcrumbs, the announcement bar | fixed |
| `--store-text-field` | Form fields: text-base, but never under 16 CSS px | fixed |
| `--store-leading-body` | Line-height of running text, and of any clamped or clipped text | Store Setup |
| `--store-leading-ui` | Line-height of text-font UI on one line, or two lines without harakat or tanween | Store Setup |
| `--store-leading-heading` | Line-height of heading-font text | Store Setup |
| `--store-font-heading-weight` | Weight of heading-font text | Store Setup |
| `--store-font-body-strong` | Bold text-font weight: buttons, prices, labels, badges. Regular text is 400. | Store Setup |
| `--store-font-heading-scale`, `--store-font-body-scale` | The two size factors. Used only inside the size tokens. | Store Setup |

"Fixed" tokens hold the same expression on every template and every store, and follow the factor Variables by themselves. Store Setup writes 9 values: the two fonts, the two factors, three line-heights and two weights.

Chapter 1's colour tokens `--store-text` and `--store-text-muted` share the `store-text` prefix with the text sizes. No name is shared, but code that sorts tokens into colour and type must match whole names, not prefixes.

### Sizes

Each size is built from Breakdance's base size and ratio, which Breakdance re-prints at each breakpoint, times the role's factor:

```css
--store-text-base: calc(var(--bde-base-font-size) * var(--store-font-body-scale));
--store-title-lg:  calc(var(--bde-base-font-size) * var(--bde-font-size-ratio) * var(--bde-font-size-ratio)
                        * var(--bde-font-size-ratio) * var(--store-font-heading-scale));
--store-text-field: max(16px, var(--store-text-base));
```

The text sizes are 0.875, 1, 1.125 and 1.375 times the base. The titles are the base times the ratio to the power 1, 2, 3 and 5. There is no power 4: that keeps one dominant hero per page. A template sets a base of 16–18px and three ratios. With Naseej's values (base 16; ratio 1.2 on phones, 1.25 on tablets, 1.33 on desktop), sizes look like this:

| Token | Phone | Tablet | Desktop |
| --- | --- | --- | --- |
| title-xl | 39.8 | 48.8 | 66.6 |
| title-lg | 27.6 | 31.3 | 37.6 |
| title-md | 23.0 | 25.0 | 28.3 |
| title-sm | 19.2 | 20.0 | 21.3 |
| text-xl | 22 | 22 | 22 |
| text-lg | 18 | 18 | 18 |
| text-base | 16 | 16 | 16 |
| text-sm | 14 | 14 | 14 |

With Naseej's ratios, text-xl is bigger than title-sm at every width (22 against 19.2–21.3) and nearly as big as title-md on phones (23.0). That is on purpose: a product page's price is meant to stand out.

Naseej's title sizes sit almost exactly on this scale, which is where the ratios come from. Its 42–52px banner and shop titles fold into title-lg. The rest of Naseej changes to fit the rules:
- its 12–13px text moves up to text-sm, and its 15px text to text-base;
- its line-height-1 UI and 1.25–1.3 titles rise to the minimums;
- its 600 weights become 500.

**"Looks like" px, not CSS px.** The table and every size rule are in what the text looks like in Tajawal. The CSS px differ by font: Alexandria's text-base is 13.6 CSS px and looks like 16. That is why the minimums hold in every font, and why a font change keeps the design's visual size.

- **The factors are absolute** (relative to Tajawal), not relative to the template's own fonts. So a template's base 16 looks like 16 whatever fonts it ships with. A switch also needs no memory of the template's sizes.
- **Fields are the exception.** Phones zoom the page when a field under 16 CSS px is tapped. So fields use `--store-text-field`, which never drops below 16 CSS px, even when a big-looking font would put text-base under it.
- **Multiplying again double-scales.** The factors live inside the size tokens only. They are declared on `:root`, so an override on any element below it does nothing.

### Line-heights

| Token | For | Minimum |
| --- | --- | --- |
| `--store-leading-body` | Paragraphs, descriptions, notices, policy text, reviews, textarea; any clamped or clipped text, like 2-line card titles | the text font's text minimum (1.60–1.95) |
| `--store-leading-ui` | Text-font UI on one line, or two lines without harakat or tanween: menus, buttons, chips, prices, labels, fields, badges. Vowelled UI that wraps («شحن مجاناً لكل المحافظات») uses the body line-height. | the text font's tight minimum (1.35–1.60) |
| `--store-leading-heading` | Heading-font text | the heading font's tight minimum (1.30–1.60) |

- **Heading text never sits in a box that clips.** In Readex Pro, Cairo, Alexandria, Almarai and others, the last line's descenders hang 2–4px below the line box at the heading minimum. In a line-clamped or `overflow: hidden` box they get cut off.
- **Clamped text uses the body line-height.** That keeps plain and most vowelled text inside the box. There are two exceptions, from `clipSafeBody` in `tools/measured.json`:
  - in Readex Pro, marks below the last line can lose about 0.1em;
  - on iPhone, Tajawal's marks above the first line can lose about 0.12em (computed, not seen).

  Both are known limitations for now; the phone check under "Not built yet" should look at them.
- **Never `line-height: normal`.** It ranges from 1.12 to 2.11 between fonts, and in 13 of the 23 measured fonts (7 of the 12 in the catalog) it is shorter than vowelled text. Tajawal's even differs between Windows and iPhone. Fields and buttons need an explicit line-height, because browsers give them `normal`.

### Weights

- **Text fonts load 400, 500 and 700** (Almarai 400 and 700). **Heading-only fonts load 700.**
- **A template picks two weights:** one for headings, and one bold weight for its text font. Each must be a weight its font loads. Regular text is always 400.
- **There is no 600.** Tajawal and Almarai don't have it, and every extra weight is another file on the page.

### When the merchant changes a font

Store Setup always derives the new values from the template's own, never from the previous pick. So switching back and forth never drifts, and picking the template's fonts again restores its exact values.

| Value | Becomes |
| --- | --- |
| Size factor | the new font's catalog factor |
| Line-height | the new font's minimum, plus the room the template left above its own font's minimum, never above 2.4. Naseej's text is 1.8 on IBM Plex (minimum 1.75), so on Tajawal (minimum 1.60) it becomes 1.65. |
| Weight | the nearest weight the new font loads; a tie goes heavier; the bold text weight never falls to 400 |

## Language

- **Arabic, right to left, at `/` is the default** (chapter 2). English is optional at `/en/`. Templates are authored in Arabic, so a new-format import implies Arabic. The import sets Arabic as the default only on a store's first import, at onboarding; a Template Library re-import never changes a store's default language (decided 2026-11-02).
- **One font per role covers both languages.** Every catalog font includes English letters, so there is no separate English font at launch (see "Decisions in this draft").
- **Language-specific type keys on `:lang(ar)` or `:lang(en)`,** never `[dir=rtl]`. WordPress adds `dir` only when its Arabic language file is installed.
  - **Templates** write it on the class (`.title:lang(en)`), which html-to-page keeps attached to the class.
  - **Glowply's own token overrides** sit on `html:lang(…)`. The tokens are declared on `:root`, and a custom property is resolved where it is declared, so an override lower down would do nothing.
  - **Such an override beats the store's own value,** because `html:lang()` is more specific than `:root`. So it may only touch tokens Store Setup doesn't own. A per-language value for a font, factor, line-height or weight would have to be a Variable of its own that Store Setup writes.
- **Glowply sets `font-synthesis: none` on Arabic pages.** The browser then never fakes italics or bold. A slanted Arabic fake looks broken.
- **Digits and currency are chapter 2's decision** (decided 2026-11-02). Western digits everywhere, with "," for thousands. The label follows the number after a space: «ج.م» for EGP, «ر.س» for SAR, «د.إ» for AED (`1,000 ج.م`). Arabic-Indic digits are not offered at launch. What fonts add to it:
  - Every catalog font draws both Western and Arabic-Indic digits.
  - Tajawal lacks the Arabic decimal and thousands marks ٫ ٬, and Markazi Text lacks ٪. These matter only for Arabic-Indic number formatting, which launch doesn't use.
  - Equal-width Western digits: Cairo, IBM Plex and Noto Kufi always have them; Alexandria, Fustat and Baloo only with `font-variant-numeric: tabular-nums`; Tajawal, Almarai, Readex Pro, Changa, El Messiri and Markazi never. So don't design price columns that depend on digits lining up.
  - Inside Arabic text, IBM Plex swaps in its own Arabic-style Western digit shapes. Every price now sits in Arabic text as Western digits before «ج.م», so check how it looks before relying on it for prices (a check under "Not built yet").
- **Accented Latin beyond Latin-1.** Tajawal and Almarai don't have it (Turkish, Polish or Czech letters). English product names with those letters fall back to the phone's font; Egyptian stores rarely need them.

## Font files and loading

**Decided: fonts come from Google through Breakdance's own link, unchanged.** Glowply adds no font files and no loading code.

- **What Breakdance asks for:** every weight and axis of each font in use, with `display=swap`. Tajawal, Almarai and IBM Plex come as one file per weight, so a page loads only the weights it uses. The other nine come as one variable file holding every weight: Cairo's is 120 KB, Noto Kufi's 151 KB.
- **What one page loads:** 109–217 KB with the shared pairs and 184 KB with Naseej's pair (the pairs table above). The checker prints it for every template.
- **How it loads:** the link is an ordinary stylesheet in the page head, so the page waits for fonts.googleapis.com before it shows, and the files need a second connection to fonts.gstatic.com. Each new connection took about 0.3 s in one desktop test; phones were not measured.
- **Store Setup** keeps its own Google link for its preview. The new path builds that link from the catalog: all 12 fonts, with the weights in `glowply-type.json`. Today's font map (`glowply_store_setup_font_catalog()` in glowply-dashboard's `store-setup/store-setup.php`, lines 1477–1483) has only the old seven, Amiri included. It also asks for other weights: 600 for IBM Plex, Cairo and Noto Kufi, and 300–600 for Readex Pro, with no 700.
- **What shows before the files arrive:** sizes carry the web font's factor, so the fallback font shows at a size tuned for another font. That is up to about 30% off for Markazi Text or Alexandria, with a visible jump at the swap, and it matters on slow mobile connections. Fallback faces adjusted to each font's size would need a change to how Breakdance prints the font stack, so they are left out at launch.

**Measured and not taken (2026-11-01).** KB per page:

| | Naseej | Essential | Bold | Commercial | Classic | Calm | Playful |
| --- | --- | --- | --- | --- | --- | --- | --- |
| As is | 184 | 124 | 188 | 217 | 190 | 122 | 109 |
| Exact weights, or self-hosted | 150 | 124 | 90 | 126 | 162 | 62 | 79 |

- **Ask Google for the exact weights.** `breakdance_google_fonts_url` can rewrite the storefront link to ask only for the weights the store uses. A single weight then comes as a static file. It is the smaller change, but it covers the storefront only and keeps both Google connections.
- **Self-host.** Google's static files, unchanged, from glowply-dashboard (about 834 KB for the catalog), re-pointed with `breakdance_register_font`. It also removes the Google connections and lets the main Arabic files be preloaded. Customer stores are behind Cloudflare, which already caches their static files at the edge. The Open Font License allows hosting files as Google serves them; changing them makes a "modified version", and IBM Plex and Readex Pro reserve their names.

## Building a template with the MCP

**Before you build** (after chapter 1's colour seeding):
1. Pick the template's pair from the catalog, and write its type file (see "A template's type file"). Pass `check-type.mjs` with no failures, and make the seed: `node check-type.mjs my-template.json --seed type-seed.json`.
2. Call the setup tool's type ability, `glowply/seed-template-type` (MCP tool `glowply-seed-template-type`; built locally 2026-11-02, not shipped), with that seed. The setup tool is one glowply-builder-patch module, `template-seed`, with three abilities: `glowply/seed-template-colors` (chapter 1), `glowply/seed-template-type` (this chapter) and `glowply/seed-template-layout` (chapter 2's layout tokens), plus a read-only `glowply/template-seed-status`. They are registered only where `GLOWPLY_ALLOW_AGENTS` is true and Breakdance's MCP module is loaded. The three writing abilities take the shared Glowply Variables lock (How Store Setup uses this, step 5). The type ability:
   - creates the 18 type Variables with fixed ids;
   - writes the base size and the three ratios;
   - writes the typography links in Breakdance's global settings (see "Wiring into Breakdance"): 33 paths in all, with the base size and ratios;
   - writes nothing else on the store side: `glowply_template_type` stays the import's job. Like the other seed abilities, it records what it wrote (type file included) in the authoring-site option `glowply_template_seed`, which the import never reads.

   It checks everything before the first write, and any refusal writes nothing. `dry_run` shows what it would write. Re-running the same seed changes nothing and adds no revision.

   `saveVariables()` replaces the whole list. So each ability reads the current Variables fresh, upserts only its own ids, and keeps every other id: the colour and layout tokens and everything else.

   **Global settings follow the same rule.** Each ability writes only its own leaf paths and deep-merges them into the current settings by path. It never replaces a whole subtree, because the colour and type abilities write into the same objects: `buttons.primary.typography.color` (colours) sits beside `buttons.primary.typography.typography.custom.customTypography.fontWeight` (type), and `woocommerce.other.sale_badge.background` beside `woocommerce.other.sale_badge.font_size`.
3. Check the result: call `get-css-variables` and check that every type token exists with its id equal to its css name, and that `glowply/template-seed-status` shows the `type` part with no missing, renamed, changed or shadowed Variables and no differing global-settings paths (the layout seed still follows, so the problems list names it until then). Seed before building any page:
   - a page built before seeding keeps raw, unlinked `var(--store-*)` values;
   - a template `:root` value for a `store-*` name, imported first, becomes a Variable with a random id that clashes with the fixed one.

**While you build:**
- **Every text style is four separate properties** from the tokens, or inherited: `font-family`, `font-size`, `font-weight`, `line-height`.
  - Text elements inherit the text font from Breakdance's body setting.
  - h1–h6 inherit the heading font, size, weight and line-height from global settings.
  - So most rules only need a size, a weight and a line-height.
- **Ignore the MCP guides' type advice.** They name Google fonts in `font-family`, use the `font` shorthand, uppercase and letter-spacing, and say nothing about Arabic.
- **Lint before every html-to-page call:** `node check-type.mjs --lint page.html`.
- **Don't restate sizes in `@media`.** The tokens already change per breakpoint, and html-to-page imports only exact breakpoints anyway.

The content of a banner, sent to html-to-page into a root Section (chapter 2's recipe), so no `<section>` wrapper:

```html
<span class="eyebrow">مفروشات البيت</span>
<h2 class="banner-title">أوضة نوم على ذوقك</h2>
<p class="banner-lead">اختار اللي يناسبك من المفارش والأغطية.</p>
<h3 class="banner-note">افتح أي منتج وشوف صوره وتفاصيله وسعره قبل ما تطلب.</h3>
<a class="banner-cta" href="/shop/">شوف كل المنتجات</a>
<style>
.eyebrow { font-size: var(--store-text-sm); font-weight: var(--store-font-body-strong); line-height: var(--store-leading-ui); }
.banner-title { font-size: var(--store-title-lg); }     /* an h2: font, weight and line-height come from global settings */
.banner-lead { font-size: var(--store-text-lg); line-height: var(--store-leading-body); }
.banner-note { font-family: var(--store-font-body); font-size: var(--store-text-base); font-weight: 400;
               line-height: var(--store-leading-body); display: -webkit-box; -webkit-line-clamp: 2;
               -webkit-box-orient: vertical; overflow: hidden; }   /* an h3 in the text font: set the family */
.banner-cta { font-size: var(--store-text-base); font-weight: var(--store-font-body-strong); line-height: var(--store-leading-ui); }
</style>
```

The copy follows chapter 2's honesty rules: no delivery, payment or business claims, and links only to `/shop/` or pages the template itself ships, never to a category or product (decided 2026-11-02). The lint passes it with 0 fail and 0 warn.

Product cards are the native loop card (chapter 2); their title, price and badge type come from the global settings and the storefront stylesheet, not from template CSS.

**Which token each part uses:**

| Part | Size | Font | Weight | Line-height |
| --- | --- | --- | --- | --- |
| Hero title | title-xl | heading | heading | heading |
| Section and page titles, h1, related products, 404 | title-lg | heading | heading | heading |
| Product page title, h2, logo text, order-received heading | title-md | heading | heading | heading |
| Cart drawer title, checkout sections, h3–h6 | title-sm | heading | heading | heading |
| Lead paragraph (hero, banners) | text-lg | text | 400 | body |
| Running text, notices, policies, reviews, empty states | text-base | text | 400 | body |
| Card title (2-line clamp) | text-base | text | 400 | body |
| Menu and footer links, chips, filters, item names | text-base | text | 400 | ui |
| Buttons, card and cart prices, tab labels, footer column titles | text-base | text | bold | ui |
| The buy button, place order | text-lg | text | bold | ui |
| Product page price, order totals | text-xl | text | bold | ui |
| Sale badge, field labels, eyebrows, count bubbles | text-sm | text | bold | ui |
| Announcement bar, breadcrumbs, meta, struck price, bottom-nav labels, copyright | text-sm | text | 400 | ui |
| Fields (input, select, textarea) | text-field | text | 400 | ui (textarea: body) |

Count bubbles at text-sm need a bubble of at least 22px. Any UI row that can wrap onto two lines with harakat or tanween takes the body line-height instead of ui.

## Rules for templates

A template **must**:

1. Set `font-family`, `font-size`, `font-weight` and `line-height` only from the type tokens, as separate properties. The only other values allowed are `inherit`; `400` or `normal` for weight; and `1em` or `100%` for size.
2. Use only catalog fonts, each in a role it allows.
3. Put heading-font text on title sizes and text-font text on text sizes. All UI uses the text font.
4. Use the body line-height for running text, for anything clamped or clipped, and for UI that wraps with harakat or tanween. Use the UI line-height for other one- or two-line UI, and the heading line-height for headings. Heading text never sits in a box that clips, and a clamped class sets its line-height itself.
5. Give fields `--store-text-field` and an explicit line-height.
6. Keep its type file within the limits: base 16–18px, the ratios in range, every line-height at or above its font's minimum, and weights its fonts load.
7. Key language-specific type on `:lang()` written on the class (`.title:lang(en)`), never on `[dir]`.
8. Write each class once per breakpoint, with all its properties in that one rule, and never give type to a comma list. html-to-page keeps only the last rule for a selector, and turns a comma list into separate selectors.
9. Pass `check-type.mjs` with no failures, for its type file and (`--lint`) for every page it sends to html-to-page.

A template **never**:

10. Names a font, declares a font variable in `:root`, or loads font files (`@font-face`, `@import`).
11. Sets a type token's value, in CSS or with `insert-css-variables` / `set-element-variable-overrides`. Glowply owns them: the type file sets them, and the setup tool writes them.
12. Uses `letter-spacing`, `word-spacing`, `text-transform`, italics, justified text, or opacity on text. Each breaks Arabic or the English pages that share the CSS.
13. Uses `line-height: normal` or a literal line-height.
14. Puts `!important` on a type property. It moves the property out of the builder's controls into unlinked custom CSS.
15. Restates font sizes in `@media`.
16. Touches Breakdance's typography in the builder: global fonts, base size, ratio, per-tag settings, typography presets, or the font controls in Global Settings. The setup tool owns them, and templates use no typography presets.
17. Uses `text-align: left` or `right`. Use `start` and `end`, which follow the page direction.

## A template's type file

```json
{
  "format": "glowply-template-type/0.1",
  "template": "naseej",
  "fonts": { "heading": "gfont-alexandria", "body": "gfont-ibmplexsansarabic" },
  "weights": { "heading": 500, "bodyStrong": 500 },
  "leading": { "body": 1.8, "ui": 1.45, "heading": 1.6 },
  "scale": { "base": 16, "ratio": { "desktop": 1.33, "tablet": 1.25, "phone": 1.2 } }
}
```

- **`template`:** the same id as the template's colour file.
- **`fonts`:** catalog slugs (Breakdance's own `gfont-` names).
- **`weights.heading`:** a weight the heading font loads. **`weights.bodyStrong`:** a weight above 400 that the text font loads.
- **`leading`:** at or above each font's minimum. The room left above the minimum is the template's taste, and it carries over when fonts change.
- **`scale`:** the base (16–18) and one ratio per breakpoint:
  - desktop (above 1023px) 1.2–1.414;
  - tablet (768–1023px) 1.15–1.333;
  - phone (767px and below) 1.15–1.25.

  A ratio never grows as the screen narrows.

The type file isn't delivered to stores. Its values travel as the template's Variables and global settings, which the import already copies.

## How Store Setup uses this

1. **Which template.** Chapter 1's colour file decides whether a template is new-format, before the import writes anything. On a new-format import, the store action that saves the colour file also:
   - checks that all 18 type Variables arrived, by id;
   - copies the 9 Store Setup values into `glowply_template_type` (`{template, values, captured_at}`), bound to the template id, as plain values (slugs and numbers).

   That copy is "the template's fonts". It is never taken later, because the merchant may change fonts in the builder first. The Variables alone can't be the test for new-format: a store's old `store-*` Variables survive an import that skips the Variables.

   **Type is new-format only when both hold:** the colour file is new-format and all 18 type Variables arrived. A template built for colours before this chapter has no type Variables. Its store stays on today's font path: nothing is captured, the Text & fonts step uses today's code, the `!important` printer stays on, and the storefront stylesheet's type rules fall back to Breakdance's own values (see "The storefront stylesheet"). The import logs the mismatch. Apart from the fixes in step 9, old-format stores stay on today's code for everything in this chapter (decided 2026-11-02).
2. **The Text & fonts step.**
   - **First card: «خطوط القالب», Template fonts,** with the hint «الخطوط اللي القالب اتعمل بيها» ("The fonts this template was designed with"). It shows on desktop and phone. It replaces today's desktop-only reset chip, which can't really restore a template's fonts.
   - **Then Glowply's shared pairs,** minus any whose fonts don't allow their roles.
   - **Then the two pickers,** listing only the catalog fonts allowed for that role, each with its note.

   The strings are approved as written (2026-11-02): «خطوط القالب» and its hint, the pair names and the font notes in `glowply-type.json`.
3. **Preview.** Inject `engine.css()`, the 9 values on `html:root`, into the preview frame on load and on every pick. The font files come from Google through Store Setup's own link, rebuilt from the catalog: all 12 fonts with their catalog weights. Today's link covers only the old seven (see "Font files and loading").
4. **Save.** This is a new endpoint, `POST glowply/v1/store-setup/type`; the old one stays for old templates.
   - The browser computes the values with `engine.values(engine.fromValues(captured), choice)`, where `captured` is `glowply_template_type.values`; there is no type file on a store.
   - PHP repeats `engine.validateValues()`: every value present, catalog fonts in their roles, factors equal to the catalog's, weights the fonts load (bold above 400), line-heights between the font's minimum and 2.4. The engine caps a switched line-height at 2.4, so a valid template never produces a value the save refuses.
   - Under the shared lock (step 5), it clears the cached copies, reads the raw Variables and collections fresh, and replaces only the 9 Store Setup ids, keeping everything else. Then it calls `saveVariables()`, which replaces the whole list and regenerates the CSS. No value may contain a literal `{}`, which `saveVariables()` turns into null.
   - The choice goes into `glowply_store_setup_type` (`{template, pair, heading, body, at}`), ignored when its template id doesn't match.
   - It writes no global settings and no presets, and no `!important` rule.
5. **One lock and one queue, shared with colours.** Both steps now write the same Variables option, and Store Setup flushes all savers together (on a step change, leaving, retrying, closing).
   - On the server, a Glowply lock uses the same option row as Breakdance's MCP design lock (`breakdance_mcp_design_lock`), so it also waits for agent writes where those are on. Built locally 2026-11-02, not shipped: `glowply_bp_with_variables_lock()` in builder-patch's `template-seed` module, re-entrant, handing over to Breakdance's own lock where the MCP is loaded. Store Setup runs its write inside it, through `glowply_bp_upsert_variables()` or its own fresh read and `saveVariables()`. After 15 s of waiting it returns `glowply_variables_busy`, and the save retries.
   - In the browser, the colour and font savers join one queue (not built).

   Breakdance's MCP design lock exists only while the MCP module is loaded, so on its own it gives no lock on merchant stores, where the MCP is off. Chapter 1's Colours step and all three setup abilities take the same shared lock.
6. **No warnings.** The engine keeps sizes, line-heights and weights right for every catalog font.
7. **Builder controls.** On new-format stores, three places in the builder can unlink the tokens:
   - **Global Settings' heading and body font controls:** a change replaces the token link with a fixed font. Hide them in both of the Global Settings panel's modes, content and advanced (`glowply_gs_panel_mode`), because the shop owner can switch to advanced. There is no admin bypass: it is a site-wide setting (decided 2026-11-02).
   - **The builder's Brand → Typography panel:** picking a pair there writes fixed fonts into the same two settings and into the button font. Hide it too, if store owners can reach it (unverified).
   - **The Variables panel:** renaming a token breaks it; chapter 1's rename guard covers this.

   Value edits made in the Variables panel are overwritten by the next Store Setup save, as with colours.
8. **Re-import.** The import overwrites the Variables, so an earlier choice no longer describes the store. The import's final save and its store action delete `glowply_store_setup_fonts` and `glowply_store_setup_type` (and chapter 1's `glowply_store_setup_colors`). A re-import never changes the store's default language (see "Language").
9. **Old library templates keep today's path,** with three fixes:
   - `glowply_store_setup_fonts` gets bound to the template;
   - the import clears it;
   - its `!important` printer stands down on stores whose type is new-format.

   Today that option survives every re-import, and its rule would flatten a token template's fonts.

## Wiring into Breakdance

This rests on four checks, all 2026-11-01:
- a code reading of stock Breakdance 3.0.1;
- a read-only PHP run of its Variables, global-settings and font code;
- a standalone run of the html-to-page converter;
- a headless-Chrome test of the size mechanism: the ratio re-printed per breakpoint on `:root`, and overrides below `:root` doing nothing. It ran an earlier form of the expressions, with `max()` floors.

Nothing has run in a live builder or store yet. `glowply-type.json` → `breakdance` holds the exact paths and value shapes.

### 1. Variables

- **One Variable per token,** in the Glowply collection, with id = css name = label (`store-text-base`), created by the setup tool. Chapter 1's rename guard covers them.
- **Types follow Breakdance's pickers.** A picker lists only Variables of its control's type, and line-height is a unit control.

  | Tokens | Type | Stored value |
  | --- | --- | --- |
  | The two fonts | `font_family` | the catalog slug, `"gfont-tajawal"` |
  | The factors and weights | `number` | `1.033`, `700` |
  | The line-heights | `unit` | `{"number": "1.8", "unit": "custom", "style": "1.8"}` |
  | The sizes | `unit` | the same shape, with the expression as `style` |

- **Breakdance prints each value's `style` as written,** as `--name: value;` on `:root` in `variables.css`, which loads after its global-settings CSS. A unit value without `style` corrupts that file.
- **A font Variable must hold a slug.** A family name prints but loads nothing. Every `font_family` Variable loads its font on every page, so only the two role tokens are fonts; the catalog is never stored as Variables.
- **Every type Variable holds one value, never per-breakpoint values.** The sizes follow Breakdance's ratio by themselves, and Store Setup can rewrite a value without keeping a keyed shape.
- **Breakdance resolves `{var-store-*}` links everywhere it renders CSS:** element properties, classes, global settings and presets.
- **A link to an id that doesn't exist prints nothing.** h1–h6 then silently fall back to the text font. So the setup tool and the import check every id. The builder canvas shows a broken link as raw text while the storefront drops it, so checks read the storefront's CSS, not the canvas.

### 2. Global settings

The setup tool's type ability writes these once per template, as links. It writes only these leaf paths, deep-merged by path, and never replaces a whole subtree: chapter 1's colour ability writes into the same objects (see "Building a template with the MCP", step 2).
- **Fonts:** the heading and body fonts → `{var-store-font-heading}`, `{var-store-font-body}`.
- **Scale:** the base size and the ratio per breakpoint, from the type file.
- **Body text:** size → text-base, line-height → body.
- **All headings:** line-height → heading, weight → heading weight. h1 → title-lg, h2 → title-md, h3–h6 → title-sm, at the base breakpoint only (the tokens carry the responsiveness).
- **Line-height lives at `customTypography.lineHeight`.** Breakdance 3.0.1 still reads the older `customTypography.advanced.lineHeight`, but marks it deprecated, and the builder then shows a "Line Height (deprecated)" control.
- **Buttons, primary and secondary:** line-height → ui, weight → bold.
- **WooCommerce sizes:** small → text-sm, standard and medium → text-base, large → text-lg, all in the text font; extra large → title-md in the heading font. Weights: normal → 400, medium and heavy → bold.
- **The sale badge:** size → text-sm, weight → bold. Breakdance sizes it like standard text.
- **No typography presets.** An element pointing at a preset id that doesn't exist on a store silently gets nothing, and Store Setup's preset retargeting goes away with them.
- **No per-breakpoint heading sizes.** They print as tag rules and freeze Breakdance's heading variables.

Without these links, Breakdance's own defaults break the rules: WooCommerce's small text comes to 12px at ratio 1.33, and a card's price is 28px in the heading font.

These links set the text-font case. Breakdance reuses each WooCommerce size for headings too, so the storefront stylesheet (below) puts the WooCommerce headings back on the heading font. With both, WooCommerce matches "Which token each part uses".

**Verification:** the PHP run rendered the two font links, a body line-height, and the all-headings weight and line-height. The heading and body size links, the buttons and WooCommerce were read from code only.

**Weights are written as data.** Breakdance's weight controls are dropdowns; one becomes linkable by clicking only when its own font is a variable font, and these inherit theirs. The run showed a written `{var-store-font-heading-weight}` prints `font-weight: var(--store-font-heading-weight)`. What the dropdown shows for it in the builder is unverified.

### 3. The storefront stylesheet

Chapter 1's Glowply storefront stylesheet, the builder-patch `storefront-style` module (`assets/storefront.css`; built locally 2026-11-02, not shipped), also carries the type rules no setting reaches.
- **Scope:** Breakdance and WooCommerce overrides only (decided 2026-11-02). Glowply's own pieces style themselves (see "Glowply's own pieces" below).
- **Where it applies:** only on new-format stores, as chapter 2 decided on 2026-11-02 for every new kit piece: the module prints it where `glowply_template_colors` holds a colour file with status `authored` or `imported`, never in wp-admin (filter `glowply_storefront_style_enabled`). Old-format stores stay on today's code, byte for byte. Every type token in it falls back to Breakdance's own value, so a store whose type isn't new-format (How Store Setup uses this, step 1) keeps today's type, except notices, which go to regular weight. The rules that need no token (`font-synthesis`, variation values, start alignment, no uppercase) apply on every new-format store.
- **How it wins:** it prints through Breakdance's own default-stylesheets list, straight after Breakdance's WooCommerce CSS, on the storefront and in the builder canvas, with selectors at least as specific as Breakdance's. Variables go on `:root:root`, so they beat the global-settings CSS.
- **The full list is in `glowply-type.json` → `breakdance.storefrontStylesheet`,** with Breakdance's line numbers; `storefront.css` cites its entries by index. The stylesheet carries every entry except two, SiteLogo's fallback and the TranslatePress switcher, which are Glowply's own pieces: they stay in the list, marked `movedTo` their owning plugins. The mini-cart drawer title is also left out of the small-headings rule (below).

In short:
- **Arabic pages:** `html:lang(ar) { font-synthesis: none; }`.
- **Breakdance's hard-coded line-heights, pointed at tokens:**
  - WooCommerce's paragraph line-height → body;
  - WooCommerce's "heading" line-height → **ui**, because most of what uses it is text-font UI: every price, the sale badge, mini-cart prices and quantities;
  - buttons → ui;
  - field labels, shipping and payment labels and the mini-cart counter (line-height 1 today) → ui.
- **WooCommerce's headings back on the heading font.** WooCommerce's large size, in the text font at weight 400, also drives its small headings: the mini-cart drawer title, checkout sections, order and customer details titles. Those go to the heading font, title-sm, the heading weight and line-height. The mini-cart drawer title gets them from `.bde-h6` plus the type seed instead of the stylesheet: it also carries Breakdance's h6 class, which the seeded global settings put on the same tokens (h3–h6, above). Without type tokens it keeps Breakdance's h6. WooCommerce's big headings (related and upsells, cart totals, the product title) get the heading weight and line-height, and related and upsells go to title-lg. Loop product titles go to text-base with the body line-height.
- **Prices:** loop-card prices → text-base, the single-product price → text-xl (WooCommerce sets every `.product .price` large), struck prices → text-sm, order totals → text-xl in bold.
- **Variation values** in the cart, mini-cart and orders: `word-break: break-all` → normal, with `overflow-wrap: anywhere` and the ui line-height. Breaking anywhere splits Arabic words and breaks their joining.
- **Fields → `--store-text-field`, with the ui line-height (textarea: body).** This covers three sets:
  - Breakdance form fields read `--bde-form-font-size`;
  - WooCommerce fields read WooCommerce's standard size on Breakdance's own field selectors;
  - any other field gets the size of the text around it.

  All of these come to text-base, which is under 16 CSS px whenever the text font's factor is below 1, and phones zoom below 16.
- **Physical alignment:** WooCommerce's `text-align: left`, on 12 rules, → start. Breakdance's WooCommerce CSS has no right-to-left version.
- **Uppercase and letter-spacing:** WooCommerce's on the sale badge, table heads and mobile cart labels → none.
- **Notices:** back to regular weight.
- **WordPress block buttons** (`.wp-block-button__link`): mapped to the button tokens, the same as Breakdance's buttons: text-base, the bold weight and the ui line-height, beside chapter 1's button colours (decided 2026-11-02). Breakdance's block-CSS bloat option isn't used. Block buttons arrive only in imported or pasted content, because glowply-dashboard forces the classic editor. WordPress gives them `inherit`, so these tokens carry no fallback, and a size set on the block itself still wins.

**Glowply's own pieces** are not in the stylesheet. Each sets its type in its own code (neither is built yet):
- **The SiteLogo text fallback** (hard-coded 22px, 700) → title-md in the heading font, with the heading weight and line-height, in SiteLogo's own `default.css` (glowply-elements). SiteLogo runs on every store, so today's 22px and 700 stay as the fallback where the type tokens don't exist.
- **The TranslatePress switcher** (a hard-coded 14px system font, line-height 1.2) → text-sm in the text font, with the ui line-height, in glowply-dashboard. TranslatePress takes chapter 1's colours through the `trp_floating_language_switcher_style_vars` filter (glowply-dashboard). Its `--font-size` can go through the same filter, but that filter reaches only the floating switcher, and the font and line-height are hard-coded in Glowply Translate's CSS. So the rest, the shortcode switcher included, needs a small rule beside that filter.

### 4. Font loading

Nothing to wire: fonts load through Breakdance's own Google link (see "Font files and loading"). Two hooks would serve a later change; no Glowply plugin uses either.
- **`breakdance_register_font`** runs for every font Breakdance registers. Returning a changed entry keeps the `gfont-` slug and swaps its file dependency to Glowply's stylesheet. The fonts stay in the builder's pickers, and the canvas links the same stylesheet (traced in code, not watched).
- **`breakdance_google_fonts_url`** can drop or rewrite the Google link, but only on the storefront. The builder canvas builds its own Google links.

### 5. What html-to-page does with type

- **Only a lone token links.** A declaration whose whole value is `var(--x)`, with no fallback, where `--x` is a known Variable, becomes a link in the native control. Anything else is kept as an unlinked custom value: a fallback, `calc()`, `clamp()`, an unknown variable. That is why every value is a single token.
- **Custom CSS.** The `font` shorthand, `font-synthesis`, `font-feature-settings`, `font-variant-*`, `word-spacing` and anything with `!important` go into the selector's custom CSS as written. There they work, but they don't link and the builder can't show them.
- **Stacks are cut.** A `font-family` stack keeps only its first family.
- **`:root` declarations become Variables.** A font name there becomes a font Variable, which loads that font on every page. A template's `:root` value for an existing `store-*` name is dropped silently: imports never change an existing Variable.
- **One rule per selector per breakpoint.** A second rule for the same selector at the same breakpoint replaces the first. A comma list becomes separate custom selectors, not the classes it names.
- **No checks on keywords.** `text-transform`, `font-style` and `text-align` are stored as written. Breakdance's alignment buttons have no start or end, so a `start` shows no active button in the builder (unverified).
- **Media and font files.** `@media` imports only on an exact built-in width: 1119, 1023, 767 or 479px, as `max-width`. `@font-face` is skipped with a warning, and `@import` is dropped silently.
- **`:lang()` on a class** (`.title:lang(en)`) stays attached to the class, with linkable properties.

### 6. The MCP guides

The stock guides teach the opposite of these rules. Their examples use the `font` shorthand 461 times, letter-spacing 48 times and uppercase 42 times. They name Latin display fonts and never mention Arabic or right to left.

- **A glowply-builder-patch module adds a Glowply type section** through stock filters, with no hook point: `breakdance_mcp_instructions` (a short banner before get-instructions, the full guide after it), `breakdance_mcp_server_description` (the short primer), `breakdance_mcp_ecommerce_instructions` (get-ecommerce-instructions: skip the stock design pass's global colours, fonts, buttons and WooCommerce styles) and `wp_register_ability_args` (html-to-page's own description, plus one-line guards or "don't use" notes on the tools that would unlink the tokens). It is the `mcp-guide` module, built locally 2026-11-02, not shipped.
- **The section must say it overrides the skills on type.** get-instructions says skills win on design.
- **It reaches only sites with `GLOWPLY_ALLOW_AGENTS`,** which are the template-authoring sites.
- **The same section can carry chapter 1's colour rules.** The built one does.

## What the checker covers

- **The catalog:** every font's slug, roles, weights, factor, minimums and file sizes; every pair's fonts in roles they allow; no font that detaches harakat as a text font.
- **Format checks** on the template file: the template id, catalog fonts in allowed roles, weights the fonts load, line-heights, base size and ratios in range. These are the `engine.validate()` rules the seed relies on. On a store, the same bounds run on the captured values through `engine.validateValues()`.
- **Every catalog font in each role:** a warning when a switch would have to cap a line-height at 2.4.
- **Minimums at every breakpoint**, in looks-like px:
  - text-base at least 16, the smallest size at least 14;
  - title-sm above text-lg;
  - fields at least 16 CSS px;
  - each line-height at or above its font's minimum.
- **What Store Setup would write** for the template's fonts and each shared pair, and how many KB of font files one page would load through Breakdance's Google link.
- **The preview page**, which shows all of them in Arabic at phone and desktop sizes.
- **`--lint`** on a page's HTML/CSS. It fails:
  - font names, the `font` shorthand and literal sizes, line-heights or weights;
  - letter- and word-spacing, `text-transform`, italics and justified text;
  - `left`/`right` alignment;
  - `@font-face` and `@import`;
  - any `--store-*` value, and properties Glowply owns (`font-synthesis`, `font-feature-settings` and others);
  - a `:root` value that names a font, judged by the value as html-to-page does, whatever the variable is called;
  - `!important` on a type property;
  - a selector given two rules at the same breakpoint, counting `screen and (max-width: 767px)` and `(max-width: 767px)` as one;
  - any line-height but the body one on clamped or clipped text, and a clamped class used on h1–h6 with no line-height of its own.

  It warns on:
  - sizes restated in `@media`;
  - `[dir]` type rules;
  - comma lists with type;
  - a `:root` bare word that may name a font;
  - opacity on text;
  - a heading font with a text size, or the reverse (a class used only on h1–h6 counts as the heading font);
  - a clamped class with no line-height;
  - inline styles, which html-to-page drops.

  An HTML file's markup tells the lint which tags each class sits on. A `.css` file is linted as a stylesheet.

The Naseej example passes. Not covered yet: the built Breakdance data (an element whose font-size control holds a literal). That is chapter 1's template linter, which reads the built data.

## Decisions in this draft

- **Two roles, heading and text**, with all UI in the text font.
- **A curated catalog of 12 fonts.** Templates and merchants pick only from it, because a font without measurements can't be switched away from safely.
  - Six of Store Setup's current seven stay.
  - Six join: Alexandria (Naseej's), Fustat (Egyptian), Markazi Text (Classic), Baloo Bhaijaan 2 (Playful), and Changa and El Messiri (heading only).
  - Amiri leaves, and Markazi Text takes the Classic pair (decided 2026-11-01). Amiri is the better-known Naskh, but its Arabic file is 98 KB for one weight and its headings need 1.7 line-height. Markazi Text's file is 40 KB and its headings need 1.3. Old-format stores keep Amiri, because their Text & fonts step runs today's code.
- **A text-xl size** (1.375 × base, looks 22px) for the product page price and order totals: the one number a page makes big. It is a text-font size, so the price keeps the text font's factor.
- **Absolute size factors,** measured against Tajawal. A size token looks the same in every font, minimums hold everywhere, and a font switch needs no memory of the template's sizes. The factors live inside the size tokens only.
- **Sizes are built on Breakdance's base size and ratio** (stepped per breakpoint), not `clamp()`. That keeps one setting the builder shows, matches the builder's preview widths, and makes the token expressions the same on every template.
- **Per-font line-height minimums**, in place of one 1.3 / 1.6 floor. The floors stay as floors. A font switch keeps the template's extra room above the minimum.
- **Three line-heights** (body, UI, heading). Without a UI one, buttons, chips and prices end up on 1.7 or on literal 1s, as both existing templates do.
- **Weights 400, 500 and 700 only**, picked per font and snapped on a switch.
- **Fields never under 16 CSS px**, even when a big-looking font would put text-base below it.
- **One engine, in JavaScript,** like colours. The checker, the seed and Store Setup share it; PHP stores and checks bounds.
- **The template's fonts are captured at import,** from its Variables, into `glowply_template_type`. No new file is delivered. Type is new-format when the colour file is new-format and all 18 type Variables arrived; otherwise fonts stay on today's path.
- **Store Setup writes Variables by id.** The `!important` by-tag rule, the preset retargeting and the global-settings font writes stay only for old templates.
- **Re-importing drops the merchant's earlier type and colour choices,** because the import has just overwritten the values they describe.
- **Digits and currency** are chapter 2's call, decided 2026-11-02: Western digits, "," for thousands, and «ج.م», «ر.س» or «د.إ» after the number. This chapter only records what each font can draw.
- **No separate English font at launch** (decided 2026-11-01). Every catalog font includes English letters, so `/en/` pages use the store's two fonts. A second font per role would add files to every page and another picker.
- **Font files come from Google through Breakdance's own link, unchanged** (2026-11-01). An exact-weights link and self-hosting were measured and left for later (see "Font files and loading").

**Decided 2026-11-02** (settled by Claude on the owner's instruction; reversible):
- **New-format stores only.** This chapter's store pieces apply only where the template is new-format: the Text & fonts step's new path, the storefront stylesheet's type rules, and Glowply's new elements and widgets on the type tokens. Old-format stores stay on today's code. Bug fixes are the exception and ship to every store.
- **One setup tool, three abilities.** One glowply-builder-patch module, `template-seed`, holds `glowply/seed-template-colors`, `glowply/seed-template-type` and `glowply/seed-template-layout`. All three take the shared Glowply Variables lock.
- **The Global Settings merge rule.** Each ability writes only its own leaf paths and deep-merges them by path. It never replaces a whole subtree. Variables are upserted by id, and every other id is kept.
- **Font controls hidden in both panel modes.** On new-format stores, Global Settings' font controls are hidden in content and advanced mode, with no admin bypass, because it is a site-wide setting.
- **The storefront stylesheet overrides only Breakdance and WooCommerce.** SiteLogo's and the TranslatePress switcher's type move into their own code.
- **WordPress block buttons** take the button tokens from the storefront stylesheet. Breakdance's block-CSS bloat option isn't used.
- **Store Setup's font strings are approved as written:** «خطوط القالب» and its hint, the pair names (المرح included) and the font notes.
- **The import sets Arabic only on a store's first import.** Template Library re-imports never change a store's default language.

## Where the code lives

The same split as chapter 1. Store-facing product logic goes in glowply-dashboard; anything that writes Breakdance's data, overrides its CSS or changes its builder UI goes in glowply-builder-patch; stock Breakdance stays stock.

| Piece | Home | Why |
| --- | --- | --- |
| `glowply-type.json`, the engine, the checker, the tools and this chapter | glowply-dashboard `template-guideline/typography/` | The one shared copy; Store Setup needs it on every store. |
| The Text & fonts step's new path and its preview link, the store action's type-Variable check and the `glowply_template_type` capture, `glowply_store_setup_type`, hiding the font controls in both Global Settings panel modes, clearing the options at import, the old-template font fixes (step 9) | glowply-dashboard | Store Setup, the Global Settings panel and the onboarding actions live there. |
| The setup tool's type ability (`glowply/seed-template-type`, in the `template-seed` module beside the colour and layout abilities), the shared Variables lock, the storefront stylesheet's type rules (`storefront-style` module), the `import.js` type steps, the MCP guide section (`mcp-guide` module). All but the `import.js` steps are built locally (2026-11-02), not shipped. | glowply-builder-patch | They write Breakdance's Variables and global settings, hook its MCP, or override its CSS. |
| Glowply's own elements and site-wide widgets on the type tokens: SiteLogo's text fallback (its `default.css`) today; AnnouncementBar, StoreContact, PaymentBadges, StorePolicies, the bottom nav, the sticky buy bar and the WhatsApp button as they are built (chapter 2); the TranslatePress switcher's type, beside chapter 1's TranslatePress filter | glowply-elements, glowply-dashboard | Where each piece lives. New pieces load only on new-format stores (decided 2026-11-02). SiteLogo and the WhatsApp button run on every store, so each keeps today's type as the fallback where the type tokens don't exist, old-format stores included (SiteLogo's 22px and 700). The new pieces still need a fallback for a new-format store whose type Variables didn't arrive. |
| glowply-builder (stock Breakdance) | nothing | Every hook used already exists. |

A wiring check runs on every Breakdance upgrade. Chapter 1's `tools/check-color-wiring.php` grows to cover the type paths: the global-settings typography and WooCommerce paths, the `--bde-*` line-height variables and the MCP guide filters. `tools/probe-php.php` already checks the MCP guide's and the setup tool's `breakdance_*` filters, because it scans every glowply-* plugin; the global MCP functions they call (`breakdance_mcp_ability_namespace`, `breakdance_mcp_with_design_lock`) are UPGRADING.md's module re-checks.

## Not built yet

1. **The setup tool's type ability** (glowply-builder-patch's `template-seed` module, one of its three abilities): `glowply/seed-template-type`, taking `check-type.mjs --seed`, under the shared lock and the Global Settings merge rule. The seed itself is built. **Built locally 2026-11-02, not shipped** (glowply-builder-patch has no repo yet). Left: shipping it, and a run over a live MCP connection (see 10).
2. **The import's type steps** (glowply-builder-patch's `import.js` and glowply-dashboard's store action): check the 18 type Variables arrived, capture `glowply_template_type`, fall back to today's font path when they didn't, clear the old choices. With them, the old-template fixes from "How Store Setup uses this", step 9: `glowply_store_setup_fonts` gets bound to the template, the import clears it, and its `!important` printer stands down on stores whose type is new-format.
3. **Store Setup's new path:** the template card, catalog-driven pickers, the preview and its Google link with all 12 catalog fonts, the endpoint (glowply-dashboard).
4. **The shared Variables lock and one save queue**, for colours and type: the server lock in glowply-builder-patch, the browser save queue in glowply-dashboard. The server lock is **built locally 2026-11-02, not shipped** (`glowply_bp_with_variables_lock()` in `template-seed`); the save queue isn't built.
5. **Hiding the font controls** on new-format stores, in both Global Settings panel modes, with no admin bypass (glowply-dashboard). Also the builder's Brand → Typography panel, if store owners can reach it (a check below).
6. **The storefront stylesheet's type rules** (glowply-builder-patch's `storefront-style` module): Breakdance and WooCommerce rules only, WordPress block buttons included. **Built locally 2026-11-02, not shipped:** every `glowply-type.json` rule except SiteLogo's and the TranslatePress switcher's (7), with the mini-cart drawer title left to `.bde-h6` plus the type seed. Not yet looked at on a seeded store (see 10).
7. **Glowply's elements and widgets on the type tokens** (glowply-elements, glowply-dashboard): SiteLogo's text fallback (its `default.css`) and the TranslatePress switchers (beside chapter 1's filter) now, and chapter 2's new pieces as they are built.
8. **The MCP guide section** (glowply-builder-patch, a new module): the typography rules, and chapter 1's colour rules, appended to the guides. **Built locally 2026-11-02, not shipped**, as the `mcp-guide` module.
9. **Type checks in chapter 1's template linter:** the built Breakdance data, such as a font-size control holding a literal (see "What the checker covers").
10. **Checks still to run:**
    - Open `tools/type-sheet.html` on an iPhone and an Android phone. Tajawal's line box differs there, and nothing has been measured outside Chrome on Windows.
    - Have native Arabic readers confirm that the corrected sizes look equal (open decision 1).
    - Add a two-line vowelled heading (حديثاً، مجاناً) at each font's tight minimum to `tools/type-sheet-gen.mjs`, and look at it. The tight minimums were checked on unvowelled text only.
    - Run the seed end to end, in the builder and on the storefront. A PHP run printed the font links, a body line-height and the all-headings links; the heading and body sizes, the buttons and WooCommerce were read from code only.
    - See what the weight dropdowns show for a stored `{var-*}` link, and whether saving them in the builder keeps it.
    - Check whether store owners can reach the builder's Brand → Typography panel.
    - Look at prices in IBM Plex Sans Arabic: Western digits before «ج.م» inside Arabic text, where IBM Plex swaps in its own digit shapes (see "Language").
    - Call the type ability over a live MCP connection. The `template-seed` module passed its PHP checks, with real lock contention between two processes, but no agent has called it yet.
    - Look at a seeded store with the storefront stylesheet by eye: on phones, and in a logged-in builder canvas.

## Open decisions

1. **Freezing the size factors and minimums.** Recommended: have two or three native readers compare the sheet at 14, 16 and 18px before the numbers ship. They come from a measurement that matched by eye here, but that is one reviewer, and Markazi Text reads a little large. The same check should settle whether the tight minimum should also cover tanween. That would raise UI and heading line-heights: IBM Plex to about 1.65, Alexandria 1.75, Readex Pro 1.65, Almarai 1.55. Still open on 2026-11-02, and it doesn't block building: the numbers are data in `glowply-type.json`, and the tools read them from there. The check runs on `tools/type-sheet.html` before the pilot.

## Effects on other chapters

- **Chapter 1 (Colours):**
  - Store Setup's colour save takes the shared Glowply lock and joins the one save queue (How Store Setup uses this, step 5), instead of "the MCP design lock when loaded".
  - Re-importing clears `glowply_store_setup_colors` too.
  - The setup tool gains a type half; the two could become one tool. Both read the Variables fresh and replace only their own ids. (Settled 2026-11-02: one `template-seed` module with three abilities, and the Global Settings merge rule.)
  - The storefront stylesheet and the wiring check gain the type rules and paths above.
  - The MCP guide section (Wiring into Breakdance, 6) can carry chapter 1's rules too. The stock guides' examples are full of hex colours as well.
- **Chapter 2 (Base kit):**
  - Its build order, step 1 (Seed), also runs this chapter's type seed and its `get-css-variables` check, after the colour seed.
  - Glowply's new elements and site-wide widgets set their type from the `--store-*` type tokens, as "Which token each part uses" says, with a fallback for old-format stores: AnnouncementBar, StoreContact, PaymentBadges, StorePolicies, the bottom nav, the sticky buy bar and the WhatsApp button. (Since 2026-11-02 the new pieces load only on new-format stores; see "Where the code lives".)
  - Its sale badge rule (no uppercase or letter-spacing) holds here too, and the storefront stylesheet removes WooCommerce's defaults.
  - Count bubbles and bottom-nav labels are text-sm, 14 looks-like px, so a bubble needs at least 22px.
  - Its "about 40 characters" in the announcement bar depends on the font. Re-measure it at 390px (358px of text after the 16px gutters) in the widest catalog font.
  - Its list of physical left/right rules gains WooCommerce's 12 `text-align: left` rules and the `word-break: break-all` on variation values (see "The storefront stylesheet").
  - Its digits and currency decision stays there. (Decided 2026-11-02: Western digits, with «ج.م», «ر.س» or «د.إ» after the number.)

These effects were applied to COLORS.md and BASE-KIT.md on 2026-11-02, in the same pass that recorded the 2026-11-02 decisions. The lock, re-import and setup-tool notes had reached COLORS.md before that. The list stays as a record of what this chapter asked for.
