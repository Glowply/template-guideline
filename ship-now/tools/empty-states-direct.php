<?php
/**
 * One-off, 2026-11-20. Brings demos built before empty-states.php referenced
 * every block from the home page (its header says why) to the same end state,
 * in place. Run once per library subsite through WP-CLI (`eval`), with no
 * $demo: everything comes from the subsite (the `glowply_empty_states` ids,
 * the message block's own words, the theme prefix from the subsite's slug).
 *
 * - First row that shows the newest products: its `when_empty` moves from the
 *   fallback block to the message block. The fallback block stays, unused.
 * - Featured first row: the fallback block gets its own copy of the message
 *   card, its inner list loses its `when_empty`, and the :has() rules switch
 *   between the newest products and the card.
 *
 * Nothing is deleted. A done subsite gets 'direct' in `glowply_empty_states`
 * and is skipped next time.
 */

$out = ['blog' => get_current_blog_id()];
$run = function ($name, $input) use (&$out) {
    $r = wp_get_ability($name)->execute($input);
    if (is_wp_error($r)) {
        $out['error'] = [$name, $r->get_error_message(), $r->get_error_data()];
        echo wp_json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
    return $r;
};
$fail = function ($msg) use (&$out) {
    $out['error'] = $msg;
    echo wp_json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
};
$es = get_option('glowply_empty_states');
if (!is_array($es) || empty($es['empty']) || empty($es['featured_fallback'])) { $fail('No empty-states ids on this subsite.'); }
if (!empty($es['direct'])) {
    echo wp_json_encode(['blog' => get_current_blog_id(), 'skipped' => 'already direct', 'ids' => $es]);
    return;
}
$p = explode('-', trim((string) get_blog_details()->path, '/'))[0];
$emptyId = (int) $es['empty'];
$fallbackId = (int) $es['featured_fallback'];
$selectorId = function ($name) use ($run) {
    $sel = $run('breakdance/get-css-selectors', ['names' => [$name]]);
    return $sel['selectors'][0]['id'] ?? null;
};
// Every node of a post's tree in document order.
$nodes = function ($pid) use ($run) {
    $list = [];
    $walk = function ($n) use (&$walk, &$list) {
        $list[] = $n;
        foreach ($n['children'] ?? [] as $c) { $walk($c); }
    };
    $walk($run('breakdance/get-post-tree', ['post_id' => $pid])['root']);
    return $list;
};
$byType = function ($pid, $type) use ($nodes) {
    return array_values(array_filter($nodes($pid), function ($n) use ($type) { return ($n['data']['type'] ?? '') === $type; }));
};
$byClass = function ($pid, $name) use ($nodes, $selectorId) {
    $sid = $selectorId($name);
    foreach ($nodes($pid) as $n) {
        if ($sid && in_array($sid, $n['data']['properties']['meta']['classes'] ?? [], true)) { return $n; }
    }
    return null;
};
$owner = [[['ruleSlug' => 'user-role', 'operand' => 'is one of', 'value' => ['administrator', 'shop_manager']]]];
$visitor = [
    [['ruleSlug' => 'user-logged-in-status', 'operand' => 'is', 'value' => 'logged out']],
    [['ruleSlug' => 'user-role', 'operand' => 'is none of', 'value' => ['administrator', 'shop_manager']]],
];

// The home page's first product row must point at the fallback block, as the empty step left it.
$home = (int) get_option('page_on_front');
$first = $byType($home, 'EssentialElements\\Wooproductslist')[0] ?? null;
if (!$first) { $fail('No product row on home page ' . $home . '.'); }
$c = $first['data']['properties']['content']['content'] ?? [];
$show = $c['show_products'] ?? '';
$current = (int) ($c['advanced']['when_empty'] ?? 0);
if ($current !== $fallbackId) { $fail('First row points at ' . $current . ', not the fallback ' . $fallbackId . '.'); }
$out['prefix'] = $p;
$out['first_row'] = $show;

if ($show !== 'featured') {
    // Newest products already: the row only empties with no products at all.
    $run('breakdance/edit-post', ['post_id' => $home, 'operations' => [['op' => 'update', 'payload' => ['element_id' => $first['id'], 'properties' => [
        'content' => ['content' => ['advanced' => ['when_empty' => $emptyId]]],
    ]]]]]);
    $out['row_when_empty'] = [$fallbackId, $emptyId];
} else {
    $wrap = $byClass($fallbackId, $p . '-fb');
    $list = $byType($fallbackId, 'EssentialElements\\Wooproductslist')[0] ?? null;
    if (!$wrap || !$list) { $fail('Fallback block ' . $fallbackId . ' has no ' . $p . '-fb wrapper or product list.'); }

    // 1. The inner list loses its reference to the message block.
    $run('breakdance/edit-post', ['post_id' => $fallbackId, 'operations' => [['op' => 'update', 'payload' => ['element_id' => $list['id'], 'properties' => [
        'content' => ['content' => ['advanced' => ['when_empty' => null]]],
    ]]]]]);

    // 2. A copy of the message card, with the visitor words the message block holds.
    if (!$byClass($fallbackId, $p . '-es')) {
        $vis = $byClass($emptyId, $p . '-es-visitor');
        $words = [];
        foreach ($vis['children'] ?? [] as $n) { $words[] = (string) ($n['data']['properties']['content']['content']['text'] ?? ''); }
        if (count($words) !== 2 || $words[0] === '' || $words[1] === '') { $fail('Message block ' . $emptyId . ' has no visitor title and text.'); }
        $icon = '<svg class="' . $p . '-es-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 7h12l-1 13H7L6 7z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg>';
        $card = strtr(<<<HTML
<div class="{{p}}-es">
  <div class="{{p}}-es-icon">$icon</div>
  <div class="{{p}}-es-visitor">
    <h3 class="{{p}}-es-title">{$words[0]}</h3>
    <p class="{{p}}-es-text">{$words[1]}</p>
  </div>
  <div class="{{p}}-es-owner">
    <h3 class="{{p}}-es-title">منتجاتك هتظهر هنا</h3>
    <p class="{{p}}-es-text">ضيف أول منتج وهيظهر في الصف ده على طول.</p>
    <a class="{{p}}-es-btn" href="/wp-admin/post-new.php?post_type=product">أضف أول منتج</a>
    <p class="{{p}}-es-note">إنت بس اللي شايف الزرار ده.</p>
  </div>
</div>
HTML, ['{{p}}' => $p]);
        $r = $run('breakdance/html-to-page', ['post_id' => $fallbackId, 'html' => $card, 'parent_id' => (int) $wrap['id']]);
        if (!empty($r['warnings'])) { $out['warnings'] = $r['warnings']; }
        foreach ([[$p . '-es-visitor', $visitor], [$p . '-es-owner', $owner]] as [$name, $groups]) {
            $n = $byClass($fallbackId, $name);
            $run('breakdance/set-element-conditions', ['post_id' => $fallbackId, 'element_id' => (int) $n['id'], 'rule_groups' => $groups]);
        }
    }

    // 3. Products or the card, never both.
    $css = strtr(".{{p}}-fb:has(li.product) .{{p}}-es { display: none; }\n.{{p}}-fb:not(:has(li.product)) .{{p}}-es-hint { display: none; }\n.{{p}}-fb:not(:has(li.product)) .{{p}}-products { display: none; }", ['{{p}}' => $p]);
    $r = $run('breakdance/insert-stylesheet', ['stylesheet' => $css]);
    if (!empty($r['warnings'])) { $out['css_warnings'] = $r['warnings']; }
}

$es['direct'] = '2026-11-20';
update_option('glowply_empty_states', $es, false);
$out['ids'] = $es;
echo wp_json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
