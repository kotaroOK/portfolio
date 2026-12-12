<?php
/**
 * お知らせ（新着3件）
 *
 * @package yorucode
 */

$news = get_posts(
	array(
		'post_type'      => 'post',
		'posts_per_page' => 3,
		'no_found_rows'  => true,
	)
);
if ( ! $news ) {
	return;
}
?>
<section class="news-strip" id="news" aria-labelledby="news-title">
	<div class="news-strip__inner container">
		<h2 class="news-strip__title" id="news-title"><span lang="en">News</span>お知らせ</h2>
		<ul class="news-list news-list--compact">
			<?php foreach ( $news as $item ) : ?>
				<?php get_template_part( 'template-parts/news-item', null, array( 'post' => $item ) ); ?>
			<?php endforeach; ?>
		</ul>
		<?php if ( yorucode_news_url() ) : ?>
			<a class="news-strip__more" href="<?php echo esc_url( yorucode_news_url() ); ?>">お知らせ一覧</a>
		<?php endif; ?>
	</div>
</section>
