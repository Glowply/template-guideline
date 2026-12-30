<?php
/**
 * حركة Harka, from the December template nabd-sportswear. The home page and options; tools/layout-kit.php builds the rest.
 */
$arrow = '<div class="harka-arrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 17 7 7"/><path d="M7 16V7h9"/></svg></div>';
$row = function ($class, $title, $text) use ($arrow) {
    return <<<HTML
<div class="harka-row $class">
  <div class="harka-top"><h2 class="harka-h2">$title</h2><p class="harka-sub">$text</p></div>
  <div bd-woo="products" class="harka-products"></div>
  <a class="harka-go" href="/shop/"><span class="harka-go-text">{{see_all}}</span>$arrow</a>
</div>
HTML;
};
$kit = [
    'prefix' => 'harka', 'title' => 'Harka', 'width' => 1320, 'radius' => 4,
    'card_ratio' => '5 / 6', 'gallery_ratio' => '4 / 5', 'card_align' => 'center', 'card_button' => 'fill',
    'heading' => [40, 28, 700],
    'photos' => ['hero', 'band_1', 'band_2', 'outfit', 'piece_1', 'piece_2', 'closing'],
    'rows' => [['featured', 4, [4, 4, 2]], ['sale', 4, [4, 4, 2]]],
    'home' => [
        ['{{F}}', 8, 8, 7, 7, false, '@strip'],
        ['{{P}}', 24, 0, 0, 0, true, <<<HTML
<div class="harka-hero">
  <img class="harka-hero-img" src="{{img}}" alt="">
  <div class="harka-hero-side">
    <div class="harka-hero-text">
      <h1 class="harka-hero-title">{{hero_title}}</h1>
      <p class="harka-hero-lead">{{hero_lead}}</p>
      <a class="harka-main" href="/shop/"><span class="harka-go-text">{{hero_button}}</span>$arrow</a>
    </div>
  </div>
</div>
<style>
.harka-hero { position: relative; width: calc(100% - 48px); height: clamp(480px, 40vw, 580px); margin-inline: 24px; overflow: hidden; background: {{S}}; direction: rtl; }
.harka-hero-img { display: block; width: 100%; height: 100%; object-fit: cover; object-position: 50% 12%; }
.harka-hero-side { position: absolute; top: 0; right: 0; bottom: 0; left: 0; display: flex; align-items: center; padding-right: max(32px, calc((100% - {{w}}) / 2 + 20px)); background: linear-gradient(to left, {{S}} 0%, {{S}} 34%, transparent 62%); }
.harka-hero-text { display: flex; flex-direction: column; align-items: flex-start; width: min(480px, 40vw); text-align: start; }
.harka-hero-title { margin: 0; color: {{T}}; font-size: clamp(40px, 4.2vw, 60px); line-height: 1.35; font-weight: 700; text-wrap: balance; }
.harka-hero-lead { margin: 18px 0 0; max-width: 400px; color: {{T}}; opacity: 0.86; font-size: 18px; line-height: 1.8; text-wrap: pretty; }
.harka-main { display: inline-flex; align-items: center; justify-content: center; gap: 12px; min-height: 52px; margin-top: 28px; padding: 10px 28px; border: 1px solid {{B}}; border-radius: {{r}}; background: {{B}}; color: #FFFFFF; font-size: 16px; line-height: 1.5; font-weight: 700; text-decoration: none; transition: background 0.2s; }
.harka-main:hover { border-color: {{F}}; background: {{F}}; color: #FFFFFF; }
.harka-go { display: inline-flex; align-items: center; justify-content: center; gap: 12px; min-height: 50px; padding: 10px 28px; border: 1px solid {{F}}; border-radius: {{r}}; background: {{F}}; color: #FFFFFF; font-size: 16px; line-height: 1.5; font-weight: 700; text-decoration: none; transition: background 0.2s; }
.harka-go:hover { border-color: {{B}}; background: {{B}}; color: #FFFFFF; }
.harka-go-text { color: #FFFFFF; font-size: 16px; line-height: 1.5; font-weight: 700; }
.harka-arrow { flex: 0 0 17px; width: 17px; height: 17px; color: #FFFFFF; }
.harka-arrow .bde-f-svg-icon2 { width: 100%; height: 100%; }
.harka-arrow svg { display: block; width: 17px; height: 17px; }
{{tablet}} {
.harka-hero-side { background: linear-gradient(to left, {{S}} 0%, {{S}} 46%, transparent 72%); }
}
{{phone}} {
.harka-hero { width: 100%; height: auto; margin-inline: 0; }
.harka-hero-img { height: 310px; object-position: 6% 0%; }
.harka-hero-side { position: relative; padding: 14px 20px 30px; background: linear-gradient(to left, {{S}}, {{S}}); }
.harka-hero-side::before { content: ""; position: absolute; bottom: 100%; left: 0; right: 0; height: 64px; background: linear-gradient(to top, {{S}}, transparent); }
.harka-hero-text { width: 100%; }
.harka-hero-title { font-size: 34px; }
.harka-hero-lead { margin: 10px 0 0; max-width: 100%; font-size: 17px; line-height: 1.7; }
.harka-main { width: 100%; min-height: 54px; margin-top: 20px; }
}
</style>
HTML],
        ['{{P}}', 24, 0, 12, 0, false, <<<'HTML'
<div class="harka-tiles">
  <div class="harka-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="6" bd-orderby="name" bd-loop-name="Harka category tile">
    <a class="harka-cat" bd-href="term_permalink">
      <img class="harka-cat-img" bd-src="woocommerce_category_image" bd-alt="term_name">
      <h3 class="harka-cat-name" bd-bind="term_name"></h3>
    </a>
  </div>
</div>
<style>
.harka-tiles { width: 100%; direction: rtl; }
.harka-cat-grid { display: flex; flex-wrap: wrap; gap: 20px; width: 100%; }
.harka-cat { position: relative; display: flex; align-items: flex-end; justify-content: center; flex: 1 1 28%; min-width: 0; height: 470px; padding: 24px 16px; overflow: hidden; background: {{S}}; text-decoration: none; }
.harka-cat-grid:has(> :nth-child(4):last-child) .harka-cat { flex-basis: 21%; height: 366px; }
.harka-cat-grid:has(> :nth-child(5)) .harka-cat { height: 420px; }
.harka-cat-img { position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; object-position: center 35%; transition: transform 0.7s cubic-bezier(0.2, 0.7, 0.2, 1); }
.harka-cat:hover .harka-cat-img { transform: scale(1.05); }
.harka-cat-name { position: relative; margin: 0; max-width: 100%; padding: 9px 22px; border-radius: 3px; background: {{F}}; color: #FFFFFF; font-size: 17px; line-height: 1.6; font-weight: 600; text-align: center; overflow-wrap: anywhere; transition: background 0.2s; }
.harka-cat:hover .harka-cat-name { background: {{B}}; }
.harka-cat{{nophoto}} { align-items: center; height: auto; min-height: 170px; }
.harka-cat{{nophoto}} .harka-cat-img { display: none; }
{{tablet}} {
.harka-cat { height: 340px; }
.harka-cat-grid:has(> :nth-child(5)) .harka-cat { height: 320px; }
.harka-cat-grid:has(> :nth-child(4):last-child) .harka-cat { flex-basis: 21%; height: 260px; }
}
{{phone}} {
.harka-cat-grid { gap: 12px; }
.harka-cat { flex: 1 1 42%; height: 204px; padding: 14px 10px; }
.harka-cat-grid:has(> :nth-child(4):last-child) .harka-cat { flex-basis: 42%; height: 204px; }
.harka-cat-grid:has(> :nth-child(5)) .harka-cat { height: 204px; }
.harka-cat:only-child { height: 300px; }
.harka-cat-name { padding: 6px 14px; font-size: 15px; }
.harka-cat{{nophoto}} { min-height: 110px; }
}
</style>
HTML],
        ['{{P}}', 72, 72, 52, 52, false, $row('harka-first', '{{featured_title}}', '{{featured_text}}') . <<<'HTML'
<style>
.harka-row { display: flex; flex-direction: column; align-items: center; gap: 36px; width: 100%; direction: rtl; }
.harka-top { display: flex; flex-direction: column; align-items: center; gap: 6px; max-width: 640px; text-align: center; }
.harka-sub { margin: 0; color: {{T}}; opacity: 0.72; font-size: 16px; line-height: 1.7; text-wrap: balance; }
{{phone}} {
.harka-row { gap: 24px; }
.harka-top { gap: 2px; }
}
</style>
HTML],
        ['{{S}}', 72, 72, 52, 52, false, <<<HTML
<div class="harka-size">
  <img class="harka-size-img" src="{{img}}" alt="">
  <img class="harka-size-img" src="{{img}}" alt="">
  <div class="harka-size-text">
    <h2 class="harka-size-title">{{size_title}}</h2>
    <p class="harka-size-lead">{{size_text}}</p>
    <div class="harka-steps">
      <p class="harka-step">{{size_1}}</p>
      <p class="harka-step">{{size_2}}</p>
      <p class="harka-step">{{size_3}}</p>
    </div>
    <a class="harka-go" href="/shop/"><span class="harka-go-text">{{size_button}}</span>$arrow</a>
  </div>
</div>
<style>
.harka-size { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) minmax(0, 1.05fr); gap: 20px; align-items: center; width: 100%; direction: rtl; }
.harka-size-img { display: block; width: 100%; height: auto; aspect-ratio: 4 / 5; object-fit: cover; object-position: center 25%; }
.harka-size-text { display: flex; flex-direction: column; align-items: flex-start; min-width: 0; padding-right: 36px; text-align: start; }
.harka-size-title { margin: 0; color: {{T}}; font-size: 40px; line-height: 1.4; font-weight: 700; text-wrap: balance; }
.harka-size-lead { margin: 12px 0 0; max-width: 380px; color: {{T}}; opacity: 0.86; font-size: 17px; line-height: 1.8; }
.harka-steps { display: flex; flex-direction: column; gap: 10px; margin: 18px 0 28px; }
.harka-step { position: relative; margin: 0; padding-right: 18px; color: {{T}}; font-size: 16px; line-height: 1.7; }
.harka-step::before { content: ""; position: absolute; top: 11px; right: 0; width: 7px; height: 7px; border-radius: 50%; background: {{B}}; }
{{tablet}} {
.harka-size { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); }
.harka-size-text { grid-column: 1 / -1; padding: 12px 0 0; }
}
{{phone}} {
.harka-size { gap: 12px; }
.harka-size-text { padding: 14px 0 0; }
.harka-size-title { font-size: 28px; }
.harka-size-lead { margin: 6px 0 0; }
.harka-steps { margin: 14px 0 24px; }
}
</style>
HTML],
        ['{{P}}', 72, 0, 52, 0, false, $row('harka-offers', '{{sale_title}}', '{{sale_text}}')],
        ['{{P}}', 80, 80, 56, 56, false, <<<HTML
<div class="harka-look">
  <div class="harka-top"><h2 class="harka-h2">{{look_title}}</h2><p class="harka-sub">{{look_text}}</p></div>
  <div class="harka-look-grid">
    <img class="harka-look-img" src="{{img}}" alt="">
    <div class="harka-pieces">
      <div class="harka-piece">
        <img class="harka-piece-img" src="{{img}}" alt="">
        <div class="harka-piece-info"><h3 class="harka-piece-name">{{piece_1_title}}</h3><p class="harka-piece-text">{{piece_1_text}}</p></div>
      </div>
      <div class="harka-piece">
        <img class="harka-piece-img" src="{{img}}" alt="">
        <div class="harka-piece-info"><h3 class="harka-piece-name">{{piece_2_title}}</h3><p class="harka-piece-text">{{piece_2_text}}</p></div>
      </div>
      <a class="harka-go" href="/shop/"><span class="harka-go-text">{{look_button}}</span>$arrow</a>
    </div>
  </div>
</div>
<style>
.harka-look { display: flex; flex-direction: column; align-items: center; gap: 36px; width: 100%; direction: rtl; }
.harka-look-grid { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr); gap: 40px; align-items: center; width: 100%; max-width: 1120px; }
.harka-look-img { display: block; width: 100%; height: auto; aspect-ratio: 686 / 497; object-fit: cover; object-position: 80% 30%; }
.harka-pieces { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.harka-piece { display: flex; align-items: center; gap: 18px; padding-bottom: 18px; border-bottom: 1px solid rgba(0, 0, 0, 0.12); }
.harka-piece-img { display: block; flex: 0 0 110px; width: 110px; height: 132px; object-fit: cover; object-position: center 45%; }
.harka-piece-info { display: flex; flex-direction: column; gap: 4px; min-width: 0; text-align: start; }
.harka-piece-name { margin: 0; color: {{T}}; font-size: 19px; line-height: 1.6; font-weight: 700; }
.harka-piece-text { margin: 0; color: {{T}}; opacity: 0.8; font-size: 16px; line-height: 1.75; }
{{tablet}} {
.harka-look-grid { gap: 28px; }
}
{{phone}} {
.harka-look { gap: 24px; }
.harka-look-grid { grid-template-columns: minmax(0, 1fr); gap: 20px; }
.harka-piece-img { flex: 0 0 96px; width: 96px; height: 115px; }
}
</style>
HTML],
        ['{{F}}', 0, 0, 0, 0, true, <<<HTML
<div class="harka-end">
  <img class="harka-end-img" src="{{img}}" alt="">
  <div class="harka-end-shade">
    <div class="harka-end-text">
      <h2 class="harka-end-title">{{closing_title}}</h2>
      <p class="harka-end-lead">{{closing_text}}</p>
      <a class="harka-main" href="/shop/"><span class="harka-go-text">{{closing_button}}</span>$arrow</a>
    </div>
  </div>
</div>
<style>
.harka-end { position: relative; width: 100%; height: 440px; overflow: hidden; background: {{F}}; direction: rtl; }
.harka-end-img { display: block; width: 100%; height: 100%; object-fit: cover; object-position: center 40%; }
.harka-end-shade { position: absolute; top: 0; right: 0; bottom: 0; left: 0; display: flex; align-items: center; padding-right: max(20px, calc((100% - {{w}}) / 2 + 20px)); background: linear-gradient(to left, rgba(0, 0, 0, 0.78) 0%, rgba(0, 0, 0, 0.66) 38%, rgba(0, 0, 0, 0.12) 72%); }
.harka-end-text { display: flex; flex-direction: column; align-items: flex-start; width: min(480px, 44vw); text-align: start; }
.harka-end-title { margin: 0; color: #FFFFFF; font-size: 44px; line-height: 1.4; font-weight: 700; text-wrap: balance; }
.harka-end-lead { margin: 14px 0 0; max-width: 420px; color: #FFFFFF; font-size: 17px; line-height: 1.8; text-wrap: pretty; }
{{phone}} {
.harka-end { height: 430px; }
.harka-end-shade { align-items: flex-end; padding: 0 20px 32px; background: linear-gradient(to top, rgba(0, 0, 0, 0.84) 0%, rgba(0, 0, 0, 0.66) 62%, rgba(0, 0, 0, 0.1) 100%); }
.harka-end-text { width: 100%; }
.harka-end-title { font-size: 30px; }
}
</style>
HTML],
    ],
    'footer' => <<<'HTML'
<footer class="harka-footer">
  <div class="harka-foot">
    <div class="harka-foot-brand"><h2 class="harka-footer-name">اسم المتجر</h2><p class="harka-foot-line">{{footer_line}}</p></div>
    <nav class="harka-foot-col">
      <h3 class="harka-foot-title">روابط سريعة</h3>
      <a class="harka-foot-link" href="/shop/">المتجر</a>
      <a class="harka-foot-link" href="/cart/">السلة</a>
      <a class="harka-foot-link" href="/checkout/">إتمام الطلب</a>
      <a class="harka-foot-link" href="/my-account/">حسابي</a>
    </nav>
    <div class="harka-foot-col">
      <h3 class="harka-foot-title">{{help_title}}</h3>
      <p class="harka-foot-line">{{help_whatsapp}}</p>
      <p class="harka-foot-line">{{help_returns}}</p>
    </div>
  </div>
</footer>
<style>
.harka-foot { display: grid; grid-template-columns: minmax(0, 1.5fr) minmax(0, 1fr) minmax(0, 1.2fr); gap: 48px; width: 100%; max-width: {{w}}; margin-inline: auto; padding: 64px 20px; text-align: start; }
.harka-foot-brand { display: flex; flex-direction: column; align-items: flex-start; gap: 12px; min-width: 0; }
.harka-foot-col { display: flex; flex-direction: column; align-items: flex-start; gap: 6px; min-width: 0; }
.harka-foot-title { margin: 0 0 10px; color: #FFFFFF; font-size: 19px; line-height: 1.6; font-weight: 700; }
.harka-foot-line { margin: 0; max-width: 380px; color: #FFFFFF; opacity: 0.8; font-size: 16px; line-height: 1.8; text-wrap: pretty; }
.harka-foot-link { padding-block: 4px; color: #FFFFFF; opacity: 0.8; font-size: 16px; line-height: 1.6; text-decoration: none; }
.harka-foot-link:hover { color: #FFFFFF; opacity: 1; text-decoration: underline; text-underline-offset: 5px; }
{{tablet}} {
.harka-foot { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 36px; }
.harka-foot-brand { grid-column: 1 / -1; }
}
{{phone}} {
.harka-foot { gap: 30px 20px; padding: 44px 20px 48px; }
.harka-foot-title { margin: 0 0 4px; font-size: 17px; }
.harka-foot-link { padding-block: 8px; }
.harka-foot-col { gap: 4px; }
.harka-foot-line { font-size: 15px; }
}
</style>
HTML,
    'css' => <<<'CSS'
.harka-strip-text { color: #FFFFFF; }
.harka-h2 { text-align: center; }
.harka-related-head .harka-h2 { text-align: start; }
.harka-header .harka-header-row { min-height: 76px; }
.harka-header .harka-nav { margin-inline: auto; gap: 32px; }
.harka-header .harka-tools { margin-inline-start: 0; }
.harka-tiles.harka-band { padding-top: 24px; }
.harka-offers.harka-band { padding-bottom: 0; }
.harka-products.breakdance-woocommerce { --bde-woo-products-list-gap: 40px 24px; }
{{card}} { display: grid; grid-template-columns: minmax(0, 1fr); grid-template-rows: auto auto auto 1fr; gap: 0; text-align: center; }
{{card}} .woocommerce-LoopProduct-link { display: grid; grid-column: 1; grid-row: 1 / 5; grid-template-columns: minmax(0, 1fr); grid-template-rows: subgrid; }
{{card}} .bde-woo-product-image { margin: 0px; border-radius: 0px; }
{{card}} .bde-woo-product-image img { border-radius: 0px; }
{{card}} .onsale { top: 12px; right: 12px; }
{{card}} .woocommerce-loop-product__title { margin: 16px 0 4px; font-size: 18px; font-weight: 600; }
{{card}} .price { font-size: 17px; }
{{card}} .price ins { color: {{B}}; }
{{card}} .bde-woo-product-footer { display: flex; flex-direction: column; gap: 6px; grid-column: 1; grid-row: 1; align-self: end; z-index: 3; margin: 0; padding: 12px; opacity: 0; transform: translateY(8px); transition: opacity 0.25s, transform 0.25s; }
{{card}}:hover .bde-woo-product-footer { opacity: 1; transform: none; }
{{card}}:focus-within .bde-woo-product-footer { opacity: 1; transform: none; }
{{card}} .button { min-height: 46px; border: 1px solid {{F}}; background: {{F}}; }
{{card}} .button:hover { border: 1px solid {{B}}; background: {{B}}; }
{{card}} .added_to_cart { padding: 6px 12px; border-radius: {{r}}; background: #FFFFFF; color: {{T}}; font-size: 15px; text-align: center; }
{{tablet}} {
.harka-header .harka-nav { gap: 20px; }
.harka-products.breakdance-woocommerce { --bde-woo-products-list-gap: 32px 14px; }
{{card}} .bde-woo-product-footer { opacity: 1; transform: none; padding: 8px; }
{{card}} .woocommerce-loop-product__title { font-size: 16px; }
}
{{phone}} {
.harka-h2 { font-size: 28px; }
.harka-header .harka-header-row { min-height: 0; }
.harka-header .harka-nav { margin-inline: 0; gap: 16px; }
.harka-tiles.harka-band { padding-top: 12px; }
.harka-offers.harka-band { padding-bottom: 0; }
.harka-products.breakdance-woocommerce { --bde-woo-products-list-gap: 28px 12px; }
{{card}} .onsale { top: 8px; right: 8px; font-size: 13px; }
{{card}} .woocommerce-loop-product__title { margin: 12px 0 2px; font-size: 16px; }
{{card}} .price { font-size: 16px; }
{{card}} .button { min-height: 42px; }
}
CSS,
];
