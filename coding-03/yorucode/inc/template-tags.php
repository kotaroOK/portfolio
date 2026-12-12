<?php
/**
 * テンプレートで使う関数
 *
 * @package yorucode
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ページ内リンクのURL
 *
 * トップページではそのまま「#id」、お知らせなど別のページではトップページの該当箇所へ飛ばす。
 *
 * @param string $id セクションのid.
 * @return string
 */
function yorucode_section_url( $id ) {
	return is_front_page() ? '#' . $id : home_url( '/#' . $id );
}

/**
 * ヘッダーメニューが未設定のときに表示する項目
 *
 * @return array id => 表示名
 */
function yorucode_default_nav_items() {
	return array(
		'reasons'    => '選ばれる理由',
		'curriculum' => 'カリキュラム',
		'voice'      => '受講生の声',
		'price'      => '料金',
		'faq'        => 'よくある質問',
	);
}

/**
 * ヘッダーメニューの代わり（メニュー未設定時）
 */
function yorucode_header_nav_fallback() {
	echo '<ul class="header__nav-list">';
	foreach ( yorucode_default_nav_items() as $id => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( yorucode_section_url( $id ) ), esc_html( $label ) );
	}
	$news_url = yorucode_news_url();
	if ( $news_url ) {
		printf( '<li><a href="%s">お知らせ</a></li>', esc_url( $news_url ) );
	}
	echo '</ul>';
}

/**
 * お知らせ一覧のURL（「投稿ページ」に設定した固定ページ）
 *
 * @return string 未設定なら空文字.
 */
function yorucode_news_url() {
	$page_for_posts = (int) get_option( 'page_for_posts' );
	return $page_for_posts ? get_permalink( $page_for_posts ) : '';
}

/**
 * 受講生・講師の写真を表示する
 *
 * アイキャッチ画像がなければ、テーマに入っている仮の画像を表示する。
 * 名前がすぐ隣に書かれているので、写真の alt は空にする。
 *
 * @param int    $post_id 投稿ID.
 * @param string $class   img要素のclass.
 * @param int    $size    表示サイズ（px）.
 */
function yorucode_the_photo( $post_id, $class, $size ) {
	if ( has_post_thumbnail( $post_id ) ) {
		echo get_the_post_thumbnail(
			$post_id,
			'yorucode-avatar',
			array(
				'class'   => $class,
				'alt'     => '',
				'width'   => $size,
				'height'  => $size,
				'loading' => 'lazy',
			)
		);
		return;
	}
	printf(
		'<img class="%s" src="%s" alt="" width="%d" height="%d" loading="lazy">',
		esc_attr( $class ),
		esc_url( get_template_directory_uri() . '/assets/images/avatar.svg' ),
		(int) $size,
		(int) $size
	);
}

/**
 * 改行を<br>にして出力する（エスケープ済み）
 *
 * @param string $text テキスト.
 */
function yorucode_the_multiline( $text ) {
	echo nl2br( esc_html( $text ), false );
}

/**
 * 金額を3桁区切りにする
 *
 * @param mixed $price 金額.
 * @return string
 */
function yorucode_format_price( $price ) {
	$number = (int) preg_replace( '/[^0-9]/', '', (string) $price );
	return number_format( $number );
}

/**
 * セクションの見出し
 *
 * @param string $en   英字の小見出し.
 * @param string $html 見出し（<br>などを含む。呼び出し側で固定の文字列だけを渡す）.
 * @param string $mod  追加のclass.
 */
function yorucode_section_title( $en, $html, $mod = '' ) {
	printf(
		'<h2 class="section-title%s"><span class="section-title__en" lang="en">%s</span>%s</h2>',
		$mod ? ' ' . esc_attr( $mod ) : '',
		esc_html( $en ),
		wp_kses( $html, array( 'br' => array( 'class' => true ) ) )
	);
}

/**
 * お知らせのカテゴリー名（最初の1つ）
 *
 * @param int $post_id 投稿ID.
 * @return string
 */
function yorucode_news_category( $post_id ) {
	$cats = get_the_category( $post_id );
	return $cats ? $cats[0]->name : '';
}
