<?php
/**
 * テーマの基本設定と、CSS・JavaScriptの読み込み
 *
 * @package yorucode
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * テーマの機能を有効にする
 */
function yorucode_setup() {
	add_theme_support( 'title-tag' );          // <title> はWordPressに出力させる
	add_theme_support( 'post-thumbnails' );    // アイキャッチ（受講生・講師の写真にも使う）
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );

	// 受講生・講師の写真用（正方形に切り抜く）
	add_image_size( 'yorucode-avatar', 240, 240, true );

	register_nav_menus(
		array(
			'header' => 'ヘッダーメニュー（PC）',
			'footer' => 'フッターのリンク',
		)
	);
}
add_action( 'after_setup_theme', 'yorucode_setup' );

/**
 * CSS・JavaScriptの読み込み
 */
function yorucode_enqueue_assets() {
	$uri = get_template_directory_uri();

	wp_enqueue_style(
		'yorucode-fonts',
		'https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700&family=Poppins:wght@600;700&display=swap',
		array(),
		null // Google Fontsはバージョン番号を付けない
	);
	wp_enqueue_style( 'yorucode-reset', $uri . '/assets/css/reset.css', array(), YORUCODE_VERSION );
	wp_enqueue_style( 'yorucode-style', $uri . '/assets/css/style.css', array( 'yorucode-reset' ), YORUCODE_VERSION );

	wp_enqueue_script(
		'yorucode-main',
		$uri . '/assets/js/main.js',
		array(),
		YORUCODE_VERSION,
		array(
			'strategy'  => 'defer',
			'in_footer' => false,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'yorucode_enqueue_assets' );

/**
 * Google Fontsへの事前接続
 *
 * @param array  $urls          URLの一覧.
 * @param string $relation_type 関係の種類.
 * @return array
 */
function yorucode_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'yorucode_resource_hints', 10, 2 );

/**
 * 架空サービスの作例のため、検索結果に出さない（noindex）
 *
 * @param array $robots robotsの設定.
 * @return array
 */
function yorucode_robots( $robots ) {
	$robots['noindex']  = true;
	$robots['nofollow'] = true;
	return $robots;
}
add_filter( 'wp_robots', 'yorucode_robots' );

/**
 * description・OGP・ファビコン
 *
 * SEO用のプラグイン（SEO SIMPLE PACKなど）を入れた場合は、そちらに任せて出力しない。
 */
function yorucode_head_meta() {
	// ファビコン：管理画面で「サイトアイコン」が設定されていなければテーマのものを使う
	if ( ! has_site_icon() ) {
		printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( get_template_directory_uri() . '/assets/images/favicon.svg' ) );
	}

	if ( defined( 'SEO_SIMPLE_PACK_VERSION' ) || defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) ) {
		return;
	}

	if ( is_singular() && ! is_front_page() ) {
		$description = wp_strip_all_tags( get_the_excerpt() );
		$url         = get_permalink();
	} else {
		$description = get_bloginfo( 'description' );
		$url         = is_front_page() ? home_url( '/' ) : '';
	}
	$title = wp_get_document_title();

	if ( $description ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $description ) );
	}
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	printf( '<meta property="og:type" content="%s">' . "\n", is_front_page() ? 'website' : 'article' );
	if ( $url ) {
		printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
	}
	printf( '<meta property="og:image" content="%s">' . "\n", esc_url( get_template_directory_uri() . '/assets/images/ogp.jpg' ) );
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}
add_action( 'wp_head', 'yorucode_head_meta', 5 );

/**
 * お知らせの抜粋の長さと末尾
 */
add_filter(
	'excerpt_length',
	function () {
		return 60;
	}
);
add_filter(
	'excerpt_more',
	function () {
		return '…';
	}
);

/**
 * Contact Form 7：フォームのHTMLに自動で<p>や<br>を足さない（テーマのレイアウトを使うため）
 */
add_filter( 'wpcf7_autop_or_not', '__return_false' );
