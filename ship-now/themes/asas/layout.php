<?php
/**
 * أساس Asas. The home page and options; tools/layout-kit.php builds the rest.
 */
$kit = [
    'prefix' => 'asas', 'title' => 'Asas', 'width' => 1292, 'radius' => 10, 'background' => '#FFFFFF',
    'card_ratio' => '4 / 5', 'gallery_ratio' => '4 / 5', 'card_button' => 'outline',
    'heading' => [26, 22, 500], 'header' => 'center', 'titlebar' => 'plain',
    'photos' => ['hero'],
    'rows' => [['featured', 4, [4, 4, 2]], ['sale', 4, [4, 4, 2]]],
    'home' => [
        ['{{P}}', 0, 0, 0, 0, true, <<<'HTML'
<div class="asas-hero">
  <img class="asas-hero-img" src="{{img}}" alt="">
  <div class="asas-hero-shade"></div>
  <div class="asas-hero-text">
    <p class="asas-kick">{{hero_kick}}</p>
    <h1 class="asas-hero-title">{{hero_title}}</h1>
    <p class="asas-hero-lead">{{hero_lead}}</p>
    <a class="asas-hero-btn" href="/shop/">{{hero_button}}</a>
  </div>
</div>
<style>
.asas-hero { position: relative; display: grid; width: 100%; height: clamp(560px, 52vw, 840px); overflow: hidden; background: {{S}}; direction: rtl; text-align: start; }
.asas-hero-img { grid-area: 1 / 1; display: block; width: 100%; height: 100%; min-height: 0; object-fit: cover; object-position: 50% 42%; }
.asas-hero-shade { grid-area: 1 / 1; position: relative; background: linear-gradient(to left, rgba(255, 255, 255, 0.86) 0%, rgba(255, 255, 255, 0.72) 26%, rgba(255, 255, 255, 0) 46%); }
.asas-hero-text { grid-area: 1 / 1; position: relative; align-self: center; justify-self: start; display: flex; flex-direction: column; align-items: flex-start; gap: 20px; width: clamp(300px, 27vw, 460px); margin-right: max(20px, calc((100% - 1252px) / 2)); }
.asas-kick { margin: 0; color: {{T}}; opacity: 0.75; font-size: 14px; line-height: 1.6; font-weight: 500; }
.asas-hero-title { margin: 0; color: {{T}}; font-size: clamp(44px, 4vw, 64px); line-height: 1.35; font-weight: 600; text-wrap: balance; }
.asas-hero-lead { margin: 8px 0 0; color: {{T}}; opacity: 0.85; font-size: 17px; line-height: 1.85; }
.asas-hero-btn { display: inline-flex; align-items: center; justify-content: center; min-height: 52px; margin-top: 8px; padding: 8px 32px; border: 1px solid {{B}}; border-radius: {{r}}; background: {{B}}; color: #FFFFFF; font-size: 15px; line-height: 1.5; font-weight: 500; text-decoration: none; transition: background 0.2s, color 0.2s; }
.asas-hero-btn:hover { border-color: {{F}}; background: {{F}}; color: #FFFFFF; }
{{phone}} {
.asas-hero { height: 584px; }
.asas-hero-img { object-position: 18% 50%; }
.asas-hero-shade { background: linear-gradient(to top, rgba(255, 255, 255, 0.94) 0%, rgba(255, 255, 255, 0.86) 44%, rgba(255, 255, 255, 0) 66%); }
.asas-hero-text { align-self: end; gap: 8px; width: 100%; margin-right: 0; padding: 0 20px 28px; }
.asas-hero-title { font-size: 38px; }
.asas-hero-lead { margin: 0; font-size: 16px; line-height: 1.7; }
.asas-hero-btn { margin-top: 12px; }
}
</style>
HTML],
        ['{{P}}', 80, 80, 48, 48, false, <<<'HTML'
<div class="asas-block">
  <div class="asas-head"><h2 class="asas-h2">{{cats_title}}</h2><a class="asas-more" href="/shop/">{{see_all}} ←</a></div>
  <div class="asas-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="6" bd-orderby="name" bd-loop-name="Asas category tile">
    <a class="asas-cat" bd-href="term_permalink">
      <img class="asas-cat-img" bd-src="woocommerce_category_image" bd-alt="term_name">
      <div class="asas-cat-label"><h3 class="asas-cat-name" bd-bind="term_name"></h3><span class="asas-cat-arrow">←</span></div>
    </a>
  </div>
</div>
<style>
.asas-cat-grid { display: flex; flex-wrap: wrap; gap: 20px; width: 100%; }
.asas-cat { display: grid; flex: 1 1 240px; min-width: 0; overflow: hidden; border-radius: {{r}}; background: {{S}}; text-decoration: none; }
.asas-cat-img { grid-area: 1 / 1; display: block; width: 100%; height: 480px; object-fit: cover; object-position: center 40%; transition: transform 0.6s ease; }
.asas-cat:hover .asas-cat-img { transform: scale(1.03); }
.asas-cat-grid:has(.asas-cat:nth-child(4)) .asas-cat-img { height: 374px; }
.asas-cat-grid:has(.asas-cat:nth-child(5)) .asas-cat { flex-basis: 30%; }
.asas-cat-label { grid-area: 1 / 1; position: relative; align-self: end; justify-self: start; display: flex; align-items: center; gap: 10px; min-height: 44px; max-width: calc(100% - 32px); margin: 16px; padding: 8px 18px 8px 14px; border-radius: {{r}}; background: {{P}}; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08); }
.asas-cat-name { margin: 0; min-width: 0; color: {{T}}; font-size: 16px; line-height: 1.5; font-weight: 500; overflow-wrap: anywhere; }
.asas-cat-arrow { flex-shrink: 0; color: {{T}}; font-size: 17px; line-height: 1.4; transition: transform 0.25s ease; }
.asas-cat:hover .asas-cat-arrow { transform: translateX(-4px); }
.asas-cat{{nophoto}} { min-height: 112px; }
.asas-cat{{nophoto}} .asas-cat-img { display: none; }
.asas-cat{{nophoto}} .asas-cat-label { align-self: center; justify-self: stretch; justify-content: space-between; max-width: 100%; margin: 0; padding: 16px 24px; background: transparent; box-shadow: none; }
.asas-cat{{nophoto}} .asas-cat-name { font-size: 20px; }
{{tablet}} {
.asas-cat { flex-basis: 30%; }
.asas-cat-img { height: 320px; }
.asas-cat-grid:has(.asas-cat:nth-child(4)) .asas-cat-img { height: 320px; }
}
{{phone}} {
.asas-cat-grid { gap: 12px; }
.asas-cat { flex: 1 1 42%; }
.asas-cat-img { height: 212px; object-position: center 68%; }
.asas-cat-grid:has(.asas-cat:nth-child(4)) .asas-cat-img { height: 212px; }
.asas-cat-grid:has(.asas-cat:nth-child(5)) .asas-cat { flex-basis: 42%; }
.asas-cat-label { gap: 8px; min-height: 40px; max-width: calc(100% - 20px); margin: 10px; padding: 6px 14px 6px 10px; }
.asas-cat-name { font-size: 15px; }
.asas-cat{{nophoto}} { min-height: 80px; }
.asas-cat{{nophoto}} .asas-cat-label { padding: 12px 16px; }
.asas-cat{{nophoto}} .asas-cat-name { font-size: 16px; }
}
</style>
HTML],
        ['{{S}}', 80, 80, 48, 48, false, <<<'HTML'
<div class="asas-block">
  <div class="asas-head"><h2 class="asas-h2">{{featured_title}}</h2><a class="asas-more" href="/shop/">{{see_all}} ←</a></div>
  <div bd-woo="products" class="asas-products"></div>
</div>
HTML],
        ['{{P}}', 80, 80, 48, 48, false, <<<'HTML'
<div class="asas-block">
  <div class="asas-head"><h2 class="asas-h2">{{sale_title}}</h2><a class="asas-more" href="/shop/">{{see_all}} ←</a></div>
  <div bd-woo="products" class="asas-products"></div>
</div>
HTML],
        ['{{S}}', 48, 48, 32, 32, false, '@trust'],
    ],
    'footer' => <<<'HTML'
<footer class="asas-footer">
  <div class="asas-footer-inner">
    <div class="asas-footer-brand"><h2 class="asas-footer-name">اسم المتجر</h2><p class="asas-footer-text">{{footer_line}}</p></div>
    <nav class="asas-footer-links">
      <h3 class="asas-footer-title">تسوّق</h3>
      <a class="asas-footer-link" href="/shop/">كل المنتجات</a>
      <a class="asas-footer-link" href="/cart/">السلة</a>
      <a class="asas-footer-link" href="/checkout/">إتمام الطلب</a>
    </nav>
    <nav class="asas-footer-links">
      <h3 class="asas-footer-title">روابط سريعة</h3>
      <a class="asas-footer-link" href="/">الرئيسية</a>
      <a class="asas-footer-link" href="/my-account/">حسابي</a>
    </nav>
  </div>
</footer>
HTML,
    'css' => <<<'CSS'
.asas-block { gap: 32px; }
.asas-head { align-items: center; }
.asas-h2 { line-height: 1.6; overflow-wrap: anywhere; }
.asas-more { padding-bottom: 2px; border-bottom: 1px solid {{T}}; font-size: 15px; font-weight: 500; text-decoration: none; }
.asas-more:hover { border-color: {{B}}; color: {{B}}; }
.asas-page { padding: 28px 20px 80px; }
{{card}} .woocommerce-loop-product__title { font-size: 18px; line-height: 1.5; font-weight: 500; }
{{card}} .price { font-size: 16px; font-weight: 500; }
{{card}} .button { padding: 12px; font-weight: 500; }
.asas-trust-title { font-weight: 600; }
.asas-footer-inner { display: grid; grid-template-columns: minmax(0, 2fr) minmax(0, 1fr) minmax(0, 1fr); align-items: start; gap: 32px 56px; padding: 88px 20px; }
.asas-footer-brand { max-width: 440px; gap: 16px; }
.asas-footer-name { font-size: 28px; }
.asas-footer-links { display: flex; flex-direction: column; flex-wrap: nowrap; align-items: flex-start; gap: 4px; }
.asas-footer-title { margin: 0 0 12px; color: #FFFFFF; font-size: 16px; line-height: 1.6; font-weight: 600; }
{{phone}} {
.asas-block { gap: 24px; }
.asas-more { font-size: 14px; }
.asas-page { padding: 18px 20px 48px; }
{{card}} .woocommerce-loop-product__title { font-size: 15px; }
{{card}} .price { font-size: 15px; }
{{card}} .button { padding: 10px 8px; }
.asas-footer-inner { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 32px 20px; padding: 56px 20px; }
.asas-footer-brand { grid-column: 1 / 3; }
.asas-footer-name { font-size: 24px; }
}
CSS,
];
