<?php
/**
 * مدينة Madina. The home page and options; tools/layout-kit.php builds the rest.
 *
 * The hero's effect: the word lies behind the photo, and the photo passes through the `madina-key` SVG
 * filter. The filter looks at three places first. If both sides of the photo are pale (a plain wall) and
 * the middle is not (dark or coloured clothes), it clears every pixel that is pale in all three colours,
 * and the person is left standing in front of the word. In every other case (a street, a dark room, white
 * clothes on a white wall) the whole photo stays, as an upright picture in front of the word. A browser
 * that skips the filter shows the whole photo too. In the filter: r, g, b = the cut-out; t, u = the whole
 * photo when the middle is pale; a, z = the whole photo when a side is not.
 */
$kit = [
    'prefix' => 'madina', 'title' => 'Madina', 'width' => 1232, 'radius' => 0,
    'card_ratio' => '4 / 5', 'gallery_ratio' => '4 / 5', 'card_button' => 'fill',
    'heading' => [32, 24, 700], 'shop_columns' => [4, 3, 2], 'header' => 'center',
    'photos' => ['hero', 'feature'],
    'rows' => [['featured', 4, [4, 2, 2]], ['sale', 6, [3, 3, 2]]],
    'home' => [
        ['{{S}}', 0, 0, 0, 0, true, <<<'HTML'
<div class="madina-hero">
  <div class="madina-key"><svg viewBox="0 0 1 1" aria-hidden="true"><filter id="madina-key" x="0" y="0" width="1" height="1" primitiveUnits="objectBoundingBox" color-interpolation-filters="sRGB"><feColorMatrix in="SourceGraphic" values="1 0 0 0 0 0 1 0 0 0 0 0 1 0 0 -6 0 0 0 4.62" result="r"/><feColorMatrix in="SourceGraphic" values="1 0 0 0 0 0 1 0 0 0 0 0 1 0 0 0 -6 0 0 4.62" result="g"/><feColorMatrix in="SourceGraphic" values="1 0 0 0 0 0 1 0 0 0 0 0 1 0 0 0 0 -6 0 4.62" result="b"/><feOffset in="SourceGraphic" x="0.36" y="0.46" width="0.28" height="0.3" result="t1"/><feGaussianBlur in="t1" stdDeviation="0.168 0.18" x="0.36" y="0.46" width="0.28" height="0.3" result="t2"/><feOffset in="t2" x="0.49" y="0.6" width="0.02" height="0.02" result="t3"/><feTile in="t3" x="0" y="0" width="1" height="1" result="t4"/><feColorMatrix in="t4" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 20 0 -12.8" result="t5"/><feComposite in="SourceGraphic" in2="t5" operator="in" result="t"/><feOffset in="SourceGraphic" x="0.36" y="0.28" width="0.28" height="0.2" result="u1"/><feGaussianBlur in="u1" stdDeviation="0.168 0.12" x="0.36" y="0.28" width="0.28" height="0.2" result="u2"/><feOffset in="u2" x="0.49" y="0.37" width="0.02" height="0.02" result="u3"/><feTile in="u3" x="0" y="0" width="1" height="1" result="u4"/><feColorMatrix in="u4" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 20 0 -9.4" result="u5"/><feComposite in="SourceGraphic" in2="u5" operator="in" result="u"/><feOffset in="SourceGraphic" x="0" y="0.05" width="0.1" height="0.5" result="a1"/><feGaussianBlur in="a1" stdDeviation="0.06 0.3" x="0" y="0.05" width="0.1" height="0.5" result="a2"/><feOffset in="a2" x="0.04" y="0.29" width="0.02" height="0.02" result="a3"/><feTile in="a3" x="0" y="0" width="1" height="1" result="a4"/><feColorMatrix in="a4" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 -20 0 14.8" result="a5"/><feComposite in="SourceGraphic" in2="a5" operator="in" result="a"/><feOffset in="SourceGraphic" x="0.9" y="0.05" width="0.1" height="0.5" result="z1"/><feGaussianBlur in="z1" stdDeviation="0.06 0.3" x="0.9" y="0.05" width="0.1" height="0.5" result="z2"/><feOffset in="z2" x="0.94" y="0.29" width="0.02" height="0.02" result="z3"/><feTile in="z3" x="0" y="0" width="1" height="1" result="z4"/><feColorMatrix in="z4" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 -20 0 14.8" result="z5"/><feComposite in="SourceGraphic" in2="z5" operator="in" result="z"/><feMerge result="m"><feMergeNode in="r"/><feMergeNode in="g"/><feMergeNode in="b"/><feMergeNode in="t"/><feMergeNode in="u"/><feMergeNode in="a"/><feMergeNode in="z"/></feMerge><feComposite in="m" in2="SourceAlpha" operator="in"/></filter></svg></div>
  <h1 class="madina-hero-word">{{hero_word}}</h1>
  <img class="madina-hero-img" src="{{img}}" alt="">
  <div class="madina-hero-notes">
    <p class="madina-hero-kicker">{{hero_kicker}}</p>
    <div class="madina-hero-foot">
      <a class="madina-btn" href="/shop/">{{hero_button}}</a>
      <p class="madina-hero-tag">{{hero_tag}}</p>
    </div>
  </div>
</div>
<style>
.madina-hero { position: relative; width: 100%; height: clamp(560px, 47.2vw, 700px); overflow: hidden; direction: rtl; text-align: start; }
.madina-key { position: absolute; width: 0; height: 0; overflow: hidden; }
.madina-hero-word { position: absolute; top: 16%; left: 0; right: 0; margin: 0; color: {{T}}; font-size: clamp(180px, 28vw, 470px); line-height: 1.1; font-weight: 800; text-align: center; white-space: nowrap; }
.madina-hero-img { position: absolute; bottom: 0; left: 50%; display: block; width: auto; height: 96%; aspect-ratio: 2 / 3; object-fit: cover; object-position: center bottom; transform: translateX(-50%); filter: url(#madina-key); }
.madina-hero-notes { position: relative; width: 100%; max-width: {{w}}; height: 100%; margin-inline: auto; }
.madina-hero-kicker { position: absolute; top: 22px; right: 20px; max-width: 420px; margin: 0; padding-top: 14px; color: {{T}}; font-size: 16px; line-height: 1.8; }
.madina-hero-kicker::before { content: ""; position: absolute; top: 0; right: 0; width: 34px; height: 2px; background: {{T}}; }
.madina-hero-foot { position: absolute; right: 20px; bottom: 36px; display: flex; align-items: center; gap: 24px; }
.madina-hero-tag { max-width: 220px; margin: 0; color: {{T}}; font-size: 15px; line-height: 1.7; }
{{phone}} {
.madina-hero { height: 560px; }
.madina-hero-word { top: 80px; font-size: 30.5vw; }
.madina-hero-img { left: -34px; height: 424px; transform: none; }
.madina-hero-kicker { top: 6px; right: 20px; left: 20px; max-width: none; padding-top: 10px; font-size: 15px; line-height: 1.7; }
.madina-hero-foot { right: 20px; bottom: 28px; }
.madina-hero-tag { display: none; }
}
</style>
HTML],
        ['{{F}}', 32, 32, 28, 28, false, <<<'HTML'
<div class="madina-block">
  <div class="madina-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="6" bd-orderby="name" bd-loop-name="Madina category card">
    <a class="madina-cat" bd-href="term_permalink">
      <img class="madina-cat-img" bd-src="woocommerce_category_image" bd-alt="term_name">
      <h3 class="madina-cat-name" bd-bind="term_name"></h3>
      <span class="madina-cat-link">{{cats_link}}</span>
    </a>
  </div>
</div>
<style>
.madina-cat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 28px 40px; width: 100%; }
.madina-cat-grid:has(> :nth-child(5)) { grid-template-columns: repeat(3, minmax(0, 1fr)); }
.madina-cat-grid:has(> :only-child) { grid-template-columns: minmax(0, 360px); justify-content: center; }
.madina-cat { display: grid; grid-template-columns: 118px minmax(0, 1fr); gap: 10px 22px; min-width: 0; text-decoration: none; }
.madina-cat-img { display: block; grid-row: span 2; width: 118px; height: 150px; object-fit: cover; object-position: center top; }
.madina-cat-name { align-self: end; margin: 0; min-width: 0; color: #FFFFFF; font-size: 21px; line-height: 1.45; font-weight: 700; overflow-wrap: anywhere; text-wrap: balance; }
.madina-cat-link { align-self: start; justify-self: start; color: #FFFFFF; font-size: 15px; line-height: 1.6; text-decoration: underline; text-underline-offset: 6px; }
.madina-cat:hover .madina-cat-link { text-decoration-thickness: 2px; }
.madina-cat{{nophoto}} { grid-template-columns: minmax(0, 1fr); padding-block: 20px; border-top: 1px solid rgba(255, 255, 255, 0.4); }
.madina-cat{{nophoto}} .madina-cat-img { display: none; }
{{phone}} {
.madina-cat-grid { grid-template-columns: minmax(0, 1fr); gap: 18px; }
.madina-cat-grid:has(> :nth-child(5)) { grid-template-columns: minmax(0, 1fr); }
.madina-cat-grid:has(> :only-child) { grid-template-columns: minmax(0, 1fr); }
.madina-cat { grid-template-columns: 96px minmax(0, 1fr); gap: 6px 18px; }
.madina-cat-img { width: 96px; height: 116px; }
.madina-cat-name { font-size: 19px; }
}
</style>
HTML],
        ['{{P}}', 80, 80, 48, 48, false, '@featured'],
        ['{{A}}', 0, 0, 0, 0, true, <<<'HTML'
<div class="madina-feature">
  <div class="madina-feature-text">
    <h2 class="madina-feature-title"><span class="madina-feature-line">{{feature_title_1}}</span> <span class="madina-feature-line">{{feature_title_2}}</span></h2>
    <p class="madina-feature-lead">{{feature_text}}</p>
    <a class="madina-btn" href="/shop/">{{feature_button}}</a>
  </div>
  <img class="madina-feature-img" src="{{img}}" alt="">
</div>
<style>
.madina-feature { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); width: 100%; direction: rtl; text-align: start; }
.madina-feature-text { display: flex; flex-direction: column; align-items: flex-start; justify-content: center; gap: 28px; min-width: 0; padding: 64px max(20px, calc(100% - {{w}} / 2 + 20px)) 64px 64px; }
.madina-feature-title { margin: 0; color: {{T}}; font-size: clamp(44px, 4.7vw, 72px); line-height: 1.38; font-weight: 800; }
.madina-feature-line { display: block; }
.madina-feature-lead { margin: 0; max-width: 400px; color: {{T}}; font-size: 17px; line-height: 1.85; text-wrap: pretty; }
.madina-feature-img { display: block; width: 100%; height: 0; min-height: max(100%, 560px); object-fit: cover; object-position: center top; }
{{phone}} {
.madina-feature { grid-template-columns: minmax(0, 1fr); }
.madina-feature-text { gap: 18px; padding: 44px 20px 32px; }
.madina-feature-title { font-size: 44px; }
.madina-feature-lead { font-size: 16px; }
.madina-feature-img { height: 420px; min-height: 0; }
}
</style>
HTML],
        ['{{P}}', 80, 80, 48, 48, false, '@sale'],
        ['{{S}}', 40, 40, 30, 30, false, '@trust'],
    ],
    'css' => <<<'CSS'
.madina-header { background: {{S}}; border-bottom: 0; }
.madina-block { gap: 32px; }
.madina-btn { padding: 13px 34px; }
{{grid}} { --bde-woo-products-list-gap: 40px 20px; }
{{card}} .bde-woo-product-footer { position: absolute; top: 0; left: 0; right: 0; display: flex; flex-direction: column; justify-content: flex-end; aspect-ratio: 4 / 5; margin: 0; padding: 10px; pointer-events: none; }
{{card}} .bde-woo-product-footer .button { min-height: 44px; pointer-events: auto; }
{{card}} .bde-woo-product-footer .added_to_cart { margin-top: 6px; padding: 8px 12px; background: {{P}}; color: {{T}}; font-size: 14px; line-height: 1.6; text-align: center; pointer-events: auto; }
{{card}} .onsale { top: 0; right: 0; padding: 5px 14px; }
{{card}} .woocommerce-loop-product__title { font-size: 16px; }
{{phone}} {
.madina-block { gap: 20px; }
{{grid}} { --bde-woo-products-list-gap: 28px 12px; }
{{card}} .bde-woo-product-footer { padding: 6px; }
{{card}} .bde-woo-product-footer .button { padding: 9px 6px; font-size: 14px; }
{{card}} .onsale { top: 0; right: 0; }
}
CSS,
];
