<?php
/**
 * خزانة Khazana. The home page and options; tools/layout-kit.php builds the rest.
 */
$kit = [
    'prefix' => 'khazana', 'title' => 'Khazana', 'width' => 1280, 'radius' => 12,
    'card_ratio' => '1 / 1', 'gallery_ratio' => '1 / 1', 'card_align' => 'center', 'card_button' => 'outline',
    'heading' => [34, 25, 700], 'header' => 'center', 'titlebar' => 'band',
    'photos' => ['hero', 'banner_1', 'banner_2', 'banner_3'],
    'rows' => [['featured', 4, [4, 4, 2]], ['sale', 8, [4, 4, 2]]],
    'css' => <<<'CSS'
.{{p}}-head { flex-direction: column; align-items: center; gap: 6px; text-align: center; }
.{{p}}-titlebar { align-items: center; text-align: center; }
{{card}} .bde-woo-product-footer { padding-top: 10px; }
{{card}} .price ins { margin: 0; }
{{card}} .price bdi { font-size: 1em; font-weight: inherit; line-height: inherit; }
.{{p}}-trust-item { align-content: start; }
CSS,
    'home' => [
        ['{{A}}', 0, 0, 0, 0, true, <<<'HTML'
<div class="khazana-hero">
  <div class="khazana-hero-media"><img class="khazana-hero-img" src="{{img}}" alt=""></div>
  <div class="khazana-hero-text">
    <h1 class="khazana-hero-title">{{hero_title}}</h1>
    <p class="khazana-hero-lead">{{hero_lead}}</p>
    <a class="khazana-btn" href="/shop/">{{hero_button}}</a>
  </div>
</div>
<style>
.khazana-hero { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); width: 100%; min-height: min(660px, 78vh); direction: rtl; text-align: start; background: {{A}}; }
.khazana-hero-media { position: relative; order: 2; min-width: 0; overflow: hidden; }
.khazana-hero-img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: center 88%; }
.khazana-hero-media::after { content: ""; position: absolute; top: 50%; right: 18px; width: 9px; height: 96px; margin-top: -48px; border-radius: 99px; background: #FFFFFF; }
.khazana-hero-text { position: relative; display: flex; flex-direction: column; align-items: flex-start; justify-content: center; gap: 28px; min-width: 0; padding: 56px max(20px, calc(100% - {{w}} / 2 + 20px)) 56px 72px; }
.khazana-hero-text::after { content: ""; position: absolute; top: 50%; left: 18px; width: 9px; height: 96px; margin-top: -48px; border-radius: 99px; background: {{B}}; }
.khazana-hero-title { margin: 0; color: {{T}}; font-size: clamp(48px, 5.6vw, 84px); line-height: 1.36; font-weight: 700; text-wrap: balance; }
.khazana-hero-lead { margin: 0; max-width: 460px; color: {{T}}; font-size: 20px; line-height: 1.8; text-wrap: pretty; }
{{phone}} {
.khazana-hero { grid-template-columns: minmax(0, 1fr); min-height: 0; }
.khazana-hero-media { order: 0; height: 280px; }
.khazana-hero-media::after { display: none; }
.khazana-hero-text { gap: 16px; padding: 22px 20px 30px; }
.khazana-hero-text::after { display: none; }
.khazana-hero-title { font-size: 40px; }
.khazana-hero-lead { font-size: 16px; }
}
</style>
HTML],
        ['{{P}}', 72, 72, 40, 40, false, <<<'HTML'
<div class="khazana-block">
  <div class="khazana-head"><h2 class="khazana-h2">{{cats_title}}</h2></div>
  <div class="khazana-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="6" bd-orderby="name" bd-loop-name="Khazana category tile">
    <a class="khazana-cat" bd-href="term_permalink">
      <img class="khazana-cat-img" bd-src="woocommerce_category_image" bd-alt="term_name">
      <h3 class="khazana-cat-name" bd-bind="term_name"></h3>
    </a>
  </div>
</div>
<style>
.khazana-cat-grid { display: flex; flex-wrap: wrap; gap: 16px; width: 100%; }
.khazana-cat { display: flex; flex-direction: column; flex: 1 1 180px; min-width: 0; border-radius: {{r}}; overflow: hidden; background: {{S}}; text-decoration: none; }
.khazana-cat-img { display: block; width: 100%; height: 330px; object-fit: cover; object-position: center 40%; }
.khazana-cat-name { position: relative; margin: 0; padding: 34px 16px 20px; color: {{T}}; font-size: 23px; line-height: 1.5; font-weight: 700; text-align: center; overflow-wrap: anywhere; text-wrap: balance; }
.khazana-cat-name::before { content: ""; position: absolute; top: 16px; left: 50%; width: 52px; height: 6px; margin-left: -26px; border-radius: 99px; background: {{B}}; transition: transform 0.3s ease; }
.khazana-cat:hover .khazana-cat-name::before { transform: scaleX(1.7); }
.khazana-cat:only-child { flex-direction: row; align-items: center; }
.khazana-cat:only-child .khazana-cat-img { flex: 1 1 50%; width: 50%; }
.khazana-cat:only-child .khazana-cat-name { flex: 1 1 50%; font-size: 32px; }
.khazana-cat{{nophoto}} { justify-content: center; min-height: 200px; background: {{A}}; outline: 1.5px solid rgba(0, 0, 0, 0.2); outline-offset: -14px; }
.khazana-cat{{nophoto}} .khazana-cat-img { display: none; }
.khazana-cat{{nophoto}} .khazana-cat-name { padding: 34px 28px 20px; font-size: 26px; }
.khazana-cat{{nophoto}}:only-child .khazana-cat-name { font-size: 44px; }
{{phone}} {
.khazana-cat-grid { gap: 10px; }
.khazana-cat { flex: 1 1 42%; }
.khazana-cat:first-child:nth-last-child(odd) { flex-basis: 100%; }
.khazana-cat-img { height: 150px; }
.khazana-cat-name { padding: 26px 10px 14px; font-size: 18px; }
.khazana-cat-name::before { top: 12px; width: 40px; height: 5px; margin-left: -20px; }
.khazana-cat:only-child .khazana-cat-name { font-size: 22px; }
.khazana-cat{{nophoto}} { min-height: 124px; outline-offset: -9px; }
.khazana-cat{{nophoto}} .khazana-cat-name { padding: 26px 18px 14px; font-size: 20px; }
.khazana-cat{{nophoto}}:only-child .khazana-cat-name { font-size: 28px; }
}
</style>
HTML],
        ['{{P}}', 0, 80, 0, 44, false, '@featured'],
        ['{{P}}', 0, 80, 0, 44, false, <<<'HTML'
<div class="khazana-block">
  <div class="khazana-head"><h2 class="khazana-h2">{{mosaic_title}}</h2></div>
  <div class="khazana-mosaic">
    <a class="khazana-tile khazana-tile-tall" href="/shop/">
      <img class="khazana-tile-img" src="{{img}}" alt="">
      <h3 class="khazana-tile-name">{{banner_1_text}}</h3>
    </a>
    <a class="khazana-tile khazana-tile-wide" href="/shop/">
      <img class="khazana-tile-img" src="{{img}}" alt="">
      <h3 class="khazana-tile-name">{{banner_2_text}}</h3>
    </a>
    <div class="khazana-size">
      <h3 class="khazana-size-title">{{size_title}}</h3>
      <p class="khazana-size-text">{{size_text}}</p>
      <a class="khazana-more" href="/shop/">{{size_link}}</a>
    </div>
    <a class="khazana-tile khazana-tile-small" href="/shop/">
      <img class="khazana-tile-img" src="{{img}}" alt="">
      <h3 class="khazana-tile-name">{{banner_3_text}}</h3>
    </a>
  </div>
</div>
<style>
.khazana-mosaic { display: grid; grid-template-columns: minmax(0, 5fr) minmax(0, 4fr) minmax(0, 3fr); grid-template-rows: 270px minmax(360px, auto); gap: 16px; width: 100%; }
.khazana-tile { position: relative; display: flex; align-items: flex-end; min-width: 0; padding: 16px; border-radius: {{r}}; overflow: hidden; background: {{S}}; text-decoration: none; }
.khazana-tile-tall { grid-row: 1 / 3; }
.khazana-tile-wide { grid-column: 2 / 4; }
.khazana-tile-img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
.khazana-tile-tall .khazana-tile-img { object-position: 34% center; }
.khazana-tile-name { position: relative; margin: 0; padding: 8px 18px; border-radius: 8px; background: {{P}}; color: {{T}}; font-size: 19px; line-height: 1.6; font-weight: 700; overflow-wrap: anywhere; }
.khazana-tile-tall .khazana-tile-name { padding: 10px 24px; font-size: 26px; }
.khazana-tile:hover .khazana-tile-name { text-decoration: underline; text-decoration-thickness: 2px; text-underline-offset: 7px; }
.khazana-size { position: relative; display: flex; flex-direction: column; align-items: flex-start; justify-content: center; gap: 14px; min-width: 0; padding: 28px 28px 28px 68px; border-radius: {{r}}; overflow: hidden; background: {{A}}; }
.khazana-size::after { content: ""; position: absolute; top: 0; bottom: 0; left: 0; width: 40px; background: repeating-linear-gradient(to bottom, {{T}} 0, {{T}} 2px, transparent 2px, transparent 60px) left top / 28px 100% no-repeat, repeating-linear-gradient(to bottom, {{T}} 0, {{T}} 2px, transparent 2px, transparent 12px) left top / 14px 100% no-repeat; opacity: 0.55; }
.khazana-size-title { margin: 0; color: {{T}}; font-size: 28px; line-height: 1.45; font-weight: 700; text-wrap: balance; }
.khazana-size-text { margin: 0; color: {{T}}; font-size: 17px; line-height: 1.8; text-wrap: pretty; }
{{tablet}} {
.khazana-mosaic { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); grid-template-rows: auto; }
.khazana-tile { min-height: 260px; }
.khazana-tile-wide { grid-column: auto / auto; }
.khazana-tile-small { order: 1; }
.khazana-size { order: 2; grid-column: 1 / 3; }
}
{{phone}} {
.khazana-mosaic { gap: 10px; }
.khazana-tile { min-height: 170px; padding: 10px; }
.khazana-tile-tall { grid-column: 1 / 3; grid-row: auto / auto; aspect-ratio: 7 / 6; }
.khazana-tile-tall .khazana-tile-img { object-position: 12% center; }
.khazana-tile-name { padding: 6px 12px; font-size: 16px; }
.khazana-tile-tall .khazana-tile-name { padding: 8px 16px; font-size: 20px; }
.khazana-size { gap: 10px; padding: 24px 20px 24px 58px; }
.khazana-size-title { font-size: 22px; }
.khazana-size-text { font-size: 16px; }
}
</style>
HTML],
        ['{{S}}', 72, 72, 40, 40, false, '@sale'],
        ['{{P}}', 56, 56, 32, 32, false, '@trust'],
    ],
];
