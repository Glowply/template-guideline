<?php
/**
 * Read by next-templates.js on glowply.com (wp eval-file -): the category tree with, per category, its
 * stores, templates, target and how many more it needs. Same numbers as Analytics > Store categories,
 * on the period that page opens with. Reads only.
 */
use Glowply\Analytics\{Categories, CategoriesPage, TemplateGap};

$period = (string) (new ReflectionClass(CategoriesPage::class))->getConstant('PERIOD_DEFAULT');
$tree   = Categories::tree();
$feed   = TemplateGap::feed(true);
$gap    = TemplateGap::gap($tree, Categories::counts($period)['nodes'], $feed['templates']);
$parent = array_column($tree['nodes'] ?? [], 'parent', 'key');
$root   = static function (string $key) use ($parent): string {
    for ($i = 0; $i < 9 && !empty($parent[$key]); $i++) {
        $key = $parent[$key];
    }
    return $key;
};

echo json_encode([
    'ok'        => $feed['ok'] && $period !== '' && !empty($tree['nodes']),
    'error'     => $feed['error'],
    'period'    => $period,
    'templates' => count($feed['templates']),
    'unmatched' => array_column($gap['unmatched'], 'url'),
    'add_total' => $gap['add_total'],
    'needs'     => array_map(static fn(array $r): array => [
        'key' => $r['key'], 'en' => $r['en'], 'ar' => $r['ar'], 'root' => $root($r['key']),
        'stores' => $r['stores'], 'have' => $r['templates'], 'target' => $r['target'], 'add' => $r['add'],
    ], $gap['suggestions']),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
