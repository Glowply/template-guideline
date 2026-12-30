<?php
/**
 * نبض Nabd. The home page and options; tools/layout-kit.php builds the rest.
 */
$kit = [
    'prefix' => 'nabd', 'title' => 'Nabd', 'width' => 1280, 'radius' => 22,
    'card_ratio' => '5 / 6', 'gallery_ratio' => '5 / 6', 'card_align' => 'start', 'card_button' => 'fill',
    'heading' => [38, 27, 800], 'header' => 'row', 'titlebar' => 'plain',
    'photos' => ['hero', 'fit_1', 'fit_2'],
    'rows' => [['featured', 4, [4, 4, 2]], ['sale', 6, [3, 3, 2]]],
    'css' => <<<'CSS'
{{card}} .bde-woo-product-image img { mix-blend-mode: multiply; }
{{card}} .onsale { background: {{F}}; color: #FFFFFF; }
{{card}} .price ins { margin: 0; }
{{card}} .price bdi { font-size: 1em; font-weight: inherit; line-height: inherit; }
.{{p}}-trust-item { align-content: start; }
CSS,
    'home' => [
        ['{{F}}', 12, 12, 8, 8, false, <<<'HTML'
<p class="nabd-note">{{strip}}</p>
<style>
.nabd-note { width: 100%; margin: 0; color: #FFFFFF; font-size: 14px; line-height: 1.6; direction: rtl; text-align: center; }
</style>
HTML],
        ['{{P}}', 0, 0, 0, 0, true, <<<'HTML'
<div class="nabd-hero">
  <div class="nabd-frame">
    <img class="nabd-hero-img" src="{{img}}" alt="">
    <div class="nabd-hero-text">
      <h1 class="nabd-hero-title">{{hero_title}}</h1>
      <p class="nabd-hero-lead">{{hero_lead}}</p>
      <a class="nabd-btn" href="/shop/">{{hero_button}}</a>
    </div>
  </div>
</div>
<style>
.nabd-hero { width: 100%; padding: 20px 20px 0; direction: rtl; text-align: start; }
.nabd-frame { position: relative; display: flex; align-items: center; width: 100%; min-height: min(700px, 84vh); border-radius: {{r}}; overflow: hidden; background: {{S}}; }
.nabd-hero-img { position: absolute; top: 0; left: 0; width: 64%; height: 100%; object-fit: cover; object-position: center 20%; mix-blend-mode: multiply; mask-image: linear-gradient(to right, black 66%, transparent 98%); }
.nabd-hero-text { position: relative; display: flex; flex-direction: column; align-items: flex-start; gap: 30px; width: 58%; padding: 40px max(28px, calc((100% - {{w}} + 40px) / 2)) 150px 0; }
.nabd-hero-title { margin: 0; color: {{T}}; font-size: clamp(56px, 7.6vw, 116px); line-height: 1.35; font-weight: 800; text-wrap: balance; }
.nabd-hero-lead { margin: 0; max-width: 400px; color: {{T}}; font-size: 20px; line-height: 1.8; text-wrap: pretty; }
{{tablet}} {
.nabd-hero-img { width: 60%; }
.nabd-hero-text { width: 48%; }
}
{{phone}} {
.nabd-hero { padding: 10px 10px 0; }
.nabd-frame { flex-direction: column; align-items: stretch; min-height: 0; }
.nabd-hero-img { position: relative; width: 100%; height: 262px; object-position: center 12%; mask-image: linear-gradient(to bottom, black 74%, transparent 100%); }
.nabd-hero-text { gap: 14px; width: 100%; padding: 2px 18px 78px; }
.nabd-hero-title { font-size: 44px; }
.nabd-hero-lead { font-size: 16px; }
}
</style>
HTML],
        ['{{P}}', 0, 0, 0, 0, false, <<<'HTML'
<div class="nabd-cats">
  <div class="nabd-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="6" bd-orderby="name" bd-loop-name="Nabd category tile">
    <a class="nabd-cat" bd-href="term_permalink">
      <img class="nabd-cat-img" bd-src="woocommerce_category_image" bd-alt="term_name">
      <h2 class="nabd-cat-name" bd-bind="term_name"></h2>
    </a>
  </div>
</div>
<style>
.nabd-cats { position: relative; z-index: 1; top: -118px; width: 100%; margin-bottom: -118px; }
.nabd-cat-grid { display: flex; flex-wrap: wrap; gap: 12px; width: 100%; direction: rtl; }
.nabd-cat { position: relative; display: flex; flex-direction: column; align-items: center; flex: 1 1 180px; min-width: 0; margin-bottom: 26px; border: 8px solid {{P}}; border-radius: 28px; background: {{S}}; text-decoration: none; isolation: isolate; transition: transform 0.3s ease; }
.nabd-cat-img { display: block; width: 100%; height: 234px; border-radius: 20px; object-fit: cover; object-position: center 30%; mix-blend-mode: multiply; }
.nabd-cat-name { position: relative; max-width: calc(100% - 24px); margin: -26px 0; padding: 9px 26px 11px; border-radius: {{r}}; background: {{F}}; color: #FFFFFF; font-size: 20px; line-height: 1.5; font-weight: 700; text-align: center; overflow-wrap: anywhere; text-wrap: balance; transition: background 0.2s; }
.nabd-cat:hover { transform: translateY(-4px); }
.nabd-cat:hover .nabd-cat-name { background: {{B}}; }
.nabd-cat{{nophoto}} { justify-content: center; min-height: 176px; padding: 20px 14px; background: {{A}}; }
.nabd-cat{{nophoto}} .nabd-cat-img { display: none; }
.nabd-cat{{nophoto}} .nabd-cat-name { max-width: 100%; margin: 0; }
.nabd-cat{{nophoto}}:only-child .nabd-cat-name { padding: 12px 44px 16px; font-size: 32px; }
{{phone}} {
.nabd-cats { top: -58px; margin-bottom: -58px; }
.nabd-cat-grid { gap: 6px; }
.nabd-cat { flex: 1 1 96px; margin-bottom: 18px; border: 4px solid {{P}}; border-radius: 20px; }
.nabd-cat-grid:has(> :nth-child(4):last-child) .nabd-cat { flex-basis: 42%; }
.nabd-cat-img { height: 116px; border-radius: 16px; }
.nabd-cat-name { max-width: calc(100% - 8px); margin: -18px 0; padding: 5px 12px 7px; border-radius: 16px; font-size: 14px; }
.nabd-cat:only-child .nabd-cat-img { height: 164px; }
.nabd-cat:only-child .nabd-cat-name { font-size: 18px; }
.nabd-cat{{nophoto}} { min-height: 118px; padding: 12px 4px; }
.nabd-cat{{nophoto}} .nabd-cat-name { max-width: 100%; margin: 0; }
.nabd-cat{{nophoto}}:only-child .nabd-cat-name { padding: 8px 28px 11px; font-size: 22px; }
}
</style>
HTML],
        ['{{P}}', 56, 88, 36, 48, false, '@featured'],
        ['{{P}}', 0, 88, 0, 48, false, <<<'HTML'
<div class="nabd-sale">
  <div class="nabd-sale-panel">
    <h2 class="nabd-sale-title">{{sale_title}}</h2>
    <a class="nabd-btn-light" href="/shop/">{{see_all}}</a>
  </div>
  <div bd-woo="products" class="nabd-products"></div>
</div>
<style>
.nabd-sale { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 3fr); gap: 20px; align-items: stretch; width: 100%; direction: rtl; text-align: start; }
.nabd-sale.nabd-band-sale { padding-bottom: 88px; }
.nabd-sale-panel { display: flex; flex-direction: column; align-items: flex-start; justify-content: space-between; gap: 28px; min-width: 0; padding: 30px 26px 28px; border-radius: {{r}}; background: {{B}}; }
.nabd-sale-title { margin: 0; color: #FFFFFF; font-size: 46px; line-height: 1.45; font-weight: 800; overflow-wrap: anywhere; text-wrap: balance; }
{{tablet}} {
.nabd-sale { grid-template-columns: minmax(0, 1fr); }
.nabd-sale-panel { flex-direction: row; align-items: center; }
.nabd-sale-title { font-size: 36px; }
}
{{phone}} {
.nabd-sale { gap: 16px; }
.nabd-sale.nabd-band-sale { padding-bottom: 48px; }
.nabd-sale-panel { gap: 14px; padding: 16px 20px 18px; }
.nabd-sale-title { font-size: 25px; }
.nabd-sale-panel .nabd-btn-light { flex-shrink: 0; padding: 9px 20px; font-size: 14px; }
}
</style>
HTML],
        ['{{S}}', 88, 88, 44, 44, false, <<<'HTML'
<div class="nabd-fit">
  <div class="nabd-fit-text">
    <h2 class="nabd-h2">{{fit_title}}</h2>
    <div class="nabd-fit-item"><h3 class="nabd-fit-name">{{fit_1_title}}</h3><p class="nabd-fit-line">{{fit_1_text}}</p></div>
    <div class="nabd-fit-item"><h3 class="nabd-fit-name">{{fit_2_title}}</h3><p class="nabd-fit-line">{{fit_2_text}}</p></div>
    <p class="nabd-fit-line">{{fit_help}}</p>
    <a class="nabd-btn" href="/shop/">{{fit_button}}</a>
  </div>
  <div class="nabd-fit-photos">
    <div class="nabd-fit-photo"><img class="nabd-fit-img" src="{{img}}" alt=""><p class="nabd-fit-plate">{{fit_1_title}}</p></div>
    <div class="nabd-fit-photo nabd-fit-photo-low"><img class="nabd-fit-img" src="{{img}}" alt=""><p class="nabd-fit-plate">{{fit_2_title}}</p></div>
  </div>
</div>
<style>
.nabd-fit { display: grid; grid-template-columns: minmax(0, 5fr) minmax(0, 7fr); gap: 72px; align-items: center; width: 100%; direction: rtl; text-align: start; }
.nabd-fit-text { display: flex; flex-direction: column; align-items: flex-start; gap: 24px; min-width: 0; }
.nabd-fit-item { display: flex; flex-direction: column; gap: 4px; }
.nabd-fit-name { margin: 0; color: {{B}}; font-size: 25px; line-height: 1.5; font-weight: 800; }
.nabd-fit-line { margin: 0; color: {{T}}; font-size: 18px; line-height: 1.85; text-wrap: pretty; }
.nabd-fit-photos { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 12px; align-items: start; min-width: 0; }
.nabd-fit-photo { display: flex; flex-direction: column; align-items: center; min-width: 0; }
.nabd-fit-photo-low { margin-top: 56px; }
.nabd-fit-img { display: block; width: 100%; aspect-ratio: 3 / 4; border: 8px solid {{P}}; border-radius: 28px; object-fit: cover; object-position: center 70%; background: {{A}}; }
.nabd-fit-plate { position: relative; max-width: calc(100% - 32px); margin: -34px 0 0; padding: 9px 26px 11px; border-radius: {{r}}; background: {{F}}; color: #FFFFFF; font-size: 19px; line-height: 1.5; font-weight: 700; text-align: center; overflow-wrap: anywhere; }
{{tablet}} {
.nabd-fit { gap: 36px; }
}
{{phone}} {
.nabd-fit { grid-template-columns: minmax(0, 1fr); gap: 24px; }
.nabd-fit-photos { order: -1; gap: 6px; }
.nabd-fit-photo-low { margin-top: 24px; }
.nabd-fit-img { border: 4px solid {{P}}; border-radius: 20px; }
.nabd-fit-plate { margin-top: -22px; padding: 5px 16px 7px; border-radius: 16px; font-size: 15px; }
.nabd-fit-text { gap: 14px; }
.nabd-fit-name { font-size: 20px; }
.nabd-fit-line { font-size: 16px; }
}
</style>
HTML],
        ['{{A}}', 44, 44, 30, 30, false, '@trust'],
    ],
];
