<?php
/**
 * 入力欄（Advanced Custom Fields）の値を取り出す
 *
 * 入力欄の定義は acf-json/ に置いたJSONから自動で読み込まれる（ACFのローカルJSON）。
 * ACFは無料版で使える機能（テキスト・テキストエリア・数値・画像・真偽値）だけにしている。
 *
 * ACFが停止されていても表側が壊れないよう、値は get_post_meta() でも読めるようにしてある
 * （ACFは入力された値を通常のカスタムフィールドとして保存するため）。
 *
 * @package yorucode
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 入力欄の値を取得する（整形前の値）
 *
 * @param string   $name    フィールド名.
 * @param int|null $post_id 投稿ID。省略時は現在の投稿.
 * @return mixed
 */
function yorucode_field( $name, $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( ! $post_id ) {
		return '';
	}
	if ( function_exists( 'get_field' ) ) {
		$value = get_field( $name, $post_id, false );
	} else {
		$value = get_post_meta( $post_id, $name, true );
	}
	return is_string( $value ) ? trim( $value ) : $value;
}

/**
 * テキストエリアの値を1行ずつの配列にする（「1行に1項目」の入力欄用）
 *
 * @param string $text テキスト.
 * @return string[]
 */
function yorucode_lines( $text ) {
	if ( ! is_string( $text ) || '' === $text ) {
		return array();
	}
	$lines = array_map( 'trim', preg_split( '/\R/u', $text ) );
	return array_values( array_filter( $lines, 'strlen' ) );
}

/**
 * トップページ用の入力欄の初期値
 *
 * 管理画面で空欄のときはこの文言を表示する（入力し忘れてもLPが崩れないように）。
 *
 * @return array
 */
function yorucode_front_defaults() {
	return array(
		'hero_sub'          => '社会人のためのオンラインプログラミングスクール',
		'hero_title_before' => '仕事終わりの1時間で、',
		'hero_title_em'     => '「つくれる人」',
		'hero_title_after'  => 'になる。',
		'hero_lead'         => '現役エンジニアがマンツーマンで伴走。3か月でWordPressのサイトを1つ完成させ、副業や転職につながる力を身につけます。',
		'hero_note'         => 'オンライン30分・無理な勧誘はしません',
		'price_lead'        => "どちらのプランも入学金33,000円（税込）がかかります。\n迷ったら、無料カウンセリングで生活リズムに合うほうを一緒に選びましょう。",
		'form_shortcode'    => '',
	);
}

/**
 * トップページ（固定ページ）の入力欄の値を取得する
 *
 * @param string $name フィールド名.
 * @return string
 */
function yorucode_front_field( $name ) {
	$defaults = yorucode_front_defaults();
	$front_id = (int) get_option( 'page_on_front' );
	$value    = $front_id ? yorucode_field( $name, $front_id ) : '';

	if ( '' === $value || null === $value || false === $value ) {
		return isset( $defaults[ $name ] ) ? $defaults[ $name ] : '';
	}
	return $value;
}
