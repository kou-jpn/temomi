<?php
/** Temomi child theme document title. */
if (!defined('ABSPATH')) { exit; }
add_filter('document_title_parts', function ($parts) {
    if (is_front_page()) {
        $parts['title'] = '手もみ職人 錦・栄 本店｜名古屋・栄のタイ古式マッサージ・ボディケア';
        unset($parts['tagline']);
    }
    return $parts;
});


/**
 * Keep links to not-yet-restored pages usable without republishing unrelated content.
 * The page content itself remains editable in the WordPress block editor.
 */
add_filter('the_content', function ($content) {
    if (is_admin() || !is_page(array('temomi-staff', 'temomi-menu', 'temomi-thai', 'temomi-body', 'temomi-oil', 'temomi-foot', 'temomi-head'))) {
        return $content;
    }
    $old_site = 'https://shoukai-keijiban.com/temomi/';
    $fallback = array(
        'course-finder' => $old_site . 'course-finder/',
        'temomi-faq' => $old_site . 'temomi-faq/',
        'thai-massage-first-visit-nagoya-sakae' => $old_site . 'thai-massage-first-visit-nagoya-sakae/',
        'year-end-nagoya-sakae-foot-care' => $old_site . 'year-end-nagoya-sakae-foot-care/',
        'temomi-recruit' => 'https://en-gage.net/temomisyokunin_jobs/',
        'temomi-access' => home_url('/#tm-access'),
    );
    $replacements = array();
    foreach ($fallback as $slug => $url) {
        $page = get_page_by_path($slug, OBJECT, array('page', 'post'));
        if (!$page || 'publish' !== $page->post_status) {
            $original = home_url('/' . $slug . '/');
            $replacements['href="' . esc_url($original) . '"'] = 'href="' . esc_url($url) . '"';
            if ('temomi-faq' === $slug) {
                $replacements['href="' . esc_url($original . '#first-visit') . '"'] = 'href="' . esc_url($url . '#first-visit') . '"';
            }
        }
    }
    return strtr($content, $replacements);
}, 20);
