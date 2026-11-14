# Design brief

Fill this in for each design and hand it to the building session with [BUILD-PROMPT.md](BUILD-PROMPT.md). Leave a line empty to let Claude choose; it will say what it chose.

| Field | Answer |
| --- | --- |
| Design name (Arabic / English) | |
| Subsite slug (lowercase, dashes) | |
| Store type (what it sells) | |
| Categories it serves (the first demo's and the ones planned after it) | |
| Who buys there | |
| How they decide (browse many products, buy on mood, buy for a room, a goal, an age, an occasion…). Write it for every category above: they must all decide the same way | |
| Feel (3–5 words) | |
| References (stores or sites you like, and what you like about them) | |
| Colours: the original palette, or "propose 3" | |
| Font pair (from the list in BUILD-PROMPT rule 2) | |
| Photos: what they should show (Claude finds them on Pixabay or Pexels; AI on fal.ai only where stock has nothing that fits) | |
| How copy addresses the shopper | |
| Anything to avoid | |

## Structure

A design is defined by its structure, not its colours. Colours, fonts, photos and copy change with every demo and every merchant; these five dimensions don't. Decide them from "How they decide" above: the home page's job is to support that decision, for every category the design serves, not only the first demo's. One category can need two designs when its shoppers decide in two ways (modest fashion in «نسمة», streetwear in «شارع»).

| Dimension | What to decide | Answer |
| --- | --- | --- |
| 1. Elements | Which blocks the home page has, and how many of each: one hero or a main banner with side banners, category tiles or chips, how many product rows, extra blocks (story, care, FAQ, bundles, occasion…) | |
| 2. Order | Their order, top to bottom: what the shopper meets first (categories before products for browsers, photo and mood first for image buyers) | |
| 3. Shape | Corner radius (one for the whole design), product card ratio (3:4, 4:5, 1:1, 4:3), tile form (photo tile, round tile, chip, menu line), button form | |
| 4. Composition | How the parts of each main block sit together. What dominates, photo or text? Side by side or layered (text over photo, a card resting on a photo, an offset frame)? Contained or edge to edge? Where the name and price sit on cards and tiles | |
| 5. Scale and density | Products per row (desktop / tablet / phone), how big headings are next to body text and photos, how much space between sections, and where the page tightens or breathes | |

Default home page and layout defaults: BUILD-PROMPT's "Build" section. Leave a dimension empty to keep the default, or to let Claude propose one.

**Is it a different design?** Before building, check it against every existing design (the table in [themes/README.md](themes/README.md)):
- It differs from each one in at least two dimensions, and not only in shape.
- Blur test: blurred to a thumbnail, it doesn't look like any of them.
- Swap test: with another design's colours, fonts and photos, it's still recognisable.
- It survives the merchant: every alternative palette, any uploaded photo (text over a photo needs a dark overlay), any home section hidden, a store with no products, right to left, and 390px (say what side-by-side blocks become on phones).
- Every block has honest content for every category it serves. A block only one category can fill ("by room" tiles) belongs in a design that serves only that kind of category.

**Does a new demo fit an existing design?** Check before writing the demo file:
- Its shoppers decide the way the design's "How they decide" says.
- Every block gets honest copy and photos for this category, with nothing forced to fill a block that doesn't suit it.
- If it doesn't fit, don't bend the copy. Either loosen the layout so the whole group fits (as «شطّور» went from "by age" to "by type" tiles for baby, toys and pets) and check its existing demos still work, or propose a new design for this category (as food got «فرن» instead of a «سوق» demo).

## Example (pilot)

| Field | Answer |
| --- | --- |
| Design name | «نسمة» / Nesma |
| Subsite slug | nesma-fashion |
| Store type | women's modest fashion: abayas, sets, scarves |
| Categories it serves | women's fashion, then beauty and skincare, then handmade |
| Who buys there | women 20–40 in Egyptian cities, ordering by phone |
| How they decide | by how it looks and feels: the look first, then the fabric, texture or finish |
| Feel | calm, soft, elegant, airy |
| References | |
| Colours | propose 3 (one warm neutral, one dusty rose, one deep green) |
| Font pair | Readex Pro + Tajawal |
| Photos | soft daylight, neutral backgrounds, modest outfits, fabric close-ups; no faces needed |
| How copy addresses the shopper | feminine («تسوّقي») |
| Anything to avoid | busy patterns, gold-on-black luxury look |

| Dimension | Answer |
| --- | --- |
| 1. Elements | announcement strip, one hero, three category tiles, featured row, brand story, sale row, three trust cards |
| 2. Order | the default: strip, hero, categories, featured, story, sale, trust |
| 3. Shape | 12px corners everywhere; 3:4 product cards and category photos; 4:5 hero photo; filled and outlined buttons |
| 4. Composition | hero photo beside the headline, as equals; names and prices under the photos; story photo beside its text; trust lines in bordered cards |
| 5. Scale and density | 4 / 3 / 2 products per row; default heading sizes; airy, with light Surface bands between sections |
