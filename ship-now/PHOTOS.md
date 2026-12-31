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
| «رونق» Rawnaq | hero | portrait (2:3) | Bottles or jars on a shelf or tray, warm and calm, the products in the lower two thirds. Import at 1400. |
| «رونق» Rawnaq | side_1 | landscape (3:2) | Dark or mid-tone, the subject away from the bottom third (the banner's title sits there under a shade). Import at 1200. |
| «رونق» Rawnaq | side_2 | landscape (3:2) | Same rules as side_1, a different product. Import at 1200. |
| «رونق» Rawnaq | products | any | Cards crop to 1:1, so keep the product in the middle. |
| «لونيفا» Luneva | hero | landscape (3:2) | A dark, plain texture such as satin or velvet, no product and no writing: the headline sits in the middle, under a shade of the Footer colour. Import at 1920. |
| «لونيفا» Luneva | mosaic_1 | landscape or square | Products or colour, warm. Right column, top. Import at 1000. |
| «لونيفا» Luneva | mosaic_2 | landscape or square | Right column, bottom. Import at 1000. |
| «لونيفا» Luneva | mosaic_3 | portrait (2:3) | The subject in the middle: the tall centre, its ends are round, so keep the top and bottom empty. Import at 1200. |
| «لونيفا» Luneva | mosaic_4 | landscape or square | Left column, top. Import at 1000. |
| «لونيفا» Luneva | mosaic_5 | landscape or square | Left column, bottom. Import at 1000. |
| «لونيفا» Luneva | products | any | Cards crop to 1:1, so keep the product in the middle. |
| «ندى» Nada | hero | landscape or square | Plain bottles in soft light with a little green, the products near the centre and nothing important in the corners (they are cut round). Import at 1800. |
| «ندى» Nada | step_1 | portrait or square | The subject in the middle: washing. Import at 1000. |
| «ندى» Nada | step_2 | portrait or square | The subject in the middle: a toner bottle. Import at 1000. |
| «ندى» Nada | step_3 | portrait or square | The subject in the middle: serum, hands with a dropper. Import at 1000. |
| «ندى» Nada | step_4 | portrait or square | The subject in the middle: cream or lotion on a hand. Import at 1000. |
| «ندى» Nada | products | any | Cards crop to 4:5, so keep the product in the middle. |
| «لوز» Louz | hero_main | portrait (2:3) | The bag held or worn, the bag a little below the middle, no face. Shown full height at the right edge. Import at 1600. |
| «لوز» Louz | hero_side | portrait (2:3) | A second bag photo in similar light, cropped to a narrow 1:2 strip: keep the bag left of the middle. Import at 1200. |
| «لوز» Louz | products | any | Cards crop to 4:5, so keep the product in the middle. |
| «نقش» Naqsh | hero | portrait (2:3) | Dark and even in tone, the piece worn (hand, neck or ear) and right of the middle, no face. It fades into the Footer colour on its right edge on a desktop and at the bottom on a phone. Import at 1600. |
| «نقش» Naqsh | care | portrait or square | One piece lying on light fabric, near the middle. Import at 1400. |
| «نقش» Naqsh | products | any | Cards crop to 1:1, so keep the product in the middle. |
| «ليان» Layan | hero | landscape (3:2) | One person right of the middle, a calm wall or curtain on the left where the headline goes. Import at 2000. |
| «ليان» Layan | style_1 | any | The styling band's piece worn one way. Shown square from the top of the photo: head at the top, room on both sides. Import at 1400. |
| «ليان» Layan | style_2 | any | The same kind of piece worn another way. Shown square: keep the person inside the photo's middle square, or a little left of it. Import at 1400. |
| «ليان» Layan | products | any | Cards crop to 4:5, so keep the product in the middle. |
| «خزانة» Khazana | hero | portrait (2:3) or square | One person or outfit in the lower two thirds, plain sky or wall behind. Fills the left half on desktop, the top on phones. Import at 1600. |
| «خزانة» Khazana | banner_1 | any shape | The subject a little left of the middle (cropped tall on desktop, wide on phones). Import at 1600. |
| «خزانة» Khazana | banner_2 | wide (3:2) | Folded clothes or fabric, fills the whole frame. Import at 1600. |
| «خزانة» Khazana | banner_3 | portrait or square | Shelves, a rack, one outfit. Import at 1200. |
| «خزانة» Khazana | products | any | Cards crop to 1:1, so keep the product in the middle. |
| «نبض» Nabd | hero | wide (3:2) | One person from the head to the hips in the middle, plain light wall behind (it blends into the frame). Import at 1600. |
| «نبض» Nabd | fit_1 | portrait or square | A loose piece being worn, plain background. Import at 1200. |
| «نبض» Nabd | fit_2 | portrait or square | A regular-fit piece being worn, subject in the middle. Import at 1200. |
| «نبض» Nabd | products | any | Cards crop to 5:6, so keep the product in the middle. |
| «رصين» Raseen | hero | portrait (2:3) | One person from the head to the hips in the middle, plain white or light grey wall (it blends into the grey). Import at 1600. |
| «رصين» Raseen | looks | portrait (2:3 or 4:5) | One full outfit being worn, any background. Import at 1600. |
| «رصين» Raseen | products | any | Cards crop to 4:5, so keep the product in the middle. |
| «عبير» Abeer | hero | portrait (2:3) | One object in the lower half, plain background: it stands inside the hero circle. Import at 1000. |
| «عبير» Abeer | hero_small | any | A close-up that survives a portrait 5:6 crop from its centre, lighter or darker than the hero photo, which it overlaps. Import at 800. |
| «عبير» Abeer | story | any | Square crop from the centre, one object or a small group, not too dark: it sits on the dark band. Import at 1200. |
| «عبير» Abeer | category tiles | wide (5:3) | One object or a small group with space above it: the last of three tiles is a wide strip on phones and shows the lower part of the photo. Import at 1200, or about 1000 left after a `crop`. |
| «عبير» Abeer | products | any | Cards crop to 1:1, so keep the product in the middle. |
| «هالة» Hala | hero | tall portrait (1:2 on desktop, a wide 2:1 strip from its middle on phones) | One hand or product in the middle. Import at 1000. |
| «هالة» Hala | banner_1 | any | Square crop from the centre, any light: it is darkened to under half and white text sits on its lower half. Import at 1000. |
| «هالة» Hala | banner_2 | any | Same as banner_1, a different subject. Import at 1000. |
| «هالة» Hala | products | any | Cards crop to 1:1, so keep the product in the middle. |
| «أساس» Asas | hero | any | Very wide and very light (white or pale wall): the clothes on the left half, the right half empty for the text. On phones the left part shows above the text. Import at 1920. |
| «أساس» Asas | products | any | Cards crop to 4:5, so keep the product in the middle. |
| «تالا» Talla | hero | portrait (2:3 or 3:4) | One woman from the waist or knees up, head near the top, on a plain warm background; the bottom fifth is covered by the facts strip. Import at 1200. |
| «تالا» Talla | story | any shape | The subject in the middle: a mirror, a rail, a scene. Shown almost square on desktop and 4:3 on phones. Import at 1600. |
| «تالا» Talla | products | any | Cards crop to 4:5, so keep the product in the middle. |
| «توتة» Toota | hero | any | Flat-lay or close-up of baby clothes filling the whole frame, no child's face; a tall photo works best, because desktop shows its middle band and phones almost all of it. Import at 1920. |
| «توتة» Toota | gift | wide (3:2) or square | A gift, a toy or folded blankets, the subject in the middle. Import at 1600. |
| «توتة» Toota | products | any | Cards crop to 1:1, so keep the product in the middle. |
| «مدينة» Madina | hero | upright (2:3 or 3:4) | One person head to foot in the middle, in dark or strong colours, on a plain pale background: the pale background disappears and the giant word shows behind the person. Any other photo stays a full upright photo in front of the word. Import at 1600. |
| «مدينة» Madina | feature | upright or square | One person in one-colour clothes on a plain grey or beige background, room on every side. Import at 1600. |
| «مدينة» Madina | products | any | Cards crop to 4:5, so keep the product in the middle. |
| «ياسمين» Yasmin | hero | wide (3:2 or wider) | One or two people from the waist up in the left half, plain sky or wall on the right where the text sits. Import at 1920. |
| «ياسمين» Yasmin | day | upright | One person in a daytime dress, head in the top quarter. Shown 4:5. Import at 1200. |
| «ياسمين» Yasmin | evening | upright | One person in an occasion dress, head in the top quarter. Shown 4:5. Import at 1200. |
| «ياسمين» Yasmin | products | any | Cards crop to 4:5, so keep the product in the middle. |
| «دفا» Dafa | hero | wide (3:2) | A made bed or another calm corner of the house, the subject in the middle; shown almost square, in the left half. Import at 1600. |
| «دفا» Dafa | summer | upright or square | Light bedding, the subject in the lower half; white text over the bottom. Import at 1400. |
| «دفا» Dafa | winter | upright or square | A blanket close up; white text over the bottom. Import at 1200. |
| «دفا» Dafa | bath | wide or square | Towels in the middle; white text over the bottom. Import at 1200. |
| «دفا» Dafa | mattress | wide (3:2 or wider) | A bed seen from the side or above, the subject in the left half; white text on the right. Import at 1400. |
| «دفا» Dafa | products | any | Cards crop to 3:4, so keep the product in the middle. |
| «مشية» Mashya | hero | wide (3:2) | One pair of shoes, dark and warm, the shoes in the middle or left; the right edge fades into the footer colour. Import at 1920. |
| «مشية» Mashya | products | any | Cards crop to 1:1, so keep the product in the middle. |
| «صدى» Sada | hero | wide (3:2) | One bag held or worn, in the left half, no face needed; the right half plain, the headline sits there. Import at 1920. |
| «صدى» Sada | products | any | Cards crop to 3:4, so keep the product in the middle. |
| «حركة» Harka | hero | wide (3:2 or wider) | One person in the clothes in the left half, plain light background on the right, the headline sits there. Import at 1920. |
| «حركة» Harka | band_1 | portrait (4:5) | People wearing the clothes, plain background. |
| «حركة» Harka | band_2 | portrait (4:5) | A shirt or T-shirt being measured with a tape, close up, no face needed. |
| «حركة» Harka | outfit | wide (7:5) | One full outfit on a person. |
| «حركة» Harka | piece_1 | portrait (5:6) | The outfit's first piece, close. |
| «حركة» Harka | piece_2 | portrait (5:6) | The outfit's second piece, close. |
| «حركة» Harka | closing | wide (3:1 works) | Clothes on a rack or a street scene, nothing important on the right. Import at 1920. |
| «حركة» Harka | products | any | Cards crop to 5:6, so keep the product in the middle. |
| «خرز» Kharaz | hero | wide (3:2) | One piece worn or held, in the middle of the left half, plain dark background; it fills the left side on computers and the top on phones. Import at 1920. |
| «خرز» Kharaz | products | any | Cards crop to 1:1, so keep the product in the middle. |

- **Resolution:** at least 1280px on the long side. Pixabay's API files stop at 1280px, which is enough everywhere except a full-width hero on a large screen. For Lamaa's hero, a landscape Pixabay photo (1280 wide) is acceptable, and a Pexels photo at 1920 is better.
- **Format:** JPEG. Skip PNG files: they're large and uncompressed.
- **Weight:** 500 KB at most. The `data` step lists heavier photos under `heavy`: ask Pexels for a smaller `width` (1200 to 1300 is enough for a product or half a hero), or pick another photo. Pixabay has only the one size. A Pexels photo stored as PNG comes in as JPEG.
- **Crops:** every slot is cropped to its shape, so check that nothing important sits at an edge. When the object is small in a good photo, cut the photo in the demo file (`crop`, see themes/README.md): Pexels doesn't cut a part for you.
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
