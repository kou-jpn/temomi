<?php
/** Temomi child theme document title. */
if (!defined('ABSPATH')) { exit; }
add_filter('document_title_parts', function ($parts) {
    if (is_front_page()) {
        $parts['title'] = '手もみ職人 錦・栄 本店｜名古屋・栄のタイ古式マッサージ・ボディケア';
        unset($parts['tagline']);
    }
    if (isset($parts['site']) && $parts['site'] === 'temomi') $parts['site'] = '手もみ職人 錦・栄 本店';
    return $parts;
});


/**
 * Keep links to not-yet-restored pages usable without republishing unrelated content.
 * The page content itself remains editable in the WordPress block editor.
 */
add_filter('the_content', function ($content) {
    if (is_admin() || !is_singular(array('post','tmd_therapist_post')) && !is_page(array('temomi-staff', 'temomi-menu', 'temomi-thai', 'temomi-body', 'temomi-oil', 'temomi-foot', 'temomi-head'))) {
        return $content;
    }
    $old_site = 'https://shoukai-keijiban.com/temomi/';
    $fallback = array(
        'home-thai-massage-lesson' => $old_site . 'home-thai-massage-lesson/',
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

/** Separate customer and therapist articles. */
add_action('init', function () {
    register_post_type('tmd_therapist_post', array(
        'labels' => array('name' => 'セラピスト向けブログ', 'add_new_item' => 'セラピスト向け記事を追加', 'singular_name' => 'セラピスト向け記事'),
        'public' => true, 'show_in_rest' => true, 'has_archive' => 'therapist-blog',
        'rewrite' => array('slug' => 'therapist-blog', 'with_front' => false),
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'revisions'),
        'menu_icon' => 'dashicons-welcome-write-blog',
    ));
});


add_filter('render_block_core/post-featured-image', function ($html, $parsed, $block) {
    if ($html !== '' || empty($block->context['postId'])) { return $html; }
    $id = (int) $block->context['postId'];
    $url = get_post_meta($id, '_temomi_remote_featured_url', true);
    if (!$url) { return $html; }
    $img = '<img loading="lazy" src="' . esc_url($url) . '" alt="' . esc_attr(get_post_meta($id, '_temomi_remote_featured_alt', true)) . '">';
    if (!empty($parsed['attrs']['isLink'])) { $img = '<a href="' . esc_url(get_permalink($id)) . '">' . $img . '</a>'; }
    return '<figure class="wp-block-post-featured-image">' . $img . '</figure>';
}, 10, 3);

add_action('init', function () {
    register_taxonomy('tmd_therapist_topic', 'tmd_therapist_post', array(
        'label'=>'セラピスト向けカテゴリー', 'public'=>true, 'hierarchical'=>true,
        'show_in_rest'=>true, 'show_admin_column'=>true,
        'rewrite'=>array('slug'=>'therapist-topic','with_front'=>false),
    ));
}, 11);
add_action('init', function () {
    if (get_option('temomi_blog_routes') !== '1') {
        flush_rewrite_rules(false);
        update_option('temomi_blog_routes', '1', false);
    }
}, 99);
add_action('init', function () {
    $posts = get_post_type_object('post');
    if ($posts) {
        $posts->labels->menu_name = 'お客様向けブログ';
        $posts->labels->all_items = 'お客様向け記事一覧';
    }
}, 15);
add_filter('query_loop_block_query_vars', function ($args) {
    if (is_page('temomi-blog')) {
        $args['post__not_in'] = array_merge($args['post__not_in'] ?? array(), array(1));
    }
    return $args;
});
add_action('pre_get_posts', function ($q) {
    if (!is_admin() && $q->is_main_query() && $q->is_category()) {
        $q->set('post__not_in',array(1));
    }
});
add_shortcode('temomi_journal', function ($attrs) {
    $view = shortcode_atts(array('view'=>'home'), $attrs)['view'];
    $home = $view === 'home';
    $pro = $view === 'pro' || (!$home && (is_tax('tmd_therapist_topic') || is_post_type_archive('tmd_therapist_post') || is_singular('tmd_therapist_post')));
    $type = $pro ? 'tmd_therapist_post' : 'post';
    $title = $pro ? 'セラピスト向けブログ' : 'お客様向けブログ';
    $all = home_url($pro ? '/therapist-blog/' : '/temomi-blog/');
    if ($view === 'back') {
        return '<p class="tj-back"><a href="'.esc_url($all).'">‹ '.$title.'一覧</a></p>';
    }
    $archive = $view === 'archive';
    $html = '<section class="tj-feed'.($pro ? ' tj-pro' : '').'">';
    if ($archive) {
        $html .= '<h1>'.$title.'</h1>';
        if ($pro) {
            $html .= '<p>施術・接客・学び・働き方に役立つ記事をお届けします。</p><p><a href="https://temomisyokunin.com/temomi/kazu-profile/">カズ社長プロフィール</a>　<a href="https://temomisyokunin.com/temomi/school-seminar/">スクール・セミナー</a></p>';
        }
        $html .= '<nav class="tm-blog-switch" aria-label="ブログの切り替え"><a href="'.esc_url(home_url('/temomi-blog/')).'">お客様向けブログ</a><a href="'.esc_url(home_url('/therapist-blog/')).'">セラピスト向けブログ</a></nav>';
        $terms = get_terms(array('taxonomy'=>$pro ? 'tmd_therapist_topic' : 'category','hide_empty'=>!$pro,'exclude'=>$pro ? array() : array(1)));
        $html .= '<nav class="tj-topics" aria-label="記事カテゴリー"><a href="'.esc_url($all).'">すべて</a>';
        if (!is_wp_error($terms)) foreach ($terms as $term) {
            $link = get_term_link($term);
            if (!is_wp_error($link)) $html .= '<a '.(get_queried_object_id()===$term->term_id ? 'aria-current="page" ' : '').'href="'.esc_url($link).'">'.esc_html($term->name).'</a>';
        }
        $html .= '</nav>';
    } else {
        $html .= '<div class="tm-title"><span class="tm-title-line"></span><div class="tm-title-text"><h2>'.$title.'</h2><p class="tm-en">'.($pro ? 'THERAPIST BLOG' : 'CUSTOMER BLOG').'</p></div><span class="tm-title-line"></span></div>';
    }
    if ($pro && !$archive) {
        $html .= '<a class="tj-note" href="https://note.com/kazu_ouendan/n/n1a1c80207e9d"><small>公式note ｜ カズ社長　2026.12.25</small><strong>私が「セラピスト応援団長」として発信を始める理由</strong><span>noteで記事を読む ↗</span></a>';
    }
    $query = $archive ? $GLOBALS['wp_query'] : new WP_Query(array('post_type'=>$type,'post_status'=>'publish','posts_per_page'=>3,'ignore_sticky_posts'=>true,'post__not_in'=>array(1),'no_found_rows'=>true));
    $html .= '<div class="tj-grid">';
    foreach ($query->posts as $item) {
        if ($item->post_type !== $type || $item->post_status !== 'publish') continue;
        $src = get_the_post_thumbnail_url($item, 'medium_large') ?: get_post_meta($item->ID,'_temomi_remote_featured_url',true);
        if (!$src) $src = get_stylesheet_directory_uri().'/assets/hero.webp';
        $html .= '<a class="tj-card" href="'.esc_url(get_permalink($item)).'"><img loading="lazy" alt="" src="'.esc_url($src).'"><div><time datetime="'.esc_attr(get_the_date('c',$item)).'">'.esc_html(get_the_date('Y.m.d',$item)).'</time><h3>'.esc_html(get_the_title($item)).'</h3>';
        if ($archive) $html .= '<p>'.esc_html(wp_trim_words(wp_strip_all_tags(get_the_excerpt($item)),65,'…')).'</p>';
        $html .= '</div></a>';
    }
    $html .= '</div>';
    if ($archive) {
        if (!$query->post_count) $html .= '<p>このカテゴリーの記事はまだありません。</p>';
        $html .= get_the_posts_pagination(array('prev_text'=>'前へ','next_text'=>'次へ'));
    } else {
        $html .= '<div class="tm-center"><a class="tm-btn tm-light" href="'.esc_url($all).'">'.$title.'一覧　›</a></div>';
    }
    return $html.'</section>';
});

/** Import the previous site's language choices once, leaving settings editable. */
add_action('init', function () {
    if (get_option('temomi_languages_imported')) return;
    $config = get_option('GTranslate');
    if (!is_array($config)) return;
    $config['incl_langs'] = $config['fincl_langs'] = array('ja','en','zh-CN','zh-TW','vi');
    $config['widget_look'] = 'dropdown';
    $config['native_language_names'] = 1;
    $config['select_language_label'] = 'Language';
    update_option('GTranslate', $config);
    if (get_option('GTranslate') == $config) update_option('temomi_languages_imported', 1, false);
}, 1);
add_filter('render_block_core/html', function ($html) {
    $slot = '<div class="gtranslate_wrapper"></div>';
    if (strpos($html, $slot) === false || !shortcode_exists('gtranslate')) return $html;
    return str_replace($slot, do_shortcode('[gtranslate]'), $html);
});

/** Render after block formatting so wpautop cannot split card links. */
add_filter('render_block_core/html', function ($html) {
    if (strpos($html, 'data-temomi-journal=') === false) return $html;
    return preg_replace_callback('~<div data-temomi-journal="(home|pro|archive|back)"></div>~', function ($match) {
        return do_shortcode('[temomi_journal view="' . $match[1] . '"]');
    }, $html);
}, 15);
add_filter('widget_categories_args', function ($args) {
    if (is_page('temomi-blog')) $args['exclude'] = '1';
    return $args;
});

/** Keep the common booking link accessible across all public templates. */
add_action('wp_footer', function () {
    echo '<a class="tm-web-booking" href="https://online.peakmanager.com/ja/q2x0w1/home"><span>今すぐ<br>ウェブ予約</span></a>';
}, 8);

/** Current shop policy, including archived articles. */
add_filter('the_content', function ($html) {
    if (is_admin()) return $html;
    $html = strtr($html, array(
        '深夜・大型連休等の加算' => '大型連休等の特別料金',
        '22:00〜翌10:00の来店・予約には10％の深夜加算があります。大型連休中は昼間にも加算されます。' => '現在、深夜料金はいただいておりません。大型連休の料金はご予約時にご確認ください。',
        '22時から翌10時までは施術料金に10％の深夜割増があり、' => '現在、深夜料金はいただいておりません。',
        'メイプル錦ビル7階<' => 'メイプル錦ビル7階・総合受付<',
        'https://en-gage.net/temomisyokunin_jobs/?utm_source=chatgpt.com' => 'https://en-gage.net/temomisyokunin_jobs/?banner=1',
        'n1a1c80207e9d?utm_source=chatgpt.com' => 'n1a1c80207e9d',
    ));
    if (is_page('kazu-profile')) {
        $html = str_replace('深谷和彦｜手もみ職人 代表', 'セラピストの成長と幸せを応援します</p><p>株式会社 美来楽心 代表取締役 深谷和彦', $html);
    }
    if (is_page('school-seminar')) {
        $html = str_replace('school-seminar/">スクール・セミナーの関連記事', 'therapist-blog/">セラピスト向けの記事一覧', $html);
    }
    if (is_page('temomi-access')) {
        $html = str_replace(array(home_url('/temomi-faq/'), home_url('/nagoya-sakae-travel-hotel-relaxation/')), array('https://shoukai-keijiban.com/temomi/temomi-faq/', 'https://shoukai-keijiban.com/temomi/nagoya-sakae-travel-hotel-relaxation/'), $html);
        $html = preg_replace('~https://online\.peakmanager\.com/q2x0w1\?tag=[^"]+~', 'https://online.peakmanager.com/ja/q2x0w1/home', $html);
    }
    if (is_page('temomi-recruit')) {
        // Use the employer's current listings instead of duplicating old pay and benefit terms.
        $html = preg_replace('~<tr><td>契約形態</td>.*?</tbody>~s', '</tbody>', $html);
        $html = preg_replace('~<a href="https://temomisyokunin.com/recruit.html">[^<]*</a>~', '', $html);
    }
    if (is_page('home-thai-massage-lesson')) {
        $html = preg_replace('~<a href="[^"]+">受付方法・お問い合わせ先</a>~', 'お電話でのお問い合わせ', $html);
    }
    if (is_singular(array('post','tmd_therapist_post')) && is_main_query() && in_the_loop()) {
        $link = rawurlencode(get_permalink());
        $html .= '<nav class="tm-links" aria-label="記事を共有"><a href="https://social-plugins.line.me/lineit/share?url='.$link.'">LINEで送る</a><a href="https://www.facebook.com/sharer/sharer.php?u='.$link.'">Facebookで共有</a></nav>';
    }
    return $html;
}, 21);

add_action('wp_head', function () {
    if (!is_singular() || defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || defined('AIOSEO_VERSION')) return;
    $description = get_post_field('post_excerpt', get_queried_object_id());
    if ($description) echo '<meta name="description" content="'.esc_attr(wp_strip_all_tags($description)).'">';
});

/** Count only channel and placement. No analytics requests without a configured tag. */
add_action('wp_footer', function () {
    ?>
    <script>
    document.addEventListener('click',function(e){
        const a=e.composedPath().find(node=>node.matches?.('a[href]'));
        if(!a)return;
        const channel=a.matches('.tm-pro-line')?'line_therapist':a.protocol==='tel:'?'phone':({
            'online.peakmanager.com':'web_booking','page.line.me':'line_customer',
            'en-gage.net':'recruit','beauty.hotpepper.jp':'hotpepper','mitsuraku.jp':'epark'
        })[a.hostname];
        if(!channel)return;
        const info={channel:channel,placement:a.matches('.tm-web-booking')?'fixed':a.closest('header')?'header':a.closest('footer')?'footer':'content'};
        if(typeof window.gtag==='function')window.gtag('event','temomi_click',info);
        else (window.dataLayer=window.dataLayer||[]).push({event:'temomi_click',...info});
    });
    </script>
    <?php
}, 12);

/** Optional separate channel for instructors and students. */
add_action('admin_init', function () {
    register_setting('general', 'temomi_pro_line', array('sanitize_callback' => function ($input) {
        $url = esc_url_raw(trim((string)$input), array('https'));
        if (!$url) return '';
        if (in_array(wp_parse_url($url, PHP_URL_HOST), array('line.me','lin.ee','page.line.me'), true)
            && strpos($url, '978bzwkq') === false) return $url;
        add_settings_error('temomi_pro_line', 'invalid_line', 'セラピスト専用LINEのURLを指定してください。');
        return get_option('temomi_pro_line', '');
    }));
    add_settings_field('temomi_pro_line', 'セラピスト専用LINE', function () {
        echo '<input type="url" class="regular-text" name="temomi_pro_line" value="'.esc_attr(get_option('temomi_pro_line','')).'"><p>空欄の場合は非表示。お客様用とは別の友だち追加URLを指定してください。</p>';
    }, 'general');
});
add_filter('the_content', function ($html) {
    if (!is_admin() && is_page(array('therapist-support','school-seminar','home-thai-massage-lesson','kazu-profile'))) {
        $url = get_option('temomi_pro_line', '');
        if ($url) $html .= '<div class="tm-links"><a class="tm-pro-line" href="'.esc_url($url).'">セラピスト専用LINEに登録</a></div>';
    }
    return $html;
}, 22);

/** Run the local questionnaire only on its own page. */
add_action('wp_enqueue_scripts', function () {
    if (is_page('course-finder')) {
        wp_enqueue_script('tm-course-finder', get_stylesheet_directory_uri().'/assets/course-finder.js', array(), '1.0.0', true);
    }
});
