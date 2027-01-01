<?php
/**
 * «نسمة» layout step. Runs on the demo's library subsite through WP-CLI
 * (`eval`) after tools/demo-data.php, with `$demo` set by build-demo.js
 * (its `text` keys are listed in theme.json). Photo ids come from the
 * glowply_demo_build option the data step saved.
 *
 * Builds the empty-state block, the home page (7 root Sections), header,
 * footer, single product and shop templates, and turns cart / checkout /
 * my-account into builder pages so the design library exports them.
 * Every class carries the subsite's css_prefix, which Breakdance derives
 * from the slug, so demo slugs start with "nesma-".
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
if (empty($build['photos']['hero']) || empty($build['photos']['story'])) {
    echo wp_json_encode(['error' => 'Run tools/demo-data.php first: no hero / story photo ids saved.']);
    return;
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

// 1. Empty state for product rows.
$blk = $run('breakdance/create-reusable-global-block', ['title' => 'Nesma — صف منتجات فاضي', 'preview' => ['width' => 900]]);
$blockId = (int) $blk['post_id'];
$html($blockId, <<<'HTML'
<p class="nesma-empty">{{empty_state}}</p>
<style>
.nesma-empty { margin: 0; padding: 24px; width: 100%; text-align: center; direction: rtl; color: var(--bde-palette-text); opacity: 0.7; font-size: 15px; }
</style>
HTML);
$out['empty_block'] = $blockId;

// 2. Home page and its root Sections.
$page = $run('breakdance/create-post', ['title' => 'الرئيسية', 'status' => 'publish', 'post_type' => 'page']);
$pid = (int) $page['post_id'];
$out['home'] = $pid;
$s = $run('breakdance/edit-post', ['post_id' => $pid, 'operations' => [
    $section('var(--bde-palette-accent)', 10, 10),
    $section('var(--bde-background-color)', 48, 24),
    $section('var(--bde-background-color)', 40, 28),
    $section('var(--bde-palette-surface)', 56, 36),
    $section('var(--bde-background-color)', 64, 36),
    $section('var(--bde-palette-surface)', 56, 36),
    $section('var(--bde-background-color)', 56, 36),
]]);
$ids = array_column($s['results'], 'element_id');
$out['sections'] = $ids;

$sections = [
<<<'HTML'
<div class="nesma-strip"><p class="nesma-strip-text">{{strip}}</p></div>
<style>
.nesma-strip { width: 100%; direction: rtl; text-align: center; }
.nesma-strip-text { margin: 0; color: var(--bde-palette-text); font-size: 14px; font-weight: 500; }
</style>
HTML,
<<<'HTML'
<div class="nesma-hero">
  <div class="nesma-hero-text">
    <p class="nesma-eyebrow">{{hero_eyebrow}}</p>
    <h1 class="nesma-hero-title">{{hero_title}}</h1>
    <p class="nesma-hero-lead">{{hero_lead}}</p>
    <div class="nesma-actions"><a class="nesma-btn" href="/shop/">{{hero_button}}</a></div>
  </div>
  <div class="nesma-hero-media"><img class="nesma-hero-img" src="https://glowplylibrary.com/wp-includes/images/media/default.svg" alt=""></div>
</div>
<style>
.nesma-hero { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 48px; align-items: center; width: 100%; direction: rtl; text-align: start; }
.nesma-hero-text { display: flex; flex-direction: column; gap: 16px; align-items: flex-start; }
.nesma-eyebrow { margin: 0; color: var(--bde-palette-text); opacity: 0.7; font-size: 14px; font-weight: 600; }
.nesma-hero-title { margin: 0; color: var(--bde-palette-text); font-size: 44px; line-height: 1.3; font-weight: 700; }
.nesma-hero-lead { margin: 0; color: var(--bde-palette-text); font-size: 18px; line-height: 1.8; max-width: 460px; }
.nesma-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 8px; }
.nesma-btn { display: inline-flex; align-items: center; justify-content: center; padding: 14px 28px; border-radius: 12px; background: var(--bde-palette-button); color: #FFFFFF; font-size: 16px; font-weight: 600; text-decoration: none; }
.nesma-btn:hover { background: var(--bde-palette-footer); color: #FFFFFF; }
.nesma-hero-media { width: 100%; }
.nesma-hero-img { display: block; width: 100%; aspect-ratio: 4 / 5; max-height: 560px; object-fit: cover; border-radius: 12px; }
@media (max-width: 767px) {
.nesma-hero { grid-template-columns: minmax(0, 1fr); gap: 20px; }
.nesma-hero-media { order: -1; }
.nesma-hero-img { aspect-ratio: auto; height: 260px; }
.nesma-hero-title { font-size: 30px; }
.nesma-hero-lead { font-size: 16px; }
}
</style>
HTML,
<<<'HTML'
<div class="nesma-block">
  <div class="nesma-block-head"><h2 class="nesma-h2">{{cats_title}}</h2></div>
  <div class="nesma-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="6" bd-orderby="name" bd-loop-name="Nesma category tile">
    <a class="nesma-cat" bd-href="term_permalink">
      <img class="nesma-cat-img" bd-src="woocommerce_category_image" bd-alt="term_name">
      <span class="nesma-cat-name" bd-bind="term_name"></span>
    </a>
  </div>
</div>
<style>
.nesma-block { display: flex; flex-direction: column; gap: 24px; width: 100%; direction: rtl; text-align: start; }
.nesma-block-head { display: flex; justify-content: space-between; align-items: baseline; gap: 16px; }
.nesma-h2 { margin: 0; color: var(--bde-palette-text); font-size: 28px; line-height: 1.35; font-weight: 700; }
.nesma-cat-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px; }
.nesma-cat { display: flex; flex-direction: column; gap: 12px; text-decoration: none; }
.nesma-cat-img { display: block; width: 100%; aspect-ratio: 3 / 4; object-fit: cover; border-radius: 12px; background: var(--bde-palette-surface); }
.nesma-cat-name { color: var(--bde-palette-text); font-size: 17px; font-weight: 600; }
.nesma-cat:hover .nesma-cat-name { color: var(--bde-palette-button); }
@media (max-width: 767px) {
.nesma-cat-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
.nesma-h2 { font-size: 22px; }
}
</style>
HTML,
<<<'HTML'
<div class="nesma-block">
  <div class="nesma-block-head"><h2 class="nesma-h2">{{featured_title}}</h2><a class="nesma-link" href="/shop/">{{see_all}}</a></div>
  <div bd-woo="products" class="nesma-products"></div>
</div>
<style>
.nesma-link { color: var(--bde-palette-text); font-size: 15px; font-weight: 600; text-decoration: underline; text-underline-offset: 4px; }
.nesma-link:hover { color: var(--bde-palette-button); }
.nesma-products { width: 100%; }
.nesma-products.breakdance-woocommerce ul.products li.product .bde-woo-product-image { border-radius: 12px; overflow: hidden; }
.nesma-products.breakdance-woocommerce ul.products li.product .bde-woo-product-image img { aspect-ratio: 3 / 4; object-fit: cover; width: 100%; }
.nesma-products.breakdance-woocommerce ul.products li.product .woocommerce-loop-product__title { font-size: 15px; font-weight: 500; color: var(--bde-palette-text); }
.nesma-products.breakdance-woocommerce ul.products li.product h2.woocommerce-loop-product__title { text-align: start; }
.nesma-products.breakdance-woocommerce ul.products li.product .price { flex-wrap: wrap; align-items: baseline; gap: 2px 8px; color: var(--bde-palette-text); font-weight: 600; }
</style>
HTML,
<<<'HTML'
<div class="nesma-story">
  <div class="nesma-story-media"><img class="nesma-story-img" src="https://glowplylibrary.com/wp-includes/images/media/default.svg" alt=""></div>
  <div class="nesma-story-text">
    <p class="nesma-eyebrow">{{story_eyebrow}}</p>
    <h2 class="nesma-h2">{{story_title}}</h2>
    <p class="nesma-story-body">{{story_body}}</p>
    <div class="nesma-actions"><a class="nesma-btn-outline" href="/shop/">{{story_button}}</a></div>
  </div>
</div>
<style>
.nesma-story { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 48px; align-items: center; width: 100%; direction: rtl; text-align: start; }
.nesma-story-media { width: 100%; }
.nesma-story-text { display: flex; flex-direction: column; gap: 14px; align-items: flex-start; }
.nesma-story-img { display: block; width: 100%; aspect-ratio: 1 / 1; max-height: 480px; object-fit: cover; border-radius: 12px; }
.nesma-story-body { margin: 0; color: var(--bde-palette-text); font-size: 17px; line-height: 1.9; max-width: 480px; }
.nesma-btn-outline { display: inline-flex; align-items: center; justify-content: center; padding: 13px 26px; border-radius: 12px; border: 1.5px solid var(--bde-palette-text); color: var(--bde-palette-text); font-size: 16px; font-weight: 600; text-decoration: none; }
.nesma-btn-outline:hover { background: var(--bde-palette-text); color: #FFFFFF; }
@media (max-width: 767px) {
.nesma-story { grid-template-columns: minmax(0, 1fr); gap: 20px; }
.nesma-story-img { aspect-ratio: auto; height: 240px; }
}
</style>
HTML,
<<<'HTML'
<div class="nesma-block">
  <div class="nesma-block-head"><h2 class="nesma-h2">{{sale_title}}</h2><a class="nesma-link" href="/shop/">{{see_all}}</a></div>
  <div bd-woo="products" class="nesma-products"></div>
</div>
HTML,
<<<'HTML'
<div class="nesma-trust">
  <div class="nesma-trust-item">
    <svg class="nesma-trust-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 7h12l-1 13H7L6 7z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg>
    <h3 class="nesma-trust-title">{{trust_1_title}}</h3>
    <p class="nesma-trust-text">{{trust_1_text}}</p>
  </div>
  <div class="nesma-trust-item">
    <svg class="nesma-trust-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 18l1.5-4A7 7 0 1 1 9 19z"/><path d="M9 11h6"/></svg>
    <h3 class="nesma-trust-title">{{trust_2_title}}</h3>
    <p class="nesma-trust-text">{{trust_2_text}}</p>
  </div>
  <div class="nesma-trust-item">
    <svg class="nesma-trust-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M9 14l-4-4 4-4"/><path d="M5 10h9a5 5 0 0 1 0 10h-2"/></svg>
    <h3 class="nesma-trust-title">{{trust_3_title}}</h3>
    <p class="nesma-trust-text">{{trust_3_text}}</p>
  </div>
</div>
<style>
.nesma-trust { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; width: 100%; direction: rtl; text-align: start; }
.nesma-trust-item { display: flex; flex-direction: column; gap: 8px; padding: 24px; border-radius: 12px; border: 1px solid #00000014; }
.nesma-trust-icon { width: 32px; height: 32px; color: var(--bde-palette-text); }
.nesma-trust-title { margin: 0; color: var(--bde-palette-text); font-size: 18px; font-weight: 600; }
.nesma-trust-text { margin: 0; color: var(--bde-palette-text); opacity: 0.75; font-size: 15px; line-height: 1.7; }
@media (max-width: 767px) {
.nesma-trust { grid-template-columns: minmax(0, 1fr); gap: 12px; }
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
$row = function ($show) use ($blockId) {
    return [
        'content' => ['content' => ['show_products' => $show, 'product_count' => 4, 'order_by' => 'date', 'advanced' => ['when_empty' => $blockId]]],
        'design' => ['layout' => ['products_per_row' => ['breakpoint_base' => 4, 'breakpoint_tablet_portrait' => 3, 'breakpoint_phone_landscape' => 2]]],
    ];
};
$run('breakdance/edit-post', ['post_id' => $pid, 'operations' => [
    ['op' => 'update', 'payload' => ['element_id' => $images[0], 'properties' => $photo($build['photos']['hero'])]],
    ['op' => 'update', 'payload' => ['element_id' => $images[1], 'properties' => $photo($build['photos']['story'])]],
    ['op' => 'update', 'payload' => ['element_id' => $rows[0], 'properties' => $row('featured')]],
    ['op' => 'update', 'payload' => ['element_id' => $rows[1], 'properties' => $row('sale')]],
]]);
$run('breakdance/set-home-page', ['post_id' => $pid]);

// 4. Header: logo, links, search and mini cart. On phones the tools wrapper dissolves so the search can take its own row.
$h = $run('breakdance/create-template', ['title' => 'Nesma — الهيدر', 'post_type' => 'breakdance_header', 'template_type' => 'everywhere', 'rule_groups' => []]);
$hid = (int) $h['post_id'];
$html($hid, <<<'HTML'
<header class="nesma-header">
  <div class="nesma-header-row">
    <div class="nesma-logo-slot"></div>
    <nav class="nesma-nav">
      <a class="nesma-nav-link" href="/">الرئيسية</a>
      <a class="nesma-nav-link" href="/shop/">المتجر</a>
      <a class="nesma-nav-link" href="/my-account/">حسابي</a>
    </nav>
    <div class="nesma-header-tools">
      <div bd-woo="search" class="nesma-search"></div>
      <div bd-woo="mini-cart" class="nesma-cart"></div>
    </div>
  </div>
</header>
<style>
.nesma-header { width: 100%; background: var(--bde-background-color); border-bottom: 1px solid #00000014; direction: rtl; }
.nesma-header-row { display: flex; align-items: center; gap: 28px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 14px 24px; }
.nesma-logo-slot { display: flex; align-items: center; flex-shrink: 0; }
.nesma-nav { display: flex; align-items: center; gap: 28px; flex: 1; }
.nesma-nav-link { color: var(--bde-palette-text); font-size: 15px; font-weight: 500; text-decoration: none; white-space: nowrap; }
.nesma-nav-link:hover { color: var(--bde-palette-button); }
.nesma-header-tools { display: flex; align-items: center; gap: 12px; }
.nesma-search { width: 240px; }
.nesma-cart .bde-mini-cart-toggle { gap: 8px; }
.nesma-cart .bde-mini-cart-toggle__counter { margin: 0; }
.nesma-cart .bde-mini-cart-toggle__subtotal { margin: 0; }
@media (max-width: 767px) {
.nesma-header-row { flex-wrap: wrap; gap: 10px 16px; padding: 10px 16px; }
.nesma-header-tools { display: contents; }
.nesma-cart { margin-inline-start: auto; }
.nesma-nav { order: 3; flex-basis: 100%; overflow-x: auto; gap: 22px; padding-bottom: 2px; }
.nesma-search { order: 4; flex-basis: 100%; width: 100%; }
}
</style>
HTML);
$slot = $byClass($hid, 'nesma-logo-slot');
$run('breakdance/edit-post', ['post_id' => $hid, 'operations' => [['op' => 'insert', 'payload' => ['element_type' => 'GlowplyElements\\SiteLogo', 'parent_id' => $slot]]]]);
$out['header'] = $hid;

// 5. Footer: store name, line and links on the Footer colour. (No social icons: the library's glowply-elements has no SocialIcons element.)
$f = $run('breakdance/create-template', ['title' => 'Nesma — الفوتر', 'post_type' => 'breakdance_footer', 'template_type' => 'everywhere', 'rule_groups' => []]);
$fid = (int) $f['post_id'];
$html($fid, <<<'HTML'
<footer class="nesma-footer">
  <div class="nesma-footer-inner">
    <div class="nesma-footer-brand">
      <p class="nesma-footer-name" bd-bind="site_title"></p>
      <p class="nesma-footer-text">{{footer_line}}</p>
    </div>
    <nav class="nesma-footer-links">
      <a class="nesma-footer-link" href="/shop/">المتجر</a>
      <a class="nesma-footer-link" href="/cart/">السلة</a>
      <a class="nesma-footer-link" href="/my-account/">حسابي</a>
    </nav>
  </div>
</footer>
<style>
.nesma-footer { width: 100%; background: var(--bde-palette-footer); direction: rtl; }
.nesma-footer-inner { display: flex; justify-content: space-between; align-items: flex-start; gap: 40px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 48px 24px; }
.nesma-footer-brand { display: flex; flex-direction: column; gap: 12px; max-width: 420px; }
.nesma-footer-name { margin: 0; color: #FFFFFF; font-size: 20px; font-weight: 700; }
.nesma-footer-text { margin: 0; color: #FFFFFF; opacity: 0.8; font-size: 15px; line-height: 1.8; }
.nesma-footer-links { display: flex; flex-direction: column; gap: 10px; }
.nesma-footer-link { color: #FFFFFF; font-size: 15px; text-decoration: none; }
.nesma-footer-link:hover { color: #FFFFFF; opacity: 0.75; }
@media (max-width: 767px) {
.nesma-footer-inner { flex-direction: column; gap: 24px; padding: 36px 16px; }
}
</style>
HTML);
$out['footer'] = $fid;

// 6. Single product: photos and details side by side. The product wrapper puts its children in WooCommerce's div.product.
$p = $run('breakdance/create-template', ['title' => 'Nesma — صفحة المنتج', 'template_type' => 'product', 'rule_groups' => [], 'priority' => 20]);
$ppid = (int) $p['post_id'];
$html($ppid, <<<'HTML'
<div class="nesma-pdp-wrap">
  <div bd-woo="breadcrumbs" class="nesma-crumbs"></div>
  <div bd-woo="product" class="nesma-pdp">
    <div class="nesma-pdp-media">
      <div bd-woo="gallery" class="nesma-gallery"></div>
      <div bd-woo="gallery-thumbs" class="nesma-thumbs"></div>
    </div>
    <div class="nesma-pdp-info">
      <h1 bd-woo="title" class="nesma-pdp-title"></h1>
      <div bd-woo="price" class="nesma-pdp-price"></div>
      <div bd-woo="excerpt" class="nesma-pdp-excerpt"></div>
      <div bd-woo="add-to-cart" class="nesma-pdp-cart"></div>
      <div bd-woo="tabs" class="nesma-pdp-tabs"></div>
    </div>
  </div>
  <div bd-woo="related-products" class="nesma-related"></div>
</div>
<style>
.nesma-pdp-wrap { display: flex; flex-direction: column; gap: 20px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 28px 24px 56px; direction: rtl; text-align: start; }
.nesma-crumbs { font-size: 14px; color: var(--bde-palette-text); }
.nesma-pdp { width: 100%; }
.nesma-pdp > .product { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 48px; align-items: start; }
.nesma-pdp-media { display: flex; flex-direction: column; gap: 12px; min-width: 0; }
.nesma-gallery { aspect-ratio: 4 / 5; max-height: min(80vh, 640px); border-radius: 12px; overflow: hidden; }
.nesma-thumbs .swiper-slide { position: relative; width: 100%; aspect-ratio: 4 / 5; border-radius: 8px; overflow: hidden; opacity: 0.55; transition: opacity 0.2s; }
.nesma-thumbs .bde-swiper__slide { position: absolute; inset: 0; display: block; }
.nesma-thumbs .bde-swiper__image { width: 100%; height: 100%; object-fit: cover; }
.nesma-thumbs .swiper-slide-thumb-active { opacity: 1; outline: 2px solid var(--bde-palette-text); outline-offset: -2px; }
.nesma-pdp-info { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nesma-pdp-title { margin: 0; color: var(--bde-palette-text); font-size: 30px; line-height: 1.35; font-weight: 700; }
.nesma-pdp-info .nesma-pdp-title { text-align: start; }
.nesma-pdp-price { color: var(--bde-palette-text); font-size: 22px; font-weight: 600; }
.nesma-pdp-price .price { flex-wrap: wrap; align-items: baseline; gap: 4px 10px; }
.nesma-pdp-excerpt { color: var(--bde-palette-text); font-size: 16px; line-height: 1.8; }
.nesma-related { margin-top: 24px; }
.nesma-related.breakdance-woocommerce section.related.products > h2 { text-align: start; }
.nesma-related.breakdance-woocommerce ul.products li.product h2.woocommerce-loop-product__title { text-align: start; }
.nesma-related.breakdance-woocommerce ul.products li.product .price { flex-wrap: wrap; align-items: baseline; gap: 2px 8px; }
.nesma-pdp-cart form.cart:not(.variations_form) { display: flex; flex-wrap: wrap; align-items: stretch; gap: 12px; }
.nesma-pdp-cart .woocommerce-variation-add-to-cart { display: flex; flex-wrap: wrap; align-items: stretch; gap: 12px; }
.nesma-pdp-cart .single_add_to_cart_button { flex: 1 1 200px; max-width: 360px; justify-content: center; }
.nesma-pdp-tabs .bde-accordion__button { text-align: start; }
.nesma-pdp-tabs .bde-accordion .bde-accordion__panel-content { text-align: start; }
@media (max-width: 767px) {
.nesma-pdp-wrap { padding: 16px 16px 40px; }
.nesma-pdp > .product { grid-template-columns: minmax(0, 1fr); gap: 20px; }
.nesma-pdp-title { font-size: 24px; }
}
</style>
HTML);
$out['product'] = $ppid;

// 7. Shop and every product archive.
$sh = $run('breakdance/create-template', ['title' => 'Nesma — صفحة المتجر', 'template_type' => 'all-product-archives', 'rule_groups' => [], 'priority' => 10]);
$sid = (int) $sh['post_id'];
$html($sid, <<<'HTML'
<div class="nesma-shop">
  <div bd-woo="breadcrumbs" class="nesma-crumbs"></div>
  <h1 class="nesma-shop-title" bd-bind="archive_title" bd-params='{"disable_prefix":"true"}'></h1>
  <div bd-woo="shop" class="nesma-shop-grid"></div>
</div>
<style>
.nesma-shop { display: flex; flex-direction: column; gap: 20px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 28px 24px 56px; direction: rtl; text-align: start; }
.nesma-shop-title { margin: 0; color: var(--bde-palette-text); font-size: 30px; font-weight: 700; }
.nesma-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 4; --bde-woo-products-list-gap: 32px 20px; }
.nesma-shop-grid.breakdance-woocommerce ul.products li.product h2.woocommerce-loop-product__title { text-align: start; }
.nesma-shop-grid.breakdance-woocommerce ul.products li.product .price { flex-wrap: wrap; align-items: baseline; gap: 2px 8px; }
.nesma-shop-grid.breakdance-woocommerce ul.products li.product .bde-woo-product-image { border-radius: 12px; overflow: hidden; }
.nesma-shop-grid.breakdance-woocommerce ul.products li.product .bde-woo-product-image img { aspect-ratio: 3 / 4; object-fit: cover; width: 100%; }
@media (max-width: 1023px) {
.nesma-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 3; }
}
@media (max-width: 767px) {
.nesma-shop { padding: 16px 16px 40px; }
.nesma-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 2; --bde-woo-products-list-gap: 20px 12px; }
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
.nesma-page { display: flex; flex-direction: column; gap: 24px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 28px 24px 56px; direction: rtl; text-align: start; }
.nesma-page-title { margin: 0; color: var(--bde-palette-text); font-size: 30px; line-height: 1.35; font-weight: 700; }
.nesma-page-slot { width: 100%; }
@media (max-width: 767px) {
.nesma-page { padding: 16px 16px 40px; }
.nesma-page-title { font-size: 24px; }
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
    $html($wpid, '<div class="nesma-page"><h1 class="nesma-page-title">' . $title . '</h1><div class="nesma-page-slot"></div></div>' . $style);
    $style = '';
    $pslot = $byClass($wpid, 'nesma-page-slot');
    $run('breakdance/edit-post', ['post_id' => $wpid, 'operations' => [['op' => 'insert', 'payload' => ['element_type' => $element, 'parent_id' => $pslot]]]]);
    $out[$slug] = $wpid;
}

$out['warnings'] = $warnings;
echo wp_json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
