<?php
/**
 * توتة Toota. The home page and options; tools/layout-kit.php builds the rest.
 * The category tiles sit in their own section and climb over the hero with a negative margin on the
 * grid, so their band (0 padding) can still collapse in a store without categories.
 */
$rowHtml = function ($title, $class) {
    return '<div class="toota-block toota-row ' . $class . '"><h2 class="toota-h2">{{' . $title . '}}</h2><div bd-woo="products" class="toota-products"></div><a class="toota-more" href="/shop/">{{see_all}}</a></div>';
};
$kit = [
    'prefix' => 'toota', 'title' => 'Toota', 'width' => 1240, 'radius' => 14,
    'card_ratio' => '1 / 1', 'gallery_ratio' => '1 / 1', 'card_align' => 'center', 'card_button' => 'outline',
    'heading' => [42, 30, 700], 'shop_columns' => [4, 3, 2],
    'photos' => ['hero', 'gift'],
    'rows' => [['featured', 4, [4, 2, 2]], ['sale', 6, [3, 3, 2]]],
    'home' => [
        ['{{F}}', 0, 0, 0, 0, true, <<<'HTML'
<div class="toota-hero">
  <img class="toota-hero-img" src="{{img}}" alt="">
  <div class="toota-hero-shade"></div>
  <div class="toota-hero-inner">
    <h1 class="toota-hero-title"><span class="toota-hero-line">{{hero_title}}</span> <span class="toota-hero-mark">{{hero_mark}}</span></h1>
    <p class="toota-hero-lead">{{hero_lead}}</p>
    <a class="toota-btn" href="/shop/">{{hero_button}}</a>
  </div>
</div>
<style>
.toota-hero { position: relative; display: flex; align-items: center; width: 100%; min-height: clamp(600px, 47vw, 720px); overflow: hidden; direction: rtl; text-align: start; }
.toota-hero-img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: center 40%; }
.toota-hero-shade { position: absolute; inset: 0; background: {{F}}; opacity: 0.9; mask-image: linear-gradient(to left, rgba(0, 0, 0, 0.94) 0%, rgba(0, 0, 0, 0.86) 34%, rgba(0, 0, 0, 0.12) 72%, rgba(0, 0, 0, 0.08) 100%); }
.toota-hero-inner { position: relative; display: flex; flex-direction: column; align-items: flex-start; gap: 24px; width: 100%; max-width: {{w}}; margin-inline: auto; padding: 48px 20px 172px; }
.toota-hero-title { max-width: 600px; margin: 0; color: #FFFFFF; font-size: 60px; line-height: 1.4; font-weight: 700; }
.toota-hero-line { display: inline; }
.toota-hero-mark { display: inline-block; text-decoration-line: underline; text-decoration-style: wavy; text-decoration-color: {{A}}; text-decoration-thickness: 4px; text-underline-offset: 14px; text-decoration-skip-ink: none; }
.toota-hero-lead { max-width: 480px; margin: 14px 0 0; color: #FFFFFF; font-size: 20px; line-height: 1.8; text-wrap: pretty; }
{{phone}} {
.toota-hero { align-items: flex-end; min-height: 560px; }
.toota-hero-img { object-position: center top; }
.toota-hero-shade { opacity: 0.94; mask-image: linear-gradient(to top, rgba(0, 0, 0, 1) 0%, rgba(0, 0, 0, 0.94) 52%, rgba(0, 0, 0, 0) 88%); }
.toota-hero-inner { gap: 14px; padding: 180px 20px 116px; }
.toota-hero-title { font-size: 36px; }
.toota-hero-mark { text-decoration-thickness: 3px; text-underline-offset: 9px; }
.toota-hero-lead { margin-top: 8px; font-size: 17px; line-height: 1.7; }
.toota-hero-inner .toota-btn { width: 100%; }
}
</style>
HTML],
        ['{{P}}', 0, 0, 0, 0, false, <<<'HTML'
<div class="toota-block">
  <div class="toota-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="6" bd-orderby="name" bd-loop-name="Toota category tile">
    <a class="toota-cat" bd-href="term_permalink">
      <img class="toota-cat-img" bd-src="woocommerce_category_image" bd-alt="term_name">
      <h2 class="toota-cat-name" bd-bind="term_name"></h2>
    </a>
  </div>
</div>
<style>
.toota-cat-grid { position: relative; z-index: 2; display: flex; flex-wrap: wrap; justify-content: center; gap: 24px; width: 100%; margin-top: -124px; }
.toota-cat { position: relative; display: flex; align-items: flex-end; flex: 1 1 270px; max-width: 397px; min-width: 0; height: 320px; padding: 20px; border-radius: 20px; overflow: hidden; background: {{S}}; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.14); text-decoration: none; transition: transform 0.3s ease; }
.toota-cat:hover { transform: rotate(-1.5deg); }
.toota-cat-grid:has(> :nth-child(5)) .toota-cat { flex-basis: 380px; }
.toota-cat-img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
.toota-cat-name { position: relative; z-index: 1; display: flex; align-items: center; justify-content: center; width: 100%; min-height: 52px; margin: 0; padding: 6px 16px; border-radius: 12px; background: {{P}}; color: {{T}}; font-size: 21px; line-height: 1.4; font-weight: 700; text-align: center; overflow-wrap: anywhere; }
.toota-cat{{nophoto}} { height: 176px; background: {{A}}; }
{{phone}} {
.toota-cat-grid { gap: 12px; margin-top: -84px; }
.toota-cat { flex: 1 1 calc(50% - 6px); height: 172px; padding: 10px; border-radius: 16px; }
.toota-cat-grid:has(> :nth-child(5)) .toota-cat { flex-basis: calc(50% - 6px); }
.toota-cat:last-child:nth-child(odd) { max-width: none; flex-basis: 100%; }
.toota-cat-name { min-height: 44px; padding: 5px 8px; font-size: 17px; }
.toota-cat{{nophoto}} { height: 120px; }
}
</style>
HTML],
        ['{{P}}', 44, 64, 28, 44, false, '@trust'],
        ['{{S}}', 72, 76, 48, 52, false, $rowHtml('featured_title', 'toota-row-cream')],
        ['{{P}}', 76, 0, 48, 0, false, <<<'HTML'
<div class="toota-gift">
  <div class="toota-gift-text">
    <h2 class="toota-h2 toota-gift-title">{{gift_title}}</h2>
    <ul class="toota-gift-list">
      <li class="toota-gift-item">{{gift_1}}</li>
      <li class="toota-gift-item">{{gift_2}}</li>
      <li class="toota-gift-item">{{gift_3}}</li>
      <li class="toota-gift-item">{{gift_4}}</li>
    </ul>
    <a class="toota-btn" href="/shop/">{{gift_button}}</a>
  </div>
  <img class="toota-gift-img" src="{{img}}" alt="">
</div>
<style>
.toota-gift { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); width: 100%; border-radius: 20px; overflow: hidden; background: {{A}}; direction: rtl; text-align: start; }
.toota-gift-text { display: flex; flex-direction: column; align-items: flex-start; justify-content: center; gap: 24px; min-width: 0; padding: 56px; }
.toota-gift-title { font-size: 38px; text-align: start; }
.toota-gift-list { display: flex; flex-direction: column; gap: 0; width: 100%; margin: 0; padding: 0; list-style: none; }
.toota-gift-item { padding-block: 15px; border-top: 1px solid rgba(0, 0, 0, 0.16); color: {{T}}; font-size: 18px; line-height: 1.7; text-wrap: pretty; }
.toota-gift-img { display: block; width: 100%; height: 0; min-height: max(100%, 460px); object-fit: cover; }
{{phone}} {
.toota-gift { grid-template-columns: minmax(0, 1fr); border-radius: 16px; }
.toota-gift-text { gap: 16px; padding: 26px 20px 28px; }
.toota-gift-title { font-size: 28px; }
.toota-gift-item { padding-block: 12px; font-size: 17px; }
.toota-gift-img { order: -1; height: 240px; min-height: 0; }
}
</style>
HTML],
        ['{{P}}', 76, 80, 48, 56, false, $rowHtml('sale_title', 'toota-row-page')],
    ],
    'css' => <<<'CSS'
.toota-header { border-bottom: 0; }
.toota-h2 { text-align: center; }
.toota-related-head .toota-h2 { text-align: start; }
body:has(.toota-band-sale .toota-band-hide) .toota-gift { margin-bottom: 76px; }
.toota-row { align-items: center; gap: 36px; }
.toota-more { align-self: center; padding: 13px 36px; border: 1.5px solid {{B}}; border-radius: {{r}}; font-size: 17px; font-weight: 700; text-decoration: none; transition: background 0.2s, color 0.2s; }
.toota-more:hover { background: {{B}}; color: #FFFFFF; }
.toota-btn { padding: 15px 38px; font-size: 18px; }
.toota-trust { gap: 24px; }
.toota-trust-item { grid-template-columns: 52px minmax(0, 1fr); column-gap: 18px; padding: 24px; border-radius: 18px; background: {{S}}; }
.toota-trust-icon { width: 52px; height: 52px; margin-top: 0; padding: 14px; border-radius: 50%; background: {{P}}; }
.toota-trust-title { font-size: 19px; }
.toota-trust-text { opacity: 0.85; font-size: 16px; }
{{grid}} { --bde-woo-products-list-gap: 24px; }
{{card}} { padding: 12px 12px 22px; border-radius: 18px; background: {{S}}; text-align: center; }
.toota-row-cream {{card}} { background: {{P}}; }
{{card}} .bde-woo-product-image { border-radius: 12px; }
{{card}} .bde-woo-product-footer { position: absolute; top: 12px; left: 12px; right: 12px; display: flex; flex-direction: column; align-items: center; justify-content: flex-end; aspect-ratio: 1 / 1; margin: 0; padding: 0; transform: translateY(25px); pointer-events: none; }
{{card}} .button { width: 78%; min-height: 50px; padding: 8px 10px; border: 1px solid rgba(0, 0, 0, 0.08); background: {{P}}; color: {{T}}; font-size: 16px; box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08); pointer-events: auto; }
{{card}} .button:hover { border-color: {{B}}; background: {{B}}; color: #FFFFFF; }
{{card}} .added_to_cart { position: absolute; bottom: 56px; padding: 6px 16px; border-radius: 10px; background: {{P}}; color: {{T}}; font-size: 15px; line-height: 1.6; pointer-events: auto; }
{{card}} .woocommerce-loop-product__title { margin: 40px 0 4px; font-size: 19px; line-height: 1.5; font-weight: 700; }
{{phone}} {
.toota-row { gap: 24px; }
body:has(.toota-band-sale .toota-band-hide) .toota-gift { margin-bottom: 52px; }
.toota-more { padding: 11px 28px; font-size: 16px; }
.toota-btn { padding: 13px 28px; font-size: 17px; }
.toota-trust { gap: 12px; }
.toota-trust-item { padding: 16px 18px; column-gap: 14px; }
{{grid}} { --bde-woo-products-list-gap: 12px; }
{{card}} { padding: 8px 8px 16px; border-radius: 14px; }
{{card}} .bde-woo-product-image { border-radius: 10px; }
{{card}} .bde-woo-product-footer { top: 8px; left: 8px; right: 8px; transform: translateY(21px); }
{{card}} .button { width: 90%; min-height: 42px; padding: 6px; font-size: 14px; }
{{card}} .added_to_cart { bottom: 46px; font-size: 13px; }
{{card}} .woocommerce-loop-product__title { margin: 31px 0 2px; font-size: 16px; }
}
CSS,
];
