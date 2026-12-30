<?php
/**
 * خطوة Khotwa. The home page and options; tools/layout-kit.php builds the rest.
 */
$kit = [
    'prefix' => 'khotwa', 'title' => 'Khotwa', 'width' => 1240, 'radius' => 6,
    'card_ratio' => '1 / 1', 'gallery_ratio' => '1 / 1', 'card_button' => 'outline',
    'heading' => [36, 26, 800],
    'photos' => ['hero', 'guide'],
    'rows' => [['featured', 4, [4, 3, 2]], ['sale', 6, [3, 3, 2]]],
    'home' => [
        ['{{A}}', 10, 10, 8, 8, false, '@strip'],
        ['{{F}}', 0, 0, 0, 0, true, <<<'HTML'
<div class="khotwa-hero">
  <img class="khotwa-hero-img" src="{{img}}" alt="">
  <div class="khotwa-hero-shade"></div>
  <div class="khotwa-hero-inner">
    <h1 class="khotwa-hero-title">{{hero_title}}</h1>
    <div class="khotwa-hero-row">
      <p class="khotwa-hero-lead">{{hero_lead}}</p>
      <a class="khotwa-btn-light" href="/shop/">{{hero_button}}</a>
    </div>
  </div>
</div>
<style>
.khotwa-hero { position: relative; display: flex; align-items: flex-end; width: 100%; min-height: min(760px, 82vh); overflow: hidden; direction: rtl; text-align: start; }
.khotwa-hero-img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: center 88%; }
.khotwa-hero-shade { position: absolute; inset: 0; background: linear-gradient(to top, rgba(0, 0, 0, 0.78) 0%, rgba(0, 0, 0, 0.55) 26%, rgba(0, 0, 0, 0) 52%); }
.khotwa-hero-inner { position: relative; display: flex; flex-direction: column; gap: 28px; width: 100%; max-width: {{w}}; margin-inline: auto; padding: 0 24px 40px; }
.khotwa-hero-title { margin: 0; color: #FFFFFF; font-size: clamp(56px, 6.5vw, 96px); line-height: 1.45; font-weight: 800; text-wrap: balance; }
.khotwa-hero-row { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px 40px; }
.khotwa-hero-lead { margin: 0; max-width: 640px; text-wrap: balance; color: #FFFFFF; opacity: 0.88; font-size: 19px; line-height: 1.8; }
{{phone}} {
.khotwa-hero { flex-direction: column; align-items: stretch; min-height: 0; }
.khotwa-hero-img { position: relative; inset: auto; height: auto; aspect-ratio: 4 / 3; object-position: 64% 70%; }
.khotwa-hero-shade { display: none; }
.khotwa-hero-inner { gap: 18px; padding: 18px 16px 28px; }
.khotwa-hero-title { font-size: 42px; line-height: 1.35; }
.khotwa-hero-row { gap: 16px; }
.khotwa-hero-lead { font-size: 16px; }
}
</style>
HTML],
        ['{{P}}', 64, 64, 36, 36, false, <<<'HTML'
<div class="khotwa-block">
  <h2 class="khotwa-h2">{{cats_title}}</h2>
  <div class="khotwa-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="6" bd-orderby="name" bd-loop-name="Khotwa category tile">
    <a class="khotwa-cat" bd-href="term_permalink">
      <img class="khotwa-cat-img" bd-src="woocommerce_category_image" bd-alt="term_name">
      <h3 class="khotwa-cat-name" bd-bind="term_name"></h3>
    </a>
  </div>
</div>
<style>
.khotwa-cat-grid { display: flex; flex-wrap: wrap; gap: 16px; width: 100%; }
.khotwa-cat { position: relative; display: flex; align-items: flex-end; flex: 1 1 270px; min-width: 0; height: 460px; padding: 22px 24px; border-radius: {{r}}; overflow: hidden; background: {{F}}; text-decoration: none; }
.khotwa-cat::after { content: ""; position: absolute; inset: 45% 0 0 0; background: linear-gradient(to top, rgba(0, 0, 0, 0.76), rgba(0, 0, 0, 0)); }
.khotwa-cat-img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease; }
.khotwa-cat:hover .khotwa-cat-img { transform: scale(1.04); }
.khotwa-cat-name { position: relative; z-index: 1; margin: 0; min-width: 0; color: #FFFFFF; font-size: 28px; line-height: 1.45; font-weight: 800; overflow-wrap: anywhere; text-wrap: balance; }
.khotwa-cat:hover .khotwa-cat-name { text-decoration: underline; text-decoration-thickness: 2px; text-underline-offset: 8px; }
.khotwa-cat{{nophoto}} { height: 240px; }
{{phone}} {
.khotwa-cat-grid { gap: 10px; }
.khotwa-cat { flex: 1 1 42%; height: 210px; padding: 14px; }
.khotwa-cat-name { font-size: 19px; }
.khotwa-cat{{nophoto}} { height: 130px; }
}
</style>
HTML],
        ['{{P}}', 0, 72, 0, 40, false, '@featured'],
        ['{{S}}', 72, 72, 40, 40, false, <<<'HTML'
<div class="khotwa-guide">
  <img class="khotwa-guide-img" src="{{img}}" alt="">
  <div class="khotwa-guide-text">
    <h2 class="khotwa-h2">{{guide_title}}</h2>
    <ol class="khotwa-steps">
      <li class="khotwa-step"><span class="khotwa-step-num">1</span><p class="khotwa-step-text">{{guide_1}}</p></li>
      <li class="khotwa-step"><span class="khotwa-step-num">2</span><p class="khotwa-step-text">{{guide_2}}</p></li>
      <li class="khotwa-step"><span class="khotwa-step-num">3</span><p class="khotwa-step-text">{{guide_3}}</p></li>
    </ol>
    <a class="khotwa-btn" href="/shop/">{{guide_button}}</a>
  </div>
</div>
<style>
.khotwa-guide { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 64px; align-items: center; width: 100%; direction: rtl; text-align: start; }
.khotwa-guide-img { display: block; width: 100%; aspect-ratio: 1 / 1; object-fit: cover; border-radius: {{r}}; }
.khotwa-guide-text { display: flex; flex-direction: column; align-items: flex-start; gap: 28px; }
.khotwa-steps { display: flex; flex-direction: column; width: 100%; margin: 0; padding: 0; list-style: none; }
.khotwa-step { display: grid; grid-template-columns: 56px minmax(0, 1fr); align-items: baseline; padding-block: 18px; border-top: 1px solid rgba(0, 0, 0, 0.14); }
.khotwa-step-num { color: {{B}}; font-size: 34px; line-height: 1.2; font-weight: 800; }
.khotwa-step-text { margin: 0; color: {{T}}; font-size: 18px; line-height: 1.8; }
{{phone}} {
.khotwa-guide { grid-template-columns: minmax(0, 1fr); gap: 22px; }
.khotwa-guide-img { aspect-ratio: 5 / 4; object-position: center 80%; }
.khotwa-guide-text { gap: 16px; }
.khotwa-step { grid-template-columns: 40px minmax(0, 1fr); padding-block: 12px; }
.khotwa-step-num { font-size: 26px; }
.khotwa-step-text { font-size: 16px; }
}
</style>
HTML],
        ['{{P}}', 64, 64, 40, 40, false, '@sale'],
        ['{{A}}', 36, 36, 28, 28, false, '@trust'],
    ],
];
