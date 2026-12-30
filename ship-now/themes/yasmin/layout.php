<?php
/**
 * ياسمين Yasmin. The home page and options; tools/layout-kit.php builds the rest.
 */
$kit = [
    'prefix' => 'yasmin', 'title' => 'Yasmin', 'width' => 1272, 'radius' => 0,
    'card_ratio' => '4 / 5', 'gallery_ratio' => '4 / 5', 'card_button' => 'fill',
    'heading' => [44, 34, 500], 'header' => 'center',
    'photos' => ['hero', 'day', 'evening'],
    'rows' => [['featured', 4, [4, 4, 2]], ['sale', 4, [4, 4, 2]]],
    'home' => [
        ['{{F}}', 8, 8, 7, 7, false, '@strip'],
        ['{{A}}', 0, 0, 0, 0, true, <<<'HTML'
<div class="yasmin-hero">
  <div class="yasmin-hero-photo"><img class="yasmin-hero-img" src="{{img}}" alt=""></div>
  <div class="yasmin-hero-inner">
    <div class="yasmin-hero-text">
      <p class="yasmin-hero-kicker">{{hero_kicker}}</p>
      <h1 class="yasmin-hero-title"><span class="yasmin-line">{{hero_title_1}}</span> <span class="yasmin-line">{{hero_title_2}}</span></h1>
      <p class="yasmin-hero-lead">{{hero_lead}}</p>
      <a class="yasmin-btn" href="/shop/">{{hero_button}}</a>
    </div>
  </div>
</div>
<style>
.yasmin-line { display: block; }
.yasmin-hero { position: relative; width: 100%; height: clamp(500px, 40vw, 640px); direction: rtl; text-align: start; }
.yasmin-hero-photo { position: absolute; top: 0; right: 0; bottom: 0; left: 0; overflow: hidden; }
.yasmin-hero-photo::after { content: ""; position: absolute; top: 0; right: 0; bottom: 0; left: 0; background: linear-gradient(to left, {{S}} 0%, {{S}} 22%, transparent 58%); opacity: 0.62; }
.yasmin-hero-img { display: block; width: 100%; height: 100%; object-fit: cover; object-position: 0% 40%; }
.yasmin-hero-inner { position: relative; display: flex; align-items: center; width: 100%; max-width: {{w}}; height: 100%; margin-inline: auto; padding: 0 20px; }
.yasmin-hero-text { display: flex; flex-direction: column; align-items: flex-start; max-width: 430px; }
.yasmin-hero-kicker { margin: 0 0 14px; color: {{T}}; font-size: 15px; line-height: 1.7; font-weight: 500; }
.yasmin-hero-title { margin: 0 0 18px; color: {{T}}; font-size: clamp(56px, 4.9vw, 74px); line-height: 1.08; font-weight: 500; }
.yasmin-hero-lead { margin: 0 0 28px; max-width: 370px; color: {{T}}; font-size: 16px; line-height: 1.9; text-wrap: pretty; }
{{tablet}} {
.yasmin-hero { height: 480px; background: {{S}}; }
.yasmin-hero-photo { right: 46%; }
.yasmin-hero-photo::after { display: none; }
.yasmin-hero-img { object-position: 22% 40%; }
.yasmin-hero-text { max-width: 40%; }
.yasmin-hero-title { font-size: 50px; }
}
{{phone}} {
.yasmin-hero { height: auto; background: {{P}}; }
.yasmin-hero-photo { position: relative; right: 0; height: 290px; }
.yasmin-hero-photo::after { display: none; }
.yasmin-hero-img { object-position: 22% 40%; }
.yasmin-hero-inner { height: auto; padding: 0; background: {{P}}; }
.yasmin-hero-text { width: 100%; max-width: 100%; padding: 22px 20px 8px; }
.yasmin-hero-kicker { margin-bottom: 6px; font-size: 14px; }
.yasmin-hero-title { margin-bottom: 10px; font-size: 50px; }
.yasmin-hero-lead { margin-bottom: 18px; max-width: 100%; font-size: 15px; line-height: 1.8; }
}
</style>
HTML],
        ['{{P}}', 64, 64, 40, 40, false, <<<'HTML'
<div class="yasmin-block">
  <div class="yasmin-head"><h2 class="yasmin-h2">{{cats_title}}</h2><a class="yasmin-more" href="/shop/">{{cats_link}}</a></div>
  <div class="yasmin-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="6" bd-orderby="name" bd-loop-name="Yasmin category tile">
    <a class="yasmin-cat" bd-href="term_permalink">
      <img class="yasmin-cat-img" bd-src="woocommerce_category_image" bd-alt="term_name">
      <p class="yasmin-cat-name" bd-bind="term_name"></p>
    </a>
  </div>
</div>
<style>
.yasmin-cat-grid { display: flex; flex-wrap: wrap; gap: 16px; width: 100%; }
.yasmin-cat { position: relative; display: flex; align-items: flex-end; flex: 1 1 280px; min-width: 0; height: 440px; padding: 12px; background: {{A}}; overflow: hidden; text-decoration: none; }
.yasmin-cat-grid:has(.yasmin-cat:nth-child(4)) .yasmin-cat { flex-basis: 20%; height: 408px; }
.yasmin-cat-grid:has(.yasmin-cat:nth-child(5)) .yasmin-cat { flex-basis: 17%; height: 322px; }
.yasmin-cat-grid:has(.yasmin-cat:nth-child(6)) .yasmin-cat { flex-basis: 30%; height: 400px; }
.yasmin-cat-img { position: absolute; top: 0; right: 0; display: block; width: 100%; height: 100%; object-fit: cover; object-position: center 18%; transition: transform 0.6s ease; }
.yasmin-cat:hover .yasmin-cat-img { transform: scale(1.03); }
.yasmin-cat-name { position: relative; display: flex; align-items: center; justify-content: space-between; gap: 12px; width: 100%; min-width: 0; min-height: 48px; margin: 0; padding: 8px 16px; background: #FFFFFF; color: {{T}}; font-size: 15px; line-height: 1.6; font-weight: 500; overflow-wrap: anywhere; transition: background 0.25s, color 0.25s; }
.yasmin-cat-name::after { content: "←"; flex-shrink: 0; font-size: 17px; line-height: 1; }
.yasmin-cat:hover .yasmin-cat-name { background: {{B}}; color: #FFFFFF; }
.yasmin-cat{{nophoto}} { height: auto; min-height: 148px; background: {{A}}; }
.yasmin-cat{{nophoto}} .yasmin-cat-img { display: none; }
{{tablet}} {
.yasmin-cat { flex-basis: 200px; height: 330px; }
.yasmin-cat-grid:has(.yasmin-cat:nth-child(4)) .yasmin-cat { flex-basis: 40%; height: 320px; }
.yasmin-cat-grid:has(.yasmin-cat:nth-child(5)) .yasmin-cat { flex-basis: 30%; height: 300px; }
.yasmin-cat-grid:has(.yasmin-cat:nth-child(6)) .yasmin-cat { flex-basis: 30%; height: 300px; }
}
{{phone}} {
.yasmin-cat-grid { gap: 10px; }
.yasmin-cat { flex-basis: 40%; height: 214px; padding: 8px; }
.yasmin-cat-grid:has(.yasmin-cat:nth-child(4)) .yasmin-cat { flex-basis: 40%; height: 214px; }
.yasmin-cat-grid:has(.yasmin-cat:nth-child(5)) .yasmin-cat { flex-basis: 40%; height: 214px; }
.yasmin-cat-grid:has(.yasmin-cat:nth-child(6)) .yasmin-cat { flex-basis: 40%; height: 214px; }
.yasmin-cat-name { min-height: 42px; padding: 6px 12px; font-size: 14px; }
}
</style>
HTML],
        ['{{P}}', 12, 64, 0, 40, false, '@featured'],
        ['{{S}}', 64, 64, 36, 40, false, <<<'HTML'
<div class="yasmin-duo">
  <div class="yasmin-duo-text">
    <p class="yasmin-duo-kicker">{{duo_kicker}}</p>
    <h2 class="yasmin-duo-title"><span class="yasmin-line">{{duo_title_1}}</span> <span class="yasmin-line">{{duo_title_2}}</span></h2>
    <p class="yasmin-duo-lead">{{duo_text}}</p>
    <a class="yasmin-more" href="/shop/">{{duo_link}}</a>
  </div>
  <div class="yasmin-duo-item">
    <img class="yasmin-duo-img" src="{{img}}" alt="">
    <h3 class="yasmin-duo-name">{{day_title}}</h3>
    <p class="yasmin-duo-note">{{day_text}}</p>
  </div>
  <div class="yasmin-duo-item">
    <img class="yasmin-duo-img" src="{{img}}" alt="">
    <h3 class="yasmin-duo-name">{{evening_title}}</h3>
    <p class="yasmin-duo-note">{{evening_text}}</p>
  </div>
</div>
<style>
.yasmin-duo { display: grid; grid-template-columns: minmax(0, 2fr) minmax(0, 1fr) minmax(0, 1fr); gap: 22px; align-items: center; width: 100%; direction: rtl; text-align: start; }
.yasmin-duo-text { display: flex; flex-direction: column; align-items: flex-start; min-width: 0; padding-inline-end: 40px; }
.yasmin-duo-kicker { margin: 0 0 12px; color: {{T}}; font-size: 16px; line-height: 1.7; }
.yasmin-duo-title { margin: 0 0 14px; color: {{T}}; font-size: clamp(46px, 4.2vw, 60px); line-height: 1.12; font-weight: 500; }
.yasmin-duo-lead { margin: 0 0 20px; max-width: 390px; color: {{T}}; font-size: 16px; line-height: 1.9; text-wrap: pretty; }
.yasmin-duo-item { min-width: 0; }
.yasmin-duo-img { display: block; width: 100%; aspect-ratio: 4 / 5; object-fit: cover; object-position: center 22%; }
.yasmin-duo-name { margin: 14px 0 0; color: {{T}}; font-size: 26px; line-height: 1.35; font-weight: 500; }
.yasmin-duo-note { margin: 0; color: {{T}}; font-size: 15px; line-height: 1.75; text-wrap: pretty; }
{{phone}} {
.yasmin-duo { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px 12px; align-items: start; }
.yasmin-duo-text { grid-column: 1 / -1; padding-inline-end: 0; }
.yasmin-duo-kicker { margin-bottom: 4px; font-size: 14px; }
.yasmin-duo-title { margin-bottom: 8px; font-size: 40px; }
.yasmin-duo-lead { margin-bottom: 12px; max-width: 100%; font-size: 15px; line-height: 1.8; }
.yasmin-duo-name { margin-top: 10px; font-size: 23px; }
.yasmin-duo-note { font-size: 14px; line-height: 1.7; }
}
</style>
HTML],
        ['{{P}}', 64, 64, 40, 40, false, '@sale'],
        ['{{P}}', 0, 44, 0, 32, false, '@trust'],
    ],
    'footer' => <<<'HTML'
<footer class="yasmin-footer">
  <div class="yasmin-footer-inner">
    <div class="yasmin-footer-top">
      <p class="yasmin-footer-text">{{footer_line}}</p>
      <nav class="yasmin-footer-links">
        <a class="yasmin-footer-link" href="/">الرئيسية</a>
        <a class="yasmin-footer-link" href="/shop/">المتجر</a>
        <a class="yasmin-footer-link" href="/cart/">السلة</a>
        <a class="yasmin-footer-link" href="/checkout/">إتمام الطلب</a>
        <a class="yasmin-footer-link" href="/my-account/">حسابي</a>
      </nav>
    </div>
    <h2 class="yasmin-footer-name">اسم المتجر</h2>
  </div>
</footer>
HTML,
    'css' => <<<'CSS'
.yasmin-header .yasmin-brand-name { font-size: 38px; line-height: 1.1; }
.yasmin-header .yasmin-logo-slot .glogo-name { font-size: 28px !important; }
.yasmin-strip-text { color: #FFFFFF; font-size: 13px; }
.yasmin-block { gap: 26px; }
.yasmin-head { align-items: flex-end; }
.yasmin-h2 { line-height: 1.2; }
.yasmin-more { padding-bottom: 4px; border-bottom: 1px solid {{T}}; font-size: 14px; font-weight: 500; text-decoration: none; }
.yasmin-more:hover { border-bottom: 1px solid {{B}}; color: {{B}}; }
.yasmin-btn { padding: 13px 34px; font-size: 15px; font-weight: 600; }
{{grid}} { --bde-woo-products-list-gap: 36px 22px; }
{{card}} .bde-woo-product-image { margin: 0; }
{{card}} .bde-woo-product-image img { border-radius: 0; }
{{card}} .onsale { top: 12px; right: 12px; padding: 3px 12px; font-size: 12px; font-weight: 600; }
{{card}} .woocommerce-loop-product__title { margin: 14px 0 2px; font: inherit; font-size: 15px; line-height: 1.6; font-weight: 500; }
{{card}} .price { font-size: 20px; line-height: 1.4; font-weight: 500; }
{{card}} .price del { font-size: 17px; }
{{card}} .bde-woo-product-footer { position: absolute; top: 0; left: 0; right: 0; display: flex; flex-direction: column; justify-content: flex-end; aspect-ratio: 4 / 5; margin: 0; padding: 12px; pointer-events: none; }
{{card}} .bde-woo-product-footer .button { min-height: 44px; font-size: 14px; font-weight: 600; pointer-events: auto; }
{{card}} .bde-woo-product-footer .added_to_cart { margin-top: 6px; padding: 8px 12px; background: {{P}}; color: {{T}}; font-size: 14px; line-height: 1.6; text-align: center; pointer-events: auto; }
.yasmin-trust { padding-top: 40px; border-top: 1px solid rgba(0, 0, 0, 0.14); }
.yasmin-trust-title { font: inherit; font-size: 15px; line-height: 1.6; font-weight: 600; }
.yasmin-trust-text { font-size: 14px; }
.yasmin-footer .yasmin-footer-inner { flex-direction: column; align-items: stretch; max-width: {{w}}; gap: 40px; padding: 64px 20px 48px; }
.yasmin-footer-top { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-start; gap: 24px 56px; }
.yasmin-footer .yasmin-footer-text { max-width: 400px; font-size: 15px; }
.yasmin-footer .yasmin-footer-name { color: #FFFFFF; opacity: 0.6; font-size: clamp(88px, 9vw, 132px); line-height: 1.05; font-weight: 500; text-align: center; text-wrap: balance; }
{{tablet}} {
{{grid}} { --bde-woo-products-list-gap: 28px 14px; }
.yasmin-duo-text { padding-inline-end: 12px; }
}
{{phone}} {
.yasmin-header .yasmin-brand-name { font-size: 30px; }
.yasmin-header .yasmin-logo-slot .glogo-name { font-size: 24px !important; }
.yasmin-block { gap: 18px; }
{{grid}} { --bde-woo-products-list-gap: 26px 12px; }
{{card}} .onsale { top: 8px; right: 8px; padding: 2px 10px; }
{{card}} .woocommerce-loop-product__title { font-size: 14px; }
{{card}} .price { font-size: 18px; }
{{card}} .price del { font-size: 16px; }
{{card}} .bde-woo-product-footer { padding: 8px; }
{{card}} .bde-woo-product-footer .button { padding: 9px 6px; font-size: 13px; }
.yasmin-trust { padding-top: 32px; }
.yasmin-footer .yasmin-footer-inner { gap: 26px; padding: 40px 20px 32px; }
.yasmin-footer .yasmin-footer-name { font-size: 58px; }
}
CSS,
];
