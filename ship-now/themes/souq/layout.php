<?php
/**
 * «سوق» layout step. Runs on the demo's library subsite through WP-CLI
 * (`eval`) after tools/demo-data.php, with `$demo` set by build-demo.js
 * (its `text` keys are listed in theme.json). Photo ids come from the
 * glowply_demo_build option the data step saved.
 *
 * Builds the empty-state block, the home page (6 root Sections, 1280px wide),
 * header (wide search + category menu), footer, single product and shop
 * templates, and turns cart / checkout / my-account into builder pages so the
 * design library exports them. Every class carries the subsite's css_prefix,
 * which Breakdance derives from the site title, so demo titles are "Souq" and
 * slugs start with "souq-".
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
foreach (['hero', 'side_1', 'side_2'] as $role) {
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
// Every home Section is 1280px wide (Breakdance's default is 1120), so the dense grids get room.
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

// 1. Empty state for product rows (tools/empty-states.php rebuilds it with visitor and owner parts).
$blk = $run('breakdance/create-reusable-global-block', ['title' => 'Souq — صف منتجات فاضي', 'preview' => ['width' => 900]]);
$blockId = (int) $blk['post_id'];
$html($blockId, <<<'HTML'
<p class="souq-empty">{{empty_state}}</p>
<style>
.souq-empty { margin: 0; padding: 24px; width: 100%; text-align: center; direction: rtl; color: var(--bde-palette-text); opacity: 0.7; font-size: 15px; }
</style>
HTML);
$out['empty_block'] = $blockId;

// 2. Home page and its root Sections.
$page = $run('breakdance/create-post', ['title' => 'الرئيسية', 'status' => 'publish', 'post_type' => 'page']);
$pid = (int) $page['post_id'];
$out['home'] = $pid;
$s = $run('breakdance/edit-post', ['post_id' => $pid, 'operations' => [
    $section('var(--bde-palette-accent)', 8, 8),
    $section('var(--bde-background-color)', 24, 12),
    $section('var(--bde-background-color)', 32, 20),
    $section('var(--bde-palette-surface)', 40, 24),
    $section('var(--bde-background-color)', 40, 24),
    $section('var(--bde-palette-surface)', 32, 20),
]]);
$ids = array_column($s['results'], 'element_id');
$out['sections'] = $ids;

$sections = [
<<<'HTML'
<div class="souq-strip"><p class="souq-strip-text">{{strip}}</p></div>
<style>
.souq-strip { width: 100%; direction: rtl; text-align: center; }
.souq-strip-text { margin: 0; color: var(--bde-palette-text); font-size: 13px; font-weight: 500; line-height: 1.6; }
</style>
HTML,
<<<'HTML'
<div class="souq-banners">
  <a class="souq-banner-main" href="/shop/">
    <img class="souq-banner-img" src="https://glowplylibrary.com/wp-includes/images/media/default.svg" alt="">
    <div class="souq-banner-shade"></div>
    <div class="souq-banner-body">
      <p class="souq-banner-eyebrow">{{hero_eyebrow}}</p>
      <h1 class="souq-banner-title">{{hero_title}}</h1>
      <p class="souq-banner-lead">{{hero_lead}}</p>
      <span class="souq-btn">{{hero_button}}</span>
    </div>
  </a>
  <div class="souq-banner-side">
    <a class="souq-banner-small" href="/shop/">
      <img class="souq-banner-img" src="https://glowplylibrary.com/wp-includes/images/media/default.svg" alt="">
      <div class="souq-banner-fade"></div>
      <div class="souq-banner-small-body"><h2 class="souq-banner-small-title">{{side_1_title}}</h2><p class="souq-banner-small-text">{{side_1_text}}</p></div>
    </a>
    <a class="souq-banner-small" href="/shop/">
      <img class="souq-banner-img" src="https://glowplylibrary.com/wp-includes/images/media/default.svg" alt="">
      <div class="souq-banner-fade"></div>
      <div class="souq-banner-small-body"><h2 class="souq-banner-small-title">{{side_2_title}}</h2><p class="souq-banner-small-text">{{side_2_text}}</p></div>
    </a>
  </div>
</div>
<style>
.souq-banners { display: grid; grid-template-columns: minmax(0, 2fr) minmax(0, 1fr); gap: 16px; width: 100%; direction: rtl; text-align: start; }
.souq-banner-main { position: relative; display: flex; align-items: center; min-height: 420px; border-radius: 8px; overflow: hidden; background: var(--bde-palette-footer); text-decoration: none; }
.souq-banner-img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: center; }
.souq-banner-shade { position: absolute; inset: 0; background: linear-gradient(to left, rgba(0, 0, 0, 0.66) 0%, rgba(0, 0, 0, 0.38) 45%, rgba(0, 0, 0, 0) 78%); }
.souq-banner-body { position: relative; display: flex; flex-direction: column; align-items: flex-start; gap: 12px; max-width: 520px; padding: 40px; }
.souq-banner-eyebrow { margin: 0; color: #FFFFFF; opacity: 0.85; font-size: 14px; font-weight: 500; }
.souq-banner-title { margin: 0; color: #FFFFFF; font-size: 40px; line-height: 1.3; font-weight: 700; }
.souq-banner-lead { margin: 0; color: #FFFFFF; opacity: 0.9; font-size: 16px; line-height: 1.7; }
.souq-btn { display: inline-flex; align-items: center; justify-content: center; margin-top: 6px; padding: 12px 26px; border-radius: 8px; background: var(--bde-palette-button); color: #FFFFFF; font-size: 15px; font-weight: 600; }
.souq-banner-main:hover .souq-btn { background: var(--bde-palette-footer); }
.souq-banner-side { display: grid; grid-template-rows: minmax(0, 1fr) minmax(0, 1fr); gap: 16px; min-width: 0; }
.souq-banner-small { position: relative; display: flex; align-items: flex-end; min-height: 202px; border-radius: 8px; overflow: hidden; background: var(--bde-palette-footer); text-decoration: none; }
.souq-banner-fade { position: absolute; inset: 0; background: linear-gradient(to top, rgba(0, 0, 0, 0.64) 0%, rgba(0, 0, 0, 0.22) 50%, rgba(0, 0, 0, 0) 75%); }
.souq-banner-small-body { position: relative; display: flex; flex-direction: column; gap: 2px; padding: 16px 20px; }
.souq-banner-small-title { margin: 0; color: #FFFFFF; font-size: 22px; line-height: 1.35; font-weight: 700; }
.souq-banner-small-text { margin: 0; color: #FFFFFF; opacity: 0.88; font-size: 14px; line-height: 1.6; }
@media (max-width: 1023px) {
.souq-banners { grid-template-columns: minmax(0, 1fr); gap: 12px; }
.souq-banner-main { min-height: 340px; }
.souq-banner-side { grid-template-rows: none; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 12px; }
.souq-banner-small { min-height: 170px; }
}
@media (max-width: 767px) {
.souq-banners { gap: 8px; }
.souq-banner-main { min-height: 200px; }
.souq-banner-shade { background: linear-gradient(to left, rgba(0, 0, 0, 0.72) 0%, rgba(0, 0, 0, 0.45) 60%, rgba(0, 0, 0, 0.2) 100%); }
.souq-banner-body { gap: 8px; max-width: 280px; padding: 20px 18px; }
.souq-banner-eyebrow { display: none; }
.souq-banner-title { font-size: 25px; }
.souq-banner-lead { font-size: 14px; line-height: 1.6; }
.souq-btn { margin-top: 2px; padding: 9px 18px; font-size: 14px; }
.souq-banner-side { gap: 8px; }
.souq-banner-small { min-height: 96px; }
.souq-banner-small-body { padding: 10px 12px; }
.souq-banner-small-title { font-size: 15px; }
.souq-banner-small-text { display: none; }
}
</style>
HTML,
<<<'HTML'
<div class="souq-block">
  <div class="souq-head"><h2 class="souq-h2">{{cats_title}}</h2><a class="souq-link" href="/shop/">{{see_all}}</a></div>
  <div class="souq-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="8" bd-orderby="name" bd-loop-name="Souq category tile">
    <a class="souq-cat" bd-href="term_permalink">
      <img class="souq-cat-img" bd-src="woocommerce_category_image" bd-alt="term_name">
      <span class="souq-cat-name" bd-bind="term_name"></span>
    </a>
  </div>
</div>
<style>
.souq-block { display: flex; flex-direction: column; gap: 20px; width: 100%; direction: rtl; text-align: start; }
.souq-head { display: flex; justify-content: space-between; align-items: center; gap: 16px; padding-bottom: 12px; border-bottom: 1px solid rgba(0, 0, 0, 0.1); }
.souq-h2 { margin: 0; color: var(--bde-palette-text); font-size: 24px; line-height: 1.35; font-weight: 700; }
.souq-link { color: var(--bde-palette-text); font-size: 14px; font-weight: 600; text-decoration: underline; text-underline-offset: 4px; white-space: nowrap; }
.souq-link:hover { color: var(--bde-palette-button); }
.souq-cat-grid { display: flex; flex-wrap: wrap; justify-content: center; gap: 16px; }
.souq-cat { display: flex; flex-direction: column; align-items: center; gap: 10px; flex: 1 1 120px; max-width: 200px; text-decoration: none; }
.souq-cat-img { display: block; width: 100%; aspect-ratio: 1 / 1; object-fit: cover; border-radius: 8px; background: var(--bde-palette-surface); }
.souq-cat-name { color: var(--bde-palette-text); font-size: 15px; line-height: 1.4; font-weight: 600; text-align: center; }
.souq-cat:hover .souq-cat-name { color: var(--bde-palette-button); }
@media (max-width: 1023px) {
.souq-cat { flex: 0 0 calc(25% - 12px); max-width: none; }
}
@media (max-width: 767px) {
.souq-block { gap: 14px; }
.souq-head { padding-bottom: 10px; }
.souq-h2 { font-size: 19px; }
.souq-link { font-size: 13px; }
.souq-cat-grid { gap: 12px 8px; }
.souq-cat { flex: 0 0 calc(25% - 6px); gap: 6px; }
.souq-cat-name { font-size: 12px; }
}
</style>
HTML,
<<<'HTML'
<div class="souq-block">
  <div class="souq-head"><h2 class="souq-h2">{{featured_title}}</h2><a class="souq-link" href="/shop/">{{see_all}}</a></div>
  <div bd-woo="products" class="souq-products"></div>
</div>
<style>
.souq-products { width: 100%; }
.souq-products.breakdance-woocommerce { --bde-woo-products-list-gap: 16px; }
.souq-products.breakdance-woocommerce ul.products li.product { padding: 10px; border: 1px solid rgba(0, 0, 0, 0.08); border-radius: 8px; background: var(--bde-background-color); }
.souq-products.breakdance-woocommerce ul.products li.product .bde-woo-product-image { border-radius: 8px; overflow: hidden; background: var(--bde-palette-surface); }
.souq-products.breakdance-woocommerce ul.products li.product .bde-woo-product-image img { aspect-ratio: 1 / 1; object-fit: cover; width: 100%; }
.souq-products.breakdance-woocommerce ul.products li.product .woocommerce-loop-product__title { margin: 10px 0 6px; color: var(--bde-palette-text); font-size: 14px; line-height: 1.5; font-weight: 500; }
.souq-products.breakdance-woocommerce ul.products li.product h2.woocommerce-loop-product__title { text-align: start; }
.souq-products.breakdance-woocommerce ul.products li.product .price { flex-wrap: wrap; align-items: baseline; gap: 2px 8px; color: var(--bde-palette-text); font-size: 16px; font-weight: 700; }
.souq-products.breakdance-woocommerce ul.products li.product .price del { opacity: 0.55; font-size: 13px; font-weight: 400; }
.souq-products.breakdance-woocommerce ul.products li.product .bde-woo-product-footer { margin-top: auto; padding-top: 10px; }
.souq-products.breakdance-woocommerce ul.products li.product .button { width: 100%; justify-content: center; padding: 10px 12px; border-radius: 8px; font-size: 14px; }
@media (max-width: 767px) {
.souq-products.breakdance-woocommerce { --bde-woo-products-list-gap: 10px; }
.souq-products.breakdance-woocommerce ul.products li.product { padding: 8px; }
.souq-products.breakdance-woocommerce ul.products li.product .woocommerce-loop-product__title { font-size: 13px; }
.souq-products.breakdance-woocommerce ul.products li.product .price { font-size: 15px; }
.souq-products.breakdance-woocommerce ul.products li.product .button { padding: 8px 10px; font-size: 13px; }
}
</style>
HTML,
<<<'HTML'
<div class="souq-block">
  <div class="souq-sale">
    <div class="souq-sale-card">
      <p class="souq-sale-tag">{{sale_tag}}</p>
      <h2 class="souq-sale-title">{{sale_title}}</h2>
      <p class="souq-sale-text">{{sale_text}}</p>
      <a class="souq-sale-link" href="/shop/">{{sale_button}}</a>
    </div>
    <div bd-woo="products" class="souq-products"></div>
  </div>
</div>
<style>
.souq-sale { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 4fr); gap: 16px; align-items: stretch; width: 100%; }
.souq-sale-card { display: flex; flex-direction: column; align-items: flex-start; justify-content: center; gap: 10px; padding: 24px 20px; border-radius: 8px; background: var(--bde-palette-footer); }
.souq-sale-tag { margin: 0; padding: 4px 12px; border-radius: 8px; background: var(--bde-palette-accent); color: var(--bde-palette-text); font-size: 13px; font-weight: 700; }
.souq-sale-title { margin: 0; color: #FFFFFF; font-size: 24px; line-height: 1.4; font-weight: 700; }
.souq-sale-text { margin: 0; color: #FFFFFF; opacity: 0.8; font-size: 14px; line-height: 1.7; }
.souq-sale-link { margin-top: 4px; color: #FFFFFF; font-size: 14px; font-weight: 600; text-decoration: underline; text-underline-offset: 4px; }
.souq-sale-link:hover { color: #FFFFFF; opacity: 0.8; }
@media (max-width: 1023px) {
.souq-sale { grid-template-columns: minmax(0, 1fr); }
.souq-sale-card { padding: 20px; }
}
@media (max-width: 767px) {
.souq-sale { gap: 12px; }
.souq-sale-card { gap: 6px; padding: 16px; }
.souq-sale-title { font-size: 19px; }
.souq-sale-text { font-size: 13px; }
}
</style>
HTML,
<<<'HTML'
<div class="souq-benefits">
  <div class="souq-benefit">
    <div class="souq-benefit-badge"><svg class="souq-benefit-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 7h12l-1 13H7L6 7z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg></div>
    <div class="souq-benefit-body"><h3 class="souq-benefit-title">{{trust_1_title}}</h3><p class="souq-benefit-text">{{trust_1_text}}</p></div>
  </div>
  <div class="souq-benefit">
    <div class="souq-benefit-badge"><svg class="souq-benefit-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 18l1.5-4A7 7 0 1 1 9 19z"/><path d="M9 11h6"/></svg></div>
    <div class="souq-benefit-body"><h3 class="souq-benefit-title">{{trust_2_title}}</h3><p class="souq-benefit-text">{{trust_2_text}}</p></div>
  </div>
  <div class="souq-benefit">
    <div class="souq-benefit-badge"><svg class="souq-benefit-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M9 14l-4-4 4-4"/><path d="M5 10h9a5 5 0 0 1 0 10h-2"/></svg></div>
    <div class="souq-benefit-body"><h3 class="souq-benefit-title">{{trust_3_title}}</h3><p class="souq-benefit-text">{{trust_3_text}}</p></div>
  </div>
  <div class="souq-benefit">
    <div class="souq-benefit-badge"><svg class="souq-benefit-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="6"/><path d="M20 20l-4.5-4.5"/></svg></div>
    <div class="souq-benefit-body"><h3 class="souq-benefit-title">{{trust_4_title}}</h3><p class="souq-benefit-text">{{trust_4_text}}</p></div>
  </div>
</div>
<style>
.souq-benefits { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; width: 100%; direction: rtl; text-align: start; }
.souq-benefit { display: flex; align-items: flex-start; gap: 12px; padding: 18px; border-radius: 8px; background: var(--bde-background-color); }
.souq-benefit-badge { display: flex; align-items: center; justify-content: center; flex-shrink: 0; width: 44px; height: 44px; border-radius: 8px; background: var(--bde-palette-accent); color: var(--bde-palette-text); }
.souq-benefit-svg { width: 22px; height: 22px; }
.souq-benefit-badge .souq-benefit-svg svg { width: 100%; height: 100%; }
.souq-benefit-body { display: flex; flex-direction: column; gap: 4px; min-width: 0; }
.souq-benefit-title { margin: 0; color: var(--bde-palette-text); font-size: 16px; line-height: 1.4; font-weight: 700; }
.souq-benefit-text { margin: 0; color: var(--bde-palette-text); opacity: 0.75; font-size: 14px; line-height: 1.6; }
@media (max-width: 1023px) {
.souq-benefits { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
}
@media (max-width: 767px) {
.souq-benefits { gap: 8px; }
.souq-benefit { flex-direction: column; gap: 8px; padding: 14px; }
.souq-benefit-badge { width: 38px; height: 38px; }
.souq-benefit-title { font-size: 14px; }
.souq-benefit-text { font-size: 13px; }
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
$row = function ($show, $count, $base, $tablet) use ($blockId) {
    return [
        'content' => ['content' => ['show_products' => $show, 'product_count' => $count, 'order_by' => 'date', 'advanced' => ['when_empty' => $blockId]]],
        'design' => ['layout' => ['products_per_row' => ['breakpoint_base' => $base, 'breakpoint_tablet_portrait' => $tablet, 'breakpoint_phone_landscape' => 2]]],
    ];
};
$run('breakdance/edit-post', ['post_id' => $pid, 'operations' => [
    ['op' => 'update', 'payload' => ['element_id' => $images[0], 'properties' => $photo($build['photos']['hero'], true)]],
    ['op' => 'update', 'payload' => ['element_id' => $images[1], 'properties' => $photo($build['photos']['side_1'])]],
    ['op' => 'update', 'payload' => ['element_id' => $images[2], 'properties' => $photo($build['photos']['side_2'])]],
    ['op' => 'update', 'payload' => ['element_id' => $rows[0], 'properties' => $row('featured', 10, 5, 3)]],
    ['op' => 'update', 'payload' => ['element_id' => $rows[1], 'properties' => $row('sale', 8, 4, 3)]],
]]);
$run('breakdance/set-home-page', ['post_id' => $pid]);

// 4. Header: logo, wide search, account and mini cart; a category menu below. On phones the search takes its own row.
$h = $run('breakdance/create-template', ['title' => 'Souq — الهيدر', 'post_type' => 'breakdance_header', 'template_type' => 'everywhere', 'rule_groups' => []]);
$hid = (int) $h['post_id'];
$html($hid, <<<'HTML'
<header class="souq-header">
  <div class="souq-header-row">
    <div class="souq-logo-slot"></div>
    <div bd-woo="search" class="souq-search"></div>
    <div class="souq-header-tools">
      <a class="souq-account" href="/my-account/"><svg class="souq-account-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg><span class="souq-account-label">حسابي</span></a>
      <div bd-woo="mini-cart" class="souq-cart"></div>
    </div>
  </div>
  <nav class="souq-catnav">
    <div class="souq-catnav-row">
      <a class="souq-catnav-all" href="/shop/"><svg class="souq-catnav-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h16"/><path d="M4 12h16"/><path d="M4 18h16"/></svg><span class="souq-catnav-all-label">كل المنتجات</span></a>
      <div class="souq-catnav-list" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="8" bd-orderby="name" bd-loop-name="Souq header category link">
        <a class="souq-catnav-link" bd-href="term_permalink"><span class="souq-catnav-name" bd-bind="term_name"></span></a>
      </div>
    </div>
  </nav>
</header>
<style>
.souq-header { width: 100%; background: var(--bde-background-color); border-bottom: 1px solid rgba(0, 0, 0, 0.1); direction: rtl; }
.souq-header-row { display: flex; align-items: center; gap: 24px; width: 100%; max-width: 1280px; margin-inline: auto; padding: 14px 20px; }
.souq-logo-slot { display: flex; align-items: center; flex-shrink: 0; }
.souq-logo-slot .glogo-img { max-height: 56px; object-fit: contain; }
.souq-search { flex: 1 1 auto; min-width: 0; max-width: 720px; }
.souq-search .bde-search-form-v2__form .bde-search-form-v2__field { height: 46px; padding-block: 0; padding-inline: 16px 60px; border: 2px solid var(--bde-palette-button); border-radius: 8px; background: var(--bde-background-color); color: var(--bde-palette-text); font-size: 15px; }
.souq-search .bde-search-form-v2__form .bde-search-form-v2__field:focus { border-color: var(--bde-palette-text); }
.souq-search .bde-search-form-v2__form .bde-search-form-v2__button { top: 4px; bottom: 4px; left: 4px; right: auto; padding: 0 14px; border-radius: 6px; background: var(--bde-palette-button); color: #FFFFFF; font-size: 16px; }
.souq-search .bde-search-form-v2__form .bde-search-form-v2__button:hover { background: var(--bde-palette-footer); color: #FFFFFF; }
.souq-header-tools { display: flex; align-items: center; gap: 18px; flex-shrink: 0; margin-inline-start: auto; }
.souq-account { display: flex; align-items: center; gap: 8px; color: var(--bde-palette-text); font-size: 14px; font-weight: 500; text-decoration: none; white-space: nowrap; }
.souq-account:hover { color: var(--bde-palette-button); }
.souq-account-svg { width: 24px; height: 24px; }
.souq-account .souq-account-svg svg { width: 100%; height: 100%; }
.souq-catnav { width: 100%; border-top: 1px solid rgba(0, 0, 0, 0.06); }
.souq-catnav-row { display: flex; align-items: center; gap: 28px; width: 100%; max-width: 1280px; margin-inline: auto; padding: 0 20px; overflow-x: auto; scrollbar-width: none; }
.souq-catnav-all { display: flex; align-items: center; gap: 8px; flex-shrink: 0; padding: 11px 0; color: var(--bde-palette-text); font-size: 14px; font-weight: 700; text-decoration: none; white-space: nowrap; }
.souq-catnav-all:hover { color: var(--bde-palette-button); }
.souq-catnav-svg { width: 18px; height: 18px; }
.souq-catnav-all .souq-catnav-svg svg { width: 100%; height: 100%; }
.souq-catnav-list { display: flex; align-items: center; gap: 28px; flex-shrink: 0; }
.souq-catnav-link { display: flex; padding: 11px 0; text-decoration: none; }
.souq-catnav-name { color: var(--bde-palette-text); font-size: 14px; font-weight: 500; white-space: nowrap; }
.souq-catnav-link:hover .souq-catnav-name { color: var(--bde-palette-button); }
.souq-cart .bde-mini-cart-toggle { gap: 8px; }
.souq-cart .bde-mini-cart-toggle__counter { margin: 0; }
.souq-cart .bde-mini-cart-toggle__subtotal { margin: 0; }
@media (max-width: 767px) {
.souq-header-row { flex-wrap: wrap; gap: 10px 14px; padding: 10px 20px; }
.souq-logo-slot { order: 1; }
.souq-logo-slot .glogo-img { max-height: 44px; }
.souq-header-tools { order: 2; gap: 14px; }
.souq-search { order: 3; flex-basis: 100%; max-width: none; }
.souq-search .bde-search-form-v2__form .bde-search-form-v2__field { height: 42px; font-size: 14px; }
.souq-account-label { display: none; }
.souq-catnav-row { gap: 22px; }
.souq-catnav-list { gap: 22px; }
.souq-catnav-all { padding: 9px 0; font-size: 13px; }
.souq-catnav-link { padding: 9px 0; }
.souq-catnav-name { font-size: 13px; }
}
</style>
HTML);
$slot = $byClass($hid, 'souq-logo-slot');
$htree = $run('breakdance/get-post-tree', ['post_id' => $hid]);
$searches = []; $find($htree['root'], 'EssentialElements\\SearchFormV2', $searches);
$run('breakdance/edit-post', ['post_id' => $hid, 'operations' => [
    ['op' => 'insert', 'payload' => ['element_type' => 'GlowplyElements\\SiteLogo', 'parent_id' => $slot]],
    ['op' => 'update', 'payload' => ['element_id' => $searches[0], 'properties' => ['content' => ['content' => ['placeholder' => $demo['text']['search_placeholder']]]]]],
]]);
$out['header'] = $hid;

// 5. Footer: store name and line, two link columns, on the Footer colour. (No social icons: the library's glowply-elements has no SocialIcons element.)
$f = $run('breakdance/create-template', ['title' => 'Souq — الفوتر', 'post_type' => 'breakdance_footer', 'template_type' => 'everywhere', 'rule_groups' => []]);
$fid = (int) $f['post_id'];
$html($fid, <<<'HTML'
<footer class="souq-footer">
  <div class="souq-footer-inner">
    <div class="souq-footer-brand">
      <p class="souq-footer-name" bd-bind="site_title"></p>
      <p class="souq-footer-text">{{footer_line}}</p>
    </div>
    <div class="souq-footer-col">
      <p class="souq-footer-head">تسوّق</p>
      <a class="souq-footer-link" href="/">الرئيسية</a>
      <a class="souq-footer-link" href="/shop/">كل المنتجات</a>
    </div>
    <div class="souq-footer-col">
      <p class="souq-footer-head">حسابك</p>
      <a class="souq-footer-link" href="/my-account/">حسابي</a>
      <a class="souq-footer-link" href="/cart/">السلة</a>
      <a class="souq-footer-link" href="/checkout/">إتمام الطلب</a>
    </div>
  </div>
</footer>
<style>
.souq-footer { width: 100%; background: var(--bde-palette-footer); direction: rtl; }
.souq-footer-inner { display: grid; grid-template-columns: minmax(0, 2fr) minmax(0, 1fr) minmax(0, 1fr); gap: 40px; width: 100%; max-width: 1280px; margin-inline: auto; padding: 48px 20px; text-align: start; }
.souq-footer-brand { display: flex; flex-direction: column; gap: 10px; max-width: 420px; }
.souq-footer-name { margin: 0; color: #FFFFFF; font-size: 20px; line-height: 1.4; font-weight: 700; }
.souq-footer-text { margin: 0; color: #FFFFFF; opacity: 0.75; font-size: 14px; line-height: 1.8; }
.souq-footer-col { display: flex; flex-direction: column; align-items: flex-start; gap: 10px; }
.souq-footer-head { margin: 0 0 4px; color: #FFFFFF; font-size: 15px; font-weight: 700; }
.souq-footer-link { color: #FFFFFF; opacity: 0.8; font-size: 14px; text-decoration: none; }
.souq-footer-link:hover { color: #FFFFFF; opacity: 1; }
@media (max-width: 767px) {
.souq-footer-inner { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 28px 20px; padding: 36px 20px; }
.souq-footer-brand { grid-column: 1 / -1; }
}
</style>
HTML);
$out['footer'] = $fid;

// 6. Single product: square photos beside a bordered details box. The product wrapper puts its children in WooCommerce's div.product.
$p = $run('breakdance/create-template', ['title' => 'Souq — صفحة المنتج', 'template_type' => 'product', 'rule_groups' => [], 'priority' => 20]);
$ppid = (int) $p['post_id'];
$html($ppid, <<<'HTML'
<div class="souq-pdp-wrap">
  <div bd-woo="breadcrumbs" class="souq-crumbs"></div>
  <div bd-woo="product" class="souq-pdp">
    <div class="souq-pdp-media">
      <div bd-woo="gallery" class="souq-gallery"></div>
      <div bd-woo="gallery-thumbs" class="souq-thumbs"></div>
    </div>
    <div class="souq-pdp-info">
      <h1 bd-woo="title" class="souq-pdp-title"></h1>
      <div bd-woo="price" class="souq-pdp-price"></div>
      <div bd-woo="excerpt" class="souq-pdp-excerpt"></div>
      <div bd-woo="add-to-cart" class="souq-pdp-cart"></div>
      <div bd-woo="tabs" class="souq-pdp-tabs"></div>
    </div>
  </div>
  <div bd-woo="related-products" class="souq-products souq-related"></div>
</div>
<style>
.souq-pdp-wrap { display: flex; flex-direction: column; gap: 20px; width: 100%; max-width: 1280px; margin-inline: auto; padding: 24px 20px 56px; direction: rtl; text-align: start; }
.souq-crumbs { color: var(--bde-palette-text); font-size: 13px; }
.souq-pdp { width: 100%; }
.souq-pdp > .product { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 40px; align-items: start; }
.souq-pdp-media { display: flex; flex-direction: column; gap: 10px; min-width: 0; }
.souq-gallery { aspect-ratio: 1 / 1; max-height: min(80vh, 620px); border: 1px solid rgba(0, 0, 0, 0.08); border-radius: 8px; overflow: hidden; background: var(--bde-palette-surface); }
.souq-thumbs .swiper-slide { position: relative; width: 100%; aspect-ratio: 1 / 1; border: 1px solid rgba(0, 0, 0, 0.08); border-radius: 8px; overflow: hidden; opacity: 0.6; transition: opacity 0.2s; }
.souq-thumbs .bde-swiper__slide { position: absolute; inset: 0; display: block; }
.souq-thumbs .bde-swiper__image { width: 100%; height: 100%; object-fit: cover; }
.souq-thumbs .swiper-slide-thumb-active { opacity: 1; border-color: var(--bde-palette-text); }
.souq-pdp-info { display: flex; flex-direction: column; gap: 16px; min-width: 0; padding: 24px; border: 1px solid rgba(0, 0, 0, 0.1); border-radius: 8px; }
.souq-pdp-title { margin: 0; color: var(--bde-palette-text); font-size: 28px; line-height: 1.4; font-weight: 700; }
.souq-pdp-info .souq-pdp-title { text-align: start; }
.souq-pdp-price { color: var(--bde-palette-text); font-size: 24px; font-weight: 700; }
.souq-pdp-price .price { flex-wrap: wrap; align-items: baseline; gap: 4px 10px; }
.souq-pdp-price .price del { opacity: 0.55; font-size: 17px; font-weight: 400; }
.souq-pdp-excerpt { color: var(--bde-palette-text); font-size: 15px; line-height: 1.8; }
.souq-related { margin-top: 24px; }
.souq-related.breakdance-woocommerce section.related.products > h2 { text-align: start; }
.souq-related.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 5; }
.souq-pdp-cart form.cart:not(.variations_form) { display: flex; flex-wrap: wrap; align-items: stretch; gap: 12px; }
.souq-pdp-cart .woocommerce-variation-add-to-cart { display: flex; flex-wrap: wrap; align-items: stretch; gap: 12px; }
.souq-pdp-cart .single_add_to_cart_button { flex: 1 1 200px; max-width: 360px; justify-content: center; }
.souq-pdp-tabs .bde-accordion__button { text-align: start; }
.souq-pdp-tabs .bde-accordion .bde-accordion__panel-content { text-align: start; }
@media (max-width: 1023px) {
.souq-related.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 3; }
}
@media (max-width: 767px) {
.souq-pdp-wrap { gap: 16px; padding: 16px 20px 40px; }
.souq-pdp > .product { grid-template-columns: minmax(0, 1fr); gap: 16px; }
.souq-pdp-info { padding: 16px; }
.souq-pdp-title { font-size: 22px; }
.souq-pdp-price { font-size: 20px; }
.souq-related.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 2; }
}
</style>
HTML);
$out['product'] = $ppid;

// 7. Shop and every product archive: a Surface title band over the dense grid.
$sh = $run('breakdance/create-template', ['title' => 'Souq — صفحة المتجر', 'template_type' => 'all-product-archives', 'rule_groups' => [], 'priority' => 10]);
$sid = (int) $sh['post_id'];
$html($sid, <<<'HTML'
<div class="souq-shop">
  <div class="souq-shop-head">
    <div bd-woo="breadcrumbs" class="souq-crumbs"></div>
    <h1 class="souq-shop-title" bd-bind="archive_title" bd-params='{"disable_prefix":"true"}'></h1>
  </div>
  <div bd-woo="shop" class="souq-products souq-shop-grid"></div>
</div>
<style>
.souq-shop { display: flex; flex-direction: column; gap: 20px; width: 100%; max-width: 1280px; margin-inline: auto; padding: 24px 20px 56px; direction: rtl; text-align: start; }
.souq-shop-head { display: flex; flex-direction: column; gap: 6px; padding: 20px 24px; border-radius: 8px; background: var(--bde-palette-surface); }
.souq-shop-title { margin: 0; color: var(--bde-palette-text); font-size: 28px; line-height: 1.35; font-weight: 700; }
.souq-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 5; }
@media (max-width: 1023px) {
.souq-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 3; }
}
@media (max-width: 767px) {
.souq-shop { gap: 16px; padding: 16px 20px 40px; }
.souq-shop-head { padding: 14px 16px; }
.souq-shop-title { font-size: 22px; }
.souq-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 2; }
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
.souq-page { display: flex; flex-direction: column; gap: 24px; width: 100%; max-width: 1280px; margin-inline: auto; padding: 24px 20px 56px; direction: rtl; text-align: start; }
.souq-page-title { margin: 0; padding: 20px 24px; border-radius: 8px; background: var(--bde-palette-surface); color: var(--bde-palette-text); font-size: 28px; line-height: 1.35; font-weight: 700; }
.souq-page-slot { width: 100%; }
@media (max-width: 767px) {
.souq-page { gap: 16px; padding: 16px 20px 40px; }
.souq-page-title { padding: 14px 16px; font-size: 22px; }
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
    $html($wpid, '<div class="souq-page"><h1 class="souq-page-title">' . $title . '</h1><div class="souq-page-slot"></div></div>' . $style);
    $style = '';
    $pslot = $byClass($wpid, 'souq-page-slot');
    $run('breakdance/edit-post', ['post_id' => $wpid, 'operations' => [['op' => 'insert', 'payload' => ['element_type' => $element, 'parent_id' => $pslot]]]]);
    $out[$slug] = $wpid;
}

$out['warnings'] = $warnings;
echo wp_json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
