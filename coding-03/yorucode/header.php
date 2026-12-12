<?php
/**
 * ヘッダー
 *
 * @package yorucode
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
	<a class="skip-link" href="#main">本文へスキップ</a>

	<?php get_template_part( 'template-parts/work-note' ); ?>

	<header class="header">
		<div class="header__inner">
			<a class="header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> トップへ">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.svg' ); ?>" alt="" width="32" height="32">
				<span class="header__logo-text"><?php bloginfo( 'name' ); ?></span>
			</a>
			<nav class="header__nav" aria-label="メインメニュー">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'header',
						'container'      => false,
						'menu_class'     => 'header__nav-list',
						'depth'          => 1,
						'fallback_cb'    => 'yorucode_header_nav_fallback',
					)
				);
				?>
			</nav>
			<a class="button button--small header__cta" href="<?php echo esc_url( yorucode_section_url( 'counseling' ) ); ?>"><span>無料相談<span class="u-pc">を予約</span></span></a>
		</div>
	</header>
