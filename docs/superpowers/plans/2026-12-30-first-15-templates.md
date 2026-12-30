# First 15 Templates Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** 15 store templates in the picker feed, inactive, each passing the build checklist and (new themes) the real-store check.

**Architecture:** Ten drafts become themes in `ship-now/themes/`, built by the existing `tools/build-demo.js` steps on new subsites. A shared `tools/layout-kit.php` runs after each new theme's `layout.php` and builds everything the themes have in common. Four gap demos are content files on existing themes.

**Tech Stack:** Node (build-demo.js, real-store-check.js), PHP run through the library's WP-CLI tool, Breakdance abilities.

**Spec:** `docs/superpowers/specs/2026-12-30-first-15-templates-design.md`

## Global Constraints
- Never push. Never delete a subsite, page, media or feed entry. Nothing activated.
- Only touch the 14 new subsites and `talla-fashion`; the ten old drafts stay as they are.
- Colours only `var(--bde-palette-text|button|footer|accent|surface)`, `var(--bde-background-color)`, `#FFFFFF` on Footer/Button fills, black/white with transparency. No `font-family`, no colour variables.
- Fonts: one of BUILD-PROMPT's six pairs.
- No reviews, ratings, timers, sold counts, delivery times, free delivery, exchange periods, newsletter forms, payment logos, typed store details.
- Photos by PHOTOS.md, each viewed at full size before the build.

## Review Focus
- A merchant with no logo and a 40-character name: the whole name shows, two lines at most at 390px.
- A category with no photo: a designed tile with the name, never a grey box.
- A store with no products: Arabic empty state; sale row and tiles hidden for visitors.
- A product name of three lines beside a one-line name: prices and buttons stay in line.
- A merchant picking an alternative palette: every text still reads.

(The real-store check's `bare` and `busy` passes cover the first four; Task 5 covers palettes.)

## Task 1: Kit and pilot theme (khotwa)
**Files:** Create `ship-now/tools/layout-kit.php`, `ship-now/themes/khotwa/{theme.json,layout.php}`, `ship-now/themes/khotwa/demos/footwear.json`. Modify `ship-now/tools/build-demo.js` (`layout` step).
**Produces:** a theme's `layout.php` sets one array, `$kit`, and nothing else:
`prefix, title, width, radius, card_ratio, gallery_ratio, card_align, button (fill|outline), title_size [desk, phone], home => [[bg, top, bottom, phoneTop, phoneBottom, full, html], …], photos => [role, …] in document order, rows => [[show, count, [base, tablet, phone]], …], header => [layout (row|center), html_extra], footer_html, css`.
`build-demo.js` appends the kit when `theme.json` has `"kit": true`.
- [ ] `check-file` passes for the demo; `command … layout` still prints byte-identical output for an existing theme (nesma-handmade), before and after the change.
- [ ] Build on `khotwa-footwear`; `check` lists home, cart, checkout, my-account; 0 hex colours outside the allowed ones; 0 `font-family`.
- [ ] Look at home, shop, product, cart at 1440 and 390; fix.
- [ ] Commit.

## Task 2: Four gap demos
**Files:** `themes/nesma/demos/wedding.json`, `themes/lamaa/demos/homewear.json` (robes, pyjamas, slippers only: owner rule 8), `themes/shattour/demos/party.json`, `themes/souq/demos/building.json`.
- [ ] Photos chosen from contact sheets, then viewed large. `check-file` ok. Built. `check` ok. Pages looked at. Commit.

## Task 3: Nine more themes
**Files:** `themes/{layan,khazana,nabd,louz,naqsh,raseen,rawnaq,luneva,nada}/…`, one demo each. Consumes Task 1's `$kit`. Same checks as Task 1 per theme; commit per theme.

## Task 4: Talla
- [ ] Check every page at 1440 and 390, the export and the copy; fix only what fails a rule.

## Task 5: Checks across all 15
- [ ] Logged out at 1440 and 390: HTTP 200, no sideways scroll, no forbidden copy, logo element present, no English.
- [ ] Every alternative palette on the home page.
- [ ] Real-store check for the ten new themes.

## Task 6: Feed and records
- [ ] Feed entry (inactive) and thumbnail for each, by OWNER-RULES 2.
- [ ] Add the themes to `ship-now/themes/README.md` and the slots to `PHOTOS.md`. Commit.
