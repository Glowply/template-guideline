# First 15 of the 69 requested templates: design

**Intent.** The admin "Store categories" page asks for 69 more templates (one per 4 stores, in every category with 3 or more stores). A new merchant should find a design made for what they sell. This is the first batch: finish the 11 drafts on the library and fill 4 product categories that have none. Owner's choice, 2026-12-30: "Drafts plus gaps".

**Goals**
- 15 templates in the picker feed, all **inactive** until the owner signs off.
- Each one passes the BUILD-PROMPT checklist; each new theme also passes the real-store check (owner rule 7).

**Non-goals.** Services (7 stores, not a product store), the other 54, `toota-kids`, activating anything, pushing to GitHub. Never: anything on the block list (owner rule 8: smoking products, underwear and lingerie), so requests for those among the other 54 are skipped.

**What would make this a failure even if it builds:** a merchant's logo, fonts or colours don't take; a page promises something the merchant doesn't offer; a photo we can't show the source of.

## What the drafts turned out to be (read 2026-12-30)

| Drafts | State |
| --- | --- |
| talla | Built with this repo's steps: palettes, a font pair, empty states, credited photos. In the feed, inactive. Its theme source is not in this repo. |
| raseen, rawnaq, luneva, nada | Colours use the palette, but fonts, spacing and corners use `--store-*` tokens. |
| layan, khotwa, louz, naqsh, khazana, nabd | A pasted prototype: one block of CSS with fixed colours and `font-family`. No palette, no product, shop, cart or account pages. |

- A real store (donotremovetest) has no `--store-*` tokens, so ten drafts would lose their fonts, spacing and corners on import, and six of those couldn't be recoloured.
- Every draft except talla has photos with no recorded source, many only 300 to 700px wide. PHOTOS.md allows neither.
- Several make promises (free delivery, 14-day exchange, "best seller"), which rule 9 forbids.

## Approaches

1. **Rebuild each draft's look as a repo theme, on a new subsite (chosen).** The normal steps, clean exports, more demos later from the same theme. The drafts stay untouched, which matters because we don't know who made them. Cost: a second address per design.
2. **Edit the drafts in place.** Keeps the addresses, but the old classes and tokens still export to stores unless deleted, and it overwrites someone's work.
3. **Only add the missing pages.** Fastest, but the fonts, colours, photos and promises stay broken on stores.

## The 15

| Template | Slug | Category | Base |
| --- | --- | --- | --- |
| تالا Talla | `talla-fashion` | Clothing | as it is: checks, thumbnail |
| خطوة Khotwa | `khotwa-footwear` | Shoes and bags | draft look: full-width dark photo hero, very large headline, photo tiles with names |
| لوز Louz | `louz-handbags` | Shoes and bags | draft look: tall editorial hero, wine tone, 3-across large products |
| نقش Naqsh | `naqsh-accessories` | Jewelry | draft look: framed dark hero, ivory page, Markazi headings, arch-free tall tiles |
| ليان Layan | `layan-boutique` | Women's clothing | draft look: wide portrait hero, 5 tall tiles with white labels, detail band |
| خزانة Khazana | `khazana-family` | Clothing (family) | draft look: half colour, half photo hero, mosaic of banners |
| نبض Nabd | `nabd-active` | Casual wear & hoodies | draft look: light framed hero, tiles overlapping its edge, two-photo band |
| رصين Raseen | `raseen-menswear` | Men's clothing | draft look: store name as a giant word behind the photo, black category band |
| رونق Rawnaq | `rawnaq-care` | Beauty | draft look: hero card beside two stacked banners |
| لونيفا Luneva | `luneva-makeup` | Beauty | draft look: dark satin hero, round tiles, five-photo mosaic |
| ندى Nada | `nada-routine` | Beauty | draft look: calm split hero, four-step routine band |
| نسمة | `nesma-wedding` | Engagement & wedding | existing theme |
| لمعة | `lamaa-homewear` | Homewear (the page files it under "Lingerie & homewear") | existing theme; robes, pyjamas and slippers only, no underwear or lingerie (owner rule 8), no one wearing them |
| شطّور | `shattour-party` | Party supplies | existing theme |
| سوق | `souq-building` | Building & finishing materials | existing theme |

## Constraints
- Rules: `OWNER-RULES.txt`, `ship-now/BUILD-PROMPT.md`, `ship-now/PHOTOS.md`. They win over the library's built-in "full system" rules.
- Photos: Pixabay or Pexels with id and photographer, fal.ai only when stock has nothing.
- The ten themes share one set of store pages (product, shop, cart, checkout, account) and helpers, `ship-now/tools/layout-kit.php`; each theme file holds only its home page, header, footer and options. Existing themes are not changed.

## Left to the builder
Exact spacing, palette alternatives, photo picks and Arabic copy, within the rules above.

## Addition, 2026-12-31: a layout file for each December original

**Owner's request:** a layout for each of the new layouts, and use them if they're good after our checks. The 17 templates added between 10 and 17 December use 12 layouts, and none had a source here. Exact copies of all 17 are in `ship-now/library-copies/`.

The nine drafts rebuilt above keep an original's idea but are different pages. These 12 keep the original's look (section order, hero, tiles, bands, spacing) and fix what stops it working on a store: colours a store can't change, photos with no recorded source, promises, missing store pages. The originals stay as they are.

To avoid near-duplicates in the picker, each layout gets its own name and a store type merchants asked for.

| Layout file | From the December template | First template | Store type |
| --- | --- | --- | --- |
| `abeer` | abeer-perfumes, atheer-perfumes, dar-aloud, sakina-home | `abeer-oud`, `abeer-gifts` | oud and incense; gifts |
| `hala` | rawnaq-beauty, nada-skincare, luneva-beauty | `hala-haircare` | hair care |
| `asas` | asas-essentials | `asas-basics` | everyday basics |
| `talla` | talla-fashion | `talla-abaya` | abayas and scarves |
| `toota` | toota-kids | `toota-newborn` | newborn clothes and gifts |
| `madina` | raseen | `madina-streetwear` | streetwear |
| `yasmin` | layan-womens | `yasmin-dresses` | dresses |
| `dafa` | khazana-fashion | `dafa-bedding` | bedding and home textiles |
| `mashya` | khotwa-shoes | `mashya-heels` | women's shoes |
| `sada` | louz-bags | `sada-travel` | backpacks and travel bags |
| `harka` | nabd-sportswear | `harka-casual` | men's casual wear |
| `kharaz` | naqsh-jewelry | `kharaz-beads` | handmade beaded jewellery |

Same checks as the 15: `check-file`, `check`, the live pages at both sizes and in every palette, and the real-store check. Good ones go in the picker inactive; nothing is activated without the owner's sign-off.
