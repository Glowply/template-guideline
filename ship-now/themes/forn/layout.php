<?php
/**
 * «فرن» layout step. Runs on the demo's library subsite through WP-CLI
 * (`eval`) after tools/demo-data.php, with `$demo` set by build-demo.js
 * (its `text` keys are listed in theme.json). Photo ids come from the
 * glowply_demo_build option the data step saved.
 *
 * Builds the empty-state block, the home page (7 root Sections, 1200px wide),
 * header, footer, single product and shop templates, and turns cart /
 * checkout / my-account into builder pages so the design library exports
 * them. Every class carries the subsite's css_prefix, which Breakdance
 * derives from the site title, so demo titles are "Forn" and slugs start
 * with "forn-".
 *
 * The menu is a term loop over product categories. Each category's item
 * holds a second loop, of that category's products, as menu lines: its
 * text query names the current category through a [breakdance_dynamic]
 * term_id token, which Breakdance resolves before the query runs. No PHP
 * query, so nothing needs signing or eval on the stores that import it.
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
foreach (['hero', 'occasion'] as $role) {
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
// Every home Section is 1200px wide, like the header, footer and templates.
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
$blk = $run('breakdance/create-reusable-global-block', ['title' => 'Forn — صف منتجات فاضي', 'preview' => ['width' => 900]]);
$blockId = (int) $blk['post_id'];
$html($blockId, <<<'HTML'
<p class="forn-empty">{{empty_state}}</p>
<style>
.forn-empty { margin: 0; padding: 24px; width: 100%; text-align: center; direction: rtl; color: var(--bde-palette-text); opacity: 0.7; font-size: 15px; }
</style>
HTML);
$out['empty_block'] = $blockId;

// 2. Home page and its root Sections.
$page = $run('breakdance/create-post', ['title' => 'الرئيسية', 'status' => 'publish', 'post_type' => 'page']);
$pid = (int) $page['post_id'];
$out['home'] = $pid;
$s = $run('breakdance/edit-post', ['post_id' => $pid, 'operations' => [
    $section('var(--bde-palette-accent)', 10, 8),
    $section('var(--bde-background-color)', 24, 12),
    $section('var(--bde-background-color)', 56, 36),
    $section('var(--bde-palette-surface)', 56, 36),
    $section('var(--bde-background-color)', 56, 36),
    $section('var(--bde-palette-surface)', 56, 36),
    $section('var(--bde-background-color)', 56, 36),
]]);
$ids = array_column($s['results'], 'element_id');
$out['sections'] = $ids;

$sections = [
<<<'HTML'
<div class="forn-strip"><p class="forn-strip-text">{{strip}}</p></div>
<style>
.forn-strip { width: 100%; direction: rtl; text-align: center; }
.forn-strip-text { margin: 0; color: var(--bde-palette-text); font-size: 14px; font-weight: 500; line-height: 1.6; }
</style>
HTML,
<<<'HTML'
<div class="forn-hero">
  <div class="forn-hero-media"><img class="forn-hero-img" src="https://glowplylibrary.com/wp-includes/images/media/default.svg" alt=""></div>
  <div class="forn-hero-card">
    <p class="forn-eyebrow">{{hero_eyebrow}}</p>
    <h1 class="forn-hero-title">{{hero_title}}</h1>
    <p class="forn-hero-lead">{{hero_lead}}</p>
    <div class="forn-actions"><a class="forn-btn" href="/shop/">{{hero_button}}</a></div>
  </div>
</div>
<style>
.forn-hero { position: relative; display: flex; align-items: flex-end; width: 100%; min-height: 560px; border-radius: 14px; overflow: hidden; background: var(--bde-palette-surface); direction: rtl; }
.forn-hero-media { position: absolute; inset: 0; }
.forn-hero-img { display: block; width: 100%; height: 100%; object-fit: cover; object-position: center; }
.forn-hero-card { position: relative; display: flex; flex-direction: column; align-items: flex-start; gap: 12px; max-width: 480px; margin: 32px; padding: 28px 32px; border-radius: 14px; background: var(--bde-background-color); box-shadow: 0 16px 40px rgba(0, 0, 0, 0.16); text-align: start; }
.forn-eyebrow { margin: 0; padding: 4px 12px; border-radius: 14px; background: var(--bde-palette-accent); color: var(--bde-palette-text); font-size: 13px; line-height: 1.6; font-weight: 700; }
.forn-hero-title { margin: 0; color: var(--bde-palette-text); font-size: 40px; line-height: 1.4; font-weight: 700; }
.forn-hero-lead { margin: 0; color: var(--bde-palette-text); opacity: 0.85; font-size: 17px; line-height: 1.8; }
.forn-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 6px; }
.forn-btn { display: inline-flex; align-items: center; justify-content: center; padding: 13px 28px; border-radius: 14px; background: var(--bde-palette-button); color: #FFFFFF; font-size: 16px; font-weight: 600; text-decoration: none; }
.forn-btn:hover { background: var(--bde-palette-footer); color: #FFFFFF; }
@media (max-width: 1023px) {
.forn-hero { min-height: 460px; }
.forn-hero-card { margin: 24px; }
}
@media (max-width: 767px) {
.forn-hero { flex-direction: column; align-items: stretch; min-height: 0; border-radius: 0; overflow: visible; background: none; }
.forn-hero-media { position: relative; height: 28svh; min-height: 200px; border-radius: 14px; overflow: hidden; }
.forn-hero-card { gap: 10px; max-width: none; margin: -32px 12px 0; padding: 18px; }
.forn-hero-title { font-size: 28px; }
.forn-hero-lead { font-size: 15px; line-height: 1.7; }
.forn-btn { padding: 11px 22px; font-size: 15px; }
}
</style>
HTML,
<<<'HTML'
<div class="forn-block">
  <div class="forn-head">
    <div class="forn-head-text"><p class="forn-eyebrow">{{menu_eyebrow}}</p><h2 class="forn-h2">{{menu_title}}</h2></div>
    <a class="forn-link" href="/shop/">{{see_all}}</a>
  </div>
  <div class="forn-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="6" bd-orderby="term_id" bd-order="asc" bd-loop-name="Forn menu section">
    <div class="forn-menu-sec">
      <a class="forn-menu-cover" bd-href="term_permalink"><img class="forn-menu-img" bd-src="woocommerce_category_image" bd-alt="term_name"></a>
      <div class="forn-menu-body">
        <div class="forn-menu-top">
          <h3 class="forn-menu-name" bd-bind="term_name"></h3>
          <a class="forn-menu-more" bd-href="term_permalink">{{menu_more}}</a>
        </div>
      </div>
    </div>
  </div>
</div>
<style>
.forn-block { display: flex; flex-direction: column; gap: 28px; width: 100%; direction: rtl; text-align: start; }
.forn-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; }
.forn-head-text { display: flex; flex-direction: column; align-items: flex-start; gap: 10px; }
.forn-h2 { margin: 0; color: var(--bde-palette-text); font-size: 30px; line-height: 1.4; font-weight: 700; }
.forn-link { color: var(--bde-palette-text); font-size: 15px; font-weight: 600; text-decoration: underline; text-underline-offset: 5px; white-space: nowrap; }
.forn-link:hover { color: var(--bde-palette-button); }
.forn-cat-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; align-items: start; }
.forn-menu-sec { display: flex; flex-direction: column; min-width: 0; border: 1px solid rgba(0, 0, 0, 0.1); border-radius: 14px; overflow: hidden; background: var(--bde-background-color); }
.forn-menu-cover { display: block; width: 100%; }
.forn-menu-img { display: block; width: 100%; aspect-ratio: 16 / 10; object-fit: cover; background: var(--bde-palette-surface); }
.forn-menu-body { display: flex; flex-direction: column; gap: 16px; min-width: 0; padding: 20px 22px 24px; }
.forn-menu-top { display: flex; justify-content: space-between; align-items: baseline; gap: 12px; padding-bottom: 12px; border-bottom: 2px solid var(--bde-palette-accent); }
.forn-menu-name { margin: 0; color: var(--bde-palette-text); font-size: 22px; line-height: 1.4; font-weight: 700; }
.forn-menu-more { color: var(--bde-palette-text); opacity: 0.75; font-size: 14px; font-weight: 600; text-decoration: underline; text-underline-offset: 4px; white-space: nowrap; }
.forn-menu-more:hover { color: var(--bde-palette-button); opacity: 1; }
@media (max-width: 1023px) {
.forn-cat-grid { grid-template-columns: minmax(0, 1fr); gap: 16px; }
.forn-menu-sec { display: grid; grid-template-columns: minmax(0, 2fr) minmax(0, 3fr); }
.forn-menu-img { height: 100%; min-height: 220px; aspect-ratio: auto; }
}
@media (max-width: 767px) {
.forn-block { gap: 20px; }
.forn-h2 { font-size: 23px; }
.forn-link { font-size: 14px; }
.forn-menu-sec { display: flex; }
.forn-menu-img { height: auto; min-height: 0; aspect-ratio: 16 / 9; }
.forn-menu-body { gap: 12px; padding: 16px 16px 18px; }
.forn-menu-name { font-size: 19px; }
}
</style>
HTML,
<<<'HTML'
<div class="forn-block">
  <div class="forn-head"><h2 class="forn-h2">{{featured_title}}</h2><a class="forn-link" href="/shop/">{{see_all}}</a></div>
  <div bd-woo="products" class="forn-products"></div>
</div>
<style>
.forn-products { width: 100%; }
.forn-products.breakdance-woocommerce { --bde-woo-products-list-gap: 24px; }
.forn-products.breakdance-woocommerce ul.products li.product { padding: 12px; border-radius: 14px; background: var(--bde-background-color); }
.forn-products.breakdance-woocommerce ul.products li.product .woocommerce-loop-product__link { display: flex; flex-direction: column; }
.forn-products.breakdance-woocommerce ul.products li.product .bde-woo-product-image { border-radius: 14px; overflow: hidden; background: var(--bde-palette-surface); }
.forn-products.breakdance-woocommerce ul.products li.product .bde-woo-product-image img { aspect-ratio: 1 / 1; object-fit: cover; width: 100%; }
.forn-products.breakdance-woocommerce ul.products li.product .woocommerce-loop-product__title { order: 1; margin: 12px 0 4px; color: var(--bde-palette-text); font-size: 16px; line-height: 1.5; font-weight: 700; }
.forn-products.breakdance-woocommerce ul.products li.product h2.woocommerce-loop-product__title { text-align: start; }
.forn-products.breakdance-woocommerce ul.products li.product .woocommerce-product-details__short-description { order: 2; margin: 0 0 8px; color: var(--bde-palette-text); opacity: 0.7; font-size: 14px; line-height: 1.6; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.forn-products.breakdance-woocommerce ul.products li.product .woocommerce-product-details__short-description p { display: inline; margin: 0; }
.forn-products.breakdance-woocommerce ul.products li.product .price { order: 3; flex-wrap: wrap; align-items: baseline; gap: 2px 8px; color: var(--bde-palette-text); font-size: 17px; font-weight: 700; }
.forn-products.breakdance-woocommerce ul.products li.product .price del { opacity: 0.5; font-size: 14px; font-weight: 400; }
.forn-products.breakdance-woocommerce ul.products li.product .bde-woo-product-footer { margin-top: auto; padding-top: 12px; }
.forn-products.breakdance-woocommerce ul.products li.product .button { width: 100%; justify-content: center; padding: 11px 14px; border-radius: 14px; font-size: 15px; }
@media (max-width: 767px) {
.forn-products.breakdance-woocommerce { --bde-woo-products-list-gap: 12px; }
.forn-products.breakdance-woocommerce ul.products li.product { padding: 8px; }
.forn-products.breakdance-woocommerce ul.products li.product .woocommerce-loop-product__title { margin: 10px 0 2px; font-size: 14px; }
.forn-products.breakdance-woocommerce ul.products li.product .woocommerce-product-details__short-description { margin-bottom: 6px; font-size: 13px; }
.forn-products.breakdance-woocommerce ul.products li.product .price { font-size: 15px; }
.forn-products.breakdance-woocommerce ul.products li.product .button { padding: 9px 10px; font-size: 13px; }
}
</style>
HTML,
<<<'HTML'
<div class="forn-occasion">
  <div class="forn-occasion-body">
    <p class="forn-eyebrow">{{occasion_eyebrow}}</p>
    <h2 class="forn-occasion-title">{{occasion_title}}</h2>
    <p class="forn-occasion-text">{{occasion_text}}</p>
    <div class="forn-occasion-list">
      <span class="forn-occasion-chip">{{occasion_1}}</span>
      <span class="forn-occasion-chip">{{occasion_2}}</span>
      <span class="forn-occasion-chip">{{occasion_3}}</span>
    </div>
    <div class="forn-actions"><a class="forn-btn-accent" href="/shop/">{{occasion_button}}</a></div>
  </div>
  <div class="forn-occasion-media"><img class="forn-occasion-img" src="https://glowplylibrary.com/wp-includes/images/media/default.svg" alt=""></div>
</div>
<style>
.forn-occasion { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); width: 100%; border-radius: 14px; overflow: hidden; background: var(--bde-palette-footer); direction: rtl; text-align: start; }
.forn-occasion-body { display: flex; flex-direction: column; align-items: flex-start; justify-content: center; gap: 14px; min-width: 0; padding: 48px; }
.forn-occasion-title { margin: 0; color: #FFFFFF; font-size: 30px; line-height: 1.4; font-weight: 700; }
.forn-occasion-text { margin: 0; max-width: 480px; color: #FFFFFF; opacity: 0.85; font-size: 16px; line-height: 1.8; }
.forn-occasion-list { display: flex; flex-wrap: wrap; gap: 8px; }
.forn-occasion-chip { padding: 6px 14px; border: 1px solid rgba(255, 255, 255, 0.35); border-radius: 14px; color: #FFFFFF; font-size: 14px; line-height: 1.6; font-weight: 500; }
.forn-btn-accent { display: inline-flex; align-items: center; justify-content: center; padding: 13px 28px; border-radius: 14px; background: var(--bde-palette-accent); color: var(--bde-palette-text); font-size: 16px; font-weight: 600; text-decoration: none; }
.forn-btn-accent:hover { background: var(--bde-palette-surface); color: var(--bde-palette-text); }
.forn-occasion-media { min-width: 0; min-height: 440px; }
.forn-occasion-img { display: block; width: 100%; height: 100%; object-fit: cover; object-position: center; }
@media (max-width: 1023px) {
.forn-occasion-body { padding: 32px; }
.forn-occasion-media { min-height: 360px; }
}
@media (max-width: 767px) {
.forn-occasion { grid-template-columns: minmax(0, 1fr); }
.forn-occasion-media { order: -1; min-height: 0; height: 220px; }
.forn-occasion-body { gap: 12px; padding: 22px 18px 24px; }
.forn-occasion-title { font-size: 23px; }
.forn-occasion-text { font-size: 15px; line-height: 1.7; }
.forn-occasion-chip { font-size: 13px; }
.forn-btn-accent { padding: 11px 22px; font-size: 15px; }
}
</style>
HTML,
<<<'HTML'
<div class="forn-block">
  <div class="forn-head"><h2 class="forn-h2">{{sale_title}}</h2><a class="forn-link" href="/shop/">{{see_all}}</a></div>
  <div bd-woo="products" class="forn-products"></div>
</div>
HTML,
<<<'HTML'
<div class="forn-note">
  <h2 class="forn-h2">{{note_title}}</h2>
  <div class="forn-note-grid">
    <div class="forn-note-item">
      <div class="forn-note-icon"><svg class="forn-note-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/></svg></div>
      <div class="forn-note-body"><h3 class="forn-note-label">{{note_hours_title}}</h3><p class="forn-note-text">{{note_hours}}</p></div>
    </div>
    <div class="forn-note-item">
      <div class="forn-note-icon"><svg class="forn-note-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-6.5-5.6-6.5-11a6.5 6.5 0 0 1 13 0c0 5.4-6.5 11-6.5 11z"/><circle cx="12" cy="10" r="2.4"/></svg></div>
      <div class="forn-note-body"><h3 class="forn-note-label">{{note_areas_title}}</h3><p class="forn-note-text">{{note_areas}}</p></div>
    </div>
    <div class="forn-note-item">
      <div class="forn-note-icon"><svg class="forn-note-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 18l1.5-4A7 7 0 1 1 9 19z"/><path d="M9 11h6"/></svg></div>
      <div class="forn-note-body"><h3 class="forn-note-label">{{note_help_title}}</h3><p class="forn-note-text">{{note_help}}</p></div>
    </div>
  </div>
</div>
<style>
.forn-note { display: flex; flex-direction: column; gap: 22px; width: 100%; padding: 32px; border: 2px dashed rgba(0, 0, 0, 0.18); border-radius: 14px; background: var(--bde-palette-surface); direction: rtl; text-align: start; }
.forn-note-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; }
.forn-note-item { display: flex; align-items: flex-start; gap: 14px; min-width: 0; }
.forn-note-icon { display: flex; align-items: center; justify-content: center; flex-shrink: 0; width: 46px; height: 46px; border-radius: 14px; background: var(--bde-background-color); color: var(--bde-palette-button); }
.forn-note-svg { width: 24px; height: 24px; }
.forn-note-icon .forn-note-svg svg { width: 100%; height: 100%; }
.forn-note-body { display: flex; flex-direction: column; gap: 4px; min-width: 0; }
.forn-note-label { margin: 0; color: var(--bde-palette-text); font-size: 17px; line-height: 1.4; font-weight: 700; }
.forn-note-text { margin: 0; color: var(--bde-palette-text); opacity: 0.8; font-size: 15px; line-height: 1.7; }
@media (max-width: 1023px) {
.forn-note-grid { grid-template-columns: minmax(0, 1fr); gap: 18px; }
}
@media (max-width: 767px) {
.forn-note { gap: 18px; padding: 22px 16px; }
.forn-note-icon { width: 40px; height: 40px; }
.forn-note-label { font-size: 16px; }
.forn-note-text { font-size: 14px; }
}
</style>
HTML,
];
$results = [];
foreach ($sections as $i => $markup) {
    $results[$i] = $html($pid, $markup, $ids[$i]);
}

// 3. Menu lines: a product loop inside each menu section, limited to the section's category.
// html-to-page never converts a bd-loop inside a global block, so the line is its own block and the
// loop that repeats it goes into the menu section's block with edit-post.
$menuBlock = (int) ($results[2]['created_blocks'][0]['post_id'] ?? 0);
if (!$menuBlock) {
    echo wp_json_encode(['error' => 'The menu term loop created no block.', 'result' => $results[2]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    return;
}
$out['menu_block'] = $menuBlock;
$lineBlock = (int) $run('breakdance/create-reusable-global-block', ['title' => 'Forn menu line', 'preview' => ['width' => 400]])['post_id'];
$html($lineBlock, <<<'HTML'
<a class="forn-line" bd-href="post_permalink">
  <img class="forn-line-img" bd-src="post_featured_image" bd-alt="post_title">
  <div class="forn-line-body">
    <div class="forn-line-top"><span class="forn-line-name" bd-bind="post_title"></span><span class="forn-line-dots"></span><span class="forn-line-price" bd-bind="product_price"></span></div>
    <span class="forn-line-desc" bd-bind="post_excerpt"></span>
  </div>
</a>
<style>
.forn-menu-items { display: flex; flex-direction: column; gap: 14px; }
.forn-line { display: flex; align-items: center; gap: 12px; min-width: 0; text-decoration: none; }
.forn-line-img { display: block; flex-shrink: 0; width: 56px; height: 56px; border-radius: 14px; object-fit: cover; background: var(--bde-palette-surface); }
.forn-line-body { display: flex; flex-direction: column; gap: 2px; flex: 1 1 auto; min-width: 0; }
.forn-line-top { display: flex; align-items: baseline; gap: 8px; min-width: 0; }
.forn-line-name { min-width: 0; overflow: hidden; color: var(--bde-palette-text); font-size: 15px; line-height: 1.5; font-weight: 700; white-space: nowrap; text-overflow: ellipsis; }
.forn-line:hover .forn-line-name { color: var(--bde-palette-button); }
.forn-line-dots { flex: 1 1 auto; min-width: 12px; border-bottom: 2px dotted rgba(0, 0, 0, 0.25); }
.forn-line-price { flex-shrink: 0; color: var(--bde-palette-text); font-size: 15px; line-height: 1.5; font-weight: 700; white-space: nowrap; }
.forn-line-price del { display: none; }
.forn-line-price ins { text-decoration: none; }
.forn-line-desc { display: block; margin: 0; overflow: hidden; color: var(--bde-palette-text); opacity: 0.7; font-size: 13px; line-height: 1.6; white-space: nowrap; text-overflow: ellipsis; }
.forn-line-desc p { display: inline; margin: 0; }
@media (max-width: 767px) {
.forn-menu-items { gap: 12px; }
.forn-line-img { width: 52px; height: 52px; }
.forn-line-name { font-size: 14px; }
.forn-line-price { font-size: 14px; }
}
</style>
HTML);
// Bound images default to the full upload with a 1280px `sizes`: load a small size, lazily, instead.
$smallImage = function ($pid, $size) use ($run, $find) {
    $t = $run('breakdance/get-post-tree', ['post_id' => $pid]);
    $imgs = []; $find($t['root'], 'EssentialElements\\FImage', $imgs);
    $ops = [];
    foreach ($imgs as $id) {
        $ops[] = ['op' => 'update', 'payload' => ['element_id' => $id, 'properties' => ['content' => ['image' => ['size' => $size, 'disable_srcset_sizes' => true, 'lazy_load' => true]]]]];
    }
    if ($ops) { $run('breakdance/edit-post', ['post_id' => $pid, 'operations' => $ops]); }
};
$smallImage($lineBlock, 'thumbnail');
$smallImage($menuBlock, 'medium_large');
$itemsClass = $run('breakdance/get-css-selectors', ['names' => ['forn-menu-items']])['selectors'][0]['id'] ?? null;
// Raw mode, like the loops html-to-page builds: the block's markup repeats with no wrappers, so .forn-menu-items lays the lines out.
$lineQuery = "post_type=product&post_status=publish&posts_per_page=4&orderby=date&order=DESC&tax_query[0][taxonomy]=product_cat&tax_query[0][field]=term_id&tax_query[0][terms]=[breakdance_dynamic field='term_id']";
$run('breakdance/edit-post', ['post_id' => $menuBlock, 'operations' => [
    ['op' => 'insert', 'payload' => ['element_type' => 'EssentialElements\\PostsLoop', 'parent_id' => $byClass($menuBlock, 'forn-menu-body'), 'properties' => [
        'content' => [
            'repeated_block' => ['global_block' => $lineBlock],
            'advanced' => ['raw_mode' => true],
            'query' => ['query' => ['active' => 'text', 'text' => $lineQuery, 'php' => '', 'custom' => ['source' => 'post_types', 'postTypes' => ['product'], 'postsPerPage' => 4]]],
        ],
        'meta' => ['classes' => array_values(array_filter([$itemsClass]))],
    ]]],
]]);
$out['menu_line_block'] = $lineBlock;

// 4. Photos and product rows, found by type in the saved tree (document order).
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
        'design' => [
            'layout' => ['products_per_row' => ['breakpoint_base' => 4, 'breakpoint_tablet_portrait' => 3, 'breakpoint_phone_landscape' => 2]],
            'elements' => ['excerpt' => ['include' => 'enable']],
        ],
    ];
};
$run('breakdance/edit-post', ['post_id' => $pid, 'operations' => [
    ['op' => 'update', 'payload' => ['element_id' => $images[0], 'properties' => $photo($build['photos']['hero'], true)]],
    ['op' => 'update', 'payload' => ['element_id' => $images[1], 'properties' => $photo($build['photos']['occasion'])]],
    ['op' => 'update', 'payload' => ['element_id' => $rows[0], 'properties' => $row('featured')]],
    ['op' => 'update', 'payload' => ['element_id' => $rows[1], 'properties' => $row('sale')]],
]]);
$run('breakdance/set-home-page', ['post_id' => $pid]);

// 5. Header: logo, links, search and mini cart. On phones the tools wrapper dissolves so the links and the search take their own rows.
$h = $run('breakdance/create-template', ['title' => 'Forn — الهيدر', 'post_type' => 'breakdance_header', 'template_type' => 'everywhere', 'rule_groups' => []]);
$hid = (int) $h['post_id'];
$html($hid, <<<'HTML'
<header class="forn-header">
  <div class="forn-header-row">
    <div class="forn-logo-slot"></div>
    <nav class="forn-nav">
      <a class="forn-nav-link" href="/">الرئيسية</a>
      <a class="forn-nav-link" href="/shop/">المنيو</a>
      <a class="forn-nav-link" href="/my-account/">حسابي</a>
    </nav>
    <div class="forn-header-tools">
      <div bd-woo="search" class="forn-search"></div>
      <div bd-woo="mini-cart" class="forn-cart"></div>
    </div>
  </div>
</header>
<style>
.forn-header { width: 100%; background: var(--bde-background-color); border-bottom: 1px solid rgba(0, 0, 0, 0.08); direction: rtl; }
.forn-header-row { display: flex; align-items: center; gap: 28px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 14px 20px; }
.forn-logo-slot { display: flex; align-items: center; flex-shrink: 0; }
.forn-logo-slot .glogo-img { max-height: 56px; object-fit: contain; }
.forn-nav { display: flex; align-items: center; gap: 28px; flex: 1; }
.forn-nav-link { color: var(--bde-palette-text); font-size: 16px; font-weight: 600; text-decoration: none; white-space: nowrap; }
.forn-nav-link:hover { color: var(--bde-palette-button); }
.forn-header-tools { display: flex; align-items: center; gap: 14px; }
.forn-search { width: 260px; }
.forn-search .bde-search-form-v2__form .bde-search-form-v2__field { border-radius: 14px; }
.forn-cart .bde-mini-cart-toggle { gap: 8px; }
.forn-cart .bde-mini-cart-toggle__counter { margin: 0; }
.forn-cart .bde-mini-cart-toggle__subtotal { margin: 0; }
@media (max-width: 767px) {
.forn-header-row { flex-wrap: wrap; gap: 10px 16px; padding: 10px 16px; }
.forn-logo-slot .glogo-img { max-height: 44px; }
.forn-header-tools { display: contents; }
.forn-cart { margin-inline-start: auto; }
.forn-nav { order: 3; flex-basis: 100%; gap: 24px; overflow-x: auto; padding-bottom: 2px; }
.forn-nav-link { font-size: 15px; }
.forn-search { order: 4; flex-basis: 100%; width: 100%; }
}
</style>
HTML);
$slot = $byClass($hid, 'forn-logo-slot');
$htree = $run('breakdance/get-post-tree', ['post_id' => $hid]);
$searches = []; $find($htree['root'], 'EssentialElements\\SearchFormV2', $searches);
$run('breakdance/edit-post', ['post_id' => $hid, 'operations' => [
    ['op' => 'insert', 'payload' => ['element_type' => 'GlowplyElements\\SiteLogo', 'parent_id' => $slot]],
    ['op' => 'update', 'payload' => ['element_id' => $searches[0], 'properties' => ['content' => ['content' => ['placeholder' => $demo['text']['search_placeholder']]]]]],
]]);
$out['header'] = $hid;

// 6. Footer: store name and line, two link columns, on the Footer colour. (No social icons: the library's glowply-elements has no SocialIcons element.)
$f = $run('breakdance/create-template', ['title' => 'Forn — الفوتر', 'post_type' => 'breakdance_footer', 'template_type' => 'everywhere', 'rule_groups' => []]);
$fid = (int) $f['post_id'];
$html($fid, <<<'HTML'
<footer class="forn-footer">
  <div class="forn-footer-inner">
    <div class="forn-footer-brand">
      <p class="forn-footer-name" bd-bind="site_title"></p>
      <p class="forn-footer-text">{{footer_line}}</p>
    </div>
    <div class="forn-footer-col">
      <p class="forn-footer-head">المنيو</p>
      <a class="forn-footer-link" href="/">الرئيسية</a>
      <a class="forn-footer-link" href="/shop/">كل الأصناف</a>
    </div>
    <div class="forn-footer-col">
      <p class="forn-footer-head">طلبك</p>
      <a class="forn-footer-link" href="/cart/">السلة</a>
      <a class="forn-footer-link" href="/checkout/">إتمام الطلب</a>
      <a class="forn-footer-link" href="/my-account/">حسابي</a>
    </div>
  </div>
</footer>
<style>
.forn-footer { width: 100%; background: var(--bde-palette-footer); direction: rtl; }
.forn-footer-inner { display: grid; grid-template-columns: minmax(0, 2fr) minmax(0, 1fr) minmax(0, 1fr); gap: 40px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 52px 20px; text-align: start; }
.forn-footer-brand { display: flex; flex-direction: column; gap: 10px; max-width: 440px; }
.forn-footer-name { margin: 0; color: #FFFFFF; font-size: 21px; line-height: 1.4; font-weight: 700; }
.forn-footer-text { margin: 0; color: #FFFFFF; opacity: 0.78; font-size: 15px; line-height: 1.8; }
.forn-footer-col { display: flex; flex-direction: column; align-items: flex-start; gap: 10px; }
.forn-footer-head { margin: 0 0 4px; color: #FFFFFF; font-size: 16px; font-weight: 700; }
.forn-footer-link { color: #FFFFFF; opacity: 0.8; font-size: 15px; text-decoration: none; }
.forn-footer-link:hover { color: #FFFFFF; opacity: 1; }
@media (max-width: 767px) {
.forn-footer-inner { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 28px 20px; padding: 36px 16px; }
.forn-footer-brand { grid-column: 1 / -1; }
}
</style>
HTML);
$out['footer'] = $fid;

// 7. Single product: a square photo beside the details on a Surface panel. The product wrapper puts its children in WooCommerce's div.product.
$p = $run('breakdance/create-template', ['title' => 'Forn — صفحة المنتج', 'template_type' => 'product', 'rule_groups' => [], 'priority' => 20]);
$ppid = (int) $p['post_id'];
$html($ppid, <<<'HTML'
<div class="forn-pdp-wrap">
  <div bd-woo="breadcrumbs" class="forn-crumbs"></div>
  <div bd-woo="product" class="forn-pdp">
    <div class="forn-pdp-media">
      <div bd-woo="gallery" class="forn-gallery"></div>
      <div bd-woo="gallery-thumbs" class="forn-thumbs"></div>
    </div>
    <div class="forn-pdp-info">
      <h1 bd-woo="title" class="forn-pdp-title"></h1>
      <div bd-woo="price" class="forn-pdp-price"></div>
      <div bd-woo="excerpt" class="forn-pdp-excerpt"></div>
      <div bd-woo="add-to-cart" class="forn-pdp-cart"></div>
      <div bd-woo="tabs" class="forn-pdp-tabs"></div>
    </div>
  </div>
  <div bd-woo="related-products" class="forn-products forn-related"></div>
</div>
<style>
.forn-pdp-wrap { display: flex; flex-direction: column; gap: 20px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 28px 20px 56px; direction: rtl; text-align: start; }
.forn-crumbs { color: var(--bde-palette-text); font-size: 14px; }
.forn-pdp { width: 100%; }
.forn-pdp > .product { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 40px; align-items: start; }
.forn-pdp-media { display: flex; flex-direction: column; gap: 12px; min-width: 0; }
.forn-gallery { aspect-ratio: 1 / 1; max-height: min(80vh, 600px); border-radius: 14px; overflow: hidden; background: var(--bde-palette-surface); }
.forn-gallery .bde-swiper__image { width: 100%; height: 100% !important; object-fit: cover !important; }
.forn-thumbs .swiper-slide { position: relative; width: 100%; aspect-ratio: 1 / 1; border-radius: 14px; overflow: hidden; opacity: 0.6; transition: opacity 0.2s; }
.forn-thumbs .bde-swiper__slide { position: absolute; inset: 0; display: block; }
.forn-thumbs .bde-swiper__image { width: 100%; height: 100%; object-fit: cover; }
.forn-thumbs .swiper-slide-thumb-active { opacity: 1; outline: 2px solid var(--bde-palette-text); outline-offset: -2px; }
.forn-pdp-info { display: flex; flex-direction: column; gap: 16px; min-width: 0; padding: 28px; border-radius: 14px; background: var(--bde-palette-surface); }
.forn-pdp-title { margin: 0; color: var(--bde-palette-text); font-size: 30px; line-height: 1.4; font-weight: 700; }
.forn-pdp-info .forn-pdp-title { text-align: start; }
.forn-pdp-price { color: var(--bde-palette-text); font-size: 24px; font-weight: 700; }
.forn-pdp-price .price { flex-wrap: wrap; align-items: baseline; gap: 4px 10px; }
.forn-pdp-price .price del { opacity: 0.55; font-size: 17px; font-weight: 400; }
.forn-pdp-excerpt { color: var(--bde-palette-text); font-size: 16px; line-height: 1.8; }
.forn-related { margin-top: 24px; }
.forn-related.breakdance-woocommerce section.related.products > h2 { text-align: start; }
.forn-related.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 4; }
.forn-pdp-cart form.cart:not(.variations_form) { display: flex; flex-wrap: wrap; align-items: stretch; gap: 12px; }
.forn-pdp-cart .woocommerce-variation-add-to-cart { display: flex; flex-wrap: wrap; align-items: stretch; gap: 12px; }
.forn-pdp-cart .single_add_to_cart_button { flex: 1 1 200px; max-width: 360px; justify-content: center; }
.forn-pdp-tabs .bde-accordion__button { text-align: start; }
.forn-pdp-tabs .bde-accordion .bde-accordion__panel-content { text-align: start; }
@media (max-width: 1023px) {
.forn-related.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 3; }
}
@media (max-width: 767px) {
.forn-pdp-wrap { gap: 16px; padding: 16px 16px 40px; }
.forn-pdp > .product { grid-template-columns: minmax(0, 1fr); gap: 16px; }
.forn-pdp-info { padding: 18px 16px; }
.forn-pdp-title { font-size: 23px; }
.forn-pdp-price { font-size: 20px; }
.forn-related.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 2; }
}
</style>
HTML);
$out['product'] = $ppid;

// 8. Shop and every product archive: a Surface title band over the cards, with their one-line descriptions.
$sh = $run('breakdance/create-template', ['title' => 'Forn — صفحة المتجر', 'template_type' => 'all-product-archives', 'rule_groups' => [], 'priority' => 10]);
$sid = (int) $sh['post_id'];
$html($sid, <<<'HTML'
<div class="forn-shop">
  <div class="forn-shop-head">
    <div bd-woo="breadcrumbs" class="forn-crumbs"></div>
    <h1 class="forn-shop-title" bd-bind="archive_title" bd-params='{"disable_prefix":"true"}'></h1>
  </div>
  <div bd-woo="shop" class="forn-products forn-shop-grid"></div>
</div>
<style>
.forn-shop { display: flex; flex-direction: column; gap: 24px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 28px 20px 56px; direction: rtl; text-align: start; }
.forn-shop-head { display: flex; flex-direction: column; gap: 6px; padding: 24px 28px; border-radius: 14px; background: var(--bde-palette-surface); }
.forn-shop-title { margin: 0; color: var(--bde-palette-text); font-size: 30px; line-height: 1.4; font-weight: 700; }
.forn-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 4; }
@media (max-width: 1023px) {
.forn-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 3; }
}
@media (max-width: 767px) {
.forn-shop { gap: 16px; padding: 16px 16px 40px; }
.forn-shop-head { padding: 16px; }
.forn-shop-title { font-size: 23px; }
.forn-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 2; }
}
</style>
HTML);
$stree = $run('breakdance/get-post-tree', ['post_id' => $sid]);
$shops = []; $find($stree['root'], 'EssentialElements\\Wooshoppage', $shops);
if ($shops) {
    $run('breakdance/edit-post', ['post_id' => $sid, 'operations' => [
        ['op' => 'update', 'payload' => ['element_id' => $shops[0], 'properties' => ['design' => ['products_list' => ['elements' => ['excerpt' => ['include' => 'enable']]]]]]],
    ]]);
}
$out['shop'] = $sid;

// 9. Cart, checkout and account: builder pages, so the design library exports them (stores delete their own before an import).
$pages = [
    'cart'       => ['السلة', 'EssentialElements\\Woopageshoppingcart'],
    'checkout'   => ['إتمام الطلب', 'EssentialElements\\Woopagecheckout'],
    'my-account' => ['حسابي', 'EssentialElements\\Woopageaccount'],
];
$style = <<<'CSS'
<style>
.forn-page { display: flex; flex-direction: column; gap: 24px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 28px 20px 56px; direction: rtl; text-align: start; }
.forn-page-title { margin: 0; padding: 24px 28px; border-radius: 14px; background: var(--bde-palette-surface); color: var(--bde-palette-text); font-size: 30px; line-height: 1.4; font-weight: 700; }
.forn-page-slot { width: 100%; }
@media (max-width: 767px) {
.forn-page { gap: 16px; padding: 16px 16px 40px; }
.forn-page-title { padding: 16px; font-size: 23px; }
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
    $html($wpid, '<div class="forn-page"><h1 class="forn-page-title">' . $title . '</h1><div class="forn-page-slot"></div></div>' . $style);
    $style = '';
    $pslot = $byClass($wpid, 'forn-page-slot');
    $run('breakdance/edit-post', ['post_id' => $wpid, 'operations' => [['op' => 'insert', 'payload' => ['element_type' => $element, 'parent_id' => $pslot]]]]);
    $out[$slug] = $wpid;
}

$out['warnings'] = $warnings;
echo wp_json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
