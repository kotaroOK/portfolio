<?php
/**
 * ヨルコード テーマの関数
 *
 * 役割ごとに inc/ 以下のファイルへ分けています。
 *
 * @package yorucode
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'YORUCODE_VERSION', '1.0.0' );

require_once get_template_directory() . '/inc/setup.php';          // テーマの基本設定・CSS/JSの読み込み
require_once get_template_directory() . '/inc/post-types.php';     // カスタム投稿タイプ
require_once get_template_directory() . '/inc/fields.php';         // 入力欄（ACF）の値の取り出し
require_once get_template_directory() . '/inc/template-tags.php';  // テンプレート用の関数
require_once get_template_directory() . '/inc/admin.php';          // 管理画面の使いやすさの調整
require_once get_template_directory() . '/inc/demo-content.php';   // デモ用の初期データ
