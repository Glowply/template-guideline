<?php
/**
 * لوز Louz. The home page and options; tools/layout-kit.php builds the rest.
 */
$kit = [
    'prefix' => 'louz', 'title' => 'Louz', 'width' => 1280, 'radius' => 0,
    'card_ratio' => '4 / 5', 'gallery_ratio' => '4 / 5', 'card_button' => 'fill',
    'heading' => [36, 26, 400],
    'photos' => ['hero_main', 'hero_side'],
    'rows' => [['featured', 3, [3, 3, 2]], ['sale', 4, [2, 1, 1]]],
    'home' => [
        ['{{A}}', 10, 10, 8, 8, false, '@strip'],
        ['{{B}}', 0, 0, 0, 0, true, <<<'HTML'
<div class="louz-hero">
  <img class="louz-hero-main" src="{{img}}" alt="">
  <img class="louz-hero-side" src="{{img}}" alt="">
  <div class="louz-hero-text">
    <h1 class="louz-hero-title">{{hero_title}}</h1>
    <p class="louz-hero-lead">{{hero_lead}}</p>
    <a class="louz-btn-light" href="/shop/">{{hero_button}}</a>
  </div>
</div>
<style>
.louz-hero { display: grid; grid-template-columns: minmax(0, 6fr) minmax(0, 3fr) minmax(0, 6fr); grid-template-rows: minmax(0, 1fr); align-items: end; gap: 20px; width: 100%; height: min(780px, 86vh); background: {{B}}; direction: rtl; text-align: start; }
.louz-hero-main { display: block; width: 100%; height: 100%; object-fit: cover; object-position: center 62%; }
.louz-hero-side { display: block; width: 100%; height: 68%; object-fit: cover; object-position: 30% center; }
.louz-hero-text { display: flex; flex-direction: column; align-items: flex-start; gap: 32px; min-width: 0; padding: 0 44px 72px 56px; }
.louz-hero-title { margin: 0; color: #FFFFFF; font-size: clamp(44px, 4.9vw, 76px); line-height: 1.4; font-weight: 300; text-wrap: balance; }
.louz-hero-lead { margin: 0; max-width: 420px; color: #FFFFFF; opacity: 0.9; font-size: 20px; line-height: 1.75; }
{{tablet}} {
.louz-hero { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 0; height: min(620px, 72vh); }
.louz-hero-side { display: none; }
.louz-hero-text { padding: 0 40px 56px 32px; }
}
{{phone}} {
.louz-hero { grid-template-columns: minmax(0, 3fr) minmax(0, 2fr); grid-template-rows: 270px auto; gap: 0 10px; height: auto; }
.louz-hero-side { display: block; height: 78%; }
.louz-hero-text { grid-column: 1 / -1; gap: 16px; padding: 16px 20px 30px; }
.louz-hero-title { font-size: 34px; }
.louz-hero-lead { font-size: 17px; line-height: 1.65; }
}
</style>
HTML],
        ['{{P}}', 76, 76, 40, 40, false, <<<'HTML'
<div class="louz-pick">
  <div class="louz-pick-head">
    <h2 class="louz-h2">{{featured_title}}</h2>
    <p class="louz-pick-lead">{{featured_lead}}</p>
    <a class="louz-more" href="/shop/">{{see_all}}</a>
  </div>
  <div bd-woo="products" class="louz-products"></div>
</div>
<style>
.louz-pick { display: grid; grid-template-columns: minmax(0, 260px) minmax(0, 1fr); gap: 40px; align-items: start; width: 100%; direction: rtl; text-align: start; }
.louz-pick-head { display: flex; flex-direction: column; align-items: flex-start; gap: 16px; }
.louz-pick-lead { margin: 0; color: {{T}}; font-size: 18px; line-height: 1.75; }
{{tablet}} {
.louz-pick { grid-template-columns: minmax(0, 1fr); gap: 22px; }
}
{{phone}} {
.louz-pick-head { gap: 8px; }
.louz-pick-lead { font-size: 16px; }
}
</style>
HTML],
        ['{{A}}', 72, 72, 40, 40, false, <<<'HTML'
<div class="louz-sizes">
  <div class="louz-sizes-head">
    <h2 class="louz-h2">{{sizes_title}}</h2>
    <p class="louz-sizes-lead">{{sizes_lead}}</p>
  </div>
  <div class="louz-sizes-row">
    <div class="louz-size">
      <div class="louz-size-draw louz-size-draw-s"><svg viewBox="0 0 208 236" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linejoin="round" stroke-linecap="round"><path d="M58 100C58 28 78 8 104 8s46 20 46 92"/><path d="M18 100h172l12 118a13 13 0 0 1-13 14H19a13 13 0 0 1-13-14z"/><rect x="24" y="140" width="160" height="75" rx="11" fill="currentColor" fill-opacity="0.16" stroke-dasharray="7 7"/></svg></div>
      <div class="louz-size-text"><h3 class="louz-size-name">{{size_1_name}}</h3><p class="louz-size-cm">{{size_1_size}}</p><p class="louz-size-fits">{{size_1_text}}</p></div>
    </div>
    <div class="louz-size">
      <div class="louz-size-draw louz-size-draw-m"><svg viewBox="0 0 288 336" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linejoin="round" stroke-linecap="round"><path d="M82 130C82 44 104 8 144 8s62 36 62 122"/><path d="M20 130h248l14 187a14 14 0 0 1-14 15H20a14 14 0 0 1-14-15z"/><rect x="24" y="152" width="240" height="165" rx="11" fill="currentColor" fill-opacity="0.16" stroke-dasharray="7 7"/></svg></div>
      <div class="louz-size-text"><h3 class="louz-size-name">{{size_2_name}}</h3><p class="louz-size-cm">{{size_2_size}}</p><p class="louz-size-fits">{{size_2_text}}</p></div>
    </div>
    <div class="louz-size">
      <div class="louz-size-draw louz-size-draw-l"><svg viewBox="0 0 408 516" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linejoin="round" stroke-linecap="round"><path d="M112 192C112 66 144 8 204 8s92 58 92 184"/><path d="M20 192h368l14 305a14 14 0 0 1-14 15H20a14 14 0 0 1-14-15z"/><rect x="42" y="272" width="324" height="224" rx="11" fill="currentColor" fill-opacity="0.16" stroke-dasharray="7 7"/></svg></div>
      <div class="louz-size-text"><h3 class="louz-size-name">{{size_3_name}}</h3><p class="louz-size-cm">{{size_3_size}}</p><p class="louz-size-fits">{{size_3_text}}</p></div>
    </div>
  </div>
  <p class="louz-sizes-note">{{sizes_note}}</p>
</div>
<style>
.louz-sizes { display: flex; flex-direction: column; gap: 40px; width: 100%; direction: rtl; text-align: start; }
.louz-sizes-head { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: baseline; gap: 8px 40px; }
.louz-sizes-lead { margin: 0; color: {{T}}; font-size: 18px; line-height: 1.7; }
.louz-sizes-row { display: grid; grid-template-columns: minmax(0, 5fr) minmax(0, 6fr) minmax(0, 7fr); grid-template-rows: auto auto; column-gap: 0; width: 100%; }
.louz-size { display: grid; grid-row: span 2; grid-template-rows: subgrid; min-width: 0; }
.louz-size-draw { display: flex; align-items: flex-end; justify-content: center; border-bottom: 2px solid {{B}}; color: {{B}}; }
.louz-size-draw .bde-f-svg-icon2 { width: 100%; height: auto; }
.louz-size-draw svg { display: block; width: 100%; height: auto; }
.louz-size-draw-s { padding-inline: calc(50% - 68px); }
.louz-size-draw-m { padding-inline: calc(50% - 94px); }
.louz-size-draw-l { padding-inline: calc(50% - 133px); }
.louz-size-text { display: flex; flex-direction: column; gap: 2px; min-height: 132px; padding: 20px 16px 0; text-align: center; }
.louz-size-name { margin: 0; color: {{T}}; font-size: 24px; line-height: 1.5; font-weight: 500; }
.louz-size-cm { margin: 0; color: {{T}}; opacity: 0.8; font-size: 15px; line-height: 1.6; }
.louz-size-fits { margin: 6px 0 0; color: {{T}}; font-size: 18px; line-height: 1.7; text-wrap: balance; }
.louz-sizes-note { margin: 0; max-width: 96ch; color: {{T}}; font-size: 17px; line-height: 1.8; }
{{phone}} {
.louz-sizes { gap: 18px; }
.louz-sizes-lead { font-size: 16px; }
.louz-sizes-row { grid-template-columns: minmax(0, 1fr); grid-template-rows: none; row-gap: 20px; }
.louz-size { grid-row: auto; grid-template-rows: none; grid-template-columns: 148px minmax(0, 1fr); align-items: end; }
.louz-size-draw-s { padding-inline: calc(50% - 35px); }
.louz-size-draw-m { padding-inline: calc(50% - 48px); }
.louz-size-draw-l { padding-inline: calc(50% - 68px); }
.louz-size-text { min-height: 0; padding: 0 16px 0 0; text-align: start; }
.louz-size-name { font-size: 20px; }
.louz-size-cm { font-size: 14px; }
.louz-size-fits { margin-top: 2px; font-size: 16px; line-height: 1.6; }
.louz-sizes-note { font-size: 16px; }
}
</style>
HTML],
        ['{{P}}', 76, 76, 40, 40, false, <<<'HTML'
<div class="louz-block">
  <h2 class="louz-h2">{{cats_title}}</h2>
  <div class="louz-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="6" bd-orderby="name" bd-loop-name="Louz category tile">
    <a class="louz-cat" bd-href="term_permalink">
      <img class="louz-cat-img" bd-src="woocommerce_category_image" bd-alt="term_name">
      <h3 class="louz-cat-name" bd-bind="term_name"></h3>
    </a>
  </div>
</div>
<style>
.louz-cat-grid { display: flex; flex-wrap: wrap; gap: 32px 20px; width: 100%; }
.louz-cat { display: flex; flex-direction: column; flex: 1 1 290px; min-width: 0; text-decoration: none; }
.louz-cat-grid:has(.louz-cat:nth-child(5)) .louz-cat { flex-basis: 30%; }
.louz-cat-img { display: block; width: 100%; height: 460px; object-fit: cover; object-position: center 82%; }
.louz-cat-name { margin: 0; padding: 14px 0 12px; border-bottom: 1px solid {{T}}; color: {{T}}; font-size: 24px; line-height: 1.5; font-weight: 400; overflow-wrap: anywhere; transition: border-color 0.2s, color 0.2s; }
.louz-cat:hover .louz-cat-name { border-bottom: 1px solid {{B}}; color: {{B}}; box-shadow: 0 2px 0 {{B}}; }
.louz-cat{{nophoto}} { justify-content: flex-end; min-height: 240px; padding: 34px; background: {{S}}; outline: 1.5px dashed {{B}}; outline-offset: -14px; }
.louz-cat{{nophoto}} .louz-cat-img { display: none; }
.louz-cat{{nophoto}} .louz-cat-name { padding: 0; border-bottom: 0; box-shadow: none; font-size: 34px; }
{{phone}} {
.louz-cat-grid { gap: 20px 12px; }
.louz-cat { flex: 1 1 42%; }
.louz-cat-grid:has(.louz-cat:nth-child(5)) .louz-cat { flex-basis: 42%; }
.louz-cat-img { height: 230px; }
.louz-cat-name { padding: 10px 0 8px; font-size: 18px; }
.louz-cat{{nophoto}} { min-height: 150px; padding: 22px; outline-offset: -9px; }
.louz-cat{{nophoto}} .louz-cat-name { font-size: 22px; }
}
</style>
HTML],
        ['{{S}}', 68, 68, 40, 40, false, <<<'HTML'
<div class="louz-block louz-offers">
  <div class="louz-head"><h2 class="louz-h2">{{sale_title}}</h2><a class="louz-more" href="/shop/">{{see_all}}</a></div>
  <div bd-woo="products" class="louz-products"></div>
</div>
HTML],
        ['{{P}}', 48, 48, 32, 32, false, '@trust'],
    ],
    'css' => <<<'CSS'
.louz-trust .louz-trust-item { align-content: start; }
.louz-gallery .bde-swiper__slide .bde-swiper__image { width: 100%; height: 100%; object-fit: cover; }
.louz-offers .louz-products.breakdance-woocommerce { --bde-woo-products-list-gap: 0 56px; }
.louz-offers {{card}} { display: grid; grid-template-columns: minmax(0, 1fr) auto; align-items: center; gap: 20px; padding-block: 20px; border-top: 1px solid rgba(0, 0, 0, 0.16); }
.louz-offers {{card}} .woocommerce-LoopProduct-link { display: grid; grid-template-columns: 132px minmax(0, 1fr); grid-template-rows: 1fr auto auto 1fr; column-gap: 20px; }
.louz-offers {{card}} .bde-woo-product-image { grid-column: 1; grid-row: 1 / -1; }
.louz-offers {{card}} .woocommerce-loop-product__title { grid-column: 2; grid-row: 2; margin: 0 0 4px; font-size: 18px; }
.louz-offers {{card}} .price { grid-column: 2; grid-row: 3; }
.louz-offers {{card}} .onsale { display: none; }
.louz-offers {{card}} .bde-woo-product-footer { margin-top: 0; padding-top: 0; }
.louz-offers {{card}} .button { width: auto; padding-inline: 20px; white-space: nowrap; }
.louz-fb {{card}}:nth-child(4) { display: none; }
{{phone}} {
.louz-offers {{card}} { grid-template-columns: 112px minmax(0, 1fr); gap: 0 14px; padding-block: 16px; }
.louz-offers {{card}} .woocommerce-LoopProduct-link { grid-column: 1 / -1; grid-row: 1; grid-template-columns: 112px minmax(0, 1fr); grid-template-rows: auto auto minmax(52px, 1fr); column-gap: 14px; min-height: 140px; }
.louz-offers {{card}} .woocommerce-loop-product__title { grid-row: 1; margin: 0 0 2px; font-size: 16px; }
.louz-offers {{card}} .price { grid-row: 2; }
.louz-offers {{card}} .bde-woo-product-footer { grid-column: 2; grid-row: 1; align-self: end; }
.louz-fb {{card}}:nth-child(4) { display: flex; }
.louz-pick {{card}}:last-child:nth-child(odd) { grid-column: 1 / -1; display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 0 12px; }
.louz-pick {{card}}:last-child:nth-child(odd) .woocommerce-LoopProduct-link { grid-column: 1 / -1; grid-row: 1; display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); grid-template-rows: 1fr auto auto 54px; column-gap: 12px; }
.louz-pick {{card}}:last-child:nth-child(odd) .bde-woo-product-image { grid-column: 1; grid-row: 1 / -1; }
.louz-pick {{card}}:last-child:nth-child(odd) .woocommerce-loop-product__title { grid-column: 2; grid-row: 2; font-size: 16px; }
.louz-pick {{card}}:last-child:nth-child(odd) .price { grid-column: 2; grid-row: 3; }
.louz-pick {{card}}:last-child:nth-child(odd) .bde-woo-product-footer { grid-column: 2; grid-row: 1; align-self: end; }
}
CSS,
];
