<?php
/**
 * 管理画面の使いやすさの調整
 *
 * 更新するのはWordPressに慣れていないスクールの担当者、という想定で、
 * 「どこを開けば何が変わるか」が管理画面だけでわかるようにする。
 *
 * @package yorucode
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ACFが有効になっていないときのお知らせ
 */
function yorucode_acf_notice() {
	if ( function_exists( 'get_field' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	echo '<div class="notice notice-warning"><p>';
	echo 'ヨルコードのテーマは、入力欄の表示に <strong>Advanced Custom Fields</strong>（無料版）を使います。「プラグイン」から有効化してください。';
	echo '</p></div>';
}
add_action( 'admin_notices', 'yorucode_acf_notice' );

/**
 * 一覧画面を「表示順」で並べる（表側と同じ順番にする）
 *
 * @param WP_Query $query クエリ.
 */
function yorucode_admin_order( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() ) {
		return;
	}
	$post_type = $query->get( 'post_type' );
	if ( is_string( $post_type ) && array_key_exists( $post_type, yorucode_post_type_definitions() ) && ! $query->get( 'orderby' ) ) {
		$query->set(
			'orderby',
			array(
				'menu_order' => 'ASC',
				'date'       => 'ASC',
			)
		);
	}
}
add_action( 'pre_get_posts', 'yorucode_admin_order' );

/**
 * 一覧画面に「写真」「表示順」などの列を足す
 */
function yorucode_admin_columns_setup() {
	foreach ( array_keys( yorucode_post_type_definitions() ) as $post_type ) {
		add_filter(
			"manage_{$post_type}_posts_columns",
			function ( $columns ) use ( $post_type ) {
				$new = array();
				foreach ( $columns as $key => $label ) {
					if ( 'title' === $key && in_array( $post_type, array( 'voice', 'instructor' ), true ) ) {
						$new['yorucode_photo'] = '写真';
					}
					$new[ $key ] = $label;
					if ( 'title' === $key ) {
						if ( 'plan' === $post_type ) {
							$new['yorucode_price'] = '料金';
						}
						$new['yorucode_order'] = '表示順';
					}
				}
				unset( $new['date'] );
				return $new;
			}
		);
		add_action(
			"manage_{$post_type}_posts_custom_column",
			function ( $column, $post_id ) {
				if ( 'yorucode_photo' === $column ) {
					yorucode_the_photo( $post_id, 'yorucode-admin-photo', 48 );
				} elseif ( 'yorucode_order' === $column ) {
					echo esc_html( (string) get_post_field( 'menu_order', $post_id ) );
				} elseif ( 'yorucode_price' === $column ) {
					$price = yorucode_field( 'plan_price', $post_id );
					if ( '' !== $price ) {
						echo esc_html( yorucode_format_price( $price ) . '円' . yorucode_field( 'plan_price_unit', $post_id ) );
					}
				}
			},
			10,
			2
		);
	}
}
add_action( 'admin_init', 'yorucode_admin_columns_setup' );

/**
 * 管理画面用の小さなCSS
 */
function yorucode_admin_style() {
	echo '<style>
		.column-yorucode_photo { width: 64px; }
		.yorucode-admin-photo { width: 48px; height: 48px; border-radius: 50%; object-fit: cover; }
		.column-yorucode_order { width: 80px; }
		.yorucode-guide table { width: 100%; border-collapse: collapse; }
		.yorucode-guide th, .yorucode-guide td { padding: 6px 4px; border-bottom: 1px solid #eee; text-align: left; vertical-align: top; }
		.yorucode-guide th { width: 40%; font-weight: 600; }
	</style>';
}
add_action( 'admin_head', 'yorucode_admin_style' );

/**
 * ダッシュボードの「WordPressへようこそ」パネルを出さない（更新方法のパネルを目立たせる）
 */
remove_action( 'welcome_panel', 'wp_welcome_panel' );

/**
 * 「表示順」の入力欄に説明を足す
 */
function yorucode_order_help() {
	$screen = get_current_screen();
	if ( ! $screen || 'post' !== $screen->base || ! array_key_exists( $screen->post_type, yorucode_post_type_definitions() ) ) {
		return;
	}
	echo '<script>document.addEventListener("DOMContentLoaded",function(){var o=document.getElementById("menu_order");if(o){var p=document.createElement("p");p.className="description";p.textContent="数字が小さいものから順にサイトに表示します。";o.after(p);}});</script>';
}
add_action( 'admin_footer', 'yorucode_order_help' );

/**
 * ダッシュボードに「サイトの更新方法」を出す（簡易的な更新マニュアル）
 */
function yorucode_dashboard_widget() {
	wp_add_dashboard_widget( 'yorucode_guide', 'サイトの更新方法（ヨルコード）', 'yorucode_dashboard_widget_render' );

	// 自作のウィジェットを一番上に置く
	global $wp_meta_boxes;
	$normal = $wp_meta_boxes['dashboard']['normal']['core'];
	$widget = array( 'yorucode_guide' => $normal['yorucode_guide'] );
	unset( $normal['yorucode_guide'] );
	$wp_meta_boxes['dashboard']['normal']['core'] = array_merge( $widget, $normal ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
}
add_action( 'wp_dashboard_setup', 'yorucode_dashboard_widget' );

/**
 * 「サイトの更新方法」の中身
 */
function yorucode_dashboard_widget_render() {
	$front_id = (int) get_option( 'page_on_front' );
	$rows     = array(
		array( 'お知らせ（説明会・キャンペーンなど）', admin_url( 'post-new.php' ), '「投稿」から新規追加。トップページには新しい順に3件出ます。' ),
		array( 'ファーストビューの文章・料金の説明文', $front_id ? get_edit_post_link( $front_id ) : '', '「固定ページ」の「トップページ」を編集します。' ),
		array( 'カリキュラム', admin_url( 'edit.php?post_type=curriculum' ), '1か月分を1件として登録。「学ぶこと」は1行に1項目。' ),
		array( '受講生の声', admin_url( 'edit.php?post_type=voice' ), '写真は「写真を設定」から。並び順は「表示順」の小さい順。' ),
		array( '講師', admin_url( 'edit.php?post_type=instructor' ), '写真は正方形に切り抜いて表示します。' ),
		array( '料金プラン', admin_url( 'edit.php?post_type=plan' ), '金額は数字だけ入力（3桁区切りは自動）。' ),
		array( 'よくある質問', admin_url( 'edit.php?post_type=faq' ), '質問をタイトルに、回答を入力欄に書きます。' ),
		array( '予約フォームの受信メール・自動返信', admin_url( 'admin.php?page=wpcf7' ), '「お問い合わせ」（Contact Form 7）で設定します。' ),
	);
	echo '<div class="yorucode-guide"><p>LPのレイアウトは固定で、下の内容だけを書き換えられます。保存すると、すぐにサイトに反映されます。</p><table>';
	foreach ( $rows as $row ) {
		$label = $row[1] ? sprintf( '<a href="%s">%s</a>', esc_url( $row[1] ), esc_html( $row[0] ) ) : esc_html( $row[0] );
		printf( '<tr><th scope="row">%s</th><td>%s</td></tr>', $label, esc_html( $row[2] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $label はエスケープ済み
	}
	echo '</table></div>';
}

/**
 * トップページだけはブロックエディタを使わず、入力欄だけの編集画面にする
 *
 * トップページの中身はすべて入力欄とカスタム投稿から作るため、本文の入力欄は使わない。
 * ブロックエディタのままだと入力欄が画面下に小さく隠れてしまうので、わかりやすさを優先する。
 *
 * @param bool    $use_block_editor ブロックエディタを使うか.
 * @param WP_Post $post             投稿.
 * @return bool
 */
function yorucode_front_page_classic_editor( $use_block_editor, $post ) {
	if ( $post && (int) get_option( 'page_on_front' ) === (int) $post->ID ) {
		return false;
	}
	return $use_block_editor;
}
add_filter( 'use_block_editor_for_post', 'yorucode_front_page_classic_editor', 10, 2 );

/**
 * トップページの編集画面に案内を出す
 *
 * @param WP_Post $post 投稿.
 */
function yorucode_front_page_notice( $post ) {
	if ( (int) get_option( 'page_on_front' ) !== (int) $post->ID ) {
		return;
	}
	echo '<div class="notice notice-info inline" style="margin:16px 0 0"><p>このページでは、ファーストビューの文章・料金の説明文・予約フォームを設定します。カリキュラムや受講生の声などは、左のメニューからそれぞれ編集してください。</p></div>';
}
add_action( 'edit_form_after_title', 'yorucode_front_page_notice' );
