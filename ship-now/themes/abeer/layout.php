<?php
/**
 * عبير Abeer. The home page and options; tools/layout-kit.php builds the rest.
 */
$kit = [
    'prefix' => 'abeer', 'title' => 'Abeer', 'width' => 1232, 'radius' => 20, 'background' => '#F7F2EC',
    'card_ratio' => '1 / 1', 'gallery_ratio' => '1 / 1', 'card_button' => 'outline',
    'heading' => [32, 24, 700],
    'photos' => ['hero', 'hero_small', 'story'],
    'rows' => [['featured', 4, [4, 4, 2]], ['sale', 4, [4, 4, 2]]],
    'home' => [
        ['{{P}}', 80, 80, 20, 28, false, <<<'HTML'
<div class="abeer-hero">
  <div class="abeer-hero-text">
    <p class="abeer-kick">{{hero_kick}}</p>
    <h1 class="abeer-hero-title">{{hero_title}} <span class="abeer-hero-mark">{{hero_mark}}</span></h1>
    <p class="abeer-hero-lead">{{hero_lead}}</p>
    <a class="abeer-btn" href="/shop/">{{hero_button}}</a>
  </div>
  <div class="abeer-hero-media">
    <div class="abeer-hero-circle"></div>
    <img class="abeer-hero-img" src="{{img}}" alt="">
    <img class="abeer-hero-small" src="{{img}}" alt="">
  </div>
</div>
<style>
.abeer-hero { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); align-items: center; gap: 56px; width: 100%; direction: rtl; text-align: start; }
.abeer-hero-text { display: flex; flex-direction: column; align-items: flex-start; min-width: 0; }
.abeer-kick { margin: 0 0 8px; color: {{B}}; font-size: 14px; line-height: 1.5; font-weight: 700; }
.abeer-hero-title { margin: 0; color: {{T}}; font-size: 57px; line-height: 1.6; font-weight: 700; text-wrap: balance; }
.abeer-hero-mark { color: {{B}}; }
.abeer-hero-lead { margin: 20px 0 32px; max-width: 480px; color: {{T}}; opacity: 0.8; font-size: 18px; line-height: 1.7; }
.abeer-hero-media { display: grid; grid-template-columns: repeat(12, minmax(0, 1fr)); grid-template-rows: repeat(12, minmax(0, 1fr)); width: 100%; aspect-ratio: 1 / 1; }
.abeer-hero-circle { grid-area: 1 / 1 / 11 / 11; border-radius: 50%; background: {{A}}; }
.abeer-hero-img { grid-area: 2 / 2 / 11 / 9; display: block; width: 100%; height: 100%; min-height: 0; object-fit: cover; object-position: center 80%; border-radius: {{r}}; background: {{S}}; box-shadow: 0 18px 40px rgba(0, 0, 0, 0.16); }
.abeer-hero-small { grid-area: 7 / 8 / 13 / 13; display: block; width: 100%; height: 100%; min-height: 0; object-fit: cover; object-position: center; border-radius: {{r}}; background: {{S}}; box-shadow: 0 18px 40px rgba(0, 0, 0, 0.16); }
{{tablet}} {
.abeer-hero { gap: 32px; }
.abeer-hero-title { font-size: 40px; }
}
{{phone}} {
.abeer-hero { grid-template-columns: minmax(0, 1fr); gap: 24px; }
.abeer-kick { margin: 0 0 4px; }
.abeer-hero-title { font-size: 34px; line-height: 1.45; }
.abeer-hero-lead { margin: 8px 0 20px; font-size: 16px; }
.abeer-hero-media { aspect-ratio: 4 / 3; }
.abeer-hero-circle { grid-area: 1 / 2 / 12 / 11; height: 100%; aspect-ratio: 1 / 1; justify-self: center; }
.abeer-hero-img { grid-area: 2 / 3 / 12 / 9; }
.abeer-hero-small { grid-area: 6 / 8 / 13 / 12; }
}
</style>
HTML],
        ['{{F}}', 18, 18, 14, 14, false, <<<'HTML'
<div class="abeer-notes">
  <span class="abeer-note">{{note_1}}</span><span class="abeer-note-dot">•</span>
  <span class="abeer-note">{{note_2}}</span><span class="abeer-note-dot">•</span>
  <span class="abeer-note">{{note_3}}</span><span class="abeer-note-dot">•</span>
  <span class="abeer-note">{{note_4}}</span><span class="abeer-note-dot">•</span>
  <span class="abeer-note">{{note_5}}</span><span class="abeer-note-dot">•</span>
  <span class="abeer-note">{{note_6}}</span>
</div>
<style>
.abeer-notes { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 4px 24px; width: 100%; direction: rtl; text-align: center; }
.abeer-note { color: #FFFFFF; font-size: 18px; line-height: 1.6; font-weight: 700; white-space: nowrap; }
.abeer-note-dot { color: #FFFFFF; opacity: 0.6; font-size: 14px; line-height: 1.6; }
{{phone}} {
.abeer-notes { gap: 4px 16px; }
.abeer-note { font-size: 15px; }
.abeer-note-dot { display: none; }
}
</style>
HTML],
        ['{{P}}', 80, 80, 44, 44, false, <<<'HTML'
<div class="abeer-block">
  <div class="abeer-head">
    <div class="abeer-heading"><p class="abeer-kick">{{cats_kick}}</p><h2 class="abeer-h2">{{cats_title}}</h2></div>
    <a class="abeer-more" href="/shop/">{{see_all}}</a>
  </div>
  <div class="abeer-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="6" bd-orderby="name" bd-loop-name="Abeer category tile">
    <a class="abeer-cat" bd-href="term_permalink">
      <img class="abeer-cat-img" bd-src="woocommerce_category_image" bd-alt="term_name">
      <h3 class="abeer-cat-name" bd-bind="term_name"></h3>
    </a>
  </div>
</div>
<style>
.abeer-heading { min-width: 0; }
.abeer-cat-grid { display: flex; flex-wrap: wrap; gap: 20px; width: 100%; }
.abeer-cat { display: flex; flex-direction: column; flex: 1 1 150px; gap: 12px; min-width: 0; text-decoration: none; }
.abeer-cat-img { display: block; width: 100%; height: 340px; object-fit: cover; object-position: center 75%; border-radius: {{r}}; background: {{S}}; transition: opacity 0.2s ease; }
.abeer-cat:hover .abeer-cat-img { opacity: 0.88; }
.abeer-cat-grid:has(.abeer-cat:nth-child(5)) .abeer-cat-img { height: 278px; }
.abeer-cat-name { margin: 0; color: {{T}}; font-size: 18px; line-height: 1.5; font-weight: 700; text-align: center; overflow-wrap: anywhere; text-wrap: balance; }
.abeer-cat:hover .abeer-cat-name { color: {{B}}; }
.abeer-cat{{nophoto}} { justify-content: center; min-height: 180px; padding: 24px; border-radius: {{r}}; background: {{A}}; }
.abeer-cat{{nophoto}} .abeer-cat-img { display: none; }
.abeer-cat{{nophoto}} .abeer-cat-name { font-size: 24px; }
.abeer-cat{{nophoto}}:hover .abeer-cat-name { color: {{T}}; text-decoration: underline; text-underline-offset: 8px; }
{{tablet}} {
.abeer-cat-img { height: 240px; }
.abeer-cat-grid:has(.abeer-cat:nth-child(5)) .abeer-cat { flex-basis: 30%; }
.abeer-cat-grid:has(.abeer-cat:nth-child(5)) .abeer-cat-img { height: 240px; }
}
{{phone}} {
.abeer-cat-grid { gap: 16px 14px; }
.abeer-cat { flex: 1 1 42%; gap: 8px; }
.abeer-cat-img { height: 204px; }
.abeer-cat-grid:has(.abeer-cat:nth-child(5)) .abeer-cat { flex-basis: 42%; }
.abeer-cat-grid:has(.abeer-cat:nth-child(5)) .abeer-cat-img { height: 204px; }
.abeer-cat-name { font-size: 16px; }
.abeer-cat{{nophoto}} { min-height: 132px; padding: 16px; }
.abeer-cat{{nophoto}} .abeer-cat-name { font-size: 20px; }
}
</style>
HTML],
        ['{{P}}', 80, 80, 0, 44, false, <<<'HTML'
<div class="abeer-block">
  <div class="abeer-head">
    <div class="abeer-heading"><p class="abeer-kick">{{featured_kick}}</p><h2 class="abeer-h2">{{featured_title}}</h2></div>
    <a class="abeer-more" href="/shop/">{{see_all}}</a>
  </div>
  <div bd-woo="products" class="abeer-products"></div>
</div>
HTML],
        ['{{F}}', 80, 80, 44, 44, false, <<<'HTML'
<div class="abeer-story">
  <div class="abeer-story-text">
    <p class="abeer-story-kick">{{story_kick}}</p>
    <h2 class="abeer-story-title">{{story_title}}</h2>
    <p class="abeer-story-lead">{{story_text}}</p>
    <a class="abeer-story-btn" href="/shop/">{{story_button}}</a>
  </div>
  <img class="abeer-story-img" src="{{img}}" alt="">
</div>
<style>
.abeer-story { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); align-items: center; gap: 56px; width: 100%; direction: rtl; text-align: start; }
.abeer-story-text { display: flex; flex-direction: column; align-items: flex-start; min-width: 0; }
.abeer-story-kick { margin: 0 0 8px; color: #FFFFFF; opacity: 0.85; font-size: 14px; line-height: 1.5; font-weight: 700; }
.abeer-story-title { margin: 0; color: #FFFFFF; font-size: 32px; line-height: 1.6; font-weight: 700; text-wrap: balance; }
.abeer-story-lead { margin: 16px 0 28px; max-width: 460px; color: #FFFFFF; opacity: 0.85; font-size: 18px; line-height: 1.7; }
.abeer-story-btn { display: inline-flex; align-items: center; justify-content: center; min-height: 50px; padding: 12px 28px; border-radius: {{r}}; background: {{A}}; color: {{T}}; font-size: 16px; line-height: 1.5; font-weight: 700; text-decoration: none; transition: background 0.2s, color 0.2s; }
.abeer-story-btn:hover { background: #FFFFFF; color: {{T}}; }
.abeer-story-img { display: block; width: 100%; aspect-ratio: 1 / 1; object-fit: cover; object-position: 35% 60%; border-radius: {{r}}; }
{{tablet}} {
.abeer-story { gap: 32px; }
}
{{phone}} {
.abeer-story { grid-template-columns: minmax(0, 1fr); gap: 24px; }
.abeer-story-title { font-size: 24px; }
.abeer-story-lead { margin: 8px 0 20px; font-size: 16px; }
.abeer-story-btn { min-height: 48px; }
.abeer-story-img { aspect-ratio: 5 / 4; }
}
</style>
HTML],
        ['{{S}}', 80, 80, 44, 44, false, <<<'HTML'
<div class="abeer-block">
  <div class="abeer-head">
    <div class="abeer-heading"><p class="abeer-kick">{{sale_kick}}</p><h2 class="abeer-h2">{{sale_title}}</h2></div>
    <a class="abeer-more" href="/shop/">{{see_all}}</a>
  </div>
  <div bd-woo="products" class="abeer-products"></div>
</div>
HTML],
        ['{{P}}', 48, 48, 32, 32, false, '@trust'],
    ],
    'footer' => <<<'HTML'
<footer class="abeer-footer">
  <div class="abeer-footer-inner">
    <div class="abeer-footer-brand"><h2 class="abeer-footer-name">اسم المتجر</h2><p class="abeer-footer-text">{{footer_line}}</p></div>
    <nav class="abeer-footer-links">
      <h3 class="abeer-footer-title">تسوّق</h3>
      <a class="abeer-footer-link" href="/shop/">كل المنتجات</a>
      <a class="abeer-footer-link" href="/cart/">السلة</a>
      <a class="abeer-footer-link" href="/checkout/">إتمام الطلب</a>
    </nav>
    <nav class="abeer-footer-links">
      <h3 class="abeer-footer-title">حسابك</h3>
      <a class="abeer-footer-link" href="/my-account/">حسابي</a>
      <a class="abeer-footer-link" href="/">الرئيسية</a>
    </nav>
  </div>
</footer>
HTML,
    'css' => <<<'CSS'
.abeer-block { gap: 32px; }
.abeer-head { align-items: flex-end; }
.abeer-h2 { line-height: 1.6; overflow-wrap: anywhere; }
.abeer-more { font-size: 14px; padding-bottom: 8px; }
.abeer-btn { min-height: 50px; padding: 12px 28px; }
.abeer-page { padding: 28px 20px 80px; }
{{card}} .bde-woo-product-image { border-radius: 4px; }
{{card}} .onsale { border-radius: 4px; }
{{card}} .woocommerce-loop-product__title { font-size: 20px; line-height: 1.5; font-weight: 400; }
{{card}} .price { font-size: 24px; line-height: 1.4; }
{{card}} .price del { font-size: 16px; }
{{card}} .button { padding: 13px 12px; border-radius: 4px; }
.abeer-footer-inner { display: grid; grid-template-columns: minmax(0, 2fr) minmax(0, 1fr) minmax(0, 1fr); align-items: start; gap: 32px 56px; padding: 64px 20px; }
.abeer-footer-brand { max-width: 380px; }
.abeer-footer-name { font-size: 24px; }
.abeer-footer-links { display: flex; flex-direction: column; flex-wrap: nowrap; align-items: flex-start; gap: 4px; }
.abeer-footer-title { margin: 0 0 8px; color: #FFFFFF; font-size: 20px; line-height: 1.5; font-weight: 700; }
{{phone}} {
.abeer-block { gap: 24px; }
.abeer-btn { min-height: 48px; }
.abeer-page { padding: 18px 20px 48px; }
{{card}} .woocommerce-loop-product__title { font-size: 16px; }
{{card}} .price { font-size: 17px; }
{{card}} .price del { font-size: 13px; }
{{card}} .button { padding: 10px 8px; }
.abeer-footer-inner { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 28px 20px; padding: 44px 20px; }
.abeer-footer-brand { grid-column: 1 / 3; }
.abeer-footer-title { font-size: 18px; }
}
CSS,
];
