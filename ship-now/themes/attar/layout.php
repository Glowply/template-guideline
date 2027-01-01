<?php
/**
 * «عطّار» layout step. Runs on the demo's library subsite through WP-CLI
 * (`eval`) after tools/demo-data.php, with `$demo` set by build-demo.js
 * (its `text` keys are listed in theme.json). Photo ids come from the
 * glowply_demo_build option the data step saved.
 *
 * Designed with Impeccable (2026-11-22): the attar's apothecary. A
 * paper-toned page, ink text, the Button colour as amber. The hero is a shop
 * sign (an oversized headline) with an arched photo standing on a shelf line
 * drawn in the Footer colour. Category tiles are arched niches, section
 * headings are framed labels (double rule), products are mounted like
 * specimens and show their short description, and the trust lines sit in one
 * framed shop notice. No eyebrows above headings.
 *
 * Builds the empty-state block, the home page (7 root Sections), header,
 * footer, single product and shop templates, and turns cart / checkout /
 * my-account into builder pages so the design library exports them.
 * Every class carries the subsite's css_prefix, which Breakdance derives
 * from the slug, so demo slugs start with "attar-".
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
$section = function ($bg, $top, $bottom, $phoneTop, $phoneBottom) use ($px) {
    return ['op' => 'insert', 'payload' => ['element_type' => 'EssentialElements\\Section', 'properties' => ['design' => [
        'background' => ['color' => $bg],
        'spacing' => ['padding' => [
            'breakpoint_base' => ['top' => $px($top), 'bottom' => $px($bottom)],
            'breakpoint_phone_landscape' => ['top' => $px($phoneTop), 'bottom' => $px($phoneBottom)],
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

// 0. The theme's page ground: warm paper instead of white (theme.json "background").
//    Store Setup's palettes don't touch it, so every palette set is chosen to sit on it.
$run('breakdance/set-global-settings', ['settings' => ['colors' => ['background' => '#F7F2E9']]]);

// The specimen card, shared by every product list (home rows, related, shop).
$card = function ($cls) {
    $s = ".$cls.breakdance-woocommerce ul.products li.product";
    return <<<CSS
$s .bde-woo-product-image { padding: 7px; border: 1px solid rgba(0, 0, 0, 0.22); border-radius: 2px; background: var(--bde-background-color); overflow: hidden; transition: border-color 0.3s ease, box-shadow 0.3s ease; }
$s:hover .bde-woo-product-image { border-color: rgba(0, 0, 0, 0.55); box-shadow: 0 18px 26px -18px rgba(0, 0, 0, 0.45); }
$s .bde-woo-product-image img { aspect-ratio: 4 / 5; object-fit: cover; width: 100%; }
$s .woocommerce-loop-product__title { color: var(--bde-palette-text); font-size: 22px; line-height: 1.35; font-weight: 700; }
$s h2.woocommerce-loop-product__title { text-align: start; }
$s .woocommerce-product-details__short-description { color: var(--bde-palette-text); opacity: 0.78; font-size: 14px; line-height: 1.7; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
$s .price { color: var(--bde-palette-text); font-size: 16px; font-weight: 600; font-variant-numeric: tabular-nums; }
$s .price del { opacity: 0.7; font-weight: 400; margin-inline: 8px; }
$s .price ins { color: var(--bde-palette-button); text-decoration: none; }
$s .onsale { top: 16px; right: 16px; left: auto; padding: 2px 12px 4px; border: 1px solid var(--bde-palette-text); outline: 1px solid var(--bde-palette-text); outline-offset: 2px; border-radius: 2px; background: var(--bde-palette-accent); color: var(--bde-palette-text); font-size: 14px; font-weight: 700; transform: rotate(-4deg); }
@media (max-width: 767px) {
$s .woocommerce-loop-product__title { font-size: 18px; }
}
CSS;
};

// 1. Empty state for product rows.
$blk = $run('breakdance/create-reusable-global-block', ['title' => 'Attar — صف منتجات فاضي', 'preview' => ['width' => 900]]);
$blockId = (int) $blk['post_id'];
$html($blockId, <<<'HTML'
<p class="attar-empty">{{empty_state}}</p>
<style>
.attar-empty { margin: 0; padding: 24px; width: 100%; text-align: center; direction: rtl; color: var(--bde-palette-text); opacity: 0.75; font-size: 15px; }
</style>
HTML);
$out['empty_block'] = $blockId;

// 2. Home page and its root Sections.
$page = $run('breakdance/create-post', ['title' => 'الرئيسية', 'status' => 'publish', 'post_type' => 'page']);
$pid = (int) $page['post_id'];
$out['home'] = $pid;
$s = $run('breakdance/edit-post', ['post_id' => $pid, 'operations' => [
    $section('var(--bde-palette-accent)', 10, 10, 10, 10),
    $section('var(--bde-background-color)', 64, 0, 32, 0),
    $section('var(--bde-background-color)', 88, 88, 56, 56),
    $section('var(--bde-palette-surface)', 88, 88, 56, 56),
    $section('var(--bde-background-color)', 96, 96, 56, 56),
    $section('var(--bde-palette-surface)', 88, 88, 56, 56),
    $section('var(--bde-background-color)', 88, 88, 56, 56),
]]);
$ids = array_column($s['results'], 'element_id');
$out['sections'] = $ids;

// The hero's hanging product tag: the store's first featured product, through a product
// loop (no product ids, so it works on every store). Its own add-to-cart is the loop's
// cart button. With nothing featured the loop renders nothing and the tag disappears.
// Desktop: it overlaps the arched photo; tablet and phone: its own row under the copy.
$heroTag = <<<'HTML'
  <div class="attar-tag-loop" bd-loop="products" bd-featured="true" bd-limit="1" bd-orderby="date" bd-order="ASC" bd-loop-name="Attar hero product tag">
    <div class="attar-tag">
      <div class="attar-tag-hole"></div>
      <h3 class="attar-tag-name"><a class="attar-tag-link" bd-href="post_permalink" bd-bind="product_title"></a></h3>
      <p class="attar-tag-note" bd-bind="post_excerpt"></p>
      <div class="attar-tag-foot">
        <p class="attar-tag-price" bd-bind="product_price"></p>
        <div bd-woo="add-to-cart" class="attar-tag-cart"></div>
      </div>
    </div>
  </div>
HTML;
$heroTagCss = <<<'CSS'
.attar-tag-loop { grid-column: 7 / 11; grid-row: 2; align-self: end; justify-self: start; width: 270px; position: relative; z-index: 2; direction: rtl; text-align: start; }
.attar-tag { position: relative; display: flex; flex-direction: column; gap: 6px; margin-bottom: 44px; padding: 18px 20px; background: rgba(255, 255, 255, 0.6); border: 1px solid var(--bde-palette-text); outline: 1px solid var(--bde-palette-text); outline-offset: -6px; border-radius: 2px; transform: rotate(-2.5deg); box-shadow: 0 16px 28px -14px rgba(0, 0, 0, 0.45); }
.attar-tag-hole { position: absolute; top: 14px; left: 14px; width: 11px; height: 11px; border-radius: 50%; border: 1px solid var(--bde-palette-text); background: var(--bde-palette-surface); }
.attar-tag-name { margin: 0; padding-left: 20px; color: var(--bde-palette-text); font-size: 24px; line-height: 1.3; font-weight: 700; }
.attar-tag-link { color: var(--bde-palette-text); text-decoration: none; }
.attar-tag-link:hover { color: var(--bde-palette-button); }
.attar-tag-note { margin: 0; color: var(--bde-palette-text); opacity: 0.78; font-size: 14px; line-height: 1.6; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.attar-tag-foot { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-top: 8px; padding-top: 10px; border-top: 1px dashed rgba(0, 0, 0, 0.35); }
.attar-tag-price { margin: 0; color: var(--bde-palette-text); font-size: 18px; font-weight: 600; font-variant-numeric: tabular-nums; white-space: nowrap; }
.attar-tag-cart { flex-shrink: 0; }
@media (max-width: 1023px) {
.attar-tag-loop { grid-column: 1 / 8; grid-row: 3; align-self: start; }
.attar-tag { margin-bottom: 28px; }
}
@media (max-width: 767px) {
.attar-tag-loop { grid-column: 1 / 3; grid-row: 3; justify-self: stretch; width: auto; }
.attar-tag { transform: rotate(-1deg); padding: 14px 16px; margin-bottom: 22px; }
.attar-tag-name { font-size: 20px; }
}
CSS;

$sections = [
// Strip
<<<'HTML'
<div class="attar-strip"><p class="attar-strip-text">{{strip}}</p></div>
<style>
.attar-strip { width: 100%; direction: rtl; text-align: center; }
.attar-strip-text { margin: 0; color: var(--bde-palette-text); font-size: 14px; font-weight: 500; }
</style>
HTML,
// Hero: the shop sign, the arched photo, the shelf.
<<<'HTML'
<div class="attar-hero">
  <h1 class="attar-hero-title" bd-animate="slideLeft" bd-animate-duration="900ms" bd-animate-distance="28px" bd-animate-ease="expo.out" bd-animate-once="true">{{hero_title}}</h1>
  <div class="attar-hero-copy">
    <p class="attar-hero-lead">{{hero_lead}}</p>
    <div class="attar-actions"><a class="attar-btn" href="/shop/">{{hero_button}}</a></div>
  </div>
  <div class="attar-hero-jar"><img class="attar-hero-img" src="https://glowplylibrary.com/wp-includes/images/media/default.svg" alt=""></div>
HTML . "\n" . $heroTag . "\n" . <<<'HTML'
  <div class="attar-shelf"></div>
</div>
<style>
.attar-hero { display: grid; grid-template-columns: repeat(12, minmax(0, 1fr)); column-gap: 24px; align-items: end; width: 100%; direction: rtl; text-align: start; }
.attar-hero-title { grid-column: 1 / 9; grid-row: 1; margin: 0; color: var(--bde-palette-text); font-size: 88px; line-height: 1.25; font-weight: 700; text-wrap: balance; }
.attar-hero-copy { grid-column: 1 / 7; grid-row: 2; align-self: start; display: flex; flex-direction: column; align-items: flex-start; gap: 28px; padding-top: 24px; padding-bottom: 72px; }
.attar-hero-lead { margin: 0; color: var(--bde-palette-text); opacity: 0.8; font-size: 20px; line-height: 1.8; max-width: 520px; }
.attar-actions { display: flex; flex-wrap: wrap; gap: 12px; }
.attar-btn { display: inline-flex; align-items: center; justify-content: center; padding: 14px 32px; border-radius: 2px; background: var(--bde-palette-button); color: #FFFFFF; font-size: 17px; font-weight: 600; text-decoration: none; box-shadow: 0 8px 16px -10px rgba(0, 0, 0, 0.5); transition: background-color 0.25s ease, transform 0.25s ease; }
.attar-btn:hover { background: var(--bde-palette-footer); color: #FFFFFF; transform: translateY(-1px); }
.attar-hero-jar { grid-column: 9 / 13; grid-row: 1 / 3; align-self: end; width: 100%; padding-top: 10px; }
.attar-hero-img { display: block; width: 100%; aspect-ratio: 3 / 4.3; object-fit: cover; border-radius: 999px 999px 2px 2px; background: var(--bde-palette-surface); box-shadow: 0 0 0 1px var(--bde-palette-text), 0 0 0 8px var(--bde-background-color), 0 0 0 9px var(--bde-palette-text); }
.attar-shelf { grid-column: 1 / 13; grid-row: 3; height: 3px; background: var(--bde-palette-footer); box-shadow: 0 12px 18px -10px rgba(0, 0, 0, 0.35); }
@media (max-width: 1023px) {
.attar-hero-title { grid-column: 1 / 13; font-size: 68px; }
.attar-hero-copy { grid-column: 1 / 8; }
.attar-hero-jar { grid-column: 8 / 13; grid-row: 2; }
.attar-shelf { grid-row: 4; }
}
@media (max-width: 767px) {
.attar-hero { grid-template-columns: minmax(0, 1fr) 128px; column-gap: 18px; }
.attar-hero-title { grid-column: 1 / 3; font-size: 46px; line-height: 1.3; }
.attar-hero-copy { grid-column: 1 / 2; grid-row: 2; gap: 18px; padding-top: 14px; padding-bottom: 28px; }
.attar-hero-lead { font-size: 16px; line-height: 1.75; }
.attar-btn { padding: 12px 24px; font-size: 16px; }
.attar-hero-jar { grid-column: 2 / 3; grid-row: 2; padding-top: 14px; }
.attar-hero-img { box-shadow: 0 0 0 1px var(--bde-palette-text), 0 0 0 5px var(--bde-background-color), 0 0 0 6px var(--bde-palette-text); }
.attar-shelf { grid-column: 1 / 3; grid-row: 4; }
}
HTML . "\n" . $heroTagCss . "\n</style>",
// Category niches
<<<'HTML'
<div class="attar-block">
  <div class="attar-block-head"><h2 class="attar-plate">{{cats_title}}</h2></div>
  <div class="attar-cat-grid" bd-loop="terms" bd-taxonomy="product_cat" bd-hide-empty="true" bd-limit="6" bd-orderby="name" bd-loop-name="Attar category niche">
    <a class="attar-niche" bd-href="term_permalink">
      <img class="attar-niche-img" bd-src="woocommerce_category_image" bd-alt="term_name">
      <h3 class="attar-niche-name" bd-bind="term_name"></h3>
    </a>
  </div>
</div>
<style>
.attar-block { display: flex; flex-direction: column; gap: 44px; width: 100%; direction: rtl; text-align: start; }
.attar-block-head { display: flex; justify-content: space-between; align-items: center; gap: 24px; }
.attar-plate { display: inline-block; margin: 5px; padding: 4px 24px 8px; border: 1px solid var(--bde-palette-text); outline: 1px solid var(--bde-palette-text); outline-offset: 4px; border-radius: 2px; color: var(--bde-palette-text); font-size: 38px; line-height: 1.35; font-weight: 700; }
.attar-cat-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 40px; padding: 10px 9px 4px; }
.attar-niche { display: flex; flex-direction: column; align-items: center; gap: 22px; text-decoration: none; }
.attar-niche-img { display: block; width: 100%; aspect-ratio: 3 / 4; object-fit: cover; border-radius: 999px 999px 2px 2px; background: var(--bde-palette-surface); box-shadow: 0 0 0 1px rgba(0, 0, 0, 0.4), 0 0 0 7px var(--bde-background-color), 0 0 0 8px rgba(0, 0, 0, 0.4); transition: transform 0.45s ease, box-shadow 0.45s ease; }
.attar-niche:hover .attar-niche-img { transform: translateY(-4px); box-shadow: 0 0 0 1px var(--bde-palette-text), 0 0 0 7px var(--bde-background-color), 0 0 0 8px var(--bde-palette-text), 0 22px 30px -18px rgba(0, 0, 0, 0.4); }
.attar-niche-name { margin: 0; color: var(--bde-palette-text); font-size: 28px; line-height: 1.3; font-weight: 700; text-align: center; }
.attar-niche:hover .attar-niche-name { color: var(--bde-palette-button); }
@media (max-width: 767px) {
.attar-block { gap: 30px; }
.attar-plate { font-size: 28px; padding: 3px 18px 6px; }
.attar-cat-grid { grid-template-columns: none; grid-auto-flow: column; grid-auto-columns: 60%; gap: 18px; overflow-x: auto; scroll-snap-type: x mandatory; padding: 10px 9px 12px; scrollbar-width: none; }
.attar-niche { scroll-snap-align: start; gap: 16px; }
.attar-niche-name { font-size: 22px; }
}
</style>
HTML,
// Featured row
<<<'HTML'
<div class="attar-block">
  <div class="attar-block-head"><h2 class="attar-plate">{{featured_title}}</h2><a class="attar-link" href="/shop/">{{see_all}}</a></div>
  <div bd-woo="products" class="attar-products"></div>
</div>
<style>
.attar-link { color: var(--bde-palette-text); font-size: 16px; font-weight: 600; text-decoration: underline; text-underline-offset: 6px; white-space: nowrap; }
.attar-link:hover { color: var(--bde-palette-button); }
.attar-products { width: 100%; }
HTML . "\n" . $card('attar-products') . "\n</style>",
// Story: the attar's letter
<<<'HTML'
<div class="attar-story">
  <div class="attar-panorama"><img class="attar-panorama-img" src="https://glowplylibrary.com/wp-includes/images/media/default.svg" alt=""></div>
  <div class="attar-letter">
    <h2 class="attar-letter-title">{{story_title}}</h2>
    <p class="attar-letter-body">{{story_body}}</p>
    <div class="attar-actions"><a class="attar-btn-outline" href="/shop/">{{story_button}}</a></div>
  </div>
</div>
<style>
.attar-story { display: flex; flex-direction: column; align-items: center; gap: 52px; width: 100%; direction: rtl; text-align: start; }
.attar-panorama { width: 100%; padding: 9px; border: 1px solid rgba(0, 0, 0, 0.25); border-radius: 2px; background: var(--bde-palette-surface); }
.attar-panorama-img { display: block; width: 100%; aspect-ratio: 21 / 8; object-fit: cover; object-position: 50% 62%; }
.attar-letter { display: flex; flex-direction: column; align-items: center; gap: 20px; max-width: 640px; text-align: center; }
.attar-letter-title { margin: 0; color: var(--bde-palette-text); font-size: 52px; line-height: 1.3; font-weight: 700; }
.attar-letter-body { margin: 0; color: var(--bde-palette-text); opacity: 0.8; font-size: 18px; line-height: 1.9; }
.attar-btn-outline { display: inline-flex; align-items: center; justify-content: center; padding: 13px 30px; border-radius: 2px; border: 1px solid var(--bde-palette-text); color: var(--bde-palette-text); font-size: 17px; font-weight: 600; text-decoration: none; transition: background-color 0.25s ease, color 0.25s ease; }
.attar-btn-outline:hover { background: var(--bde-palette-text); color: #FFFFFF; }
@media (max-width: 767px) {
.attar-story { gap: 32px; }
.attar-panorama { padding: 6px; }
.attar-panorama-img { aspect-ratio: 4 / 3; }
.attar-letter-title { font-size: 36px; }
.attar-letter-body { font-size: 16px; }
}
</style>
HTML,
// Sale row
<<<'HTML'
<div class="attar-block">
  <div class="attar-block-head"><h2 class="attar-plate">{{sale_title}}</h2><a class="attar-link" href="/shop/">{{see_all}}</a></div>
  <div bd-woo="products" class="attar-products"></div>
</div>
HTML,
// Trust: one framed shop notice
<<<'HTML'
<div class="attar-notice">
  <div class="attar-notice-item">
    <svg class="attar-notice-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 7h12l-1 13H7L6 7z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg>
    <h3 class="attar-notice-title">{{trust_1_title}}</h3>
    <p class="attar-notice-text">{{trust_1_text}}</p>
  </div>
  <div class="attar-notice-item attar-notice-mid">
    <svg class="attar-notice-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 18l1.5-4A7 7 0 1 1 9 19z"/><path d="M9 11h6"/></svg>
    <h3 class="attar-notice-title">{{trust_2_title}}</h3>
    <p class="attar-notice-text">{{trust_2_text}}</p>
  </div>
  <div class="attar-notice-item">
    <svg class="attar-notice-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 14l-4-4 4-4"/><path d="M5 10h9a5 5 0 0 1 0 10h-2"/></svg>
    <h3 class="attar-notice-title">{{trust_3_title}}</h3>
    <p class="attar-notice-text">{{trust_3_text}}</p>
  </div>
</div>
<style>
.attar-notice { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); width: 100%; margin: 6px; border: 1px solid var(--bde-palette-text); outline: 1px solid var(--bde-palette-text); outline-offset: 5px; border-radius: 2px; background: var(--bde-palette-surface); direction: rtl; text-align: start; }
.attar-notice-item { display: grid; grid-template-columns: auto minmax(0, 1fr); column-gap: 16px; row-gap: 4px; align-content: start; padding: 32px 30px; }
.attar-notice-mid { border-left: 1px solid rgba(0, 0, 0, 0.14); border-right: 1px solid rgba(0, 0, 0, 0.14); }
.attar-notice-icon { grid-row: 1 / 3; width: 30px; height: 30px; margin-top: 4px; color: var(--bde-palette-button); }
.attar-notice-title { margin: 0; color: var(--bde-palette-text); font-size: 24px; line-height: 1.35; font-weight: 700; }
.attar-notice-text { margin: 0; color: var(--bde-palette-text); opacity: 0.78; font-size: 15px; line-height: 1.7; }
@media (max-width: 1023px) {
.attar-notice { grid-template-columns: minmax(0, 1fr); }
.attar-notice-mid { border-left: 0; border-right: 0; border-top: 1px solid rgba(0, 0, 0, 0.14); border-bottom: 1px solid rgba(0, 0, 0, 0.14); }
}
@media (max-width: 767px) {
.attar-notice-item { padding: 24px 20px; }
.attar-notice-title { font-size: 21px; }
}
</style>
HTML,
];
$created = [];
foreach ($sections as $i => $markup) {
    $r = $html($pid, $markup, $ids[$i]);
    foreach ($r['created_blocks'] ?? [] as $cb) { $created[$cb['title']] = (int) $cb['post_id']; }
}

// The hero tag's cart button: filled in the Button colour, like the home page's main action.
if (!empty($created['Attar hero product tag'])) {
    $tagBlock = $created['Attar hero product tag'];
    $btns = []; $find($run('breakdance/get-post-tree', ['post_id' => $tagBlock])['root'], 'EssentialElements\\Wooloopcartbutton', $btns);
    if ($btns) {
        $run('breakdance/edit-post', ['post_id' => $tagBlock, 'operations' => [['op' => 'update', 'payload' => ['element_id' => $btns[0], 'properties' => ['design' => ['button' => [
            'size' => ['size' => ['breakpoint_base' => 'small']],
            'background' => 'var(--bde-palette-button)',
            'background_hover' => 'var(--bde-palette-footer)',
            'typography' => ['color' => ['breakpoint_base' => '#FFFFFF'], 'color_hover' => ['breakpoint_base' => '#FFFFFF']],
            'corners' => 'custom',
            'corner_radius' => ['breakpoint_base' => $px(2)],
        ]]]]]]]);
    }
    $out['hero_tag_block'] = $tagBlock;
}

// 3. Photos and product rows, found by type in the saved tree (document order).
$tree = $run('breakdance/get-post-tree', ['post_id' => $pid]);
$images = []; $find($tree['root'], 'EssentialElements\\FImage', $images);
$rows = []; $find($tree['root'], 'EssentialElements\\Wooproductslist', $rows);
$photo = function ($id) { return ['content' => ['image' => ['from' => 'media_library', 'media' => ['id' => $id], 'alt' => 'from_media_library']]]; };
$row = function ($show) use ($blockId) {
    return [
        'content' => ['content' => ['show_products' => $show, 'product_count' => 4, 'order_by' => 'date', 'advanced' => ['when_empty' => $blockId]]],
        'design' => [
            'layout' => ['products_per_row' => ['breakpoint_base' => 4, 'breakpoint_tablet_portrait' => 3, 'breakpoint_phone_landscape' => 2]],
            'elements' => [
                'excerpt' => ['include' => 'enable'],
                'button' => ['styles' => ['outline' => true, 'color' => 'var(--bde-palette-text)', 'color_hover' => '#FFFFFF', 'background_hover' => 'var(--bde-palette-text)']],
            ],
        ],
    ];
};
$run('breakdance/edit-post', ['post_id' => $pid, 'operations' => [
    ['op' => 'update', 'payload' => ['element_id' => $images[0], 'properties' => $photo($build['photos']['hero'])]],
    ['op' => 'update', 'payload' => ['element_id' => $images[1], 'properties' => $photo($build['photos']['story'])]],
    ['op' => 'update', 'payload' => ['element_id' => $rows[0], 'properties' => $row('featured')]],
    ['op' => 'update', 'payload' => ['element_id' => $rows[1], 'properties' => $row('sale')]],
]]);
$run('breakdance/set-home-page', ['post_id' => $pid]);

// 4. Header: logo, links, search and mini cart, over a double rule. On phones the tools wrapper dissolves so the search can take its own row.
$h = $run('breakdance/create-template', ['title' => 'Attar — الهيدر', 'post_type' => 'breakdance_header', 'template_type' => 'everywhere', 'rule_groups' => []]);
$hid = (int) $h['post_id'];
$html($hid, <<<'HTML'
<header class="attar-header">
  <div class="attar-header-row">
    <div class="attar-logo-slot"></div>
    <nav class="attar-nav">
      <a class="attar-nav-link" href="/">الرئيسية</a>
      <a class="attar-nav-link" href="/shop/">المتجر</a>
      <a class="attar-nav-link" href="/my-account/">حسابي</a>
    </nav>
    <div class="attar-header-tools">
      <div bd-woo="search" class="attar-search"></div>
      <div bd-woo="mini-cart" class="attar-cart"></div>
    </div>
  </div>
</header>
<style>
.attar-header { width: 100%; background: var(--bde-background-color); border-bottom: 3px double rgba(0, 0, 0, 0.35); direction: rtl; }
.attar-header-row { display: flex; align-items: center; gap: 32px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 14px 24px; }
.attar-logo-slot { display: flex; align-items: center; flex-shrink: 0; }
.attar-nav { display: flex; align-items: center; gap: 30px; flex: 1; }
.attar-nav-link { color: var(--bde-palette-text); font-size: 16px; font-weight: 500; text-decoration: none; white-space: nowrap; }
.attar-nav-link:hover { color: var(--bde-palette-button); text-decoration: underline; text-underline-offset: 6px; }
.attar-header-tools { display: flex; align-items: center; gap: 12px; }
.attar-search { width: 240px; }
.attar-cart .bde-mini-cart-toggle { gap: 8px; }
.attar-cart .bde-mini-cart-toggle__counter { margin: 0; }
.attar-cart .bde-mini-cart-toggle__subtotal { margin: 0; }
@media (max-width: 767px) {
.attar-header-row { flex-wrap: wrap; gap: 10px 16px; padding: 10px 16px; }
.attar-header-tools { display: contents; }
.attar-cart { margin-inline-start: auto; }
.attar-nav { order: 3; flex-basis: 100%; overflow-x: auto; gap: 24px; padding-bottom: 2px; }
.attar-search { order: 4; flex-basis: 100%; width: 100%; }
}
</style>
HTML);
$slot = $byClass($hid, 'attar-logo-slot');
$run('breakdance/edit-post', ['post_id' => $hid, 'operations' => [['op' => 'insert', 'payload' => ['element_type' => 'GlowplyElements\\SiteLogo', 'parent_id' => $slot]]]]);
$out['header'] = $hid;

// 5. Footer: store name, line and links on the Footer colour, under a double rule. (No social icons: the library's glowply-elements has no SocialIcons element.)
$f = $run('breakdance/create-template', ['title' => 'Attar — الفوتر', 'post_type' => 'breakdance_footer', 'template_type' => 'everywhere', 'rule_groups' => []]);
$fid = (int) $f['post_id'];
$html($fid, <<<'HTML'
<footer class="attar-footer">
  <div class="attar-footer-inner">
    <div class="attar-footer-brand">
      <h2 class="attar-footer-name" bd-bind="site_title"></h2>
      <p class="attar-footer-text">{{footer_line}}</p>
    </div>
    <nav class="attar-footer-links">
      <a class="attar-footer-link" href="/shop/">المتجر</a>
      <a class="attar-footer-link" href="/cart/">السلة</a>
      <a class="attar-footer-link" href="/my-account/">حسابي</a>
    </nav>
  </div>
</footer>
<style>
.attar-footer { width: 100%; background: var(--bde-palette-footer); direction: rtl; padding-top: 10px; }
.attar-footer-inner { display: flex; justify-content: space-between; align-items: flex-end; gap: 40px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 56px 24px 52px; border-top: 3px double rgba(255, 255, 255, 0.3); }
.attar-footer-brand { display: flex; flex-direction: column; gap: 10px; max-width: 460px; }
.attar-footer-name { margin: 0; color: #FFFFFF; font-size: 46px; line-height: 1.25; font-weight: 700; }
.attar-footer-text { margin: 0; color: #FFFFFF; opacity: 0.8; font-size: 16px; line-height: 1.8; }
.attar-footer-links { display: flex; gap: 28px; }
.attar-footer-link { color: #FFFFFF; font-size: 16px; text-decoration: none; }
.attar-footer-link:hover { color: #FFFFFF; text-decoration: underline; text-underline-offset: 6px; }
@media (max-width: 767px) {
.attar-footer-inner { flex-direction: column; align-items: flex-start; gap: 24px; padding: 40px 16px 36px; }
.attar-footer-name { font-size: 38px; }
}
</style>
HTML);
$out['footer'] = $fid;

// 6. Single product: the photo mounted in a frame, details beside it. The product wrapper puts its children in WooCommerce's div.product.
$p = $run('breakdance/create-template', ['title' => 'Attar — صفحة المنتج', 'template_type' => 'product', 'rule_groups' => [], 'priority' => 20]);
$ppid = (int) $p['post_id'];
$html($ppid, <<<'HTML'
<div class="attar-pdp-wrap">
  <div bd-woo="breadcrumbs" class="attar-crumbs"></div>
  <div bd-woo="product" class="attar-pdp">
    <div class="attar-pdp-media">
      <div bd-woo="gallery" class="attar-gallery"></div>
      <div bd-woo="gallery-thumbs" class="attar-thumbs"></div>
    </div>
    <div class="attar-pdp-info">
      <h1 bd-woo="title" class="attar-pdp-title"></h1>
      <div bd-woo="price" class="attar-pdp-price"></div>
      <div bd-woo="excerpt" class="attar-pdp-excerpt"></div>
      <div bd-woo="add-to-cart" class="attar-pdp-cart"></div>
      <div bd-woo="tabs" class="attar-pdp-tabs"></div>
    </div>
  </div>
  <div bd-woo="related-products" class="attar-related"></div>
</div>
<style>
.attar-pdp-wrap { display: flex; flex-direction: column; gap: 20px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 28px 24px 64px; direction: rtl; text-align: start; }
.attar-crumbs { font-size: 14px; color: var(--bde-palette-text); }
.attar-pdp { width: 100%; }
.attar-pdp > .product { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 56px; align-items: start; }
.attar-pdp-media { display: flex; flex-direction: column; gap: 12px; min-width: 0; padding: 9px; border: 1px solid rgba(0, 0, 0, 0.25); border-radius: 2px; background: var(--bde-palette-surface); }
.attar-gallery { aspect-ratio: 4 / 5; max-height: min(80vh, 640px); overflow: hidden; }
.attar-thumbs .swiper-slide { position: relative; width: 100%; aspect-ratio: 4 / 5; overflow: hidden; opacity: 0.55; transition: opacity 0.2s; }
.attar-thumbs .bde-swiper__slide { position: absolute; inset: 0; display: block; }
.attar-thumbs .bde-swiper__image { width: 100%; height: 100%; object-fit: cover; }
.attar-thumbs .swiper-slide-thumb-active { opacity: 1; outline: 1px solid var(--bde-palette-text); outline-offset: -1px; }
.attar-pdp-info { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.attar-pdp-title { margin: 0; color: var(--bde-palette-text); font-size: 44px; line-height: 1.3; font-weight: 700; }
.attar-pdp-info .attar-pdp-title { text-align: start; }
.attar-pdp-price { color: var(--bde-palette-text); font-size: 22px; font-weight: 600; padding-bottom: 16px; border-bottom: 1px solid rgba(0, 0, 0, 0.14); }
.attar-pdp-price .price { flex-wrap: wrap; align-items: baseline; gap: 4px 10px; }
.attar-pdp-excerpt { color: var(--bde-palette-text); font-size: 16px; line-height: 1.85; }
.attar-related { margin-top: 32px; }
.attar-related.breakdance-woocommerce section.related.products > h2 { text-align: start; }
.attar-pdp-cart form.cart:not(.variations_form) { display: flex; flex-wrap: wrap; align-items: stretch; gap: 12px; }
.attar-pdp-cart .woocommerce-variation-add-to-cart { display: flex; flex-wrap: wrap; align-items: stretch; gap: 12px; }
.attar-pdp-cart .single_add_to_cart_button { flex: 1 1 200px; max-width: 360px; justify-content: center; }
.attar-pdp-tabs .bde-accordion__button { text-align: start; }
.attar-pdp-tabs .bde-accordion .bde-accordion__panel-content { text-align: start; }
@media (max-width: 767px) {
.attar-pdp-wrap { padding: 16px 16px 44px; }
.attar-pdp > .product { grid-template-columns: minmax(0, 1fr); gap: 22px; }
.attar-pdp-media { padding: 6px; }
.attar-pdp-title { font-size: 32px; }
}
HTML . "\n" . $card('attar-related') . "\n</style>");
$out['product'] = $ppid;

// 7. Shop and every product archive: the title as a framed label.
$sh = $run('breakdance/create-template', ['title' => 'Attar — صفحة المتجر', 'template_type' => 'all-product-archives', 'rule_groups' => [], 'priority' => 10]);
$sid = (int) $sh['post_id'];
$html($sid, <<<'HTML'
<div class="attar-shop">
  <div bd-woo="breadcrumbs" class="attar-crumbs"></div>
  <div class="attar-shop-head"><h1 class="attar-shop-title" bd-bind="archive_title" bd-params='{"disable_prefix":"true"}'></h1></div>
  <div bd-woo="shop" class="attar-shop-grid"></div>
</div>
<style>
.attar-shop { display: flex; flex-direction: column; gap: 24px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 28px 24px 64px; direction: rtl; text-align: start; }
.attar-shop-head { display: flex; }
.attar-shop-title { display: inline-block; margin: 5px; padding: 4px 26px 8px; border: 1px solid var(--bde-palette-text); outline: 1px solid var(--bde-palette-text); outline-offset: 4px; border-radius: 2px; color: var(--bde-palette-text); font-size: 42px; line-height: 1.35; font-weight: 700; }
.attar-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 4; --bde-woo-products-list-gap: 40px 24px; }
@media (max-width: 1023px) {
.attar-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 3; }
}
@media (max-width: 767px) {
.attar-shop { padding: 16px 16px 44px; }
.attar-shop-title { font-size: 30px; padding: 3px 18px 6px; }
.attar-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: 2; --bde-woo-products-list-gap: 24px 12px; }
}
HTML . "\n" . $card('attar-shop-grid') . "\n</style>");
$out['shop'] = $sid;

// 8. Cart, checkout and account: builder pages, so the design library exports them (stores delete their own before an import).
$pages = [
    'cart'       => ['السلة', 'EssentialElements\\Woopageshoppingcart'],
    'checkout'   => ['إتمام الطلب', 'EssentialElements\\Woopagecheckout'],
    'my-account' => ['حسابي', 'EssentialElements\\Woopageaccount'],
];
$style = <<<'CSS'
<style>
.attar-page { display: flex; flex-direction: column; gap: 28px; width: 100%; max-width: 1200px; margin-inline: auto; padding: 28px 24px 64px; direction: rtl; text-align: start; }
.attar-page-title { margin: 0; padding-bottom: 14px; border-bottom: 3px double rgba(0, 0, 0, 0.3); color: var(--bde-palette-text); font-size: 42px; line-height: 1.3; font-weight: 700; }
.attar-page-slot { width: 100%; }
@media (max-width: 767px) {
.attar-page { padding: 16px 16px 44px; }
.attar-page-title { font-size: 30px; }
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
    $html($wpid, '<div class="attar-page"><h1 class="attar-page-title">' . $title . '</h1><div class="attar-page-slot"></div></div>' . $style);
    $style = '';
    $pslot = $byClass($wpid, 'attar-page-slot');
    $run('breakdance/edit-post', ['post_id' => $wpid, 'operations' => [['op' => 'insert', 'payload' => ['element_type' => $element, 'parent_id' => $pslot]]]]);
    $out[$slug] = $wpid;
}

$out['warnings'] = $warnings;
echo wp_json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
