<?php
/**
 * 下層ページの見出し帯
 *
 * @package yorucode
 */

$en    = isset( $args['en'] ) ? $args['en'] : '';
$title = isset( $args['title'] ) ? $args['title'] : '';
?>
<div class="page-header">
	<div class="container">
		<?php if ( $en ) : ?>
			<p class="page-header__en" lang="en"><?php echo esc_html( $en ); ?></p>
		<?php endif; ?>
		<h1 class="page-header__title"><?php echo esc_html( $title ); ?></h1>
	</div>
</div>
<nav class="breadcrumb container container--narrow" aria-label="パンくずリスト">
	<ol class="breadcrumb__list">
		<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">トップ</a></li>
		<?php if ( is_single() && yorucode_news_url() ) : ?>
			<li><a href="<?php echo esc_url( yorucode_news_url() ); ?>">お知らせ</a></li>
		<?php elseif ( is_category() && yorucode_news_url() ) : ?>
			<li><a href="<?php echo esc_url( yorucode_news_url() ); ?>">お知らせ</a></li>
		<?php endif; ?>
		<li aria-current="page"><?php echo esc_html( is_single() ? get_the_title() : $title ); ?></li>
	</ol>
</nav>
