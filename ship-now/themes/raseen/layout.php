<?php
/**
 * رصين Raseen. The home page and options; tools/layout-kit.php builds the rest.
 */
$kit = [
    'prefix' => 'raseen', 'title' => 'Raseen', 'width' => 1320, 'radius' => 0,
    'card_ratio' => '4 / 5', 'gallery_ratio' => '4 / 5', 'card_align' => 'start', 'card_button' => 'outline',
    'heading' => [40, 27, 600], 'header' => 'row', 'titlebar' => 'plain',
    'photos' => ['hero', 'looks'],
    'rows' => [['featured', 4, [4, 4, 2]], ['sale', 8, [4, 4, 2]]],
    'css' => <<<'CSS'
.{{p}}-header:has(.{{p}}-header-row) { background: {{S}}; border-bottom: 1px solid transparent; }
.{{p}}-tools {{field}}field:not(:focus) { border: 1px solid rgba(0, 0, 0, 0.32); }
{{card}} .bde-woo-product-footer { padding-top: 6px; align-items: flex-start; }
{{card}} .button { display: inline-flex; align-self: flex-start; width: auto; padding: 12px 0 6px; border-width: 0 0 2px; background: transparent; color: {{T}}; }
{{card}} .button:hover { border-color: {{B}}; background: transparent; color: {{B}}; opacity: 0.7; }
{{card}} .price ins { margin: 0; }
{{card}} .price bdi { font-size: 1em; font-weight: inherit; line-height: inherit; }
{{card}} .bde-woo-product-image img { border-radius: 0px; }
.{{p}}-trust-item { align-content: start; }
{{tablet}} {
.{{p}}-tools {{field}}field { padding-inline: 12px 38px; font-size: 14px; }
}
{{phone}} {
{{card}} .button { padding: 10px 0 5px; }
.{{p}}-tools {{field}}field { padding-inline: 12px 38px; font-size: 14px; }
}
CSS,
    'home' => [
        ['{{S}}', 0, 0, 0, 0, true, <<<'HTML'
<div class="raseen-hero">
  <img class="raseen-hero-img" src="{{img}}" alt="">
  <div class="raseen-hero-text">
    <h1 class="raseen-hero-title"><span class="raseen-hero-word">{{hero_word}}</span> <span class="raseen-hero-line">{{hero_line}}</span></h1>
    <p class="raseen-hero-lead">{{hero_lead}}</p>
    <a class="raseen-btn" href="/shop/">{{hero_button}}</a>
  </div>
</div>
<style>
.raseen-hero { display: grid; grid-template-columns: minmax(0, 58fr) minmax(0, 42fr); align-items: stretch; width: 100%; min-height: clamp(560px, 80vh, 680px); overflow: hidden; background: {{S}}; direction: rtl; text-align: start; }
.raseen-hero-img { display: block; order: 2; width: 100%; height: 0; min-height: 100%; object-fit: cover; object-position: center top; mix-blend-mode: multiply; filter: saturate(0.88) contrast(1.16) brightness(1.16); mask-image: linear-gradient(to left, transparent, black 16%), linear-gradient(to bottom, transparent, black 9%); mask-composite: intersect; }
.raseen-hero-text { position: relative; z-index: 1; display: flex; flex-direction: column; align-items: flex-start; justify-content: center; min-width: 0; padding: 24px max(20px, calc(86.207% - {{w}} / 2 + 20px)) 40px 24px; }
.raseen-hero-title { display: flex; flex-direction: column; gap: 8px; margin: 0; color: {{T}}; font-weight: 600; }
.raseen-hero-word { display: block; font-size: clamp(92px, 12.8vw, 196px); line-height: 1.35; font-weight: 700; white-space: nowrap; }
.raseen-hero-line { display: block; font-size: clamp(30px, 3.2vw, 46px); line-height: 1.45; }
.raseen-hero-lead { margin: 18px 0 30px; max-width: 480px; color: {{T}}; font-size: 19px; line-height: 1.8; text-wrap: pretty; }
{{phone}} {
.raseen-hero { display: flex; flex-direction: column; height: auto; min-height: 0; }
.raseen-hero-img { order: 0; height: 256px; min-height: 0; object-position: center 8%; mask-image: linear-gradient(to top, transparent, black 18%), linear-gradient(to bottom, transparent, black 5%); }
.raseen-hero-text { padding: 0 20px 28px; }
.raseen-hero-title { gap: 8px; }
.raseen-hero-word { font-size: clamp(64px, 22.4vw, 96px); }
.raseen-hero-line { font-size: 26px; }
.raseen-hero-lead { margin: 8px 0 16px; font-size: 16px; line-height: 1.7; }
}
</style>
HTML],
        ['{{F}}', 44, 44, 24, 24, false, <<<'HTML'
<div class="raseen-cats">
  <div class="raseen-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="6" bd-orderby="name" bd-loop-name="Raseen category row">
    <a class="raseen-cat" bd-href="term_permalink">
      <img class="raseen-cat-img" bd-src="woocommerce_category_image" bd-alt="term_name">
      <h2 class="raseen-cat-name" bd-bind="term_name"></h2>
      <span class="raseen-cat-link">{{cats_link}}</span>
    </a>
  </div>
</div>
<style>
.raseen-cats { width: 100%; }
.raseen-cat-grid { display: flex; flex-wrap: wrap; gap: 20px; width: 100%; direction: rtl; text-align: start; }
.raseen-cat { display: flex; align-items: center; gap: 20px; flex: 1 1 320px; min-width: 0; min-height: 132px; padding: 0 0 0 24px; background: rgba(255, 255, 255, 0.09); color: #FFFFFF; text-decoration: none; transition: background 0.2s; }
.raseen-cat:hover { background: rgba(255, 255, 255, 0.18); }
.raseen-cat-img { display: block; flex-shrink: 0; align-self: stretch; width: 108px; height: 132px; object-fit: cover; object-position: center 25%; }
.raseen-cat-name { flex: 1 1 auto; min-width: 0; margin: 0; color: #FFFFFF; font-size: 24px; line-height: 1.5; font-weight: 600; overflow-wrap: anywhere; text-wrap: balance; }
.raseen-cat-link { flex-shrink: 0; color: #FFFFFF; font-size: 15px; line-height: 1.6; font-weight: 600; text-decoration: underline; text-decoration-thickness: 1.5px; text-underline-offset: 7px; }
.raseen-cat-grid:has(> :nth-child(4):last-child) .raseen-cat { flex-basis: 45%; }
.raseen-cat{{nophoto}} { padding: 0 28px; border-right: 6px solid {{A}}; }
.raseen-cat{{nophoto}} .raseen-cat-img { display: none; }
.raseen-cat{{nophoto}} .raseen-cat-name { font-size: 28px; }
.raseen-cat:only-child .raseen-cat-name, .raseen-cat{{nophoto}}:only-child .raseen-cat-name { font-size: 40px; }
.raseen-cat:only-child .raseen-cat-img { width: 200px; }
{{phone}} {
.raseen-cat-grid { gap: 8px; }
.raseen-cat { flex: 1 1 100%; gap: 16px; min-height: 84px; padding-left: 16px; }
.raseen-cat-grid:has(> :nth-child(4):last-child) .raseen-cat { flex-basis: 100%; }
.raseen-cat-img { width: 84px; height: 84px; }
.raseen-cat-name { font-size: 19px; }
.raseen-cat{{nophoto}} { min-height: 72px; padding: 0 18px 0 16px; border-right: 4px solid {{A}}; }
.raseen-cat{{nophoto}} .raseen-cat-name { font-size: 20px; }
.raseen-cat:only-child .raseen-cat-name, .raseen-cat{{nophoto}}:only-child .raseen-cat-name { font-size: 25px; }
.raseen-cat:only-child .raseen-cat-img { width: 120px; height: 110px; }
}
</style>
HTML],
        ['{{P}}', 80, 80, 44, 44, false, '@featured'],
        ['{{A}}', 40, 40, 28, 28, false, '@trust'],
        ['{{P}}', 80, 80, 44, 44, false, '@sale'],
        ['{{S}}', 0, 0, 0, 0, true, <<<'HTML'
<div class="raseen-looks">
  <img class="raseen-looks-img" src="{{img}}" alt="">
  <div class="raseen-looks-text">
    <h2 class="raseen-h2">{{looks_title}}</h2>
    <div class="raseen-looks-list">
      <div class="raseen-look"><h3 class="raseen-look-name">{{look_1_title}}</h3><p class="raseen-look-text">{{look_1_text}}</p></div>
      <div class="raseen-look"><h3 class="raseen-look-name">{{look_2_title}}</h3><p class="raseen-look-text">{{look_2_text}}</p></div>
      <div class="raseen-look"><h3 class="raseen-look-name">{{look_3_title}}</h3><p class="raseen-look-text">{{look_3_text}}</p></div>
    </div>
    <a class="raseen-btn" href="/shop/">{{looks_button}}</a>
  </div>
</div>
<style>
.raseen-looks { display: grid; grid-template-columns: minmax(0, 58fr) minmax(0, 42fr); align-items: stretch; width: 100%; min-height: 660px; direction: rtl; text-align: start; }
.raseen-looks-img { display: block; order: 2; width: 100%; height: 0; min-height: 100%; object-fit: cover; object-position: center 30%; }
.raseen-looks-text { display: flex; flex-direction: column; align-items: flex-start; justify-content: center; gap: 32px; min-width: 0; padding: 72px max(20px, calc(86.207% - {{w}} / 2 + 20px)) 72px 72px; }
.raseen-looks-list { display: flex; flex-direction: column; width: 100%; border-bottom: 1px solid rgba(0, 0, 0, 0.22); }
.raseen-look { display: grid; grid-template-columns: 200px minmax(0, 1fr); gap: 24px; align-items: center; padding-block: 24px; border-top: 1px solid rgba(0, 0, 0, 0.22); }
.raseen-look-name { margin: 0; color: {{T}}; font-size: 34px; line-height: 1.45; font-weight: 600; overflow-wrap: anywhere; }
.raseen-look-text { margin: 0; color: {{T}}; font-size: 18px; line-height: 1.8; text-wrap: pretty; }
{{tablet}} {
.raseen-look { grid-template-columns: minmax(0, 1fr); gap: 4px; }
.raseen-looks-text { padding-left: 32px; }
}
{{phone}} {
.raseen-looks { grid-template-columns: minmax(0, 1fr); min-height: 0; }
.raseen-looks-img { order: 0; height: 340px; min-height: 0; object-position: center 40%; }
.raseen-looks-text { gap: 20px; padding: 32px 20px 44px; }
.raseen-look { padding-block: 14px; }
.raseen-look-name { font-size: 23px; }
.raseen-look-text { font-size: 16px; }
}
</style>
HTML],
    ],
];
