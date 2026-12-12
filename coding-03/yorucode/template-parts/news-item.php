<?php
/**
 * お知らせ1件分（一覧・トップページ共通）
 *
 * @package yorucode
 */

$item     = isset( $args['post'] ) ? $args['post'] : get_post();
$category = yorucode_news_category( $item->ID );
?>
<li class="news-item">
	<a class="news-item__link" href="<?php echo esc_url( get_permalink( $item ) ); ?>">
		<time class="news-item__date" datetime="<?php echo esc_attr( get_the_date( 'Y-m-d', $item ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d', $item ) ); ?></time>
		<?php if ( $category ) : ?>
			<span class="news-item__cat"><?php echo esc_html( $category ); ?></span>
		<?php endif; ?>
		<span class="news-item__title"><?php echo esc_html( get_the_title( $item ) ); ?></span>
	</a>
</li>
