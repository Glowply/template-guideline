<?php
/**
 * نقش Naqsh. The home page and options; tools/layout-kit.php builds the rest.
 */
$kit = [
    'prefix' => 'naqsh', 'title' => 'Naqsh', 'width' => 1280, 'radius' => 3, 'background' => '#FBF8F1',
    'card_ratio' => '1 / 1', 'gallery_ratio' => '1 / 1', 'card_align' => 'center', 'card_button' => 'outline',
    'heading' => [46, 34, 500], 'header' => 'center',
    'photos' => ['hero', 'care'],
    'rows' => [['featured', 4, [4, 4, 2]], ['sale', 3, [3, 3, 2]]],
    'home' => [
        ['{{F}}', 9, 9, 8, 8, false, <<<'HTML'
<p class="naqsh-note">{{strip}}</p>
<style>
.naqsh-note { width: 100%; margin: 0; color: #FFFFFF; font-size: 14px; line-height: 1.6; text-align: center; direction: rtl; }
</style>
HTML],
        ['{{P}}', 24, 0, 12, 0, true, <<<'HTML'
<div class="naqsh-hero">
  <div class="naqsh-frame">
    <div class="naqsh-hero-photo"><img class="naqsh-hero-img" src="{{img}}" alt=""></div>
    <div class="naqsh-hero-text">
      <h1 class="naqsh-hero-title">{{hero_title}}</h1>
      <p class="naqsh-hero-lead">{{hero_lead}}</p>
      <a class="naqsh-btn-light" href="/shop/">{{hero_button}}</a>
    </div>
  </div>
</div>
<style>
.naqsh-hero { width: 100%; padding: 0 24px; direction: rtl; text-align: start; }
.naqsh-frame { position: relative; display: grid; grid-template-columns: minmax(0, 11fr) minmax(0, 9fr); align-items: center; width: 100%; height: min(720px, 82vh); border-radius: {{r}}; background: {{F}}; overflow: hidden; }
.naqsh-frame::after { content: ""; position: absolute; inset: 14px; border: 1px solid {{A}}; opacity: 0.6; pointer-events: none; }
.naqsh-hero-photo { position: relative; grid-column: 2; grid-row: 1; width: 100%; height: 100%; min-height: 0; }
.naqsh-hero-photo::after { content: ""; position: absolute; inset: 0; background: linear-gradient(to left, {{F}}, transparent 38%); }
.naqsh-hero-img { display: block; width: 100%; height: 100%; object-fit: cover; object-position: center 40%; }
.naqsh-hero-text { grid-column: 1; grid-row: 1; display: flex; flex-direction: column; align-items: flex-start; gap: 28px; min-width: 0; padding: 40px 88px 40px 24px; }
.naqsh-hero-title { margin: 0; color: #FFFFFF; font-size: clamp(64px, 7.6vw, 116px); line-height: 1.08; font-weight: 500; text-wrap: balance; }
.naqsh-hero-lead { margin: 0; max-width: 430px; color: #FFFFFF; opacity: 0.88; font-size: 18px; line-height: 1.85; }
{{phone}} {
.naqsh-hero { padding: 0 12px; }
.naqsh-frame { grid-template-columns: minmax(0, 1fr); height: auto; }
.naqsh-frame::after { inset: 8px; }
.naqsh-hero-photo { grid-column: 1; height: 270px; }
.naqsh-hero-photo::after { background: linear-gradient(to top, {{F}}, transparent 45%); }
.naqsh-hero-img { object-position: center 50%; }
.naqsh-hero-text { grid-row: 2; gap: 16px; padding: 4px 28px 34px; }
.naqsh-hero-title { font-size: 52px; line-height: 1.12; }
.naqsh-hero-lead { font-size: 16px; line-height: 1.75; }
}
</style>
HTML],
        ['{{P}}', 72, 72, 40, 40, false, <<<'HTML'
<div class="naqsh-block">
  <h2 class="naqsh-h2 naqsh-mid">{{cats_title}}</h2>
  <div class="naqsh-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="6" bd-orderby="name" bd-loop-name="Naqsh category tile">
    <a class="naqsh-cat" bd-href="term_permalink">
      <img class="naqsh-cat-img" bd-src="woocommerce_category_image" bd-alt="term_name">
      <h3 class="naqsh-cat-name" bd-bind="term_name"></h3>
    </a>
  </div>
</div>
<style>
.naqsh-mid { width: 100%; text-align: center; }
.naqsh-cat-grid { display: flex; flex-wrap: wrap; gap: 24px; width: 100%; }
.naqsh-cat { display: flex; flex-direction: column; flex: 1 1 280px; min-width: 0; padding: 12px 12px 0; border-radius: {{r}}; background: {{F}}; text-decoration: none; transition: background 0.25s; }
.naqsh-cat-grid:has(.naqsh-cat:nth-child(5)) .naqsh-cat { flex-basis: 30%; }
.naqsh-cat:hover { background: {{B}}; }
.naqsh-cat-img { display: block; width: 100%; height: 400px; object-fit: cover; object-position: center; }
.naqsh-cat-name { margin: 0; padding: 14px 8px 18px; color: #FFFFFF; font-size: 32px; line-height: 1.35; font-weight: 500; text-align: center; overflow-wrap: anywhere; }
.naqsh-cat{{nophoto}} { justify-content: center; min-height: 260px; padding: 40px; outline: 1px solid {{A}}; outline-offset: -13px; }
.naqsh-cat{{nophoto}} .naqsh-cat-img { display: none; }
.naqsh-cat{{nophoto}} .naqsh-cat-name { padding: 0; font-size: 46px; }
{{phone}} {
.naqsh-cat-grid { gap: 12px; }
.naqsh-cat { flex: 1 1 42%; padding: 8px 8px 0; }
.naqsh-cat-grid:has(.naqsh-cat:nth-child(5)) .naqsh-cat { flex-basis: 42%; }
.naqsh-cat-img { height: 190px; }
.naqsh-cat-name { padding: 8px 4px 11px; font-size: 24px; }
.naqsh-cat{{nophoto}} { min-height: 150px; padding: 20px; outline-offset: -8px; }
.naqsh-cat{{nophoto}} .naqsh-cat-name { font-size: 30px; }
}
</style>
HTML],
        ['{{A}}', 0, 0, 0, 0, true, <<<'HTML'
<div class="naqsh-care">
  <div class="naqsh-care-text">
    <h2 class="naqsh-care-title">{{care_title}}</h2>
    <p class="naqsh-care-lead">{{care_lead}}</p>
    <div class="naqsh-care-list">
      <div class="naqsh-care-item"><h3 class="naqsh-care-name">{{care_1_title}}</h3><p class="naqsh-care-line">{{care_1_text}}</p></div>
      <div class="naqsh-care-item"><h3 class="naqsh-care-name">{{care_2_title}}</h3><p class="naqsh-care-line">{{care_2_text}}</p></div>
      <div class="naqsh-care-item"><h3 class="naqsh-care-name">{{care_3_title}}</h3><p class="naqsh-care-line">{{care_3_text}}</p></div>
    </div>
  </div>
  <img class="naqsh-care-img" src="{{img}}" alt="">
</div>
<style>
.naqsh-care { display: grid; grid-template-columns: minmax(0, 13fr) minmax(0, 7fr); width: 100%; direction: rtl; text-align: start; }
.naqsh-care-img { display: block; width: 100%; height: 100%; min-height: 560px; object-fit: cover; object-position: center; }
.naqsh-care-text { display: flex; flex-direction: column; gap: 16px; width: 100%; max-width: 820px; min-width: 0; margin-inline-start: auto; padding: 72px 24px 72px 72px; }
.naqsh-care-title { margin: 0; color: {{T}}; font-size: clamp(48px, 5vw, 76px); line-height: 1.12; font-weight: 500; text-wrap: balance; }
.naqsh-care-lead { margin: 12px 0 16px; color: {{T}}; font-size: 18px; line-height: 1.8; }
.naqsh-care-list { display: flex; flex-direction: column; width: 100%; }
.naqsh-care-item { display: grid; grid-template-columns: minmax(0, 210px) minmax(0, 1fr); align-items: baseline; gap: 4px 28px; padding: 14px 0; border-top: 1px solid rgba(0, 0, 0, 0.22); }
.naqsh-care-name { margin: 0; color: {{T}}; font-size: 26px; line-height: 1.4; font-weight: 600; }
.naqsh-care-line { margin: 0; color: {{T}}; font-size: 16px; line-height: 1.75; }
{{phone}} {
.naqsh-care { grid-template-columns: minmax(0, 1fr); }
.naqsh-care-text { gap: 8px; padding: 36px 20px 24px; }
.naqsh-care-title { font-size: 44px; }
.naqsh-care-lead { margin: 6px 0 8px; font-size: 16px; }
.naqsh-care-item { grid-template-columns: minmax(0, 1fr); gap: 0; padding: 10px 0; }
.naqsh-care-name { font-size: 24px; }
.naqsh-care-img { grid-row: 2; height: 240px; min-height: 0; }
}
</style>
HTML],
        ['{{P}}', 80, 36, 44, 24, false, <<<'HTML'
<div class="naqsh-block">
  <h2 class="naqsh-h2 naqsh-mid">{{featured_title}}</h2>
  <div bd-woo="products" class="naqsh-products"></div>
  <p class="naqsh-all"><a class="naqsh-more" href="/shop/">{{see_all}}</a></p>
</div>
<style>
.naqsh-all { width: 100%; margin: 4px 0 0; text-align: center; }
</style>
HTML],
        ['{{P}}', 84, 84, 48, 48, false, <<<'HTML'
<div class="naqsh-deal">
  <h2 class="naqsh-h2 naqsh-deal-title">{{sale_title}}</h2>
  <div bd-woo="products" class="naqsh-products"></div>
</div>
<style>
.naqsh-deal { display: flex; flex-direction: column; align-items: center; gap: 22px; width: 100%; max-width: 1080px; margin-inline: auto; padding: 0 48px 44px; border: 1px solid {{B}}; border-radius: {{r}}; direction: rtl; text-align: center; }
.naqsh-deal-title { margin-top: -33px; padding: 0 28px; background: {{P}}; }
{{phone}} {
.naqsh-deal { gap: 12px; padding: 0 14px 24px; }
.naqsh-deal-title { margin-top: -25px; padding: 0 14px; }
}
</style>
HTML],
        ['{{S}}', 44, 44, 32, 32, false, '@trust'],
    ],
    'css' => <<<'CSS'
.naqsh-header .naqsh-brand-name { font-size: 36px; }
.naqsh-header .naqsh-logo-slot .glogo-name { font-size: 28px !important; }
.naqsh-trust .naqsh-trust-item { align-content: start; }
.naqsh-trust-item .naqsh-trust-title { font-size: 23px; line-height: 1.35; font-weight: 600; }
.naqsh-products.breakdance-woocommerce { --bde-woo-products-list-gap: 44px 24px; --bde-button-border-radius: {{r}}; }
{{card}} .woocommerce-LoopProduct-link .woocommerce-loop-product__title { font-size: 22px; line-height: 1.35; }
{{card}} .woocommerce-LoopProduct-link .price { font-size: 21px; font-weight: 600; }
{{card}} .woocommerce-LoopProduct-link .price del { font-size: 17px; }
{{card}} .bde-woo-product-footer { display: flex; justify-content: center; margin-top: auto; padding-top: 14px; }
{{card}} .bde-woo-product-footer .button { width: auto; padding: 7px 22px; font-size: 14px; font-weight: 600; }
.naqsh-deal.naqsh-band { margin-top: 84px; margin-bottom: 84px; padding-top: 0; padding-bottom: 44px; }
.naqsh-deal {{card}}:last-child:nth-child(odd) { grid-column: auto; }
{{phone}} {
.naqsh-header .naqsh-brand-name { font-size: 28px; }
.naqsh-header .naqsh-logo-slot .glogo-name { font-size: 24px !important; }
.naqsh-products.breakdance-woocommerce { --bde-woo-products-list-gap: 28px 12px; }
{{card}} .woocommerce-LoopProduct-link .woocommerce-loop-product__title { font-size: 19px; }
{{card}} .woocommerce-LoopProduct-link .price { font-size: 19px; }
{{card}} .woocommerce-LoopProduct-link .price del { font-size: 16px; }
{{card}} .bde-woo-product-footer .button { padding: 7px 16px; font-size: 13px; }
.naqsh-deal.naqsh-band { margin-top: 48px; margin-bottom: 48px; padding-top: 0; padding-bottom: 24px; }
.naqsh-deal {{card}}:last-child:nth-child(odd) { grid-column: 1 / -1; width: calc(50% - 6px); margin-inline: auto; }
.naqsh-deal {{card}}:first-child:last-child { grid-column: auto; width: 100%; }
}
CSS,
];
