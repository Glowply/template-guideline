# Proposal: loosen and extend the template rules

Written 2026-11-23, for the owner to review. Revised the same day after a test: three home pages rebuilt under these rules (see "Test results" at the end). **Nothing here is in force.** BUILD-PROMPT.md and BRIEF.md are unchanged; each change below gives the exact replacement text, to paste in once approved. Approve, change or reject each one on its own.

Where this comes from: four test builds of «بيت» (Beit · candles), one per skill combination (taste-skill, Impeccable, unslop), on 2026-11-23. Every combo hit the same few rules. unslop graded the live template and both new builds "light slop", so basic quality isn't the problem. The problem is that the ten themes look like variations of one design.

What stays as it is, because Store Setup and the content editor depend on it on every store: the five palette roles, no `font-family`, no colour variables, root Sections, media-library images, the light header, honest content (rule 9), the phone hero at 70svh or less, no sideways scroll, and owner rules 1-7.

| # | Change | Where | Needs work outside the docs |
| --- | --- | --- | --- |
| 1 | The home page is a list of jobs, not a fixed order | BUILD-PROMPT "Build", BRIEF example | none |
| 2 | More font pairs, with real character | BUILD-PROMPT rule 2 | yes: Store Setup's font catalogue |
| 3 | Looser layout defaults: headline size, spacing, one radius exception | BUILD-PROMPT "Build", BRIEF "Shape" | none |
| 4 | Tints made from the palette with `color-mix()` | BUILD-PROMPT rule 1 | yes: one converter test |
| 5 | A motion rule | new BUILD-PROMPT rule 10 | none |
| 6 | An automatic quality check | BUILD-PROMPT "Before you report" | yes: a build-demo step |

Five CSS features these changes lean on haven't been tried in Breakdance yet; see "Breakdance tests before approval" near the end.

---

## 1. The home page is a list of jobs, not a fixed order

**Why.** BUILD-PROMPT calls its seven sections a default, and BRIEF lets a brief change them. In practice almost every theme keeps strip, hero, categories, featured, story, sale and trust in that order (the «نسمة» example in BRIEF says "the default"). It's the main reason the themes look alike. The brand story is also text every merchant has to rewrite, which is what «جاهز» set out to avoid.

**BUILD-PROMPT.md, "Build": replace** from "Default home page, top to bottom." to the end of the numbered list ("7. **Trust row:** …") **with:**

> The home page has jobs, not a fixed order. The brief's Structure section decides which blocks do these jobs, in what order, shape and scale. Where it leaves something open, choose it for this design's "How they decide" and say what you chose in the report.
>
> Every home page must:
> 1. **Open with a hero that says what the store sells:** one headline, one short line, one button to `/shop/`, and at most one visual (a photo, the category tiles, or products). Its background is the page background, Surface, the Footer colour with white text, or a photo with a dark overlay and white text. The header above it stays light (rule 4).
> 2. **Show products on the first phone screen** (rule 7): a product row, or products in the hero.
> 3. **Make categories easy to find:** a terms loop as tiles, chips, a menu line or anything else that suits the design. Tiles in one loop share one crop, so choose category photos with the subject in the middle.
> 4. **Have one sale row with an Arabic empty state** (rule 6).
> 5. **Say how buying works, honestly:** easy ordering, help on WhatsApp, returns per the store's policy, no numbers (rule 9). As a row, a band, or lines inside another block.
> 6. **Need nothing rewritten before launch** beyond what's true of this store type: every line of copy is true for any store of this type, so a merchant who changes nothing still has an honest store.
>
> Optional blocks, only when the design's shoppers need them: an announcement strip (Accent, one static line, nothing time-limited, and not a repeat of the hero line), a brand story (photo plus two or three sentences, which the merchant will want to rewrite), care or how-to tips, an FAQ with answers true for every store of this type, a second product row.
>
> If you want a reference to start from, the older themes («نسمة», «سوق») use: strip, hero, category tiles, featured row, brand story, sale row, trust row.

**BRIEF.md, the «نسمة» example row "2. Order":** leave it as it is (it records what was built), but **change the line under the Structure table** from "Default home page and layout defaults: BUILD-PROMPT's "Build" section. Leave a dimension empty to keep the default, or to let Claude propose one." **to:**

> The jobs every home page must do, and the layout defaults: BUILD-PROMPT's "Build" section. Leave a dimension empty to let Claude propose one for this design's "How they decide"; it says what it chose.

**Risk.** Builders have less to copy, so briefs have to say more. The "Is it a different design?" tests in BRIEF already catch a design that comes out too close to another.

**Seen in the test.** The jobs list gives builders a new common skeleton: all three rebuilds landed on hero, featured row, one theme-specific block, sale, how buying works, and all three dropped the strip. Composition differed a lot; order didn't. The brief's "Order" dimension should push for an order chosen from "How they decide" (for example categories before products for browsers, care or ingredients before products for careful buyers), not the first order that satisfies the jobs.

---

## 2. More font pairs, with real character

**Why.** Three of the six pairs use Cairo or Tajawal, and four of the ten themes use Tajawal as the body font. unslop's right-to-left guide calls Cairo and Tajawal on everything the Arabic equivalent of the font nobody chose. The pottery build (combo B) needed Aref Ruqaa for its headlines, and that wasn't on the list.

**The constraint.** Store Setup has only a heading font and a body font, and merchants switch whole pairs (TO-GO-OVER, "fonts: whole pairs only"). So the heading font also draws product titles on cards, at about 18px, and every theme must still look right when a merchant picks a different pair. A display face that only works at 40px and above can't be a heading font.

**BUILD-PROMPT.md, rule 2: replace the pair list with:**

> - Use one of these pairs (heading + body):
>   - IBM Plex Sans Arabic + IBM Plex Sans Arabic
>   - Noto Kufi Arabic + Tajawal
>   - Cairo + Almarai
>   - Readex Pro + Tajawal
>   - Alexandria + IBM Plex Sans Arabic
>   - Markazi Text + IBM Plex Sans Arabic
>   - Reem Kufi + IBM Plex Sans Arabic *(proposed; reads small, so card titles at least 18px on desktop and 17px on phones)*
>   - Amiri + IBM Plex Sans Arabic *(proposed; Amiri has only weights 400 and 700, so card titles use 700 at 19-20px)*
>   - Aref Ruqaa + Readex Pro *(proposed, only if it passes the small-size test below)*
> - The heading font reaches only headings (`h1`-`h6`) and product titles on cards, because themes don't write `font-family`. Anything meant to show in it, such as category or room names, must be a heading element.
> - It must read well on cards at the sizes above (18px otherwise), with tanween, shadda and dots intact. The design must still look right with any other pair, because merchants can switch.

**Before approving each proposed pair:**
- Render a product card title, a category name and a 40px headline in it, at 1440 and 390, with tanween and shadda (for example «شمعدانين خشب بشمعتين رفيعين»). In the test, Amiri passed (Beit) and Reem Kufi passed narrowly (Taqa: readable, but cramped at 17px on phones). Aref Ruqaa wasn't tried; I expect it to be hard to read at 18px, and it may have to wait for a headline-only font slot.
- Add the fonts to Store Setup's pair list and font catalogue. TO-GO-OVER plans to cut the catalogue to the 8-9 fonts the pairs use; this adds two or three. That's the owner's call.
- Check that `typography.heading_font` accepts them on the library (`gfont-reemkufi`, `gfont-amiri`, `gfont-arefruqaa`).

**Later, a platform decision:** a third, headline-only font slot in Store Setup, used only for the hero and section headings. That's what a face like Aref Ruqaa really needs, and it would keep product titles in a readable font.

---

## 3. Looser layout defaults

**Why.** The refined Beit (combo C) and the pottery build (B) both needed a bigger hero headline than 40px. Attar already sets its own section spacing (`bands` in its theme.json) instead of 56/36. One radius everywhere rules out ordinary moves such as round photo frames next to square cards.

**BUILD-PROMPT.md, "Build", "Layout defaults": replace** the lines "one corner radius across the design;" and "headings 40/28/20px on desktop, about 75% of that on phones;" **with:**

> - one corner radius for cards, buttons and fields; photos and tiles may use one other shape on purpose (round, arched, slanted, cut corner), the same everywhere it's used. Record it in the themes table in themes/README.md; no two themes use the same second shape;
> - headings 40/28/20px on desktop, about 75% of that on phones. The hero headline may go up to 72px on desktop and 40px on phones, as long as the phone hero stays at 70svh or less and products still show on the first screen;
> - phone checks are measured at 390×844. Also look at 375×667: the hero may run taller there, up to 80svh, but nothing may be cut off;
> - tablet columns divide the row's product count: a row of 4 shows 2 or 4 per row on tablet, never 3 plus 1;

**BUILD-PROMPT.md, rule 3: replace** "(56px desktop, 36px phone is the default)" **with:**

> (56px desktop, 36px phone is the default; a design may set its own rhythm: one desktop and one phone value per home section, recorded in its theme.json under `bands`, as «عطّار» does)

**BRIEF.md, Structure table, "3. Shape": replace** "Corner radius (one for the whole design)" **with:**

> Corner radius (one for cards, buttons and fields; photos and tiles may take one other shape, not one another theme already uses)

---

## 4. Tints made from the palette

**Why.** Five colours is tight for anything richer than bands of Surface and Accent. The pottery build's glaze fields needed in-between shades. A tint mixed from a palette colour still follows the merchant's palette, because it's built from the variable, not a fixed value.

**BUILD-PROMPT.md, rule 1: after** "The only other colours allowed are `#FFFFFF` …" **add:**

> - Tints and shades of the palette are allowed when they're mixed from a palette variable, with `#FFFFFF`, black, `transparent` or another palette variable: `color-mix(in srgb, var(--bde-palette-accent) 40%, #FFFFFF)`. Never mix with any other colour. They follow the merchant's palette because they're built from it.
> - Uses: section and panel backgrounds, card borders and dividers, and muted text (Text mixed toward the page background, at least 4.5:1 contrast against what it sits on, in every palette).
> - Text on a tinted background follows the rule of the colour it's mixed from (white on Footer and Button tints, Text on Accent and Surface tints), and must stay readable in every alternative palette.
> - Product cards sit on the page background, Surface, or a tint. `#FFFFFF` stays limited to text and icons on Footer or Button fills.

**Before approving:**
- Test that `html-to-page` and `insert-stylesheet` keep `color-mix()` as written. Not checked yet.
- The build-demo `check` step lists every hex value in the design's classes (`colours_in_classes`). `#FFFFFF` inside a `color-mix()` shows up there as an allowed colour; any other hex is still a mistake to fix.
- The alternative-palette browser check in "Before you report" already covers whether tints read well in every palette.

---

## 5. A motion rule

**Why.** Nothing covers motion today. Combo C's "lamp comes on" hero showed one small entrance can add life, and the skills will keep adding motion whether there's a rule or not.

**BUILD-PROMPT.md: add after rule 9:**

> ### 10. Motion
>
> - At most one entrance on the hero and one small moment elsewhere on the page. Nothing loops, nothing moves on scroll, no parallax.
> - The entrance is one sequence: it may move the headline, line, button and visual in turn, and the whole sequence, delays included, finishes within 900ms. Each element's own animation is 600ms or less.
> - Animate only `transform` and `opacity`, one ease-out curve.
> - Responses to the shopper (hover, focus, opening an FAQ answer) aren't the "small moment": they're state changes of 200ms or less, colour, surface or opacity only.
> - Everything is already in place without motion: under `prefers-reduced-motion: reduce`, and if the animation never runs, the page shows its final state.
> - Hover on cards and buttons is a colour or surface change, not a scale.

---

## 6. An automatic quality check

**Why.** The four combos showed unslop's checklist and Impeccable's detector catch real issues (English button text, low contrast, mixed heading weights). Today that only happens when someone runs a skill by hand.

**BUILD-PROMPT.md, "Before you report": add after the real-store line:**

> - [ ] The quality check: `node tools/build-demo.js quality <demo file>` reports no findings, or each finding is explained in the report as intended.

**To build before this line goes in:** a `quality` step in build-demo.js that saves the home page logged out and runs Impeccable's detector plus the checks from unslop's checklist that apply to stores (heading weights, letter spacing on Arabic, mixed digits, English text, Latin punctuation, contrast). Tune the detector first: it flags padding set with `padding-block` as cramped when it isn't.

---

## Breakdance tests before approval

The test pages were HTML mockups, so these features are untried in Breakdance. Each needs one quick check on a scratch page of a library subsite: does `html-to-page` or `insert-stylesheet` keep it, does it survive a store import, and does it still render after a palette switch in Store Setup.

| Feature | Used for | Used in the test by |
| --- | --- | --- |
| `color-mix()` of palette variables | tints, muted text (change 4) | all three |
| `clip-path` | slanted blocks, cut corners (change 3) | Taqa |
| elliptical `border-radius` (`50% 50% 0 0 / …`) | arched tiles (change 3) | Beit, Souq |
| a style that depends on a parent's state (`.x[open] .y`, a tile's hover) | FAQ, tile hover | Taqa, Beit |
| the short description inside `bd-woo="products"` cards | bundle cards | Taqa |

The fourth one conflicts with rule 8 (flat single-class selectors only), which `layout.php` already breaks in places. If the check passes, rule 8 should allow one parent-state selector per component; if it fails, those components need another approach, such as `<details>` styled without the parent.

## Test results

On 2026-11-23, with these rules applied as if approved, three home pages were rebuilt as HTML mockups (nothing on the library changed): «بيت» candles, «طاقة» supplements and «سوق» general. Each agent finished with unslop's audit by hand and fixed what it found. All three passed the hard rules: fonts only on body and headings, no hex colours but `#FFFFFF`, prefixed flat classes, no `inset-inline`, no letter spacing on Arabic, the 1023/767 breakpoints, products on the first phone screen.

| | What changed | Fonts | Result |
| --- | --- | --- | --- |
| «سوق» general | Wide search and a category menu in the header, departments as arched tiles inside the hero, a dark sale card leading the sale row; six sections became four. The agent checked the structure fits all eight Souq demos. | Alexandria + IBM Plex Sans Arabic | The clearest improvement |
| «بيت» candles | Rooms lead the hero as arched photo tiles, care tips as numbered steps beside an arched photo, how buying works on a tint; about 1,100px shorter | Amiri + IBM Plex Sans Arabic | The most distinctive |
| «طاقة» supplements | Slanted lime block behind the hero photo, the demo's three product points as a checklist, a bundles band on the Footer colour, an FAQ beside the help lines | Reem Kufi + IBM Plex Sans Arabic | Better structure; product titles cramped on phones |

The gaps the builders found are folded into the changes above: the hero as a job, the heading font's reach, the font notes, the phone test screen, the tablet grid, the second-shape register, defined section spacing, `color-mix()` wording and uses, and the motion sequence. Two of the three rebuilds (and «عطّار») chose arched tiles, which is why each theme's second shape now goes on record.

The mockups and screenshots are in Claude's temporary scratchpad and will be cleared on the next reboot; copy them out if the owner wants to see them.

## After these are decided

- **A Glowply DESIGN.md** for Impeccable: these rules in the form it reads before choosing a direction, so new themes start inside the rules instead of being cut back afterwards.
- **The rough sample store** and a build-demo step for owner rule 7. The rule is already in.
- Dark themes stay on hold, as decided for launch. The night-indigo test design (combo D) is kept as a reference for after launch.
