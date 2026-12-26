<?php
/** Import explicitly requested public site content. No automatic writes on deployment. */
if (!defined('ABSPATH')) { exit; }
add_action('admin_menu', function () {
    add_management_page('手もみ職人 コンテンツ移行', '手もみ職人 コンテンツ移行', 'manage_options', 'temomi-content-import', 'temomi_content_import_screen');
});
function temomi_content_import_screen() {
    if (!current_user_can('manage_options') || !current_user_can('unfiltered_html')) { wp_die('管理者権限が必要です。'); }
    $records = json_decode(file_get_contents(__DIR__ . '/content.json'), true);
    if (!is_array($records)) { wp_die('移行データを読み込めません。'); }
    echo '<div class="wrap"><h1>手もみ職人 コンテンツ移行</h1>';
    echo '<p>現行の公開サイトから取得した19固定ページ・8記事。ゲーム、ポイ活は含みません。トップページの初回50分4,800円の案内のみ除外済みです。既存の同一スラッグのページや記事は変更しません。</p>';
    if (isset($_POST['temomi_import'])) {
        check_admin_referer('temomi_content_import');
        $status = isset($_POST['publish_content']) ? 'publish' : 'draft';
        $created = 0; $skipped = 0; $errors = array();
        foreach ($records as $r) {
            if (!in_array($r['type'], array('page', 'post', 'tmd_therapist_post'), true)) { continue; }
            $existing = get_posts(array('post_type' => $r['type'], 'name' => $r['slug'], 'post_status' => array('publish','draft','pending','future','private','trash'), 'numberposts' => 1, 'fields' => 'ids'));
            if ($existing) { $skipped++; continue; }
            $content = $r['content'];
            $post = array('post_type'=>$r['type'], 'post_title'=>$r['title'], 'post_name'=>$r['slug'], 'post_status'=>$status, 'post_content'=>$content, 'comment_status'=>'closed', 'ping_status'=>'closed', 'meta_input'=>array('_temomi_source_id'=>(int)$r['source_id']));
            if (!empty($r['media']['source_url'])) {
                $post['meta_input']['_temomi_remote_featured_url'] = esc_url_raw($r['media']['source_url']);
                $post['meta_input']['_temomi_remote_featured_alt'] = $r['media']['alt_text'];
            }
            if (!empty($r['date'])) { $post['post_date'] = str_replace('T',' ',$r['date']); }
            $id = wp_insert_post(wp_slash($post), true);
            if (is_wp_error($id)) { $errors[] = $r['title'] . ': ' . $id->get_error_message(); } else { $created++; }
        }
        flush_rewrite_rules(false);
        echo '<div class="notice notice-info"><p>' . esc_html("追加: $created 件／既存スキップ: $skipped 件") . '</p></div>';
        foreach ($errors as $error) { echo '<p>' . esc_html($error) . '</p>'; }
    }
    echo '<form method="post">';
    wp_nonce_field('temomi_content_import');
    echo '<p><label><input type="checkbox" name="publish_content" value="1"> 公開する（未選択の場合は下書きで保存）</label></p>';
    submit_button('移行を実行', 'primary', 'temomi_import');
    echo '</form></div>';
}
