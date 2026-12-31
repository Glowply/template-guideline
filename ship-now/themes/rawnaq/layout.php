<?php
/**
 * رونق Rawnaq. The home page and options; tools/layout-kit.php builds the rest.
 */
$kit = [
    'prefix' => 'rawnaq', 'title' => 'Rawnaq', 'width' => 1280, 'radius' => 18,
    'card_ratio' => '1 / 1', 'gallery_ratio' => '1 / 1', 'card_button' => 'fill',
    'heading' => [32, 24, 700], 
    'photos' => ['hero', 'side_1', 'side_2'],
    'rows' => [['featured', 4, [4, 3, 2]], ['sale', 6, [3, 3, 2]]],
    'home' => [
        ['{{A}}', 9, 9, 7, 7, false, '@strip'],
        ['{{P}}', 20, 0, 12, 0, false, <<<'HTML'
<div class="rawnaq-hero">
  <div class="rawnaq-hero-card">
    <div class="rawnaq-hero-text">
      <h1 class="rawnaq-hero-title">{{hero_title}}</h1>
      <p class="rawnaq-hero-lead">{{hero_lead}}</p>
      <a class="rawnaq-btn" href="/shop/">{{hero_button}}</a>
    </div>
    <img class="rawnaq-hero-img" src="{{img}}" alt="">
  </div>
  <div class="rawnaq-hero-side">
    <a class="rawnaq-banner" href="/shop/">
      <img class="rawnaq-banner-img" src="{{img}}" alt="">
      <h2 class="rawnaq-banner-title">{{side_1_title}}</h2>
      <p class="rawnaq-banner-text">{{side_1_text}}</p>
    </a>
    <a class="rawnaq-banner" href="/shop/">
      <img class="rawnaq-banner-img" src="{{img}}" alt="">
      <h2 class="rawnaq-banner-title">{{side_2_title}}</h2>
      <p class="rawnaq-banner-text">{{side_2_text}}</p>
    </a>
  </div>
</div>
<style>
.rawnaq-hero { display: grid; grid-template-columns: minmax(0, 2.1fr) minmax(0, 1fr); gap: 16px; width: 100%; direction: rtl; text-align: start; }
.rawnaq-hero-card { display: grid; grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr); align-items: stretch; min-height: 560px; padding: 12px; border-radius: 28px; background: {{S}}; }
.rawnaq-hero-text { display: flex; flex-direction: column; align-items: flex-start; justify-content: center; gap: 28px; min-width: 0; padding: 32px 36px; }
.rawnaq-hero-title { margin: 0; color: {{T}}; font-size: clamp(34px, 3.3vw, 48px); line-height: 1.5; font-weight: 700; text-wrap: balance; }
.rawnaq-hero-lead { margin: 0; max-width: 400px; color: {{T}}; opacity: 0.82; font-size: 19px; line-height: 1.8; text-wrap: pretty; }
.rawnaq-hero-img { display: block; width: 100%; height: 100%; min-height: 0; border-radius: 16px; object-fit: cover; object-position: center 72%; }
.rawnaq-hero-side { display: grid; grid-template-rows: minmax(0, 1fr) minmax(0, 1fr); gap: 16px; min-width: 0; }
.rawnaq-banner { position: relative; display: flex; flex-direction: column; justify-content: flex-end; gap: 2px; min-width: 0; min-height: 200px; padding: 20px 28px; border-radius: 28px; overflow: hidden; background: {{F}}; text-decoration: none; }
.rawnaq-banner::after { content: ""; position: absolute; inset: 0; background: linear-gradient(to top, rgba(0, 0, 0, 0.8) 0%, rgba(0, 0, 0, 0.56) 38%, rgba(0, 0, 0, 0.12) 78%); }
.rawnaq-banner-img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease; }
.rawnaq-banner:hover .rawnaq-banner-img { transform: scale(1.04); }
.rawnaq-banner-title { position: relative; z-index: 1; margin: 0; color: #FFFFFF; font-size: 25px; line-height: 1.5; font-weight: 700; }
.rawnaq-banner:hover .rawnaq-banner-title { text-decoration: underline; text-decoration-thickness: 2px; text-underline-offset: 8px; }
.rawnaq-banner-text { position: relative; z-index: 1; margin: 0; color: #FFFFFF; opacity: 0.92; font-size: 16px; line-height: 1.6; }
{{tablet}} {
.rawnaq-hero { grid-template-columns: minmax(0, 1fr); }
.rawnaq-hero-card { min-height: 420px; }
.rawnaq-hero-side { grid-template-rows: none; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); }
}
{{phone}} {
.rawnaq-hero { gap: 10px; }
.rawnaq-hero-card { grid-template-columns: minmax(0, 1fr); min-height: 0; padding: 8px; border-radius: 22px; }
.rawnaq-hero-img { order: -1; height: auto; aspect-ratio: 16 / 9; border-radius: 14px; }
.rawnaq-hero-text { gap: 14px; padding: 14px 12px 14px; }
.rawnaq-hero-title { font-size: 28px; line-height: 1.45; }
.rawnaq-hero-lead { font-size: 16px; line-height: 1.65; }
.rawnaq-hero-side { gap: 10px; }
.rawnaq-banner { min-height: 116px; padding: 12px 14px; border-radius: {{r}}; }
.rawnaq-banner-title { font-size: 17px; }
.rawnaq-banner-text { font-size: 13px; line-height: 1.5; }
}
</style>
HTML],
        ['{{P}}', 16, 16, 12, 12, false, <<<'HTML'
<div class="rawnaq-cats">
  <div class="rawnaq-cats-intro">
    <h2 class="rawnaq-h2">{{cats_title}}</h2>
    <p class="rawnaq-cats-text">{{cats_text}}</p>
  </div>
  <div class="rawnaq-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="6" bd-orderby="name" bd-loop-name="Rawnaq category tile">
    <a class="rawnaq-cat" bd-href="term_permalink">
      <img class="rawnaq-cat-img" bd-src="woocommerce_category_image" bd-alt="term_name">
      <h3 class="rawnaq-cat-name" bd-bind="term_name"></h3>
    </a>
  </div>
</div>
<style>
.rawnaq-cats { display: flex; flex-wrap: wrap; align-items: stretch; gap: 16px; width: 100%; direction: rtl; text-align: start; }
.rawnaq-cats-intro { display: flex; flex-direction: column; justify-content: center; gap: 6px; flex: 1 1 300px; min-width: 0; padding: 24px 32px; border-radius: 28px; background: {{A}}; }
.rawnaq-cats-text { margin: 0; color: {{T}}; font-size: 17px; line-height: 1.7; }
.rawnaq-cat-grid { display: grid; grid-auto-flow: column; grid-auto-columns: 212px; gap: 16px; flex: 0 1 auto; width: auto; min-width: 0; }
.rawnaq-cat { position: relative; display: flex; flex-direction: column; justify-content: flex-end; min-width: 0; min-height: 212px; padding: 8px; border-radius: 28px; overflow: hidden; background: {{S}}; text-decoration: none; }
.rawnaq-cat-img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease; }
.rawnaq-cat:hover .rawnaq-cat-img { transform: scale(1.05); }
.rawnaq-cat-name { position: relative; z-index: 1; margin: 0; padding: 8px 14px; border-radius: 20px; background: {{P}}; color: {{T}}; font-size: 17px; line-height: 1.5; font-weight: 700; text-align: center; overflow-wrap: anywhere; text-wrap: balance; transition: background 0.2s, color 0.2s; }
.rawnaq-cat:hover .rawnaq-cat-name { background: {{B}}; color: #FFFFFF; }
.rawnaq-cat:only-child .rawnaq-cat-name { align-self: flex-start; min-width: 180px; font-size: 22px; }
.rawnaq-cat{{nophoto}} { background: repeating-radial-gradient(circle at 0% 0%, rgba(255, 255, 255, 0.13) 0 2px, transparent 2px 26px), {{B}}; }
.rawnaq-cat{{nophoto}} .rawnaq-cat-name { padding: 8px 14px 6px; background: transparent; color: #FFFFFF; font-size: 24px; text-align: start; }
.rawnaq-cat:only-child{{nophoto}} .rawnaq-cat-name { font-size: 44px; }
.rawnaq-cats:has(.rawnaq-cat:only-child) .rawnaq-cat-grid { flex: 1 1 560px; grid-auto-columns: minmax(0, 1fr); }
.rawnaq-cats:has(.rawnaq-cat:nth-child(2)) .rawnaq-cat-grid { grid-auto-columns: 280px; }
.rawnaq-cats:has(.rawnaq-cat:nth-child(3)) .rawnaq-cat-grid { grid-auto-columns: 212px; }
.rawnaq-cats:has(.rawnaq-cat:nth-child(5)) .rawnaq-cats-intro { flex: 1 1 100%; }
.rawnaq-cats:has(.rawnaq-cat:nth-child(5)) .rawnaq-cat-grid { flex: 1 1 100%; grid-auto-columns: minmax(0, 1fr); }
.rawnaq-cats:has(.rawnaq-cats-empty) .rawnaq-cat-grid { flex: 1 1 100%; }
{{tablet}} {
.rawnaq-cats .rawnaq-cats-intro { flex: 1 1 100%; }
.rawnaq-cats .rawnaq-cat-grid { flex: 1 1 100%; }
.rawnaq-cats:has(.rawnaq-cat) .rawnaq-cat-grid { grid-auto-columns: minmax(0, 1fr); }
}
{{phone}} {
.rawnaq-cats { gap: 10px; }
.rawnaq-cats-intro { gap: 0; padding: 14px 18px; border-radius: {{r}}; }
.rawnaq-cats-text { font-size: 15px; }
.rawnaq-cats .rawnaq-cat-grid { grid-auto-flow: row; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 10px; }
.rawnaq-cat { grid-column: span 2; min-height: 118px; padding: 5px; border-radius: {{r}}; }
.rawnaq-cat:only-child { grid-column: span 6; }
.rawnaq-cat:first-child:nth-last-child(2) { grid-column: span 3; }
.rawnaq-cat:nth-child(2):last-child { grid-column: span 3; }
.rawnaq-cat:first-child:nth-last-child(4) { grid-column: span 3; }
.rawnaq-cat:nth-child(2):nth-last-child(3) { grid-column: span 3; }
.rawnaq-cat:nth-child(3):nth-last-child(2) { grid-column: span 3; }
.rawnaq-cat:nth-child(4):last-child { grid-column: span 3; }
.rawnaq-cat:nth-child(4):nth-last-child(2) { grid-column: span 3; }
.rawnaq-cat:nth-child(5):last-child { grid-column: span 3; }
.rawnaq-cat-name { padding: 5px 8px; border-radius: 13px; font-size: 15px; }
.rawnaq-cat:only-child .rawnaq-cat-name { min-width: 120px; font-size: 17px; }
.rawnaq-cat{{nophoto}} .rawnaq-cat-name { padding: 5px 9px; font-size: 18px; }
.rawnaq-cat:only-child{{nophoto}} .rawnaq-cat-name { font-size: 28px; }
}
</style>
HTML],
        ['{{P}}', 48, 64, 28, 36, false, '@featured'],
        ['{{P}}', 0, 8, 0, 4, false, <<<'HTML'
<div class="rawnaq-shower">
  <h2 class="rawnaq-h2">{{shower_title}}</h2>
  <ol class="rawnaq-shower-row">
    <li class="rawnaq-part">
      <span class="rawnaq-part-word">{{shower_1_word}}</span>
      <h3 class="rawnaq-part-title">{{shower_1_title}}</h3>
      <p class="rawnaq-part-text">{{shower_1_text}}</p>
    </li>
    <li class="rawnaq-part rawnaq-part-in">
      <span class="rawnaq-part-word">{{shower_2_word}}</span>
      <h3 class="rawnaq-part-title">{{shower_2_title}}</h3>
      <p class="rawnaq-part-text">{{shower_2_text}}</p>
    </li>
    <li class="rawnaq-part">
      <span class="rawnaq-part-word">{{shower_3_word}}</span>
      <h3 class="rawnaq-part-title">{{shower_3_title}}</h3>
      <p class="rawnaq-part-text">{{shower_3_text}}</p>
    </li>
  </ol>
</div>
<style>
.rawnaq-shower { display: flex; flex-direction: column; gap: 28px; width: 100%; direction: rtl; text-align: start; }
.rawnaq-shower-row { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); width: 100%; margin: 0; padding: 0; border-radius: 28px; overflow: hidden; background: {{F}}; list-style: none; }
.rawnaq-part { display: flex; flex-direction: column; min-width: 0; padding: 32px 36px 40px; }
.rawnaq-part-in { background: {{B}}; }
.rawnaq-part-word { display: block; margin-bottom: 28px; color: #FFFFFF; font-size: 92px; line-height: 1.5; font-weight: 700; }
.rawnaq-part-title { margin: 0; color: #FFFFFF; font-size: 21px; line-height: 1.6; font-weight: 700; }
.rawnaq-part-text { margin: 8px 0 0; max-width: 340px; color: #FFFFFF; opacity: 0.88; font-size: 17px; line-height: 1.8; }
{{tablet}} {
.rawnaq-part { padding: 24px 24px 32px; }
.rawnaq-part-word { font-size: 64px; }
}
{{phone}} {
.rawnaq-shower { gap: 16px; }
.rawnaq-shower-row { grid-template-columns: minmax(0, 1fr); border-radius: 22px; }
.rawnaq-part { display: grid; grid-template-columns: 104px minmax(0, 1fr); column-gap: 16px; align-items: start; padding: 20px 18px; }
.rawnaq-part-word { grid-row: 1 / 3; margin: 0; font-size: 42px; line-height: 1.4; }
.rawnaq-part-title { font-size: 17px; }
.rawnaq-part-text { margin-top: 4px; font-size: 15px; line-height: 1.7; }
}
</style>
HTML],
        ['{{P}}', 56, 56, 36, 36, false, <<<'HTML'
<div class="rawnaq-sale">
  <div class="rawnaq-sale-side">
    <h2 class="rawnaq-sale-title">{{sale_title}}</h2>
    <a class="rawnaq-sale-more" href="/shop/">{{see_all}}</a>
  </div>
  <div bd-woo="products" class="rawnaq-products"></div>
</div>
<style>
.rawnaq-sale { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 3fr); gap: 20px; align-items: stretch; width: 100%; direction: rtl; text-align: start; }
.rawnaq-sale-side { display: flex; flex-direction: column; justify-content: space-between; align-items: flex-start; gap: 20px; min-width: 0; padding: 28px 32px; border-radius: 28px; background: {{F}}; }
.rawnaq-sale-title { margin: 0; color: #FFFFFF; font-size: 40px; line-height: 1.5; font-weight: 700; text-wrap: balance; }
.rawnaq-sale-more { color: #FFFFFF; font-size: 16px; font-weight: 700; line-height: 1.6; text-decoration: underline; text-decoration-thickness: 1.5px; text-underline-offset: 7px; }
.rawnaq-sale-more:hover { color: #FFFFFF; text-decoration-thickness: 3px; }
{{tablet}} {
.rawnaq-sale { grid-template-columns: minmax(0, 1fr); }
.rawnaq-sale-side { flex-direction: row; align-items: center; padding: 18px 24px; }
.rawnaq-sale-title { font-size: 28px; }
}
{{phone}} {
.rawnaq-sale { gap: 12px; }
.rawnaq-sale-side { padding: 14px 18px; border-radius: {{r}}; }
.rawnaq-sale-title { font-size: 22px; }
.rawnaq-sale-more { font-size: 14px; }
.rawnaq-sale .rawnaq-products li.product:last-child:nth-child(odd) { grid-column: 1 / -1; }
.rawnaq-sale .rawnaq-products li.product:last-child:nth-child(odd) .woocommerce-LoopProduct-link { display: grid; grid-template-columns: 44% minmax(0, 1fr); column-gap: 12px; }
.rawnaq-sale .rawnaq-products li.product:last-child:nth-child(odd) .bde-woo-product-image { grid-row: 1 / 3; }
.rawnaq-sale .rawnaq-products li.product:last-child:nth-child(odd) .woocommerce-loop-product__title { align-self: end; font-size: 16px; }
.rawnaq-sale .rawnaq-products li.product:last-child:nth-child(odd) .price { align-self: start; align-content: start; }
}
</style>
HTML],
        ['{{S}}', 44, 44, 30, 30, false, '@trust'],
    ],
    'css' => <<<'CSS'
body .rawnaq-pdp-title { text-align: start; }
body {{card}} { padding: 12px; border-radius: 28px; background: {{S}}; }
body {{card}} .bde-woo-product-image { border-radius: 16px; background: {{P}}; }
body {{card}} .onsale { top: 8px; right: 8px; border-radius: 12px; }
body {{card}} .woocommerce-loop-product__title { padding-inline: 8px; font-weight: 700; }
body {{card}} .price { padding-inline: 8px; }
body {{card}} .button { border-radius: 16px; }
body .rawnaq-trust-item { align-content: start; }
.rawnaq-header {{field}}field { border-color: transparent; background: {{S}}; }
.rawnaq-header {{field}}field:focus { border-color: {{B}}; }
.rawnaq-header .rawnaq-nav-link { font-weight: 700; }
body .rawnaq-titlebar { padding: 32px; border-radius: 28px; background: {{S}}; }
body:has(.rawnaq-band-sale .rawnaq-band-hide) .rawnaq-shower { margin-bottom: 48px; }
{{phone}} {
body {{card}} { padding: 6px 6px 8px; border-radius: {{r}}; }
body {{card}} .bde-woo-product-image { border-radius: 12px; }
body {{card}} .onsale { top: 6px; right: 6px; border-radius: 9px; }
body {{card}} .button { border-radius: 11px; }
body .rawnaq-titlebar { padding: 20px; border-radius: 22px; }
body:has(.rawnaq-band-sale .rawnaq-band-hide) .rawnaq-shower { margin-bottom: 32px; }
}
CSS,
];
