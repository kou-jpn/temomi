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
