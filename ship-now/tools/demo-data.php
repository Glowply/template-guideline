<?php
/**
 * Demo data step, the same for every theme. Runs on the demo's library
 * subsite through WP-CLI (`eval`), with `$demo` already set by build-demo.js:
 *
 *   global_settings  the merged set-global-settings payload (palettes + theme fonts)
 *   photos           role => {pixabay + url | pexels + width | ai + prompt + url, alt, credit, crop}
 *                    crop (optional) [left, top, width, height], each 0-1 of the photo: keep only that
 *                    part, for a small object in a wide photo. `width` is the whole photo's, before the crop;
 *                    on an AI photo it is optional, for one that is over 500 KB (it is made smaller here)
 *                    (build-demo.js looks up a Pixabay photo's url; an AI photo's url is its fal.ai file)
 *   categories       [{slug, name, photo}]
 *   products         [{name, price, sale, category, photo, featured, description}]
 *
 * Applies the subsite settings, colours and fonts, imports the photos with
 * glowply/import-image, sets EGP, adds the categories and products, gives
 * WooCommerce's pages Arabic titles, and saves the photo ids in the
 * glowply_demo_build option for the theme's layout step. Prints JSON.
 */

$out = ['photos' => [], 'errors' => []];
$run = function ($name, $input) use (&$out) {
    $r = wp_get_ability($name)->execute($input);
    if (is_wp_error($r)) {
        $out['errors'][] = [$name, $r->get_error_message(), $r->get_error_data()];
        echo wp_json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
    return $r;
};

$run('breakdance/set-settings', [
    'theme' => ['theme_disabled' => true],
    'advanced' => ['modern_normalize_enabled' => true],
    'design_library' => [
        'copy_from_frontend_enabled' => true,
        'relies_on_global_settings' => true,
        'relies_on_design_presets' => true,
        'full_site_import_enabled' => true,
    ],
]);
$run('breakdance/set-global-settings', $demo['global_settings']);

$import = wp_get_ability('glowply/import-image');
foreach ($demo['photos'] as $role => $p) {
    if (!empty($p['pixabay'])) {
        $source = 'Pixabay ' . (int) $p['pixabay'];
        $url = $p['url'];
    } elseif (!empty($p['ai'])) {
        // AI-generated: `ai` names the model, `url` is the generated file (fal.ai links are short-lived, so build soon after).
        $source = 'AI ' . $p['ai'];
        $url = $p['url'];
    } else {
        $id = (int) $p['pexels'];
        $source = "Pexels $id";
        $url = "https://images.pexels.com/photos/$id/pexels-photo-$id.jpeg?auto=compress&cs=tinysrgb&w=" . (int) $p['width'];
    }
    // A rerun (say after one photo failed) keeps the photos it already imported, unless the
    // demo file now asks for another size. Photos from before the size was noted down are
    // replaced only when they are too heavy: over 500 KB, or a PNG file.
    $credit = "$source, {$p['credit']}";
    $key = $source . ' w' . (int) ($p['width'] ?? 0) . (empty($p['crop']) ? '' : ' ' . implode(' ', $p['crop']));
    $have = get_posts(['post_type' => 'attachment', 'post_status' => 'inherit', 'title' => $p['alt'], 'numberposts' => 1,
        'fields' => 'ids', 'meta_key' => '_glowply_photo_credit', 'meta_value' => $credit]);
    if ($have) {
        $was = (string) get_post_meta($have[0], '_glowply_photo_key', true);
        $file = get_attached_file($have[0]);
        $heavy = get_post_mime_type($have[0]) === 'image/png' || ($file && file_exists($file) && filesize($file) > 500 * 1024);
        if ((!empty($p['ai']) && empty($p['width'])) || ($was !== '' ? $was === $key : !$heavy)) {
            $out['photos'][$role] = $have[0];
            continue;
        }
    }
    if (!empty($p['crop'])) {
        // The import hands back the file it already has for the same address, which may be cut already:
        // the crop goes in the address, so another crop starts from the whole photo again.
        $url .= (strpos($url, '?') === false ? '?' : '&') . 'v=' . substr(md5(implode(' ', $p['crop'])), 0, 8);
        add_filter('intermediate_image_sizes_advanced', '__return_empty_array'); // The sizes are made after the crop.
    }
    $r = $import->execute(['url' => $url, 'alt' => $p['alt'], 'title' => $p['alt']]);
    for ($try = 0; $try < 2 && is_wp_error($r) && strpos($r->get_error_message(), '429') !== false; $try++) {
        sleep(8); // Pixabay limits quick downloads.
        $r = $import->execute(['url' => $url, 'alt' => $p['alt'], 'title' => $p['alt']]);
    }
    if (is_wp_error($r) && !empty($p['pexels']) && strpos($r->get_error_message(), '404') !== false) {
        // A few Pexels photos are stored as PNG only; fm=jpg makes Pexels send a JPEG, a tenth of the size.
        $r = $import->execute(['url' => str_replace('.jpeg?', '.png?', $url) . '&fm=jpg', 'alt' => $p['alt'], 'title' => $p['alt']]);
    }
    remove_filter('intermediate_image_sizes_advanced', '__return_empty_array');
    if (is_wp_error($r)) {
        $out['errors'][] = [$role, $r->get_error_message()];
        continue;
    }
    if (!empty($p['crop'])) {
        require_once ABSPATH . 'wp-admin/includes/image.php';
        $file = get_attached_file($r['id']);
        $edit = wp_get_image_editor($file);
        $done = $edit;
        if (!is_wp_error($edit)) {
            $size = $edit->get_size();
            [$x, $y, $w, $h] = array_map('floatval', $p['crop']);
            $done = $edit->crop((int) round($x * $size['width']), (int) round($y * $size['height']),
                (int) round($w * $size['width']), (int) round($h * $size['height']));
            $done = is_wp_error($done) ? $done : $edit->save($file);
        }
        if (is_wp_error($done)) {
            $out['errors'][] = [$role, 'crop: ' . $done->get_error_message()];
            continue;
        }
        wp_update_attachment_metadata($r['id'], wp_generate_attachment_metadata($r['id'], $file));
    }
    if (!empty($p['ai']) && !empty($p['width'])) {
        // An AI photo comes in one size: `width` makes a heavy one smaller here (Pexels sends the size asked for).
        require_once ABSPATH . 'wp-admin/includes/image.php';
        $file = get_attached_file($r['id']);
        $edit = wp_get_image_editor($file);
        $done = is_wp_error($edit) ? $edit : $edit->resize((int) $p['width'], null);
        $done = is_wp_error($done) && $done->get_error_code() !== 'error_getting_dimensions' ? $done : $edit->save($file);
        if (is_wp_error($done)) {
            $out['errors'][] = [$role, 'width: ' . $done->get_error_message()];
            continue;
        }
        wp_update_attachment_metadata($r['id'], wp_generate_attachment_metadata($r['id'], $file));
    }
    update_post_meta($r['id'], '_glowply_photo_credit', $credit);
    update_post_meta($r['id'], '_glowply_photo_key', $key);
    $file = get_attached_file($r['id']);
    if ($file && file_exists($file) && filesize($file) > 500 * 1024) {
        $out['heavy'][$role] = round(filesize($file) / 1024) . ' KB: ask for a smaller width in the demo file';
    }
    $out['photos'][$role] = $r['id'];
}
if ($out['errors']) {
    echo wp_json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    return;
}

update_option('woocommerce_currency', 'EGP');
update_option('woocommerce_price_num_decimals', 0);
update_option('woocommerce_currency_pos', 'right_space');
// Library demos are live, never in coming-soon mode (a new subsite starts in it).
update_option('woocommerce_coming_soon', 'no');
// Library subsites keep the English site language, so the builder canvas is left
// to right (owner's call, 2026-11-22). The page itself reads right to left through
// `direction: rtl` on its content wrappers. WooCommerce's own text stays English here.

$cat = [];
foreach ($demo['categories'] as $c) {
    $t = term_exists($c['slug'], 'product_cat') ?: wp_insert_term($c['name'], 'product_cat', ['slug' => $c['slug']]);
    $tid = (int) (is_array($t) ? $t['term_id'] : $t);
    update_term_meta($tid, 'thumbnail_id', $out['photos'][$c['photo']]);
    $cat[$c['slug']] = $tid;
}
$out['categories'] = $cat;

$out['products'] = [];
foreach (array_values($demo['products']) as $i => $d) {
    $existing = get_posts(['post_type' => 'product', 'title' => $d['name'], 'post_status' => 'any', 'numberposts' => 1]);
    $p = $existing ? wc_get_product($existing[0]->ID) : new WC_Product_Simple();
    $p->set_name($d['name']);
    $p->set_status('publish');
    $p->set_regular_price((string) $d['price']);
    $p->set_sale_price(empty($d['sale']) ? '' : (string) $d['sale']);
    $p->set_category_ids([$cat[$d['category']]]);
    $p->set_image_id($out['photos'][$d['photo']]);
    $p->set_featured(!empty($d['featured']));
    $p->set_short_description($d['description']);
    $p->set_description($d['description']);
    $p->set_manage_stock(false);
    $p->set_stock_status('instock');
    // One minute apart, first product newest: rows sorted by date then keep the demo file's order.
    $p->set_date_created(time() - 60 * $i);
    $out['products'][] = $p->save();
}

foreach (['shop' => 'المتجر', 'cart' => 'السلة', 'checkout' => 'إتمام الطلب', 'my-account' => 'حسابي'] as $slug => $title) {
    $pg = get_page_by_path($slug);
    if ($pg) { wp_update_post(['ID' => $pg->ID, 'post_title' => $title]); }
}

update_option('glowply_demo_build', ['photos' => $out['photos'], 'categories' => $cat], false);
echo wp_json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
