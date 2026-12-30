<?php
/**
 * لونيفا Luneva. The home page and options; tools/layout-kit.php builds the rest.
 */
$kit = [
    'prefix' => 'luneva', 'title' => 'Luneva', 'width' => 1200, 'radius' => 14, 'background' => '#FBF6F0',
    'card_ratio' => '1 / 1', 'gallery_ratio' => '1 / 1', 'card_align' => 'center', 'card_button' => 'outline',
    'heading' => [36, 26, 600], 'header' => 'row',
    'photos' => ['hero', 'mosaic_1', 'mosaic_2', 'mosaic_3', 'mosaic_4', 'mosaic_5'],
    'rows' => [['featured', 4, [4, 3, 2]], ['sale', 6, [3, 3, 2]]],
    'home' => [
        ['{{F}}', 0, 0, 0, 0, true, <<<'HTML'
<div class="luneva-hero">
  <img class="luneva-hero-img" src="{{img}}" alt="">
  <div class="luneva-hero-shade"></div>
  <div class="luneva-hero-inner">
    <h1 class="luneva-hero-title">{{hero_title}}</h1>
    <p class="luneva-hero-lead">{{hero_lead}}</p>
    <a class="luneva-btn-light" href="/shop/">{{hero_button}}</a>
  </div>
</div>
<style>
.luneva-hero { position: relative; display: flex; align-items: center; justify-content: center; width: 100%; min-height: min(680px, 78vh); overflow: hidden; background: {{F}}; direction: rtl; text-align: center; }
.luneva-hero-img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
.luneva-hero-shade { position: absolute; inset: 0; background: {{F}}; opacity: 0.64; }
.luneva-hero-inner { position: relative; display: flex; flex-direction: column; align-items: center; gap: 32px; width: 100%; max-width: 860px; padding: 72px 24px 168px; }
.luneva-hero-title { margin: 0; color: #FFFFFF; font-size: clamp(60px, 7.4vw, 108px); line-height: 1.4; font-weight: 600; text-wrap: balance; }
.luneva-hero-lead { margin: 0; max-width: 520px; color: #FFFFFF; font-size: 21px; line-height: 1.75; text-wrap: balance; }
{{phone}} {
.luneva-hero { min-height: 0; }
.luneva-hero-inner { gap: 16px; padding: 44px 24px 100px; }
.luneva-hero-title { font-size: 52px; line-height: 1.35; }
.luneva-hero-lead { font-size: 17px; line-height: 1.7; }
}
</style>
HTML],
        ['{{P}}', 40, 40, 22, 22, false, <<<'HTML'
<div class="luneva-cats">
  <div class="luneva-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="6" bd-orderby="name" bd-loop-name="Luneva category tile">
    <a class="luneva-cat" bd-href="term_permalink">
      <img class="luneva-cat-img" bd-src="woocommerce_category_image" bd-alt="term_name">
      <h3 class="luneva-cat-name" bd-bind="term_name"></h3>
    </a>
  </div>
</div>
<style>
.luneva-cats { width: 100%; direction: rtl; }
.luneva-cat-grid { position: relative; z-index: 2; display: flex; flex-wrap: wrap; justify-content: center; gap: 28px; width: 100%; margin-top: -150px; }
.luneva-cat { display: grid; grid-template-columns: minmax(0, 1fr); justify-items: center; align-content: start; row-gap: 14px; flex: 0 1 232px; min-width: 0; text-align: center; text-decoration: none; }
.luneva-cat::before { content: ""; grid-area: 1 / 1; width: 100%; aspect-ratio: 1 / 1; border-radius: 999px; background: repeating-radial-gradient(circle at 50% 118%, rgba(255, 255, 255, 0.5) 0 2px, transparent 2px 14px), {{A}}; box-shadow: 0 0 0 8px {{P}}, inset 0 0 0 10px rgba(255, 255, 255, 0.45); }
.luneva-cat-img { position: relative; z-index: 1; grid-area: 1 / 1; width: 100%; aspect-ratio: 1 / 1; border-radius: 999px; object-fit: cover; box-shadow: 0 0 0 8px {{P}}; transition: transform 0.5s ease; }
.luneva-cat:hover .luneva-cat-img { transform: translateY(-6px); }
.luneva-cat-name { grid-row: 2; margin: 0; padding-top: 6px; color: {{T}}; font-size: 22px; line-height: 1.5; font-weight: 600; overflow-wrap: anywhere; text-wrap: balance; }
.luneva-cat:hover .luneva-cat-name { color: {{B}}; text-decoration: underline; text-decoration-thickness: 1.5px; text-underline-offset: 7px; }
.luneva-cat-grid:has(.luneva-cat:nth-child(5)) .luneva-cat { flex-basis: 176px; }
.luneva-cat-grid:has(.luneva-cat:nth-child(5)) { gap: 24px; margin-top: -128px; }
.luneva-cat-grid:not(:has(.luneva-cat:nth-child(3))) .luneva-cat { flex: 1 1 420px; grid-template-columns: 200px minmax(0, 1fr); align-items: center; column-gap: 28px; padding: 12px; border-radius: 999px; background: {{S}}; box-shadow: 0 0 0 8px {{P}}; text-align: start; }
.luneva-cat-grid:not(:has(.luneva-cat:nth-child(3))) .luneva-cat::before { box-shadow: inset 0 0 0 10px rgba(255, 255, 255, 0.45); }
.luneva-cat-grid:not(:has(.luneva-cat:nth-child(3))) .luneva-cat-img { box-shadow: none; }
.luneva-cat-grid:not(:has(.luneva-cat:nth-child(3))) .luneva-cat:hover .luneva-cat-img { transform: none; }
.luneva-cat-grid:not(:has(.luneva-cat:nth-child(3))) .luneva-cat-name { grid-row: 1; justify-self: start; padding: 0 0 0 32px; font-size: 34px; }
.luneva-cat-grid:not(:has(.luneva-cat:nth-child(3))) .luneva-cat:only-child { grid-template-columns: 200px auto; justify-content: center; }
body .luneva-cat-grid:has(.luneva-cats-empty) { margin-top: 0; }
{{tablet}} {
.luneva-cat-grid { gap: 20px; }
.luneva-cat { flex-basis: 200px; }
}
{{phone}} {
.luneva-cat-grid { gap: 20px 14px; margin-top: -76px; }
.luneva-cat { flex: 0 1 calc((100% - 28px) / 3); row-gap: 8px; }
.luneva-cat::before { box-shadow: 0 0 0 5px {{P}}, inset 0 0 0 5px rgba(255, 255, 255, 0.45); }
.luneva-cat-img { box-shadow: 0 0 0 5px {{P}}; }
.luneva-cat-name { padding-top: 4px; font-size: 16px; }
.luneva-cat-grid:has(.luneva-cat:nth-child(5)) { gap: 20px 14px; margin-top: -76px; }
.luneva-cat-grid:has(.luneva-cat:nth-child(5)) .luneva-cat { flex-basis: calc((100% - 28px) / 3); }
.luneva-cat-grid:has(.luneva-cat:nth-child(4):last-child) .luneva-cat { flex-basis: calc((100% - 42px) / 4); }
.luneva-cat-grid:has(.luneva-cat:nth-child(4):last-child) .luneva-cat-name { font-size: 14px; }
.luneva-cat-grid:not(:has(.luneva-cat:nth-child(3))) .luneva-cat { flex: 1 1 100%; grid-template-columns: 104px minmax(0, 1fr); column-gap: 18px; padding: 8px; box-shadow: 0 0 0 5px {{P}}; }
.luneva-cat-grid:not(:has(.luneva-cat:nth-child(3))) .luneva-cat::before { box-shadow: inset 0 0 0 5px rgba(255, 255, 255, 0.45); }
.luneva-cat-grid:not(:has(.luneva-cat:nth-child(3))) .luneva-cat-name { padding: 0 0 0 20px; font-size: 22px; }
.luneva-cat-grid:not(:has(.luneva-cat:nth-child(3))) .luneva-cat:only-child { grid-template-columns: 104px minmax(0, 1fr); }
}
</style>
HTML],
        ['{{P}}', 24, 80, 16, 44, false, '@featured'],
        ['{{S}}', 72, 72, 44, 44, false, <<<'HTML'
<div class="luneva-shade">
  <div class="luneva-shade-text">
    <h2 class="luneva-h2">{{shade_title}}</h2>
    <p class="luneva-shade-tip">{{shade_text}}</p>
  </div>
  <div class="luneva-mosaic">
    <img class="luneva-mosaic-img" src="{{img}}" alt="">
    <img class="luneva-mosaic-img" src="{{img}}" alt="">
    <img class="luneva-mosaic-img luneva-mosaic-tall" src="{{img}}" alt="">
    <img class="luneva-mosaic-img" src="{{img}}" alt="">
    <img class="luneva-mosaic-img" src="{{img}}" alt="">
  </div>
  <a class="luneva-btn" href="/shop/">{{shade_button}}</a>
</div>
<style>
.luneva-shade { display: flex; flex-direction: column; align-items: center; gap: 36px; width: 100%; direction: rtl; text-align: center; }
.luneva-shade-text { display: flex; flex-direction: column; align-items: center; gap: 12px; }
.luneva-shade-tip { margin: 0; max-width: 620px; color: {{T}}; font-size: 18px; line-height: 1.85; text-wrap: balance; }
.luneva-mosaic { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 0.92fr) minmax(0, 1fr); grid-template-rows: repeat(2, minmax(0, 290px)); gap: 16px; width: 100%; }
.luneva-mosaic-img { display: block; width: 100%; height: 100%; min-height: 0; border-radius: {{r}}; object-fit: cover; }
.luneva-mosaic-img:nth-child(1) { grid-area: 1 / 1; }
.luneva-mosaic-img:nth-child(2) { grid-area: 2 / 1; }
.luneva-mosaic-img:nth-child(3) { grid-area: 1 / 2 / 3 / 3; }
.luneva-mosaic-img:nth-child(4) { grid-area: 1 / 3; }
.luneva-mosaic-img:nth-child(5) { grid-area: 2 / 3; }
.luneva-mosaic-tall { border-radius: 999px; }
{{phone}} {
.luneva-shade { gap: 22px; }
.luneva-shade-text { gap: 8px; }
.luneva-shade-tip { font-size: 16px; }
.luneva-mosaic { grid-template-columns: minmax(0, 1fr) minmax(0, 1.2fr) minmax(0, 1fr); grid-template-rows: repeat(2, minmax(0, 122px)); gap: 8px; }
}
</style>
HTML],
        ['{{P}}', 64, 64, 40, 40, false, <<<'HTML'
<div class="luneva-block luneva-sale">
  <div class="luneva-head"><h2 class="luneva-h2">{{sale_title}}</h2><a class="luneva-more" href="/shop/">{{see_all}}</a></div>
  <div bd-woo="products" class="luneva-products"></div>
</div>
<style>
.luneva-sale .luneva-products { max-width: 900px; margin-inline: auto; }
{{phone}} {
.luneva-sale .luneva-products li.product:last-child:nth-child(odd) { grid-column: 1 / -1; justify-self: center; width: calc(50% - 6px); }
}
</style>
HTML],
        ['{{A}}', 44, 44, 34, 34, false, '@trust'],
    ],
    'css' => <<<'CSS'
body .luneva-pdp-title { text-align: start; }
.luneva-page .luneva-related-head { text-align: start; }
body .luneva-block { gap: 32px; }
body .luneva-head { flex-direction: column; align-items: center; justify-content: center; gap: 6px; text-align: center; }
body .luneva-more { font-weight: 500; }
body .luneva-btn { padding: 14px 40px; border-radius: 999px; }
body .luneva-btn-light { padding: 14px 40px; border-radius: 999px; }
body {{card}} .button { border-radius: 999px; }
body {{card}} .button:hover { border-color: {{B}}; background: {{B}}; }
body {{card}} .onsale { top: 12px; right: 12px; border-radius: 999px; }
body .luneva-trust { text-align: center; }
body .luneva-trust-item { grid-template-columns: minmax(0, 1fr); justify-items: center; align-content: start; row-gap: 4px; }
body .luneva-trust-icon { grid-row: auto; width: 28px; height: 28px; margin: 0 0 4px; }
body .luneva-trust-text { max-width: 300px; opacity: 1; text-wrap: balance; }
body .luneva-titlebar { align-items: center; text-align: center; }
.luneva-header .luneva-header-row { display: grid; grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr); }
.luneva-header .luneva-nav { order: 1; }
.luneva-header .luneva-logo-slot { order: 2; justify-content: center; text-align: center; }
.luneva-header .luneva-tools { order: 3; }
.luneva-header {{field}}field { border-radius: 999px; }
.luneva-header {{field}}button { border-radius: 999px; }
.luneva-footer .luneva-footer-inner { flex-direction: column; align-items: center; gap: 28px; padding-block: 64px; text-align: center; }
.luneva-footer .luneva-footer-brand { align-items: center; }
.luneva-footer .luneva-footer-name { font-size: 38px; text-align: center; }
.luneva-footer .luneva-footer-links { justify-content: center; }
{{phone}} {
body .luneva-block { gap: 20px; }
body .luneva-head { gap: 2px; }
.luneva-header .luneva-header-row { grid-template-columns: auto minmax(0, 1fr) auto; }
.luneva-header .luneva-logo-slot { justify-content: flex-start; text-align: start; }
.luneva-footer .luneva-footer-inner { gap: 20px; padding-block: 44px; }
.luneva-footer .luneva-footer-name { font-size: 28px; }
}
CSS,
];
