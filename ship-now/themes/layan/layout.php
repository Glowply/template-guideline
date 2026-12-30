<?php
/**
 * ليان Layan. The home page and options; tools/layout-kit.php builds the rest.
 */
$kit = [
    'prefix' => 'layan', 'title' => 'Layan', 'width' => 1280, 'radius' => 16,
    'card_ratio' => '4 / 5', 'gallery_ratio' => '4 / 5', 'card_button' => 'outline',
    'heading' => [40, 31, 600], 'titlebar' => 'band',
    'photos' => ['hero', 'style_1', 'style_2'],
    'rows' => [['featured', 4, [4, 4, 2]], ['sale', 3, [3, 3, 2]]],
    'home' => [
        ['{{S}}', 0, 0, 0, 0, true, <<<'HTML'
<div class="layan-hero">
  <div class="layan-hero-photo"><img class="layan-hero-img" src="{{img}}" alt=""></div>
  <div class="layan-hero-text">
    <h1 class="layan-hero-title">{{hero_title}}</h1>
    <p class="layan-hero-lead">{{hero_lead}}</p>
    <a class="layan-btn" href="/shop/">{{hero_button}}</a>
  </div>
</div>
<style>
.layan-hero { position: relative; display: flex; align-items: center; justify-content: flex-end; width: 100%; height: min(700px, 80vh); background: {{S}}; direction: rtl; text-align: start; }
.layan-hero-photo { position: absolute; top: 0; bottom: 0; right: 0; width: 80%; }
.layan-hero-photo::after { content: ""; position: absolute; inset: 0; background: linear-gradient(to right, {{S}} 0%, {{S}} 6%, transparent 48%); }
.layan-hero-img { display: block; width: 100%; height: 100%; object-fit: cover; object-position: center 30%; }
.layan-hero-text { position: relative; display: flex; flex-direction: column; align-items: flex-start; gap: 28px; width: 41%; max-width: 520px; margin-inline-end: max(24px, calc(50% - 640px)); }
.layan-hero-title { margin: 0; color: {{T}}; font-size: clamp(52px, 5.8vw, 84px); line-height: 1.12; font-weight: 600; text-wrap: balance; }
.layan-hero-lead { margin: 0; max-width: 380px; color: {{T}}; font-size: 18px; line-height: 1.85; }
{{phone}} {
.layan-hero { flex-direction: column; align-items: stretch; justify-content: flex-start; height: auto; }
.layan-hero-photo { position: relative; width: 100%; height: 310px; }
.layan-hero-photo::after { background: linear-gradient(to top, {{S}}, transparent 30%); }
.layan-hero-img { object-position: 60% 24%; }
.layan-hero-text { gap: 14px; width: 100%; max-width: 100%; margin-inline-end: 0; padding: 0 20px 32px; }
.layan-hero-title { font-size: 46px; }
.layan-hero-lead { max-width: 100%; font-size: 16px; line-height: 1.75; }
}
</style>
HTML],
        ['{{A}}', 11, 11, 9, 9, false, '@strip'],
        ['{{P}}', 76, 76, 40, 40, false, '@featured'],
        ['{{S}}', 72, 72, 40, 40, false, <<<'HTML'
<div class="layan-style">
  <h2 class="layan-h2">{{style_title}}</h2>
  <div class="layan-looks">
    <div class="layan-look">
      <img class="layan-look-img layan-look-top" src="{{img}}" alt="">
      <h3 class="layan-look-name">{{style_1_title}}</h3>
      <p class="layan-look-text">{{style_1_text}}</p>
    </div>
    <div class="layan-look">
      <img class="layan-look-img" src="{{img}}" alt="">
      <h3 class="layan-look-name">{{style_2_title}}</h3>
      <p class="layan-look-text">{{style_2_text}}</p>
    </div>
    <div class="layan-ask">
      <h3 class="layan-ask-title">{{style_3_title}}</h3>
      <p class="layan-ask-text">{{style_3_text}}</p>
      <a class="layan-btn layan-ask-btn" href="/shop/">{{style_button}}</a>
    </div>
  </div>
</div>
<style>
.layan-style { display: flex; flex-direction: column; gap: 30px; width: 100%; direction: rtl; text-align: start; }
.layan-looks { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; width: 100%; }
.layan-look { display: flex; flex-direction: column; min-width: 0; }
.layan-look-img { display: block; width: 100%; aspect-ratio: 1 / 1; border-radius: {{r}}; object-fit: cover; object-position: 26% center; }
.layan-look-top { object-position: center top; }
.layan-look-name { margin: 16px 0 2px; color: {{T}}; font-size: 28px; line-height: 1.35; font-weight: 600; }
.layan-look-text { margin: 0; color: {{T}}; font-size: 16px; line-height: 1.8; }
.layan-ask { display: flex; flex-direction: column; align-items: flex-start; justify-content: flex-end; gap: 14px; min-width: 0; padding: 36px 32px; border-radius: {{r}}; background: {{B}}; }
.layan-ask-title { margin: 0; color: #FFFFFF; font-size: 44px; line-height: 1.2; font-weight: 600; text-wrap: balance; }
.layan-ask-text { margin: 0 0 12px; color: #FFFFFF; opacity: 0.9; font-size: 17px; line-height: 1.85; }
.layan-ask-btn { border: 1px solid #FFFFFF; background: transparent; }
.layan-ask-btn:hover { border: 1px solid #FFFFFF; background: #FFFFFF; color: {{T}}; }
{{phone}} {
.layan-style { gap: 18px; }
.layan-looks { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px 12px; }
.layan-look-name { margin-top: 10px; font-size: 21px; line-height: 1.3; }
.layan-look-text { font-size: 15px; line-height: 1.65; }
.layan-ask { grid-column: 1 / -1; gap: 8px; padding: 26px 22px; }
.layan-ask-title { font-size: 32px; }
.layan-ask-text { margin-bottom: 8px; font-size: 16px; line-height: 1.75; }
}
</style>
HTML],
        ['{{P}}', 64, 64, 40, 40, false, <<<'HTML'
<div class="layan-block">
  <h2 class="layan-h2">{{cats_title}}</h2>
  <div class="layan-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="6" bd-orderby="name" bd-loop-name="Layan category tile">
    <a class="layan-cat" bd-href="term_permalink">
      <img class="layan-cat-img" bd-src="woocommerce_category_image" bd-alt="term_name">
      <h3 class="layan-cat-name" bd-bind="term_name"></h3>
    </a>
  </div>
</div>
<style>
.layan-cat-grid { display: flex; flex-wrap: wrap; gap: 20px; width: 100%; }
.layan-cat { position: relative; display: flex; align-items: flex-end; flex: 1 1 280px; min-width: 0; height: 500px; padding: 16px; border-radius: {{r}}; background: {{A}}; overflow: hidden; text-decoration: none; }
.layan-cat-grid:has(.layan-cat:nth-child(5)) .layan-cat { flex-basis: 17%; }
.layan-cat-grid:has(.layan-cat:nth-child(6)) .layan-cat { flex-basis: 30%; }
.layan-cat-img { position: absolute; top: 0; right: 0; display: block; width: 100%; height: 100%; object-fit: cover; object-position: center 25%; }
.layan-cat:only-child .layan-cat-img { object-position: center 10%; }
.layan-cat-name { position: relative; width: 100%; margin: 0; padding: 11px 16px 13px; border-radius: 8px; background: #FFFFFF; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12); color: {{T}}; font-size: 27px; line-height: 1.3; font-weight: 600; text-align: center; overflow-wrap: anywhere; transition: background 0.2s, color 0.2s; }
.layan-cat:hover .layan-cat-name { background: {{B}}; color: #FFFFFF; }
.layan-cat{{nophoto}} { align-items: stretch; height: auto; min-height: 250px; }
.layan-cat{{nophoto}} .layan-cat-img { display: none; }
.layan-cat{{nophoto}} .layan-cat-name { display: flex; align-items: center; justify-content: center; padding: 24px; font-size: 40px; }
{{tablet}} {
.layan-cat-grid:has(.layan-cat:nth-child(5)) .layan-cat { flex-basis: 30%; }
.layan-cat { height: 400px; }
}
{{phone}} {
.layan-cat-grid { gap: 12px; }
.layan-cat { flex: 1 1 42%; height: 260px; padding: 8px; }
.layan-cat-grid:has(.layan-cat:nth-child(5)) .layan-cat { flex-basis: 42%; }
.layan-cat-name { padding: 7px 8px 9px; font-size: 20px; }
.layan-cat{{nophoto}} { min-height: 150px; }
.layan-cat{{nophoto}} .layan-cat-name { padding: 12px; font-size: 26px; }
}
</style>
HTML],
        ['{{P}}', 24, 24, 0, 0, false, <<<'HTML'
<div class="layan-block layan-less">
  <div class="layan-head"><h2 class="layan-h2">{{sale_title}}</h2><a class="layan-more" href="/shop/">{{see_all}}</a></div>
  <div bd-woo="products" class="layan-products"></div>
</div>
<style>
.layan-less { padding: 48px 72px 56px; border-radius: {{r}}; background: {{A}}; }
{{tablet}} {
.layan-less { padding: 36px 32px 40px; }
}
{{phone}} {
.layan-less { gap: 18px; padding: 24px 16px 28px; }
}
</style>
HTML],
        ['{{P}}', 48, 48, 32, 32, false, '@trust'],
    ],
    'css' => <<<'CSS'
.layan-header .layan-brand-name { font-size: 36px; }
.layan-header .layan-logo-slot .glogo-name { font-size: 28px !important; }
.layan-trust .layan-trust-item { align-content: start; }
.layan-gallery .bde-swiper__slide .bde-swiper__image { width: 100%; height: 100%; object-fit: cover; }
.layan-trust-item .layan-trust-title { font-size: 23px; line-height: 1.35; }
.layan-products.breakdance-woocommerce { --bde-woo-products-list-gap: 40px 24px; --bde-button-border-radius: {{r}}; }
{{card}} .woocommerce-LoopProduct-link .woocommerce-loop-product__title { font-size: 22px; line-height: 1.35; font-weight: 500; }
{{card}} .woocommerce-LoopProduct-link .price { font-size: 21px; font-weight: 600; }
{{card}} .woocommerce-LoopProduct-link .price del { font-size: 17px; }
{{card}} .bde-woo-product-footer { display: flex; justify-content: flex-start; margin-top: auto; padding-top: 8px; }
{{card}} .bde-woo-product-footer .button { justify-content: flex-start; width: auto; padding: 4px 0; border: 0; border-bottom: 1.5px solid {{B}}; border-radius: 0; background: transparent; color: {{B}}; font-size: 15px; font-weight: 600; }
{{card}} .bde-woo-product-footer .button:hover { border-bottom: 1.5px solid {{T}}; background: transparent; color: {{T}}; }
.layan-less.layan-band { margin-top: 24px; margin-bottom: 24px; padding-top: 48px; padding-bottom: 56px; }
.layan-less {{card}} .bde-woo-product-image img { aspect-ratio: 1 / 1; }
.layan-less {{card}} .price del { opacity: 0.78; }
{{card}} .bde-woo-product-image::after { content: ""; position: absolute; inset: 0; border: 1px solid rgba(0, 0, 0, 0.08); border-radius: {{r}}; pointer-events: none; }
{{tablet}} {
.layan-less.layan-band { padding-top: 36px; padding-bottom: 40px; }
}
{{phone}} {
.layan-less.layan-band { margin-top: 0; margin-bottom: 0; padding-top: 24px; padding-bottom: 28px; }
.layan-header .layan-brand-name { font-size: 28px; }
.layan-header .layan-logo-slot .glogo-name { font-size: 24px !important; }
.layan-products.breakdance-woocommerce { --bde-woo-products-list-gap: 28px 12px; }
{{card}} .woocommerce-LoopProduct-link .woocommerce-loop-product__title { font-size: 19px; }
{{card}} .woocommerce-LoopProduct-link .price { font-size: 19px; }
{{card}} .woocommerce-LoopProduct-link .price del { font-size: 16px; }
.layan-less {{card}}:last-child:nth-child(odd) { grid-column: 1 / -1; display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 0 12px; }
.layan-less {{card}}:last-child:nth-child(odd) .woocommerce-LoopProduct-link { grid-column: 1 / -1; grid-row: 1; display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); grid-template-rows: 1fr auto auto 1fr; column-gap: 12px; }
.layan-less {{card}}:last-child:nth-child(odd) .bde-woo-product-image { grid-column: 1; grid-row: 1 / -1; }
.layan-less {{card}}:last-child:nth-child(odd) .woocommerce-loop-product__title { grid-column: 2; grid-row: 2; margin-top: 0; }
.layan-less {{card}}:last-child:nth-child(odd) .price { grid-column: 2; grid-row: 3; }
.layan-less {{card}}:last-child:nth-child(odd) .bde-woo-product-footer { grid-column: 2; grid-row: 1; align-self: end; }
}
CSS,
];
