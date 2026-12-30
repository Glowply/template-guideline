<?php
/**
 * صدى Sada, from the December template louz-bags. The home page and options; tools/layout-kit.php builds the rest.
 */
$kit = [
    'prefix' => 'sada', 'title' => 'Sada', 'width' => 1400, 'radius' => 0,
    'card_ratio' => '3 / 4', 'gallery_ratio' => '4 / 5', 'card_button' => 'outline',
    'heading' => [36, 26, 400],
    'photos' => ['hero'],
    'rows' => [['featured', 3, [3, 3, 2]], ['sale', 4, [4, 2, 2]]],
    'home' => [
        ['{{F}}', 0, 0, 0, 0, true, <<<'HTML'
<div class="sada-hero">
  <img class="sada-hero-img" src="{{img}}" alt="">
  <div class="sada-hero-shade">
    <div class="sada-hero-text">
      <h1 class="sada-hero-title">{{hero_title}}</h1>
      <p class="sada-hero-lead">{{hero_lead}}</p>
      <a class="sada-hero-btn" href="/shop/">{{hero_button}}</a>
    </div>
  </div>
</div>
<style>
.sada-hero { position: relative; width: 100%; height: clamp(560px, 49vw, 780px); overflow: hidden; background: {{F}}; direction: rtl; }
.sada-hero-img { display: block; width: 100%; height: 100%; object-fit: cover; object-position: 30% 20%; }
.sada-hero-shade { position: absolute; top: 0; right: 0; bottom: 0; left: 0; display: flex; align-items: center; justify-content: flex-start; padding: 60px max(40px, calc((100% - {{w}}) / 2 + 20px)) 24px 0; background: linear-gradient(to left, rgba(0, 0, 0, 0.66) 0%, rgba(0, 0, 0, 0.62) 40%, rgba(0, 0, 0, 0) 66%); }
.sada-hero-text { display: flex; flex-direction: column; align-items: center; width: min(540px, 40vw); text-align: center; }
.sada-hero-title { margin: 0; color: #FFFFFF; font-size: clamp(44px, 5vw, 76px); line-height: 1.4; font-weight: 300; text-wrap: balance; }
.sada-hero-lead { margin: 24px 0 0; max-width: 440px; color: #FFFFFF; font-size: 20px; line-height: 1.75; text-wrap: balance; }
.sada-hero-btn { display: inline-flex; align-items: center; justify-content: center; min-width: 230px; min-height: 58px; margin-top: 36px; padding: 10px 32px; border: 1px solid #FFFFFF; background: #FFFFFF; color: {{T}}; font-size: 18px; line-height: 1.5; font-weight: 700; text-align: center; text-decoration: none; transition: background 0.25s, color 0.25s; }
.sada-hero-btn:hover { background: transparent; color: #FFFFFF; }
{{phone}} {
.sada-hero { height: auto; }
.sada-hero-img { height: 296px; object-position: 34% 30%; }
.sada-hero-shade { position: static; padding: 24px 20px 32px; background: linear-gradient(to left, {{F}}, {{F}}); }
.sada-hero-text { width: 100%; }
.sada-hero-title { font-size: 36px; }
.sada-hero-lead { margin: 12px 0 0; font-size: 17px; line-height: 1.65; }
.sada-hero-btn { width: 100%; min-height: 52px; margin-top: 20px; }
}
</style>
HTML],
        ['{{P}}', 88, 0, 48, 0, false, <<<'HTML'
<div class="sada-block sada-tiles">
  <div class="sada-head"><h2 class="sada-h2">{{cats_title}}</h2><a class="sada-more" href="/shop/">{{see_all}}</a></div>
  <div class="sada-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="6" bd-orderby="name" bd-loop-name="Sada category tile">
    <a class="sada-cat" bd-href="term_permalink">
      <img class="sada-cat-img" bd-src="woocommerce_category_image" bd-alt="term_name">
      <div class="sada-cat-row">
        <h3 class="sada-cat-name" bd-bind="term_name"></h3>
        <div class="sada-cat-go"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m11 6-6 6 6 6"/></svg></div>
      </div>
    </a>
  </div>
</div>
<style>
.sada-cat-grid { display: flex; flex-wrap: wrap; gap: 20px; width: 100%; }
.sada-cat { position: relative; display: flex; align-items: flex-end; flex: 1 1 28%; min-width: 0; height: 560px; overflow: hidden; background: {{F}}; text-decoration: none; }
.sada-cat-grid:has(> :nth-child(4):last-child) .sada-cat { flex-basis: 21%; height: 433px; }
.sada-cat-grid:has(> :nth-child(5)) .sada-cat { height: 480px; }
.sada-cat-img { position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; object-position: center 60%; transition: transform 0.8s cubic-bezier(0.2, 0.7, 0.2, 1); }
.sada-cat:hover .sada-cat-img { transform: scale(1.05); }
.sada-cat-row { position: relative; display: flex; align-items: center; justify-content: space-between; gap: 16px; width: 100%; padding: 120px 28px 28px; background: linear-gradient(to top, rgba(0, 0, 0, 0.76) 0%, rgba(0, 0, 0, 0.6) 42%, rgba(0, 0, 0, 0) 100%); }
.sada-cat-name { margin: 0; min-width: 0; color: #FFFFFF; font-size: 26px; line-height: 1.5; font-weight: 400; overflow-wrap: anywhere; }
.sada-cat-go { display: flex; align-items: center; justify-content: center; flex: 0 0 48px; height: 48px; border: 1px solid rgba(255, 255, 255, 0.75); border-radius: 50%; color: #FFFFFF; transition: background 0.25s, color 0.25s; }
.sada-cat-go .bde-f-svg-icon2 { width: 20px; height: 20px; }
.sada-cat-go svg { display: block; width: 20px; height: 20px; }
.sada-cat:hover .sada-cat-go { background: #FFFFFF; color: {{T}}; }
.sada-cat{{nophoto}} { height: auto; min-height: 220px; }
.sada-cat{{nophoto}} .sada-cat-img { display: none; }
.sada-cat{{nophoto}} .sada-cat-row { padding-top: 28px; background: transparent; }
.sada-cat{{nophoto}} .sada-cat-name { font-size: 30px; }
{{tablet}} {
.sada-cat { height: 420px; }
.sada-cat-grid:has(> :nth-child(4):last-child) .sada-cat { flex-basis: 40%; }
.sada-cat-row { padding: 100px 20px 20px; }
.sada-cat-name { font-size: 22px; }
}
{{phone}} {
.sada-cat-grid { gap: 12px; }
.sada-cat { flex: 1 1 42%; height: 226px; }
.sada-cat-grid:has(> :nth-child(4):last-child) .sada-cat { flex-basis: 42%; height: 226px; }
.sada-cat-grid:has(> :nth-child(5)) .sada-cat { height: 226px; }
.sada-cat:only-child { height: 300px; }
.sada-cat-row { padding: 70px 14px 12px; }
.sada-cat-name { font-size: 19px; }
.sada-cat-go { display: none; }
.sada-cat{{nophoto}} { min-height: 130px; }
.sada-cat{{nophoto}} .sada-cat-row { padding-top: 14px; }
.sada-cat{{nophoto}} .sada-cat-name { font-size: 21px; }
}
</style>
HTML],
        ['{{P}}', 88, 88, 48, 48, false, <<<'HTML'
<div class="sada-block sada-lead">
  <div class="sada-head"><h2 class="sada-lead-title">{{featured_title}}</h2><a class="sada-more" href="/shop/">{{see_all}}</a></div>
  <div bd-woo="products" class="sada-products"></div>
</div>
<style>
.sada-lead-title { margin: 0; padding-bottom: 6px; border-bottom: 2px solid {{T}}; color: {{T}}; font-size: 26px; line-height: 1.5; font-weight: 500; }
{{phone}} {
.sada-lead-title { font-size: 21px; }
}
</style>
HTML],
        ['{{P}}', 0, 96, 0, 52, false, <<<'HTML'
<div class="sada-block sada-offers">
  <div class="sada-head"><h2 class="sada-h2">{{sale_title}}</h2><a class="sada-more" href="/shop/">{{see_all}}</a></div>
  <div bd-woo="products" class="sada-products"></div>
</div>
HTML],
    ],
    'footer' => <<<'HTML'
<footer class="sada-footer">
  <div class="sada-foot">
    <div class="sada-foot-brand"><h2 class="sada-footer-name">اسم المتجر</h2><p class="sada-foot-line">{{footer_line}}</p></div>
    <nav class="sada-foot-col">
      <h3 class="sada-foot-title">روابط سريعة</h3>
      <a class="sada-foot-link" href="/shop/">المتجر</a>
      <a class="sada-foot-link" href="/cart/">السلة</a>
      <a class="sada-foot-link" href="/checkout/">إتمام الطلب</a>
      <a class="sada-foot-link" href="/my-account/">حسابي</a>
    </nav>
    <div class="sada-foot-col">
      <h3 class="sada-foot-title">{{help_title}}</h3>
      <p class="sada-foot-line">{{help_whatsapp}}</p>
      <p class="sada-foot-line">{{help_returns}}</p>
    </div>
  </div>
</footer>
<style>
.sada-foot { display: grid; grid-template-columns: minmax(0, 1.6fr) minmax(0, 1fr) minmax(0, 1.2fr); gap: 48px; width: 100%; max-width: {{w}}; margin-inline: auto; padding: 72px 20px 76px; text-align: start; }
.sada-foot-brand { display: flex; flex-direction: column; align-items: flex-start; gap: 14px; min-width: 0; }
.sada-foot-col { display: flex; flex-direction: column; align-items: flex-start; gap: 8px; min-width: 0; }
.sada-foot-title { margin: 0 0 10px; color: #FFFFFF; font-size: 17px; line-height: 1.6; font-weight: 500; }
.sada-foot-line { margin: 0; max-width: 400px; color: {{S}}; opacity: 0.86; font-size: 16px; line-height: 1.8; text-wrap: pretty; }
.sada-foot-link { padding-block: 4px; color: {{S}}; opacity: 0.86; font-size: 16px; line-height: 1.6; text-decoration: none; }
.sada-foot-link:hover { color: #FFFFFF; opacity: 1; text-decoration: underline; text-underline-offset: 5px; }
{{tablet}} {
.sada-foot { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 36px; }
.sada-foot-brand { grid-column: 1 / -1; }
}
{{phone}} {
.sada-foot { gap: 30px 20px; padding: 44px 20px 48px; }
.sada-foot-title { margin: 0 0 4px; }
.sada-foot-link { padding-block: 8px; }
.sada-foot-col { gap: 4px; }
.sada-foot-line { font-size: 15px; }
}
</style>
HTML,
    'css' => <<<'CSS'
.sada-header .sada-nav { margin-inline: auto; gap: 40px; }
.sada-header .sada-tools { margin-inline-start: 0; }
.sada-block { gap: 36px; }
.sada-tiles.sada-band { padding-bottom: 0; }
.sada-offers.sada-band { padding-top: 0; padding-bottom: 96px; }
.sada-more { font-size: 16px; font-weight: 500; text-decoration-thickness: 1px; }
.sada-products.breakdance-woocommerce { --bde-woo-products-list-gap: 48px 40px; }
{{card}} .bde-woo-product-image { margin: 0px; }
{{card}} .bde-woo-product-image img { border-radius: 0px; }
{{card}} .onsale { top: 14px; right: 14px; font-size: 14px; }
{{card}} .woocommerce-loop-product__title { margin: 20px 0 6px; font-size: 19px; font-weight: 500; }
{{card}} .price { font-size: 20px; font-weight: 500; }
{{card}} .price del { font-size: 16px; }
{{card}} .bde-woo-product-footer { padding-top: 24px; }
{{card}} .button { min-height: 52px; font-size: 17px; font-weight: 500; }
{{tablet}} {
.sada-header .sada-nav { gap: 22px; }
.sada-products.breakdance-woocommerce { --bde-woo-products-list-gap: 40px 24px; }
}
{{phone}} {
.sada-header .sada-nav { margin-inline: 0; gap: 16px; }
.sada-block { gap: 22px; }
.sada-tiles.sada-band { padding-bottom: 0; }
.sada-offers.sada-band { padding-top: 0; padding-bottom: 52px; }
.sada-more { font-size: 15px; }
.sada-products.breakdance-woocommerce { --bde-woo-products-list-gap: 32px 12px; }
{{card}} .onsale { top: 8px; right: 8px; font-size: 13px; }
{{card}} .woocommerce-loop-product__title { margin: 14px 0 4px; font-size: 16px; }
{{card}} .price { font-size: 17px; }
{{card}} .price del { font-size: 14px; }
{{card}} .bde-woo-product-footer { padding-top: 14px; }
{{card}} .button { min-height: 46px; font-size: 15px; }
.sada-lead .sada-products.breakdance-woocommerce ul.products { display: flex; gap: 12px; width: calc(100% + 40px); max-width: none; margin-inline: -20px; padding-inline: 20px; overflow-x: auto; scroll-snap-type: x mandatory; scroll-padding-inline: 20px; scrollbar-width: none; }
.sada-lead {{card}} { flex: 0 0 72%; width: 72%; scroll-snap-align: start; }
}
CSS,
];
