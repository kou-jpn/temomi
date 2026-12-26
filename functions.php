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

/** Separate customer and therapist articles. */
add_action('init', function () {
    register_post_type('tmd_therapist_post', array(
        'labels' => array('name' => 'セラピスト向けブログ', 'singular_name' => 'セラピスト向け記事'),
        'public' => true, 'show_in_rest' => true, 'has_archive' => 'therapist-blog',
        'rewrite' => array('slug' => 'therapist-blog', 'with_front' => false),
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'revisions'),
        'menu_icon' => 'dashicons-welcome-write-blog',
    ));
});
require_once get_stylesheet_directory() . '/migration/admin-import.php';

add_filter('render_block_core/post-featured-image', function ($html, $parsed, $block) {
    if ($html !== '' || empty($block->context['postId'])) { return $html; }
    $id = (int) $block->context['postId'];
    $url = get_post_meta($id, '_temomi_remote_featured_url', true);
    if (!$url) { return $html; }
    $img = '<img loading="lazy" src="' . esc_url($url) . '" alt="' . esc_attr(get_post_meta($id, '_temomi_remote_featured_alt', true)) . '">';
    if (!empty($parsed['attrs']['isLink'])) { $img = '<a href="' . esc_url(get_permalink($id)) . '">' . $img . '</a>'; }
    return '<figure class="wp-block-post-featured-image">' . $img . '</figure>';
}, 10, 3);
