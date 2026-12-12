<?php
/**
 * カスタム投稿タイプ
 *
 * LPのうち、件数や内容が変わるパーツを1件ずつ管理できるようにする。
 * どれもLPの中に表示するだけなので、個別ページは作らない（public = false）。
 * 並び順は「表示順」（menu_order）の小さい順。
 *
 * @package yorucode
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * テーマで使うカスタム投稿タイプの一覧
 *
 * @return array 投稿タイプ名 => 設定
 */
function yorucode_post_type_definitions() {
	return array(
		'curriculum' => array(
			'label'       => 'カリキュラム',
			'item'        => '月',
			'icon'        => 'dashicons-welcome-learn-more',
			'position'    => 21,
			'placeholder' => 'その月のテーマ（例：Webページの基本）',
		),
		'voice'      => array(
			'label'       => '受講生の声',
			'item'        => '受講生の声',
			'icon'        => 'dashicons-format-quote',
			'position'    => 22,
			'placeholder' => '受講生の名前（例：Aさん）',
		),
		'instructor' => array(
			'label'       => '講師',
			'item'        => '講師',
			'icon'        => 'dashicons-groups',
			'position'    => 23,
			'placeholder' => '講師の名前（例：佐藤 遥）',
		),
		'plan'       => array(
			'label'       => '料金プラン',
			'item'        => 'プラン',
			'icon'        => 'dashicons-tag',
			'position'    => 24,
			'placeholder' => 'プラン名（例：3か月集中コース）',
		),
		'faq'        => array(
			'label'       => 'よくある質問',
			'item'        => '質問',
			'icon'        => 'dashicons-editor-help',
			'position'    => 25,
			'placeholder' => '質問（例：パソコンが苦手でも大丈夫ですか？）',
		),
	);
}

/**
 * カスタム投稿タイプを登録する
 */
function yorucode_register_post_types() {
	foreach ( yorucode_post_type_definitions() as $post_type => $def ) {
		$supports = array( 'title', 'page-attributes' );
		if ( in_array( $post_type, array( 'voice', 'instructor' ), true ) ) {
			$supports[] = 'thumbnail'; // 写真はアイキャッチ画像で登録する
		}

		register_post_type(
			$post_type,
			array(
				'labels'              => array(
					'name'                  => $def['label'],
					'singular_name'         => $def['item'],
					'menu_name'             => $def['label'],
					'all_items'             => $def['label'] . 'の一覧',
					'add_new'               => '新規追加',
					'add_new_item'          => $def['item'] . 'を追加',
					'edit_item'             => $def['item'] . 'を編集',
					'new_item'              => '新しい' . $def['item'],
					'search_items'          => $def['item'] . 'を検索',
					'not_found'             => $def['item'] . 'はまだありません',
					'not_found_in_trash'    => 'ゴミ箱に' . $def['item'] . 'はありません',
					'featured_image'        => '写真',
					'set_featured_image'    => '写真を設定',
					'remove_featured_image' => '写真を削除',
					'use_featured_image'    => '写真として使う',
					'item_updated'          => $def['item'] . 'を更新しました。',
					'item_published'        => $def['item'] . 'を公開しました。',
					'attributes'            => '表示順',
				),
				'public'              => false,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_rest'        => false, // 入力欄だけのシンプルな編集画面にする
				'exclude_from_search' => true,
				'has_archive'         => false,
				'rewrite'             => false,
				'menu_position'       => $def['position'],
				'menu_icon'           => $def['icon'],
				'supports'            => $supports,
			)
		);
	}
}
add_action( 'init', 'yorucode_register_post_types' );

/**
 * タイトル欄のプレースホルダーを投稿タイプごとに変える
 *
 * @param string  $text 既定の文言.
 * @param WP_Post $post 投稿.
 * @return string
 */
function yorucode_title_placeholder( $text, $post ) {
	$defs = yorucode_post_type_definitions();
	return isset( $defs[ $post->post_type ] ) ? $defs[ $post->post_type ]['placeholder'] : $text;
}
add_filter( 'enter_title_here', 'yorucode_title_placeholder', 10, 2 );

/**
 * 公開中の項目を表示順に取得する
 *
 * @param string $post_type 投稿タイプ.
 * @return WP_Post[]
 */
function yorucode_get_items( $post_type ) {
	return get_posts(
		array(
			'post_type'        => $post_type,
			'post_status'      => 'publish',
			'posts_per_page'   => 50,
			'orderby'          => array(
				'menu_order' => 'ASC',
				'date'       => 'ASC',
			),
			'no_found_rows'    => true,
			'suppress_filters' => false,
		)
	);
}
