<?php
/**
 * «مسا» layout step. Runs on the demo's library subsite through WP-CLI
 * (`eval`) after tools/demo-data.php, with `$demo` set by build-demo.js
 * (its `text` keys are listed in theme.json). Photo ids come from the
 * glowply_demo_build option the data step saved.
 *
 * Ported from the 2026-11-23 skill-combo test (combo C, design limits
 * lifted), brought back inside the palette contract: every colour is one of
 * the five palette roles, #FFFFFF on Footer/Button fills, or black/white
 * with transparency. The dark "evening" band is the Footer colour.
 *
 * Builds the empty-state block, the home page (7 root Sections, 1200px wide),
 * header, footer, single product and shop templates, and turns cart /
 * checkout / my-account into builder pages. Every class carries the
 * subsite's css_prefix ("masaa", from the site title "Masaa").
 *
 * Fonts: headings are the heading font (Aref Ruqaa on this demo). Small
 * headings (product, tip and trust titles) use var(--bde-body-font-family),
 * Breakdance's own variable for the body font, so they stay readable and a
 * merchant's font switch still reaches them. That is the one place this
 * theme writes font-family, and it is on purpose.
 */

$out = [];
$run = function ($name, $input) use (&$out) {
    $r = wp_get_ability($name)->execute($input);
    if (is_wp_error($r)) {
        $out['error'] = [$name, $r->get_error_message(), $r->get_error_data()];
        echo wp_json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
    return $r;
};
$build = get_option('glowply_demo_build');
foreach (['hero', 'care'] as $role) {
    if (empty($build['photos'][$role])) {
        echo wp_json_encode(['error' => "Run tools/demo-data.php first: no $role photo id saved."]);
        return;
    }
}
$text = [];
foreach ($demo['text'] as $k => $v) {
    $text['{{' . $k . '}}'] = esc_html($v);
}
$fill = function ($html) use ($text) { return strtr($html, $text); };
$px = function ($n) { return ['number' => $n, 'unit' => 'px', 'style' => $n . 'px']; };
$section = function ($bg, $pad, $phonePad) use ($px) {
    return ['op' => 'insert', 'payload' => ['element_type' => 'EssentialElements\\Section', 'properties' => ['design' => [
        'background' => ['color' => $bg],
        'size' => ['width' => ['breakpoint_base' => 'custom'], 'container_width' => ['breakpoint_base' => $px(1200)]],
        'spacing' => ['padding' => [
            'breakpoint_base' => ['top' => $px($pad[0]), 'bottom' => $px($pad[1])],
            'breakpoint_phone_landscape' => ['top' => $px($phonePad[0]), 'bottom' => $px($phonePad[1])],
        ]],
    ]]]];
};
$find = function ($node, $type, &$acc) use (&$find) {
    if (($node['data']['type'] ?? '') === $type) { $acc[] = $node['id']; }
    foreach ($node['children'] ?? [] as $c) { $find($c, $type, $acc); }
};
$byClass = function ($pid, $className) use ($run) {
    $sel = $run('breakdance/get-css-selectors', ['names' => [$className]]);
    $sid = $sel['selectors'][0]['id'] ?? null;
    $tree = $run('breakdance/get-post-tree', ['post_id' => $pid]);
    $walk = function ($n) use (&$walk, $sid) {
        if ($sid && in_array($sid, $n['data']['properties']['meta']['classes'] ?? [], true)) { return $n['id']; }
        foreach ($n['children'] ?? [] as $c) { $f = $walk($c); if ($f) { return $f; } }
        return null;
    };
    return $walk($tree['root']);
};
$warnings = [];
$html = function ($pid, $markup, $parent = null) use ($run, $fill, &$warnings) {
    $input = ['post_id' => $pid, 'html' => $fill($markup)];
    if ($parent) { $input['parent_id'] = $parent; }
    $r = $run('breakdance/html-to-page', $input);
    if (!empty($r['warnings'])) { $warnings[] = [$pid, $r['warnings']]; }
    return $r;
};
$token = "[breakdance_dynamic field='site_title']";
$siteTitle = ['content' => ['content' => ['text' => $token, 'text_dynamic_meta' => ['field' => 'site_title', 'shortcode' => $token, 'attributes' => []]]]];

// 0. 4:3 card thumbnails on this subsite, and every demo photo's sizes rebuilt to match.
update_option('woocommerce_thumbnail_cropping', 'custom');
update_option('woocommerce_thumbnail_cropping_custom_width', '4');
update_option('woocommerce_thumbnail_cropping_custom_height', '3');
update_option('woocommerce_thumbnail_image_width', 600);
$thumb = wc_get_image_size('woocommerce_thumbnail');
add_image_size('woocommerce_thumbnail', $thumb['width'], $thumb['height'], $thumb['crop']);
require_once ABSPATH . 'wp-admin/includes/image.php';
foreach (array_unique(array_map('intval', $build['photos'])) as $aid) {
    $file = get_attached_file($aid);
    if ($file && file_exists($file)) {
        wp_update_attachment_metadata($aid, wp_generate_attachment_metadata($aid, $file));
    }
}
$out['thumbnail'] = $thumb;

// 1. Empty state for product rows (tools/empty-states.php rebuilds it with visitor and owner parts).
$blk = $run('breakdance/create-reusable-global-block', ['title' => 'Masaa — صف منتجات فاضي', 'preview' => ['width' => 900]]);
$blockId = (int) $blk['post_id'];
$html($blockId, <<<'HTML'
<p class="masaa-empty">{{empty_state}}</p>
<style>
.masaa-empty { margin: 0; padding: 24px; width: 100%; text-align: center; direction: rtl; color: var(--bde-palette-text); opacity: 0.7; font-size: 15px; line-height: 1.8; }
</style>
HTML);
$out['empty_block'] = $blockId;

// 2. Home page and its root Sections: strip, hero, rooms, featured (Surface), care (the Footer-colour evening band), sale (Surface), trust.
$page = $run('breakdance/create-post', ['title' => 'الرئيسية', 'status' => 'publish', 'post_type' => 'page']);
$pid = (int) $page['post_id'];
$out['home'] = $pid;
$s = $run('breakdance/edit-post', ['post_id' => $pid, 'operations' => [
    $section('var(--bde-palette-surface)', [8, 8], [8, 8]),
    $section('var(--bde-background-color)', [16, 0], [12, 0]),
    $section('var(--bde-background-color)', [96, 96], [64, 64]),
    $section('var(--bde-palette-surface)', [96, 96], [64, 64]),
    $section('var(--bde-palette-footer)', [96, 96], [64, 64]),
    $section('var(--bde-palette-surface)', [96, 96], [64, 64]),
    $section('var(--bde-background-color)', [80, 80], [40, 40]),
]]);
$ids = array_column($s['results'], 'element_id');
$out['sections'] = $ids;

$sections = [
<<<'HTML'
<div class="masaa-strip"><p class="masaa-strip-text">{{strip}}</p></div>
<style>
.masaa-strip { width: 100%; direction: rtl; text-align: center; }
.masaa-strip-text { margin: 0; color: var(--bde-palette-text); opacity: 0.8; font-size: 14px; line-height: 1.7; }
@media (max-width: 767px) {
.masaa-strip-text { font-size: 13px; }
}
</style>
HTML,
// Hero: the photo fills a first-screen panel; the headline, lead and button sit on its quiet upper-left side over a soft white wash.
// It "lights up" once on load (photo from dim to normal, headline written in from the right); reduced motion shows the final state.
<<<'HTML'
<div class="masaa-hero">
  <div class="masaa-hero-media"><img class="masaa-hero-img" src="https://glowplylibrary.com/wp-includes/images/media/default.svg" alt=""></div>
  <div class="masaa-hero-wash"></div>
  <div class="masaa-hero-txt">
    <h1 class="masaa-hero-title">{{hero_title}}</h1>
    <div class="masaa-hero-side">
      <p class="masaa-hero-lead">{{hero_lead}}</p>
      <a class="masaa-btn" href="/shop/">{{hero_button}}</a>
    </div>
  </div>
</div>
<style>
.masaa-hero { position: relative; width: 100%; height: clamp(560px, calc(100svh - 140px), 820px); border-radius: 16px; overflow: hidden; background: var(--bde-palette-surface); direction: rtl; text-align: start; }
.masaa-hero-media { position: absolute; top: 0; right: 0; bottom: 0; left: 0; }
.masaa-hero-img { display: block; width: 100%; height: 100%; object-fit: cover; object-position: 50% 70%; animation: masaa-light-up 1.1s cubic-bezier(0.16, 1, 0.3, 1) both; }
.masaa-hero-wash { position: absolute; top: 0; right: 0; bottom: 0; left: 0; background: linear-gradient(to left, rgba(255, 255, 255, 0) 40%, rgba(255, 255, 255, 0.72) 100%); pointer-events: none; }
.masaa-hero-txt { position: absolute; z-index: 1; top: clamp(48px, 9vh, 96px); left: clamp(32px, 5vw, 72px); width: min(440px, 38%); display: flex; flex-direction: column; gap: 20px; }
.masaa-hero-title { margin: 0; color: var(--bde-palette-text); font-size: clamp(64px, 6.6vw, 96px); line-height: 1.3; font-weight: 700; text-wrap: balance; animation: masaa-write-in 0.9s cubic-bezier(0.45, 0.05, 0.25, 1) 0.2s both; }
.masaa-hero-side { display: flex; flex-direction: column; align-items: flex-start; gap: 24px; animation: masaa-settle 0.6s cubic-bezier(0.25, 1, 0.5, 1) 0.7s both; }
.masaa-hero-lead { margin: 0; max-width: 36ch; color: var(--bde-palette-text); font-size: 18px; line-height: 1.75; }
.masaa-btn { display: inline-flex; align-items: center; justify-content: center; min-height: 48px; padding: 0 28px; border-radius: 8px; background: var(--bde-palette-button); color: #FFFFFF; font-size: 15px; line-height: 1.5; font-weight: 500; text-decoration: none; transition: background-color 0.15s ease; }
.masaa-btn:hover { background: var(--bde-palette-footer); color: #FFFFFF; }
@keyframes masaa-light-up { from { filter: brightness(0.52) saturate(0.75) sepia(0.25); } to { filter: none; } }
@keyframes masaa-write-in { from { clip-path: inset(0 0 0 100%); } to { clip-path: inset(0 0 0 0); } }
@keyframes masaa-settle { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }
@media (prefers-reduced-motion: reduce) {
.masaa-hero-img { animation: none; }
.masaa-hero-title { animation: none; }
.masaa-hero-side { animation: none; }
}
@media (max-width: 1023px) {
.masaa-hero-txt { width: min(440px, 48%); }
.masaa-hero-title { font-size: 60px; }
}
@media (max-width: 767px) {
.masaa-hero { height: auto; overflow: visible; border-radius: 0; background: none; }
.masaa-hero-media { position: static; }
.masaa-hero-img { height: auto; aspect-ratio: 4 / 3; border-radius: 12px; object-position: 58% 60%; }
.masaa-hero-wash { display: none; }
.masaa-hero-txt { position: static; width: auto; gap: 14px; padding-top: 20px; }
.masaa-hero-title { font-size: 44px; line-height: 1.35; }
.masaa-hero-side { gap: 16px; }
.masaa-hero-lead { font-size: 16px; }
}
</style>
HTML,
<<<'HTML'
<div class="masaa-block">
  <div class="masaa-head">
    <div class="masaa-head-text"><h2 class="masaa-h2">{{rooms_title}}</h2><p class="masaa-dek">{{rooms_dek}}</p></div>
    <a class="masaa-more" href="/shop/">{{see_all}}</a>
  </div>
  <div class="masaa-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="6" bd-orderby="name" bd-loop-name="Masaa room tile">
    <a class="masaa-cat" bd-href="term_permalink">
      <div class="masaa-cat-ph"><img class="masaa-cat-img" bd-src="woocommerce_category_image" bd-alt="term_name"></div>
      <div class="masaa-cat-row">
        <h3 class="masaa-cat-name" bd-bind="term_name"></h3>
        <div class="masaa-cat-arrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m11 6-6 6 6 6"/></svg></div>
      </div>
    </a>
  </div>
</div>
<style>
.masaa-block { display: flex; flex-direction: column; gap: 48px; width: 100%; direction: rtl; text-align: start; }
.masaa-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 24px; }
.masaa-head-text { display: flex; flex-direction: column; gap: 8px; min-width: 0; }
.masaa-h2 { margin: 0; color: var(--bde-palette-text); font-size: 44px; line-height: 1.45; font-weight: 700; text-wrap: balance; }
.masaa-dek { margin: 0; max-width: 52ch; color: var(--bde-palette-text); opacity: 0.75; font-size: 18px; line-height: 1.7; }
.masaa-more { flex-shrink: 0; padding-bottom: 8px; color: var(--bde-palette-button); font-size: 15px; font-weight: 500; text-decoration: underline; text-underline-offset: 6px; white-space: nowrap; }
.masaa-more:hover { color: var(--bde-palette-text); }
.masaa-cat-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; }
.masaa-cat { display: flex; flex-direction: column; gap: 12px; min-width: 0; color: var(--bde-palette-text); text-decoration: none; }
.masaa-cat-ph { border-radius: 12px; overflow: hidden; background: var(--bde-palette-surface); }
.masaa-cat-img { display: block; width: 100%; aspect-ratio: 4 / 5; object-fit: cover; transition: transform 0.5s ease; }
.masaa-cat:hover .masaa-cat-img { transform: scale(1.03); }
.masaa-cat-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
.masaa-cat-name { margin: 0; min-width: 0; color: var(--bde-palette-text); font-size: 32px; line-height: 1.3; font-weight: 700; overflow-wrap: anywhere; }
.masaa-cat-arrow { flex-shrink: 0; width: 20px; height: 20px; color: var(--bde-palette-button); transition: transform 0.2s ease; }
.masaa-cat-arrow svg { width: 100%; height: 100%; }
.masaa-cat:hover .masaa-cat-arrow { transform: translateX(-4px); }
@media (max-width: 767px) {
.masaa-block { gap: 24px; }
.masaa-head { flex-direction: column; align-items: flex-start; gap: 8px; }
.masaa-h2 { font-size: 34px; }
.masaa-dek { font-size: 16px; }
.masaa-more { padding-bottom: 0; font-size: 14px; }
.masaa-cat-grid { display: flex; gap: 12px; overflow-x: auto; scroll-snap-type: x mandatory; scrollbar-width: none; }
.masaa-cat { flex: 0 0 72%; scroll-snap-align: start; }
.masaa-cat-name { font-size: 28px; }
}
</style>
HTML,
<<<'HTML'
<div class="masaa-block">
  <div class="masaa-head">
    <div class="masaa-head-text"><h2 class="masaa-h2">{{featured_title}}</h2><p class="masaa-dek">{{featured_dek}}</p></div>
    <a class="masaa-more" href="/shop/">{{see_all}}</a>
  </div>
  <div bd-woo="products" class="masaa-products"></div>
</div>
<style>
.masaa-products { width: 100%; }
.masaa-products.breakdance-woocommerce { --bde-woo-products-list-gap: 40px 24px; }
.masaa-products.breakdance-woocommerce ul.products li.product .bde-woo-product-image { border-radius: 12px; overflow: hidden; background: var(--bde-palette-surface); }
.masaa-products.breakdance-woocommerce ul.products li.product .bde-woo-product-image img { display: block; width: 100%; aspect-ratio: 4 / 3; object-fit: cover; }
.masaa-products.breakdance-woocommerce ul.products li.product .onsale { border-radius: 8px; background: var(--bde-palette-accent); color: var(--bde-palette-text); font-weight: 500; }
.masaa-products.breakdance-woocommerce ul.products li.product .woocommerce-loop-product__title { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; margin: 16px 0 4px; color: var(--bde-palette-text); font-family: var(--bde-body-font-family); font-size: 16px; line-height: 1.5; font-weight: 500; }
.masaa-products.breakdance-woocommerce ul.products li.product h2.woocommerce-loop-product__title { text-align: start; }
.masaa-products.breakdance-woocommerce ul.products li.product .price { flex-wrap: wrap; align-items: baseline; gap: 2px 12px; color: var(--bde-palette-text); font-size: 20px; font-weight: 600; font-variant-numeric: tabular-nums; }
.masaa-products.breakdance-woocommerce ul.products li.product .price .amount { font-family: var(--bde-body-font-family); }
.masaa-products.breakdance-woocommerce ul.products li.product .price bdi { font-family: var(--bde-body-font-family); }
.masaa-products.breakdance-woocommerce ul.products li.product .price ins { color: var(--bde-palette-button); text-decoration: none; }
.masaa-products.breakdance-woocommerce ul.products li.product .price del { opacity: 0.6; font-size: 16px; font-weight: 400; }
.masaa-products.breakdance-woocommerce ul.products li.product .bde-woo-product-footer { margin-top: auto; padding-top: 16px; }
.masaa-products.breakdance-woocommerce ul.products li.product .button { width: 100%; justify-content: center; min-height: 44px; padding: 10px 16px; border: 1px solid rgba(0, 0, 0, 0.12); border-radius: 8px; background: #FFFFFF; color: var(--bde-palette-text); font-size: 14px; font-weight: 500; }
.masaa-products.breakdance-woocommerce ul.products li.product .button:hover { border-color: var(--bde-palette-text); background: #FFFFFF; color: var(--bde-palette-text); }
@media (max-width: 767px) {
.masaa-products.breakdance-woocommerce { --bde-woo-products-list-gap: 32px 16px; }
.masaa-products.breakdance-woocommerce ul.products li.product .woocommerce-loop-product__title { margin-top: 10px; font-size: 14px; }
.masaa-products.breakdance-woocommerce ul.products li.product .price { flex-direction: column; align-items: flex-start; gap: 0; font-size: 17px; }
.masaa-products.breakdance-woocommerce ul.products li.product .button { padding: 9px 8px; font-size: 13px; }
}
</style>
HTML,
// The evening band: the care tips on the Footer colour, white text, Accent numerals and topic.
<<<'HTML'
<div class="masaa-care">
  <div class="masaa-care-body">
    <h2 class="masaa-care-h2">{{care_title}}</h2>
    <p class="masaa-care-lead"><strong class="masaa-care-label">{{care_label}}:</strong> {{care_lead}}</p>
    <div class="masaa-tips">
      <div class="masaa-tip"><p class="masaa-tip-n">1</p><div class="masaa-tip-text"><h3 class="masaa-tip-title">{{care_1_title}}</h3><p class="masaa-tip-desc">{{care_1_text}}</p></div></div>
      <div class="masaa-tip"><p class="masaa-tip-n">2</p><div class="masaa-tip-text"><h3 class="masaa-tip-title">{{care_2_title}}</h3><p class="masaa-tip-desc">{{care_2_text}}</p></div></div>
      <div class="masaa-tip"><p class="masaa-tip-n">3</p><div class="masaa-tip-text"><h3 class="masaa-tip-title">{{care_3_title}}</h3><p class="masaa-tip-desc">{{care_3_text}}</p></div></div>
    </div>
  </div>
  <div class="masaa-care-media"><img class="masaa-care-img" src="https://glowplylibrary.com/wp-includes/images/media/default.svg" alt=""></div>
</div>
<style>
.masaa-care { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 80px; align-items: center; width: 100%; direction: rtl; text-align: start; }
.masaa-care-body { display: flex; flex-direction: column; min-width: 0; }
.masaa-care-h2 { margin: 0; color: #FFFFFF; font-size: 44px; line-height: 1.45; font-weight: 700; text-wrap: balance; }
.masaa-care-lead { margin: 8px 0 32px; max-width: 52ch; color: #FFFFFF; opacity: 0.8; font-size: 18px; line-height: 1.7; }
.masaa-care-label { color: var(--bde-palette-accent); font-weight: 500; }
.masaa-tips { display: flex; flex-direction: column; border-top: 1px solid rgba(255, 255, 255, 0.14); }
.masaa-tip { display: grid; grid-template-columns: 40px minmax(0, 1fr); gap: 16px; padding: 28px 0; border-bottom: 1px solid rgba(255, 255, 255, 0.14); }
.masaa-tip-n { margin: 0; color: var(--bde-palette-accent); font-size: 30px; line-height: 1.1; font-weight: 600; font-variant-numeric: tabular-nums; }
.masaa-tip-text { display: flex; flex-direction: column; gap: 4px; min-width: 0; }
.masaa-tip-title { margin: 0; color: #FFFFFF; font-family: var(--bde-body-font-family); font-size: 18px; line-height: 1.5; font-weight: 500; }
.masaa-tip-desc { margin: 0; max-width: 56ch; color: #FFFFFF; opacity: 0.75; font-size: 16px; line-height: 1.75; }
.masaa-care-media { width: 100%; }
.masaa-care-img { display: block; width: 100%; height: 600px; object-fit: cover; border-radius: 16px; box-shadow: 0 24px 48px rgba(0, 0, 0, 0.28); }
@media (max-width: 1023px) {
.masaa-care { gap: 48px; }
}
@media (max-width: 767px) {
.masaa-care { grid-template-columns: minmax(0, 1fr); gap: 32px; }
.masaa-care-media { order: -1; }
.masaa-care-img { height: auto; aspect-ratio: 4 / 3; border-radius: 12px; }
.masaa-care-h2 { font-size: 34px; }
.masaa-care-lead { margin-bottom: 20px; font-size: 16px; }
.masaa-tip { gap: 12px; padding: 20px 0; }
.masaa-tip-n { font-size: 26px; }
.masaa-tip-title { font-size: 16px; }
.masaa-tip-desc { font-size: 15px; }
}
</style>
HTML,
<<<'HTML'
<div class="masaa-block">
  <div class="masaa-sale">
    <div class="masaa-sale-panel">
      <h2 class="masaa-h2">{{sale_title}}</h2>
      <p class="masaa-sale-text"><strong class="masaa-sale-label">{{sale_label}}:</strong> {{sale_text}}</p>
      <a class="masaa-btn-outline" href="/shop/">{{sale_button}}</a>
    </div>
    <div bd-woo="products" class="masaa-products"></div>
  </div>
</div>
<style>
.masaa-sale { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 24px; align-items: stretch; width: 100%; }
.masaa-sale-panel { display: flex; flex-direction: column; justify-content: center; align-items: flex-start; gap: 8px; padding: 56px; border-radius: 16px; background: var(--bde-palette-accent); }
.masaa-sale-text { margin: 0 0 20px; max-width: 44ch; color: var(--bde-palette-text); opacity: 0.85; font-size: 18px; line-height: 1.7; }
.masaa-sale-label { font-weight: 500; }
.masaa-btn-outline { display: inline-flex; align-items: center; justify-content: center; min-height: 44px; padding: 0 24px; border: 1px solid var(--bde-palette-text); border-radius: 8px; color: var(--bde-palette-text); font-size: 15px; line-height: 1.5; font-weight: 500; text-decoration: none; transition: background-color 0.15s ease, color 0.15s ease; }
.masaa-btn-outline:hover { background: var(--bde-palette-text); color: #FFFFFF; }
@media (max-width: 1023px) {
.masaa-sale { grid-template-columns: minmax(0, 1fr); }
.masaa-sale-panel { padding: 40px; }
}
@media (max-width: 767px) {
.masaa-sale { gap: 24px; }
.masaa-sale-panel { padding: 32px 24px; }
.masaa-sale-text { font-size: 16px; }
}
</style>
HTML,
<<<'HTML'
<div class="masaa-trust">
  <div class="masaa-trust-item">
    <div class="masaa-trust-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 7h12l-1 13H7L6 7z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg></div>
    <div class="masaa-trust-text"><h3 class="masaa-trust-title">{{trust_1_title}}</h3><p class="masaa-trust-desc">{{trust_1_text}}</p></div>
  </div>
  <div class="masaa-trust-item">
    <div class="masaa-trust-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20l1.4-4.2A8 8 0 1 1 8.2 18.6z"/></svg></div>
    <div class="masaa-trust-text"><h3 class="masaa-trust-title">{{trust_2_title}}</h3><p class="masaa-trust-desc">{{trust_2_text}}</p></div>
  </div>
  <div class="masaa-trust-item">
    <div class="masaa-trust-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 14l4-4-4-4"/><path d="M19 10h-9a5 5 0 0 0 0 10h2"/></svg></div>
    <div class="masaa-trust-text"><h3 class="masaa-trust-title">{{trust_3_title}}</h3><p class="masaa-trust-desc">{{trust_3_text}}</p></div>
  </div>
</div>
<style>
.masaa-trust { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1px; width: 100%; border-top: 1px solid rgba(0, 0, 0, 0.09); border-bottom: 1px solid rgba(0, 0, 0, 0.09); background: rgba(0, 0, 0, 0.09); direction: rtl; text-align: start; }
.masaa-trust-item { display: grid; grid-template-columns: 20px minmax(0, 1fr); gap: 12px; padding: 32px 24px; background: var(--bde-background-color); }
.masaa-trust-icon { width: 20px; height: 20px; margin-top: 4px; color: var(--bde-palette-text); opacity: 0.6; }
.masaa-trust-icon svg { width: 100%; height: 100%; }
.masaa-trust-text { display: flex; flex-direction: column; gap: 4px; min-width: 0; }
.masaa-trust-title { margin: 0; color: var(--bde-palette-text); font-family: var(--bde-body-font-family); font-size: 17px; line-height: 1.5; font-weight: 500; }
.masaa-trust-desc { margin: 0; color: var(--bde-palette-text); opacity: 0.75; font-size: 16px; line-height: 1.7; }
@media (max-width: 1023px) {
.masaa-trust-item { padding: 24px 16px; }
}
@media (max-width: 767px) {
.masaa-trust { grid-template-columns: minmax(0, 1fr); }
.masaa-trust-item { padding: 20px 0; }
.masaa-trust-desc { font-size: 15px; }
}
</style>
HTML,
];
foreach ($sections as $i => $markup) {
    $html($pid, $markup, $ids[$i]);
}

// 3. Photos and product rows, found by type in the saved tree (document order).
$tree = $run('breakdance/get-post-tree', ['post_id' => $pid]);
$images = []; $find($tree['root'], 'EssentialElements\\FImage', $images);
$rows = []; $find($tree['root'], 'EssentialElements\\Wooproductslist', $rows);
$photo = function ($id, $eager = false) {
    $p = ['content' => ['image' => ['from' => 'media_library', 'media' => ['id' => $id], 'alt' => 'from_media_library']]];
    if ($eager) { $p['content']['image']['lazy_load'] = false; }
    return $p;
};
$row = function ($show, $count, $base, $tablet, $phone) use ($blockId) {
    return [
        'content' => ['content' => ['show_products' => $show, 'product_count' => $count, 'order_by' => 'date', 'advanced' => ['when_empty' => $blockId]]],
        'design' => ['layout' => ['products_per_row' => ['breakpoint_base' => $base, 'breakpoint_tablet_portrait' => $tablet, 'breakpoint_phone_landscape' => $phone]]],
    ];
};
$run('breakdance/edit-post', ['post_id' => $pid, 'operations' => [
    ['op' => 'update', 'payload' => ['element_id' => $images[0], 'properties' => $photo($build['photos']['hero'], true)]],
    ['op' => 'update', 'payload' => ['element_id' => $images[1], 'properties' => $photo($build['photos']['care'])]],
    ['op' => 'update', 'payload' => ['element_id' => $rows[0], 'properties' => $row('featured', 4, 4, 2, 2)]],
    ['op' => 'update', 'payload' => ['element_id' => $rows[1], 'properties' => $row('sale', 4, 2, 2, 2)]],
]]);
$run('breakdance/set-home-page', ['post_id' => $pid]);

// 4. Header: the store name (or the uploaded logo), links, search and mini cart.
// While the SiteLogo still shows the bundled default logo, the store name shows instead, in the heading font
// as a handwritten wordmark (the pattern from «جاهز»). On phones: name and cart on one row, links, then search.
$h = $run('breakdance/create-template', ['title' => 'Masaa — الهيدر', 'post_type' => 'breakdance_header', 'template_type' => 'everywhere', 'rule_groups' => []]);
$hid = (int) $h['post_id'];
$html($hid, <<<'HTML'
<header class="masaa-header">
  <div class="masaa-header-row">
    <div class="masaa-logo-slot"></div>
    <nav class="masaa-nav">
      <a class="masaa-nav-link" href="/">الرئيسية</a>
      <a class="masaa-nav-link" href="/shop/">المتجر</a>
      <a class="masaa-nav-link" href="/my-account/">حسابي</a>
    </nav>
    <div bd-woo="search" class="masaa-search"></div>
    <div bd-woo="mini-cart" class="masaa-cart"></div>
  </div>
</header>
<style>
.masaa-header { width: 100%; background: var(--bde-background-color); direction: rtl; }
.masaa-header-row { display: flex; align-items: center; gap: 32px; width: 100%; max-width: 1200px; min-height: 80px; margin-inline: auto; padding: 8px 20px; }
.masaa-logo-slot { display: flex; align-items: center; flex-shrink: 0; min-width: 0; max-width: 260px; }
.masaa-logo-slot .glogo-img { max-height: 52px; object-fit: contain; object-position: right center; }
.masaa-logo-slot .glogo-fallback { display: block; color: var(--bde-palette-text); font-size: 22px; line-height: 1.4; font-weight: 700; overflow-wrap: anywhere; }
.masaa-logo-slot .masaa-brand-link { display: none; }
.masaa-logo-slot:has(img[src*="assets/default-logo"]) .masaa-brand-link { display: block; }
.masaa-logo-slot:has(img[src*="assets/default-logo"]) .bde-glowply-site-logo { display: none; }
.masaa-brand-link { min-width: 0; max-width: 100%; text-decoration: none; }
.masaa-brand-link:hover .masaa-brand-name { color: var(--bde-palette-button); }
.masaa-brand-name { margin: 0; overflow: hidden; color: var(--bde-palette-text); font-size: 32px; line-height: 1.4; font-weight: 700; white-space: nowrap; text-overflow: ellipsis; unicode-bidi: plaintext; }
.masaa-nav { display: flex; align-items: center; gap: 28px; }
.masaa-nav-link { color: var(--bde-palette-text); opacity: 0.8; font-size: 15px; line-height: 1.5; text-decoration: none; white-space: nowrap; transition: opacity 0.15s ease; }
.masaa-nav-link:hover { opacity: 1; }
.masaa-search { flex: 0 1 280px; min-width: 0; margin-inline-start: auto; }
.masaa-search .bde-search-form-v2__form .bde-search-form-v2__field { height: 40px; padding-block: 0; padding-inline: 12px 44px; border: 1px solid rgba(0, 0, 0, 0.09); border-radius: 8px; background: var(--bde-palette-surface); color: var(--bde-palette-text); font-size: 14px; }
.masaa-search .bde-search-form-v2__form .bde-search-form-v2__field:focus { border-color: var(--bde-palette-text); background: var(--bde-background-color); }
.masaa-search .bde-search-form-v2__form .bde-search-form-v2__button { top: 4px; bottom: 4px; left: 4px; right: auto; padding: 0 10px; border-radius: 6px; background: transparent; color: var(--bde-palette-text); font-size: 15px; }
.masaa-search .bde-search-form-v2__form .bde-search-form-v2__button:hover { background: var(--bde-palette-button); color: #FFFFFF; }
.masaa-cart { flex-shrink: 0; }
.masaa-cart img[src*="woocommerce-placeholder"] { opacity: 0; }
.masaa-cart .bde-mini-cart-toggle { gap: 8px; padding-left: 0; padding-right: 0; }
.masaa-cart .bde-mini-cart-toggle__counter { margin: 0; }
.masaa-cart .bde-mini-cart-toggle__subtotal { margin: 0; }
@media (max-width: 1023px) {
.masaa-header-row { gap: 20px; }
.masaa-nav { gap: 20px; }
.masaa-search { flex-basis: 200px; }
}
@media (max-width: 767px) {
.masaa-header-row { flex-wrap: wrap; gap: 8px 16px; min-height: 0; padding: 10px 16px 12px; }
.masaa-logo-slot { order: 1; max-width: 200px; }
.masaa-brand-name { font-size: 28px; }
.masaa-logo-slot .bde-glowply-site-logo { min-width: 0; max-width: 100%; }
.masaa-logo-slot .glogo-img { max-height: 40px; }
.masaa-logo-slot .glogo-fallback { font-size: 17px; }
.masaa-cart { order: 2; margin-inline-start: auto; }
.masaa-cart .bde-mini-cart-toggle__subtotal { display: none; }
.masaa-nav { order: 3; flex-basis: 100%; gap: 24px; overflow-x: auto; scrollbar-width: none; }
.masaa-nav-link { display: flex; align-items: center; min-height: 40px; }
.masaa-search { order: 4; flex: 1 1 100%; margin-inline-start: 0; }
.masaa-search .bde-search-form-v2__form .bde-search-form-v2__field { height: 44px; font-size: 16px; }
}
</style>
HTML);
$slot = $byClass($hid, 'masaa-logo-slot');
$htree = $run('breakdance/get-post-tree', ['post_id' => $hid]);
$searches = []; $find($htree['root'], 'EssentialElements\\SearchFormV2', $searches);
$run('breakdance/edit-post', ['post_id' => $hid, 'operations' => [
    ['op' => 'insert', 'payload' => ['element_type' => 'GlowplyElements\\SiteLogo', 'parent_id' => $slot]],
    ['op' => 'update', 'payload' => ['element_id' => $searches[0], 'properties' => ['content' => ['content' => ['placeholder' => $demo['text']['search_placeholder']]]]]],
]]);
$html($hid, '<a class="masaa-brand-link" href="/"><h2 class="masaa-brand-name">اسم المتجر</h2></a>', $slot);
$run('breakdance/edit-post', ['post_id' => $hid, 'operations' => [
    ['op' => 'update', 'payload' => ['element_id' => $byClass($hid, 'masaa-brand-name'), 'properties' => $siteTitle]],
]]);
$out['header'] = $hid;

// 5. Footer: the store name in the heading font and the line, the page links, on the Footer colour.
$f = $run('breakdance/create-template', ['title' => 'Masaa — الفوتر', 'post_type' => 'breakdance_footer', 'template_type' => 'everywhere', 'rule_groups' => []]);
$fid = (int) $f['post_id'];
$html($fid, <<<'HTML'
<footer class="masaa-footer">
  <div class="masaa-footer-inner">
    <div class="masaa-footer-brand">
      <h2 class="masaa-footer-name">اسم المتجر</h2>
      <p class="masaa-footer-text">{{footer_line}}</p>
    </div>
    <nav class="masaa-footer-links">
      <a class="masaa-footer-link" href="/shop/">المتجر</a>
      <a class="masaa-footer-link" href="/cart/">السلة</a>
      <a class="masaa-footer-link" href="/my-account/">حسابي</a>
      <a class="masaa-footer-link" href="/checkout/">إتمام الطلب</a>
    </nav>
  </div>
</footer>
<style>
.masaa-footer { width: 100%; background: var(--bde-palette-footer); direction: rtl; }
.masaa-footer-inner { display: flex; justify-content: space-between; align-items: flex-start; gap: 40px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 56px 20px; text-align: start; }
.masaa-footer-brand { display: flex; flex-direction: column; gap: 12px; max-width: 420px; min-width: 0; }
.masaa-footer-name { margin: 0; color: #FFFFFF; font-size: 40px; line-height: 1.3; font-weight: 700; overflow-wrap: anywhere; }
.masaa-footer-text { margin: 0; color: #FFFFFF; opacity: 0.75; font-size: 15px; line-height: 1.8; }
.masaa-footer-links { display: flex; flex-wrap: wrap; gap: 8px 28px; }
.masaa-footer-link { color: #FFFFFF; opacity: 0.8; font-size: 15px; line-height: 1.6; text-decoration: none; }
.masaa-footer-link:hover { color: #FFFFFF; opacity: 1; text-decoration: underline; text-underline-offset: 6px; }
@media (max-width: 767px) {
.masaa-footer-inner { flex-direction: column; gap: 24px; padding: 48px 16px; }
.masaa-footer-name { font-size: 34px; }
.masaa-footer-links { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 0 24px; width: 100%; }
.masaa-footer-link { display: flex; align-items: center; min-height: 44px; }
}
</style>
HTML);
$run('breakdance/edit-post', ['post_id' => $fid, 'operations' => [
    ['op' => 'update', 'payload' => ['element_id' => $byClass($fid, 'masaa-footer-name'), 'properties' => $siteTitle]],
]]);
$out['footer'] = $fid;

// 6. Single product: a 4:3 gallery beside a Surface details panel.
$p = $run('breakdance/create-template', ['title' => 'Masaa — صفحة المنتج', 'template_type' => 'product', 'rule_groups' => [], 'priority' => 20]);
$ppid = (int) $p['post_id'];
$html($ppid, <<<'HTML'
<div class="masaa-pdp-wrap">
  <div bd-woo="breadcrumbs" class="masaa-crumbs"></div>
  <div bd-woo="product" class="masaa-pdp">
    <div class="masaa-pdp-media">
      <div bd-woo="gallery" class="masaa-gallery"></div>
      <div bd-woo="gallery-thumbs" class="masaa-thumbs"></div>
    </div>
    <div class="masaa-pdp-info">
      <h1 bd-woo="title" class="masaa-pdp-title"></h1>
      <div bd-woo="price" class="masaa-pdp-price"></div>
      <div bd-woo="excerpt" class="masaa-pdp-excerpt"></div>
      <div bd-woo="add-to-cart" class="masaa-pdp-cart"></div>
      <div bd-woo="tabs" class="masaa-pdp-tabs"></div>
    </div>
  </div>
  <div bd-woo="related-products" class="masaa-products masaa-related"></div>
</div>
<style>
.masaa-pdp-wrap { display: flex; flex-direction: column; gap: 24px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 28px 20px 80px; direction: rtl; text-align: start; }
.masaa-crumbs { color: var(--bde-palette-text); font-size: 14px; }
.masaa-pdp { width: 100%; }
.masaa-pdp > .product { display: grid; grid-template-columns: minmax(0, 7fr) minmax(0, 5fr); gap: 48px; align-items: start; }
.masaa-pdp-media { display: flex; flex-direction: column; gap: 12px; min-width: 0; }
.masaa-gallery { aspect-ratio: 4 / 3; max-height: min(75vh, 640px); border-radius: 16px; overflow: hidden; background: var(--bde-palette-surface); }
.masaa-gallery .bde-swiper__image { width: 100%; height: 100%; object-fit: contain; }
.masaa-thumbs .swiper-slide { position: relative; width: 100%; aspect-ratio: 4 / 3; border-radius: 12px; overflow: hidden; opacity: 0.55; transition: opacity 0.2s; }
.masaa-thumbs .bde-swiper__slide { position: absolute; top: 0; right: 0; bottom: 0; left: 0; display: block; }
.masaa-thumbs .bde-swiper__image { width: 100%; height: 100%; object-fit: cover; }
.masaa-thumbs .swiper-slide-thumb-active { opacity: 1; outline: 2px solid var(--bde-palette-text); outline-offset: -2px; }
.masaa-pdp-info { display: flex; flex-direction: column; gap: 18px; min-width: 0; padding: 32px; border-radius: 16px; background: var(--bde-palette-surface); }
.masaa-pdp-title { margin: 0; color: var(--bde-palette-text); font-size: 40px; line-height: 1.4; font-weight: 700; }
.masaa-pdp-info .masaa-pdp-title { text-align: start; }
.masaa-pdp-price { color: var(--bde-palette-text); font-size: 24px; font-weight: 600; font-variant-numeric: tabular-nums; }
.masaa-pdp-price .price { flex-wrap: wrap; align-items: baseline; gap: 4px 12px; }
.masaa-pdp-price .amount { font-family: var(--bde-body-font-family); }
.masaa-pdp-price bdi { font-family: var(--bde-body-font-family); }
.masaa-pdp-price .price ins { color: var(--bde-palette-button); text-decoration: none; }
.masaa-pdp-price .price del { opacity: 0.6; font-size: 17px; font-weight: 400; }
.masaa-pdp-excerpt { color: var(--bde-palette-text); font-size: 16px; line-height: 1.8; }
.masaa-related { margin-top: 32px; }
.masaa-related.breakdance-woocommerce section.related.products > h2 { text-align: start; }
.masaa-related.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 4; }
.masaa-pdp-cart form.cart:not(.variations_form) { display: flex; flex-wrap: wrap; align-items: stretch; gap: 12px; }
.masaa-pdp-cart .woocommerce-variation-add-to-cart { display: flex; flex-wrap: wrap; align-items: stretch; gap: 12px; }
.masaa-pdp-cart .single_add_to_cart_button { flex: 1 1 200px; max-width: 360px; justify-content: center; }
.masaa-pdp-tabs .bde-accordion__button { text-align: start; }
.masaa-pdp-tabs .bde-accordion .bde-accordion__panel-content { text-align: start; }
@media (max-width: 1023px) {
.masaa-pdp > .product { gap: 28px; }
.masaa-pdp-info { padding: 24px; }
.masaa-related.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 2; }
}
@media (max-width: 767px) {
.masaa-pdp-wrap { gap: 16px; padding: 16px 16px 48px; }
.masaa-pdp > .product { grid-template-columns: minmax(0, 1fr); gap: 18px; }
.masaa-pdp-info { gap: 14px; padding: 20px 18px; }
.masaa-pdp-title { font-size: 32px; }
.masaa-pdp-price { font-size: 20px; }
.masaa-pdp-excerpt { font-size: 15px; }
}
</style>
HTML);
$out['product'] = $ppid;

// 7. Shop and every product archive: a handwritten title over a hairline, then 3-column cards.
$sh = $run('breakdance/create-template', ['title' => 'Masaa — صفحة المتجر', 'template_type' => 'all-product-archives', 'rule_groups' => [], 'priority' => 10]);
$sid = (int) $sh['post_id'];
$html($sid, <<<'HTML'
<div class="masaa-shop">
  <div class="masaa-shop-head">
    <div bd-woo="breadcrumbs" class="masaa-crumbs"></div>
    <h1 class="masaa-shop-title" bd-bind="archive_title" bd-params='{"disable_prefix":"true"}'></h1>
  </div>
  <div bd-woo="shop" class="masaa-products masaa-shop-grid"></div>
</div>
<style>
.masaa-shop { display: flex; flex-direction: column; gap: 32px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 28px 20px 80px; direction: rtl; text-align: start; }
.masaa-shop-head { display: flex; flex-direction: column; gap: 6px; padding-bottom: 20px; border-bottom: 1px solid rgba(0, 0, 0, 0.09); }
.masaa-shop-title { margin: 0; color: var(--bde-palette-text); font-size: 48px; line-height: 1.4; font-weight: 700; }
.masaa-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 3; }
@media (max-width: 1023px) {
.masaa-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 2; }
}
@media (max-width: 767px) {
.masaa-shop { gap: 20px; padding: 16px 16px 48px; }
.masaa-shop-head { padding-bottom: 14px; }
.masaa-shop-title { font-size: 36px; }
}
</style>
HTML);
$out['shop'] = $sid;

// 8. Cart, checkout and account: builder pages, so the design library exports them.
$pages = [
    'cart'       => ['السلة', 'EssentialElements\\Woopageshoppingcart'],
    'checkout'   => ['إتمام الطلب', 'EssentialElements\\Woopagecheckout'],
    'my-account' => ['حسابي', 'EssentialElements\\Woopageaccount'],
];
$style = <<<'CSS'
<style>
.masaa-page { display: flex; flex-direction: column; gap: 32px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 28px 20px 80px; direction: rtl; text-align: start; }
.masaa-page-title { margin: 0; padding-bottom: 20px; border-bottom: 1px solid rgba(0, 0, 0, 0.09); color: var(--bde-palette-text); font-size: 48px; line-height: 1.4; font-weight: 700; }
.masaa-page-slot { width: 100%; }
@media (max-width: 767px) {
.masaa-page { gap: 20px; padding: 16px 16px 48px; }
.masaa-page-title { padding-bottom: 14px; font-size: 36px; }
}
</style>
CSS;
foreach ($pages as $slug => [$title, $element]) {
    $wpid = (int) get_page_by_path($slug)->ID;
    if (get_post_meta($wpid, '_breakdance_data', true)) {
        $out[$slug] = [$wpid, 'already a builder page'];
        continue;
    }
    wp_update_post(['ID' => $wpid, 'post_content' => '']);
    $html($wpid, '<div class="masaa-page"><h1 class="masaa-page-title">' . $title . '</h1><div class="masaa-page-slot"></div></div>' . $style);
    $style = '';
    $pslot = $byClass($wpid, 'masaa-page-slot');
    $run('breakdance/edit-post', ['post_id' => $wpid, 'operations' => [['op' => 'insert', 'payload' => ['element_type' => $element, 'parent_id' => $pslot]]]]);
    $out[$slug] = $wpid;
}

$out['warnings'] = $warnings;
echo wp_json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
