<?php
/** Temomi child theme assets. */
if (!defined('ABSPATH')) { exit; }
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('temomi-site', get_stylesheet_uri(), array(), wp_get_theme()->get('Version'));
}, 20);
add_filter('document_title_parts', function ($parts) {
    if (is_front_page()) {
        $parts['title'] = '手もみ職人 錦・栄 本店｜名古屋・栄のタイ古式マッサージ・ボディケア';
        unset($parts['tagline']);
    }
    return $parts;
});
