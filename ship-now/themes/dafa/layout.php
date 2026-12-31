<?php
/**
 * دفا Dafa. The home page and options; tools/layout-kit.php builds the rest.
 */
$kit = [
    'prefix' => 'dafa', 'title' => 'Dafa', 'width' => 1280, 'radius' => 0,
    'card_ratio' => '3 / 4', 'gallery_ratio' => '1 / 1', 'card_button' => 'fill',
    'heading' => [30, 25, 400], 'header' => 'center', 'center_rows' => true,
    'photos' => ['hero', 'summer', 'winter', 'bath', 'mattress'],
    'rows' => [['featured', 6, [6, 3, 2]], ['sale', 4, [4, 4, 2]]],
    'home' => [
        ['{{A}}', 0, 0, 0, 0, true, <<<'HTML'
<div class="dafa-hero">
  <div class="dafa-hero-text">
    <p class="dafa-hero-kicker">{{hero_kicker}}</p>
    <h1 class="dafa-hero-title"><span class="dafa-line">{{hero_word_1}}</span> <span class="dafa-line">{{hero_word_2}}</span> <span class="dafa-line">{{hero_word_3}}</span></h1>
    <p class="dafa-hero-lead">{{hero_lead}}</p>
    <a class="dafa-btn" href="/shop/">{{hero_button}}</a>
  </div>
  <img class="dafa-hero-img" src="{{img}}" alt="">
</div>
<style>
.dafa-line { display: block; }
.dafa-hero { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); width: 100%; min-height: clamp(480px, 36.2vw, 620px); direction: rtl; text-align: start; }
.dafa-hero-text { display: flex; flex-direction: column; align-items: flex-start; justify-content: center; min-width: 0; padding: 48px max(20px, calc(100% - {{w}} / 2 + 20px)) 48px 48px; }
.dafa-hero-kicker { margin: 0 0 14px; color: {{T}}; font-size: 15px; line-height: 1.7; }
.dafa-hero-title { margin: 0 0 16px; color: {{T}}; font-size: clamp(46px, 3.7vw, 60px); line-height: 1.24; font-weight: 500; }
.dafa-hero-lead { margin: 0 0 24px; max-width: 360px; color: {{T}}; font-size: 17px; line-height: 1.8; text-wrap: pretty; }
.dafa-hero-img { display: block; width: 100%; height: 0; min-height: 100%; object-fit: cover; object-position: 40% center; }
{{phone}} {
.dafa-hero { grid-template-columns: minmax(0, 1fr); min-height: 0; }
.dafa-hero-text { padding: 22px 20px 30px; }
.dafa-hero-kicker { display: none; }
.dafa-hero-title { margin-bottom: 8px; font-size: 38px; line-height: 1.22; }
.dafa-hero-lead { margin-bottom: 16px; max-width: 100%; font-size: 16px; line-height: 1.7; }
.dafa-hero-img { order: -1; height: 250px; min-height: 0; }
}
</style>
HTML],
        ['{{P}}', 68, 68, 40, 40, false, <<<'HTML'
<div class="dafa-block">
  <div class="dafa-intro">
    <h2 class="dafa-h2">{{cats_title}}</h2>
    <p class="dafa-intro-text">{{cats_text}}</p>
  </div>
  <div class="dafa-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="6" bd-orderby="name" bd-loop-name="Dafa category tile">
    <a class="dafa-cat" bd-href="term_permalink">
      <img class="dafa-cat-img" bd-src="woocommerce_category_image" bd-alt="term_name">
      <h3 class="dafa-cat-name" bd-bind="term_name"></h3>
      <span class="dafa-cat-go">{{tile_link}}</span>
    </a>
  </div>
</div>
<style>
.dafa-intro { display: flex; flex-direction: column; align-items: center; gap: 4px; text-align: center; }
.dafa-intro-text { margin: 0; color: {{T}}; font-size: 15px; line-height: 1.7; }
.dafa-cat-grid { display: flex; flex-wrap: wrap; gap: 16px; width: 100%; }
.dafa-cat { position: relative; display: flex; flex-direction: column; align-items: flex-start; justify-content: flex-end; flex: 1 1 280px; min-width: 0; height: 420px; padding: 20px 22px; background: {{A}}; overflow: hidden; text-decoration: none; }
.dafa-cat-grid:has(.dafa-cat:nth-child(4)) .dafa-cat { flex-basis: 20%; height: 385px; }
.dafa-cat-grid:has(.dafa-cat:nth-child(5)) .dafa-cat { flex-basis: 30%; height: 360px; }
.dafa-cat-img { position: absolute; top: 0; right: 0; display: block; width: 100%; height: 100%; object-fit: cover; object-position: center 60%; transition: transform 0.6s ease; }
.dafa-cat:hover .dafa-cat-img { transform: scale(1.03); }
.dafa-cat::after { content: ""; position: absolute; top: 0; right: 0; bottom: 0; left: 0; background: linear-gradient(to top, rgba(0, 0, 0, 0.68) 0%, rgba(0, 0, 0, 0.42) 26%, rgba(0, 0, 0, 0) 56%); }
.dafa-cat-name { position: relative; z-index: 1; margin: 0; max-width: 100%; color: #FFFFFF; font-size: 21px; line-height: 1.5; font-weight: 500; overflow-wrap: anywhere; }
.dafa-cat-go { position: relative; z-index: 1; color: #FFFFFF; font-size: 15px; line-height: 1.6; }
.dafa-cat-go::after { content: " ←"; }
.dafa-cat:hover .dafa-cat-go { text-decoration: underline; text-underline-offset: 5px; }
.dafa-cat{{nophoto}} { height: auto; min-height: 190px; }
.dafa-cat{{nophoto}}::after { display: none; }
.dafa-cat{{nophoto}} .dafa-cat-img { display: none; }
.dafa-cat{{nophoto}} .dafa-cat-name { color: {{T}}; font-size: 24px; }
.dafa-cat{{nophoto}} .dafa-cat-go { color: {{T}}; }
{{tablet}} {
.dafa-cat { flex-basis: 200px; height: 330px; }
.dafa-cat-grid:has(.dafa-cat:nth-child(4)) .dafa-cat { flex-basis: 40%; height: 300px; }
.dafa-cat-grid:has(.dafa-cat:nth-child(5)) .dafa-cat { flex-basis: 30%; height: 290px; }
}
{{phone}} {
.dafa-cat-grid { gap: 12px; }
.dafa-cat { flex-basis: 40%; height: 209px; padding: 14px; }
.dafa-cat-grid:has(.dafa-cat:nth-child(4)) .dafa-cat { flex-basis: 40%; height: 209px; }
.dafa-cat-grid:has(.dafa-cat:nth-child(5)) .dafa-cat { flex-basis: 40%; height: 209px; }
.dafa-cat-name { font-size: 18px; }
.dafa-cat-go { font-size: 14px; }
.dafa-cat{{nophoto}} { min-height: 120px; }
.dafa-cat{{nophoto}} .dafa-cat-name { font-size: 19px; }
}
</style>
HTML],
        ['{{P}}', 0, 64, 0, 40, false, <<<'HTML'
<div class="dafa-block">
  <div class="dafa-intro"><h2 class="dafa-h2">{{featured_title}}</h2></div>
  <div bd-woo="products" class="dafa-products dafa-new"></div>
  <a class="dafa-all" href="/shop/">{{see_all}}</a>
</div>
<style>
.dafa-all { display: inline-flex; align-items: center; justify-content: center; align-self: center; min-height: 48px; margin-top: 10px; padding: 10px 28px; border: 1px solid {{T}}; color: {{T}}; font-size: 15px; line-height: 1.6; font-weight: 500; text-decoration: none; transition: background 0.2s, color 0.2s; }
.dafa-all:hover { background: {{B}}; color: #FFFFFF; }
{{phone}} {
.dafa-all { margin-top: 4px; }
}
</style>
HTML],
        ['{{P}}', 0, 0, 0, 0, false, <<<'HTML'
<div class="dafa-bento">
  <a class="dafa-tile dafa-tile-big" href="/shop/">
    <img class="dafa-tile-img" src="{{img}}" alt="">
    <h3 class="dafa-tile-title"><span class="dafa-line">{{summer_title_1}}</span> <span class="dafa-line">{{summer_title_2}}</span></h3>
    <p class="dafa-tile-text">{{summer_text}}</p>
  </a>
  <a class="dafa-tile" href="/shop/">
    <img class="dafa-tile-img" src="{{img}}" alt="">
    <h3 class="dafa-tile-name">{{winter_title}}</h3>
    <p class="dafa-tile-text">{{winter_text}}</p>
  </a>
  <a class="dafa-tile" href="/shop/">
    <img class="dafa-tile-img" src="{{img}}" alt="">
    <h3 class="dafa-tile-name">{{bath_title}}</h3>
    <p class="dafa-tile-text">{{bath_text}}</p>
  </a>
  <div class="dafa-tile dafa-size">
    <img class="dafa-tile-img" src="{{img}}" alt="">
    <h3 class="dafa-size-title">{{size_title}}</h3>
    <p class="dafa-size-text">{{size_text}}</p>
    <a class="dafa-btn-light" href="/shop/">{{size_button}}</a>
  </div>
</div>
<style>
.dafa-bento { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); grid-auto-rows: 250px; gap: 12px; width: 100%; direction: rtl; text-align: start; }
.dafa-tile { position: relative; display: flex; flex-direction: column; align-items: flex-start; justify-content: flex-end; min-width: 0; padding: 20px 22px; background: {{F}}; overflow: hidden; text-decoration: none; }
.dafa-tile-big { grid-column: span 2; grid-row: span 2; padding: 26px; }
.dafa-tile-img { position: absolute; top: 0; right: 0; display: block; width: 100%; height: 100%; object-fit: cover; object-position: center 72%; }
.dafa-tile::after { content: ""; position: absolute; top: 0; right: 0; bottom: 0; left: 0; background: linear-gradient(to top, rgba(0, 0, 0, 0.74) 0%, rgba(0, 0, 0, 0.48) 34%, rgba(0, 0, 0, 0.04) 74%); }
.dafa-tile-title { position: relative; z-index: 1; margin: 0 0 6px; color: #FFFFFF; font-size: 34px; line-height: 1.35; font-weight: 500; }
.dafa-tile-name { position: relative; z-index: 1; margin: 0 0 2px; color: #FFFFFF; font-size: 24px; line-height: 1.4; font-weight: 500; }
.dafa-tile-text { position: relative; z-index: 1; margin: 0; max-width: 400px; color: #FFFFFF; font-size: 16px; line-height: 1.65; text-wrap: pretty; }
.dafa-size { grid-column: span 2; justify-content: center; padding: 24px 26px; }
.dafa-size::after { background: linear-gradient(to left, rgba(0, 0, 0, 0.78) 0%, rgba(0, 0, 0, 0.6) 46%, rgba(0, 0, 0, 0.05) 100%); }
.dafa-size-title { position: relative; z-index: 1; margin: 0 0 4px; color: #FFFFFF; font-size: 30px; line-height: 1.4; font-weight: 500; }
.dafa-size-text { position: relative; z-index: 1; margin: 0 0 16px; max-width: 370px; color: #FFFFFF; font-size: 16px; line-height: 1.7; text-wrap: pretty; }
.dafa-size .dafa-btn-light { position: relative; z-index: 1; min-height: 44px; padding: 9px 24px; font-size: 15px; font-weight: 500; }
{{phone}} {
.dafa-bento { grid-template-columns: repeat(2, minmax(0, 1fr)); grid-auto-rows: auto; }
.dafa-tile { height: 220px; padding: 14px; }
.dafa-tile-big { grid-row: auto / auto; height: 360px; padding: 20px; }
.dafa-tile-title { font-size: 30px; }
.dafa-tile-name { font-size: 20px; }
.dafa-tile-text { font-size: 15px; line-height: 1.55; }
.dafa-size { height: 300px; padding: 22px 20px; }
.dafa-size::after { background: linear-gradient(to left, rgba(0, 0, 0, 0.76) 0%, rgba(0, 0, 0, 0.42) 100%); }
.dafa-size-title { font-size: 26px; }
}
</style>
HTML],
        ['{{P}}', 68, 68, 40, 40, false, <<<'HTML'
<div class="dafa-block">
  <div class="dafa-intro"><h2 class="dafa-h2">{{sale_title}}</h2></div>
  <div bd-woo="products" class="dafa-products"></div>
</div>
HTML],
        ['{{S}}', 40, 40, 30, 30, false, '@trust'],
    ],
    'footer' => <<<'HTML'
<footer class="dafa-footer">
  <div class="dafa-footer-inner">
    <div class="dafa-footer-brand"><h2 class="dafa-footer-name">اسم المتجر</h2><p class="dafa-footer-text">{{footer_line}}</p></div>
    <nav class="dafa-footer-col">
      <h3 class="dafa-footer-head">{{footer_shop}}</h3>
      <a class="dafa-footer-link" href="/">الرئيسية</a>
      <a class="dafa-footer-link" href="/shop/">المتجر</a>
    </nav>
    <nav class="dafa-footer-col">
      <h3 class="dafa-footer-head">{{footer_order}}</h3>
      <a class="dafa-footer-link" href="/cart/">السلة</a>
      <a class="dafa-footer-link" href="/checkout/">إتمام الطلب</a>
      <a class="dafa-footer-link" href="/my-account/">حسابي</a>
    </nav>
  </div>
</footer>
HTML,
    'css' => <<<'CSS'
.dafa-page { min-height: 64vh; }
.dafa-header .dafa-header-row { min-height: 74px; }
.dafa-header .dafa-search input { text-overflow: ellipsis; }
.dafa-block { gap: 24px; }
.dafa-h2 { font-size: 32px; text-align: center; }
body:has(.dafa-band-sale .dafa-band-hide) .dafa-bento { margin-bottom: 68px; }
.dafa-btn { min-height: 48px; padding: 11px 30px; font-size: 16px; font-weight: 500; }
{{grid}} { --bde-woo-products-list-gap: 30px 18px; }
{{card}} .bde-woo-product-image { margin: 0; }
{{card}} .bde-woo-product-image img { border-radius: 0; }
{{card}} .onsale { font-size: 13px; font-weight: 500; }
{{card}} .woocommerce-loop-product__title { margin: 12px 0 2px; font-size: 16px; font-weight: 400; }
{{card}} .price { font-size: 16px; font-weight: 700; }
{{card}} .bde-woo-product-footer { padding-top: 12px; }
{{card}} .button { min-height: 44px; font-size: 15px; font-weight: 500; }
.dafa-new.breakdance-woocommerce { --bde-woo-products-list-gap: 28px 14px; }
.dafa-new.breakdance-woocommerce:not(:has(li.product:nth-child(5))) { --bde-woo-products-list-products-per-row: 4; }
.dafa-trust-title { font-size: 16px; font-weight: 500; }
.dafa-footer .dafa-footer-inner { align-items: flex-start; gap: 32px 96px; max-width: {{w}}; padding: 60px 20px; }
.dafa-footer .dafa-footer-brand { flex: 1 1 380px; max-width: 460px; margin-inline-end: auto; }
.dafa-footer-col { display: flex; flex-direction: column; align-items: flex-start; gap: 4px; min-width: 120px; }
.dafa-footer-head { margin: 0 0 6px; color: #FFFFFF; font-size: 16px; line-height: 1.6; font-weight: 500; }
{{tablet}} {
.dafa-new.breakdance-woocommerce:not(:has(li.product:nth-child(5))) { --bde-woo-products-list-products-per-row: 2; }
.dafa-footer .dafa-footer-inner { gap: 32px 40px; }
.dafa-footer .dafa-footer-brand { flex: 1 1 260px; }
}
{{phone}} {
.dafa-header .dafa-header-row { min-height: 0; }
.dafa-block { gap: 18px; }
.dafa-h2 { font-size: 26px; }
body:has(.dafa-band-sale .dafa-band-hide) .dafa-bento { margin-bottom: 40px; }
{{grid}} { --bde-woo-products-list-gap: 26px 12px; }
.dafa-new.breakdance-woocommerce { --bde-woo-products-list-gap: 26px 12px; }
{{card}} .woocommerce-loop-product__title { margin-top: 10px; font-size: 15px; }
{{card}} .price { font-size: 15px; }
{{card}} .button { padding: 9px 6px; font-size: 14px; }
.dafa-footer .dafa-footer-inner { flex-direction: row; flex-wrap: wrap; gap: 26px 40px; padding: 40px 20px; }
.dafa-footer .dafa-footer-brand { flex: 1 1 100%; }
}
CSS,
];
