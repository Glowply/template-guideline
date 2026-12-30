<?php
/**
 * هالة Hala. The home page and options; tools/layout-kit.php builds the rest.
 */
$kit = [
    'prefix' => 'hala', 'title' => 'Hala', 'width' => 1160, 'radius' => 14, 'background' => '#FFFFFF',
    'card_ratio' => '1 / 1', 'gallery_ratio' => '1 / 1', 'card_button' => 'outline',
    'heading' => [40, 28, 800], 'titlebar' => 'plain',
    'photos' => ['hero', 'banner_1', 'banner_2'],
    'rows' => [['featured', 4, [4, 4, 2]], ['sale', 4, [4, 4, 2]]],
    'home' => [
        ['{{P}}', 72, 72, 16, 40, false, <<<'HTML'
<div class="hala-hero">
  <div class="hala-panel">
    <div class="hala-copy">
      <p class="hala-pill">{{hero_pill}}</p>
      <h1 class="hala-hero-title">{{hero_title}}</h1>
      <p class="hala-hero-lead">{{hero_lead}}</p>
      <a class="hala-hero-btn" href="/shop/">{{hero_button}}</a>
    </div>
    <img class="hala-hero-img" src="{{img}}" alt="">
  </div>
  <div class="hala-banners">
    <a class="hala-banner" href="/shop/">
      <img class="hala-banner-img" src="{{img}}" alt="">
      <div class="hala-banner-copy">
        <p class="hala-banner-kick">{{banner_1_kick}}</p>
        <h2 class="hala-banner-title">{{banner_1_title}}</h2>
        <span class="hala-banner-link">{{banner_1_link}} ›</span>
      </div>
    </a>
    <a class="hala-banner" href="/shop/">
      <img class="hala-banner-img" src="{{img}}" alt="">
      <div class="hala-banner-copy">
        <p class="hala-banner-kick">{{banner_2_kick}}</p>
        <h2 class="hala-banner-title">{{banner_2_title}}</h2>
        <span class="hala-banner-link">{{banner_2_link}} ›</span>
      </div>
    </a>
  </div>
</div>
<style>
.hala-hero { display: grid; grid-template-columns: minmax(0, 5fr) minmax(0, 2fr); gap: 20px; width: 100%; direction: rtl; text-align: start; }
.hala-panel { display: grid; grid-template-columns: minmax(0, 3fr) minmax(0, 2fr); align-items: center; gap: 32px; padding: 40px; border-radius: 20px; background: {{S}}; }
.hala-copy { display: flex; flex-direction: column; align-items: flex-start; min-width: 0; }
.hala-pill { margin: 0 0 16px; padding: 4px 14px; border-radius: 999px; background: {{P}}; color: {{T}}; font-size: 14px; line-height: 1.6; font-weight: 700; }
.hala-hero-title { margin: 0; color: {{T}}; font-size: 60px; line-height: 1.5; font-weight: 800; text-wrap: balance; overflow-wrap: anywhere; }
.hala-hero-lead { margin: 28px 0 20px; max-width: 360px; color: {{T}}; opacity: 0.75; font-size: 18px; line-height: 1.7; }
.hala-hero-btn { display: inline-flex; align-items: center; justify-content: center; min-height: 48px; padding: 10px 28px; border-radius: 999px; background: {{B}}; color: #FFFFFF; font-size: 16px; line-height: 1.5; font-weight: 700; text-decoration: none; transition: background 0.2s; }
.hala-hero-btn:hover { background: {{F}}; color: #FFFFFF; }
.hala-hero-img { display: block; width: 100%; height: 524px; object-fit: cover; object-position: center; border-radius: {{r}}; }
.hala-banners { display: grid; grid-template-rows: minmax(0, 1fr) minmax(0, 1fr); gap: 20px; min-width: 0; }
.hala-banner { position: relative; display: flex; align-items: flex-end; min-height: 220px; overflow: hidden; border-radius: 20px; background: {{F}}; text-decoration: none; }
.hala-banner-img { position: absolute; top: 0; left: 0; display: block; width: 100%; height: 100%; object-fit: cover; object-position: center; filter: brightness(0.42); transition: filter 0.2s; }
.hala-banner:hover .hala-banner-img { filter: brightness(0.34); }
.hala-banner-copy { position: relative; z-index: 1; display: flex; flex-direction: column; align-items: flex-start; gap: 4px; min-width: 0; padding: 24px; text-align: start; }
.hala-banner-kick { margin: 0; color: #FFFFFF; font-size: 14px; line-height: 1.6; }
.hala-banner-title { margin: 0; color: #FFFFFF; font-size: 22px; line-height: 1.5; font-weight: 700; text-wrap: balance; overflow-wrap: anywhere; }
.hala-banner-link { color: #FFFFFF; font-size: 14px; line-height: 1.6; font-weight: 700; }
.hala-banner:hover .hala-banner-link { color: #FFFFFF; text-decoration: underline; text-underline-offset: 5px; }
{{tablet}} {
.hala-hero { grid-template-columns: minmax(0, 1fr); }
.hala-hero-title { font-size: 44px; }
.hala-hero-img { height: 400px; }
.hala-banners { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); grid-template-rows: auto; }
}
{{phone}} {
.hala-hero { gap: 12px; }
.hala-panel { grid-template-columns: minmax(0, 1fr); gap: 20px; padding: 20px; border-radius: 16px; }
.hala-pill { margin: 0 0 8px; font-size: 13px; }
.hala-hero-title { font-size: 30px; line-height: 1.45; }
.hala-hero-lead { margin: 8px 0 16px; max-width: 100%; font-size: 15px; }
.hala-hero-img { height: 140px; object-position: center 42%; border-radius: 10px; }
.hala-banners { gap: 12px; }
.hala-banner { min-height: 136px; border-radius: 16px; }
.hala-banner-copy { gap: 0; padding: 14px; }
.hala-banner-kick { font-size: 13px; }
.hala-banner-title { font-size: 17px; }
.hala-banner-link { font-size: 13px; }
}
</style>
HTML],
        ['{{P}}', 72, 72, 40, 40, false, <<<'HTML'
<div class="hala-block">
  <h2 class="hala-h2">{{cats_title}}</h2>
  <div class="hala-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="6" bd-orderby="name" bd-loop-name="Hala category tile">
    <a class="hala-cat" bd-href="term_permalink">
      <img class="hala-cat-img" bd-src="woocommerce_category_image" bd-alt="term_name">
      <h3 class="hala-cat-name" bd-bind="term_name"></h3>
    </a>
  </div>
</div>
<style>
.hala-cat-grid { display: flex; flex-wrap: wrap; gap: 20px 16px; width: 100%; }
.hala-cat { display: flex; flex-direction: column; flex: 1 1 120px; gap: 12px; min-width: 0; text-decoration: none; }
.hala-cat-img { display: block; width: 100%; height: 220px; object-fit: cover; object-position: center 60%; border-radius: {{r}}; background: {{S}}; transition: opacity 0.2s ease; }
.hala-cat:hover .hala-cat-img { opacity: 0.88; }
.hala-cat-grid:has(.hala-cat:nth-child(5)) .hala-cat-img { height: 176px; }
.hala-cat-name { margin: 0; color: {{T}}; font-size: 16px; line-height: 1.6; font-weight: 700; text-align: center; text-wrap: balance; overflow-wrap: anywhere; }
.hala-cat:hover .hala-cat-name { color: {{B}}; }
.hala-cat{{nophoto}} { justify-content: center; min-height: 128px; padding: 20px; border-radius: {{r}}; background: {{S}}; }
.hala-cat{{nophoto}} .hala-cat-img { display: none; }
.hala-cat{{nophoto}} .hala-cat-name { font-size: 20px; }
{{tablet}} {
.hala-cat-img { height: 176px; }
.hala-cat-grid:has(.hala-cat:nth-child(5)) .hala-cat { flex-basis: 30%; }
}
{{phone}} {
.hala-cat-grid { gap: 16px 12px; }
.hala-cat { flex: 1 1 28%; gap: 8px; }
.hala-cat-img { height: 112px; }
.hala-cat-grid:has(.hala-cat:nth-child(4)) .hala-cat { flex-basis: 42%; }
.hala-cat-grid:has(.hala-cat:nth-child(5)) .hala-cat { flex-basis: 28%; }
.hala-cat-grid:has(.hala-cat:nth-child(5)) .hala-cat-img { height: 112px; }
.hala-cat-name { font-size: 14px; }
.hala-cat{{nophoto}} { min-height: 96px; padding: 12px; }
.hala-cat{{nophoto}} .hala-cat-name { font-size: 16px; }
}
</style>
HTML],
        ['{{P}}', 72, 72, 0, 40, false, <<<'HTML'
<div class="hala-block">
  <div class="hala-head"><h2 class="hala-h2">{{featured_title}}</h2><a class="hala-more" href="/shop/">{{see_all}} ›</a></div>
  <div bd-woo="products" class="hala-products"></div>
</div>
HTML],
        ['{{S}}', 72, 72, 40, 40, false, <<<'HTML'
<div class="hala-block">
  <div class="hala-head"><h2 class="hala-h2">{{sale_title}}</h2><a class="hala-more" href="/shop/">{{see_all}} ›</a></div>
  <div bd-woo="products" class="hala-products"></div>
</div>
HTML],
        ['{{P}}', 56, 56, 32, 32, false, '@trust'],
    ],
    'footer' => <<<'HTML'
<footer class="hala-footer">
  <div class="hala-footer-inner">
    <div class="hala-footer-brand"><h2 class="hala-footer-name">اسم المتجر</h2><p class="hala-footer-text">{{footer_line}}</p></div>
    <nav class="hala-footer-links">
      <h3 class="hala-footer-title">تسوّق</h3>
      <a class="hala-footer-link" href="/shop/">كل المنتجات</a>
      <a class="hala-footer-link" href="/cart/">السلة</a>
      <a class="hala-footer-link" href="/checkout/">إتمام الطلب</a>
    </nav>
    <nav class="hala-footer-links">
      <h3 class="hala-footer-title">الصفحات</h3>
      <a class="hala-footer-link" href="/">الرئيسية</a>
      <a class="hala-footer-link" href="/my-account/">حسابي</a>
    </nav>
  </div>
</footer>
HTML,
    'css' => <<<'CSS'
.hala-block { gap: 28px; }
.hala-h2 { line-height: 1.5; overflow-wrap: anywhere; }
.hala-more { color: {{B}}; font-size: 14px; font-weight: 700; text-decoration: none; }
.hala-more:hover { color: {{F}}; text-decoration: underline; text-underline-offset: 6px; }
{{grid}} { --bde-woo-products-list-gap: 32px 32px; }
{{card}} .bde-woo-product-image { border-radius: 4px; }
{{card}} .onsale { border-radius: 4px; }
{{card}} .woocommerce-loop-product__title { font-size: 16px; font-weight: 400; }
{{card}} .price { font-size: 16px; }
{{card}} .button { padding: 13px 12px; border-color: {{T}}; border-radius: 4px; color: {{T}}; }
.hala-footer-inner { display: grid; grid-template-columns: minmax(0, 2fr) minmax(0, 1fr) minmax(0, 1fr); align-items: start; gap: 32px 40px; padding: 56px 20px; }
.hala-footer-brand { max-width: 400px; }
.hala-footer-name { font-size: 24px; }
.hala-footer-links { display: flex; flex-direction: column; flex-wrap: nowrap; align-items: flex-start; gap: 4px; }
.hala-footer-title { margin: 0 0 8px; color: #FFFFFF; font-size: 16px; line-height: 1.6; font-weight: 700; }
{{phone}} {
.hala-block { gap: 20px; }
{{grid}} { --bde-woo-products-list-gap: 24px 12px; }
{{card}} .woocommerce-loop-product__title { font-size: 15px; }
{{card}} .button { padding: 10px 8px; }
.hala-footer-inner { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 28px 20px; padding: 40px 20px; }
.hala-footer-brand { grid-column: 1 / 3; }
}
CSS,
];
