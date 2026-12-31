# Photos

How to choose the photos for a theme or a demo. Written 2026-11-11. [BUILD-PROMPT.md](BUILD-PROMPT.md) rule 5 says how they get into the media library; this page says which photos to pick. Photos and copy are what make a demo look real or fake, and they're most of the work in a demo.

## 1. Sources

- **Pixabay first,** through its API ([BUILD-PROMPT.md](BUILD-PROMPT.md) step 6). In a demo file: `{"pixabay": <id>}`.
- **Pexels is allowed too.** Pexels no longer issues API keys, so use it when you already have a photo's id or file link. In a demo file: `{"pexels": <id>, "width": 1600}`.
- **Unsplash, for a new theme only,** and only from a direct link ending in `.jpg` or `.jpeg`: other Unsplash links have no file extension, and WordPress refuses them. Demo files can't take Unsplash photos.
- **fal.ai, only when stock has nothing that fits** ([OWNER-RULES.txt](../OWNER-RULES.txt) rule 3). Search Pixabay and Pexels first. When you can't find the image a slot needs, generate it on fal.ai with the recommended model, `google/nano-banana-2.1` at 2K JPEG: in a side-by-side test it drew the most generic products and the most local settings, with no stray text. («سوق · إلكترونيات» is all AI because it was the owner's test of the tool.) Every prompt ends with "No logos, no text, no brand marks, no recognisable brand design. Photorealistic." In a demo file: `{"ai": "google/nano-banana-2.1", "prompt": "…", "url": "<fal link>", "credit": "fal.ai"}`. fal links are short-lived, so run the data step soon after generating.
- **No other sources.**
- **Every licence:** don't sell a photo as it is, don't use photos with recognisable brands or logos, and don't suggest that a person in a photo endorses the store.
- **Record every photo:** source, id, page URL and photographer. Demo files keep the photographer in `credit`; the data step stores it on the attachment. For an AI photo, the demo file keeps the model and the prompt.

## 2. What to pick

- **One look per demo.** Every photo in a demo shares the same light, colour temperature and kind of setting, as if from one shoot.
- **Neutral backgrounds.** White, cream, grey, wood, linen, stone. They work with every alternative palette; a strong colour cast fights two of them.
- **The product is clear.** Real-looking products that fit the category, in focus, not tiny in a busy scene.
- **Local fit.** Dress, homes, food and settings an Egyptian shopper relates to.
- **Skin tones.** When people appear in a photo, choose light or medium skin tones. Do not choose photos featuring people with dark skin tones.
- **Fits the slot.** Check the theme's `theme.json` (`photos`) for each slot's shape and where the subject must sit (section 4).
- **Product photos look like one catalogue.** All six on similar backgrounds, at a similar distance.

## 3. Images to avoid

**Never:**
- Watermarks, or text inside the photo.
- A visible brand: logos, readable packaging, a recognisable product such as a bitten-apple laptop.
- An AI product that copies a known design. Models drift towards them: a square smartwatch with a side crown and pin-and-tuck band, a small fabric puck speaker, a white cube charger with flat US pins, a phone with a well-known camera bump. Ask for a different shape (a round watch face, a cylinder speaker, Egyptian round two-pin plugs) and look at every product photo at full size.
- Price tags or signs in $, € or another currency.
- Revealing clothing, swimwear or lingerie on models.
- Alcohol, pork, bars, nightlife or gambling.
- Religious symbols used as decoration, flags, or anything political.
- Before/after shots, injections, pills or medical-looking scenes. This matters most for supplements, beauty and fitness demos.
- The same photo in two demos.

**Avoid unless the store type needs it:**
- Seasons that don't fit Egypt: snow, autumn leaves, Christmas scenes.
- Close-up faces. A recognisable face reads as the person endorsing the store. Prefer hands, details and shots cropped below the eyes, and never a child's face.
- Busy or strongly tinted backgrounds, heavy filters, very dark or very bright photos (except Lamaa's dark hero).
- Small or soft photos (section 4).

## 4. Sizes per slot

| Theme | Slot | Shape | Notes |
| --- | --- | --- | --- |
| «نسمة» Nesma | hero | portrait, 4:5 | Light and calm, beside the headline. On phones it shows as a 260px-high strip, so keep the subject in the middle. |
| «نسمة» Nesma | story | square, 1:1 | A close-up or texture that says how the products are chosen or made. |
| «نسمة» Nesma | categories, products | portrait, 3:4 | Cropped to 3:4 on cards and tiles. |
| «لمعة» Lamaa | hero | wide, 3:2 or wider | Dark or moody. The subject sits on the right; the headline is on the left over a dark gradient. |
| «لمعة» Lamaa | collection | portrait, 4:5 | A still life or detail that sums up the store. Cropped to 4:3 on phones, so keep the subject central. |
| «لمعة» Lamaa | categories, products | portrait, 4:5 | Cropped to 4:5 on cards and tiles. |
| «سوق» Souq | hero | wide, 3:2 or wider | Main banner, shown about 2:1. The subject sits on the left; the headline is on the right over a dark gradient. |
| «سوق» Souq | side_1, side_2 | wide, 3:2 | Side banners, shown about 2:1. The title sits bottom right over a dark gradient, so keep the subject central or high. |
| «سوق» Souq | categories, products | any | Cropped to 1:1 on tiles and cards (WooCommerce crops the centre square), so keep the product in the middle. |
| «بيت» Beit | hero | wide, 3:2 or wider | A light room or furniture set. Shown about 16:7 on desktop (centred a little below the middle), 16:9 on tablets and 4:3 on phones. The headline sits under the photo, so keep the furniture in the lower two thirds. Import at 1920. |
| «بيت» Beit | care | portrait, 4:5 | A close-up of a material (fabric, wood grain, weave) for the materials-and-care block. Cropped to 4:3 on phones, so keep the texture filling the frame. |
| «بيت» Beit | categories, products | landscape, 3:2 | Cropped to 4:3 on tiles and cards (the layout step makes WooCommerce crop the subsite's card thumbnails to 4:3), so keep the whole piece inside the middle 4:3. The product page shows the whole photo. |
| «خطوة» Khotwa | hero | wide, 3:2 | Very dark all round, one shoe or pair in the middle, the bottom quarter empty: the headline sits there. Pexels at 1920. |
| «خطوة» Khotwa | guide | square or 4:5 | Shoes being worn, cropped below the face. |
| «خطوة» Khotwa | categories, products | any | Tiles crop wide or square, cards load as 300×300 squares, so keep the shoe in the middle. |

- **Resolution:** at least 1280px on the long side. Pixabay's API files stop at 1280px, which is enough everywhere except a full-width hero on a large screen. For Lamaa's hero, a landscape Pixabay photo (1280 wide) is acceptable, and a Pexels photo at 1920 is better.
- **Format:** JPEG. Skip PNG files: they're large and uncompressed.
- **Weight:** 500 KB at most. The `data` step lists heavier photos under `heavy`: ask Pexels for a smaller `width` (1200 to 1300 is enough for a product or half a hero), or pick another photo. Pixabay has only the one size. A Pexels photo stored as PNG comes in as JPEG.
- **Crops:** every slot is cropped to its shape, so check that nothing important sits at an edge.
- A new theme adds its slots to this table.

## 5. Alt text

- Egyptian Arabic, one short sentence describing what is in the photo: «بنت بتحط سيروم بقطارة قدام المراية».
- Describe, don't sell: no prices, offers or "best quality".
- Every photo has its own alt text, even product photos.

## 6. Before a demo is done

- [ ] Every photo comes from an allowed source (section 1), with its source and photographer recorded.
- [ ] Nothing from section 3's "Never" list, checked by looking at each photo at full size.
- [ ] The photos look like one shoot, and the product photos like one catalogue.
- [ ] Every alternative palette still looks right with the photos.
- [ ] Each crop works on desktop and at 390px, and the hero subject is where the theme needs it.
