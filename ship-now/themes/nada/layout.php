<?php
/**
 * ندى Nada. The home page and options; tools/layout-kit.php builds the rest.
 */
$kit = [
    'prefix' => 'nada', 'title' => 'Nada', 'width' => 1240, 'radius' => 24, 'background' => '#FCFDFB',
    'card_ratio' => '4 / 5', 'gallery_ratio' => '1 / 1', 'card_button' => 'outline',
    'heading' => [38, 27, 600],
    'photos' => ['hero', 'step_1', 'step_2', 'step_3', 'step_4'],
    'rows' => [['featured', 4, [4, 3, 2]], ['sale', 6, [3, 2, 1]]],
    'home' => [
        ['{{A}}', 9, 9, 7, 7, false, '@strip'],
        ['{{P}}', 40, 80, 14, 40, false, <<<'HTML'
<div class="nada-hero">
  <div class="nada-hero-text">
    <h1 class="nada-hero-title">{{hero_title}}</h1>
    <p class="nada-hero-lead">{{hero_lead}}</p>
    <a class="nada-btn" href="/shop/">{{hero_button}}</a>
  </div>
  <img class="nada-hero-img" src="{{img}}" alt="">
</div>
<style>
.nada-hero { display: grid; grid-template-columns: minmax(0, 0.82fr) minmax(0, 1fr); gap: 64px; align-items: center; width: 100%; direction: rtl; text-align: start; }
.nada-hero-text { display: flex; flex-direction: column; align-items: flex-start; gap: 32px; min-width: 0; }
.nada-hero-title { margin: 0; color: {{T}}; font-size: clamp(44px, 4.9vw, 70px); line-height: 1.38; font-weight: 600; text-wrap: balance; }
.nada-hero-lead { margin: 0; max-width: 430px; color: {{T}}; opacity: 0.8; font-size: 20px; line-height: 1.8; text-wrap: pretty; }
.nada-hero-img { display: block; width: 100%; height: min(600px, 72vh); min-height: 420px; border-radius: 220px 28px 220px 220px; object-fit: cover; }
{{tablet}} {
.nada-hero { gap: 36px; }
.nada-hero-img { height: 420px; border-radius: 140px 24px 140px 140px; }
}
{{phone}} {
.nada-hero { grid-template-columns: minmax(0, 1fr); gap: 18px; }
.nada-hero-img { order: -1; height: 250px; min-height: 0; border-radius: 96px 20px 96px 96px; }
.nada-hero-text { gap: 14px; }
.nada-hero-title { font-size: 33px; }
.nada-hero-lead { font-size: 16px; line-height: 1.7; }
}
</style>
HTML],
        ['{{S}}', 72, 72, 40, 40, false, <<<'HTML'
<div class="nada-routine">
  <h2 class="nada-h2">{{routine_title}}</h2>
  <ol class="nada-steps">
    <li class="nada-step">
      <img class="nada-step-img" src="{{img}}" alt="">
      <div class="nada-step-body"><span class="nada-step-num">1</span><h3 class="nada-step-title">{{step_1_title}}</h3><p class="nada-step-text">{{step_1_text}}</p></div>
    </li>
    <li class="nada-step">
      <img class="nada-step-img" src="{{img}}" alt="">
      <div class="nada-step-body"><span class="nada-step-num">2</span><h3 class="nada-step-title">{{step_2_title}}</h3><p class="nada-step-text">{{step_2_text}}</p></div>
    </li>
    <li class="nada-step">
      <img class="nada-step-img" src="{{img}}" alt="">
      <div class="nada-step-body"><span class="nada-step-num">3</span><h3 class="nada-step-title">{{step_3_title}}</h3><p class="nada-step-text">{{step_3_text}}</p></div>
    </li>
    <li class="nada-step">
      <img class="nada-step-img" src="{{img}}" alt="">
      <div class="nada-step-body"><span class="nada-step-num">4</span><h3 class="nada-step-title">{{step_4_title}}</h3><p class="nada-step-text">{{step_4_text}}</p></div>
    </li>
  </ol>
  <p class="nada-routine-note">{{routine_note}}</p>
</div>
<style>
.nada-routine { display: flex; flex-direction: column; gap: 32px; width: 100%; direction: rtl; text-align: start; }
.nada-steps { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 24px; width: 100%; margin: 0; padding: 0; list-style: none; }
.nada-step { min-width: 0; }
.nada-step:nth-child(2) { padding-top: 36px; }
.nada-step:nth-child(3) { padding-top: 72px; }
.nada-step:nth-child(4) { padding-top: 108px; }
.nada-step-img { display: block; width: 100%; aspect-ratio: 1 / 1; border-radius: 96px 18px 96px 96px; object-fit: cover; background: {{A}}; }
.nada-step-body { position: relative; padding-top: 36px; }
.nada-step-num { position: absolute; top: -28px; right: 20px; display: flex; align-items: center; justify-content: center; width: 56px; height: 56px; border-radius: 28px 6px 28px 28px; background: {{B}}; color: #FFFFFF; font-size: 25px; line-height: 1; font-weight: 600; box-shadow: 0 0 0 6px {{S}}; }
.nada-step-title { margin: 0; color: {{T}}; font-size: 24px; line-height: 1.5; font-weight: 600; }
.nada-step-text { margin: 4px 0 0; color: {{T}}; font-size: 17px; line-height: 1.8; text-wrap: pretty; }
.nada-routine-note { margin: 0; color: {{T}}; font-size: 17px; line-height: 1.7; font-weight: 600; }
{{tablet}} {
.nada-steps { grid-template-columns: repeat(2, minmax(0, 1fr)); }
.nada-step:nth-child(n) { padding-top: 0; }
}
{{phone}} {
.nada-routine { gap: 20px; }
.nada-steps { grid-template-columns: minmax(0, 1fr); gap: 20px; }
.nada-step { display: grid; grid-template-columns: 112px minmax(0, 1fr); gap: 18px; align-items: center; }
.nada-step-img { border-radius: 44px 10px 44px 44px; }
.nada-step-body { display: grid; grid-template-columns: auto minmax(0, 1fr); column-gap: 10px; align-items: center; padding-top: 0; }
.nada-step-num { position: static; width: 30px; height: 30px; border-radius: 15px 4px 15px 15px; font-size: 16px; box-shadow: none; }
.nada-step-title { font-size: 19px; }
.nada-step-text { grid-column: 1 / 3; margin-top: 4px; font-size: 15px; line-height: 1.7; }
.nada-routine-note { font-size: 15px; }
}
</style>
HTML],
        ['{{P}}', 72, 0, 40, 0, false, '@featured'],
        ['{{P}}', 72, 72, 40, 40, false, <<<'HTML'
<div class="nada-cats">
  <h2 class="nada-h2">{{cats_title}}</h2>
  <div class="nada-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="6" bd-orderby="name" bd-loop-name="Nada category row">
    <a class="nada-cat" bd-href="term_permalink">
      <h3 class="nada-cat-name" bd-bind="term_name"></h3>
      <img class="nada-cat-img" bd-src="woocommerce_category_image" bd-alt="term_name">
    </a>
  </div>
</div>
<style>
.nada-cats { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 2.1fr); gap: 64px; align-items: start; width: 100%; direction: rtl; text-align: start; }
.nada-cat-grid { display: flex; flex-direction: column; width: 100%; border-bottom: 1px solid rgba(0, 0, 0, 0.14); }
.nada-cat { position: relative; display: grid; grid-template-columns: minmax(0, 1fr) 168px; align-items: center; gap: 28px; padding: 14px 0; border-top: 1px solid rgba(0, 0, 0, 0.14); text-decoration: none; }
.nada-cat::before { content: ""; position: absolute; top: 14px; bottom: 14px; left: 0; width: 168px; border-radius: 52px 10px 52px 52px; background: {{A}}; }
.nada-cat-name { margin: 0; min-width: 0; color: {{T}}; font-size: 40px; line-height: 1.4; font-weight: 600; overflow-wrap: anywhere; text-wrap: balance; transition: color 0.2s, transform 0.3s ease; }
.nada-cat{{nophoto}}::after { content: ""; position: absolute; top: calc(50% - 16px); left: 68px; width: 32px; height: 32px; border-radius: 50% 0 50% 50%; background: {{B}}; transform: rotate(-45deg); }
.nada-cat:hover .nada-cat-name { color: {{B}}; transform: translateX(-14px); }
.nada-cat-img { position: relative; display: block; width: 168px; height: 116px; border-radius: 52px 10px 52px 52px; object-fit: cover; }
{{phone}} {
.nada-cats { grid-template-columns: minmax(0, 1fr); gap: 18px; }
.nada-cat { grid-template-columns: minmax(0, 1fr) 108px; gap: 16px; padding: 10px 0; }
.nada-cat::before { top: 10px; bottom: 10px; width: 108px; border-radius: 34px 8px 34px 34px; }
.nada-cat-name { font-size: 25px; }
.nada-cat{{nophoto}}::after { top: calc(50% - 11px); left: 43px; width: 22px; height: 22px; }
.nada-cat-img { width: 108px; height: 76px; border-radius: 34px 8px 34px 34px; }
}
</style>
HTML],
        ['{{S}}', 64, 64, 40, 40, false, <<<'HTML'
<div class="nada-block nada-sale">
  <div class="nada-head"><h2 class="nada-h2">{{sale_title}}</h2><a class="nada-more" href="/shop/">{{see_all}}</a></div>
  <div bd-woo="products" class="nada-products"></div>
</div>
<style>
.nada-sale {{card}} { padding: 14px; border-radius: {{r}}; background: {{P}}; }
.nada-sale {{card}} .woocommerce-LoopProduct-link { display: grid; grid-template-columns: 44% minmax(0, 1fr); grid-template-rows: minmax(0, 1fr) auto; column-gap: 16px; height: 100%; }
.nada-sale {{card}} .bde-woo-product-image { grid-column: 1; grid-row: 1 / 3; align-self: start; border-radius: 56px 12px 56px 56px; }
.nada-sale {{card}} .bde-woo-product-image img { aspect-ratio: 1 / 1; }
.nada-sale {{card}} .woocommerce-loop-product__title { grid-column: 2; grid-row: 1; align-self: end; margin: 0 0 4px; }
.nada-sale {{card}} .price { grid-column: 2; grid-row: 2; margin-bottom: 58px; }
.nada-sale {{card}} .bde-woo-product-footer { position: absolute; bottom: 14px; left: 14px; right: calc(44% + 18px); margin: 0; padding: 0; }
.nada-sale {{card}} .onsale { padding: 3px 12px; }
</style>
HTML],
        ['{{P}}', 56, 56, 36, 36, false, '@trust'],
    ],
    'css' => <<<'CSS'
body .nada-pdp-title { text-align: start; }
body .nada-btn { padding: 15px 38px; border-radius: 26px 7px 26px 26px; font-weight: 600; }
body .nada-more { font-weight: 500; }
body {{card}} .bde-woo-product-image { border-radius: 64px 14px 64px 64px; }
body {{card}} .onsale { top: 0; right: 0; border-radius: 0 14px 0 18px; padding: 6px 16px; }
body {{card}} .woocommerce-loop-product__title { font-size: 17px; }
body {{card}} .price { font-weight: 600; }
body {{card}} .button { border-color: transparent; border-radius: 22px 7px 22px 22px; background: {{A}}; font-weight: 600; }
body {{card}} .button:hover { border-color: {{B}}; background: {{B}}; }
body .nada-trust { gap: 24px; }
body .nada-trust-item { align-content: start; padding-top: 22px; border-top: 2px solid {{A}}; }
body .nada-trust-title { font-weight: 600; }
.nada-header .nada-header-row { min-height: 92px; }
.nada-header {{field}}field { border-radius: 22px 7px 22px 22px; }
.nada-header {{field}}button { border-radius: 18px 5px 18px 18px; }
.nada-pdp .nada-gallery { border-radius: 120px 20px 120px 120px; }
{{phone}} {
body .nada-btn { padding: 12px 30px; }
body {{card}} .bde-woo-product-image { border-radius: 40px 10px 40px 40px; }
body {{card}} .onsale { border-radius: 0 10px 0 14px; padding: 4px 12px; }
body {{card}} .woocommerce-loop-product__title { font-size: 15px; }
body .nada-trust-item { padding-top: 16px; }
.nada-header .nada-header-row { min-height: 0; }
.nada-pdp .nada-gallery { border-radius: 72px 14px 72px 72px; }
}
CSS,
];
