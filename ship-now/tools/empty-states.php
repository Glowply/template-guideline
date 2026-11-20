<?php
/**
 * Empty states step, the same for every theme. Runs on a demo's library
 * subsite through WP-CLI (`eval`) after the layout step, or once on a demo
 * built before this step existed. `$demo` is set by build-demo.js:
 *
 *   text.empty_title, text.empty_state   what visitors read in an empty product row
 *   empty                                the theme's empty_states options (theme.json):
 *     prefix (no dash, e.g. "nesma"), radius, title_size, title_weight,
 *     first_row [base, tablet, phone]    products per row of the home page's first row
 *     bands.cats / bands.sale [base, phone]  those sections' top/bottom padding
 *
 * Wires the home page's first product row, sale row and category tiles:
 * - no products at all: a message for visitors, an add-product button for
 *   the owner;
 * - a featured first row with nothing featured: the newest products instead
 *   (the owner gets a hint about the «مميز» star). A first row that already
 *   shows the newest products only empties when there are no products, so
 *   it points straight at the message;
 * - sale row or category tiles empty: hidden for visitors (the whole band
 *   collapses), a short how-to card or ghost tiles for the owner.
 * "Owner" is the administrator / shop_manager role, through Breakdance's
 * display conditions. The blocks travel with the template on import.
 *
 * Every block here is referenced from the home page itself, never from
 * another block. A store imports Global Blocks newest first and remaps only
 * the ids of blocks it has already imported, so a block pointing at an older
 * block keeps the library's id and shows nothing on the store (found
 * 2026-11-20: the fallback's "no products" message vanished after import).
 * That's why the fallback block carries its own copy of the message.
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
if (get_option('glowply_empty_states')) {
    echo wp_json_encode(['skipped' => 'already done', 'ids' => get_option('glowply_empty_states')]);
    return;
}
$o = $demo['empty'];
$p = $o['prefix'];
$text = ['{{p}}' => $p, '{{radius}}' => $o['radius'], '{{title_size}}' => $o['title_size'], '{{title_weight}}' => (string) $o['title_weight']];
foreach (['empty_title', 'empty_state'] as $k) {
    $text['{{' . $k . '}}'] = esc_html($demo['text'][$k]);
}
$fill = function ($s) use ($text) { return strtr($s, $text); };
$px = function ($n) { return ['number' => $n, 'unit' => 'px', 'style' => $n . 'px']; };
$owner = [[['ruleSlug' => 'user-role', 'operand' => 'is one of', 'value' => ['administrator', 'shop_manager']]]];
$visitor = [
    [['ruleSlug' => 'user-logged-in-status', 'operand' => 'is', 'value' => 'logged out']],
    [['ruleSlug' => 'user-role', 'operand' => 'is none of', 'value' => ['administrator', 'shop_manager']]],
];
$selectorId = function ($name) use ($run) {
    $sel = $run('breakdance/get-css-selectors', ['names' => [$name]]);
    return $sel['selectors'][0]['id'] ?? null;
};
// Every node of a post's tree with its parent chain, in document order.
$nodes = function ($pid) use ($run) {
    $tree = $run('breakdance/get-post-tree', ['post_id' => $pid]);
    $list = [];
    $walk = function ($n, $chain) use (&$walk, &$list) {
        $list[] = ['node' => $n, 'chain' => $chain];
        foreach ($n['children'] ?? [] as $c) { $walk($c, array_merge($chain, [$n])); }
    };
    $walk($tree['root'], []);
    return $list;
};
$byClass = function ($pid, $name) use ($nodes, $selectorId) {
    $sid = $selectorId($name);
    foreach ($nodes($pid) as $x) {
        if ($sid && in_array($sid, $x['node']['data']['properties']['meta']['classes'] ?? [], true)) { return $x['node']['id']; }
    }
    return null;
};
$cond = function ($pid, $name, $groups) use ($byClass, $run) {
    $id = $byClass($pid, $name);
    $run('breakdance/set-element-conditions', ['post_id' => $pid, 'element_id' => (int) $id, 'rule_groups' => $groups]);
    return $id;
};
$warnings = [];
$html = function ($pid, $markup) use ($run, $fill, &$warnings) {
    $r = $run('breakdance/html-to-page', ['post_id' => $pid, 'html' => $fill($markup)]);
    if (!empty($r['warnings'])) { $warnings[] = [$pid, $r['warnings']]; }
};
$block = function ($title) use ($run) {
    return (int) $run('breakdance/create-reusable-global-block', ['title' => $title, 'preview' => ['width' => 900]])['post_id'];
};

// 1. What the home page has: its product rows (first row, sale row), the category loop, and their sections.
$home = (int) get_option('page_on_front');
$rows = []; $loop = null;
foreach ($nodes($home) as $x) {
    $type = $x['node']['data']['type'] ?? '';
    if ($type === 'EssentialElements\\Wooproductslist') { $rows[] = $x; }
    if ($type === 'EssentialElements\\TermLoopBuilder') { $loop = $x; }
}
if (count($rows) < 2 || !$loop) {
    echo wp_json_encode(['error' => 'Home page ' . $home . ' needs two product rows and a category loop.']);
    return;
}
// The Section a node sits in, and the Section's direct child that wraps it.
$band = function ($x) {
    foreach ($x['chain'] as $i => $n) {
        if (($n['data']['type'] ?? '') === 'EssentialElements\\Section') {
            return [$n, $x['chain'][$i + 1] ?? $x['node']];
        }
    }
    return [null, null];
};
$emptyId = (int) ($rows[0]['node']['data']['properties']['content']['content']['advanced']['when_empty'] ?? 0);

// 2. Band classes: the cats and sale sections lose their padding to a wrapper that can collapse.
$css = <<<'CSS'
.{{p}}-band { width: 100%; }
.{{p}}-band:has(.{{p}}-band-hide) { display: none; }
.{{p}}-band-hide { display: none; }
.{{p}}-cat-grid:has(.{{p}}-cats-empty) { display: block; }
CSS;
foreach ($o['bands'] as $name => [$base, $phone]) {
    $css .= "\n.{{p}}-band-$name { padding-top: {$base}px; padding-bottom: {$base}px; }\n@media (max-width: 767px) {\n.{{p}}-band-$name { padding-top: {$phone}px; padding-bottom: {$phone}px; }\n}";
}
$r = $run('breakdance/insert-stylesheet', ['stylesheet' => $fill($css)]);
if (!empty($r['warnings'])) { $warnings[] = ['stylesheet', $r['warnings']]; }

// 3. Blocks. The "no products at all" block reuses the layout's empty-state block, so stores keep one block for it.
$cardCss = <<<'HTML'
<style>
.{{p}}-es { display: flex; flex-direction: column; align-items: center; gap: 14px; width: 100%; padding: 40px 24px; border: 1.5px dashed rgba(0, 0, 0, 0.18); border-radius: {{radius}}; background: var(--bde-background-color); direction: rtl; text-align: center; }
.{{p}}-es-icon { display: flex; align-items: center; justify-content: center; width: 52px; height: 52px; border-radius: 50%; background: var(--bde-palette-accent); color: var(--bde-palette-button); }
.{{p}}-es-svg { width: 24px; height: 24px; }
.{{p}}-es-icon .{{p}}-es-svg svg { width: 100%; height: 100%; }
.{{p}}-es-visitor { display: flex; flex-direction: column; align-items: center; gap: 6px; }
.{{p}}-es-owner { display: flex; flex-direction: column; align-items: center; gap: 6px; }
.{{p}}-es-title { margin: 0; color: var(--bde-palette-text); font-size: {{title_size}}; line-height: 1.35; font-weight: {{title_weight}}; }
.{{p}}-es-text { margin: 0; max-width: 420px; color: var(--bde-palette-text); opacity: 0.75; font-size: 15px; line-height: 1.8; }
.{{p}}-es-btn { display: inline-flex; align-items: center; justify-content: center; margin-top: 8px; padding: 12px 24px; border-radius: {{radius}}; background: var(--bde-palette-button); color: #FFFFFF; font-size: 15px; font-weight: 600; text-decoration: none; }
.{{p}}-es-btn:hover { background: var(--bde-palette-footer); color: #FFFFFF; }
.{{p}}-es-note { margin: 4px 0 0; color: var(--bde-palette-button); font-size: 13px; }
.{{p}}-es-hint { margin: 0; padding: 10px 14px; border-radius: {{radius}}; background: var(--bde-palette-accent); color: var(--bde-palette-text); font-size: 14px; line-height: 1.7; direction: rtl; text-align: start; }
.{{p}}-owner-card { display: flex; flex-direction: column; align-items: flex-start; gap: 6px; width: 100%; padding: 20px 22px; border: 1.5px dashed rgba(0, 0, 0, 0.18); border-radius: {{radius}}; background: var(--bde-background-color); direction: rtl; text-align: start; }
.{{p}}-owner-link { color: var(--bde-palette-button); font-size: 15px; font-weight: 600; text-decoration: underline; text-underline-offset: 4px; }
@media (max-width: 767px) {
.{{p}}-es { padding: 32px 16px; }
}
</style>
HTML;
$icon = '<svg class="{{p}}-es-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 7h12l-1 13H7L6 7z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg>';

// 3a. No products at all.
if (!$emptyId) {
    $emptyId = $block(ucfirst($p) . ' — صف منتجات فاضي');
}
$ops = [];
foreach ($nodes($emptyId) as $x) {
    if (count($x['chain']) === 1) { $ops[] = ['op' => 'delete', 'payload' => ['element_id' => $x['node']['id']]]; }
}
if ($ops) { $run('breakdance/edit-post', ['post_id' => $emptyId, 'operations' => $ops]); }
$card = <<<HTML
<div class="{{p}}-es">
  <div class="{{p}}-es-icon">$icon</div>
  <div class="{{p}}-es-visitor">
    <h3 class="{{p}}-es-title">{{empty_title}}</h3>
    <p class="{{p}}-es-text">{{empty_state}}</p>
  </div>
  <div class="{{p}}-es-owner">
    <h3 class="{{p}}-es-title">منتجاتك هتظهر هنا</h3>
    <p class="{{p}}-es-text">ضيف أول منتج وهيظهر في الصف ده على طول.</p>
    <a class="{{p}}-es-btn" href="/wp-admin/post-new.php?post_type=product">أضف أول منتج</a>
    <p class="{{p}}-es-note">إنت بس اللي شايف الزرار ده.</p>
  </div>
</div>
HTML;
$html($emptyId, $card . "\n" . $cardCss);
$cond($emptyId, $p . '-es-visitor', $visitor);
$cond($emptyId, $p . '-es-owner', $owner);

// 3b. A featured first row with nothing featured: the newest products, with a hint for the owner.
//     With no products at all, the block's own copy of the card shows instead (see the header);
//     the :has() rules switch between the two, since the inner list has no empty block.
$featured = ($rows[0]['node']['data']['properties']['content']['content']['show_products'] ?? '') === 'featured';
$fallbackId = 0;
if ($featured) {
    $fallbackId = $block(ucfirst($p) . ' — بديل المنتجات المميزة');
    $html($fallbackId, <<<HTML
<div class="{{p}}-fb">
  <p class="{{p}}-es-hint">دي أحدث منتجاتك. علّم على المنتجات اللي عايزها هنا بنجمة «مميز» من صفحة المنتجات.</p>
  <div bd-woo="products" class="{{p}}-products"></div>
$card
</div>
<style>
.{{p}}-fb { display: flex; flex-direction: column; gap: 16px; width: 100%; }
.{{p}}-fb:has(li.product) .{{p}}-es { display: none; }
.{{p}}-fb:not(:has(li.product)) .{{p}}-es-hint { display: none; }
.{{p}}-fb:not(:has(li.product)) .{{p}}-products { display: none; }
</style>
HTML);
    $cond($fallbackId, $p . '-es-hint', $owner);
    $cond($fallbackId, $p . '-es-visitor', $visitor);
    $cond($fallbackId, $p . '-es-owner', $owner);
    $inner = null;
    foreach ($nodes($fallbackId) as $x) {
        if (($x['node']['data']['type'] ?? '') === 'EssentialElements\\Wooproductslist') { $inner = $x['node']['id']; }
    }
    [$b, $t, $ph] = $o['first_row'];
    $run('breakdance/edit-post', ['post_id' => $fallbackId, 'operations' => [['op' => 'update', 'payload' => ['element_id' => $inner, 'properties' => [
        'content' => ['content' => ['show_products' => 'all', 'product_count' => 4, 'order_by' => 'date']],
        'design' => ['layout' => ['products_per_row' => ['breakpoint_base' => $b, 'breakpoint_tablet_portrait' => $t, 'breakpoint_phone_landscape' => $ph]]],
    ]]]]]);
}

// 3c. Sale row empty: hidden for visitors, a how-to card for the owner.
$saleId = $block(ucfirst($p) . ' — صف العروض فاضي');
$html($saleId, <<<'HTML'
<div class="{{p}}-sale-empty">
  <div class="{{p}}-band-hide"></div>
  <div class="{{p}}-owner-card">
    <h3 class="{{p}}-es-title">صف العروض فاضي</h3>
    <p class="{{p}}-es-text">حط «سعر الخصم» على أي منتج وهيظهر هنا. الزوار مش شايفين الصف ده وهو فاضي.</p>
    <a class="{{p}}-owner-link" href="/wp-admin/edit.php?post_type=product">روح للمنتجات</a>
  </div>
</div>
<style>
.{{p}}-sale-empty { width: 100%; }
</style>
HTML);
$cond($saleId, $p . '-band-hide', $visitor);
$cond($saleId, $p . '-owner-card', $owner);

// 3d. No category with products: hidden for visitors, ghost tiles for the owner.
$catsId = $block(ucfirst($p) . ' — الأقسام فاضية');
$html($catsId, <<<'HTML'
<div class="{{p}}-cats-empty">
  <div class="{{p}}-band-hide"></div>
  <div class="{{p}}-ghosts">
    <div class="{{p}}-ghost-grid">
      <a class="{{p}}-ghost {{p}}-ghost-add" href="/wp-admin/edit-tags.php?taxonomy=product_cat&amp;post_type=product">+ أضف قسم</a>
      <div class="{{p}}-ghost"></div>
      <div class="{{p}}-ghost"></div>
    </div>
    <p class="{{p}}-es-text">الأقسام اللي فيها منتجات بتظهر هنا. الزوار مش شايفين الجزء ده وهو فاضي.</p>
  </div>
</div>
<style>
.{{p}}-cats-empty { width: 100%; }
.{{p}}-ghosts { display: flex; flex-direction: column; gap: 12px; width: 100%; direction: rtl; text-align: start; }
.{{p}}-ghost-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
.{{p}}-ghost { display: flex; align-items: center; justify-content: center; aspect-ratio: 4 / 5; max-height: 160px; border: 1.5px dashed rgba(0, 0, 0, 0.18); border-radius: {{radius}}; background: var(--bde-palette-surface); }
.{{p}}-ghost-add { color: var(--bde-palette-button); font-size: 15px; font-weight: 600; text-decoration: none; }
@media (max-width: 767px) {
.{{p}}-ghost-grid { gap: 8px; }
.{{p}}-ghost-add { font-size: 13px; }
}
</style>
HTML);
$cond($catsId, $p . '-band-hide', $visitor);
$cond($catsId, $p . '-ghosts', $owner);

// 4. Wire the home page: when_empty on both rows and the loop, band classes, sections without padding.
$bandId = $selectorId($p . '-band');
$ops = [];
foreach ([['cats', $loop], ['sale', $rows[1]]] as [$name, $x]) {
    [$section, $wrap] = $band($x);
    $classes = $wrap['data']['properties']['meta']['classes'] ?? [];
    $classes = array_values(array_unique(array_merge($classes, [$bandId, $selectorId($p . '-band-' . $name)])));
    $ops[] = ['op' => 'update', 'payload' => ['element_id' => $wrap['id'], 'properties' => ['meta' => ['classes' => $classes]]]];
    $ops[] = ['op' => 'update', 'payload' => ['element_id' => $section['id'], 'properties' => ['design' => ['spacing' => ['padding' => [
        'breakpoint_base' => ['top' => $px(0), 'bottom' => $px(0)],
        'breakpoint_phone_landscape' => ['top' => $px(0), 'bottom' => $px(0)],
    ]]]]]];
}
$ops[] = ['op' => 'update', 'payload' => ['element_id' => $rows[0]['node']['id'], 'properties' => ['content' => ['content' => ['advanced' => ['when_empty' => $featured ? $fallbackId : $emptyId]]]]]];
$ops[] = ['op' => 'update', 'payload' => ['element_id' => $rows[1]['node']['id'], 'properties' => ['content' => ['content' => ['advanced' => ['when_empty' => $saleId]]]]]];
$ops[] = ['op' => 'update', 'payload' => ['element_id' => $loop['node']['id'], 'properties' => ['content' => ['repeated_block' => ['advanced' => ['when_empty' => $catsId]]]]]];
$run('breakdance/edit-post', ['post_id' => $home, 'operations' => $ops]);

$out['blocks'] = ['empty' => $emptyId, 'featured_fallback' => $fallbackId ?: null, 'sale' => $saleId, 'cats' => $catsId, 'direct' => 1];
update_option('glowply_empty_states', $out['blocks'], false);
$out['warnings'] = $warnings;
echo wp_json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
