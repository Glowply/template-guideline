<?php
/**
 * خرز Kharaz, from the December template naqsh-jewelry. The home page and options; tools/layout-kit.php builds the rest.
 */
$row = function ($class, $title) {
    return <<<HTML
<div class="kharaz-row $class">
  <div class="kharaz-top"><h2 class="kharaz-h2">$title</h2></div>
  <div bd-woo="products" class="kharaz-products"></div>
</div>
HTML;
};
$kit = [
    'prefix' => 'kharaz', 'title' => 'Kharaz', 'width' => 1292, 'radius' => 0, 'background' => '#FCFBF8',
    'card_ratio' => '1 / 1', 'gallery_ratio' => '1 / 1', 'card_align' => 'center', 'card_button' => 'fill',
    'heading' => [44, 34, 500], 'header' => 'center',
    'photos' => ['hero'],
    'rows' => [['featured', 4, [4, 4, 2]], ['sale', 4, [4, 4, 2]]],
    'home' => [
        ['{{F}}', 8, 8, 7, 7, false, '@strip'],
        ['{{P}}', 24, 24, 12, 12, true, <<<'HTML'
<div class="kharaz-hero">
  <img class="kharaz-hero-img" src="{{img}}" alt="">
  <div class="kharaz-hero-side">
    <div class="kharaz-hero-text">
      <h1 class="kharaz-hero-title">{{hero_title}}</h1>
      <p class="kharaz-hero-lead">{{hero_lead}}</p>
      <a class="kharaz-hero-btn" href="/shop/">{{hero_button}}</a>
    </div>
  </div>
</div>
<style>
.kharaz-hero { position: relative; width: calc(100% - 48px); height: clamp(520px, 40vw, 720px); margin-inline: 24px; overflow: hidden; background: {{F}}; direction: rtl; }
.kharaz-hero-img { position: absolute; top: 0; left: 0; width: 62%; height: 100%; object-fit: cover; object-position: 40% center; }
.kharaz-hero-side { position: absolute; top: 0; right: 0; bottom: 0; left: 0; display: flex; align-items: center; padding-right: max(40px, calc((100% - {{w}}) / 2 + 20px)); background: linear-gradient(to left, {{F}} 0%, {{F}} 39%, transparent 62%); }
.kharaz-hero-text { display: flex; flex-direction: column; align-items: flex-start; width: min(460px, 38vw); text-align: start; }
.kharaz-hero-title { margin: 0; color: #FFFFFF; font-size: clamp(50px, 5vw, 76px); line-height: 1.35; font-weight: 400; text-wrap: balance; }
.kharaz-hero-lead { margin: 22px 0 0; max-width: 400px; color: #FFFFFF; opacity: 0.88; font-size: 18px; line-height: 1.85; text-wrap: pretty; }
.kharaz-hero-btn { display: inline-flex; align-items: center; justify-content: center; min-width: 210px; min-height: 54px; margin-top: 32px; padding: 10px 30px; border: 1px solid #FFFFFF; background: #FFFFFF; color: {{T}}; font-size: 17px; line-height: 1.5; font-weight: 700; text-align: center; text-decoration: none; transition: background 0.2s, color 0.2s; }
.kharaz-hero-btn:hover { background: transparent; color: #FFFFFF; }
{{phone}} {
.kharaz-hero { width: calc(100% - 24px); height: auto; margin-inline: 12px; }
.kharaz-hero-img { position: static; display: block; width: 100%; height: 336px; object-position: 42% center; }
.kharaz-hero-side { position: relative; padding: 4px 20px 24px; background: linear-gradient(to left, {{F}}, {{F}}); }
.kharaz-hero-side::before { content: ""; position: absolute; bottom: 100%; left: 0; right: 0; height: 80px; background: linear-gradient(to top, {{F}}, transparent); }
.kharaz-hero-text { width: 100%; }
.kharaz-hero-title { font-size: 44px; }
.kharaz-hero-lead { margin: 10px 0 0; max-width: 100%; font-size: 16px; line-height: 1.75; }
.kharaz-hero-btn { width: 100%; min-height: 52px; margin-top: 20px; }
}
</style>
HTML],
        ['{{S}}', 72, 72, 44, 44, false, <<<'HTML'
<div class="kharaz-tiles">
  <div class="kharaz-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="6" bd-orderby="name" bd-loop-name="Kharaz category tile">
    <a class="kharaz-cat" bd-href="term_permalink">
      <img class="kharaz-cat-img" bd-src="woocommerce_category_image" bd-alt="term_name">
      <h3 class="kharaz-cat-name" bd-bind="term_name"></h3>
    </a>
  </div>
</div>
<style>
.kharaz-tiles { width: 100%; direction: rtl; }
.kharaz-cat-grid { display: flex; flex-wrap: wrap; gap: 28px; width: 100%; }
.kharaz-cat { position: relative; display: flex; align-items: flex-end; flex: 1 1 28%; min-width: 0; height: 498px; overflow: hidden; background: {{P}}; text-decoration: none; }
.kharaz-cat-grid:has(> :nth-child(4):last-child) .kharaz-cat { flex-basis: 21%; height: 366px; }
.kharaz-cat-grid:has(> :nth-child(5)) .kharaz-cat { height: 430px; }
.kharaz-cat-img { position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; transition: transform 0.7s cubic-bezier(0.2, 0.7, 0.2, 1); }
.kharaz-cat:hover .kharaz-cat-img { transform: scale(1.04); }
.kharaz-cat-name { position: relative; margin: 0; width: 100%; padding: 90px 24px 16px; background: linear-gradient(to top, {{P}} 0%, {{P}} 14%, transparent 100%); color: {{T}}; font-size: clamp(36px, 3.6vw, 54px); line-height: 1.25; font-weight: 400; text-align: end; overflow-wrap: anywhere; }
.kharaz-cat{{nophoto}} { height: auto; min-height: 200px; }
.kharaz-cat{{nophoto}} .kharaz-cat-img { display: none; }
.kharaz-cat{{nophoto}} .kharaz-cat-name { padding-top: 24px; background: transparent; }
{{tablet}} {
.kharaz-cat-grid { gap: 18px; }
.kharaz-cat { height: 340px; }
.kharaz-cat-grid:has(> :nth-child(4):last-child) .kharaz-cat { flex-basis: 40%; height: 300px; }
.kharaz-cat-grid:has(> :nth-child(5)) .kharaz-cat { height: 320px; }
}
{{phone}} {
.kharaz-cat-grid { gap: 12px; }
.kharaz-cat { flex: 1 1 42%; height: 214px; }
.kharaz-cat-grid:has(> :nth-child(4):last-child) .kharaz-cat { flex-basis: 42%; height: 214px; }
.kharaz-cat-grid:has(> :nth-child(5)) .kharaz-cat { height: 214px; }
.kharaz-cat:only-child { height: 300px; }
.kharaz-cat-name { padding: 60px 14px 8px; font-size: 31px; }
.kharaz-cat{{nophoto}} { min-height: 120px; }
.kharaz-cat{{nophoto}} .kharaz-cat-name { padding-top: 14px; }
}
</style>
HTML],
        ['{{P}}', 64, 64, 48, 48, false, $row('kharaz-first', '{{featured_title}}') . <<<'HTML'
<style>
.kharaz-row { display: flex; flex-direction: column; gap: 40px; width: 100%; direction: rtl; }
.kharaz-top { display: flex; flex-direction: column; align-items: center; gap: 12px; text-align: center; }
.kharaz-top::before { content: ""; width: 40px; height: 2px; background: {{A}}; }
{{phone}} {
.kharaz-row { gap: 24px; }
.kharaz-top { gap: 8px; }
}
</style>
HTML],
        ['{{P}}', 0, 72, 0, 52, false, $row('kharaz-offers', '{{sale_title}}')],
    ],
    'footer' => <<<'HTML'
<footer class="kharaz-footer">
  <div class="kharaz-foot">
    <div class="kharaz-foot-col kharaz-foot-about"><p class="kharaz-foot-lead">{{footer_line}}</p></div>
    <nav class="kharaz-foot-col">
      <h3 class="kharaz-foot-title">روابط سريعة</h3>
      <a class="kharaz-foot-link" href="/shop/">المتجر</a>
      <a class="kharaz-foot-link" href="/cart/">السلة</a>
      <a class="kharaz-foot-link" href="/checkout/">إتمام الطلب</a>
      <a class="kharaz-foot-link" href="/my-account/">حسابي</a>
    </nav>
    <div class="kharaz-foot-col">
      <h3 class="kharaz-foot-title">{{help_title}}</h3>
      <p class="kharaz-foot-line">{{help_whatsapp}}</p>
      <p class="kharaz-foot-line">{{help_returns}}</p>
    </div>
  </div>
  <h2 class="kharaz-footer-name">اسم المتجر</h2>
</footer>
<style>
.kharaz-foot { display: grid; grid-template-columns: minmax(0, 1.5fr) minmax(0, 1fr) minmax(0, 1.2fr); gap: 40px; width: 100%; max-width: {{w}}; margin-inline: auto; padding: 64px 20px 24px; text-align: start; }
.kharaz-foot-col { display: flex; flex-direction: column; align-items: flex-start; gap: 6px; min-width: 0; }
.kharaz-foot-lead { margin: 0; max-width: 400px; color: #FFFFFF; font-size: 19px; line-height: 1.8; text-wrap: pretty; }
.kharaz-foot-title { margin: 0 0 8px; color: #FFFFFF; font-size: 24px; line-height: 1.4; font-weight: 500; }
.kharaz-foot-line { margin: 0; max-width: 360px; color: #FFFFFF; opacity: 0.82; font-size: 16px; line-height: 1.8; text-wrap: pretty; }
.kharaz-foot-link { padding-block: 4px; color: #FFFFFF; opacity: 0.82; font-size: 16px; line-height: 1.6; text-decoration: none; }
.kharaz-foot-link:hover { color: #FFFFFF; opacity: 1; text-decoration: underline; text-underline-offset: 5px; }
{{tablet}} {
.kharaz-foot { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 32px; }
.kharaz-foot-about { grid-column: 1 / -1; }
}
{{phone}} {
.kharaz-foot { gap: 28px 20px; padding: 44px 20px 12px; }
.kharaz-foot-line { font-size: 15px; }
.kharaz-foot-link { padding-block: 8px; }
.kharaz-foot-title { margin: 0 0 4px; }
}
</style>
HTML,
    'css' => <<<'CSS'
.kharaz-strip-text { color: #FFFFFF; }
.kharaz-h2 { line-height: 1.35; text-align: center; }
.kharaz-related-head .kharaz-h2 { text-align: start; }
.kharaz-header .kharaz-header-row { min-height: 76px; }
.kharaz-header .kharaz-brand-name { font-size: 34px; }
.kharaz-header .kharaz-logo-slot .glogo-name { font-size: 30px !important; }
.kharaz-offers.kharaz-band { padding-top: 0; padding-bottom: 72px; }
.kharaz-footer { width: 100%; background: {{F}}; direction: rtl; }
.kharaz-footer .kharaz-footer-name { width: 100%; padding: 0px 20px 12px; color: {{A}}; font-size: clamp(76px, 11vw, 168px); line-height: 1.35; font-weight: 400; text-align: center; text-wrap: balance; }
.kharaz-titlebar .kharaz-titlebar-title { font-size: 48px; line-height: 1.35; font-weight: 400; }
.kharaz-pdp .kharaz-pdp-info .kharaz-pdp-title { font-size: 44px; line-height: 1.35; font-weight: 400; }
.kharaz-products.breakdance-woocommerce { --bde-woo-products-list-gap: 40px 22px; }
{{card}} { display: grid; grid-template-columns: minmax(0, 1fr); grid-template-rows: auto auto auto 1fr; gap: 0; text-align: center; }
{{card}} .woocommerce-LoopProduct-link { display: grid; grid-column: 1; grid-row: 1 / 5; grid-template-columns: minmax(0, 1fr); grid-template-rows: subgrid; }
{{card}} .bde-woo-product-image { margin: 0px; }
{{card}} .bde-woo-product-image img { border-radius: 0px; }
{{card}} .onsale { top: 12px; right: 12px; background: #FFFFFF; font-size: 14px; }
{{card}} .woocommerce-loop-product__title { margin: 16px 0 2px; font-size: 24px; line-height: 1.35; font-weight: 500; }
{{card}} .woocommerce-LoopProduct-link .price { font-size: 21px; font-weight: 600; }
{{card}} .woocommerce-LoopProduct-link .price del { font-size: 17px; }
{{card}} .bde-woo-product-footer { display: flex; flex-direction: column; gap: 6px; grid-column: 1; grid-row: 1; align-self: end; z-index: 3; margin: 0; padding: 12px; opacity: 0; transform: translateY(6px); transition: opacity 0.25s, transform 0.25s; }
{{card}}:hover .bde-woo-product-footer { opacity: 1; transform: none; }
{{card}}:focus-within .bde-woo-product-footer { opacity: 1; transform: none; }
{{card}} .button { min-height: 46px; font-size: 16px; font-weight: 500; }
{{card}} .added_to_cart { padding: 6px 12px; background: #FFFFFF; color: {{T}}; font-size: 15px; text-align: center; }
{{tablet}} {
.kharaz-products.breakdance-woocommerce { --bde-woo-products-list-gap: 32px 14px; }
{{card}} .bde-woo-product-footer { grid-row: 5; opacity: 1; transform: none; padding: 12px 0 0; }
{{card}} .woocommerce-loop-product__title { font-size: 21px; }
}
{{phone}} {
.kharaz-h2 { font-size: 36px; }
.kharaz-header .kharaz-header-row { min-height: 0; }
.kharaz-header .kharaz-brand-name { font-size: 28px; }
.kharaz-header .kharaz-logo-slot .glogo-name { font-size: 24px !important; }
.kharaz-offers.kharaz-band { padding-top: 0; padding-bottom: 52px; }
.kharaz-footer .kharaz-footer-name { padding: 0px 20px 12px; font-size: 64px; }
.kharaz-titlebar .kharaz-titlebar-title { font-size: 36px; }
.kharaz-pdp .kharaz-pdp-info .kharaz-pdp-title { font-size: 34px; }
.kharaz-products.breakdance-woocommerce { --bde-woo-products-list-gap: 28px 12px; }
{{card}} .onsale { top: 8px; right: 8px; font-size: 13px; }
{{card}} .woocommerce-loop-product__title { margin: 12px 0 2px; font-size: 21px; }
{{card}} .woocommerce-LoopProduct-link .price { font-size: 19px; }
{{card}} .woocommerce-LoopProduct-link .price del { font-size: 16px; }
{{card}} .button { min-height: 42px; font-size: 15px; }
}
CSS,
];
