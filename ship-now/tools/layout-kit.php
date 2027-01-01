<?php
/**
 * Layout kit: everything the themes marked `"kit": true` in theme.json have in
 * common. build-demo.js runs it straight after the theme's own layout.php, which
 * only fills one array, `$kit`:
 *
 *   prefix        class prefix, same as empty_states.prefix (e.g. "khotwa")
 *   title         English theme name, for the template titles in the builder
 *   width         content width in px            radius      corner radius in px
 *   background    page colour (optional, white by default)
 *   card_ratio    product photo in every grid    gallery_ratio  product page photo
 *   card_align    'start' or 'center'            card_button 'fill' or 'outline'
 *   center_rows   true: a home row with few products stands in the middle (follows card_align when left out)
 *   heading       [desktop px, phone px, weight] of the section headings
 *   shop_columns  [desktop, tablet, phone] of the shop and related products
 *   header        'row' (logo, links, search, cart) or 'center' (links, logo, search, cart)
 *   titlebar      'band' (Surface panel) or 'plain' heading on shop, cart and account
 *   home          the root Sections in order: [background, top, bottom, phone top, phone bottom, full width?, html]
 *                 html is the theme's own markup, or a shared one: '@strip', '@featured', '@sale', '@trust'
 *   photos        the photo roles of the home page's <img>s, in document order (the first loads eagerly)
 *   rows          one per product row, in order: [featured|sale|all, count, [desktop, tablet, phone]]
 *   footer        the footer's inner markup (optional)
 *   css           the theme's own CSS on top of the shared classes (optional)
 *
 * In all of them {{p}} is the prefix, {{r}} the radius ("12px"), {{w}} the width, {{card}} the product
 * card selector, {{hw}} the heading weight, {{T}} {{B}} {{F}} {{A}} {{S}} {{P}} the text, button,
 * footer, accent, surface and page colours, {{phone}} {{tablet}} the media queries, {{key}} a text of the demo.
 *
 * Builds: the empty-state block, the home page, header, footer, product and shop
 * templates, and the cart, checkout and account pages as builder pages. Run again on a
 * finished demo, it only refreshes the styles, the page's own photos and the product rows' settings.
 *
 * Shared classes a theme can use: -block, -head, -h2, -more, -btn, -btn-light,
 * -products. Category tiles are the theme's own: a loop with class -cat-grid (needed
 * by the empty-states step) holding a link -cat with a -cat-img and the name. The
 * tiles are the grid's direct children. A category without a photo has its image
 * hidden; style that tile with `.{{p}}-cat{{nophoto}}`.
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
if (empty($build['photos'])) {
    echo wp_json_encode(['error' => 'Run the data step first: no photos saved.']);
    return;
}
// On a subsite that already has its layout, only the styles, the page's own photos and the product rows'
// settings are refreshed: a second full run would add a second home page, header and templates.
$restyle = (bool) get_posts(['post_type' => 'breakdance_header', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids']);
$k = $kit + ['background' => '', 'card_align' => 'start', 'card_button' => 'outline', 'heading' => [32, 24, 700], 'shop_columns' => [4, 3, 2],
    'header' => 'row', 'titlebar' => 'plain', 'footer' => '', 'css' => ''];
$p = $k['prefix'];
$vars = [
    '{{p}}' => $p,
    '{{r}}' => $k['radius'] . 'px',
    '{{w}}' => $k['width'] . 'px',
    '{{card}}' => ".$p-products.breakdance-woocommerce ul.products li.product",
    '{{grid}}' => ".$p-products.breakdance-woocommerce",
    '{{field}}' => ".$p-search .bde-search-form-v2__form .bde-search-form-v2__",
    '{{default-logo}}' => ".$p-logo-slot:has(img[src*=\"assets/default-logo\"])",
    '{{hw}}' => (string) $k['heading'][2],
    '{{nophoto}}' => ':not(:has(img[src]:not([src=""]):not([src*="placeholder"]):not([src^="data:image/svg"])))',
    '{{img}}' => 'https://glowplylibrary.com/wp-includes/images/media/default.svg',
    '{{T}}' => 'var(--bde-palette-text)', '{{B}}' => 'var(--bde-palette-button)', '{{F}}' => 'var(--bde-palette-footer)',
    '{{A}}' => 'var(--bde-palette-accent)', '{{S}}' => 'var(--bde-palette-surface)', '{{P}}' => 'var(--bde-background-color)',
    '{{phone}}' => '@media (max-width: 767px)', '{{tablet}}' => '@media (max-width: 1023px)',
];
foreach ($demo['text'] as $key => $v) { $vars['{{' . $key . '}}'] = esc_html($v); }
$fill = function ($s) use ($vars) { return strtr($s, $vars); };
// Breakdance keeps one rule per selector and breakpoint: a second one replaces the first instead of adding
// to it. So every stylesheet goes through $whole, which sends repeated rules merged, in full. The theme's
// own `css` wins over the kit, wherever the kit sets the same class.
$rules = function ($css) {
    $block = '~([^{}]++)(\{(?:[^{}]++|(?2))*+\})~';
    $list = [];
    preg_match_all($block, preg_replace('~/\*.*?\*/~s', '', $css), $m, PREG_SET_ORDER);
    foreach ($m as [, $head, $body]) {
        $head = trim(preg_replace('~\s+~', ' ', $head));
        $body = substr($body, 1, -1);
        if (strpos($head, '@media') === 0) {
            preg_match_all($block, $body, $in, PREG_SET_ORDER);
            foreach ($in as [, $sel, $b]) { $list[] = [$head, trim(preg_replace('~\s+~', ' ', $sel)), substr($b, 1, -1)]; }
        } else {
            $list[] = ['', $head, $body];
        }
    }
    return $list;
};
$decls = function ($body) {
    preg_match_all('~(?:[^;"\'()]++|"[^"]*"|\'[^\']*\'|(\((?:[^()]++|(?1))*+\)))+~', $body, $m);
    $list = [];
    foreach ($m[0] as $d) {
        if (strpos($d, ':')) { $list[] = [strtolower(trim(strstr($d, ':', true))), trim($d), (bool) stripos($d, '!important')]; }
    }
    return $list;
};
$join = function ($old, $new) {
    $first = $last = [];
    foreach ($old as [$name, , $imp]) { $first[$name] = $imp; }
    foreach ($new as [$name, , $imp]) { $last[$name] = $imp; }
    $wins = function ($name) use ($first, $last) { return !isset($first[$name]) || $last[$name] || !$first[$name]; };
    return array_merge(
        array_values(array_filter($old, function ($d) use ($last, $wins) { return !isset($last[$d[0]]) || !$wins($d[0]); })),
        array_values(array_filter($new, function ($d) use ($wins) { return $wins($d[0]); }))
    );
};
$over = [];
foreach ($rules($fill($k['css'])) as [$at, $sel, $body]) { $over["$at|$sel"] = $join($over["$at|$sel"] ?? [], $decls($body)); }
$known = [];
$whole = function ($css) use ($rules, $decls, $join, $over, &$known) {
    $send = [];
    foreach ($rules($css) as [$at, $sel, $body]) {
        $key = "$at|$sel";
        if (($sel[0] ?? '') === '@') { $send[$key] = [$at, $sel, $body]; continue; }
        $known[$key] = $join($known[$key] ?? [], $decls($body));
        $send[$key] = [$at, $sel, ' ' . implode('; ', array_column($join($known[$key], $over[$key] ?? []), 1)) . '; '];
    }
    $text = $open = '';
    foreach ($send as [$at, $sel, $body]) {
        if ($at !== $open) { $text .= ($open ? "}\n" : '') . ($at ? "$at {\n" : ''); $open = $at; }
        $text .= "$sel {{$body}}\n";
    }
    return $text . ($open ? "}\n" : '');
};
$px = function ($n) { return ['number' => $n, 'unit' => 'px', 'style' => $n . 'px']; };
$find = function ($node, $type, &$acc) use (&$find) {
    if (($node['data']['type'] ?? '') === $type) { $acc[] = $node['id']; }
    foreach ($node['children'] ?? [] as $c) { $find($c, $type, $acc); }
};
$all = function ($pid, $type) use ($run, $find) {
    $acc = [];
    $find($run('breakdance/get-post-tree', ['post_id' => $pid])['root'], 'EssentialElements\\' . $type, $acc);
    return $acc;
};
$byClass = function ($pid, $class) use ($run) {
    $sid = $run('breakdance/get-css-selectors', ['names' => [$class]])['selectors'][0]['id'] ?? null;
    $walk = function ($n) use (&$walk, $sid) {
        if ($sid && in_array($sid, $n['data']['properties']['meta']['classes'] ?? [], true)) { return $n['id']; }
        foreach ($n['children'] ?? [] as $c) { $f = $walk($c); if ($f) { return $f; } }
        return null;
    };
    return $walk($run('breakdance/get-post-tree', ['post_id' => $pid])['root']);
};
$edit = function ($pid, $ops) use ($run) { return $run('breakdance/edit-post', ['post_id' => $pid, 'operations' => $ops]); };
$set = function ($id, $props) { return ['op' => 'update', 'payload' => ['element_id' => $id, 'properties' => $props]]; };
$warnings = [];
$html = function ($pid, $markup, $parent = null) use ($run, $fill, $whole, &$warnings) {
    $markup = preg_replace_callback('~(<style>)(.*?)(</style>)~s', function ($m) use ($whole) { return $m[1] . "\n" . $whole($m[2]) . $m[3]; }, $fill($markup));
    $input = ['post_id' => $pid, 'html' => $markup];
    if ($parent) { $input['parent_id'] = $parent; }
    $r = $run('breakdance/html-to-page', $input);
    if (!empty($r['warnings'])) { $warnings[] = [$pid, $r['warnings']]; }
};
$template = function ($title, $input) use ($run, $k) {
    return (int) $run('breakdance/create-template', ['title' => $k['title'] . ' — ' . $title, 'rule_groups' => []] + $input)['post_id'];
};
// The store name, live from the site title (single quotes are what Breakdance's parser reads).
$token = "[breakdance_dynamic field='site_title']";
$siteTitle = ['content' => ['content' => ['text' => $token, 'text_dynamic_meta' => ['field' => 'site_title', 'shortcode' => $token, 'attributes' => []]]]];

// 1. Page colour, class prefix and the shared classes.
if ($k['background']) { $run('breakdance/set-global-settings', ['settings' => ['colors' => ['background' => $k['background']]]]); }
[$h, $hp, $hw] = $k['heading'];
[$c1, $c2, $c3] = $k['shop_columns'];
$start = $k['card_align'] === 'center' ? 'center' : 'flex-start';
$css = <<<'CSS'
.{{p}}-empty { margin: 0; padding: 24px; width: 100%; text-align: center; direction: rtl; color: {{T}}; opacity: 0.7; font-size: 15px; }
.{{p}}-strip { width: 100%; direction: rtl; text-align: center; }
.{{p}}-strip-text { margin: 0; color: {{T}}; font-size: 14px; line-height: 1.6; font-weight: 500; }
.{{p}}-block { display: flex; flex-direction: column; gap: 28px; width: 100%; direction: rtl; text-align: start; }
.{{p}}-head { display: flex; justify-content: space-between; align-items: baseline; gap: 20px; }
.{{p}}-h2 { margin: 0; color: {{T}}; font-size: #Hpx; line-height: 1.4; font-weight: #W; text-wrap: balance; }
.{{p}}-more { flex-shrink: 0; color: {{T}}; font-size: 15px; font-weight: 600; line-height: 1.6; text-decoration: underline; text-decoration-thickness: 1.5px; text-underline-offset: 6px; white-space: nowrap; }
.{{p}}-more:hover { color: {{B}}; }
.{{p}}-btn { display: inline-flex; align-items: center; justify-content: center; padding: 14px 32px; border: 1px solid {{B}}; border-radius: {{r}}; background: {{B}}; color: #FFFFFF; font-size: 16px; font-weight: 700; line-height: 1.5; text-decoration: none; transition: background 0.2s, color 0.2s; }
.{{p}}-btn:hover { border-color: {{F}}; background: {{F}}; color: #FFFFFF; }
.{{p}}-btn-light { display: inline-flex; align-items: center; justify-content: center; padding: 14px 32px; border: 1px solid #FFFFFF; border-radius: {{r}}; background: #FFFFFF; color: {{T}}; font-size: 16px; font-weight: 700; line-height: 1.5; text-decoration: none; transition: background 0.2s, color 0.2s; }
.{{p}}-btn-light:hover { background: transparent; color: #FFFFFF; }
.{{p}}-cat-img[src=""] { opacity: 0; }
.{{p}}-cat-img[src*="placeholder"] { opacity: 0; }
.{{p}}-cat-img[src^="data:image/svg"] { opacity: 0; }
.{{p}}-trust { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 32px; width: 100%; direction: rtl; text-align: start; }
.{{p}}-trust-item { display: grid; grid-template-columns: auto minmax(0, 1fr); column-gap: 14px; row-gap: 2px; align-items: start; align-content: start; }
.{{p}}-trust-icon { grid-row: span 2; width: 26px; height: 26px; margin-top: 2px; color: {{B}}; }
.{{p}}-trust-icon .bde-f-svg-icon2 { width: 100%; height: 100%; }
.{{p}}-trust-title { margin: 0; color: {{T}}; font-size: 17px; line-height: 1.6; font-weight: 700; }
.{{p}}-trust-text { margin: 0; color: {{T}}; opacity: 0.78; font-size: 15px; line-height: 1.75; }
.{{p}}-products { width: 100%; }
{{grid}} { --bde-woo-products-list-gap: 32px 20px; --bde-button-border-radius: {{r}}; }
{{card}} { position: relative; }
{{card}} .bde-woo-product-image { position: relative; border-radius: {{r}}; overflow: hidden; background: {{S}}; box-shadow: inset 0 0 0 1px rgba(0, 0, 0, 0.1); }
{{card}} .bde-woo-product-image img { display: block; width: 100%; aspect-ratio: #CARD; object-fit: cover; transition: transform 0.4s ease; }
{{card}}:hover .bde-woo-product-image img { transform: scale(1.03); }
{{card}} .bde-woo-product-image img[src*="placeholder"] { opacity: 0; }
{{card}} .onsale { top: 10px; right: 10px; left: auto; z-index: 2; margin: 0; padding: 3px 12px; min-height: 0; min-width: 0; border-radius: {{r}}; background: {{A}}; color: {{T}}; font-size: 13px; font-weight: 700; line-height: 1.6; }
{{card}} .woocommerce-loop-product__title { margin: 14px 0 4px; color: {{T}}; font-size: 16px; line-height: 1.6; font-weight: 500; text-align: #ALIGN; }
{{card}} .price { margin-bottom: 0; display: flex; flex-wrap: wrap; align-items: baseline; justify-content: #START; gap: 2px 8px; color: {{T}}; font-size: 17px; line-height: 1.5; font-weight: 700; }
{{card}} .price del { opacity: 0.6; font-size: 14px; font-weight: 400; }
{{card}} .price ins { margin: 0; text-decoration: none; }
{{card}} .price bdi { font-size: 1em; font-weight: inherit; line-height: inherit; }
{{card}} .bde-woo-product-footer { margin-top: auto; padding-top: 14px; }
{{card}} .button { width: 100%; justify-content: center; padding: 11px 12px; border: 1px solid {{B}}; border-radius: {{r}}; background: #FILL; color: #LABEL; font-size: 15px; font-weight: 700; }
{{card}} .button:hover { border-color: {{F}}; background: {{F}}; color: #FFFFFF; }
.{{p}}-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: #1; }
.{{p}}-titlebar { display: flex; flex-direction: column; gap: 6px; width: 100%; }
.{{p}}-titlebar-title { margin: 0; color: {{T}}; font-size: 40px; line-height: 1.4; font-weight: #W; overflow-wrap: anywhere; }
.{{p}}-crumbs { color: {{T}}; font-size: 14px; }
.{{p}}-page { display: flex; flex-direction: column; gap: 28px; width: 100%; max-width: {{w}}; min-height: 58vh; margin-inline: auto; padding: 28px 20px 72px; direction: rtl; text-align: start; }
.{{p}}-page-slot { width: 100%; --bde-button-border-radius: {{r}}; }
.{{p}}-page-slot .button { border-radius: {{r}}; }
.{{p}}-page-slot .return-to-shop { margin-top: 20px; text-align: right; }
.{{p}}-page-slot .breakdance-woocommerce .cart-empty { padding: 20px 52px 20px 20px; text-align: right; }
.{{p}}-page-slot .breakdance-woocommerce .cart-empty::before { left: auto; right: 20px; }
.{{p}}-page-slot .shop_table th { overflow-wrap: normal; word-break: normal; }
.{{p}}-page-slot .shop_table .woocommerce-Price-amount { white-space: nowrap; }
.{{p}}-page-slot .product-thumbnail img { border-radius: {{r}}; background: {{S}}; }
.{{p}}-page-slot img[src*="placeholder"] { opacity: 0; }
{{tablet}} {
.{{p}}-trust { gap: 20px; }
.{{p}}-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: #2; }
}
{{phone}} {
.{{p}}-block { gap: 18px; }
.{{p}}-h2 { font-size: #PHpx; }
.{{p}}-more { font-size: 14px; }
.{{p}}-btn { padding: 12px 26px; font-size: 15px; }
.{{p}}-btn-light { padding: 12px 26px; font-size: 15px; }
.{{p}}-trust { grid-template-columns: minmax(0, 1fr); gap: 18px; }
{{grid}} { --bde-woo-products-list-gap: 24px 12px; }
{{card}} .onsale { top: 8px; right: 8px; padding: 2px 10px; font-size: 12px; }
{{card}} .woocommerce-loop-product__title { margin: 10px 0 2px; font-size: 14px; }
{{card}} .price { font-size: 15px; }
{{card}} .price del { font-size: 13px; }
{{card}} .button { padding: 10px 8px; font-size: 14px; }
.{{p}}-shop-grid.breakdance-woocommerce { --bde-woo-products-list-products-per-row: #3; }
.{{p}}-titlebar-title { font-size: 28px; }
.{{p}}-page { gap: 18px; padding: 18px 20px 48px; }
}
CSS;
$css = strtr($css, ['#H' => $h, '#PH' => $hp, '#W' => $hw, '#CARD' => $k['card_ratio'], '#ALIGN' => $k['card_align'], '#START' => $start,
    '#1' => $c1, '#2' => $c2, '#3' => $c3, '#FILL' => $k['card_button'] === 'fill' ? '{{B}}' : 'transparent', '#LABEL' => $k['card_button'] === 'fill' ? '#FFFFFF' : '{{T}}']);
// Under centred headings a row with fewer products than columns stands in the middle, cards at their usual size.
// (On tablets three products keep the row's own columns: some rows have only two there.)
if ($k['center_rows'] ?? $k['card_align'] === 'center') {
    $css .= strtr(<<<'CSS'

#ROW:not(:has(li.product:nth-child(2))) { grid-template-columns: minmax(0, 1fr); max-width: calc(100% / var(--bde-woo-products-list-products-per-row)); margin-inline: auto; }
#ROW:has(li.product:nth-child(2)):not(:has(li.product:nth-child(3))) { grid-template-columns: repeat(2, minmax(0, 1fr)); max-width: calc(200% / var(--bde-woo-products-list-products-per-row)); margin-inline: auto; }
#ROW:has(li.product:nth-child(3)):not(:has(li.product:nth-child(4))) { grid-template-columns: repeat(3, minmax(0, 1fr)); max-width: calc(300% / var(--bde-woo-products-list-products-per-row)); margin-inline: auto; }
{{tablet}} {
#ROW:has(li.product:nth-child(3)):not(:has(li.product:nth-child(4))) { grid-template-columns: repeat(var(--bde-woo-products-list-products-per-row), minmax(0, 1fr)); max-width: 100%; }
}
{{phone}} {
#ROW li.product:only-child { grid-column: auto; width: 100%; }
#ROW li.product:last-child:nth-child(odd):not(:first-child) { grid-column: 1 / -1; justify-self: center; width: calc(50% - 6px); }
}
CSS, ['#ROW' => '.{{p}}-products.breakdance-woocommerce:not(.{{p}}-shop-grid) ul.products']);
}
if ($k['titlebar'] === 'band') {
    $css .= "\n.{{p}}-titlebar { padding: 32px; border-radius: {{r}}; background: {{S}}; }\n{{phone}} {\n.{{p}}-titlebar { padding: 20px 18px; }\n}";
}
$r = $run('breakdance/insert-stylesheet', ['css_prefix' => $p, 'stylesheet' => $whole($fill($css))]);
if (!empty($r['warnings'])) { $warnings[] = ['shared', $r['warnings']]; }
if ($k['css']) {
    $r = $run('breakdance/insert-stylesheet', ['stylesheet' => $whole($fill($k['css']))]);
    if (!empty($r['warnings'])) { $warnings[] = ['theme css', $r['warnings']]; }
}
// The header, footer and product page. While no logo is uploaded (the SiteLogo shows its bundled default),
// the whole store name shows as text instead, on two lines when it's long. On phones: name and cart, then
// links beside the search.
$center = $k['header'] !== 'center' ? '' : <<<'CSS'
.{{p}}-header-row { display: grid; grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr); }
.{{p}}-nav { order: 1; }
.{{p}}-logo-slot { order: 2; justify-content: center; text-align: center; }
.{{p}}-tools { order: 3; }
CSS;
$headerHtml = strtr(<<<'HTML'
<header class="{{p}}-header">
  <div class="{{p}}-header-row">
    <div class="{{p}}-logo-slot"></div>
    <nav class="{{p}}-nav">
      <a class="{{p}}-nav-link" href="/">الرئيسية</a>
      <a class="{{p}}-nav-link" href="/shop/">المتجر</a>
      <a class="{{p}}-nav-link" href="/my-account/">حسابي</a>
    </nav>
    <div class="{{p}}-tools">
      <div bd-woo="search" class="{{p}}-search"></div>
      <div bd-woo="mini-cart" class="{{p}}-cart"></div>
    </div>
  </div>
</header>
<style>
.{{p}}-header { width: 100%; background: {{P}}; border-bottom: 1px solid rgba(0, 0, 0, 0.08); direction: rtl; }
.{{p}}-header-row { display: flex; align-items: center; gap: 36px; width: 100%; max-width: {{w}}; min-height: 84px; margin-inline: auto; padding: 12px 20px; }
.{{p}}-logo-slot { display: flex; align-items: center; min-width: 0; max-width: 320px; }
.{{p}}-logo-slot .glogo-img { max-height: 56px; object-fit: contain; }
.{{p}}-logo-slot .glogo-fallback { display: block; color: {{T}}; font-size: 24px; line-height: 1.3; font-weight: {{hw}}; }
.{{p}}-logo-slot .glogo-name { max-width: 100% !important; font-size: 22px !important; line-height: 1.3 !important; text-wrap: balance; }
.{{p}}-brand-link { display: none; min-width: 0; text-decoration: none; }
{{default-logo}} .{{p}}-brand-link { display: block; }
{{default-logo}} .bde-glowply-site-logo { display: none; }
.{{p}}-brand-name { margin: 0; color: {{T}}; font-size: 26px; line-height: 1.25; font-weight: {{hw}}; overflow-wrap: anywhere; text-wrap: balance; unicode-bidi: plaintext; }
.{{p}}-nav { display: flex; align-items: center; gap: 26px; }
.{{p}}-nav-link { color: {{T}}; font-size: 16px; font-weight: 500; line-height: 1.5; text-decoration: none; white-space: nowrap; }
.{{p}}-nav-link:hover { color: {{B}}; }
.{{p}}-tools { display: flex; align-items: center; justify-content: flex-end; gap: 20px; min-width: 0; margin-inline-start: auto; }
.{{p}}-search { width: 260px; min-width: 0; }
{{field}}field { height: 44px; padding-block: 0; padding-inline: 14px 46px; border: 1px solid rgba(0, 0, 0, 0.14); border-radius: {{r}}; background: transparent; color: {{T}}; font-size: 15px; }
{{field}}field:focus { border-color: {{T}}; }
{{field}}button { top: 4px; bottom: 4px; left: 4px; right: auto; padding: 0 10px; border-radius: {{r}}; background: transparent; color: {{T}}; font-size: 16px; }
{{field}}button:hover { background: {{B}}; color: #FFFFFF; }
.{{p}}-cart { flex-shrink: 0; }
.{{p}}-cart img[src*="placeholder"] { opacity: 0; }
.{{p}}-cart .bde-mini-cart-toggle { gap: 8px; padding-left: 0; padding-right: 0; }
.{{p}}-cart .bde-mini-cart-toggle__counter { margin: 0; }
#CENTER
{{tablet}} {
.{{p}}-header-row { gap: 20px; }
.{{p}}-nav { gap: 18px; }
.{{p}}-search { width: 180px; }
.{{p}}-logo-slot { max-width: 220px; }
}
{{phone}} {
.{{p}}-header-row { display: grid; grid-template-columns: auto minmax(0, 1fr) auto; gap: 10px 16px; min-height: 0; padding: 12px 20px; }
.{{p}}-logo-slot { grid-column: 1 / 3; grid-row: 1; max-width: 100%; justify-self: start; text-align: start; }
.{{p}}-logo-slot .glogo-img { max-height: 44px; }
.{{p}}-brand-name { font-size: 20px; }
.{{p}}-logo-slot .glogo-name { font-size: 18px !important; }
.{{p}}-tools { display: contents; }
.{{p}}-cart { grid-column: 3; grid-row: 1; justify-self: end; }
.{{p}}-cart .bde-mini-cart-toggle__subtotal { display: none; }
.{{p}}-nav { grid-column: 1; grid-row: 2; gap: 16px; }
.{{p}}-nav-link { padding-block: 10px; font-size: 15px; }
.{{p}}-search { grid-column: 2 / 4; grid-row: 2; width: 100%; }
}
</style>
HTML, ['#CENTER' => $center]);
$footerHtml = ($k['footer'] ?: <<<'HTML'
<footer class="{{p}}-footer">
  <div class="{{p}}-footer-inner">
    <div class="{{p}}-footer-brand"><h2 class="{{p}}-footer-name">اسم المتجر</h2><p class="{{p}}-footer-text">{{footer_line}}</p></div>
    <nav class="{{p}}-footer-links">
      <a class="{{p}}-footer-link" href="/shop/">المتجر</a>
      <a class="{{p}}-footer-link" href="/cart/">السلة</a>
      <a class="{{p}}-footer-link" href="/checkout/">إتمام الطلب</a>
      <a class="{{p}}-footer-link" href="/my-account/">حسابي</a>
    </nav>
  </div>
</footer>
HTML) . <<<'HTML'
<style>
.{{p}}-footer { width: 100%; background: {{F}}; direction: rtl; }
.{{p}}-footer-inner { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-end; gap: 32px 56px; width: 100%; max-width: {{w}}; margin-inline: auto; padding: 56px 20px; text-align: start; }
.{{p}}-footer-brand { display: flex; flex-direction: column; gap: 10px; min-width: 0; max-width: 520px; }
.{{p}}-footer-name { margin: 0; color: #FFFFFF; font-size: 30px; line-height: 1.35; font-weight: {{hw}}; overflow-wrap: anywhere; unicode-bidi: plaintext; text-align: right; }
.{{p}}-footer-text { margin: 0; color: #FFFFFF; opacity: 0.8; font-size: 16px; line-height: 1.8; }
.{{p}}-footer-links { display: flex; flex-wrap: wrap; gap: 10px 28px; }
.{{p}}-footer-link { padding-block: 6px; color: #FFFFFF; opacity: 0.9; font-size: 15px; line-height: 1.6; text-decoration: none; }
.{{p}}-footer-link:hover { color: #FFFFFF; opacity: 1; text-decoration: underline; text-underline-offset: 5px; }
{{phone}} {
.{{p}}-footer-inner { flex-direction: column; align-items: flex-start; gap: 22px; padding: 40px 20px; }
.{{p}}-footer-name { font-size: 24px; }
.{{p}}-footer-links { gap: 4px 22px; }
}
</style>
HTML;
$productHtml = strtr(<<<'HTML'
<div class="{{p}}-page">
  <div bd-woo="breadcrumbs" class="{{p}}-crumbs"></div>
  <div bd-woo="product" class="{{p}}-pdp">
    <div class="{{p}}-pdp-media">
      <div bd-woo="gallery" class="{{p}}-gallery"></div>
      <div bd-woo="gallery-thumbs" class="{{p}}-thumbs"></div>
    </div>
    <div class="{{p}}-pdp-info">
      <h1 bd-woo="title" class="{{p}}-pdp-title"></h1>
      <div bd-woo="price" class="{{p}}-pdp-price"></div>
      <div bd-woo="excerpt" class="{{p}}-pdp-excerpt"></div>
      <div bd-woo="add-to-cart" class="{{p}}-pdp-cart"></div>
      <div bd-woo="tabs" class="{{p}}-pdp-tabs"></div>
    </div>
  </div>
  <div class="{{p}}-related-head"><h2 class="{{p}}-h2">{{related_title}}</h2></div>
  <div bd-woo="related-products" class="{{p}}-products {{p}}-shop-grid {{p}}-related"></div>
</div>
<style>
.{{p}}-pdp { width: 100%; }
.{{p}}-pdp > .product { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 56px; align-items: start; }
.{{p}}-pdp-media { display: flex; flex-direction: column; gap: 12px; min-width: 0; }
.{{p}}-gallery { aspect-ratio: #GALLERY; max-height: min(84vh, 720px); border-radius: {{r}}; overflow: hidden; background: {{S}}; }
.{{p}}-gallery img[src*="placeholder"] { opacity: 0; }
.{{p}}-thumbs .swiper-slide { position: relative; width: 100%; aspect-ratio: 1 / 1; border: 2px solid transparent; border-radius: {{r}}; overflow: hidden; opacity: 0.6; transition: opacity 0.2s; }
.{{p}}-thumbs .bde-swiper__slide { position: absolute; inset: 0; display: block; }
.{{p}}-thumbs .bde-swiper__image { width: 100%; height: 100%; object-fit: cover; }
.{{p}}-thumbs .swiper-slide-thumb-active { border-color: {{T}}; opacity: 1; }
.{{p}}-pdp-info { display: flex; flex-direction: column; gap: 18px; min-width: 0; padding-top: 8px; }
.{{p}}-pdp-title { margin: 0; color: {{T}}; font-size: 36px; line-height: 1.4; font-weight: #W; }
.{{p}}-pdp-price { color: {{T}}; font-size: 24px; font-weight: 700; }
.{{p}}-pdp-price .price { display: inline-flex; flex-wrap: wrap; align-items: baseline; gap: 4px 10px; }
.{{p}}-pdp-price .price del { opacity: 0.6; font-size: 17px; font-weight: 400; }
.{{p}}-pdp .{{p}}-pdp-info .{{p}}-pdp-price .price ins { margin: 0; text-decoration: none; }
.{{p}}-pdp-info .{{p}}-pdp-title { text-align: start; }
.{{p}}-pdp-excerpt { color: {{T}}; font-size: 16px; line-height: 1.8; }
.{{p}}-pdp-cart { width: 100%; --bde-button-border-radius: {{r}}; }
.{{p}}-pdp-cart .button { border-radius: {{r}}; padding: 14px 36px; font-weight: 700; }
.{{p}}-pdp-cart .qty { border-radius: {{r}}; }
.{{p}}-pdp-cart form.cart:not(.variations_form) { display: flex; flex-wrap: wrap; align-items: stretch; gap: 12px; }
.{{p}}-pdp-cart .woocommerce-variation-add-to-cart { display: flex; flex-wrap: wrap; align-items: stretch; gap: 12px; }
.{{p}}-pdp-cart .single_add_to_cart_button { flex: 1 1 200px; max-width: 360px; justify-content: center; }
.{{p}}-pdp-tabs { width: 100%; }
.{{p}}-pdp-tabs .bde-accordion__button { text-align: start; }
.{{p}}-pdp-tabs .bde-accordion .bde-accordion__panel-content { text-align: start; }
.{{p}}-pdp .onsale { border-radius: {{r}}; background: {{A}}; color: {{T}}; font-weight: 700; }
.{{p}}-related-head { margin-top: 36px; }
.{{p}}-page:not(:has(li.product)) .{{p}}-related-head { display: none; }
.{{p}}-related section.related > h2 { display: none; }
{{tablet}} {
.{{p}}-pdp > .product { gap: 32px; }
.{{p}}-pdp-title { font-size: 30px; }
}
{{phone}} {
.{{p}}-pdp > .product { grid-template-columns: minmax(0, 1fr); gap: 20px; }
.{{p}}-pdp-info { gap: 14px; padding-top: 0; }
.{{p}}-pdp-title { font-size: 25px; }
.{{p}}-pdp-price { font-size: 20px; }
.{{p}}-related-head { margin-top: 20px; }
}
</style>
HTML, ['#GALLERY' => $k['gallery_ratio'], '#W' => $hw]);
$rowOps = function ($pid, $empty) use ($all, $set, $k) {
    $ops = [];
    foreach ($all($pid, 'Wooproductslist') as $i => $id) {
        [$show, $count, [$a, $b, $c]] = $k['rows'][$i];
        $ops[] = $set($id, [
            'content' => ['content' => ['show_products' => $show, 'product_count' => $count, 'order_by' => 'date'] + ($empty ? ['advanced' => ['when_empty' => $empty]] : [])],
            'design' => ['layout' => ['products_per_row' => ['breakpoint_base' => $a, 'breakpoint_tablet_portrait' => $b, 'breakpoint_phone_landscape' => $c]]],
        ]);
    }
    return $ops;
};
// The page's own photos, in the theme's order. The category tiles' image is in the loop's own block, not in this list.
$photoOps = function ($pid) use ($all, $set, $k, $build, &$warnings) {
    $ops = [];
    $images = $all($pid, 'FImage');
    if (count($images) !== count($k['photos'])) { $warnings[] = ['photos', count($images) . ' images on the page, ' . count($k['photos']) . ' roles in the theme']; }
    foreach (array_slice($images, 0, count($k['photos'])) as $i => $id) {
        $image = ['from' => 'media_library', 'media' => ['id' => $build['photos'][$k['photos'][$i]]], 'alt' => 'from_media_library'];
        if ($i === 0) { $image['lazy_load'] = false; }
        $ops[] = $set($id, ['content' => ['image' => $image]]);
    }
    return $ops;
};
if ($restyle) {
    $sheet = '';
    foreach (array_merge(array_column($k['home'], 6), [$headerHtml, $footerHtml, $productHtml]) as $markup) {
        if (preg_match_all('~<style>(.*?)</style>~s', $markup, $m)) { $sheet .= implode("\n", $m[1]); }
    }
    $r = $run('breakdance/insert-stylesheet', ['stylesheet' => $whole($fill($sheet))]);
    $home = (int) get_option('page_on_front');
    $edit($home, array_merge($photoOps($home), $rowOps($home, 0)));
    echo wp_json_encode(['restyled' => $home, 'warnings' => array_merge($warnings, $r['warnings'] ?? [])], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    return;
}

$blockId = (int) $run('breakdance/create-reusable-global-block', ['title' => $k['title'] . ' — صف منتجات فاضي', 'preview' => ['width' => 900]])['post_id'];
$html($blockId, '<p class="{{p}}-empty">{{empty_state}}</p>');
$out['empty_block'] = $blockId;

// 2. Home page: root Sections, their markup, then photos, product rows and the category loop.
$icon = function ($paths) { return '<div class="{{p}}-trust-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">' . $paths . '</svg></div>'; };
$trust = '';
foreach (['<path d="M6 7h12l-1 13H7L6 7z"/><path d="M9 7a3 3 0 0 1 6 0"/>', '<path d="M4 12a8 8 0 1 1 4 6.9L4 20l1.1-4A8 8 0 0 1 4 12z"/><path d="M9 11h6"/><path d="M9 14h4"/>', '<path d="M9 14 4 9l5-5"/><path d="M4 9h11a5 5 0 0 1 0 10h-3"/>'] as $i => $paths) {
    $n = $i + 1;
    $trust .= '<div class="{{p}}-trust-item">' . $icon($paths) . "<h3 class=\"{{p}}-trust-title\">{{trust_{$n}_title}}</h3><p class=\"{{p}}-trust-text\">{{trust_{$n}_text}}</p></div>";
}
$rowHtml = function ($key) { return '<div class="{{p}}-block"><div class="{{p}}-head"><h2 class="{{p}}-h2">{{' . $key . '}}</h2><a class="{{p}}-more" href="/shop/">{{see_all}}</a></div><div bd-woo="products" class="{{p}}-products"></div></div>'; };
$shared = [
    '@strip' => '<div class="{{p}}-strip"><p class="{{p}}-strip-text">{{strip}}</p></div>',
    '@featured' => $rowHtml('featured_title'),
    '@sale' => $rowHtml('sale_title'),
    '@trust' => '<div class="{{p}}-trust">' . $trust . '</div>',
];
$pid = (int) $run('breakdance/create-post', ['title' => 'الرئيسية', 'status' => 'publish', 'post_type' => 'page'])['post_id'];
$out['home'] = $pid;
$ops = [];
foreach ($k['home'] as [$bg, $top, $bottom, $ptop, $pbottom, $full]) {
    $base = ['top' => $px($top), 'bottom' => $px($bottom)];
    $phone = ['top' => $px($ptop), 'bottom' => $px($pbottom)];
    $size = ['width' => ['breakpoint_base' => 'custom'], 'container_width' => ['breakpoint_base' => $px($k['width'])]];
    if ($full) {
        $size = ['width' => ['breakpoint_base' => 'full']];
        $base += ['left' => $px(0), 'right' => $px(0)];
        $phone += ['left' => $px(0), 'right' => $px(0)];
    }
    $ops[] = ['op' => 'insert', 'payload' => ['element_type' => 'EssentialElements\\Section', 'properties' => ['design' => [
        'background' => ['color' => $fill($bg)], 'size' => $size,
        'spacing' => ['padding' => ['breakpoint_base' => $base, 'breakpoint_phone_landscape' => $phone]],
    ]]]];
}
$ids = array_column($edit($pid, $ops)['results'], 'element_id');
$out['sections'] = $ids;
foreach ($k['home'] as $i => $s) { $html($pid, $shared[$s[6]] ?? $s[6], $ids[$i]); }
$ops = array_merge($photoOps($pid), $rowOps($pid, $blockId));
// WooCommerce's default category («غير مصنف») is left out, whatever its id is on the store.
$terms = "return [\n    'taxonomy' => 'product_cat',\n    'hide_empty' => true,\n    'exclude' => [(int) get_option('default_product_cat')],\n    'number' => 6,\n    'orderby' => 'name',\n    'order' => 'ASC',\n];";
foreach ($all($pid, 'TermLoopBuilder') as $id) {
    $ops[] = $set($id, ['content' => ['query' => ['load_terms_by_query' => true, 'term_query' => $terms]]]);
}
$edit($pid, $ops);
$run('breakdance/set-home-page', ['post_id' => $pid]);

// 3. Header.
$hid = $template('الهيدر', ['post_type' => 'breakdance_header', 'template_type' => 'everywhere']);
$html($hid, $headerHtml);
$slot = $byClass($hid, $p . '-logo-slot');
$edit($hid, [
    ['op' => 'insert', 'payload' => ['element_type' => 'GlowplyElements\\SiteLogo', 'parent_id' => $slot]],
    $set($all($hid, 'SearchFormV2')[0], ['content' => ['content' => ['placeholder' => $demo['text']['search_placeholder']]]]),
]);
$html($hid, '<a class="{{p}}-brand-link" href="/"><h2 class="{{p}}-brand-name">اسم المتجر</h2></a>', $slot);
$edit($hid, [$set($byClass($hid, $p . '-brand-name'), $siteTitle)]);
$out['header'] = $hid;

// 4. Footer: the store name, one line, and links to pages every store has.
$fid = $template('الفوتر', ['post_type' => 'breakdance_footer', 'template_type' => 'everywhere']);
$html($fid, $footerHtml);
$edit($fid, [$set($byClass($fid, $p . '-footer-name'), $siteTitle)]);
$out['footer'] = $fid;

// 5. Single product.
$ppid = $template('صفحة المنتج', ['template_type' => 'product', 'priority' => 20]);
$html($ppid, $productHtml);
$out['product'] = $ppid;

// 6. Shop and every product archive.
$sid = $template('صفحة المتجر', ['template_type' => 'all-product-archives', 'priority' => 10]);
$html($sid, <<<'HTML'
<div class="{{p}}-page">
  <div class="{{p}}-titlebar">
    <div bd-woo="breadcrumbs" class="{{p}}-crumbs"></div>
    <h1 class="{{p}}-titlebar-title" bd-bind="archive_title" bd-params='{"disable_prefix":"true"}'></h1>
  </div>
  <div bd-woo="shop" class="{{p}}-products {{p}}-shop-grid"></div>
</div>
HTML);
$out['shop'] = $sid;

// 7. Cart, checkout and account as builder pages: the design library only exports those, and WooCommerce's
// block markup would travel with the page (stores use the classic checkout).
foreach (['cart' => ['السلة', 'Woopageshoppingcart'], 'checkout' => ['إتمام الطلب', 'Woopagecheckout'], 'my-account' => ['حسابي', 'Woopageaccount']] as $slug => [$title, $element]) {
    $wpid = (int) get_page_by_path($slug)->ID;
    if (get_post_meta($wpid, '_breakdance_data', true)) { $out[$slug] = [$wpid, 'already a builder page']; continue; }
    wp_update_post(['ID' => $wpid, 'post_content' => '']);
    $html($wpid, '<div class="{{p}}-page"><div class="{{p}}-titlebar"><h1 class="{{p}}-titlebar-title">' . $title . '</h1></div><div class="{{p}}-page-slot"></div></div>');
    $edit($wpid, [['op' => 'insert', 'payload' => ['element_type' => 'EssentialElements\\' . $element, 'parent_id' => $byClass($wpid, $p . '-page-slot')]]]);
    $out[$slug] = $wpid;
}

$out['warnings'] = $warnings;
echo wp_json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
