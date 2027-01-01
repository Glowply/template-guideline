<?php
/**
 * «شارع» layout step. Runs on the demo's library subsite through WP-CLI
 * (`eval`) after tools/demo-data.php, with `$demo` set by build-demo.js
 * (its `text` keys are listed in theme.json). Photo ids come from the
 * glowply_demo_build option the data step saved.
 *
 * Builds the empty-state block, the home page (7 root Sections, 1200px wide),
 * header, footer, single product and shop templates, and turns cart /
 * checkout / my-account into builder pages so the design library exports
 * them. Every class carries the subsite's css_prefix, which Breakdance
 * derives from the site title, so demo titles are "Shaare" and slugs start
 * with "shaare-".
 *
 * The look: square corners, 2px Text-coloured lines, an oversized headline on
 * an Accent block, 1:1 cards with the price on an Accent tag.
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
foreach (['hero', 'story'] as $role) {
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
// Every home Section is 1200px wide (Breakdance's default is 1120).
$section = function ($bg, $pad, $phonePad) use ($px) {
    return ['op' => 'insert', 'payload' => ['element_type' => 'EssentialElements\\Section', 'properties' => ['design' => [
        'background' => ['color' => $bg],
        'size' => ['width' => ['breakpoint_base' => 'custom'], 'container_width' => ['breakpoint_base' => $px(1200)]],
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
$blk = $run('breakdance/create-reusable-global-block', ['title' => 'Shaare — صف منتجات فاضي', 'preview' => ['width' => 900]]);
$blockId = (int) $blk['post_id'];
$html($blockId, <<<'HTML'
<p class="shaare-empty">{{empty_state}}</p>
<style>
.shaare-empty { margin: 0; padding: 24px; width: 100%; text-align: center; direction: rtl; color: var(--bde-palette-text); opacity: 0.7; font-size: 15px; }
</style>
HTML);
$out['empty_block'] = $blockId;

// 2. Home page and its root Sections.
$page = $run('breakdance/create-post', ['title' => 'الرئيسية', 'status' => 'publish', 'post_type' => 'page']);
$pid = (int) $page['post_id'];
$out['home'] = $pid;
$s = $run('breakdance/edit-post', ['post_id' => $pid, 'operations' => [
    $section('var(--bde-palette-footer)', 10, 8),
    $section('var(--bde-palette-accent)', 64, 24),
    $section('var(--bde-background-color)', 28, 18),
    $section('var(--bde-palette-surface)', 56, 32),
    $section('var(--bde-background-color)', 72, 40),
    $section('var(--bde-palette-footer)', 64, 40),
    $section('var(--bde-background-color)', 48, 32),
]]);
$ids = array_column($s['results'], 'element_id');
$out['sections'] = $ids;

// Shared card style for every product row (home rows, the empty-state fallback row, related products, shop).
$cards = <<<'HTML'
<style>
.shaare-products { width: 100%; }
.shaare-products.breakdance-woocommerce { --bde-woo-products-list-gap: 28px 20px; }
.shaare-products.breakdance-woocommerce ul.products li.product { position: relative; }
.shaare-products.breakdance-woocommerce ul.products li.product .bde-woo-product-image { position: relative; border: 2px solid var(--bde-palette-text); border-radius: 0; overflow: hidden; background: var(--bde-palette-surface); }
.shaare-products.breakdance-woocommerce ul.products li.product .bde-woo-product-image img { display: block; width: 100%; aspect-ratio: 1 / 1; object-fit: cover; transition: transform 0.35s ease; }
.shaare-products.breakdance-woocommerce ul.products li.product:hover .bde-woo-product-image img { transform: scale(1.04); }
.shaare-products.breakdance-woocommerce ul.products li.product .onsale { top: 10px; right: 10px; left: auto; z-index: 2; margin: 0; padding: 4px 10px; min-height: 0; min-width: 0; border-radius: 0; background: var(--bde-palette-footer); color: #FFFFFF; font-size: 12px; font-weight: 700; line-height: 1.5; }
.shaare-products.breakdance-woocommerce ul.products li.product .woocommerce-loop-product__title { margin: 14px 0 8px; color: var(--bde-palette-text); font-size: 15px; line-height: 1.6; font-weight: 500; }
.shaare-products.breakdance-woocommerce ul.products li.product h2.woocommerce-loop-product__title { text-align: start; }
.shaare-products.breakdance-woocommerce ul.products li.product .price { display: inline-flex; flex-wrap: wrap; align-items: baseline; align-self: flex-start; width: fit-content; max-width: 100%; gap: 2px 8px; padding: 2px 10px; background: var(--bde-palette-accent); color: var(--bde-palette-text); font-size: 19px; line-height: 1.5; font-weight: 700; }
.shaare-products.breakdance-woocommerce ul.products li.product .price del { opacity: 0.6; font-size: 14px; font-weight: 400; }
.shaare-products.breakdance-woocommerce ul.products li.product .price ins { text-decoration: none; }
.shaare-products.breakdance-woocommerce ul.products li.product .bde-woo-product-footer { margin-top: auto; padding-top: 12px; }
.shaare-products.breakdance-woocommerce ul.products li.product .button { width: 100%; justify-content: center; padding: 11px 12px; border: 2px solid var(--bde-palette-button); border-radius: 0; background: var(--bde-palette-button); color: #FFFFFF; font-size: 14px; font-weight: 700; }
.shaare-products.breakdance-woocommerce ul.products li.product .button:hover { border-color: var(--bde-palette-footer); background: var(--bde-palette-footer); color: #FFFFFF; }
@media (max-width: 767px) {
.shaare-products.breakdance-woocommerce { --bde-woo-products-list-gap: 20px 12px; }
.shaare-products.breakdance-woocommerce ul.products li.product .onsale { top: 6px; right: 6px; padding: 2px 8px; font-size: 11px; }
.shaare-products.breakdance-woocommerce ul.products li.product .woocommerce-loop-product__title { margin: 10px 0 6px; font-size: 13px; }
.shaare-products.breakdance-woocommerce ul.products li.product .price { padding: 1px 8px; font-size: 16px; }
.shaare-products.breakdance-woocommerce ul.products li.product .price del { font-size: 12px; }
.shaare-products.breakdance-woocommerce ul.products li.product .button { padding: 9px 8px; font-size: 13px; }
}
</style>
HTML;

$sections = [
<<<'HTML'
<div class="shaare-strip"><p class="shaare-strip-text">{{strip}}</p></div>
<style>
.shaare-strip { width: 100%; direction: rtl; text-align: center; }
.shaare-strip-text { margin: 0; color: #FFFFFF; font-size: 13px; font-weight: 700; line-height: 1.6; }
@media (max-width: 767px) {
.shaare-strip-text { font-size: 12px; }
}
</style>
HTML,
<<<'HTML'
<div class="shaare-hero">
  <div class="shaare-hero-text">
    <p class="shaare-hero-tag">{{hero_tag}}</p>
    <h1 class="shaare-hero-title">{{hero_title}}</h1>
    <p class="shaare-hero-lead">{{hero_lead}}</p>
    <a class="shaare-btn" href="/shop/">{{hero_button}}</a>
  </div>
  <div class="shaare-hero-media">
    <img class="shaare-hero-img" src="https://glowplylibrary.com/wp-includes/images/media/default.svg" alt="">
  </div>
</div>
<style>
.shaare-hero { display: grid; grid-template-columns: minmax(0, 7fr) minmax(0, 5fr); gap: 56px; align-items: center; width: 100%; direction: rtl; text-align: start; }
.shaare-hero-text { display: flex; flex-direction: column; align-items: flex-start; gap: 20px; min-width: 0; }
.shaare-hero-tag { margin: 0; padding: 6px 14px; background: var(--bde-palette-footer); color: #FFFFFF; font-size: 14px; font-weight: 700; line-height: 1.5; }
.shaare-hero-title { margin: 0; color: var(--bde-palette-text); font-size: 84px; line-height: 1.45; font-weight: 700; }
.shaare-hero-lead { margin: 0; max-width: 520px; color: var(--bde-palette-text); font-size: 18px; line-height: 1.8; }
.shaare-btn { display: inline-flex; align-items: center; justify-content: center; margin-top: 8px; padding: 15px 34px; border: 2px solid var(--bde-palette-button); border-radius: 0; background: var(--bde-palette-button); color: #FFFFFF; font-size: 16px; font-weight: 700; line-height: 1.5; text-decoration: none; }
.shaare-btn:hover { border-color: var(--bde-palette-footer); background: var(--bde-palette-footer); color: #FFFFFF; }
.shaare-hero-media { justify-self: center; width: 100%; max-width: 420px; min-width: 0; padding: 0 0 14px 14px; }
.shaare-hero-img { display: block; width: 100%; aspect-ratio: 4 / 5; object-fit: cover; object-position: center; border: 3px solid var(--bde-palette-text); border-radius: 0; background: var(--bde-palette-surface); box-shadow: -14px 14px 0 var(--bde-palette-text); }
@media (max-width: 1023px) {
.shaare-hero { gap: 32px; }
.shaare-hero-title { font-size: 60px; }
.shaare-hero-lead { font-size: 16px; }
}
@media (max-width: 767px) {
.shaare-hero { grid-template-columns: minmax(0, 1fr) minmax(0, 38%); gap: 18px; }
.shaare-hero-text { gap: 10px; }
.shaare-hero-tag { padding: 3px 10px; font-size: 12px; }
.shaare-hero-title { font-size: 36px; }
.shaare-hero-lead { font-size: 14px; line-height: 1.75; }
.shaare-btn { margin-top: 4px; padding: 10px 20px; font-size: 14px; }
.shaare-hero-media { max-width: none; padding: 0 0 8px 8px; }
.shaare-hero-img { border-width: 2px; box-shadow: -8px 8px 0 var(--bde-palette-text); }
}
@media (max-width: 479px) {
.shaare-hero-title { font-size: 32px; }
}
</style>
HTML,
<<<'HTML'
<div class="shaare-chips">
  <div class="shaare-head"><h2 class="shaare-h2">{{cats_title}}</h2><a class="shaare-link" href="/shop/">{{see_all}}</a></div>
  <div class="shaare-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="12" bd-orderby="name" bd-loop-name="Shaare category chip">
    <a class="shaare-chip" bd-href="term_permalink">
      <img class="shaare-chip-img" bd-src="woocommerce_category_image" bd-alt="term_name">
      <span class="shaare-chip-name" bd-bind="term_name"></span>
    </a>
  </div>
</div>
<style>
.shaare-chips { display: flex; flex-direction: column; gap: 18px; width: 100%; direction: rtl; text-align: start; }
.shaare-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; }
.shaare-h2 { margin: 0; color: var(--bde-palette-text); font-size: 40px; line-height: 1.5; font-weight: 700; }
.shaare-link { color: var(--bde-palette-text); font-size: 15px; font-weight: 700; line-height: 1.5; text-decoration: underline; text-decoration-thickness: 2px; text-underline-offset: 6px; white-space: nowrap; }
.shaare-link:hover { color: var(--bde-palette-text); opacity: 0.7; }
.shaare-cat-grid { display: flex; flex-wrap: wrap; gap: 12px; }
.shaare-chip { display: inline-flex; align-items: center; gap: 12px; flex-shrink: 0; padding-block: 6px; padding-inline: 6px 22px; border: 2px solid var(--bde-palette-text); border-radius: 0; background: var(--bde-background-color); text-decoration: none; transition: background 0.2s; }
.shaare-chip:hover { background: var(--bde-palette-accent); }
.shaare-chip-img { display: block; flex-shrink: 0; width: 44px; height: 44px; object-fit: cover; border-radius: 0; background: var(--bde-palette-surface); }
.shaare-chip-name { color: var(--bde-palette-text); font-size: 17px; line-height: 1.4; font-weight: 700; white-space: nowrap; }
@media (max-width: 767px) {
.shaare-chips { gap: 12px; }
.shaare-h2 { font-size: 26px; }
.shaare-link { font-size: 14px; }
.shaare-cat-grid { flex-wrap: nowrap; gap: 8px; overflow-x: auto; scrollbar-width: none; padding-bottom: 2px; }
.shaare-chip { gap: 8px; padding-inline: 4px 14px; padding-block: 4px; }
.shaare-chip-img { width: 36px; height: 36px; }
.shaare-chip-name { font-size: 15px; }
}
</style>
HTML,
<<<'HTML'
<div class="shaare-block">
  <div class="shaare-head shaare-head-rule"><h2 class="shaare-h2">{{new_title}}</h2><a class="shaare-link" href="/shop/">{{see_all}}</a></div>
  <div bd-woo="products" class="shaare-products"></div>
</div>
<style>
.shaare-block { display: flex; flex-direction: column; gap: 28px; width: 100%; direction: rtl; text-align: start; }
.shaare-head-rule { padding-bottom: 14px; border-bottom: 2px solid var(--bde-palette-text); }
@media (max-width: 767px) {
.shaare-block { gap: 18px; }
.shaare-head-rule { padding-bottom: 10px; }
}
</style>
HTML . $cards,
<<<'HTML'
<div class="shaare-story">
  <div class="shaare-story-media">
    <img class="shaare-story-img" src="https://glowplylibrary.com/wp-includes/images/media/default.svg" alt="">
  </div>
  <div class="shaare-story-text">
    <p class="shaare-eyebrow">{{story_eyebrow}}</p>
    <h2 class="shaare-story-title">{{story_title}}</h2>
    <p class="shaare-story-body">{{story_body}}</p>
    <a class="shaare-btn-outline" href="/shop/">{{story_button}}</a>
  </div>
</div>
<style>
.shaare-story { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 64px; align-items: center; width: 100%; direction: rtl; text-align: start; }
.shaare-story-media { min-width: 0; padding: 0 14px 14px 0; }
.shaare-story-img { display: block; width: 100%; aspect-ratio: 4 / 3; object-fit: cover; object-position: center; border: 3px solid var(--bde-palette-text); border-radius: 0; background: var(--bde-palette-surface); box-shadow: 14px 14px 0 var(--bde-palette-accent); }
.shaare-story-text { display: flex; flex-direction: column; align-items: flex-start; gap: 16px; min-width: 0; }
.shaare-eyebrow { margin: 0; color: var(--bde-palette-text); opacity: 0.7; font-size: 15px; font-weight: 700; line-height: 1.5; }
.shaare-story-title { margin: 0; color: var(--bde-palette-text); font-size: 48px; line-height: 1.5; font-weight: 700; }
.shaare-story-body { margin: 0; max-width: 500px; color: var(--bde-palette-text); font-size: 17px; line-height: 1.85; }
.shaare-btn-outline { display: inline-flex; align-items: center; justify-content: center; margin-top: 8px; padding: 13px 30px; border: 2px solid var(--bde-palette-text); border-radius: 0; color: var(--bde-palette-text); font-size: 15px; font-weight: 700; line-height: 1.5; text-decoration: none; }
.shaare-btn-outline:hover { border-color: var(--bde-palette-button); background: var(--bde-palette-button); color: #FFFFFF; }
@media (max-width: 1023px) {
.shaare-story { gap: 36px; }
.shaare-story-title { font-size: 38px; }
}
@media (max-width: 767px) {
.shaare-story { grid-template-columns: minmax(0, 1fr); gap: 24px; }
.shaare-story-media { padding: 0 8px 8px 0; }
.shaare-story-img { border-width: 2px; box-shadow: 8px 8px 0 var(--bde-palette-accent); }
.shaare-story-text { gap: 12px; }
.shaare-eyebrow { font-size: 13px; }
.shaare-story-title { font-size: 30px; }
.shaare-story-body { font-size: 15px; line-height: 1.8; }
.shaare-btn-outline { padding: 11px 22px; font-size: 14px; }
}
</style>
HTML,
<<<'HTML'
<div class="shaare-sale">
  <div class="shaare-sale-text">
    <p class="shaare-sale-tag">{{sale_tag}}</p>
    <h2 class="shaare-sale-title">{{sale_title}}</h2>
    <p class="shaare-sale-lead">{{sale_text}}</p>
    <a class="shaare-sale-link" href="/shop/">{{sale_button}}</a>
  </div>
  <div bd-woo="products" class="shaare-products shaare-sale-grid"></div>
</div>
<style>
.shaare-sale { display: grid; grid-template-columns: minmax(0, 5fr) minmax(0, 7fr); gap: 48px; align-items: center; width: 100%; direction: rtl; text-align: start; }
.shaare-sale-text { display: flex; flex-direction: column; align-items: flex-start; gap: 16px; min-width: 0; }
.shaare-sale-tag { margin: 0; padding: 4px 12px; background: var(--bde-palette-accent); color: var(--bde-palette-text); font-size: 14px; font-weight: 700; line-height: 1.5; }
.shaare-sale-title { margin: 0; color: #FFFFFF; font-size: 56px; line-height: 1.5; font-weight: 700; }
.shaare-sale-lead { margin: 0; color: #FFFFFF; opacity: 0.8; font-size: 16px; line-height: 1.8; }
.shaare-sale-link { color: #FFFFFF; font-size: 15px; font-weight: 700; line-height: 1.5; text-decoration: underline; text-decoration-thickness: 2px; text-underline-offset: 6px; }
.shaare-sale-link:hover { color: #FFFFFF; opacity: 0.75; }
.shaare-sale-grid.breakdance-woocommerce ul.products li.product { padding: 12px; background: var(--bde-background-color); }
.shaare-sale-grid.breakdance-woocommerce ul.products li.product .onsale { top: 22px; right: 22px; }
@media (max-width: 1023px) {
.shaare-sale { grid-template-columns: minmax(0, 1fr); gap: 28px; }
.shaare-sale-title { font-size: 44px; }
}
@media (max-width: 767px) {
.shaare-sale { gap: 20px; }
.shaare-sale-text { gap: 10px; }
.shaare-sale-tag { padding: 2px 10px; font-size: 12px; }
.shaare-sale-title { font-size: 32px; }
.shaare-sale-lead { font-size: 14px; }
.shaare-sale-grid.breakdance-woocommerce ul.products li.product { padding: 8px; }
.shaare-sale-grid.breakdance-woocommerce ul.products li.product .onsale { top: 14px; right: 14px; }
}
</style>
HTML,
<<<'HTML'
<div class="shaare-trust">
  <div class="shaare-trust-item">
    <div class="shaare-trust-badge"><svg class="shaare-trust-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" stroke-linejoin="miter"><path d="M6 7h12l-1 13H7L6 7z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg></div>
    <h3 class="shaare-trust-title">{{trust_1_title}}</h3>
    <p class="shaare-trust-text">{{trust_1_text}}</p>
  </div>
  <div class="shaare-trust-item">
    <div class="shaare-trust-badge"><svg class="shaare-trust-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" stroke-linejoin="miter"><path d="M4 18l1.5-4A7 7 0 1 1 9 19z"/><path d="M9 11h6"/></svg></div>
    <h3 class="shaare-trust-title">{{trust_2_title}}</h3>
    <p class="shaare-trust-text">{{trust_2_text}}</p>
  </div>
  <div class="shaare-trust-item">
    <div class="shaare-trust-badge"><svg class="shaare-trust-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" stroke-linejoin="miter"><path d="M9 14l-4-4 4-4"/><path d="M5 10h9a5 5 0 0 1 0 10h-2"/></svg></div>
    <h3 class="shaare-trust-title">{{trust_3_title}}</h3>
    <p class="shaare-trust-text">{{trust_3_text}}</p>
  </div>
</div>
<style>
.shaare-trust { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 2px; width: 100%; border-top: 2px solid var(--bde-palette-text); border-bottom: 2px solid var(--bde-palette-text); background: var(--bde-palette-text); direction: rtl; text-align: start; }
.shaare-trust-item { display: flex; flex-direction: column; align-items: flex-start; gap: 10px; padding: 28px 24px; background: var(--bde-background-color); }
.shaare-trust-badge { display: flex; align-items: center; justify-content: center; width: 48px; height: 48px; border-radius: 0; background: var(--bde-palette-accent); color: var(--bde-palette-text); }
.shaare-trust-svg { width: 24px; height: 24px; }
.shaare-trust-badge .shaare-trust-svg svg { width: 100%; height: 100%; }
.shaare-trust-title { margin: 0; color: var(--bde-palette-text); font-size: 22px; line-height: 1.5; font-weight: 700; }
.shaare-trust-text { margin: 0; color: var(--bde-palette-text); opacity: 0.75; font-size: 15px; line-height: 1.8; }
@media (max-width: 767px) {
.shaare-trust { grid-template-columns: minmax(0, 1fr); }
.shaare-trust-item { flex-direction: row; flex-wrap: wrap; align-items: center; gap: 4px 12px; padding: 16px 0; }
.shaare-trust-badge { width: 40px; height: 40px; }
.shaare-trust-svg { width: 20px; height: 20px; }
.shaare-trust-title { font-size: 18px; }
.shaare-trust-text { flex-basis: 100%; font-size: 14px; }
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
    ['op' => 'update', 'payload' => ['element_id' => $images[1], 'properties' => $photo($build['photos']['story'])]],
    // "New in": the newest products, whatever is featured.
    ['op' => 'update', 'payload' => ['element_id' => $rows[0], 'properties' => $row('all', 4, 4, 2)]],
    ['op' => 'update', 'payload' => ['element_id' => $rows[1], 'properties' => $row('sale', 4, 2, 2)]],
]]);
$run('breakdance/set-home-page', ['post_id' => $pid]);

// 4. Header: logo, links, search and mini cart on one row; on phones the links drop to a line that scrolls sideways.
$h = $run('breakdance/create-template', ['title' => 'Shaare — الهيدر', 'post_type' => 'breakdance_header', 'template_type' => 'everywhere', 'rule_groups' => []]);
$hid = (int) $h['post_id'];
$html($hid, <<<'HTML'
<header class="shaare-header">
  <div class="shaare-header-row">
    <div class="shaare-logo-slot"></div>
    <nav class="shaare-nav">
      <a class="shaare-nav-link" href="/">الرئيسية</a>
      <a class="shaare-nav-link" href="/shop/">المتجر</a>
      <a class="shaare-nav-link" href="/my-account/">حسابي</a>
    </nav>
    <div bd-woo="search" class="shaare-search"></div>
    <div bd-woo="mini-cart" class="shaare-cart"></div>
  </div>
</header>
<style>
.shaare-header { width: 100%; background: var(--bde-background-color); border-bottom: 2px solid var(--bde-palette-text); direction: rtl; }
.shaare-header-row { display: flex; align-items: center; gap: 32px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 14px 20px; }
.shaare-logo-slot { display: flex; align-items: center; flex-shrink: 0; }
.shaare-logo-slot .glogo-img { max-height: 56px; object-fit: contain; }
.shaare-nav { display: flex; align-items: center; gap: 28px; }
.shaare-nav-link { color: var(--bde-palette-text); font-size: 15px; font-weight: 700; line-height: 1.5; text-decoration: none; white-space: nowrap; }
.shaare-nav-link:hover { text-decoration: underline; text-decoration-thickness: 2px; text-underline-offset: 6px; }
.shaare-search { flex: 0 1 280px; min-width: 0; margin-inline-start: auto; }
.shaare-search .bde-search-form-v2__form .bde-search-form-v2__field { height: 44px; padding-block: 0; padding-inline: 14px 52px; border: 2px solid var(--bde-palette-text); border-radius: 0; background: var(--bde-background-color); color: var(--bde-palette-text); font-size: 15px; }
.shaare-search .bde-search-form-v2__form .bde-search-form-v2__button { top: 0; bottom: 0; left: 0; right: auto; padding: 0 14px; border-radius: 0; background: var(--bde-palette-text); color: #FFFFFF; font-size: 16px; }
.shaare-search .bde-search-form-v2__form .bde-search-form-v2__button:hover { background: var(--bde-palette-button); color: #FFFFFF; }
.shaare-cart { flex-shrink: 0; }
.shaare-cart .bde-mini-cart-toggle { gap: 8px; }
.shaare-cart .bde-mini-cart-toggle__counter { margin: 0; }
.shaare-cart .bde-mini-cart-toggle__subtotal { margin: 0; }
@media (max-width: 767px) {
.shaare-header-row { flex-wrap: wrap; gap: 10px 12px; padding: 10px 16px 0; }
.shaare-logo-slot { order: 1; max-width: 110px; }
.shaare-logo-slot .bde-glowply-site-logo { min-width: 0; max-width: 100%; }
.shaare-logo-slot .glogo-img { max-height: 44px; }
.shaare-search { order: 2; flex: 1 1 0; margin-inline-start: 0; }
.shaare-cart .bde-mini-cart-toggle__subtotal { display: none; }
.shaare-search .bde-search-form-v2__form .bde-search-form-v2__field { height: 40px; font-size: 14px; }
.shaare-cart { order: 3; }
.shaare-nav { order: 4; flex-basis: 100%; gap: 22px; overflow-x: auto; scrollbar-width: none; padding: 4px 0 10px; }
.shaare-nav-link { font-size: 14px; }
}
</style>
HTML);
$slot = $byClass($hid, 'shaare-logo-slot');
$htree = $run('breakdance/get-post-tree', ['post_id' => $hid]);
$searches = []; $find($htree['root'], 'EssentialElements\\SearchFormV2', $searches);
$run('breakdance/edit-post', ['post_id' => $hid, 'operations' => [
    ['op' => 'insert', 'payload' => ['element_type' => 'GlowplyElements\\SiteLogo', 'parent_id' => $slot]],
    ['op' => 'update', 'payload' => ['element_id' => $searches[0], 'properties' => ['content' => ['content' => ['placeholder' => $demo['text']['search_placeholder']]]]]],
]]);
$out['header'] = $hid;

// 5. Footer: big store name and line, two link columns, on the Footer colour. (No social icons: the library's glowply-elements has no SocialIcons element.)
$f = $run('breakdance/create-template', ['title' => 'Shaare — الفوتر', 'post_type' => 'breakdance_footer', 'template_type' => 'everywhere', 'rule_groups' => []]);
$fid = (int) $f['post_id'];
$html($fid, <<<'HTML'
<footer class="shaare-footer">
  <div class="shaare-footer-inner">
    <div class="shaare-footer-brand">
      <p class="shaare-footer-name" bd-bind="site_title"></p>
      <p class="shaare-footer-text">{{footer_line}}</p>
    </div>
    <div class="shaare-footer-col">
      <p class="shaare-footer-head">تسوّق</p>
      <a class="shaare-footer-link" href="/">الرئيسية</a>
      <a class="shaare-footer-link" href="/shop/">كل المنتجات</a>
    </div>
    <div class="shaare-footer-col">
      <p class="shaare-footer-head">حسابك</p>
      <a class="shaare-footer-link" href="/my-account/">حسابي</a>
      <a class="shaare-footer-link" href="/cart/">السلة</a>
      <a class="shaare-footer-link" href="/checkout/">إتمام الطلب</a>
    </div>
  </div>
</footer>
<style>
.shaare-footer { width: 100%; background: var(--bde-palette-footer); direction: rtl; }
.shaare-footer-inner { display: grid; grid-template-columns: minmax(0, 2fr) minmax(0, 1fr) minmax(0, 1fr); gap: 40px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 56px 20px; text-align: start; }
.shaare-footer-brand { display: flex; flex-direction: column; gap: 12px; max-width: 460px; }
.shaare-footer-name { margin: 0; color: #FFFFFF; font-size: 40px; line-height: 1.5; font-weight: 700; }
.shaare-footer-text { margin: 0; color: #FFFFFF; opacity: 0.75; font-size: 15px; line-height: 1.8; }
.shaare-footer-col { display: flex; flex-direction: column; align-items: flex-start; gap: 10px; padding-inline-start: 20px; border-inline-start: 2px solid rgba(255, 255, 255, 0.2); }
.shaare-footer-head { margin: 0 0 4px; color: #FFFFFF; font-size: 15px; font-weight: 700; line-height: 1.5; }
.shaare-footer-link { color: #FFFFFF; opacity: 0.8; font-size: 14px; line-height: 1.6; text-decoration: none; }
.shaare-footer-link:hover { color: #FFFFFF; opacity: 1; text-decoration: underline; text-underline-offset: 5px; }
@media (max-width: 767px) {
.shaare-footer-inner { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 28px 16px; padding: 40px 16px; }
.shaare-footer-brand { grid-column: 1 / -1; }
.shaare-footer-name { font-size: 30px; }
.shaare-footer-col { padding-inline-start: 14px; }
}
</style>
HTML);
$out['footer'] = $fid;

// 6. Single product: framed square photos beside the details. The product wrapper puts its children in WooCommerce's div.product.
$p = $run('breakdance/create-template', ['title' => 'Shaare — صفحة المنتج', 'template_type' => 'product', 'rule_groups' => [], 'priority' => 20]);
$ppid = (int) $p['post_id'];
$html($ppid, <<<'HTML'
<div class="shaare-pdp-wrap">
  <div bd-woo="breadcrumbs" class="shaare-crumbs"></div>
  <div bd-woo="product" class="shaare-pdp">
    <div class="shaare-pdp-media">
      <div bd-woo="gallery" class="shaare-gallery"></div>
      <div bd-woo="gallery-thumbs" class="shaare-thumbs"></div>
    </div>
    <div class="shaare-pdp-info">
      <h1 bd-woo="title" class="shaare-pdp-title"></h1>
      <div bd-woo="price" class="shaare-pdp-price"></div>
      <div bd-woo="excerpt" class="shaare-pdp-excerpt"></div>
      <div bd-woo="add-to-cart" class="shaare-pdp-cart"></div>
      <div bd-woo="tabs" class="shaare-pdp-tabs"></div>
    </div>
  </div>
  <div bd-woo="related-products" class="shaare-products shaare-related"></div>
</div>
<style>
.shaare-pdp-wrap { display: flex; flex-direction: column; gap: 24px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 24px 20px 64px; direction: rtl; text-align: start; }
.shaare-crumbs { color: var(--bde-palette-text); font-size: 13px; }
.shaare-pdp { width: 100%; }
.shaare-pdp > .product { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 56px; align-items: start; }
.shaare-pdp-media { display: flex; flex-direction: column; gap: 12px; min-width: 0; }
.shaare-gallery { aspect-ratio: 1 / 1; max-height: min(80vh, 620px); border: 2px solid var(--bde-palette-text); border-radius: 0; overflow: hidden; background: var(--bde-palette-surface); }
.shaare-thumbs .swiper-slide { position: relative; width: 100%; aspect-ratio: 1 / 1; border: 2px solid transparent; border-radius: 0; overflow: hidden; opacity: 0.6; transition: opacity 0.2s; }
.shaare-thumbs .bde-swiper__slide { position: absolute; inset: 0; display: block; }
.shaare-thumbs .bde-swiper__image { width: 100%; height: 100%; object-fit: cover; }
.shaare-thumbs .swiper-slide-thumb-active { opacity: 1; border-color: var(--bde-palette-text); }
.shaare-pdp-info { display: flex; flex-direction: column; align-items: flex-start; gap: 18px; min-width: 0; }
.shaare-pdp-title { margin: 0; color: var(--bde-palette-text); font-size: 40px; line-height: 1.5; font-weight: 700; }
.shaare-pdp-info .shaare-pdp-title { text-align: start; }
.shaare-pdp-price { color: var(--bde-palette-text); font-size: 26px; font-weight: 700; }
.shaare-pdp-price .price { display: inline-flex; flex-wrap: wrap; align-items: baseline; gap: 4px 12px; padding: 4px 14px; background: var(--bde-palette-accent); color: var(--bde-palette-text); line-height: 1.5; }
.shaare-pdp-price .price del { opacity: 0.6; font-size: 18px; font-weight: 400; }
.shaare-pdp-price .price ins { text-decoration: none; }
.shaare-pdp-excerpt { color: var(--bde-palette-text); font-size: 16px; line-height: 1.85; }
.shaare-pdp-cart { width: 100%; }
.shaare-pdp-tabs { width: 100%; }
.shaare-related { margin-top: 32px; }
.shaare-related.breakdance-woocommerce section.related.products > h2 { text-align: start; }
.shaare-related.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 4; }
.shaare-pdp-cart form.cart:not(.variations_form) { display: flex; flex-wrap: wrap; align-items: stretch; gap: 12px; }
.shaare-pdp-cart .woocommerce-variation-add-to-cart { display: flex; flex-wrap: wrap; align-items: stretch; gap: 12px; }
.shaare-pdp-cart .single_add_to_cart_button { flex: 1 1 200px; max-width: 360px; justify-content: center; }
.shaare-pdp-tabs .bde-accordion__button { text-align: start; }
.shaare-pdp-tabs .bde-accordion .bde-accordion__panel-content { text-align: start; }
@media (max-width: 1023px) {
.shaare-pdp > .product { gap: 32px; }
.shaare-pdp-title { font-size: 32px; }
.shaare-related.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 3; }
}
@media (max-width: 767px) {
.shaare-pdp-wrap { gap: 16px; padding: 16px 16px 44px; }
.shaare-pdp > .product { grid-template-columns: minmax(0, 1fr); gap: 20px; }
.shaare-pdp-info { gap: 14px; }
.shaare-pdp-title { font-size: 26px; }
.shaare-pdp-price { font-size: 21px; }
.shaare-related.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 2; }
}
</style>
HTML);
$out['product'] = $ppid;

// 7. Shop and every product archive: the title on an Accent block over the 1:1 grid.
$sh = $run('breakdance/create-template', ['title' => 'Shaare — صفحة المتجر', 'template_type' => 'all-product-archives', 'rule_groups' => [], 'priority' => 10]);
$sid = (int) $sh['post_id'];
$html($sid, <<<'HTML'
<div class="shaare-shop">
  <div class="shaare-shop-head">
    <div bd-woo="breadcrumbs" class="shaare-crumbs"></div>
    <h1 class="shaare-shop-title" bd-bind="archive_title" bd-params='{"disable_prefix":"true"}'></h1>
  </div>
  <div bd-woo="shop" class="shaare-products shaare-shop-grid"></div>
</div>
<style>
.shaare-shop { display: flex; flex-direction: column; gap: 28px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 24px 20px 64px; direction: rtl; text-align: start; }
.shaare-shop-head { display: flex; flex-direction: column; gap: 6px; padding: 28px 32px; border: 2px solid var(--bde-palette-text); background: var(--bde-palette-accent); }
.shaare-shop-title { margin: 0; color: var(--bde-palette-text); font-size: 56px; line-height: 1.5; font-weight: 700; }
.shaare-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 4; }
@media (max-width: 1023px) {
.shaare-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 3; }
}
@media (max-width: 767px) {
.shaare-shop { gap: 18px; padding: 16px 16px 44px; }
.shaare-shop-head { padding: 16px 18px; }
.shaare-shop-title { font-size: 34px; }
.shaare-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 2; }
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
.shaare-page { display: flex; flex-direction: column; gap: 28px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 32px 20px 64px; direction: rtl; text-align: start; }
.shaare-page-title { margin: 0; padding-bottom: 14px; border-bottom: 2px solid var(--bde-palette-text); color: var(--bde-palette-text); font-size: 48px; line-height: 1.5; font-weight: 700; }
.shaare-page-slot { width: 100%; }
@media (max-width: 767px) {
.shaare-page { gap: 18px; padding: 20px 16px 44px; }
.shaare-page-title { padding-bottom: 10px; font-size: 32px; }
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
    $html($wpid, '<div class="shaare-page"><h1 class="shaare-page-title">' . $title . '</h1><div class="shaare-page-slot"></div></div>' . $style);
    $style = '';
    $pslot = $byClass($wpid, 'shaare-page-slot');
    $run('breakdance/edit-post', ['post_id' => $wpid, 'operations' => [['op' => 'insert', 'payload' => ['element_type' => $element, 'parent_id' => $pslot]]]]);
    $out[$slug] = $wpid;
}

$out['warnings'] = $warnings;
echo wp_json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
