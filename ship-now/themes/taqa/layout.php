<?php
/**
 * «طاقة» layout step. Runs on the demo's library subsite through WP-CLI
 * (`eval`) after tools/demo-data.php, with `$demo` set by build-demo.js
 * (its `text` keys are listed in theme.json). Photo ids come from the
 * glowply_demo_build option the data step saved.
 *
 * Builds the empty-state block, the home page (7 root Sections, 1200px wide:
 * strip, product hero with three benefit lines, goal tiles, featured row,
 * bundles row on the Footer colour, FAQ accordion, trust row), header,
 * footer, single product and shop templates, and turns cart / checkout /
 * my-account into builder pages so the design library exports them. Every
 * class carries the subsite's css_prefix, which Breakdance derives from the
 * site title, so demo titles are "Taqa" and slugs start with "taqa-".
 *
 * The FAQ is native <details>/<summary> (kept as Container tags by
 * html-to-page), so it opens and closes without JavaScript.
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
if (empty($build['photos']['hero'])) {
    echo wp_json_encode(['error' => 'Run tools/demo-data.php first: no hero photo id saved.']);
    return;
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
$blk = $run('breakdance/create-reusable-global-block', ['title' => 'Taqa — صف منتجات فاضي', 'preview' => ['width' => 900]]);
$blockId = (int) $blk['post_id'];
$html($blockId, <<<'HTML'
<p class="taqa-empty">{{empty_state}}</p>
<style>
.taqa-empty { margin: 0; padding: 24px; width: 100%; text-align: center; direction: rtl; color: var(--bde-palette-text); opacity: 0.7; font-size: 15px; line-height: 1.8; }
</style>
HTML);
$out['empty_block'] = $blockId;

// 2. Home page and its root Sections.
$page = $run('breakdance/create-post', ['title' => 'الرئيسية', 'status' => 'publish', 'post_type' => 'page']);
$pid = (int) $page['post_id'];
$out['home'] = $pid;
$s = $run('breakdance/edit-post', ['post_id' => $pid, 'operations' => [
    $section('var(--bde-palette-accent)', 9, 8),
    $section('var(--bde-background-color)', 48, 20),
    $section('var(--bde-background-color)', 48, 28),
    $section('var(--bde-palette-surface)', 56, 32),
    $section('var(--bde-palette-footer)', 56, 32),
    $section('var(--bde-background-color)', 64, 36),
    $section('var(--bde-palette-surface)', 40, 28),
]]);
$ids = array_column($s['results'], 'element_id');
$out['sections'] = $ids;

$check = '<svg class="taqa-benefit-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>';
$sections = [
<<<'HTML'
<div class="taqa-strip"><p class="taqa-strip-text">{{strip}}</p></div>
<style>
.taqa-strip { width: 100%; direction: rtl; text-align: center; }
.taqa-strip-text { margin: 0; color: var(--bde-palette-text); font-size: 14px; line-height: 1.4; font-weight: 700; }
</style>
HTML,
<<<HTML
<div class="taqa-hero">
  <div class="taqa-hero-text">
    <p class="taqa-tag">{{hero_eyebrow}}</p>
    <h1 class="taqa-hero-title">{{hero_title}}</h1>
    <p class="taqa-hero-lead">{{hero_lead}}</p>
    <div class="taqa-benefits">
      <div class="taqa-benefit"><div class="taqa-benefit-badge">$check</div><p class="taqa-benefit-text">{{benefit_1}}</p></div>
      <div class="taqa-benefit"><div class="taqa-benefit-badge">$check</div><p class="taqa-benefit-text">{{benefit_2}}</p></div>
      <div class="taqa-benefit"><div class="taqa-benefit-badge">$check</div><p class="taqa-benefit-text">{{benefit_3}}</p></div>
    </div>
    <div class="taqa-actions"><a class="taqa-btn" href="/shop/">{{hero_button}}</a></div>
  </div>
  <div class="taqa-hero-media">
    <div class="taqa-hero-shape"></div>
    <img class="taqa-hero-img" src="https://glowplylibrary.com/wp-includes/images/media/default.svg" alt="">
  </div>
</div>
<style>
.taqa-hero { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 56px; align-items: center; width: 100%; direction: rtl; text-align: start; }
.taqa-hero-text { display: flex; flex-direction: column; align-items: flex-start; gap: 16px; min-width: 0; }
.taqa-tag { display: inline-flex; margin: 0; padding: 5px 20px; background: var(--bde-palette-accent); color: var(--bde-palette-text); font-size: 13px; line-height: 1.4; font-weight: 700; clip-path: polygon(8px 0, 100% 0, calc(100% - 8px) 100%, 0 100%); }
.taqa-hero-title { margin: 0; color: var(--bde-palette-text); font-size: 48px; line-height: 1.45; font-weight: 700; }
.taqa-hero-lead { margin: 0; max-width: 480px; color: var(--bde-palette-text); opacity: 0.8; font-size: 17px; line-height: 1.8; }
.taqa-benefits { display: flex; flex-direction: column; gap: 10px; width: 100%; margin-top: 4px; }
.taqa-benefit { display: flex; align-items: center; gap: 12px; }
.taqa-benefit-badge { display: flex; align-items: center; justify-content: center; flex-shrink: 0; width: 32px; height: 32px; border-radius: 6px; background: var(--bde-palette-text); color: var(--bde-palette-accent); }
.taqa-benefit-svg { width: 18px; height: 18px; }
.taqa-benefit-badge .taqa-benefit-svg svg { width: 100%; height: 100%; }
.taqa-benefit-text { margin: 0; color: var(--bde-palette-text); font-size: 16px; line-height: 1.5; font-weight: 700; }
.taqa-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 10px; }
.taqa-btn { display: inline-flex; align-items: center; justify-content: center; padding: 14px 32px; border-radius: 6px; background: var(--bde-palette-button); color: #FFFFFF; font-size: 16px; line-height: 1.4; font-weight: 700; text-decoration: none; }
.taqa-btn:hover { background: var(--bde-palette-footer); color: #FFFFFF; }
.taqa-hero-media { position: relative; width: 100%; padding-bottom: 28px; padding-left: 28px; }
.taqa-hero-shape { position: absolute; left: 0; bottom: 0; width: 78%; height: 78%; border-radius: 6px; background: var(--bde-palette-accent); clip-path: polygon(0 16%, 100% 0, 100% 100%, 0 100%); }
.taqa-hero-img { position: relative; display: block; width: 100%; aspect-ratio: 1 / 1; max-height: 560px; object-fit: cover; border-radius: 6px; }
@media (max-width: 1023px) {
.taqa-hero { gap: 32px; }
.taqa-hero-title { font-size: 38px; }
}
@media (max-width: 767px) {
.taqa-hero { grid-template-columns: minmax(0, 1fr); gap: 16px; }
.taqa-hero-media { order: -1; padding-bottom: 12px; padding-left: 12px; }
.taqa-hero-img { aspect-ratio: auto; height: 180px; }
.taqa-hero-text { gap: 10px; }
.taqa-hero-title { font-size: 30px; }
.taqa-hero-lead { display: none; }
.taqa-benefits { gap: 8px; margin-top: 0; }
.taqa-benefit { gap: 10px; }
.taqa-benefit-badge { width: 26px; height: 26px; }
.taqa-benefit-svg { width: 15px; height: 15px; }
.taqa-benefit-text { font-size: 14px; }
.taqa-actions { margin-top: 4px; }
.taqa-btn { padding: 12px 26px; font-size: 15px; }
}
</style>
HTML,
<<<'HTML'
<div class="taqa-block">
  <div class="taqa-head">
    <div class="taqa-head-text"><p class="taqa-tag">{{goals_eyebrow}}</p><h2 class="taqa-h2">{{goals_title}}</h2></div>
    <a class="taqa-link" href="/shop/">{{see_all}}</a>
  </div>
  <div class="taqa-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="6" bd-orderby="name" bd-loop-name="Taqa goal tile">
    <a class="taqa-goal" bd-href="term_permalink">
      <img class="taqa-goal-img" bd-src="woocommerce_category_image" bd-alt="term_name">
      <div class="taqa-goal-shade"></div>
      <div class="taqa-goal-body">
        <span class="taqa-goal-name" bd-bind="term_name"></span>
        <div class="taqa-goal-go"><svg class="taqa-goal-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="M11 6l-6 6 6 6"/></svg></div>
      </div>
    </a>
  </div>
</div>
<style>
.taqa-block { display: flex; flex-direction: column; gap: 24px; width: 100%; direction: rtl; text-align: start; }
.taqa-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; }
.taqa-head-text { display: flex; flex-direction: column; align-items: flex-start; gap: 10px; min-width: 0; }
.taqa-h2 { margin: 0; color: var(--bde-palette-text); font-size: 32px; line-height: 1.45; font-weight: 700; }
.taqa-link { flex-shrink: 0; color: var(--bde-palette-text); font-size: 15px; line-height: 1.4; font-weight: 700; text-decoration: underline; text-decoration-color: var(--bde-palette-button); text-decoration-thickness: 2px; text-underline-offset: 6px; white-space: nowrap; }
.taqa-link:hover { color: var(--bde-palette-button); }
.taqa-cat-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px; }
.taqa-goal { position: relative; display: flex; align-items: flex-end; aspect-ratio: 4 / 3; border-radius: 6px; overflow: hidden; background: var(--bde-palette-footer); text-decoration: none; }
.taqa-goal-img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s; }
.taqa-goal:hover .taqa-goal-img { transform: scale(1.05); }
.taqa-goal-shade { position: absolute; inset: 0; background: linear-gradient(to top, rgba(0, 0, 0, 0.72) 0%, rgba(0, 0, 0, 0.25) 45%, rgba(0, 0, 0, 0) 70%); }
.taqa-goal-body { position: relative; display: flex; align-items: center; justify-content: space-between; gap: 12px; width: 100%; padding: 18px 20px; }
.taqa-goal-name { color: #FFFFFF; font-size: 22px; line-height: 1.4; font-weight: 700; }
.taqa-goal-go { display: flex; align-items: center; justify-content: center; flex-shrink: 0; width: 42px; height: 40px; background: var(--bde-palette-accent); color: var(--bde-palette-text); clip-path: polygon(6px 0, 100% 0, calc(100% - 6px) 100%, 0 100%); }
.taqa-goal-svg { width: 20px; height: 20px; }
.taqa-goal-go .taqa-goal-svg svg { width: 100%; height: 100%; }
@media (max-width: 1023px) {
.taqa-cat-grid { gap: 14px; }
.taqa-goal-name { font-size: 18px; }
}
@media (max-width: 767px) {
.taqa-block { gap: 16px; }
.taqa-head-text { gap: 8px; }
.taqa-h2 { font-size: 24px; }
.taqa-link { font-size: 14px; }
.taqa-cat-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
.taqa-goal { aspect-ratio: 1 / 1; }
.taqa-goal:last-child:nth-child(odd) { grid-column: 1 / -1; aspect-ratio: 2 / 1; }
.taqa-goal-body { gap: 8px; padding: 12px; }
.taqa-goal-name { font-size: 16px; }
.taqa-goal-go { width: 32px; height: 30px; }
.taqa-goal-svg { width: 16px; height: 16px; }
}
</style>
HTML,
<<<'HTML'
<div class="taqa-block">
  <div class="taqa-head"><h2 class="taqa-h2">{{featured_title}}</h2><a class="taqa-link" href="/shop/">{{see_all}}</a></div>
  <div bd-woo="products" class="taqa-products"></div>
</div>
<style>
.taqa-products { width: 100%; }
.taqa-products.breakdance-woocommerce { --bde-woo-products-list-gap: 20px; }
.taqa-products.breakdance-woocommerce ul.products li.product { padding: 12px; border-radius: 6px; background: var(--bde-background-color); }
.taqa-products.breakdance-woocommerce ul.products li.product .bde-woo-product-image { border-radius: 6px; overflow: hidden; background: var(--bde-palette-surface); }
.taqa-products.breakdance-woocommerce ul.products li.product .bde-woo-product-image img { aspect-ratio: 1 / 1; object-fit: cover; width: 100%; }
.taqa-products.breakdance-woocommerce ul.products li.product .onsale { border-radius: 0; background: var(--bde-palette-accent); color: var(--bde-palette-text); font-size: 12px; font-weight: 700; clip-path: polygon(6px 0, 100% 0, calc(100% - 6px) 100%, 0 100%); }
.taqa-products.breakdance-woocommerce ul.products li.product .woocommerce-loop-product__title { margin: 12px 0 4px; color: var(--bde-palette-text); font-size: 15px; line-height: 1.5; font-weight: 700; }
.taqa-products.breakdance-woocommerce ul.products li.product h2.woocommerce-loop-product__title { text-align: start; }
.taqa-products.breakdance-woocommerce ul.products li.product .price { flex-wrap: wrap; align-items: baseline; gap: 2px 8px; color: var(--bde-palette-text); font-size: 17px; font-weight: 700; }
.taqa-products.breakdance-woocommerce ul.products li.product .price del { opacity: 0.55; font-size: 13px; font-weight: 400; }
.taqa-products.breakdance-woocommerce ul.products li.product .bde-woo-product-footer { margin-top: auto; padding-top: 12px; }
.taqa-products.breakdance-woocommerce ul.products li.product .button { width: 100%; justify-content: center; padding: 11px 12px; border-radius: 6px; font-size: 14px; font-weight: 700; }
@media (max-width: 767px) {
.taqa-products.breakdance-woocommerce { --bde-woo-products-list-gap: 10px; }
.taqa-products.breakdance-woocommerce ul.products li.product { padding: 8px; }
.taqa-products.breakdance-woocommerce ul.products li.product .woocommerce-loop-product__title { margin-top: 10px; font-size: 14px; }
.taqa-products.breakdance-woocommerce ul.products li.product .price { font-size: 15px; }
.taqa-products.breakdance-woocommerce ul.products li.product .button { padding: 9px 8px; font-size: 13px; }
}
</style>
HTML,
<<<'HTML'
<div class="taqa-block">
  <div class="taqa-head">
    <div class="taqa-head-text"><p class="taqa-tag">{{bundles_tag}}</p><h2 class="taqa-bundles-title">{{bundles_title}}</h2><p class="taqa-bundles-text">{{bundles_text}}</p></div>
    <a class="taqa-bundles-link" href="/shop/">{{see_all}}</a>
  </div>
  <div bd-woo="products" class="taqa-bundles"></div>
</div>
<style>
.taqa-bundles-title { margin: 0; color: #FFFFFF; font-size: 32px; line-height: 1.45; font-weight: 700; }
.taqa-bundles-text { margin: 0; color: #FFFFFF; opacity: 0.75; font-size: 15px; line-height: 1.8; }
.taqa-bundles-link { flex-shrink: 0; color: #FFFFFF; font-size: 15px; line-height: 1.4; font-weight: 700; text-decoration: underline; text-decoration-color: var(--bde-palette-accent); text-decoration-thickness: 2px; text-underline-offset: 6px; white-space: nowrap; }
.taqa-bundles-link:hover { color: #FFFFFF; opacity: 0.8; }
.taqa-bundles { width: 100%; }
.taqa-bundles.breakdance-woocommerce { --bde-woo-products-list-gap: 20px; }
.taqa-bundles.breakdance-woocommerce ul.products li.product { display: grid; grid-template-columns: minmax(0, 2fr) minmax(0, 3fr); grid-template-rows: auto auto minmax(0, 1fr); column-gap: 20px; align-items: start; padding: 14px; border-radius: 6px; background: var(--bde-background-color); }
.taqa-bundles.breakdance-woocommerce ul.products li.product .woocommerce-loop-product__link { display: contents; }
.taqa-bundles.breakdance-woocommerce ul.products li.product .bde-woo-product-image { grid-column: 1; grid-row: 1 / 4; border-radius: 6px; overflow: hidden; background: var(--bde-palette-surface); }
.taqa-bundles.breakdance-woocommerce ul.products li.product .bde-woo-product-image img { aspect-ratio: 1 / 1; object-fit: cover; width: 100%; }
.taqa-bundles.breakdance-woocommerce ul.products li.product .onsale { border-radius: 0; background: var(--bde-palette-accent); color: var(--bde-palette-text); font-size: 12px; font-weight: 700; clip-path: polygon(6px 0, 100% 0, calc(100% - 6px) 100%, 0 100%); }
.taqa-bundles.breakdance-woocommerce ul.products li.product .woocommerce-loop-product__title { grid-column: 2; margin: 4px 0 6px; color: var(--bde-palette-text); font-size: 18px; line-height: 1.5; font-weight: 700; }
.taqa-bundles.breakdance-woocommerce ul.products li.product h2.woocommerce-loop-product__title { text-align: start; }
.taqa-bundles.breakdance-woocommerce ul.products li.product .price { grid-column: 2; flex-wrap: wrap; align-items: baseline; gap: 2px 10px; color: var(--bde-palette-text); font-size: 20px; font-weight: 700; }
.taqa-bundles.breakdance-woocommerce ul.products li.product .price del { opacity: 0.55; font-size: 14px; font-weight: 400; }
.taqa-bundles.breakdance-woocommerce ul.products li.product .bde-woo-product-footer { grid-column: 2; align-self: end; padding-top: 14px; }
.taqa-bundles.breakdance-woocommerce ul.products li.product .button { justify-content: center; padding: 11px 22px; border-radius: 6px; font-size: 14px; font-weight: 700; }
@media (max-width: 767px) {
.taqa-bundles-title { font-size: 24px; }
.taqa-bundles-text { font-size: 14px; }
.taqa-bundles-link { font-size: 14px; }
.taqa-bundles.breakdance-woocommerce { --bde-woo-products-list-gap: 10px; }
.taqa-bundles.breakdance-woocommerce ul.products li.product { column-gap: 12px; padding: 10px; }
.taqa-bundles.breakdance-woocommerce ul.products li.product .woocommerce-loop-product__title { margin-top: 2px; font-size: 15px; }
.taqa-bundles.breakdance-woocommerce ul.products li.product .price { font-size: 17px; }
.taqa-bundles.breakdance-woocommerce ul.products li.product .button { padding: 9px 14px; font-size: 13px; }
}
</style>
HTML,
<<<'HTML'
<div class="taqa-faq">
  <div class="taqa-faq-side">
    <p class="taqa-tag">{{faq_eyebrow}}</p>
    <h2 class="taqa-h2">{{faq_title}}</h2>
    <p class="taqa-faq-lead">{{faq_lead}}</p>
    <a class="taqa-btn-outline" href="/shop/">{{faq_button}}</a>
  </div>
  <div class="taqa-faq-list">
    <details class="taqa-faq-item"><summary class="taqa-faq-q"><span class="taqa-faq-q-text">{{faq_1_q}}</span><span class="taqa-faq-icon"></span></summary><p class="taqa-faq-a">{{faq_1_a}}</p></details>
    <details class="taqa-faq-item"><summary class="taqa-faq-q"><span class="taqa-faq-q-text">{{faq_2_q}}</span><span class="taqa-faq-icon"></span></summary><p class="taqa-faq-a">{{faq_2_a}}</p></details>
    <details class="taqa-faq-item"><summary class="taqa-faq-q"><span class="taqa-faq-q-text">{{faq_3_q}}</span><span class="taqa-faq-icon"></span></summary><p class="taqa-faq-a">{{faq_3_a}}</p></details>
    <details class="taqa-faq-item"><summary class="taqa-faq-q"><span class="taqa-faq-q-text">{{faq_4_q}}</span><span class="taqa-faq-icon"></span></summary><p class="taqa-faq-a">{{faq_4_a}}</p></details>
  </div>
</div>
<style>
.taqa-faq { display: grid; grid-template-columns: minmax(0, 5fr) minmax(0, 7fr); gap: 56px; align-items: start; width: 100%; direction: rtl; text-align: start; }
.taqa-faq-side { display: flex; flex-direction: column; align-items: flex-start; gap: 14px; min-width: 0; }
.taqa-faq-lead { margin: 0; max-width: 420px; color: var(--bde-palette-text); opacity: 0.8; font-size: 16px; line-height: 1.8; }
.taqa-btn-outline { display: inline-flex; align-items: center; justify-content: center; margin-top: 6px; padding: 12px 26px; border: 2px solid var(--bde-palette-text); border-radius: 6px; color: var(--bde-palette-text); font-size: 15px; line-height: 1.4; font-weight: 700; text-decoration: none; }
.taqa-btn-outline:hover { background: var(--bde-palette-text); color: #FFFFFF; }
.taqa-faq-list { display: flex; flex-direction: column; gap: 12px; min-width: 0; }
.taqa-faq-item { border-radius: 6px; background: var(--bde-palette-surface); overflow: hidden; }
.taqa-faq-item[open] { box-shadow: inset -4px 0 0 var(--bde-palette-button); }
.taqa-faq-q { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 18px 22px; cursor: pointer; list-style: none; }
.taqa-faq-q::-webkit-details-marker { display: none; }
.taqa-faq-q-text { color: var(--bde-palette-text); font-size: 17px; line-height: 1.5; font-weight: 700; }
.taqa-faq-icon { position: relative; flex-shrink: 0; width: 30px; height: 30px; border-radius: 6px; background: var(--bde-palette-accent); }
.taqa-faq-icon::before { content: ""; position: absolute; top: 14px; left: 9px; width: 12px; height: 2px; background: var(--bde-palette-text); }
.taqa-faq-icon::after { content: ""; position: absolute; top: 9px; left: 14px; width: 2px; height: 12px; background: var(--bde-palette-text); transition: transform 0.2s; }
.taqa-faq-item[open] .taqa-faq-icon::after { transform: scaleY(0); }
.taqa-faq-a { margin: 0; padding: 0 22px 20px; color: var(--bde-palette-text); opacity: 0.85; font-size: 15px; line-height: 1.8; }
@media (max-width: 1023px) {
.taqa-faq { grid-template-columns: minmax(0, 1fr); gap: 28px; }
}
@media (max-width: 767px) {
.taqa-faq { gap: 20px; }
.taqa-faq-side { gap: 10px; }
.taqa-faq-lead { font-size: 15px; }
.taqa-btn-outline { display: none; }
.taqa-faq-list { gap: 10px; }
.taqa-faq-q { gap: 12px; padding: 14px 16px; }
.taqa-faq-q-text { font-size: 15px; }
.taqa-faq-icon { width: 26px; height: 26px; }
.taqa-faq-icon::before { top: 12px; left: 7px; }
.taqa-faq-icon::after { top: 7px; left: 12px; }
.taqa-faq-a { padding: 0 16px 16px; font-size: 14px; }
}
</style>
HTML,
<<<'HTML'
<div class="taqa-trust">
  <div class="taqa-trust-item">
    <div class="taqa-trust-badge"><svg class="taqa-trust-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 7h12l-1 13H7L6 7z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg></div>
    <div class="taqa-trust-body"><h3 class="taqa-trust-title">{{trust_1_title}}</h3><p class="taqa-trust-text">{{trust_1_text}}</p></div>
  </div>
  <div class="taqa-trust-item">
    <div class="taqa-trust-badge"><svg class="taqa-trust-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 18l1.5-4A7 7 0 1 1 9 19z"/><path d="M9 11h6"/></svg></div>
    <div class="taqa-trust-body"><h3 class="taqa-trust-title">{{trust_2_title}}</h3><p class="taqa-trust-text">{{trust_2_text}}</p></div>
  </div>
  <div class="taqa-trust-item">
    <div class="taqa-trust-badge"><svg class="taqa-trust-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 14l-4-4 4-4"/><path d="M5 10h9a5 5 0 0 1 0 10h-2"/></svg></div>
    <div class="taqa-trust-body"><h3 class="taqa-trust-title">{{trust_3_title}}</h3><p class="taqa-trust-text">{{trust_3_text}}</p></div>
  </div>
</div>
<style>
.taqa-trust { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; width: 100%; direction: rtl; text-align: start; }
.taqa-trust-item { display: flex; align-items: flex-start; gap: 14px; }
.taqa-trust-badge { display: flex; align-items: center; justify-content: center; flex-shrink: 0; width: 50px; height: 46px; background: var(--bde-palette-accent); color: var(--bde-palette-text); clip-path: polygon(8px 0, 100% 0, calc(100% - 8px) 100%, 0 100%); }
.taqa-trust-svg { width: 24px; height: 24px; }
.taqa-trust-badge .taqa-trust-svg svg { width: 100%; height: 100%; }
.taqa-trust-body { display: flex; flex-direction: column; gap: 4px; min-width: 0; }
.taqa-trust-title { margin: 0; color: var(--bde-palette-text); font-size: 18px; line-height: 1.45; font-weight: 700; }
.taqa-trust-text { margin: 0; color: var(--bde-palette-text); opacity: 0.75; font-size: 15px; line-height: 1.8; }
@media (max-width: 767px) {
.taqa-trust { grid-template-columns: minmax(0, 1fr); gap: 16px; }
.taqa-trust-badge { width: 44px; height: 40px; }
.taqa-trust-svg { width: 21px; height: 21px; }
.taqa-trust-title { font-size: 16px; }
.taqa-trust-text { font-size: 14px; }
}
</style>
HTML,
];
foreach ($sections as $i => $markup) {
    $html($pid, $markup, $ids[$i]);
}

// 3. Hero photo and product rows, found by type in the saved tree (document order). The goal tiles' images live in the loop's own block.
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
    ['op' => 'update', 'payload' => ['element_id' => $rows[0], 'properties' => $row('featured', 8, 4, 3, 2)]],
    ['op' => 'update', 'payload' => ['element_id' => $rows[1], 'properties' => $row('sale', 4, 2, 2, 1)]],
]]);
$run('breakdance/set-home-page', ['post_id' => $pid]);

// 4. Header: logo, links, search and mini cart over an Accent rule. On phones the links scroll in their own row and the search takes the next one.
$h = $run('breakdance/create-template', ['title' => 'Taqa — الهيدر', 'post_type' => 'breakdance_header', 'template_type' => 'everywhere', 'rule_groups' => []]);
$hid = (int) $h['post_id'];
$html($hid, <<<'HTML'
<header class="taqa-header">
  <div class="taqa-header-row">
    <div class="taqa-logo-slot"></div>
    <nav class="taqa-nav">
      <a class="taqa-nav-link" href="/">الرئيسية</a>
      <a class="taqa-nav-link" href="/shop/">المتجر</a>
      <a class="taqa-nav-link" href="/my-account/">حسابي</a>
    </nav>
    <div class="taqa-header-tools">
      <div bd-woo="search" class="taqa-search"></div>
      <div bd-woo="mini-cart" class="taqa-cart"></div>
    </div>
  </div>
</header>
<style>
.taqa-header { width: 100%; background: var(--bde-background-color); border-bottom: 4px solid var(--bde-palette-accent); direction: rtl; }
.taqa-header-row { display: flex; align-items: center; gap: 32px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 12px 20px; }
.taqa-logo-slot { display: flex; align-items: center; flex-shrink: 0; }
.taqa-logo-slot .glogo-img { max-height: 56px; object-fit: contain; }
.taqa-nav { display: flex; align-items: center; gap: 28px; flex: 1; min-width: 0; }
.taqa-nav-link { color: var(--bde-palette-text); font-size: 15px; line-height: 1.4; font-weight: 700; text-decoration: none; white-space: nowrap; }
.taqa-nav-link:hover { color: var(--bde-palette-button); }
.taqa-header-tools { display: flex; align-items: center; gap: 14px; }
.taqa-search { width: 260px; }
.taqa-search .bde-search-form-v2__form .bde-search-form-v2__field { height: 44px; padding-block: 0; padding-inline: 14px 52px; border: 1.5px solid rgba(0, 0, 0, 0.16); border-radius: 6px; background: var(--bde-background-color); color: var(--bde-palette-text); font-size: 14px; }
.taqa-search .bde-search-form-v2__form .bde-search-form-v2__field:focus { border-color: var(--bde-palette-text); }
.taqa-search .bde-search-form-v2__form .bde-search-form-v2__button { top: 4px; bottom: 4px; left: 4px; right: auto; padding: 0 12px; border-radius: 4px; background: var(--bde-palette-button); color: #FFFFFF; font-size: 15px; }
.taqa-search .bde-search-form-v2__form .bde-search-form-v2__button:hover { background: var(--bde-palette-footer); color: #FFFFFF; }
.taqa-cart .bde-mini-cart-toggle { gap: 8px; }
.taqa-cart .bde-mini-cart-toggle__counter { margin: 0; }
.taqa-cart .bde-mini-cart-toggle__subtotal { margin: 0; }
@media (max-width: 767px) {
.taqa-header-row { flex-wrap: wrap; gap: 8px 16px; padding: 10px 20px; }
.taqa-logo-slot .glogo-img { max-height: 44px; }
.taqa-header-tools { display: contents; }
.taqa-cart { margin-inline-start: auto; }
.taqa-nav { order: 3; flex-basis: 100%; gap: 24px; overflow-x: auto; scrollbar-width: none; }
.taqa-nav-link { padding: 4px 0; font-size: 14px; }
.taqa-search { order: 4; flex-basis: 100%; width: 100%; }
.taqa-search .bde-search-form-v2__form .bde-search-form-v2__field { height: 42px; }
}
</style>
HTML);
$slot = $byClass($hid, 'taqa-logo-slot');
$run('breakdance/edit-post', ['post_id' => $hid, 'operations' => [['op' => 'insert', 'payload' => ['element_type' => 'GlowplyElements\\SiteLogo', 'parent_id' => $slot]]]]);
$out['header'] = $hid;

// 5. Footer: store name and line, two link columns, on the Footer colour under an Accent rule. (No social icons: the library's glowply-elements has no SocialIcons element.)
$f = $run('breakdance/create-template', ['title' => 'Taqa — الفوتر', 'post_type' => 'breakdance_footer', 'template_type' => 'everywhere', 'rule_groups' => []]);
$fid = (int) $f['post_id'];
$html($fid, <<<'HTML'
<footer class="taqa-footer">
  <div class="taqa-footer-inner">
    <div class="taqa-footer-brand">
      <p class="taqa-footer-name" bd-bind="site_title"></p>
      <p class="taqa-footer-text">{{footer_line}}</p>
    </div>
    <div class="taqa-footer-col">
      <p class="taqa-footer-head">تسوّق</p>
      <a class="taqa-footer-link" href="/">الرئيسية</a>
      <a class="taqa-footer-link" href="/shop/">كل المنتجات</a>
    </div>
    <div class="taqa-footer-col">
      <p class="taqa-footer-head">حسابك</p>
      <a class="taqa-footer-link" href="/my-account/">حسابي</a>
      <a class="taqa-footer-link" href="/cart/">السلة</a>
      <a class="taqa-footer-link" href="/checkout/">إتمام الطلب</a>
    </div>
  </div>
</footer>
<style>
.taqa-footer { width: 100%; background: var(--bde-palette-footer); border-top: 4px solid var(--bde-palette-accent); direction: rtl; }
.taqa-footer-inner { display: grid; grid-template-columns: minmax(0, 2fr) minmax(0, 1fr) minmax(0, 1fr); gap: 40px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 48px 20px; text-align: start; }
.taqa-footer-brand { display: flex; flex-direction: column; gap: 10px; max-width: 420px; }
.taqa-footer-name { margin: 0; color: #FFFFFF; font-size: 22px; line-height: 1.4; font-weight: 700; }
.taqa-footer-text { margin: 0; color: #FFFFFF; opacity: 0.75; font-size: 15px; line-height: 1.8; }
.taqa-footer-col { display: flex; flex-direction: column; align-items: flex-start; gap: 10px; }
.taqa-footer-head { margin: 0 0 4px; color: #FFFFFF; font-size: 15px; line-height: 1.4; font-weight: 700; }
.taqa-footer-link { color: #FFFFFF; opacity: 0.8; font-size: 14px; line-height: 1.4; text-decoration: none; }
.taqa-footer-link:hover { color: #FFFFFF; opacity: 1; }
@media (max-width: 767px) {
.taqa-footer-inner { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 28px 20px; padding: 36px 20px; }
.taqa-footer-brand { grid-column: 1 / -1; }
}
</style>
HTML);
$out['footer'] = $fid;

// 6. Single product: square photos beside the details. The product wrapper puts its children in WooCommerce's div.product.
$p = $run('breakdance/create-template', ['title' => 'Taqa — صفحة المنتج', 'template_type' => 'product', 'rule_groups' => [], 'priority' => 20]);
$ppid = (int) $p['post_id'];
$html($ppid, <<<'HTML'
<div class="taqa-pdp-wrap">
  <div bd-woo="breadcrumbs" class="taqa-crumbs"></div>
  <div bd-woo="product" class="taqa-pdp">
    <div class="taqa-pdp-media">
      <div bd-woo="gallery" class="taqa-gallery"></div>
      <div bd-woo="gallery-thumbs" class="taqa-thumbs"></div>
    </div>
    <div class="taqa-pdp-info">
      <h1 bd-woo="title" class="taqa-pdp-title"></h1>
      <div bd-woo="price" class="taqa-pdp-price"></div>
      <div bd-woo="excerpt" class="taqa-pdp-excerpt"></div>
      <div bd-woo="add-to-cart" class="taqa-pdp-cart"></div>
      <div bd-woo="tabs" class="taqa-pdp-tabs"></div>
    </div>
  </div>
  <div bd-woo="related-products" class="taqa-products taqa-related"></div>
</div>
<style>
.taqa-pdp-wrap { display: flex; flex-direction: column; gap: 20px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 24px 20px 56px; direction: rtl; text-align: start; }
.taqa-crumbs { color: var(--bde-palette-text); font-size: 13px; }
.taqa-pdp { width: 100%; }
.taqa-pdp > .product { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 48px; align-items: start; }
.taqa-pdp-media { display: flex; flex-direction: column; gap: 10px; min-width: 0; }
.taqa-gallery { aspect-ratio: 1 / 1; max-height: min(80vh, 620px); border-radius: 6px; overflow: hidden; background: var(--bde-palette-surface); }
.taqa-thumbs .swiper-slide { position: relative; width: 100%; aspect-ratio: 1 / 1; border-radius: 6px; overflow: hidden; opacity: 0.55; transition: opacity 0.2s; }
.taqa-thumbs .bde-swiper__slide { position: absolute; inset: 0; display: block; }
.taqa-thumbs .bde-swiper__image { width: 100%; height: 100%; object-fit: cover; }
.taqa-thumbs .swiper-slide-thumb-active { opacity: 1; outline: 2px solid var(--bde-palette-text); outline-offset: -2px; }
.taqa-pdp-info { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.taqa-pdp-title { margin: 0; color: var(--bde-palette-text); font-size: 32px; line-height: 1.45; font-weight: 700; }
.taqa-pdp-info .taqa-pdp-title { text-align: start; }
.taqa-pdp-price { color: var(--bde-palette-text); font-size: 26px; font-weight: 700; }
.taqa-pdp-price .price { flex-wrap: wrap; align-items: baseline; gap: 4px 12px; }
.taqa-pdp-price .price del { opacity: 0.55; font-size: 18px; font-weight: 400; }
.taqa-pdp-excerpt { color: var(--bde-palette-text); font-size: 16px; line-height: 1.8; }
.taqa-related { margin-top: 24px; }
.taqa-related.breakdance-woocommerce section.related.products > h2 { text-align: start; }
.taqa-related.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 4; }
.taqa-pdp-cart form.cart:not(.variations_form) { display: flex; flex-wrap: wrap; align-items: stretch; gap: 12px; }
.taqa-pdp-cart .woocommerce-variation-add-to-cart { display: flex; flex-wrap: wrap; align-items: stretch; gap: 12px; }
.taqa-pdp-cart .single_add_to_cart_button { flex: 1 1 200px; max-width: 360px; justify-content: center; }
.taqa-pdp-tabs .bde-accordion__button { text-align: start; }
.taqa-pdp-tabs .bde-accordion .bde-accordion__panel-content { text-align: start; }
@media (max-width: 1023px) {
.taqa-pdp > .product { gap: 28px; }
.taqa-related.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 3; }
}
@media (max-width: 767px) {
.taqa-pdp-wrap { gap: 16px; padding: 16px 20px 40px; }
.taqa-pdp > .product { grid-template-columns: minmax(0, 1fr); gap: 18px; }
.taqa-pdp-title { font-size: 24px; }
.taqa-pdp-price { font-size: 21px; }
.taqa-related.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 2; }
}
</style>
HTML);
$out['product'] = $ppid;

// 7. Shop and every product archive: a Surface title band with a slanted Accent mark over the grid.
$sh = $run('breakdance/create-template', ['title' => 'Taqa — صفحة المتجر', 'template_type' => 'all-product-archives', 'rule_groups' => [], 'priority' => 10]);
$sid = (int) $sh['post_id'];
$html($sid, <<<'HTML'
<div class="taqa-shop">
  <div class="taqa-shop-head">
    <div bd-woo="breadcrumbs" class="taqa-crumbs"></div>
    <h1 class="taqa-shop-title" bd-bind="archive_title" bd-params='{"disable_prefix":"true"}'></h1>
  </div>
  <div bd-woo="shop" class="taqa-products taqa-shop-grid"></div>
</div>
<style>
.taqa-shop { display: flex; flex-direction: column; gap: 24px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 24px 20px 56px; direction: rtl; text-align: start; }
.taqa-shop-head { display: flex; flex-direction: column; gap: 6px; padding: 22px 26px; border-radius: 6px; background: var(--bde-palette-surface); box-shadow: inset -6px 0 0 var(--bde-palette-accent); }
.taqa-shop-title { margin: 0; color: var(--bde-palette-text); font-size: 32px; line-height: 1.45; font-weight: 700; }
.taqa-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 4; }
@media (max-width: 1023px) {
.taqa-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 3; }
}
@media (max-width: 767px) {
.taqa-shop { gap: 16px; padding: 16px 20px 40px; }
.taqa-shop-head { padding: 14px 18px; }
.taqa-shop-title { font-size: 24px; }
.taqa-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 2; }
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
.taqa-page { display: flex; flex-direction: column; gap: 24px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 24px 20px 56px; direction: rtl; text-align: start; }
.taqa-page-title { margin: 0; padding: 22px 26px; border-radius: 6px; background: var(--bde-palette-surface); box-shadow: inset -6px 0 0 var(--bde-palette-accent); color: var(--bde-palette-text); font-size: 32px; line-height: 1.45; font-weight: 700; }
.taqa-page-slot { width: 100%; }
@media (max-width: 767px) {
.taqa-page { gap: 16px; padding: 16px 20px 40px; }
.taqa-page-title { padding: 14px 18px; font-size: 24px; }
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
    $html($wpid, '<div class="taqa-page"><h1 class="taqa-page-title">' . $title . '</h1><div class="taqa-page-slot"></div></div>' . $style);
    $style = '';
    $pslot = $byClass($wpid, 'taqa-page-slot');
    $run('breakdance/edit-post', ['post_id' => $wpid, 'operations' => [['op' => 'insert', 'payload' => ['element_type' => $element, 'parent_id' => $pslot]]]]);
    $out[$slug] = $wpid;
}

$out['warnings'] = $warnings;
echo wp_json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
