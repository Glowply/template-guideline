<?php
/**
 * «بيت» layout step. Runs on the demo's library subsite through WP-CLI
 * (`eval`) after tools/demo-data.php, with `$demo` set by build-demo.js
 * (its `text` keys are listed in theme.json). Photo ids come from the
 * glowply_demo_build option the data step saved.
 *
 * Builds the empty-state block, the home page (7 root Sections, 1280px wide),
 * header, footer, single product and shop templates, and turns cart /
 * checkout / my-account into builder pages so the design library exports
 * them. Every class carries the subsite's css_prefix, which Breakdance
 * derives from the site title, so demo titles are "Beit" and slugs start
 * with "beit-".
 *
 * Cards are 4:3. WooCommerce crops card thumbnails square by default, which
 * cuts the ends off wide furniture, so this step switches the subsite's card
 * thumbnails to a 4:3 crop and rebuilds the photos' sizes.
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
// Every home Section is 1280px wide (Breakdance's default is 1120): the roomy look needs the width.
$section = function ($bg, $pad, $phonePad) use ($px) {
    return ['op' => 'insert', 'payload' => ['element_type' => 'EssentialElements\\Section', 'properties' => ['design' => [
        'background' => ['color' => $bg],
        'size' => ['width' => ['breakpoint_base' => 'custom'], 'container_width' => ['breakpoint_base' => $px(1280)]],
        'spacing' => ['padding' => [
            'breakpoint_base' => ['top' => $px($pad), 'bottom' => $px($pad)],
            'breakpoint_phone_landscape' => ['top' => $px($phonePad), 'bottom' => $px($phonePad)],
        ]],
    ]]]];
};
$find = function ($node, $type, &$acc) use (&$find) {
    if (($node['data']['type'] ?? '') === $type) { $acc[] = $node['id']; }
    foreach ($node['children'] ?? [] as $c) { $find($c, $type, $acc); }
};
// The element carrying a given class (by selector name), anywhere in a post's tree.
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
$blk = $run('breakdance/create-reusable-global-block', ['title' => 'Beit — صف منتجات فاضي', 'preview' => ['width' => 900]]);
$blockId = (int) $blk['post_id'];
$html($blockId, <<<'HTML'
<p class="beit-empty">{{empty_state}}</p>
<style>
.beit-empty { margin: 0; padding: 24px; width: 100%; text-align: center; direction: rtl; color: var(--bde-palette-text); opacity: 0.7; font-size: 15px; line-height: 1.8; }
</style>
HTML);
$out['empty_block'] = $blockId;

// 2. Home page and its root Sections.
$page = $run('breakdance/create-post', ['title' => 'الرئيسية', 'status' => 'publish', 'post_type' => 'page']);
$pid = (int) $page['post_id'];
$out['home'] = $pid;
$s = $run('breakdance/edit-post', ['post_id' => $pid, 'operations' => [
    $section('var(--bde-palette-accent)', 10, 8),
    $section('var(--bde-background-color)', 24, 16),
    $section('var(--bde-background-color)', 40, 28),
    $section('var(--bde-palette-surface)', 56, 36),
    $section('var(--bde-background-color)', 72, 40),
    $section('var(--bde-palette-surface)', 56, 36),
    $section('var(--bde-background-color)', 48, 32),
]]);
$ids = array_column($s['results'], 'element_id');
$out['sections'] = $ids;

$sections = [
<<<'HTML'
<div class="beit-strip"><p class="beit-strip-text">{{strip}}</p></div>
<style>
.beit-strip { width: 100%; direction: rtl; text-align: center; }
.beit-strip-text { margin: 0; color: var(--bde-palette-text); font-size: 14px; font-weight: 500; line-height: 1.7; }
@media (max-width: 767px) {
.beit-strip-text { font-size: 13px; }
}
</style>
HTML,
<<<'HTML'
<div class="beit-hero">
  <div class="beit-hero-media"><img class="beit-hero-img" src="https://glowplylibrary.com/wp-includes/images/media/default.svg" alt=""></div>
  <div class="beit-hero-body">
    <div class="beit-hero-head">
      <p class="beit-eyebrow">{{hero_eyebrow}}</p>
      <h1 class="beit-hero-title">{{hero_title}}</h1>
    </div>
    <div class="beit-hero-side">
      <p class="beit-hero-lead">{{hero_lead}}</p>
      <a class="beit-btn" href="/shop/">{{hero_button}}</a>
    </div>
  </div>
</div>
<style>
.beit-hero { display: flex; flex-direction: column; gap: 32px; width: 100%; direction: rtl; text-align: start; }
.beit-hero-media { width: 100%; border-radius: 14px; overflow: hidden; background: var(--bde-palette-surface); }
.beit-hero-img { display: block; width: 100%; aspect-ratio: 16 / 7; object-fit: cover; object-position: 50% 65%; }
.beit-hero-body { display: grid; grid-template-columns: minmax(0, 7fr) minmax(0, 5fr); gap: 48px; align-items: end; }
.beit-hero-head { display: flex; flex-direction: column; gap: 8px; }
.beit-eyebrow { margin: 0; color: var(--bde-palette-button); font-size: 14px; line-height: 1.6; font-weight: 700; }
.beit-hero-title { margin: 0; color: var(--bde-palette-text); font-size: 38px; line-height: 1.6; font-weight: 700; }
.beit-hero-side { display: flex; flex-direction: column; align-items: flex-start; gap: 18px; }
.beit-hero-lead { margin: 0; color: var(--bde-palette-text); opacity: 0.85; font-size: 17px; line-height: 1.8; }
.beit-btn { display: inline-flex; align-items: center; justify-content: center; padding: 14px 30px; border-radius: 14px; background: var(--bde-palette-button); color: #FFFFFF; font-size: 16px; line-height: 1.5; font-weight: 700; text-decoration: none; }
.beit-btn:hover { background: var(--bde-palette-footer); color: #FFFFFF; }
@media (max-width: 1023px) {
.beit-hero-img { aspect-ratio: 16 / 9; }
.beit-hero-body { grid-template-columns: minmax(0, 1fr); gap: 16px; }
}
@media (max-width: 767px) {
.beit-hero { gap: 18px; }
.beit-hero-img { aspect-ratio: 4 / 3; object-position: 50% 60%; }
.beit-hero-head { gap: 4px; }
.beit-eyebrow { font-size: 13px; }
.beit-hero-title { font-size: 27px; }
.beit-hero-side { gap: 14px; }
.beit-hero-lead { font-size: 15px; line-height: 1.75; }
.beit-btn { padding: 12px 26px; font-size: 15px; }
}
</style>
HTML,
<<<'HTML'
<div class="beit-block">
  <div class="beit-head">
    <div class="beit-head-text"><p class="beit-eyebrow">{{rooms_eyebrow}}</p><h2 class="beit-h2">{{rooms_title}}</h2></div>
    <a class="beit-link" href="/shop/">{{see_all}}</a>
  </div>
  <div class="beit-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="6" bd-orderby="name" bd-loop-name="Beit room tile">
    <a class="beit-cat" bd-href="term_permalink">
      <img class="beit-cat-img" bd-src="woocommerce_category_image" bd-alt="term_name">
      <span class="beit-cat-name" bd-bind="term_name"></span>
    </a>
  </div>
</div>
<style>
.beit-block { display: flex; flex-direction: column; gap: 28px; width: 100%; direction: rtl; text-align: start; }
.beit-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; }
.beit-head-text { display: flex; flex-direction: column; gap: 4px; min-width: 0; }
.beit-h2 { margin: 0; color: var(--bde-palette-text); font-size: 26px; line-height: 1.6; font-weight: 700; }
.beit-link { flex-shrink: 0; padding-bottom: 6px; color: var(--bde-palette-text); font-size: 15px; font-weight: 700; text-decoration: underline; text-underline-offset: 6px; white-space: nowrap; }
.beit-link:hover { color: var(--bde-palette-button); }
.beit-cat-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; }
.beit-cat { position: relative; display: block; border-radius: 14px; overflow: hidden; background: var(--bde-palette-surface); text-decoration: none; }
.beit-cat-img { display: block; width: 100%; aspect-ratio: 4 / 3; object-fit: cover; transition: transform 0.4s ease; }
.beit-cat:hover .beit-cat-img { transform: scale(1.03); }
.beit-cat-name { position: absolute; right: 16px; bottom: 16px; max-width: calc(100% - 32px); padding: 8px 18px; border-radius: 14px; background: var(--bde-background-color); color: var(--bde-palette-text); font-size: 16px; line-height: 1.6; font-weight: 700; }
.beit-cat:hover .beit-cat-name { color: var(--bde-palette-button); }
@media (max-width: 767px) {
.beit-block { gap: 18px; }
.beit-h2 { font-size: 21px; }
.beit-link { padding-bottom: 4px; font-size: 14px; }
.beit-cat-grid { display: flex; gap: 12px; overflow-x: auto; scroll-snap-type: x mandatory; scrollbar-width: none; }
.beit-cat { flex: 0 0 78%; scroll-snap-align: start; }
.beit-cat-name { right: 12px; bottom: 12px; padding: 6px 14px; font-size: 15px; }
}
</style>
HTML,
<<<'HTML'
<div class="beit-block">
  <div class="beit-head">
    <div class="beit-head-text"><p class="beit-eyebrow">{{featured_eyebrow}}</p><h2 class="beit-h2">{{featured_title}}</h2></div>
    <a class="beit-link" href="/shop/">{{see_all}}</a>
  </div>
  <div bd-woo="products" class="beit-products"></div>
</div>
<style>
.beit-products { width: 100%; }
.beit-products.breakdance-woocommerce { --bde-woo-products-list-gap: 32px 24px; }
.beit-products.breakdance-woocommerce ul.products li.product .bde-woo-product-image { border-radius: 14px; overflow: hidden; background: var(--bde-palette-surface); }
.beit-products.breakdance-woocommerce ul.products li.product .bde-woo-product-image img { display: block; width: 100%; aspect-ratio: 4 / 3; object-fit: cover; }
.beit-products.breakdance-woocommerce ul.products li.product .onsale { border-radius: 14px; background: var(--bde-palette-accent); color: var(--bde-palette-text); font-weight: 700; }
.beit-products.breakdance-woocommerce ul.products li.product .woocommerce-loop-product__title { margin: 14px 0 4px; color: var(--bde-palette-text); font-size: 16px; line-height: 1.6; font-weight: 500; }
.beit-products.breakdance-woocommerce ul.products li.product h2.woocommerce-loop-product__title { text-align: start; }
.beit-products.breakdance-woocommerce ul.products li.product .price { flex-wrap: wrap; align-items: baseline; gap: 2px 10px; color: var(--bde-palette-text); font-size: 17px; font-weight: 700; }
.beit-products.breakdance-woocommerce ul.products li.product .price del { opacity: 0.55; font-size: 14px; font-weight: 400; }
.beit-products.breakdance-woocommerce ul.products li.product .bde-woo-product-footer { margin-top: auto; padding-top: 12px; }
.beit-products.breakdance-woocommerce ul.products li.product .button { border-radius: 14px; padding: 11px 22px; font-size: 14px; font-weight: 700; }
@media (max-width: 767px) {
.beit-products.breakdance-woocommerce { --bde-woo-products-list-gap: 24px 12px; }
.beit-products.breakdance-woocommerce ul.products li.product .woocommerce-loop-product__title { margin-top: 10px; font-size: 14px; }
.beit-products.breakdance-woocommerce ul.products li.product .price { font-size: 15px; }
.beit-products.breakdance-woocommerce ul.products li.product .button { width: 100%; justify-content: center; padding: 9px 10px; font-size: 13px; }
}
</style>
HTML,
<<<'HTML'
<div class="beit-care">
  <div class="beit-care-body">
    <p class="beit-eyebrow">{{care_eyebrow}}</p>
    <h2 class="beit-h2">{{care_title}}</h2>
    <p class="beit-care-lead">{{care_lead}}</p>
    <div class="beit-care-list">
      <div class="beit-care-item">
        <div class="beit-care-icon"><svg class="beit-care-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l9 5-9 5-9-5 9-5z"/><path d="M3 13l9 5 9-5"/></svg></div>
        <div class="beit-care-text"><h3 class="beit-care-title">{{care_1_title}}</h3><p class="beit-care-desc">{{care_1_text}}</p></div>
      </div>
      <div class="beit-care-item">
        <div class="beit-care-icon"><svg class="beit-care-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3c3.5 4.2 6 7.4 6 10.5a6 6 0 0 1-12 0C6 10.4 8.5 7.2 12 3z"/></svg></div>
        <div class="beit-care-text"><h3 class="beit-care-title">{{care_2_title}}</h3><p class="beit-care-desc">{{care_2_text}}</p></div>
      </div>
      <div class="beit-care-item">
        <div class="beit-care-icon"><svg class="beit-care-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9h18v6H3z"/><path d="M7 9v3"/><path d="M11 9v4"/><path d="M15 9v3"/><path d="M19 9v2"/></svg></div>
        <div class="beit-care-text"><h3 class="beit-care-title">{{care_3_title}}</h3><p class="beit-care-desc">{{care_3_text}}</p></div>
      </div>
    </div>
  </div>
  <div class="beit-care-media"><img class="beit-care-img" src="https://glowplylibrary.com/wp-includes/images/media/default.svg" alt=""></div>
</div>
<style>
.beit-care { display: grid; grid-template-columns: minmax(0, 6fr) minmax(0, 5fr); gap: 64px; align-items: center; width: 100%; direction: rtl; text-align: start; }
.beit-care-body { display: flex; flex-direction: column; align-items: flex-start; gap: 10px; min-width: 0; }
.beit-care-lead { margin: 0; max-width: 520px; color: var(--bde-palette-text); opacity: 0.85; font-size: 17px; line-height: 1.8; }
.beit-care-list { display: flex; flex-direction: column; width: 100%; margin-top: 18px; border-top: 1px solid rgba(0, 0, 0, 0.1); }
.beit-care-item { display: flex; align-items: flex-start; gap: 18px; padding: 22px 0; border-bottom: 1px solid rgba(0, 0, 0, 0.1); }
.beit-care-icon { display: flex; align-items: center; justify-content: center; flex-shrink: 0; width: 48px; height: 48px; border-radius: 14px; background: var(--bde-palette-surface); color: var(--bde-palette-button); }
.beit-care-svg { width: 24px; height: 24px; }
.beit-care-icon .beit-care-svg svg { width: 100%; height: 100%; }
.beit-care-text { display: flex; flex-direction: column; gap: 4px; min-width: 0; }
.beit-care-title { margin: 0; color: var(--bde-palette-text); font-size: 18px; line-height: 1.6; font-weight: 700; }
.beit-care-desc { margin: 0; color: var(--bde-palette-text); opacity: 0.8; font-size: 15px; line-height: 1.8; }
.beit-care-media { width: 100%; }
.beit-care-img { display: block; width: 100%; aspect-ratio: 4 / 5; max-height: 620px; object-fit: cover; border-radius: 14px; }
@media (max-width: 1023px) {
.beit-care { gap: 40px; }
}
@media (max-width: 767px) {
.beit-care { grid-template-columns: minmax(0, 1fr); gap: 24px; }
.beit-care-media { order: -1; }
.beit-care-img { aspect-ratio: 4 / 3; max-height: none; }
.beit-care-lead { font-size: 15px; }
.beit-care-list { margin-top: 10px; }
.beit-care-item { gap: 14px; padding: 16px 0; }
.beit-care-icon { width: 42px; height: 42px; }
.beit-care-title { font-size: 16px; }
.beit-care-desc { font-size: 14px; line-height: 1.75; }
}
</style>
HTML,
<<<'HTML'
<div class="beit-block">
  <div class="beit-sale">
    <div class="beit-sale-panel">
      <p class="beit-sale-eyebrow">{{sale_eyebrow}}</p>
      <h2 class="beit-sale-title">{{sale_title}}</h2>
      <p class="beit-sale-text">{{sale_text}}</p>
      <a class="beit-btn-outline" href="/shop/">{{sale_button}}</a>
    </div>
    <div bd-woo="products" class="beit-products"></div>
  </div>
</div>
<style>
.beit-sale { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 24px; align-items: stretch; width: 100%; }
.beit-sale-panel { display: flex; flex-direction: column; justify-content: center; align-items: flex-start; gap: 12px; padding: 40px; border-radius: 14px; background: var(--bde-palette-accent); }
.beit-sale-eyebrow { margin: 0; color: var(--bde-palette-text); opacity: 0.75; font-size: 14px; line-height: 1.6; font-weight: 700; }
.beit-sale-title { margin: 0; color: var(--bde-palette-text); font-size: 30px; line-height: 1.6; font-weight: 700; }
.beit-sale-text { margin: 0; max-width: 420px; color: var(--bde-palette-text); opacity: 0.85; font-size: 16px; line-height: 1.8; }
.beit-btn-outline { display: inline-flex; align-items: center; justify-content: center; margin-top: 6px; padding: 12px 26px; border: 1.5px solid var(--bde-palette-text); border-radius: 14px; color: var(--bde-palette-text); font-size: 15px; line-height: 1.5; font-weight: 700; text-decoration: none; }
.beit-btn-outline:hover { background: var(--bde-palette-text); color: #FFFFFF; }
@media (max-width: 1023px) {
.beit-sale { grid-template-columns: minmax(0, 1fr); }
.beit-sale-panel { padding: 28px; }
}
@media (max-width: 767px) {
.beit-sale { gap: 18px; }
.beit-sale-panel { gap: 8px; padding: 22px 20px; }
.beit-sale-title { font-size: 21px; }
.beit-sale-text { font-size: 14px; line-height: 1.75; }
.beit-btn-outline { padding: 10px 20px; font-size: 14px; }
}
</style>
HTML,
<<<'HTML'
<div class="beit-trust">
  <div class="beit-trust-item">
    <div class="beit-trust-icon"><svg class="beit-trust-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 7h12l-1 13H7L6 7z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg></div>
    <div class="beit-trust-text"><h3 class="beit-trust-title">{{trust_1_title}}</h3><p class="beit-trust-desc">{{trust_1_text}}</p></div>
  </div>
  <div class="beit-trust-item">
    <div class="beit-trust-icon"><svg class="beit-trust-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 18l1.5-4A7 7 0 1 1 9 19z"/><path d="M9 11h6"/></svg></div>
    <div class="beit-trust-text"><h3 class="beit-trust-title">{{trust_2_title}}</h3><p class="beit-trust-desc">{{trust_2_text}}</p></div>
  </div>
  <div class="beit-trust-item">
    <div class="beit-trust-icon"><svg class="beit-trust-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M9 14l-4-4 4-4"/><path d="M5 10h9a5 5 0 0 1 0 10h-2"/></svg></div>
    <div class="beit-trust-text"><h3 class="beit-trust-title">{{trust_3_title}}</h3><p class="beit-trust-desc">{{trust_3_text}}</p></div>
  </div>
</div>
<style>
.beit-trust { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1px; width: 100%; border: 1px solid rgba(0, 0, 0, 0.1); border-radius: 14px; overflow: hidden; background: rgba(0, 0, 0, 0.1); direction: rtl; text-align: start; }
.beit-trust-item { display: flex; align-items: flex-start; gap: 14px; padding: 28px 24px; background: var(--bde-background-color); }
.beit-trust-icon { display: flex; align-items: center; justify-content: center; flex-shrink: 0; width: 44px; height: 44px; border-radius: 14px; background: var(--bde-palette-accent); color: var(--bde-palette-text); }
.beit-trust-svg { width: 22px; height: 22px; }
.beit-trust-icon .beit-trust-svg svg { width: 100%; height: 100%; }
.beit-trust-text { display: flex; flex-direction: column; gap: 4px; min-width: 0; }
.beit-trust-title { margin: 0; color: var(--bde-palette-text); font-size: 17px; line-height: 1.6; font-weight: 700; }
.beit-trust-desc { margin: 0; color: var(--bde-palette-text); opacity: 0.75; font-size: 15px; line-height: 1.75; }
@media (max-width: 1023px) {
.beit-trust-item { flex-direction: column; gap: 10px; padding: 22px 18px; }
}
@media (max-width: 767px) {
.beit-trust { grid-template-columns: minmax(0, 1fr); }
.beit-trust-item { flex-direction: row; gap: 12px; padding: 18px 16px; }
.beit-trust-icon { width: 40px; height: 40px; }
.beit-trust-title { font-size: 16px; }
.beit-trust-desc { font-size: 14px; }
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
    // The sale row sits beside the Accent panel, so two per row matches the featured cards' width.
    ['op' => 'update', 'payload' => ['element_id' => $rows[1], 'properties' => $row('sale', 4, 2, 2, 2)]],
]]);
$run('breakdance/set-home-page', ['post_id' => $pid]);

// 4. Header: logo, centred links, search and mini cart. On phones the tools wrapper dissolves so the links and search take their own rows.
$h = $run('breakdance/create-template', ['title' => 'Beit — الهيدر', 'post_type' => 'breakdance_header', 'template_type' => 'everywhere', 'rule_groups' => []]);
$hid = (int) $h['post_id'];
$html($hid, <<<'HTML'
<header class="beit-header">
  <div class="beit-header-row">
    <div class="beit-logo-slot"></div>
    <nav class="beit-nav">
      <a class="beit-nav-link" href="/">الرئيسية</a>
      <a class="beit-nav-link" href="/shop/">المتجر</a>
      <a class="beit-nav-link" href="/my-account/">حسابي</a>
    </nav>
    <div class="beit-header-tools">
      <div bd-woo="search" class="beit-search"></div>
      <div bd-woo="mini-cart" class="beit-cart"></div>
    </div>
  </div>
</header>
<style>
.beit-header { width: 100%; background: var(--bde-background-color); border-bottom: 1px solid rgba(0, 0, 0, 0.08); direction: rtl; }
.beit-header-row { display: flex; align-items: center; gap: 32px; width: 100%; max-width: 1280px; margin-inline: auto; padding: 16px 20px; }
.beit-logo-slot { display: flex; align-items: center; flex-shrink: 0; }
.beit-logo-slot .glogo-img { max-height: 56px; object-fit: contain; }
.beit-nav { display: flex; align-items: center; justify-content: center; gap: 32px; flex: 1; min-width: 0; }
.beit-nav-link { padding: 6px 0; color: var(--bde-palette-text); font-size: 15px; font-weight: 500; text-decoration: none; white-space: nowrap; }
.beit-nav-link:hover { color: var(--bde-palette-button); }
.beit-header-tools { display: flex; align-items: center; gap: 14px; flex-shrink: 0; }
.beit-search { width: 260px; }
.beit-search .bde-search-form-v2__form .bde-search-form-v2__field { height: 44px; padding-block: 0; padding-inline: 16px 48px; border: 1px solid rgba(0, 0, 0, 0.08); border-radius: 14px; background: var(--bde-palette-surface); color: var(--bde-palette-text); font-size: 14px; }
.beit-search .bde-search-form-v2__form .bde-search-form-v2__field:focus { border-color: var(--bde-palette-text); }
.beit-search .bde-search-form-v2__form .bde-search-form-v2__button { top: 4px; bottom: 4px; left: 4px; right: auto; padding: 0 12px; border-radius: 10px; background: transparent; color: var(--bde-palette-text); font-size: 16px; }
.beit-search .bde-search-form-v2__form .bde-search-form-v2__button:hover { background: var(--bde-palette-button); color: #FFFFFF; }
.beit-cart .bde-mini-cart-toggle { gap: 8px; }
.beit-cart .bde-mini-cart-toggle__counter { margin: 0; }
.beit-cart .bde-mini-cart-toggle__subtotal { margin: 0; }
@media (max-width: 1023px) {
.beit-header-row { gap: 20px; }
.beit-nav { gap: 22px; }
.beit-search { width: 200px; }
}
@media (max-width: 767px) {
.beit-header-row { flex-wrap: wrap; gap: 10px 16px; padding: 12px 20px; }
.beit-logo-slot .glogo-img { max-height: 44px; }
.beit-header-tools { display: contents; }
.beit-cart { margin-inline-start: auto; }
.beit-nav { order: 3; flex-basis: 100%; justify-content: flex-start; gap: 24px; overflow-x: auto; scrollbar-width: none; }
.beit-search { order: 4; flex-basis: 100%; width: 100%; }
.beit-search .bde-search-form-v2__form .bde-search-form-v2__field { height: 42px; }
}
</style>
HTML);
$slot = $byClass($hid, 'beit-logo-slot');
$htree = $run('breakdance/get-post-tree', ['post_id' => $hid]);
$searches = []; $find($htree['root'], 'EssentialElements\\SearchFormV2', $searches);
$run('breakdance/edit-post', ['post_id' => $hid, 'operations' => [
    ['op' => 'insert', 'payload' => ['element_type' => 'GlowplyElements\\SiteLogo', 'parent_id' => $slot]],
    ['op' => 'update', 'payload' => ['element_id' => $searches[0], 'properties' => ['content' => ['content' => ['placeholder' => $demo['text']['search_placeholder']]]]]],
]]);
$out['header'] = $hid;

// 5. Footer: store name and line, two link columns, on the Footer colour. (No social icons: the library's glowply-elements has no SocialIcons element.)
$f = $run('breakdance/create-template', ['title' => 'Beit — الفوتر', 'post_type' => 'breakdance_footer', 'template_type' => 'everywhere', 'rule_groups' => []]);
$fid = (int) $f['post_id'];
$html($fid, <<<'HTML'
<footer class="beit-footer">
  <div class="beit-footer-inner">
    <div class="beit-footer-brand">
      <p class="beit-footer-name" bd-bind="site_title"></p>
      <p class="beit-footer-text">{{footer_line}}</p>
    </div>
    <div class="beit-footer-col">
      <p class="beit-footer-head">تسوّق</p>
      <a class="beit-footer-link" href="/">الرئيسية</a>
      <a class="beit-footer-link" href="/shop/">كل المنتجات</a>
    </div>
    <div class="beit-footer-col">
      <p class="beit-footer-head">حسابك</p>
      <a class="beit-footer-link" href="/my-account/">حسابي</a>
      <a class="beit-footer-link" href="/cart/">السلة</a>
      <a class="beit-footer-link" href="/checkout/">إتمام الطلب</a>
    </div>
  </div>
</footer>
<style>
.beit-footer { width: 100%; background: var(--bde-palette-footer); direction: rtl; }
.beit-footer-inner { display: grid; grid-template-columns: minmax(0, 2fr) minmax(0, 1fr) minmax(0, 1fr); gap: 48px; width: 100%; max-width: 1280px; margin-inline: auto; padding: 56px 20px; text-align: start; }
.beit-footer-brand { display: flex; flex-direction: column; gap: 12px; max-width: 440px; }
.beit-footer-name { margin: 0; color: #FFFFFF; font-size: 20px; line-height: 1.6; font-weight: 700; }
.beit-footer-text { margin: 0; color: #FFFFFF; opacity: 0.75; font-size: 15px; line-height: 1.8; }
.beit-footer-col { display: flex; flex-direction: column; align-items: flex-start; gap: 10px; }
.beit-footer-head { margin: 0 0 4px; color: #FFFFFF; font-size: 15px; font-weight: 700; }
.beit-footer-link { color: #FFFFFF; opacity: 0.8; font-size: 15px; text-decoration: none; }
.beit-footer-link:hover { color: #FFFFFF; opacity: 1; }
@media (max-width: 767px) {
.beit-footer-inner { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 28px 20px; padding: 40px 20px; }
.beit-footer-brand { grid-column: 1 / -1; }
}
</style>
HTML);
$out['footer'] = $fid;

// 6. Single product: a wide 3:2 gallery (whole photo, never cropped) beside a Surface details panel. The product wrapper puts its children in WooCommerce's div.product.
$p = $run('breakdance/create-template', ['title' => 'Beit — صفحة المنتج', 'template_type' => 'product', 'rule_groups' => [], 'priority' => 20]);
$ppid = (int) $p['post_id'];
$html($ppid, <<<'HTML'
<div class="beit-pdp-wrap">
  <div bd-woo="breadcrumbs" class="beit-crumbs"></div>
  <div bd-woo="product" class="beit-pdp">
    <div class="beit-pdp-media">
      <div bd-woo="gallery" class="beit-gallery"></div>
      <div bd-woo="gallery-thumbs" class="beit-thumbs"></div>
    </div>
    <div class="beit-pdp-info">
      <h1 bd-woo="title" class="beit-pdp-title"></h1>
      <div bd-woo="price" class="beit-pdp-price"></div>
      <div bd-woo="excerpt" class="beit-pdp-excerpt"></div>
      <div bd-woo="add-to-cart" class="beit-pdp-cart"></div>
      <div bd-woo="tabs" class="beit-pdp-tabs"></div>
    </div>
  </div>
  <div bd-woo="related-products" class="beit-products beit-related"></div>
</div>
<style>
.beit-pdp-wrap { display: flex; flex-direction: column; gap: 24px; width: 100%; max-width: 1280px; margin-inline: auto; padding: 28px 20px 64px; direction: rtl; text-align: start; }
.beit-crumbs { color: var(--bde-palette-text); font-size: 14px; }
.beit-pdp { width: 100%; }
.beit-pdp > .product { display: grid; grid-template-columns: minmax(0, 7fr) minmax(0, 5fr); gap: 48px; align-items: start; }
.beit-pdp-media { display: flex; flex-direction: column; gap: 12px; min-width: 0; }
.beit-gallery { aspect-ratio: 3 / 2; max-height: min(75vh, 620px); border-radius: 14px; overflow: hidden; background: var(--bde-palette-surface); }
.beit-gallery .bde-swiper__image { width: 100%; height: 100%; object-fit: contain; }
.beit-thumbs .swiper-slide { position: relative; width: 100%; aspect-ratio: 3 / 2; border-radius: 14px; overflow: hidden; opacity: 0.55; transition: opacity 0.2s; }
.beit-thumbs .bde-swiper__slide { position: absolute; inset: 0; display: block; }
.beit-thumbs .bde-swiper__image { width: 100%; height: 100%; object-fit: cover; }
.beit-thumbs .swiper-slide-thumb-active { opacity: 1; outline: 2px solid var(--bde-palette-text); outline-offset: -2px; }
.beit-pdp-info { display: flex; flex-direction: column; gap: 18px; min-width: 0; padding: 32px; border-radius: 14px; background: var(--bde-palette-surface); }
.beit-pdp-title { margin: 0; color: var(--bde-palette-text); font-size: 28px; line-height: 1.6; font-weight: 700; }
.beit-pdp-info .beit-pdp-title { text-align: start; }
.beit-pdp-price { color: var(--bde-palette-text); font-size: 24px; font-weight: 700; }
.beit-pdp-price .price { flex-wrap: wrap; align-items: baseline; gap: 4px 12px; }
.beit-pdp-price .price del { opacity: 0.55; font-size: 17px; font-weight: 400; }
.beit-pdp-excerpt { color: var(--bde-palette-text); font-size: 16px; line-height: 1.8; }
.beit-related { margin-top: 32px; }
.beit-related.breakdance-woocommerce section.related.products > h2 { text-align: start; }
.beit-related.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 4; }
.beit-pdp-cart form.cart:not(.variations_form) { display: flex; flex-wrap: wrap; align-items: stretch; gap: 12px; }
.beit-pdp-cart .woocommerce-variation-add-to-cart { display: flex; flex-wrap: wrap; align-items: stretch; gap: 12px; }
.beit-pdp-cart .single_add_to_cart_button { flex: 1 1 200px; max-width: 360px; justify-content: center; }
.beit-pdp-tabs .bde-accordion__button { text-align: start; }
.beit-pdp-tabs .bde-accordion .bde-accordion__panel-content { text-align: start; }
@media (max-width: 1023px) {
.beit-pdp > .product { gap: 28px; }
.beit-pdp-info { padding: 24px; }
.beit-related.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 2; }
}
@media (max-width: 767px) {
.beit-pdp-wrap { gap: 16px; padding: 16px 20px 40px; }
.beit-pdp > .product { grid-template-columns: minmax(0, 1fr); gap: 18px; }
.beit-pdp-info { gap: 14px; padding: 20px 18px; }
.beit-pdp-title { font-size: 22px; }
.beit-pdp-price { font-size: 20px; }
.beit-pdp-excerpt { font-size: 15px; }
}
</style>
HTML);
$out['product'] = $ppid;

// 7. Shop and every product archive: a title over a divider, then roomy 3-column cards.
$sh = $run('breakdance/create-template', ['title' => 'Beit — صفحة المتجر', 'template_type' => 'all-product-archives', 'rule_groups' => [], 'priority' => 10]);
$sid = (int) $sh['post_id'];
$html($sid, <<<'HTML'
<div class="beit-shop">
  <div class="beit-shop-head">
    <div bd-woo="breadcrumbs" class="beit-crumbs"></div>
    <h1 class="beit-shop-title" bd-bind="archive_title" bd-params='{"disable_prefix":"true"}'></h1>
  </div>
  <div bd-woo="shop" class="beit-products beit-shop-grid"></div>
</div>
<style>
.beit-shop { display: flex; flex-direction: column; gap: 28px; width: 100%; max-width: 1280px; margin-inline: auto; padding: 28px 20px 64px; direction: rtl; text-align: start; }
.beit-shop-head { display: flex; flex-direction: column; gap: 6px; padding-bottom: 20px; border-bottom: 1px solid rgba(0, 0, 0, 0.1); }
.beit-shop-title { margin: 0; color: var(--bde-palette-text); font-size: 32px; line-height: 1.6; font-weight: 700; }
.beit-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 3; }
@media (max-width: 1023px) {
.beit-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 2; }
}
@media (max-width: 767px) {
.beit-shop { gap: 18px; padding: 16px 20px 40px; }
.beit-shop-head { padding-bottom: 14px; }
.beit-shop-title { font-size: 24px; }
}
</style>
HTML);
$out['shop'] = $sid;

// 8. Cart, checkout and account: builder pages, so the design library exports them (stores delete their own before an import).
$pages = [
    'cart'       => ['السلة', 'EssentialElements\\Woopageshoppingcart'],
    'checkout'   => ['إتمام الطلب', 'EssentialElements\\Woopagecheckout'],
    'my-account' => ['حسابي', 'EssentialElements\\Woopageaccount'],
];
$style = <<<'CSS'
<style>
.beit-page { display: flex; flex-direction: column; gap: 28px; width: 100%; max-width: 1280px; margin-inline: auto; padding: 28px 20px 64px; direction: rtl; text-align: start; }
.beit-page-title { margin: 0; padding-bottom: 20px; border-bottom: 1px solid rgba(0, 0, 0, 0.1); color: var(--bde-palette-text); font-size: 32px; line-height: 1.6; font-weight: 700; }
.beit-page-slot { width: 100%; }
@media (max-width: 767px) {
.beit-page { gap: 18px; padding: 16px 20px 40px; }
.beit-page-title { padding-bottom: 14px; font-size: 24px; }
}
</style>
CSS;
foreach ($pages as $slug => [$title, $element]) {
    $wpid = (int) get_page_by_path($slug)->ID;
    if (get_post_meta($wpid, '_breakdance_data', true)) {
        $out[$slug] = [$wpid, 'already a builder page'];
        continue;
    }
    // WooCommerce's block markup would travel with the page; Glowply stores use the classic checkout.
    wp_update_post(['ID' => $wpid, 'post_content' => '']);
    $html($wpid, '<div class="beit-page"><h1 class="beit-page-title">' . $title . '</h1><div class="beit-page-slot"></div></div>' . $style);
    $style = '';
    $pslot = $byClass($wpid, 'beit-page-slot');
    $run('breakdance/edit-post', ['post_id' => $wpid, 'operations' => [['op' => 'insert', 'payload' => ['element_type' => $element, 'parent_id' => $pslot]]]]);
    $out[$slug] = $wpid;
}

$out['warnings'] = $warnings;
echo wp_json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
