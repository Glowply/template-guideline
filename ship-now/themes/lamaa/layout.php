<?php
/**
 * «لمعة» layout step. Runs on the demo's library subsite through WP-CLI
 * (`eval`) after tools/demo-data.php, with `$demo` set by build-demo.js
 * (its `text` keys are listed in theme.json). Photo ids come from the
 * glowply_demo_build option the data step saved.
 *
 * Builds the empty-state block, the home page (7 root Sections), header,
 * footer, single product and shop templates, and turns cart / checkout /
 * my-account into builder pages so the design library exports them.
 * Every class carries the subsite's css_prefix, which Breakdance derives
 * from the slug, so demo slugs start with "lamaa-".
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
if (empty($build['photos']['hero']) || empty($build['photos']['collection'])) {
    echo wp_json_encode(['error' => 'Run tools/demo-data.php first: no hero / collection photo ids saved.']);
    return;
}
$text = [];
foreach ($demo['text'] as $k => $v) {
    $text['{{' . $k . '}}'] = esc_html($v);
}
$fill = function ($html) use ($text) { return strtr($html, $text); };
$px = function ($n) { return ['number' => $n, 'unit' => 'px', 'style' => $n . 'px']; };
$section = function ($bg, $pad, $phonePad, $full = false) use ($px) {
    $design = [
        'background' => ['color' => $bg],
        'spacing' => ['padding' => [
            'breakpoint_base' => ['top' => $px($pad), 'bottom' => $px($pad)],
            'breakpoint_phone_landscape' => ['top' => $px($phonePad), 'bottom' => $px($phonePad)],
        ]],
    ];
    if ($full) {
        $design['size'] = ['width' => ['breakpoint_base' => 'full']];
        $design['spacing']['padding']['breakpoint_base'] += ['left' => $px(0), 'right' => $px(0)];
        $design['spacing']['padding']['breakpoint_phone_landscape'] += ['left' => $px(0), 'right' => $px(0)];
    }
    return ['op' => 'insert', 'payload' => ['element_type' => 'EssentialElements\\Section', 'properties' => ['design' => $design]]];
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

// 1. Empty state for product rows.
$blk = $run('breakdance/create-reusable-global-block', ['title' => 'Lamaa — صف منتجات فاضي', 'preview' => ['width' => 900]]);
$blockId = (int) $blk['post_id'];
$html($blockId, <<<'HTML'
<p class="lamaa-empty">{{empty_state}}</p>
<style>
.lamaa-empty { margin: 0; padding: 24px; width: 100%; text-align: center; direction: rtl; color: var(--bde-palette-text); opacity: 0.7; font-size: 15px; }
</style>
HTML);
$out['empty_block'] = $blockId;

// 2. Home page and its root Sections.
$page = $run('breakdance/create-post', ['title' => 'الرئيسية', 'status' => 'publish', 'post_type' => 'page']);
$pid = (int) $page['post_id'];
$out['home'] = $pid;
$s = $run('breakdance/edit-post', ['post_id' => $pid, 'operations' => [
    $section('var(--bde-palette-accent)', 10, 10),
    $section('var(--bde-palette-footer)', 0, 0, true),
    $section('var(--bde-background-color)', 72, 40),
    $section('var(--bde-background-color)', 40, 24),
    $section('var(--bde-palette-footer)', 88, 56),
    $section('var(--bde-palette-surface)', 72, 40),
    $section('var(--bde-background-color)', 64, 40),
]]);
$ids = array_column($s['results'], 'element_id');
$out['sections'] = $ids;

$sections = [
<<<'HTML'
<div class="lamaa-strip"><p class="lamaa-strip-text">{{strip}}</p></div>
<style>
.lamaa-strip { width: 100%; direction: rtl; text-align: center; }
.lamaa-strip-text { margin: 0; color: var(--bde-palette-text); font-size: 13px; font-weight: 500; }
</style>
HTML,
<<<'HTML'
<div class="lamaa-hero">
  <img class="lamaa-hero-img" src="https://glowplylibrary.com/wp-includes/images/media/default.svg" alt="">
  <div class="lamaa-hero-shade"></div>
  <div class="lamaa-hero-inner">
    <div class="lamaa-hero-text">
      <p class="lamaa-hero-eyebrow">{{hero_eyebrow}}</p>
      <h1 class="lamaa-hero-title">{{hero_title}}</h1>
      <p class="lamaa-hero-lead">{{hero_lead}}</p>
      <div class="lamaa-actions"><a class="lamaa-btn-light" href="/shop/">{{hero_button}}</a></div>
    </div>
  </div>
</div>
<style>
.lamaa-hero { position: relative; display: flex; align-items: center; width: 100%; min-height: 640px; overflow: hidden; direction: rtl; }
.lamaa-hero-img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: center; }
.lamaa-hero-shade { position: absolute; inset: 0; background: linear-gradient(to right, rgba(0, 0, 0, 0.74) 0%, rgba(0, 0, 0, 0.45) 45%, rgba(0, 0, 0, 0.05) 80%); }
.lamaa-hero-inner { position: relative; display: flex; justify-content: flex-end; width: 100%; max-width: 1200px; margin-inline: auto; padding: 96px 24px; }
.lamaa-hero-text { display: flex; flex-direction: column; gap: 18px; align-items: flex-start; max-width: 460px; text-align: start; }
.lamaa-hero-eyebrow { margin: 0; color: #FFFFFF; opacity: 0.8; font-size: 14px; font-weight: 500; }
.lamaa-hero-title { margin: 0; color: #FFFFFF; font-size: 64px; line-height: 1.3; font-weight: 400; }
.lamaa-hero-lead { margin: 0; color: #FFFFFF; opacity: 0.88; font-size: 17px; line-height: 1.8; }
.lamaa-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 8px; }
.lamaa-btn-light { display: inline-flex; align-items: center; justify-content: center; padding: 14px 30px; border: 1px solid #FFFFFF; border-radius: 2px; color: #FFFFFF; font-size: 15px; font-weight: 500; text-decoration: none; }
.lamaa-btn-light:hover { background: #FFFFFF; color: var(--bde-palette-text); }
@media (max-width: 767px) {
.lamaa-hero { align-items: flex-end; min-height: 62svh; }
.lamaa-hero-img { object-position: 70% center; }
.lamaa-hero-shade { background: linear-gradient(to top, rgba(0, 0, 0, 0.8) 0%, rgba(0, 0, 0, 0.4) 55%, rgba(0, 0, 0, 0.1) 100%); }
.lamaa-hero-inner { justify-content: flex-start; padding: 140px 16px 32px; }
.lamaa-hero-title { font-size: 42px; }
.lamaa-hero-lead { font-size: 16px; }
}
</style>
HTML,
<<<'HTML'
<div class="lamaa-block">
  <div class="lamaa-head"><div class="lamaa-head-text"><p class="lamaa-eyebrow">{{cats_eyebrow}}</p><h2 class="lamaa-h2">{{cats_title}}</h2></div></div>
  <div class="lamaa-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="6" bd-orderby="name" bd-loop-name="Lamaa category tile">
    <a class="lamaa-cat" bd-href="term_permalink">
      <img class="lamaa-cat-img" bd-src="woocommerce_category_image" bd-alt="term_name">
      <h3 class="lamaa-cat-name" bd-bind="term_name"></h3>
    </a>
  </div>
</div>
<style>
.lamaa-block { display: flex; flex-direction: column; gap: 32px; width: 100%; direction: rtl; text-align: start; }
.lamaa-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; }
.lamaa-head-text { display: flex; flex-direction: column; gap: 6px; }
.lamaa-eyebrow { margin: 0; color: var(--bde-palette-text); opacity: 0.65; font-size: 14px; font-weight: 500; }
.lamaa-h2 { margin: 0; color: var(--bde-palette-text); font-size: 42px; line-height: 1.3; font-weight: 400; }
.lamaa-cat-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; }
.lamaa-cat { display: flex; flex-direction: column; gap: 14px; text-decoration: none; }
.lamaa-cat-img { display: block; width: 100%; aspect-ratio: 4 / 5; object-fit: cover; border-radius: 2px; background: var(--bde-palette-surface); }
.lamaa-cat-name { margin: 0; color: var(--bde-palette-text); font-size: 26px; line-height: 1.3; font-weight: 400; }
.lamaa-cat:hover .lamaa-cat-name { color: var(--bde-palette-button); }
@media (max-width: 767px) {
.lamaa-block { gap: 20px; }
.lamaa-h2 { font-size: 32px; }
.lamaa-cat-grid { grid-template-columns: none; grid-auto-flow: column; grid-auto-columns: 68%; gap: 12px; overflow-x: auto; padding-bottom: 4px; }
.lamaa-cat-name { font-size: 22px; }
}
</style>
HTML,
<<<'HTML'
<div class="lamaa-collection">
  <div class="lamaa-collection-media"><img class="lamaa-collection-img" src="https://glowplylibrary.com/wp-includes/images/media/default.svg" alt=""></div>
  <div class="lamaa-collection-body">
    <div class="lamaa-head"><div class="lamaa-head-text"><p class="lamaa-eyebrow">{{collection_eyebrow}}</p><h2 class="lamaa-h2">{{collection_title}}</h2></div><a class="lamaa-link" href="/shop/">{{see_all}}</a></div>
    <div bd-woo="products" class="lamaa-products"></div>
  </div>
</div>
<style>
.lamaa-collection { display: grid; grid-template-columns: minmax(0, 5fr) minmax(0, 7fr); gap: 48px; align-items: start; width: 100%; direction: rtl; text-align: start; }
.lamaa-collection-media { width: 100%; }
.lamaa-collection-img { display: block; width: 100%; aspect-ratio: 4 / 5; object-fit: cover; border-radius: 2px; }
.lamaa-collection-body { display: flex; flex-direction: column; gap: 28px; min-width: 0; }
.lamaa-link { color: var(--bde-palette-text); font-size: 15px; font-weight: 500; text-decoration: underline; text-underline-offset: 6px; white-space: nowrap; }
.lamaa-link:hover { color: var(--bde-palette-button); }
.lamaa-products { width: 100%; }
.lamaa-products.breakdance-woocommerce ul.products li.product .bde-woo-product-image { border-radius: 2px; overflow: hidden; }
.lamaa-products.breakdance-woocommerce ul.products li.product .bde-woo-product-image img { aspect-ratio: 4 / 5; object-fit: cover; width: 100%; }
.lamaa-products.breakdance-woocommerce ul.products li.product .woocommerce-loop-product__title { color: var(--bde-palette-text); font-size: 20px; line-height: 1.35; font-weight: 400; }
.lamaa-products.breakdance-woocommerce ul.products li.product h2.woocommerce-loop-product__title { text-align: start; }
.lamaa-products.breakdance-woocommerce ul.products li.product .price { flex-wrap: wrap; align-items: baseline; gap: 2px 8px; color: var(--bde-palette-text); font-size: 15px; font-weight: 500; }
@media (max-width: 767px) {
.lamaa-collection { grid-template-columns: minmax(0, 1fr); gap: 24px; }
.lamaa-collection-img { aspect-ratio: 4 / 3; }
}
</style>
HTML,
<<<'HTML'
<div class="lamaa-quote">
  <h2 class="lamaa-quote-text">{{quote}}</h2>
  <p class="lamaa-quote-sub">{{quote_sub}}</p>
  <div class="lamaa-actions"><a class="lamaa-btn-light" href="/shop/">{{quote_button}}</a></div>
</div>
<style>
.lamaa-quote { display: flex; flex-direction: column; gap: 18px; align-items: center; width: 100%; max-width: 760px; margin-inline: auto; direction: rtl; text-align: center; }
.lamaa-quote-text { margin: 0; color: #FFFFFF; font-size: 46px; line-height: 1.35; font-weight: 400; }
.lamaa-quote-sub { margin: 0; color: #FFFFFF; opacity: 0.8; font-size: 17px; line-height: 1.8; }
@media (max-width: 767px) {
.lamaa-quote-text { font-size: 32px; }
.lamaa-quote-sub { font-size: 16px; }
}
</style>
HTML,
<<<'HTML'
<div class="lamaa-block">
  <div class="lamaa-head"><div class="lamaa-head-text"><p class="lamaa-eyebrow">{{sale_eyebrow}}</p><h2 class="lamaa-h2">{{sale_title}}</h2></div><a class="lamaa-link" href="/shop/">{{see_all}}</a></div>
  <div bd-woo="products" class="lamaa-products"></div>
</div>
HTML,
<<<'HTML'
<div class="lamaa-trust">
  <div class="lamaa-trust-item">
    <svg class="lamaa-trust-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="M6 7h12l-1 13H7L6 7z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg>
    <h3 class="lamaa-trust-title">{{trust_1_title}}</h3>
    <p class="lamaa-trust-text">{{trust_1_text}}</p>
  </div>
  <div class="lamaa-trust-item">
    <svg class="lamaa-trust-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="M4 18l1.5-4A7 7 0 1 1 9 19z"/><path d="M9 11h6"/></svg>
    <h3 class="lamaa-trust-title">{{trust_2_title}}</h3>
    <p class="lamaa-trust-text">{{trust_2_text}}</p>
  </div>
  <div class="lamaa-trust-item">
    <svg class="lamaa-trust-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="M9 14l-4-4 4-4"/><path d="M5 10h9a5 5 0 0 1 0 10h-2"/></svg>
    <h3 class="lamaa-trust-title">{{trust_3_title}}</h3>
    <p class="lamaa-trust-text">{{trust_3_text}}</p>
  </div>
</div>
<style>
.lamaa-trust { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 32px; width: 100%; direction: rtl; text-align: start; }
.lamaa-trust-item { display: flex; flex-direction: column; gap: 10px; padding-top: 24px; border-top: 1px solid rgba(0, 0, 0, 0.14); }
.lamaa-trust-icon { width: 28px; height: 28px; color: var(--bde-palette-text); }
.lamaa-trust-title { margin: 0; color: var(--bde-palette-text); font-size: 26px; line-height: 1.3; font-weight: 400; }
.lamaa-trust-text { margin: 0; color: var(--bde-palette-text); opacity: 0.75; font-size: 15px; line-height: 1.8; }
@media (max-width: 767px) {
.lamaa-trust { grid-template-columns: minmax(0, 1fr); gap: 16px; }
.lamaa-trust-title { font-size: 22px; }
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
$photo = function ($id) { return ['content' => ['image' => ['from' => 'media_library', 'media' => ['id' => $id], 'alt' => 'from_media_library']]]; };
$row = function ($show, $base, $tablet) use ($blockId) {
    return [
        'content' => ['content' => ['show_products' => $show, 'product_count' => 4, 'order_by' => 'date', 'advanced' => ['when_empty' => $blockId]]],
        'design' => ['layout' => ['products_per_row' => ['breakpoint_base' => $base, 'breakpoint_tablet_portrait' => $tablet, 'breakpoint_phone_landscape' => 2]]],
    ];
};
$run('breakdance/edit-post', ['post_id' => $pid, 'operations' => [
    ['op' => 'update', 'payload' => ['element_id' => $images[0], 'properties' => $photo($build['photos']['hero'])]],
    ['op' => 'update', 'payload' => ['element_id' => $images[1], 'properties' => $photo($build['photos']['collection'])]],
    ['op' => 'update', 'payload' => ['element_id' => $rows[0], 'properties' => $row('featured', 2, 2)]],
    ['op' => 'update', 'payload' => ['element_id' => $rows[1], 'properties' => $row('sale', 4, 3)]],
]]);
$run('breakdance/set-home-page', ['post_id' => $pid]);

// 4. Header: links, centred logo, search and mini cart.
$h = $run('breakdance/create-template', ['title' => 'Lamaa — الهيدر', 'post_type' => 'breakdance_header', 'template_type' => 'everywhere', 'rule_groups' => []]);
$hid = (int) $h['post_id'];
$html($hid, <<<'HTML'
<header class="lamaa-header">
  <div class="lamaa-header-row">
    <nav class="lamaa-nav">
      <a class="lamaa-nav-link" href="/">الرئيسية</a>
      <a class="lamaa-nav-link" href="/shop/">المتجر</a>
      <a class="lamaa-nav-link" href="/my-account/">حسابي</a>
    </nav>
    <div class="lamaa-logo-slot"></div>
    <div class="lamaa-header-tools">
      <div bd-woo="search" class="lamaa-search"></div>
      <div bd-woo="mini-cart" class="lamaa-cart"></div>
    </div>
  </div>
</header>
<style>
.lamaa-header { width: 100%; background: var(--bde-background-color); border-bottom: 1px solid rgba(0, 0, 0, 0.08); direction: rtl; }
.lamaa-header-row { display: grid; grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr); align-items: center; gap: 24px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 16px 24px; }
.lamaa-nav { display: flex; align-items: center; gap: 28px; justify-self: start; }
.lamaa-nav-link { color: var(--bde-palette-text); font-size: 15px; font-weight: 500; text-decoration: none; white-space: nowrap; }
.lamaa-nav-link:hover { color: var(--bde-palette-button); }
.lamaa-logo-slot { display: flex; align-items: center; justify-content: center; }
.lamaa-header-tools { display: flex; align-items: center; justify-content: flex-end; gap: 12px; justify-self: end; }
.lamaa-search { width: 200px; }
.lamaa-cart .bde-mini-cart-toggle { gap: 8px; }
.lamaa-cart .bde-mini-cart-toggle__counter { margin: 0; }
.lamaa-cart .bde-mini-cart-toggle__subtotal { margin: 0; }
@media (max-width: 767px) {
.lamaa-header-row { display: flex; flex-wrap: wrap; gap: 10px 16px; padding: 10px 16px; }
.lamaa-logo-slot { order: 1; justify-content: flex-start; }
.lamaa-header-tools { display: contents; }
.lamaa-cart { order: 2; margin-inline-start: auto; }
.lamaa-nav { order: 3; flex-basis: 100%; overflow-x: auto; gap: 22px; padding-bottom: 2px; }
.lamaa-search { order: 4; flex-basis: 100%; width: 100%; }
}
</style>
HTML);
$slot = $byClass($hid, 'lamaa-logo-slot');
$run('breakdance/edit-post', ['post_id' => $hid, 'operations' => [['op' => 'insert', 'payload' => ['element_type' => 'GlowplyElements\\SiteLogo', 'parent_id' => $slot]]]]);
$out['header'] = $hid;

// 5. Footer: centred store name, line and links on the Footer colour.
$f = $run('breakdance/create-template', ['title' => 'Lamaa — الفوتر', 'post_type' => 'breakdance_footer', 'template_type' => 'everywhere', 'rule_groups' => []]);
$fid = (int) $f['post_id'];
$html($fid, <<<'HTML'
<footer class="lamaa-footer">
  <div class="lamaa-footer-inner">
    <h2 class="lamaa-footer-name" bd-bind="site_title"></h2>
    <p class="lamaa-footer-text">{{footer_line}}</p>
    <nav class="lamaa-footer-links">
      <a class="lamaa-footer-link" href="/shop/">المتجر</a>
      <a class="lamaa-footer-link" href="/cart/">السلة</a>
      <a class="lamaa-footer-link" href="/my-account/">حسابي</a>
    </nav>
  </div>
</footer>
<style>
.lamaa-footer { width: 100%; background: var(--bde-palette-footer); direction: rtl; }
.lamaa-footer-inner { display: flex; flex-direction: column; align-items: center; gap: 14px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 64px 24px; text-align: center; }
.lamaa-footer-name { margin: 0; color: #FFFFFF; font-size: 36px; line-height: 1.3; font-weight: 400; }
.lamaa-footer-text { margin: 0; max-width: 420px; color: #FFFFFF; opacity: 0.75; font-size: 15px; line-height: 1.8; }
.lamaa-footer-links { display: flex; flex-wrap: wrap; justify-content: center; gap: 28px; margin-top: 12px; padding-top: 20px; border-top: 1px solid rgba(255, 255, 255, 0.18); }
.lamaa-footer-link { color: #FFFFFF; font-size: 14px; text-decoration: none; }
.lamaa-footer-link:hover { color: #FFFFFF; opacity: 0.7; }
@media (max-width: 767px) {
.lamaa-footer-inner { padding: 48px 16px; }
.lamaa-footer-name { font-size: 30px; }
.lamaa-footer-links { gap: 20px; }
}
</style>
HTML);
$out['footer'] = $fid;

// 6. Single product: wide photos, details beside them. The product wrapper puts its children in WooCommerce's div.product.
$p = $run('breakdance/create-template', ['title' => 'Lamaa — صفحة المنتج', 'template_type' => 'product', 'rule_groups' => [], 'priority' => 20]);
$ppid = (int) $p['post_id'];
$html($ppid, <<<'HTML'
<div class="lamaa-pdp-wrap">
  <div bd-woo="breadcrumbs" class="lamaa-crumbs"></div>
  <div bd-woo="product" class="lamaa-pdp">
    <div class="lamaa-pdp-media">
      <div bd-woo="gallery" class="lamaa-gallery"></div>
      <div bd-woo="gallery-thumbs" class="lamaa-thumbs"></div>
    </div>
    <div class="lamaa-pdp-info">
      <h1 bd-woo="title" class="lamaa-pdp-title"></h1>
      <div bd-woo="price" class="lamaa-pdp-price"></div>
      <div bd-woo="excerpt" class="lamaa-pdp-excerpt"></div>
      <div bd-woo="add-to-cart" class="lamaa-pdp-cart"></div>
      <div bd-woo="tabs" class="lamaa-pdp-tabs"></div>
    </div>
  </div>
  <div bd-woo="related-products" class="lamaa-related"></div>
</div>
<style>
.lamaa-pdp-wrap { display: flex; flex-direction: column; gap: 24px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 28px 24px 72px; direction: rtl; text-align: start; }
.lamaa-crumbs { color: var(--bde-palette-text); font-size: 13px; }
.lamaa-pdp { width: 100%; }
.lamaa-pdp > .product { display: grid; grid-template-columns: minmax(0, 7fr) minmax(0, 5fr); gap: 56px; align-items: start; }
.lamaa-pdp-media { display: flex; flex-direction: column; gap: 12px; min-width: 0; }
.lamaa-gallery { aspect-ratio: 4 / 5; max-height: min(85vh, 720px); border-radius: 2px; overflow: hidden; background: var(--bde-palette-surface); }
.lamaa-thumbs .swiper-slide { position: relative; width: 100%; aspect-ratio: 4 / 5; border-radius: 2px; overflow: hidden; opacity: 0.55; transition: opacity 0.2s; }
.lamaa-thumbs .bde-swiper__slide { position: absolute; inset: 0; display: block; }
.lamaa-thumbs .bde-swiper__image { width: 100%; height: 100%; object-fit: cover; }
.lamaa-thumbs .swiper-slide-thumb-active { opacity: 1; outline: 1px solid var(--bde-palette-text); outline-offset: -1px; }
.lamaa-pdp-info { position: sticky; top: 24px; display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.lamaa-pdp-title { margin: 0; color: var(--bde-palette-text); font-size: 46px; line-height: 1.3; font-weight: 400; }
.lamaa-pdp-info .lamaa-pdp-title { text-align: start; }
.lamaa-pdp-price { color: var(--bde-palette-text); font-size: 20px; font-weight: 500; }
.lamaa-pdp-price .price { flex-wrap: wrap; align-items: baseline; gap: 4px 10px; }
.lamaa-pdp-excerpt { color: var(--bde-palette-text); font-size: 16px; line-height: 1.8; }
.lamaa-related { margin-top: 32px; }
.lamaa-related.breakdance-woocommerce section.related.products > h2 { text-align: start; }
.lamaa-related.breakdance-woocommerce ul.products li.product h2.woocommerce-loop-product__title { text-align: start; }
.lamaa-related.breakdance-woocommerce ul.products li.product .price { flex-wrap: wrap; align-items: baseline; gap: 2px 8px; }
.lamaa-related.breakdance-woocommerce ul.products li.product .bde-woo-product-image img { aspect-ratio: 4 / 5; object-fit: cover; width: 100%; }
.lamaa-pdp-cart form.cart:not(.variations_form) { display: flex; flex-wrap: wrap; align-items: stretch; gap: 12px; }
.lamaa-pdp-cart .woocommerce-variation-add-to-cart { display: flex; flex-wrap: wrap; align-items: stretch; gap: 12px; }
.lamaa-pdp-cart .single_add_to_cart_button { flex: 1 1 200px; max-width: 360px; justify-content: center; }
.lamaa-pdp-tabs .bde-accordion__button { text-align: start; }
.lamaa-pdp-tabs .bde-accordion .bde-accordion__panel-content { text-align: start; }
@media (max-width: 767px) {
.lamaa-pdp-wrap { padding: 16px 16px 48px; }
.lamaa-pdp > .product { grid-template-columns: minmax(0, 1fr); gap: 20px; }
.lamaa-pdp-info { position: static; }
.lamaa-pdp-title { font-size: 34px; }
}
</style>
HTML);
$out['product'] = $ppid;

// 7. Shop and every product archive.
$sh = $run('breakdance/create-template', ['title' => 'Lamaa — صفحة المتجر', 'template_type' => 'all-product-archives', 'rule_groups' => [], 'priority' => 10]);
$sid = (int) $sh['post_id'];
$html($sid, <<<'HTML'
<div class="lamaa-shop">
  <div class="lamaa-shop-head">
    <div bd-woo="breadcrumbs" class="lamaa-crumbs"></div>
    <h1 class="lamaa-shop-title" bd-bind="archive_title" bd-params='{"disable_prefix":"true"}'></h1>
  </div>
  <div bd-woo="shop" class="lamaa-shop-grid"></div>
</div>
<style>
.lamaa-shop { display: flex; flex-direction: column; gap: 32px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 40px 24px 72px; direction: rtl; text-align: start; }
.lamaa-shop-head { display: flex; flex-direction: column; align-items: center; gap: 10px; padding-bottom: 28px; border-bottom: 1px solid rgba(0, 0, 0, 0.1); text-align: center; }
.lamaa-shop-title { margin: 0; color: var(--bde-palette-text); font-size: 52px; line-height: 1.3; font-weight: 400; }
.lamaa-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 4; --bde-woo-products-list-gap: 40px 24px; }
.lamaa-shop-grid.breakdance-woocommerce ul.products li.product .bde-woo-product-image { border-radius: 2px; overflow: hidden; }
.lamaa-shop-grid.breakdance-woocommerce ul.products li.product .bde-woo-product-image img { aspect-ratio: 4 / 5; object-fit: cover; width: 100%; }
.lamaa-shop-grid.breakdance-woocommerce ul.products li.product .woocommerce-loop-product__title { color: var(--bde-palette-text); font-size: 20px; line-height: 1.35; font-weight: 400; }
.lamaa-shop-grid.breakdance-woocommerce ul.products li.product h2.woocommerce-loop-product__title { text-align: start; }
.lamaa-shop-grid.breakdance-woocommerce ul.products li.product .price { flex-wrap: wrap; align-items: baseline; gap: 2px 8px; }
@media (max-width: 1023px) {
.lamaa-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 3; }
}
@media (max-width: 767px) {
.lamaa-shop { padding: 24px 16px 48px; gap: 20px; }
.lamaa-shop-head { padding-bottom: 18px; }
.lamaa-shop-title { font-size: 38px; }
.lamaa-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 2; --bde-woo-products-list-gap: 24px 12px; }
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
.lamaa-page { display: flex; flex-direction: column; gap: 28px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 40px 24px 72px; direction: rtl; text-align: start; }
.lamaa-page-title { margin: 0; color: var(--bde-palette-text); font-size: 48px; line-height: 1.3; font-weight: 400; }
.lamaa-page-slot { width: 100%; }
@media (max-width: 767px) {
.lamaa-page { padding: 20px 16px 48px; gap: 20px; }
.lamaa-page-title { font-size: 36px; }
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
    $html($wpid, '<div class="lamaa-page"><h1 class="lamaa-page-title">' . $title . '</h1><div class="lamaa-page-slot"></div></div>' . $style);
    $style = '';
    $pslot = $byClass($wpid, 'lamaa-page-slot');
    $run('breakdance/edit-post', ['post_id' => $wpid, 'operations' => [['op' => 'insert', 'payload' => ['element_type' => $element, 'parent_id' => $pslot]]]]);
    $out[$slug] = $wpid;
}

$out['warnings'] = $warnings;
echo wp_json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
