<?php
/**
 * تالا Talla. The home page and options; tools/layout-kit.php builds the rest.
 * The facts strip in the hero uses the kit's trust classes and texts, so the page has no second trust row.
 */
$kit = [
    'prefix' => 'talla', 'title' => 'Talla', 'width' => 1080, 'radius' => 20,
    'card_ratio' => '4 / 5', 'gallery_ratio' => '4 / 5', 'card_button' => 'fill',
    'heading' => [52, 36, 700], 'shop_columns' => [4, 3, 2],
    'photos' => ['hero', 'story'],
    'rows' => [['featured', 4, [4, 2, 2]], ['sale', 6, [3, 3, 2]]],
    'home' => [
        ['{{P}}', 12, 0, 8, 0, true, <<<'HTML'
<div class="talla-hero">
  <div class="talla-hero-stage">
    <h1 class="talla-hero-word">{{hero_word}}</h1>
    <p class="talla-hero-lead">{{hero_lead}}</p>
    <img class="talla-hero-img" src="{{img}}" alt="">
    <a class="talla-btn-light talla-hero-btn" href="/shop/">{{hero_button}}</a>
  </div>
  <div class="talla-facts">
    <div class="talla-fact"><div class="talla-fact-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 7h12l-1 13H7L6 7z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg></div><h2 class="talla-fact-title">{{trust_1_title}}</h2><p class="talla-fact-text">{{trust_1_text}}</p></div>
    <div class="talla-fact"><div class="talla-fact-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12a8 8 0 1 1 4 6.9L4 20l1.1-4A8 8 0 0 1 4 12z"/><path d="M9 11h6"/><path d="M9 14h4"/></svg></div><h2 class="talla-fact-title">{{trust_2_title}}</h2><p class="talla-fact-text">{{trust_2_text}}</p></div>
    <div class="talla-fact"><div class="talla-fact-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M9 14 4 9l5-5"/><path d="M4 9h11a5 5 0 0 1 0 10h-3"/></svg></div><h2 class="talla-fact-title">{{trust_3_title}}</h2><p class="talla-fact-text">{{trust_3_text}}</p></div>
  </div>
</div>
<style>
.talla-hero { position: relative; width: calc(100% - 24px); max-width: 1600px; margin-inline: auto; padding: 32px 56px 40px; border-radius: {{r}}; background: {{F}}; overflow: hidden; direction: rtl; text-align: start; }
.talla-hero-stage { position: relative; display: grid; grid-template-columns: minmax(0, 1fr) 320px minmax(0, 1fr); gap: 56px; align-items: end; width: 100%; max-width: 1200px; margin-inline: auto; }
.talla-hero-word { position: absolute; top: 0; left: 0; right: 0; margin: 0; color: {{A}}; font-size: clamp(170px, 19vw, 290px); line-height: 1.05; font-weight: 700; text-align: center; white-space: nowrap; }
.talla-hero-lead { position: relative; max-width: 360px; margin: 0 0 116px; padding-top: 22px; color: #FFFFFF; font-size: 21px; line-height: 1.75; text-wrap: pretty; }
.talla-hero-lead::before { content: ""; position: absolute; top: 0; right: 0; width: 48px; height: 2px; background: {{A}}; }
.talla-hero-img { position: relative; display: block; width: 100%; margin-top: clamp(118px, 12.4vw, 184px); aspect-ratio: 3 / 4; border-radius: {{r}}; object-fit: cover; object-position: center top; box-shadow: 0 28px 60px rgba(0, 0, 0, 0.4); }
.talla-hero-btn { position: relative; justify-self: end; margin-bottom: 116px; }
.talla-facts { position: relative; display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); width: 100%; max-width: {{w}}; margin: -76px auto 0; padding: 22px 0; border: 1px solid rgba(255, 255, 255, 0.2); border-radius: {{r}}; background: rgba(0, 0, 0, 0.5); backdrop-filter: blur(16px); }
.talla-fact { display: grid; grid-template-columns: 28px minmax(0, 1fr); column-gap: 16px; row-gap: 2px; align-content: start; padding: 4px 28px; border-inline-start: 1px solid rgba(255, 255, 255, 0.2); }
.talla-fact:first-child { border-inline-start: 0; }
.talla-fact-icon { grid-row: span 2; width: 28px; height: 28px; margin-top: 4px; color: {{A}}; }
.talla-fact-icon .bde-f-svg-icon2 { width: 100%; height: 100%; }
.talla-fact-title { margin: 0; color: #FFFFFF; font-size: 24px; line-height: 1.4; font-weight: 700; }
.talla-fact-text { margin: 0; color: #FFFFFF; opacity: 0.88; font-size: 15px; line-height: 1.7; }
{{tablet}} {
.talla-hero { padding-inline: 28px; }
.talla-hero-stage { grid-template-columns: minmax(0, 1fr) 260px minmax(0, 1fr); gap: 28px; }
.talla-hero-lead { font-size: 18px; }
.talla-fact { padding-inline: 18px; }
}
{{phone}} {
.talla-hero { width: calc(100% - 16px); padding: 14px 18px 18px; border-radius: 16px; }
.talla-hero-stage { grid-template-columns: minmax(0, 1fr) 148px; grid-template-rows: 1fr auto; gap: 16px 18px; }
.talla-hero-word { font-size: 34vw; }
.talla-hero-lead { grid-column: 1; grid-row: 1; margin: 0; padding-top: 14px; font-size: 16px; line-height: 1.7; }
.talla-hero-img { grid-column: 2; grid-row: 1 / 3; margin-top: 23vw; border-radius: 14px; box-shadow: 0 14px 30px rgba(0, 0, 0, 0.4); }
.talla-hero-btn { grid-column: 1; grid-row: 2; justify-self: stretch; margin: 0; }
.talla-facts { grid-template-columns: minmax(0, 1fr); gap: 10px; margin-top: 18px; padding: 14px 0; border-radius: 14px; }
.talla-fact { grid-template-columns: 22px minmax(0, 1fr); column-gap: 12px; row-gap: 0; padding: 0 16px; border-inline-start: 0; }
.talla-fact-icon { width: 22px; height: 22px; }
.talla-fact-title { font-size: 20px; line-height: 1.35; }
.talla-fact-text { font-size: 14px; line-height: 1.55; }
}
</style>
HTML],
        ['{{P}}', 88, 88, 52, 52, false, <<<'HTML'
<div class="talla-block talla-cats">
  <div class="talla-cats-head">
    <h2 class="talla-h2 talla-cats-title">{{cats_title}}</h2>
    <p class="talla-cats-lead">{{cats_lead}}</p>
  </div>
  <div class="talla-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="6" bd-orderby="name" bd-loop-name="Talla category tile">
    <a class="talla-cat" bd-href="term_permalink">
      <img class="talla-cat-img" bd-src="woocommerce_category_image" bd-alt="term_name">
      <h3 class="talla-cat-name" bd-bind="term_name"></h3>
    </a>
  </div>
</div>
<style>
.talla-cats { gap: 40px; }
.talla-cats-head { display: flex; flex-direction: column; align-items: center; gap: 6px; text-align: center; }
.talla-cats-title { position: relative; }
.talla-cats-title::before { content: ""; position: absolute; top: 50%; right: calc(100% + 20px); width: 56px; height: 1px; background: {{B}}; }
.talla-cats-title::after { content: ""; position: absolute; top: 50%; left: calc(100% + 20px); width: 56px; height: 1px; background: {{B}}; }
.talla-cats-lead { max-width: 520px; margin: 0; color: {{T}}; opacity: 0.8; font-size: 17px; line-height: 1.8; text-wrap: balance; }
.talla-cat-grid { display: flex; flex-wrap: wrap; justify-content: center; gap: 24px; width: 100%; }
.talla-cat { position: relative; display: flex; align-items: flex-end; flex: 0 0 calc(33.333% - 16px); max-width: 300px; min-width: 0; aspect-ratio: 1 / 1; padding: 12px; border-radius: {{r}}; overflow: hidden; background: {{S}}; text-decoration: none; }
.talla-cat-grid:has(> :nth-child(4)) .talla-cat { flex-basis: calc(25% - 18px); }
.talla-cat-grid:has(> :nth-child(5)) .talla-cat { flex-basis: calc(33.333% - 16px); }
.talla-cat-img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: center 22%; }
.talla-cat-name { position: relative; z-index: 1; display: flex; align-items: center; justify-content: space-between; gap: 10px; width: 100%; min-height: 52px; margin: 0; padding: 6px 20px 6px 8px; border-radius: 26px; background: {{P}}; color: {{T}}; font-size: 23px; line-height: 1.25; font-weight: 700; overflow-wrap: anywhere; }
.talla-cat-name::after { content: ""; flex-shrink: 0; width: 38px; height: 38px; border-radius: 50%; background: {{F}}; transition: background 0.2s; }
.talla-cat-name::before { content: ""; position: absolute; z-index: 1; top: 50%; left: 24px; width: 9px; height: 9px; margin-top: -4.5px; border-left: 1.6px solid #FFFFFF; border-bottom: 1.6px solid #FFFFFF; transform: rotate(45deg); }
.talla-cat:hover .talla-cat-name::after { background: {{B}}; }
.talla-cat{{nophoto}} { aspect-ratio: auto; padding: 8px; background: {{A}}; }
{{phone}} {
.talla-cats { gap: 26px; }
.talla-cats-title::before { width: 28px; right: calc(100% + 12px); }
.talla-cats-title::after { width: 28px; left: calc(100% + 12px); }
.talla-cats-lead { font-size: 16px; }
.talla-cat-grid { gap: 12px; }
.talla-cat { flex: 0 0 calc(50% - 6px); max-width: 260px; padding: 8px; border-radius: 16px; }
.talla-cat-grid:has(> :nth-child(4)) .talla-cat { flex-basis: calc(50% - 6px); }
.talla-cat-grid:has(> :nth-child(5)) .talla-cat { flex-basis: calc(50% - 6px); }
.talla-cat-name { min-height: 44px; padding: 4px 14px 4px 5px; border-radius: 22px; font-size: 19px; }
.talla-cat-name::after { width: 32px; height: 32px; }
.talla-cat-name::before { left: 18px; width: 8px; height: 8px; margin-top: -4px; }
}
</style>
HTML],
        ['{{P}}', 0, 0, 0, 0, true, <<<'HTML'
<div class="talla-story">
  <div class="talla-story-text">
    <h2 class="talla-story-title">{{story_title}}</h2>
    <p class="talla-story-lead">{{story_text}}</p>
    <ul class="talla-chips"><li class="talla-chip">{{story_chip_1}}</li><li class="talla-chip">{{story_chip_2}}</li><li class="talla-chip">{{story_chip_3}}</li></ul>
    <a class="talla-btn-light talla-story-btn" href="/shop/">{{story_button}}</a>
  </div>
  <img class="talla-story-img" src="{{img}}" alt="">
</div>
<style>
.talla-story { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); width: calc(100% - 24px); max-width: 1600px; margin-inline: auto; border-radius: {{r}}; overflow: hidden; background: {{F}}; direction: rtl; text-align: start; }
.talla-story-img { display: block; order: -1; width: 100%; height: 0; min-height: max(100%, 560px); object-fit: cover; object-position: center 32%; }
.talla-story-text { display: flex; flex-direction: column; align-items: flex-start; justify-content: center; gap: 26px; min-width: 0; max-width: 640px; padding: 72px 64px; }
.talla-story-title { margin: 0; color: #FFFFFF; font-size: 58px; line-height: 1.36; font-weight: 700; text-wrap: balance; }
.talla-story-lead { margin: 0; color: #FFFFFF; opacity: 0.86; font-size: 17px; line-height: 1.9; text-wrap: pretty; }
.talla-chips { display: flex; flex-wrap: wrap; gap: 10px; margin: 0; padding: 0; list-style: none; }
.talla-chip { padding: 8px 20px; border: 1px solid rgba(255, 255, 255, 0.36); border-radius: 99px; color: #FFFFFF; font-size: 15px; line-height: 1.6; }
.talla-story-btn { margin-top: 6px; }
{{phone}} {
.talla-story { grid-template-columns: minmax(0, 1fr); width: calc(100% - 16px); border-radius: 16px; }
.talla-story-img { height: auto; min-height: 0; aspect-ratio: 4 / 3; }
.talla-story-text { gap: 18px; padding: 28px 20px 30px; }
.talla-story-title { font-size: 38px; }
.talla-story-lead { font-size: 16px; }
.talla-chip { padding: 6px 16px; font-size: 14px; }
}
</style>
HTML],
        ['{{P}}', 88, 88, 52, 52, false, '@featured'],
        ['{{S}}', 80, 80, 48, 48, false, '@sale'],
    ],
    'css' => <<<'CSS'
.talla-header { border-bottom: 0; }
.talla-header-row { max-width: 1240px; }
.talla-brand-name { font-size: 38px; line-height: 1.15; }
.talla-block { gap: 36px; }
.talla-head { align-items: center; }
.talla-more { padding: 10px 26px; border: 1px solid {{T}}; border-radius: 99px; text-decoration: none; transition: background 0.2s, color 0.2s; }
.talla-more:hover { border-color: {{B}}; background: {{B}}; color: #FFFFFF; }
.talla-btn { border-radius: 99px; }
.talla-btn-light { border-radius: 99px; }
{{grid}} { --bde-woo-products-list-gap: 40px 24px; --bde-button-border-radius: 99px; }
{{card}} .woocommerce-loop-product__title { margin-top: 16px; font-size: 24px; line-height: 1.35; font-weight: 700; }
{{card}} .price { font-size: 21px; line-height: 1.3; }
{{card}} .price del { font-size: 17px; }
{{card}} .button { border-radius: 99px; }
{{card}} .onsale { top: 12px; right: 12px; padding: 4px 14px; border-radius: 99px; }
.talla-pdp-title { font-size: 46px; line-height: 1.36; }
.talla-titlebar-title { font-size: 52px; }
.talla-footer-name { font-size: 46px; }
{{phone}} {
.talla-header-row { padding-block: 10px; }
.talla-brand-name { font-size: 30px; }
.talla-block { gap: 22px; }
.talla-more { padding: 9px 18px; }
{{grid}} { --bde-woo-products-list-gap: 28px 12px; }
{{card}} .bde-woo-product-image { border-radius: 14px; }
{{card}} .woocommerce-loop-product__title { margin-top: 12px; font-size: 20px; }
{{card}} .price { font-size: 18px; }
{{card}} .price del { font-size: 15px; }
{{card}} .onsale { top: 8px; right: 8px; padding: 2px 11px; }
.talla-pdp-title { font-size: 34px; }
.talla-titlebar-title { font-size: 38px; }
.talla-footer-name { font-size: 36px; }
}
CSS,
];
