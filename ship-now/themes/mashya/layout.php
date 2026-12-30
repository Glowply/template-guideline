<?php
/**
 * مشية Mashya. The home page and options; tools/layout-kit.php builds the rest.
 */
$kit = [
    'prefix' => 'mashya', 'title' => 'Mashya', 'width' => 1252, 'radius' => 16,
    'card_ratio' => '1 / 1', 'gallery_ratio' => '1 / 1', 'card_button' => 'fill',
    'heading' => [32, 26, 800], 'header' => 'row',
    'photos' => ['hero'],
    'rows' => [['featured', 4, [4, 4, 2]], ['sale', 4, [4, 4, 2]]],
    'home' => [
        ['{{F}}', 0, 0, 0, 0, true, <<<'HTML'
<div class="mashya-hero">
  <img class="mashya-hero-img" src="{{img}}" alt="">
  <div class="mashya-hero-shade"></div>
  <div class="mashya-hero-inner">
    <div class="mashya-hero-text">
      <p class="mashya-hero-kicker">{{hero_kicker}}</p>
      <h1 class="mashya-hero-title"><span class="mashya-line">{{hero_title_1}}</span> <span class="mashya-line">{{hero_title_2}}</span></h1>
      <p class="mashya-hero-lead">{{hero_lead}}</p>
      <a class="mashya-hero-btn" href="/shop/">{{hero_button}}</a>
    </div>
  </div>
</div>
<style>
.mashya-line { display: block; }
.mashya-hero { position: relative; width: 100%; height: clamp(580px, 47vw, 740px); background: {{F}}; overflow: hidden; direction: rtl; text-align: start; }
.mashya-hero-img { position: absolute; top: 0; left: 0; display: block; width: 74%; height: 100%; object-fit: cover; object-position: center 60%; }
.mashya-hero-shade { position: absolute; top: 0; left: 0; width: 74.5%; height: 100%; background: linear-gradient(to left, {{F}} 0%, transparent 62%), linear-gradient(to left, rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.12)); }
.mashya-hero-inner { position: relative; display: flex; align-items: center; width: 100%; max-width: {{w}}; height: 100%; margin-inline: auto; padding: 0 20px; }
.mashya-hero-text { display: flex; flex-direction: column; align-items: flex-start; max-width: 520px; }
.mashya-hero-kicker { margin: 0 0 10px; color: #FFFFFF; font-size: 17px; line-height: 1.7; font-weight: 700; }
.mashya-hero-title { margin: 0 0 20px; color: #FFFFFF; font-size: clamp(64px, 6.4vw, 96px); line-height: 1.26; font-weight: 800; }
.mashya-hero-lead { margin: 0 0 32px; max-width: 450px; color: #FFFFFF; font-size: 20px; line-height: 1.75; text-wrap: pretty; }
.mashya-hero-btn { display: inline-flex; align-items: center; justify-content: center; min-height: 64px; padding: 14px 40px; border-radius: {{r}}; background: {{A}}; color: {{T}}; font-size: 18px; line-height: 1.6; font-weight: 700; text-decoration: none; transition: background 0.2s; }
.mashya-hero-btn:hover { background: #FFFFFF; }
{{phone}} {
.mashya-hero { height: 580px; }
.mashya-hero-img { width: 100%; height: 360px; object-position: 32% 60%; }
.mashya-hero-shade { width: 100%; height: 361px; background: linear-gradient(to top, {{F}} 0%, transparent 56%), linear-gradient(to top, rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.08)); }
.mashya-hero-inner { align-items: flex-end; padding: 0 20px 28px; }
.mashya-hero-text { width: 100%; max-width: 100%; }
.mashya-hero-kicker { margin-bottom: 2px; font-size: 15px; }
.mashya-hero-title { margin-bottom: 10px; font-size: 48px; line-height: 1.28; }
.mashya-hero-lead { margin-bottom: 18px; max-width: 100%; font-size: 16px; line-height: 1.7; }
.mashya-hero-btn { width: 100%; min-height: 54px; padding: 10px 24px; font-size: 17px; }
}
</style>
HTML],
        ['{{P}}', 68, 68, 40, 40, false, <<<'HTML'
<div class="mashya-block">
  <div class="mashya-head"><h2 class="mashya-h2">{{cats_title}}</h2><a class="mashya-more" href="/shop/">{{see_all}}</a></div>
  <div class="mashya-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="6" bd-orderby="name" bd-loop-name="Mashya category tile">
    <a class="mashya-cat" bd-href="term_permalink">
      <img class="mashya-cat-img" bd-src="woocommerce_category_image" bd-alt="term_name">
      <h3 class="mashya-cat-name" bd-bind="term_name"></h3>
    </a>
  </div>
</div>
<style>
.mashya-cat-grid { display: flex; flex-wrap: wrap; gap: 14px; width: 100%; }
.mashya-cat { position: relative; display: flex; align-items: flex-end; flex: 1 1 280px; min-width: 0; height: 400px; padding: 16px 20px; border-radius: {{r}}; background: {{F}}; overflow: hidden; text-decoration: none; }
.mashya-cat-grid:has(.mashya-cat:nth-child(4)) .mashya-cat { flex-basis: 20%; height: 372px; }
.mashya-cat-grid:has(.mashya-cat:nth-child(5)) .mashya-cat { flex-basis: 17%; height: 300px; }
.mashya-cat-grid:has(.mashya-cat:nth-child(6)) .mashya-cat { flex-basis: 30%; height: 330px; }
.mashya-cat-img { position: absolute; top: 0; right: 0; display: block; width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease; }
.mashya-cat:hover .mashya-cat-img { transform: scale(1.04); }
.mashya-cat::after { content: ""; position: absolute; top: 0; right: 0; bottom: 0; left: 0; background: linear-gradient(to top, rgba(0, 0, 0, 0.72) 0%, rgba(0, 0, 0, 0.4) 24%, rgba(0, 0, 0, 0) 54%); }
.mashya-cat-name { position: relative; z-index: 1; display: flex; align-items: flex-end; justify-content: space-between; gap: 12px; width: 100%; min-width: 0; margin: 0; color: #FFFFFF; font-size: 21px; line-height: 1.5; font-weight: 700; overflow-wrap: anywhere; }
.mashya-cat-name::after { content: "←"; flex-shrink: 0; font-size: 20px; line-height: 1.5; font-weight: 400; transition: transform 0.25s ease; }
.mashya-cat:hover .mashya-cat-name::after { transform: translateX(-6px); }
.mashya-cat{{nophoto}} { height: auto; min-height: 170px; background: {{S}}; }
.mashya-cat{{nophoto}}::after { display: none; }
.mashya-cat{{nophoto}} .mashya-cat-img { display: none; }
.mashya-cat{{nophoto}} .mashya-cat-name { color: {{T}}; }
{{tablet}} {
.mashya-cat { flex-basis: 200px; height: 320px; }
.mashya-cat-grid:has(.mashya-cat:nth-child(4)) .mashya-cat { flex-basis: 40%; height: 280px; }
.mashya-cat-grid:has(.mashya-cat:nth-child(5)) .mashya-cat { flex-basis: 30%; height: 280px; }
.mashya-cat-grid:has(.mashya-cat:nth-child(6)) .mashya-cat { flex-basis: 30%; height: 280px; }
}
{{phone}} {
.mashya-cat-grid { gap: 12px; }
.mashya-cat { flex-basis: 40%; height: 212px; padding: 12px 14px; }
.mashya-cat-grid:has(.mashya-cat:nth-child(4)) .mashya-cat { flex-basis: 40%; height: 212px; }
.mashya-cat-grid:has(.mashya-cat:nth-child(5)) .mashya-cat { flex-basis: 40%; height: 212px; }
.mashya-cat-grid:has(.mashya-cat:nth-child(6)) .mashya-cat { flex-basis: 40%; height: 212px; }
.mashya-cat:last-child:nth-child(odd) .mashya-cat-img { object-position: center 70%; }
.mashya-cat-name { font-size: 18px; }
.mashya-cat{{nophoto}} { min-height: 110px; }
}
</style>
HTML],
        ['{{P}}', 0, 68, 0, 40, false, '@featured'],
        ['{{P}}', 0, 72, 0, 44, false, '@sale'],
        ['{{S}}', 40, 40, 30, 30, false, '@trust'],
    ],
    'footer' => <<<'HTML'
<footer class="mashya-footer">
  <div class="mashya-footer-inner">
    <div class="mashya-footer-brand"><h2 class="mashya-footer-name">اسم المتجر</h2><p class="mashya-footer-text">{{footer_line}}</p></div>
    <nav class="mashya-footer-col">
      <h3 class="mashya-footer-head">{{footer_shop}}</h3>
      <a class="mashya-footer-link" href="/">الرئيسية</a>
      <a class="mashya-footer-link" href="/shop/">المتجر</a>
    </nav>
    <nav class="mashya-footer-col">
      <h3 class="mashya-footer-head">{{footer_order}}</h3>
      <a class="mashya-footer-link" href="/cart/">السلة</a>
      <a class="mashya-footer-link" href="/checkout/">إتمام الطلب</a>
      <a class="mashya-footer-link" href="/my-account/">حسابي</a>
    </nav>
  </div>
</footer>
HTML,
    'css' => <<<'CSS'
.mashya-block { gap: 26px; }
.mashya-block.mashya-band-sale { padding-top: 0; }
.mashya-more { padding-bottom: 4px; border-bottom: 2px solid {{T}}; font-size: 15px; font-weight: 700; text-decoration: none; }
.mashya-more::after { content: "←"; margin-inline-start: 8px; }
.mashya-more:hover { border-bottom: 2px solid {{B}}; color: {{B}}; }
{{grid}} { --bde-woo-products-list-gap: 30px 18px; }
{{card}} .bde-woo-product-image { margin: 0; }
{{card}} .onsale { top: 12px; right: 12px; padding: 3px 12px; border-radius: 6px; font-size: 13px; font-weight: 700; }
{{card}} .woocommerce-loop-product__title { margin: 14px 0 4px; font-size: 17px; font-weight: 700; }
{{card}} .price { font-size: 17px; font-weight: 700; }
{{card}} .bde-woo-product-footer { padding-top: 12px; }
{{card}} .button { min-height: 46px; border-radius: 12px; font-size: 15px; font-weight: 700; }
.mashya-trust-title { font-size: 16px; }
.mashya-footer .mashya-footer-inner { align-items: flex-start; gap: 32px 96px; max-width: {{w}}; padding: 96px 20px 80px; }
.mashya-footer .mashya-footer-brand { flex: 1 1 380px; max-width: 470px; margin-inline-end: auto; }
.mashya-footer .mashya-footer-name { font-size: 34px; }
.mashya-footer .mashya-footer-text { font-size: 16px; }
.mashya-footer-col { display: flex; flex-direction: column; align-items: flex-start; gap: 6px; min-width: 120px; }
.mashya-footer-head { margin: 0 0 6px; color: #FFFFFF; font-size: 17px; line-height: 1.6; font-weight: 700; }
{{tablet}} {
.mashya-footer .mashya-footer-inner { gap: 32px 40px; padding: 72px 20px 64px; }
.mashya-footer .mashya-footer-brand { flex: 1 1 260px; }
}
{{phone}} {
.mashya-block { gap: 18px; }
{{grid}} { --bde-woo-products-list-gap: 24px 12px; }
{{card}} .onsale { top: 8px; right: 8px; padding: 2px 10px; font-size: 12px; }
{{card}} .woocommerce-loop-product__title { margin-top: 10px; font-size: 15px; }
{{card}} .price { font-size: 15px; }
{{card}} .button { padding: 9px 6px; font-size: 14px; }
.mashya-footer .mashya-footer-inner { flex-direction: row; flex-wrap: wrap; gap: 28px 40px; padding: 48px 20px 40px; }
.mashya-footer .mashya-footer-brand { flex: 1 1 100%; }
.mashya-footer .mashya-footer-name { font-size: 26px; }
}
CSS,
];
