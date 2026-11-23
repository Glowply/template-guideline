<?php
/**
 * Plugin Name: Glowply library: Arabic storefront text
 * Description: Public pages of the library subsites load in Arabic, the way stores do (WooCommerce's buttons, prices, sale badge and cart wording, and a right-to-left document). The site language stays English, so wp-admin, the Breakdance builder, its canvas iframe and its AJAX stay English and the canvas stays left to right (owner's call, 2026-11-22).
 * Version: 1.0.0
 *
 * Added 2026-11-23. The main library site (blog 1) is left alone.
 */

defined('ABSPATH') || exit;

/** True when this request is a public page of a library subsite (decided once per request). */
function glowply_library_front_arabic(): bool
{
    static $yes = null;
    if ($yes !== null) {
        return $yes;
    }
    $yes = false;
    if (!is_multisite() || get_current_blog_id() === 1) {
        return $yes;
    }
    if ((defined('WP_CLI') && WP_CLI) || is_admin() || wp_doing_ajax() || wp_doing_cron()) {
        return $yes;
    }
    // The builder app (?breakdance=builder and its other apps), its canvas iframe and its AJAX.
    if (!empty($_GET['breakdance']) || !empty($_GET['breakdance_iframe']) || isset($_REQUEST['_breakdance_doing_ajax'])) {
        return $yes;
    }
    $uri = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '';
    if (strpos($uri, '/wp-json/') !== false || isset($_GET['rest_route']) || strpos($uri, 'wp-login.php') !== false || strpos($uri, 'xmlrpc.php') !== false) {
        return $yes;
    }
    $yes = true;
    return $yes;
}

add_filter('locale', function ($locale) {
    return glowply_library_front_arabic() ? 'ar' : $locale;
}, 99);
