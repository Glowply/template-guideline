<?php
/**
 * «شطّور» layout step. Runs on the demo's library subsite through WP-CLI
 * (`eval`) after tools/demo-data.php, with `$demo` set by build-demo.js
 * (its `text` keys are listed in theme.json). Photo ids come from the
 * glowply_demo_build option the data step saved.
 *
 * Builds the empty-state block, the home page (7 root Sections, 1200px wide),
 * header (pill links, pill search, dotted edge), footer (rounded top), single
 * product and shop templates, and turns cart / checkout / my-account into
 * builder pages so the design library exports them. Every class carries the
 * subsite's css_prefix, which Breakdance derives from the site title, so demo
 * titles are "Shattour" and slugs start with "shattour-".
 *
 * Playful shapes are plain elements (circles, a blob, a ring) or CSS
 * gradients; no image files. Gradients that use a palette var() are written
 * with !important so the importer keeps them verbatim in custom CSS.
 * Fonts: Cairo (headings, 700, line-height >= 1.45) + Almarai (text, 400/700
 * only, running text line-height >= 1.8).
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
// Every home Section is 1200px wide.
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
$blk = $run('breakdance/create-reusable-global-block', ['title' => 'Shattour — صف منتجات فاضي', 'preview' => ['width' => 900]]);
$blockId = (int) $blk['post_id'];
$html($blockId, <<<'HTML'
<p class="shattour-empty">{{empty_state}}</p>
<style>
.shattour-empty { margin: 0; padding: 24px; width: 100%; text-align: center; direction: rtl; color: var(--bde-palette-text); opacity: 0.7; font-size: 15px; line-height: 1.8; }
</style>
HTML);
$out['empty_block'] = $blockId;

// 2. Home page and its root Sections.
$page = $run('breakdance/create-post', ['title' => 'الرئيسية', 'status' => 'publish', 'post_type' => 'page']);
$pid = (int) $page['post_id'];
$out['home'] = $pid;
$s = $run('breakdance/edit-post', ['post_id' => $pid, 'operations' => [
    $section('var(--bde-palette-accent)', 10, 8),
    $section('var(--bde-background-color)', 48, 20),
    $section('var(--bde-background-color)', 48, 32),
    $section('var(--bde-palette-surface)', 56, 36),
    $section('var(--bde-background-color)', 56, 32),
    $section('var(--bde-palette-surface)', 56, 36),
    $section('var(--bde-background-color)', 48, 32),
]]);
$ids = array_column($s['results'], 'element_id');
$out['sections'] = $ids;

$trustIcons = [
    '<svg class="shattour-trust-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 7h12l-1 13H7L6 7z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg>',
    '<svg class="shattour-trust-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 18l1.5-4A7 7 0 1 1 9 19z"/><path d="M9 11h6"/></svg>',
    '<svg class="shattour-trust-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 14l-4-4 4-4"/><path d="M5 10h9a5 5 0 0 1 0 10h-2"/></svg>',
];
$trust = '';
foreach ($trustIcons as $i => $svg) {
    $n = $i + 1;
    $trust .= '<div class="shattour-trust-item"><div class="shattour-trust-badge">' . $svg . '<div class="shattour-trust-spark"></div></div>'
        . '<div class="shattour-trust-body"><h3 class="shattour-trust-title">{{trust_' . $n . '_title}}</h3><p class="shattour-trust-text">{{trust_' . $n . '_text}}</p></div></div>';
}

$sections = [
<<<'HTML'
<div class="shattour-strip"><div class="shattour-strip-dot"></div><p class="shattour-strip-text">{{strip}}</p><div class="shattour-strip-dot"></div></div>
<style>
.shattour-strip { display: flex; align-items: center; justify-content: center; gap: 12px; width: 100%; direction: rtl; text-align: center; }
.shattour-strip-dot { flex-shrink: 0; width: 8px; height: 8px; border-radius: 50%; background: var(--bde-palette-button); }
.shattour-strip-text { margin: 0; color: var(--bde-palette-text); font-size: 14px; font-weight: 700; line-height: 1.6; }
@media (max-width: 767px) {
.shattour-strip { gap: 8px; }
.shattour-strip-dot { width: 6px; height: 6px; }
.shattour-strip-text { font-size: 13px; }
}
</style>
HTML,
<<<'HTML'
<div class="shattour-hero">
  <div class="shattour-hero-text">
    <p class="shattour-chip">{{hero_eyebrow}}</p>
    <h1 class="shattour-hero-title">{{hero_title}}</h1>
    <p class="shattour-hero-lead">{{hero_lead}}</p>
    <div class="shattour-actions"><a class="shattour-btn" href="/shop/">{{hero_button}}</a></div>
  </div>
  <div class="shattour-hero-media">
    <div class="shattour-shape-sun"></div>
    <div class="shattour-shape-blob"></div>
    <div class="shattour-shape-dots"></div>
    <img class="shattour-hero-img" src="https://glowplylibrary.com/wp-includes/images/media/default.svg" alt="">
    <div class="shattour-shape-ring"></div>
  </div>
</div>
<style>
.shattour-hero { display: grid; grid-template-columns: minmax(0, 1.05fr) minmax(0, 1fr); gap: 56px; align-items: center; width: 100%; direction: rtl; text-align: start; }
.shattour-hero-text { display: flex; flex-direction: column; align-items: flex-start; gap: 18px; }
.shattour-chip { display: inline-flex; align-items: center; margin: 0; padding: 6px 16px; border-radius: 999px; background: var(--bde-palette-accent); color: var(--bde-palette-text); font-size: 14px; font-weight: 700; line-height: 1.4; }
.shattour-hero-title { margin: 0; color: var(--bde-palette-text); font-size: 48px; line-height: 1.45; font-weight: 700; }
.shattour-hero-lead { margin: 0; max-width: 480px; color: var(--bde-palette-text); opacity: 0.8; font-size: 18px; line-height: 1.8; }
.shattour-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 6px; }
.shattour-btn { display: inline-flex; align-items: center; justify-content: center; padding: 14px 32px; border-radius: 999px; background: var(--bde-palette-button); color: #FFFFFF; font-size: 16px; font-weight: 700; line-height: 1.4; text-decoration: none; box-shadow: 0 5px 0 rgba(0, 0, 0, 0.14); transition: transform 0.2s; }
.shattour-btn:hover { background: var(--bde-palette-footer); color: #FFFFFF; transform: translateY(-2px); }
.shattour-hero-media { position: relative; width: 100%; max-width: 440px; margin-inline: auto; }
.shattour-hero-img { position: relative; z-index: 1; display: block; width: 100%; aspect-ratio: 4 / 5; object-fit: cover; border-radius: 220px 220px 32px 32px; }
.shattour-shape-sun { position: absolute; z-index: 0; top: -20px; left: -44px; width: 156px; height: 156px; border-radius: 50%; background: var(--bde-palette-accent); }
.shattour-shape-blob { position: absolute; z-index: 0; bottom: -28px; right: -40px; width: 210px; height: 180px; border-radius: 60% 40% 55% 45%; background: var(--bde-palette-surface); }
.shattour-shape-dots { position: absolute; z-index: 0; top: 34%; right: -56px; width: 96px; height: 128px; background-image: radial-gradient(circle, rgba(0, 0, 0, 0.2) 2.5px, transparent 3px); background-size: 16px 16px; }
.shattour-shape-ring { position: absolute; z-index: 2; bottom: 72px; left: -24px; width: 66px; height: 66px; border: 10px solid var(--bde-palette-button); border-radius: 50%; }
@media (max-width: 1023px) {
.shattour-hero { gap: 40px; }
.shattour-hero-title { font-size: 38px; }
.shattour-hero-lead { font-size: 17px; }
.shattour-shape-dots { display: none; }
}
@media (max-width: 767px) {
.shattour-hero { grid-template-columns: minmax(0, 1fr); gap: 22px; }
.shattour-hero-media { order: -1; max-width: none; }
.shattour-hero-img { aspect-ratio: auto; height: 220px; border-radius: 110px 110px 24px 24px; }
.shattour-shape-sun { top: -10px; left: -8px; width: 84px; height: 84px; }
.shattour-shape-blob { bottom: -12px; right: -8px; width: 120px; height: 90px; }
.shattour-shape-ring { bottom: 24px; left: -8px; width: 40px; height: 40px; border: 7px solid var(--bde-palette-button); }
.shattour-hero-text { gap: 12px; }
.shattour-chip { padding: 4px 12px; font-size: 13px; }
.shattour-hero-title { font-size: 30px; }
.shattour-hero-lead { font-size: 15px; }
.shattour-btn { padding: 12px 26px; font-size: 15px; }
}
</style>
HTML,
<<<'HTML'
<div class="shattour-block">
  <div class="shattour-head">
    <h2 class="shattour-h2">{{cats_title}}</h2>
    <p class="shattour-sub">{{cats_sub}}</p>
  </div>
  <div class="shattour-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="6" bd-orderby="name" bd-loop-name="Shattour category tile">
    <a class="shattour-cat" bd-href="term_permalink">
      <div class="shattour-cat-frame"><img class="shattour-cat-img" bd-src="woocommerce_category_image" bd-alt="term_name"></div>
      <span class="shattour-cat-name" bd-bind="term_name"></span>
    </a>
  </div>
</div>
<style>
.shattour-block { display: flex; flex-direction: column; gap: 28px; width: 100%; direction: rtl; text-align: start; }
.shattour-head { display: flex; flex-direction: column; align-items: center; gap: 6px; text-align: center; }
.shattour-h2 { margin: 0; color: var(--bde-palette-text); font-size: 32px; line-height: 1.45; font-weight: 700; }
.shattour-sub { margin: 0; color: var(--bde-palette-text); opacity: 0.75; font-size: 16px; line-height: 1.8; }
.shattour-cat-grid { display: flex; flex-wrap: wrap; justify-content: center; gap: 28px 44px; }
.shattour-cat { display: flex; flex-direction: column; align-items: center; gap: 14px; width: 196px; text-decoration: none; }
.shattour-cat-frame { width: 100%; padding: 10px; border-radius: 50%; background: var(--bde-palette-accent); transition: transform 0.25s; }
.shattour-cat:hover .shattour-cat-frame { transform: rotate(-5deg) scale(1.03); }
.shattour-cat-img { display: block; width: 100%; aspect-ratio: 1 / 1; object-fit: cover; border: 6px solid var(--bde-background-color); border-radius: 50%; background: var(--bde-palette-surface); }
.shattour-cat-name { padding: 6px 18px; border-radius: 999px; background: var(--bde-palette-surface); color: var(--bde-palette-text); font-size: 16px; font-weight: 700; line-height: 1.4; text-align: center; }
.shattour-cat:hover .shattour-cat-name { background: var(--bde-palette-button); color: #FFFFFF; }
@media (max-width: 767px) {
.shattour-block { gap: 20px; }
.shattour-h2 { font-size: 23px; }
.shattour-sub { font-size: 14px; }
.shattour-cat-grid { gap: 18px 12px; }
.shattour-cat { width: calc(33.333% - 8px); gap: 10px; }
.shattour-cat-frame { padding: 5px; }
.shattour-cat-img { border: 3px solid var(--bde-background-color); }
.shattour-cat-name { padding: 4px 10px; font-size: 13px; }
}
</style>
HTML,
<<<'HTML'
<div class="shattour-block">
  <div class="shattour-head-row">
    <div class="shattour-head-start"><h2 class="shattour-h2">{{featured_title}}</h2><div class="shattour-squiggle"></div></div>
    <a class="shattour-pill-link" href="/shop/">{{see_all}}</a>
  </div>
  <div bd-woo="products" class="shattour-products"></div>
</div>
<style>
.shattour-head-row { display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; }
.shattour-head-start { display: flex; flex-direction: column; align-items: flex-start; gap: 8px; }
.shattour-squiggle { width: 56px; height: 8px; border-radius: 999px; background: var(--bde-palette-accent); }
.shattour-pill-link { display: inline-flex; align-items: center; flex-shrink: 0; padding: 8px 18px; border: 2px solid var(--bde-palette-text); border-radius: 999px; color: var(--bde-palette-text); font-size: 14px; font-weight: 700; line-height: 1.4; text-decoration: none; white-space: nowrap; }
.shattour-pill-link:hover { background: var(--bde-palette-text); color: #FFFFFF; }
.shattour-products { width: 100%; }
.shattour-products.breakdance-woocommerce { --bde-woo-products-list-gap: 24px; }
.shattour-products.breakdance-woocommerce ul.products li.product { padding: 12px 12px 16px; border: 2px solid rgba(0, 0, 0, 0.06); border-radius: 24px; background: var(--bde-background-color); }
.shattour-products.breakdance-woocommerce ul.products li.product .bde-woo-product-image { border-radius: 18px; overflow: hidden; background: var(--bde-palette-surface); }
.shattour-products.breakdance-woocommerce ul.products li.product .bde-woo-product-image img { width: 100%; aspect-ratio: 1 / 1; object-fit: cover; }
.shattour-products.breakdance-woocommerce ul.products li.product .woocommerce-loop-product__title { margin: 12px 4px 4px; color: var(--bde-palette-text); font-size: 16px; line-height: 1.5; font-weight: 700; }
.shattour-products.breakdance-woocommerce ul.products li.product h2.woocommerce-loop-product__title { text-align: start; }
.shattour-products.breakdance-woocommerce ul.products li.product .price { flex-wrap: wrap; align-items: baseline; gap: 2px 8px; margin: 0 4px; color: var(--bde-palette-text); font-size: 16px; font-weight: 700; }
.shattour-products.breakdance-woocommerce ul.products li.product .price del { opacity: 0.55; font-size: 14px; font-weight: 400; }
.shattour-products.breakdance-woocommerce ul.products li.product .bde-woo-product-footer { margin-top: auto; padding-top: 12px; }
.shattour-products.breakdance-woocommerce ul.products li.product .button { width: 100%; justify-content: center; padding: 11px 14px; border-radius: 999px; font-size: 15px; font-weight: 700; }
.shattour-products.breakdance-woocommerce ul.products li.product .onsale { border-radius: 999px; background: var(--bde-palette-accent); color: var(--bde-palette-text); font-weight: 700; }
@media (max-width: 767px) {
.shattour-head-row { align-items: center; }
.shattour-squiggle { width: 40px; height: 6px; }
.shattour-pill-link { padding: 6px 14px; font-size: 13px; }
.shattour-products.breakdance-woocommerce { --bde-woo-products-list-gap: 12px; }
.shattour-products.breakdance-woocommerce ul.products li.product { padding: 8px 8px 12px; border-radius: 20px; }
.shattour-products.breakdance-woocommerce ul.products li.product .bde-woo-product-image { border-radius: 14px; }
.shattour-products.breakdance-woocommerce ul.products li.product .woocommerce-loop-product__title { margin: 10px 2px 2px; font-size: 14px; }
.shattour-products.breakdance-woocommerce ul.products li.product .price { margin: 0 2px; font-size: 15px; }
.shattour-products.breakdance-woocommerce ul.products li.product .button { padding: 9px 10px; font-size: 13px; }
}
</style>
HTML,
<<<'HTML'
<div class="shattour-story">
  <div class="shattour-bubble-a"></div>
  <div class="shattour-bubble-b"></div>
  <div class="shattour-bubble-c"></div>
  <div class="shattour-story-text">
    <p class="shattour-story-eyebrow">{{story_eyebrow}}</p>
    <h2 class="shattour-story-title">{{story_title}}</h2>
    <p class="shattour-story-body">{{story_body}}</p>
    <div class="shattour-actions"><a class="shattour-btn-accent" href="/shop/">{{story_button}}</a></div>
  </div>
  <div class="shattour-story-media"><img class="shattour-story-img" src="https://glowplylibrary.com/wp-includes/images/media/default.svg" alt=""></div>
</div>
<style>
.shattour-story { position: relative; display: grid; grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr); gap: 48px; align-items: center; width: 100%; padding: 56px; border-radius: 40px; background: var(--bde-palette-footer); overflow: hidden; direction: rtl; text-align: start; }
.shattour-bubble-a { position: absolute; top: -80px; left: -80px; width: 240px; height: 240px; border-radius: 50%; background: rgba(255, 255, 255, 0.06); }
.shattour-bubble-b { position: absolute; bottom: 40px; right: 46%; width: 26px; height: 26px; border-radius: 50%; background: var(--bde-palette-accent); }
.shattour-bubble-c { position: absolute; top: 44px; right: 50%; width: 46px; height: 46px; border: 6px solid rgba(255, 255, 255, 0.22); border-radius: 50%; }
.shattour-story-text { position: relative; z-index: 1; display: flex; flex-direction: column; align-items: flex-start; gap: 14px; }
.shattour-story-eyebrow { margin: 0; padding: 5px 14px; border-radius: 999px; background: var(--bde-palette-accent); color: var(--bde-palette-text); font-size: 13px; font-weight: 700; line-height: 1.4; }
.shattour-story-title { margin: 0; color: #FFFFFF; font-size: 32px; line-height: 1.45; font-weight: 700; }
.shattour-story-body { margin: 0; max-width: 520px; color: #FFFFFF; opacity: 0.85; font-size: 17px; line-height: 1.9; }
.shattour-btn-accent { display: inline-flex; align-items: center; justify-content: center; padding: 13px 28px; border-radius: 999px; background: var(--bde-palette-accent); color: var(--bde-palette-text); font-size: 16px; font-weight: 700; line-height: 1.4; text-decoration: none; transition: transform 0.2s; }
.shattour-btn-accent:hover { background: #FFFFFF; color: var(--bde-palette-text); transform: translateY(-2px); }
.shattour-story-media { position: relative; z-index: 1; width: 100%; max-width: 340px; margin-inline: auto; }
.shattour-story-img { display: block; width: 100%; aspect-ratio: 1 / 1; object-fit: cover; border: 10px solid var(--bde-palette-accent); border-radius: 50%; }
@media (max-width: 1023px) {
.shattour-story { gap: 32px; padding: 40px; }
.shattour-story-title { font-size: 28px; }
.shattour-story-body { font-size: 16px; }
}
@media (max-width: 767px) {
.shattour-story { grid-template-columns: minmax(0, 1fr); gap: 22px; padding: 28px 22px; border-radius: 28px; }
.shattour-story-media { order: -1; max-width: 200px; }
.shattour-story-img { border: 7px solid var(--bde-palette-accent); }
.shattour-story-title { font-size: 23px; }
.shattour-story-body { font-size: 15px; line-height: 1.85; }
.shattour-bubble-b { right: auto; bottom: 22px; left: 22px; }
.shattour-bubble-c { display: none; }
.shattour-btn-accent { padding: 11px 22px; font-size: 15px; }
}
</style>
HTML,
<<<'HTML'
<div class="shattour-block">
  <div class="shattour-head-row">
    <div class="shattour-head-start"><p class="shattour-tag">{{sale_tag}}</p><h2 class="shattour-h2">{{sale_title}}</h2></div>
    <a class="shattour-pill-link" href="/shop/">{{see_all}}</a>
  </div>
  <div bd-woo="products" class="shattour-products"></div>
</div>
<style>
.shattour-tag { margin: 0; padding: 4px 14px; border-radius: 999px; background: var(--bde-palette-button); color: #FFFFFF; font-size: 13px; font-weight: 700; line-height: 1.4; }
</style>
HTML,
'<div class="shattour-trust">' . $trust . '</div>' . <<<'HTML'
<style>
.shattour-trust { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; width: 100%; direction: rtl; text-align: start; }
.shattour-trust-item { display: flex; flex-direction: column; align-items: flex-start; gap: 14px; padding: 28px 24px; border-radius: 24px; background: var(--bde-palette-surface); }
.shattour-trust-badge { position: relative; display: flex; align-items: center; justify-content: center; flex-shrink: 0; width: 56px; height: 56px; border-radius: 50%; background: var(--bde-palette-accent); color: var(--bde-palette-text); }
.shattour-trust-spark { position: absolute; top: -2px; left: -2px; width: 16px; height: 16px; border: 3px solid var(--bde-palette-surface); border-radius: 50%; background: var(--bde-palette-button); }
.shattour-trust-svg { width: 26px; height: 26px; }
.shattour-trust-badge .shattour-trust-svg svg { width: 100%; height: 100%; }
.shattour-trust-body { display: flex; flex-direction: column; gap: 6px; min-width: 0; }
.shattour-trust-title { margin: 0; color: var(--bde-palette-text); font-size: 19px; line-height: 1.45; font-weight: 700; }
.shattour-trust-text { margin: 0; color: var(--bde-palette-text); opacity: 0.78; font-size: 15px; line-height: 1.8; }
@media (max-width: 1023px) {
.shattour-trust { gap: 16px; }
.shattour-trust-item { padding: 22px 18px; }
}
@media (max-width: 767px) {
.shattour-trust { grid-template-columns: minmax(0, 1fr); gap: 12px; }
.shattour-trust-item { flex-direction: row; gap: 14px; padding: 18px; border-radius: 20px; }
.shattour-trust-badge { width: 48px; height: 48px; }
.shattour-trust-svg { width: 22px; height: 22px; }
.shattour-trust-title { font-size: 17px; }
.shattour-trust-text { font-size: 14px; }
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
$row = function ($show) use ($blockId) {
    return [
        'content' => ['content' => ['show_products' => $show, 'product_count' => 4, 'order_by' => 'date', 'advanced' => ['when_empty' => $blockId]]],
        'design' => ['layout' => ['products_per_row' => ['breakpoint_base' => 4, 'breakpoint_tablet_portrait' => 3, 'breakpoint_phone_landscape' => 2]]],
    ];
};
$run('breakdance/edit-post', ['post_id' => $pid, 'operations' => [
    ['op' => 'update', 'payload' => ['element_id' => $images[0], 'properties' => $photo($build['photos']['hero'], true)]],
    ['op' => 'update', 'payload' => ['element_id' => $images[1], 'properties' => $photo($build['photos']['story'])]],
    ['op' => 'update', 'payload' => ['element_id' => $rows[0], 'properties' => $row('featured')]],
    ['op' => 'update', 'payload' => ['element_id' => $rows[1], 'properties' => $row('sale')]],
]]);
$run('breakdance/set-home-page', ['post_id' => $pid]);

// 4. Header: logo, pill links, pill search and mini cart over a dotted edge. On phones the links scroll in their own row and the search takes the last row.
$h = $run('breakdance/create-template', ['title' => 'Shattour — الهيدر', 'post_type' => 'breakdance_header', 'template_type' => 'everywhere', 'rule_groups' => []]);
$hid = (int) $h['post_id'];
$html($hid, <<<'HTML'
<header class="shattour-header">
  <div class="shattour-header-row">
    <div class="shattour-logo-slot"></div>
    <nav class="shattour-nav">
      <a class="shattour-nav-link" href="/">الرئيسية</a>
      <a class="shattour-nav-link" href="/shop/">المتجر</a>
      <a class="shattour-nav-link" href="/my-account/">حسابي</a>
    </nav>
    <div class="shattour-header-tools">
      <div bd-woo="search" class="shattour-search"></div>
      <div bd-woo="mini-cart" class="shattour-cart"></div>
    </div>
  </div>
  <div class="shattour-header-dots"></div>
</header>
<style>
.shattour-header { width: 100%; background: var(--bde-background-color); direction: rtl; }
.shattour-header-row { display: flex; align-items: center; gap: 28px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 14px 20px; }
.shattour-logo-slot { display: flex; align-items: center; flex-shrink: 0; }
.shattour-logo-slot .glogo-img { max-height: 56px; object-fit: contain; }
.shattour-nav { display: flex; align-items: center; gap: 6px; flex: 1; }
.shattour-nav-link { padding: 8px 16px; border-radius: 999px; color: var(--bde-palette-text); font-size: 15px; font-weight: 700; line-height: 1.4; text-decoration: none; white-space: nowrap; }
.shattour-nav-link:hover { background: var(--bde-palette-surface); color: var(--bde-palette-text); }
.shattour-header-tools { display: flex; align-items: center; gap: 14px; }
.shattour-search { width: 260px; }
.shattour-search .bde-search-form-v2__form .bde-search-form-v2__field { height: 44px; padding-block: 0; padding-inline: 18px 52px; border: 2px solid rgba(0, 0, 0, 0.08); border-radius: 999px; background: var(--bde-palette-surface); color: var(--bde-palette-text); font-size: 14px; }
.shattour-search .bde-search-form-v2__form .bde-search-form-v2__field:focus { border-color: var(--bde-palette-button); background: var(--bde-background-color); }
.shattour-search .bde-search-form-v2__form .bde-search-form-v2__button { top: 4px; bottom: 4px; left: 4px; right: auto; padding: 0 12px; border-radius: 999px; background: var(--bde-palette-button); color: #FFFFFF; font-size: 15px; }
.shattour-search .bde-search-form-v2__form .bde-search-form-v2__button:hover { background: var(--bde-palette-footer); color: #FFFFFF; }
.shattour-header-dots { width: 100%; height: 8px; background-image: radial-gradient(circle, var(--bde-palette-accent) 4px, transparent 4.5px) !important; background-size: 20px 8px !important; background-position: center !important; }
.shattour-cart .bde-mini-cart-toggle { gap: 8px; }
.shattour-cart .bde-mini-cart-toggle__counter { margin: 0; }
.shattour-cart .bde-mini-cart-toggle__subtotal { margin: 0; }
@media (max-width: 767px) {
.shattour-header-row { flex-wrap: wrap; gap: 10px 12px; padding: 10px 16px; }
.shattour-logo-slot .glogo-img { max-height: 44px; }
.shattour-header-tools { display: contents; }
.shattour-cart { margin-inline-start: auto; }
.shattour-nav { order: 3; flex-basis: 100%; gap: 6px; overflow-x: auto; scrollbar-width: none; }
.shattour-nav-link { padding: 5px 14px; background: var(--bde-palette-surface); font-size: 14px; }
.shattour-search { order: 4; flex-basis: 100%; width: 100%; }
.shattour-search .bde-search-form-v2__form .bde-search-form-v2__field { height: 42px; }
}
</style>
HTML);
$slot = $byClass($hid, 'shattour-logo-slot');
$htree = $run('breakdance/get-post-tree', ['post_id' => $hid]);
$searches = []; $find($htree['root'], 'EssentialElements\\SearchFormV2', $searches);
$hops = [['op' => 'insert', 'payload' => ['element_type' => 'GlowplyElements\\SiteLogo', 'parent_id' => $slot]]];
if ($searches) {
    $hops[] = ['op' => 'update', 'payload' => ['element_id' => $searches[0], 'properties' => ['content' => ['content' => ['placeholder' => $demo['text']['search_placeholder']]]]]];
}
$run('breakdance/edit-post', ['post_id' => $hid, 'operations' => $hops]);
$out['header'] = $hid;

// 5. Footer: store name, line and pill links on the Footer colour, rounded top corners and two bubbles. (No social icons: the library's glowply-elements has no SocialIcons element.)
$f = $run('breakdance/create-template', ['title' => 'Shattour — الفوتر', 'post_type' => 'breakdance_footer', 'template_type' => 'everywhere', 'rule_groups' => []]);
$fid = (int) $f['post_id'];
$html($fid, <<<'HTML'
<footer class="shattour-footer">
  <div class="shattour-footer-sun"></div>
  <div class="shattour-footer-ring"></div>
  <div class="shattour-footer-inner">
    <div class="shattour-footer-brand">
      <p class="shattour-footer-name" bd-bind="site_title"></p>
      <p class="shattour-footer-text">{{footer_line}}</p>
    </div>
    <nav class="shattour-footer-links">
      <a class="shattour-footer-link" href="/shop/">المتجر</a>
      <a class="shattour-footer-link" href="/cart/">السلة</a>
      <a class="shattour-footer-link" href="/checkout/">إتمام الطلب</a>
      <a class="shattour-footer-link" href="/my-account/">حسابي</a>
    </nav>
  </div>
</footer>
<style>
.shattour-footer { position: relative; width: 100%; margin-top: 8px; border-radius: 40px 40px 0 0; background: var(--bde-palette-footer); overflow: hidden; direction: rtl; }
.shattour-footer-sun { position: absolute; top: -70px; left: -50px; width: 190px; height: 190px; border-radius: 50%; background: var(--bde-palette-accent); opacity: 0.9; }
.shattour-footer-ring { position: absolute; bottom: 28px; left: 170px; width: 40px; height: 40px; border: 6px solid rgba(255, 255, 255, 0.2); border-radius: 50%; }
.shattour-footer-inner { position: relative; z-index: 1; display: flex; justify-content: space-between; align-items: flex-start; gap: 40px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 56px 20px 48px; text-align: start; }
.shattour-footer-brand { display: flex; flex-direction: column; gap: 10px; max-width: 440px; }
.shattour-footer-name { margin: 0; color: #FFFFFF; font-size: 22px; line-height: 1.45; font-weight: 700; }
.shattour-footer-text { margin: 0; color: #FFFFFF; opacity: 0.8; font-size: 15px; line-height: 1.8; }
.shattour-footer-links { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; max-width: 460px; margin-inline-end: 140px; }
.shattour-footer-link { padding: 7px 16px; border: 2px solid rgba(255, 255, 255, 0.22); border-radius: 999px; color: #FFFFFF; font-size: 14px; font-weight: 700; line-height: 1.4; text-decoration: none; }
.shattour-footer-link:hover { background: #FFFFFF; color: var(--bde-palette-footer); }
@media (max-width: 1023px) {
.shattour-footer-links { margin-inline-end: 90px; }
}
@media (max-width: 767px) {
.shattour-footer { border-radius: 28px 28px 0 0; }
.shattour-footer-sun { top: -50px; left: -50px; width: 120px; height: 120px; }
.shattour-footer-ring { display: none; }
.shattour-footer-inner { flex-direction: column; gap: 22px; padding: 44px 20px 36px; }
.shattour-footer-links { gap: 8px; margin-inline-end: 0; }
.shattour-footer-link { padding: 6px 14px; font-size: 13px; }
}
</style>
HTML);
$out['footer'] = $fid;

// 6. Single product: a rounded square gallery beside the details. The product wrapper puts its children in WooCommerce's div.product.
$p = $run('breakdance/create-template', ['title' => 'Shattour — صفحة المنتج', 'template_type' => 'product', 'rule_groups' => [], 'priority' => 20]);
$ppid = (int) $p['post_id'];
$html($ppid, <<<'HTML'
<div class="shattour-pdp-wrap">
  <div bd-woo="breadcrumbs" class="shattour-crumbs"></div>
  <div bd-woo="product" class="shattour-pdp">
    <div class="shattour-pdp-media">
      <div bd-woo="gallery" class="shattour-gallery"></div>
      <div bd-woo="gallery-thumbs" class="shattour-thumbs"></div>
    </div>
    <div class="shattour-pdp-info">
      <h1 bd-woo="title" class="shattour-pdp-title"></h1>
      <div bd-woo="price" class="shattour-pdp-price"></div>
      <div bd-woo="excerpt" class="shattour-pdp-excerpt"></div>
      <div bd-woo="add-to-cart" class="shattour-pdp-cart"></div>
      <div bd-woo="tabs" class="shattour-pdp-tabs"></div>
    </div>
  </div>
  <div class="shattour-related-head"><h2 class="shattour-h2">منتجات تانية ممكن تعجبك</h2><div class="shattour-squiggle"></div></div>
  <div bd-woo="related-products" class="shattour-products shattour-related"></div>
</div>
<style>
.shattour-pdp-wrap { display: flex; flex-direction: column; gap: 20px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 28px 20px 64px; direction: rtl; text-align: start; }
.shattour-crumbs { color: var(--bde-palette-text); font-size: 13px; }
.shattour-pdp { width: 100%; }
.shattour-pdp > .product { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 48px; align-items: start; }
.shattour-pdp-media { display: flex; flex-direction: column; gap: 12px; min-width: 0; }
.shattour-gallery { aspect-ratio: 1 / 1; max-height: min(80vh, 600px); border-radius: 32px; overflow: hidden; background: var(--bde-palette-surface); }
.shattour-thumbs .swiper-slide { position: relative; width: 100%; aspect-ratio: 1 / 1; border: 2px solid transparent; border-radius: 18px; overflow: hidden; opacity: 0.6; transition: opacity 0.2s; }
.shattour-thumbs .bde-swiper__slide { position: absolute; inset: 0; display: block; }
.shattour-thumbs .bde-swiper__image { width: 100%; height: 100%; object-fit: cover; }
.shattour-thumbs .swiper-slide-thumb-active { border-color: var(--bde-palette-button); opacity: 1; }
.shattour-pdp-info { display: flex; flex-direction: column; gap: 16px; min-width: 0; padding-top: 8px; }
.shattour-pdp-title { margin: 0; color: var(--bde-palette-text); font-size: 32px; line-height: 1.45; font-weight: 700; }
.shattour-pdp-info .shattour-pdp-title { text-align: start; }
.shattour-pdp-price { color: var(--bde-palette-text); font-size: 24px; font-weight: 700; }
.shattour-pdp-price .price { flex-wrap: wrap; align-items: baseline; gap: 4px 10px; }
.shattour-pdp-price .price del { opacity: 0.55; font-size: 17px; font-weight: 400; }
.shattour-pdp-excerpt { color: var(--bde-palette-text); font-size: 16px; line-height: 1.8; }
.shattour-pdp-cart { --bde-button-border-radius: 999px; }
.shattour-pdp-cart .button { border-radius: 999px; padding: 14px 32px; font-weight: 700; }
.shattour-pdp-cart .qty { border-radius: 999px; }
.shattour-pdp .onsale { border-radius: 999px; background: var(--bde-palette-accent); color: var(--bde-palette-text); font-weight: 700; }
.shattour-related-head { display: flex; flex-direction: column; align-items: flex-start; gap: 8px; margin-top: 32px; }
.shattour-pdp-wrap:not(:has(li.product)) .shattour-related-head { display: none; }
.shattour-related section.related > h2 { display: none; }
.shattour-related.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 4; }
.shattour-pdp-cart form.cart:not(.variations_form) { display: flex; flex-wrap: wrap; align-items: stretch; gap: 12px; }
.shattour-pdp-cart .woocommerce-variation-add-to-cart { display: flex; flex-wrap: wrap; align-items: stretch; gap: 12px; }
.shattour-pdp-cart .single_add_to_cart_button { flex: 1 1 200px; max-width: 360px; justify-content: center; }
.shattour-pdp-tabs .bde-accordion__button { text-align: start; }
.shattour-pdp-tabs .bde-accordion .bde-accordion__panel-content { text-align: start; }
@media (max-width: 1023px) {
.shattour-pdp > .product { gap: 32px; }
.shattour-related.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 3; }
}
@media (max-width: 767px) {
.shattour-pdp-wrap { gap: 16px; padding: 16px 16px 44px; }
.shattour-pdp > .product { grid-template-columns: minmax(0, 1fr); gap: 18px; }
.shattour-gallery { border-radius: 24px; }
.shattour-pdp-title { font-size: 24px; }
.shattour-pdp-price { font-size: 20px; }
.shattour-related-head { margin-top: 20px; }
.shattour-related.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 2; }
}
</style>
HTML);
$out['product'] = $ppid;

// 7. Shop and every product archive: a rounded Surface title bar with two shapes over the grid.
$sh = $run('breakdance/create-template', ['title' => 'Shattour — صفحة المتجر', 'template_type' => 'all-product-archives', 'rule_groups' => [], 'priority' => 10]);
$sid = (int) $sh['post_id'];
$html($sid, <<<'HTML'
<div class="shattour-shop">
  <div class="shattour-titlebar">
    <div class="shattour-titlebar-sun"></div>
    <div class="shattour-titlebar-ring"></div>
    <div bd-woo="breadcrumbs" class="shattour-crumbs shattour-titlebar-crumbs"></div>
    <h1 class="shattour-titlebar-title" bd-bind="archive_title" bd-params='{"disable_prefix":"true"}'></h1>
  </div>
  <div bd-woo="shop" class="shattour-products shattour-shop-grid"></div>
</div>
<style>
.shattour-shop { display: flex; flex-direction: column; gap: 28px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 28px 20px 64px; direction: rtl; text-align: start; }
.shattour-titlebar { position: relative; display: flex; flex-direction: column; gap: 6px; padding: 32px 36px; border-radius: 32px; background: var(--bde-palette-surface); overflow: hidden; }
.shattour-titlebar-sun { position: absolute; top: -56px; left: -24px; width: 150px; height: 150px; border-radius: 50%; background: var(--bde-palette-accent); }
.shattour-titlebar-ring { position: absolute; bottom: 18px; left: 140px; width: 38px; height: 38px; border: 7px solid var(--bde-palette-button); border-radius: 50%; }
.shattour-titlebar-crumbs { position: relative; z-index: 1; }
.shattour-titlebar-title { position: relative; z-index: 1; margin: 0; color: var(--bde-palette-text); font-size: 34px; line-height: 1.45; font-weight: 700; }
.shattour-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 4; }
@media (max-width: 1023px) {
.shattour-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 3; }
}
@media (max-width: 767px) {
.shattour-shop { gap: 18px; padding: 16px 16px 44px; }
.shattour-titlebar { padding: 22px 20px; border-radius: 24px; }
.shattour-titlebar-sun { top: -40px; left: -30px; width: 100px; height: 100px; }
.shattour-titlebar-ring { left: 72px; bottom: 12px; width: 26px; height: 26px; border: 5px solid var(--bde-palette-button); }
.shattour-titlebar-title { font-size: 25px; }
.shattour-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 2; }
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
.shattour-page { display: flex; flex-direction: column; gap: 28px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 28px 20px 64px; direction: rtl; text-align: start; }
.shattour-page-slot { width: 100%; --bde-button-border-radius: 999px; }
.shattour-page-slot .button { border-radius: 999px; }
@media (max-width: 767px) {
.shattour-page { gap: 18px; padding: 16px 16px 44px; }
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
    $html($wpid, '<div class="shattour-page"><div class="shattour-titlebar"><div class="shattour-titlebar-sun"></div><div class="shattour-titlebar-ring"></div><h1 class="shattour-titlebar-title">' . $title . '</h1></div><div class="shattour-page-slot"></div></div>' . $style);
    $style = '';
    $pslot = $byClass($wpid, 'shattour-page-slot');
    $run('breakdance/edit-post', ['post_id' => $wpid, 'operations' => [['op' => 'insert', 'payload' => ['element_type' => $element, 'parent_id' => $pslot]]]]);
    $out[$slug] = $wpid;
}

$out['warnings'] = $warnings;
echo wp_json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
