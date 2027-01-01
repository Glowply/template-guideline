<?php
/**
 * «جاهز» layout step. Runs on the demo's library subsite through WP-CLI
 * (`eval`) after tools/demo-data.php, with `$demo` set by build-demo.js
 * (its `text` keys are listed in theme.json). The theme has no photo slots:
 * only the demo's products carry photos, and the data step already set them.
 *
 * Builds the empty-state block, the home page (5 root Sections: hero, category
 * chips, newest products, sale row, how to order), header, footer, single
 * product and shop templates, and turns cart / checkout / my-account into
 * builder pages so the design library exports them.
 *
 * The site title is the sample store name «اسم متجرك», which Breakdance can't
 * derive a class prefix from, so step 1 records the prefix "gahez"
 * explicitly. The hero and footer read the store name from Breakdance's
 * site_title dynamic data, placed with edit-post after html-to-page.
 *
 * The category chips loop excludes WooCommerce's default category
 * (option default_product_cat, «غير مصنف»): the marker's simple query can't,
 * so the loop is switched to Breakdance's own PHP query mode with
 * 'exclude' => [default_product_cat], read on each store at render time.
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
if (empty(get_option('glowply_demo_build')['photos'])) {
    echo wp_json_encode(['error' => 'Run tools/demo-data.php first: no product photos saved.']);
    return;
}
$text = [];
foreach ($demo['text'] as $k => $v) {
    $text['{{' . $k . '}}'] = esc_html($v);
}
$fill = function ($html) use ($text) { return strtr($html, $text); };
$px = function ($n) { return ['number' => $n, 'unit' => 'px', 'style' => $n . 'px']; };
// Every home Section is 1200px wide; the hero is full width and pads itself.
$section = function ($bg, $top, $bottom, $phoneTop, $phoneBottom, $full = false) use ($px) {
    $base = ['top' => $px($top), 'bottom' => $px($bottom)];
    $phone = ['top' => $px($phoneTop), 'bottom' => $px($phoneBottom)];
    $size = ['width' => ['breakpoint_base' => 'custom'], 'container_width' => ['breakpoint_base' => $px(1200)]];
    if ($full) {
        $size = ['width' => ['breakpoint_base' => 'full']];
        $base += ['left' => $px(0), 'right' => $px(0)];
        $phone += ['left' => $px(0), 'right' => $px(0)];
    }
    return ['op' => 'insert', 'payload' => ['element_type' => 'EssentialElements\\Section', 'properties' => ['design' => [
        'background' => ['color' => $bg],
        'size' => $size,
        'spacing' => ['padding' => ['breakpoint_base' => $base, 'breakpoint_phone_landscape' => $phone]],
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
// The store name, live from the site title (single quotes are what Breakdance's parser reads).
$token = "[breakdance_dynamic field='site_title']";
$siteTitle = ['content' => ['content' => ['text' => $token, 'text_dynamic_meta' => ['field' => 'site_title', 'shortcode' => $token, 'attributes' => []]]]];

// 1. The class prefix (the Arabic site title gives Breakdance nothing to derive it from), and the empty-state block.
$run('breakdance/insert-stylesheet', ['css_prefix' => 'gahez', 'stylesheet' => '.gahez-empty { margin: 0; padding: 24px; width: 100%; text-align: center; direction: rtl; color: var(--bde-palette-text); opacity: 0.7; font-size: 15px; }']);
$blk = $run('breakdance/create-reusable-global-block', ['title' => 'Gahez — صف منتجات فاضي', 'preview' => ['width' => 900]]);
$blockId = (int) $blk['post_id'];
$html($blockId, '<p class="gahez-empty">{{empty_state}}</p>');
$out['empty_block'] = $blockId;

// 2. Home page and its root Sections.
$page = $run('breakdance/create-post', ['title' => 'الرئيسية', 'status' => 'publish', 'post_type' => 'page']);
$pid = (int) $page['post_id'];
$out['home'] = $pid;
$s = $run('breakdance/edit-post', ['post_id' => $pid, 'operations' => [
    $section('var(--bde-palette-surface)', 0, 0, 0, 0, true),
    $section('var(--bde-background-color)', 20, 20, 14, 14),
    $section('var(--bde-background-color)', 28, 24, 20, 16),
    $section('var(--bde-background-color)', 40, 40, 28, 28),
    $section('var(--bde-palette-surface)', 56, 56, 36, 36),
]]);
$ids = array_column($s['results'], 'element_id');
$out['sections'] = $ids;

// Shared card style for every product row (home rows, the empty-state fallback row, related products, shop).
// A product without a photo gets WooCommerce's placeholder image; it is hidden, so the card shows a plain Surface tile.
$cards = <<<'HTML'
<style>
.gahez-products { width: 100%; }
.gahez-products.breakdance-woocommerce { --bde-woo-products-list-gap: 28px 20px; --bde-button-border-radius: 12px; }
.gahez-products.breakdance-woocommerce ul.products li.product { position: relative; }
.gahez-products.breakdance-woocommerce ul.products li.product .bde-woo-product-image { position: relative; border-radius: 12px; overflow: hidden; background: var(--bde-palette-surface); }
.gahez-products.breakdance-woocommerce ul.products li.product .bde-woo-product-image img { display: block; width: 100%; aspect-ratio: 1 / 1; object-fit: cover; transition: transform 0.35s ease; }
.gahez-products.breakdance-woocommerce ul.products li.product:hover .bde-woo-product-image img { transform: scale(1.03); }
.gahez-products.breakdance-woocommerce ul.products li.product .bde-woo-product-image img[src*="woocommerce-placeholder"] { opacity: 0; }
.gahez-products.breakdance-woocommerce ul.products li.product .bde-woo-product-image img[src*="/images/placeholder"] { opacity: 0; }
.gahez-products.breakdance-woocommerce ul.products li.product .onsale { top: 10px; right: 10px; left: auto; z-index: 2; margin: 0; padding: 3px 12px; min-height: 0; min-width: 0; border-radius: 999px; background: var(--bde-palette-accent); color: var(--bde-palette-text); font-size: 12px; font-weight: 700; line-height: 1.6; }
.gahez-products.breakdance-woocommerce ul.products li.product .woocommerce-loop-product__title { margin: 12px 0 4px; color: var(--bde-palette-text); font-size: 15px; line-height: 1.6; font-weight: 500; }
.gahez-products.breakdance-woocommerce ul.products li.product h2.woocommerce-loop-product__title { text-align: start; }
.gahez-products.breakdance-woocommerce ul.products li.product .price { display: flex; flex-wrap: wrap; align-items: baseline; gap: 2px 8px; color: var(--bde-palette-text); font-size: 17px; line-height: 1.5; font-weight: 700; }
.gahez-products.breakdance-woocommerce ul.products li.product .price del { opacity: 0.55; font-size: 14px; font-weight: 400; }
.gahez-products.breakdance-woocommerce ul.products li.product .price ins { text-decoration: none; }
.gahez-products.breakdance-woocommerce ul.products li.product .bde-woo-product-footer { margin-top: auto; padding-top: 12px; }
.gahez-products.breakdance-woocommerce ul.products li.product .button { width: 100%; justify-content: center; padding: 11px 12px; border: 1px solid var(--bde-palette-button); border-radius: 12px; background: var(--bde-palette-button); color: #FFFFFF; font-size: 14px; font-weight: 700; }
.gahez-products.breakdance-woocommerce ul.products li.product .button:hover { border-color: var(--bde-palette-footer); background: var(--bde-palette-footer); color: #FFFFFF; }
@media (max-width: 767px) {
.gahez-products.breakdance-woocommerce { --bde-woo-products-list-gap: 20px 12px; }
.gahez-products.breakdance-woocommerce ul.products li.product .onsale { top: 8px; right: 8px; padding: 2px 10px; font-size: 11px; }
.gahez-products.breakdance-woocommerce ul.products li.product .woocommerce-loop-product__title { margin: 10px 0 2px; font-size: 14px; }
.gahez-products.breakdance-woocommerce ul.products li.product .price { font-size: 15px; }
.gahez-products.breakdance-woocommerce ul.products li.product .price del { font-size: 12px; }
.gahez-products.breakdance-woocommerce ul.products li.product .button { padding: 9px 8px; font-size: 13px; }
}
</style>
HTML;

$sections = [
// Hero: type only. The store name is the largest text on the page; an Accent shop tag, drawn in CSS, hangs at the far (left) end.
<<<'HTML'
<div class="gahez-hero">
  <div class="gahez-hero-tag"><div class="gahez-hero-hole"></div></div>
  <div class="gahez-hero-inner">
    <p class="gahez-hero-eyebrow">{{hero_eyebrow}}</p>
    <h1 class="gahez-hero-title">اسم المتجر</h1>
    <p class="gahez-hero-lead">{{hero_lead}}</p>
    <a class="gahez-btn" href="/shop/">{{hero_button}}</a>
  </div>
</div>
<style>
.gahez-hero { position: relative; width: 100%; overflow: hidden; direction: rtl; text-align: start; }
.gahez-hero-tag { position: absolute; top: 50%; left: 9%; width: 240px; height: 300px; margin-top: -150px; border-radius: 12px; background: var(--bde-palette-accent); transform: rotate(-10deg); clip-path: polygon(24% 0, 76% 0, 100% 16%, 100% 100%, 0 100%, 0 16%); }
.gahez-hero-hole { position: absolute; top: 30px; left: 50%; width: 34px; height: 34px; margin-left: -17px; border: 2px solid rgba(0, 0, 0, 0.12); border-radius: 50%; background: var(--bde-palette-surface); }
.gahez-hero-inner { position: relative; z-index: 1; display: flex; flex-direction: column; align-items: flex-start; gap: 14px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 76px 20px; }
.gahez-hero-eyebrow { margin: 0; color: var(--bde-palette-text); opacity: 0.8; font-size: 18px; line-height: 1.5; font-weight: 500; }
.gahez-hero-title { margin: 0; max-width: 760px; color: var(--bde-palette-text); font-size: 56px; line-height: 1.5; font-weight: 700; overflow-wrap: anywhere; }
.gahez-hero-lead { margin: 0; max-width: 520px; color: var(--bde-palette-text); font-size: 18px; line-height: 1.75; }
.gahez-btn { display: inline-flex; align-items: center; justify-content: center; margin-top: 8px; padding: 14px 30px; border-radius: 12px; background: var(--bde-palette-button); color: #FFFFFF; font-size: 16px; font-weight: 700; line-height: 1.5; text-decoration: none; }
.gahez-btn:hover { background: var(--bde-palette-footer); color: #FFFFFF; }
@media (max-width: 1023px) {
.gahez-hero-tag { left: 4%; width: 190px; height: 238px; margin-top: -119px; }
.gahez-hero-hole { top: 24px; width: 28px; height: 28px; margin-left: -14px; }
.gahez-hero-inner { padding: 56px 20px; }
.gahez-hero-title { max-width: 620px; font-size: 46px; }
}
@media (max-width: 767px) {
.gahez-hero-tag { top: 22px; left: -38px; width: 92px; height: 116px; margin-top: 0; transform: rotate(-12deg); }
.gahez-hero-hole { top: 12px; width: 16px; height: 16px; margin-left: -8px; border: 1.5px solid rgba(0, 0, 0, 0.12); }
.gahez-hero-inner { gap: 6px; padding: 26px 16px 28px; }
.gahez-hero-eyebrow { font-size: 15px; }
.gahez-hero-title { font-size: 34px; }
.gahez-hero-lead { font-size: 14px; line-height: 1.7; }
.gahez-btn { margin-top: 8px; padding: 10px 22px; font-size: 15px; }
}
</style>
HTML,
// Category chips: the merchant's categories as text pills (a terms loop; step 3 makes it skip the default category).
<<<'HTML'
<div class="gahez-chips">
  <div class="gahez-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="12" bd-orderby="name" bd-loop-name="Gahez category chip">
    <a class="gahez-chip" bd-href="term_permalink"><span class="gahez-chip-name" bd-bind="term_name"></span></a>
  </div>
</div>
<style>
.gahez-chips { width: 100%; direction: rtl; text-align: start; }
.gahez-cat-grid { display: flex; flex-wrap: wrap; gap: 10px; }
.gahez-chip { display: inline-flex; align-items: center; flex-shrink: 0; padding: 9px 20px; border: 1px solid rgba(0, 0, 0, 0.14); border-radius: 999px; background: var(--bde-background-color); text-decoration: none; transition: background 0.2s, border-color 0.2s; }
.gahez-chip:hover { border-color: var(--bde-palette-accent); background: var(--bde-palette-accent); }
.gahez-chip-name { color: var(--bde-palette-text); font-size: 15px; line-height: 1.4; font-weight: 600; white-space: nowrap; }
@media (max-width: 767px) {
.gahez-cat-grid { flex-wrap: nowrap; gap: 8px; overflow-x: auto; scrollbar-width: none; padding-bottom: 2px; }
.gahez-chip { padding: 7px 16px; }
.gahez-chip-name { font-size: 14px; }
}
</style>
HTML,
<<<'HTML'
<div class="gahez-block">
  <div class="gahez-head"><h2 class="gahez-h2">{{products_title}}</h2><a class="gahez-link" href="/shop/">{{see_all}}</a></div>
  <div bd-woo="products" class="gahez-products"></div>
</div>
<style>
.gahez-block { display: flex; flex-direction: column; gap: 22px; width: 100%; direction: rtl; text-align: start; }
.gahez-head { display: flex; justify-content: space-between; align-items: center; gap: 16px; }
.gahez-h2 { margin: 0; color: var(--bde-palette-text); font-size: 28px; line-height: 1.5; font-weight: 700; }
.gahez-link { color: var(--bde-palette-text); font-size: 15px; font-weight: 600; line-height: 1.5; text-decoration: underline; text-decoration-thickness: 1.5px; text-underline-offset: 6px; white-space: nowrap; }
.gahez-link:hover { color: var(--bde-palette-button); }
@media (max-width: 767px) {
.gahez-block { gap: 14px; }
.gahez-h2 { font-size: 21px; }
.gahez-link { font-size: 14px; }
}
</style>
HTML . $cards,
// Sale row: the heading as an Accent sticker. tools/empty-states.php hides this band for visitors while nothing is on sale.
<<<'HTML'
<div class="gahez-block">
  <div class="gahez-head"><h2 class="gahez-h2 gahez-h2-sale">{{sale_title}}</h2></div>
  <div bd-woo="products" class="gahez-products"></div>
</div>
<style>
.gahez-h2-sale { display: inline-block; padding: 2px 16px; border-radius: 12px; background: var(--bde-palette-accent); }
@media (max-width: 767px) {
.gahez-h2-sale { padding: 1px 12px; }
}
</style>
HTML,
<<<'HTML'
<div class="gahez-how">
  <h2 class="gahez-h2">{{how_title}}</h2>
  <div class="gahez-steps">
    <div class="gahez-step">
      <span class="gahez-step-num">1</span>
      <h3 class="gahez-step-title">{{step_1_title}}</h3>
      <p class="gahez-step-text">{{step_1_text}}</p>
    </div>
    <div class="gahez-step">
      <span class="gahez-step-num">2</span>
      <h3 class="gahez-step-title">{{step_2_title}}</h3>
      <p class="gahez-step-text">{{step_2_text}}</p>
    </div>
    <div class="gahez-step">
      <span class="gahez-step-num">3</span>
      <h3 class="gahez-step-title">{{step_3_title}}</h3>
      <p class="gahez-step-text">{{step_3_text}}</p>
    </div>
  </div>
</div>
<style>
.gahez-how { display: flex; flex-direction: column; gap: 26px; width: 100%; direction: rtl; text-align: start; }
.gahez-steps { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px; }
.gahez-step { display: flex; flex-direction: column; align-items: flex-start; gap: 10px; padding: 28px 24px; border-radius: 12px; background: var(--bde-background-color); }
.gahez-step-num { display: flex; align-items: center; justify-content: center; flex-shrink: 0; width: 44px; height: 44px; border-radius: 12px; background: var(--bde-palette-footer); color: #FFFFFF; font-size: 20px; line-height: 1; font-weight: 700; }
.gahez-step-title { margin: 4px 0 0; color: var(--bde-palette-text); font-size: 20px; line-height: 1.5; font-weight: 700; }
.gahez-step-text { margin: 0; color: var(--bde-palette-text); opacity: 0.75; font-size: 15px; line-height: 1.75; }
@media (max-width: 767px) {
.gahez-how { gap: 16px; }
.gahez-steps { grid-template-columns: minmax(0, 1fr); gap: 10px; }
.gahez-step { display: grid; grid-template-columns: auto minmax(0, 1fr); align-items: center; column-gap: 14px; row-gap: 0; padding: 14px 16px; }
.gahez-step-num { grid-row: span 2; width: 40px; height: 40px; font-size: 18px; }
.gahez-step-title { margin: 0; font-size: 17px; }
.gahez-step-text { font-size: 14px; line-height: 1.7; }
}
</style>
HTML,
];
foreach ($sections as $i => $markup) {
    $html($pid, $markup, $ids[$i]);
}

// 3. The store name, the product rows and the chips query, found in the saved tree.
$tree = $run('breakdance/get-post-tree', ['post_id' => $pid]);
$rows = []; $find($tree['root'], 'EssentialElements\\Wooproductslist', $rows);
$loops = []; $find($tree['root'], 'EssentialElements\\TermLoopBuilder', $loops);
$heroTitle = $byClass($pid, 'gahez-hero-title');
$row = function ($show, $count) use ($blockId) {
    return [
        'content' => ['content' => ['show_products' => $show, 'product_count' => $count, 'order_by' => 'date', 'advanced' => ['when_empty' => $blockId]]],
        'design' => ['layout' => ['products_per_row' => ['breakpoint_base' => 4, 'breakpoint_tablet_portrait' => 3, 'breakpoint_phone_landscape' => 2]]],
    ];
};
$termQuery = "return [\n    'taxonomy' => 'product_cat',\n    'hide_empty' => true,\n    'exclude' => [(int) get_option('default_product_cat')],\n    'number' => 12,\n    'orderby' => 'name',\n    'order' => 'ASC',\n];";
$run('breakdance/edit-post', ['post_id' => $pid, 'operations' => [
    ['op' => 'update', 'payload' => ['element_id' => $heroTitle, 'properties' => $siteTitle]],
    // The newest products, whatever is featured. Its when_empty must point STRAIGHT at the message block
    // (visitor message + owner add-product button), never at the empty step's "featured fallback" block:
    // a store import keeps only the Global Blocks the page references directly, so a message block reached
    // through the fallback block is dropped and an empty store showed nothing (found on a real import,
    // 2026-11-20). The row already shows the newest products, so the fallback adds nothing here.
    // tools/empty-states.php still repoints this row at its fallback; on blog 119 the row was pointed
    // back at the message block by hand, so after any rebuild set row 1's when_empty to
    // glowply_empty_states['empty'] again until the shared tool handles it.
    ['op' => 'update', 'payload' => ['element_id' => $rows[0], 'properties' => $row('all', 8)]],
    ['op' => 'update', 'payload' => ['element_id' => $rows[1], 'properties' => $row('sale', 4)]],
    ['op' => 'update', 'payload' => ['element_id' => $loops[0], 'properties' => ['content' => ['query' => ['load_terms_by_query' => true, 'term_query' => $termQuery]]]]],
]]);
$run('breakdance/set-home-page', ['post_id' => $pid]);

// 4. Header: logo, two links, search and mini cart on one row; on phones the search takes its own row.
// While the SiteLogo still shows the bundled default logo (no logo uploaded), the store name (site title)
// shows instead, as text. Once a logo is uploaded, the logo shows and the name hides. Without :has()
// support both :has rules are dropped, so it falls back to the logo alone. The logo image is drawn from
// the start edge and the mini cart has no side padding, so the header's edges line up with the content.
$h = $run('breakdance/create-template', ['title' => 'Gahez — الهيدر', 'post_type' => 'breakdance_header', 'template_type' => 'everywhere', 'rule_groups' => []]);
$hid = (int) $h['post_id'];
$html($hid, <<<'HTML'
<header class="gahez-header">
  <div class="gahez-header-row">
    <div class="gahez-logo-slot"></div>
    <nav class="gahez-nav">
      <a class="gahez-nav-link" href="/">الرئيسية</a>
      <a class="gahez-nav-link" href="/shop/">المنتجات</a>
    </nav>
    <div bd-woo="search" class="gahez-search"></div>
    <div bd-woo="mini-cart" class="gahez-cart"></div>
  </div>
</header>
<style>
.gahez-header { width: 100%; background: var(--bde-background-color); border-bottom: 1px solid rgba(0, 0, 0, 0.08); direction: rtl; }
.gahez-header-row { display: flex; align-items: center; gap: 28px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 14px 20px; }
.gahez-logo-slot { display: flex; align-items: center; flex-shrink: 0; min-width: 0; max-width: 260px; }
.gahez-logo-slot .glogo-img { max-height: 52px; object-fit: contain; object-position: right center; }
.gahez-logo-slot .glogo-fallback { display: block; color: var(--bde-palette-text); font-size: 22px; line-height: 1.4; font-weight: 700; overflow-wrap: anywhere; }
.gahez-logo-slot .gahez-brand-link { display: none; }
.gahez-logo-slot:has(img[src*="assets/default-logo"]) .gahez-brand-link { display: block; }
.gahez-logo-slot:has(img[src*="assets/default-logo"]) .bde-glowply-site-logo { display: none; }
.gahez-brand-link { min-width: 0; max-width: 100%; text-decoration: none; }
.gahez-brand-link:hover .gahez-brand-name { color: var(--bde-palette-button); }
.gahez-brand-name { margin: 0; overflow: hidden; color: var(--bde-palette-text); font-size: 22px; line-height: 1.5; font-weight: 700; white-space: nowrap; text-overflow: ellipsis; unicode-bidi: plaintext; }
.gahez-nav { display: flex; align-items: center; gap: 24px; }
.gahez-nav-link { color: var(--bde-palette-text); font-size: 15px; font-weight: 600; line-height: 1.5; text-decoration: none; white-space: nowrap; }
.gahez-nav-link:hover { color: var(--bde-palette-button); }
.gahez-search { flex: 0 1 340px; min-width: 0; margin-inline-start: auto; }
.gahez-search .bde-search-form-v2__form .bde-search-form-v2__field { height: 44px; padding-block: 0; padding-inline: 16px 54px; border: 1px solid rgba(0, 0, 0, 0.1); border-radius: 12px; background: var(--bde-palette-surface); color: var(--bde-palette-text); font-size: 15px; }
.gahez-search .bde-search-form-v2__form .bde-search-form-v2__field:focus { border-color: var(--bde-palette-text); background: var(--bde-background-color); }
.gahez-search .bde-search-form-v2__form .bde-search-form-v2__button { top: 4px; bottom: 4px; left: 4px; right: auto; padding: 0 12px; border-radius: 9px; background: var(--bde-palette-button); color: #FFFFFF; font-size: 15px; }
.gahez-search .bde-search-form-v2__form .bde-search-form-v2__button:hover { background: var(--bde-palette-footer); color: #FFFFFF; }
.gahez-cart { flex-shrink: 0; }
.gahez-cart img[src*="woocommerce-placeholder"] { opacity: 0; }
.gahez-cart .bde-mini-cart-toggle { gap: 8px; padding-left: 0; padding-right: 0; }
.gahez-cart .bde-mini-cart-toggle__counter { margin: 0; }
.gahez-cart .bde-mini-cart-toggle__subtotal { margin: 0; }
@media (max-width: 767px) {
.gahez-header-row { flex-wrap: wrap; gap: 10px 12px; padding: 10px 16px 12px; }
.gahez-logo-slot { order: 1; max-width: 120px; }
.gahez-brand-name { font-size: 17px; }
.gahez-logo-slot .bde-glowply-site-logo { min-width: 0; max-width: 100%; }
.gahez-logo-slot .glogo-img { max-height: 40px; }
.gahez-logo-slot .glogo-fallback { font-size: 17px; }
.gahez-nav { order: 2; gap: 14px; }
.gahez-nav-link { font-size: 14px; }
.gahez-cart { order: 3; margin-inline-start: auto; }
.gahez-cart .bde-mini-cart-toggle__subtotal { display: none; }
.gahez-search { order: 4; flex: 1 1 100%; margin-inline-start: 0; }
.gahez-search .bde-search-form-v2__form .bde-search-form-v2__field { height: 42px; font-size: 14px; }
}
</style>
HTML);
$slot = $byClass($hid, 'gahez-logo-slot');
$htree = $run('breakdance/get-post-tree', ['post_id' => $hid]);
$searches = []; $find($htree['root'], 'EssentialElements\\SearchFormV2', $searches);
$run('breakdance/edit-post', ['post_id' => $hid, 'operations' => [
    ['op' => 'insert', 'payload' => ['element_type' => 'GlowplyElements\\SiteLogo', 'parent_id' => $slot]],
    ['op' => 'update', 'payload' => ['element_id' => $searches[0], 'properties' => ['content' => ['content' => ['placeholder' => $demo['text']['search_placeholder']]]]]],
]]);
// The store name beside the logo, in the same slot, read live from the site title.
$html($hid, '<a class="gahez-brand-link" href="/"><h2 class="gahez-brand-name">اسم المتجر</h2></a>', $slot);
$run('breakdance/edit-post', ['post_id' => $hid, 'operations' => [
    ['op' => 'update', 'payload' => ['element_id' => $byClass($hid, 'gahez-brand-name'), 'properties' => $siteTitle]],
]]);
$out['header'] = $hid;

// 5. Footer: the store name (site title) and one fixed line, the page links, on the Footer colour.
// (No social or WhatsApp icons: the library's glowply-elements has no SocialIcons element.)
$f = $run('breakdance/create-template', ['title' => 'Gahez — الفوتر', 'post_type' => 'breakdance_footer', 'template_type' => 'everywhere', 'rule_groups' => []]);
$fid = (int) $f['post_id'];
$html($fid, <<<'HTML'
<footer class="gahez-footer">
  <div class="gahez-footer-inner">
    <div class="gahez-footer-brand">
      <h2 class="gahez-footer-name">اسم المتجر</h2>
      <p class="gahez-footer-text">{{footer_line}}</p>
    </div>
    <nav class="gahez-footer-links">
      <a class="gahez-footer-link" href="/">الرئيسية</a>
      <a class="gahez-footer-link" href="/shop/">المنتجات</a>
      <a class="gahez-footer-link" href="/cart/">السلة</a>
      <a class="gahez-footer-link" href="/my-account/">حسابي</a>
    </nav>
  </div>
</footer>
<style>
.gahez-footer { width: 100%; background: var(--bde-palette-footer); direction: rtl; }
.gahez-footer-inner { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-end; gap: 28px 48px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 48px 20px; text-align: start; }
.gahez-footer-brand { display: flex; flex-direction: column; gap: 8px; min-width: 0; max-width: 560px; }
.gahez-footer-name { margin: 0; color: #FFFFFF; font-size: 26px; line-height: 1.5; font-weight: 700; overflow-wrap: anywhere; }
.gahez-footer-text { margin: 0; color: #FFFFFF; opacity: 0.75; font-size: 15px; line-height: 1.8; }
.gahez-footer-links { display: flex; flex-wrap: wrap; gap: 10px 28px; }
.gahez-footer-link { color: #FFFFFF; opacity: 0.85; font-size: 15px; line-height: 1.6; text-decoration: none; }
.gahez-footer-link:hover { color: #FFFFFF; opacity: 1; text-decoration: underline; text-underline-offset: 5px; }
@media (max-width: 767px) {
.gahez-footer-inner { flex-direction: column; align-items: flex-start; gap: 22px; padding: 36px 16px; }
.gahez-footer-name { font-size: 22px; }
.gahez-footer-links { gap: 10px 22px; }
}
</style>
HTML);
$run('breakdance/edit-post', ['post_id' => $fid, 'operations' => [
    ['op' => 'update', 'payload' => ['element_id' => $byClass($fid, 'gahez-footer-name'), 'properties' => $siteTitle]],
]]);
$out['footer'] = $fid;

// 6. Single product: a square Surface gallery beside the details. The product wrapper puts its children in WooCommerce's div.product.
$p = $run('breakdance/create-template', ['title' => 'Gahez — صفحة المنتج', 'template_type' => 'product', 'rule_groups' => [], 'priority' => 20]);
$ppid = (int) $p['post_id'];
$html($ppid, <<<'HTML'
<div class="gahez-pdp-wrap">
  <div bd-woo="breadcrumbs" class="gahez-crumbs"></div>
  <div bd-woo="product" class="gahez-pdp">
    <div class="gahez-pdp-media">
      <div bd-woo="gallery" class="gahez-gallery"></div>
      <div bd-woo="gallery-thumbs" class="gahez-thumbs"></div>
    </div>
    <div class="gahez-pdp-info">
      <h1 bd-woo="title" class="gahez-pdp-title"></h1>
      <div bd-woo="price" class="gahez-pdp-price"></div>
      <div bd-woo="excerpt" class="gahez-pdp-excerpt"></div>
      <div bd-woo="add-to-cart" class="gahez-pdp-cart"></div>
      <div bd-woo="tabs" class="gahez-pdp-tabs"></div>
    </div>
  </div>
  <div class="gahez-related-head"><h2 class="gahez-h2">{{related_title}}</h2></div>
  <div bd-woo="related-products" class="gahez-products gahez-related"></div>
</div>
<style>
.gahez-pdp-wrap { display: flex; flex-direction: column; gap: 20px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 24px 20px 64px; direction: rtl; text-align: start; }
.gahez-crumbs { color: var(--bde-palette-text); font-size: 13px; }
.gahez-pdp { width: 100%; }
.gahez-pdp > .product { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 48px; align-items: start; }
.gahez-pdp-media { display: flex; flex-direction: column; gap: 12px; min-width: 0; }
.gahez-gallery { aspect-ratio: 1 / 1; max-height: min(80vh, 600px); border-radius: 12px; overflow: hidden; background: var(--bde-palette-surface); }
.gahez-gallery img[src*="woocommerce-placeholder"] { opacity: 0; }
.gahez-gallery img[src*="/images/placeholder"] { opacity: 0; }
.gahez-thumbs .swiper-slide { position: relative; width: 100%; aspect-ratio: 1 / 1; border: 2px solid transparent; border-radius: 12px; overflow: hidden; opacity: 0.6; transition: opacity 0.2s; }
.gahez-thumbs .bde-swiper__slide { position: absolute; inset: 0; display: block; }
.gahez-thumbs .bde-swiper__image { width: 100%; height: 100%; object-fit: cover; }
.gahez-thumbs .swiper-slide-thumb-active { border-color: var(--bde-palette-text); opacity: 1; }
.gahez-pdp-info { display: flex; flex-direction: column; gap: 16px; min-width: 0; padding-top: 8px; }
.gahez-pdp-title { margin: 0; color: var(--bde-palette-text); font-size: 32px; line-height: 1.5; font-weight: 700; }
.gahez-pdp-info .gahez-pdp-title { text-align: start; }
.gahez-pdp-price { color: var(--bde-palette-text); font-size: 24px; font-weight: 700; }
.gahez-pdp-price .price { display: inline-flex; flex-wrap: wrap; align-items: baseline; gap: 4px 10px; }
.gahez-pdp-price .price del { opacity: 0.55; font-size: 17px; font-weight: 400; }
.gahez-pdp-price .price ins { text-decoration: none; }
.gahez-pdp-excerpt { color: var(--bde-palette-text); font-size: 16px; line-height: 1.8; }
.gahez-pdp-cart { width: 100%; --bde-button-border-radius: 12px; }
.gahez-pdp-cart .button { border-radius: 12px; padding: 14px 32px; font-weight: 700; }
.gahez-pdp-cart .qty { border-radius: 12px; }
.gahez-pdp-tabs { width: 100%; }
.gahez-pdp .onsale { border-radius: 999px; background: var(--bde-palette-accent); color: var(--bde-palette-text); font-weight: 700; }
.gahez-related-head { margin-top: 32px; }
.gahez-pdp-wrap:not(:has(li.product)) .gahez-related-head { display: none; }
.gahez-related section.related > h2 { display: none; }
.gahez-related.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 4; }
.gahez-pdp-cart form.cart:not(.variations_form) { display: flex; flex-wrap: wrap; align-items: stretch; gap: 12px; }
.gahez-pdp-cart .woocommerce-variation-add-to-cart { display: flex; flex-wrap: wrap; align-items: stretch; gap: 12px; }
.gahez-pdp-cart .single_add_to_cart_button { flex: 1 1 200px; max-width: 360px; justify-content: center; }
.gahez-pdp-tabs .bde-accordion__button { text-align: start; }
.gahez-pdp-tabs .bde-accordion .bde-accordion__panel-content { text-align: start; }
@media (max-width: 1023px) {
.gahez-pdp > .product { gap: 32px; }
.gahez-pdp-title { font-size: 28px; }
.gahez-related.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 3; }
}
@media (max-width: 767px) {
.gahez-pdp-wrap { gap: 16px; padding: 16px 16px 44px; }
.gahez-pdp > .product { grid-template-columns: minmax(0, 1fr); gap: 18px; }
.gahez-pdp-info { gap: 14px; padding-top: 0; }
.gahez-pdp-title { font-size: 24px; }
.gahez-pdp-price { font-size: 20px; }
.gahez-related-head { margin-top: 20px; }
.gahez-related.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 2; }
}
</style>
HTML);
$out['product'] = $ppid;

// 7. Shop and every product archive: a Surface title bar with the hero's Accent disc, over the 4 / 3 / 2 grid.
$sh = $run('breakdance/create-template', ['title' => 'Gahez — صفحة المتجر', 'template_type' => 'all-product-archives', 'rule_groups' => [], 'priority' => 10]);
$sid = (int) $sh['post_id'];
$html($sid, <<<'HTML'
<div class="gahez-shop">
  <div class="gahez-titlebar">
    <div class="gahez-titlebar-shape"></div>
    <div bd-woo="breadcrumbs" class="gahez-crumbs gahez-titlebar-crumbs"></div>
    <h1 class="gahez-titlebar-title" bd-bind="archive_title" bd-params='{"disable_prefix":"true"}'></h1>
  </div>
  <div bd-woo="shop" class="gahez-products gahez-shop-grid"></div>
</div>
<style>
.gahez-shop { display: flex; flex-direction: column; gap: 28px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 24px 20px 64px; direction: rtl; text-align: start; }
.gahez-titlebar { position: relative; display: flex; flex-direction: column; gap: 6px; padding: 30px 32px; border-radius: 12px; background: var(--bde-palette-surface); overflow: hidden; }
.gahez-titlebar-shape { position: absolute; top: -70px; left: -50px; width: 180px; height: 180px; border-radius: 50%; background: var(--bde-palette-accent); }
.gahez-titlebar-crumbs { position: relative; z-index: 1; }
.gahez-titlebar-title { position: relative; z-index: 1; margin: 0; color: var(--bde-palette-text); font-size: 36px; line-height: 1.5; font-weight: 700; }
.gahez-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 4; }
@media (max-width: 1023px) {
.gahez-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 3; }
}
@media (max-width: 767px) {
.gahez-shop { gap: 18px; padding: 16px 16px 44px; }
.gahez-titlebar { padding: 20px 18px; }
.gahez-titlebar-shape { top: -50px; left: -40px; width: 110px; height: 110px; }
.gahez-titlebar-title { font-size: 26px; }
.gahez-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 2; }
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
.gahez-page { display: flex; flex-direction: column; gap: 28px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 24px 20px 64px; direction: rtl; text-align: start; }
.gahez-page-slot { width: 100%; --bde-button-border-radius: 12px; }
.gahez-page-slot .button { border-radius: 12px; }
.gahez-page-slot .product-thumbnail img { border-radius: 12px; background: var(--bde-palette-surface); }
.gahez-page-slot img[src*="woocommerce-placeholder"] { opacity: 0; }
@media (max-width: 767px) {
.gahez-page { gap: 18px; padding: 16px 16px 44px; }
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
    $html($wpid, '<div class="gahez-page"><div class="gahez-titlebar"><div class="gahez-titlebar-shape"></div><h1 class="gahez-titlebar-title">' . $title . '</h1></div><div class="gahez-page-slot"></div></div>' . $style);
    $style = '';
    $pslot = $byClass($wpid, 'gahez-page-slot');
    $run('breakdance/edit-post', ['post_id' => $wpid, 'operations' => [['op' => 'insert', 'payload' => ['element_type' => $element, 'parent_id' => $pslot]]]]);
    $out[$slug] = $wpid;
}

$out['warnings'] = $warnings;
echo wp_json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
