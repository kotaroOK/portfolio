<?php
/**
 * お知らせ一覧（「投稿ページ」に設定した固定ページ）
 *
 * カテゴリー別の一覧（archive.php）からも使う。
 *
 * @package yorucode
 */

get_header();

if ( is_category() ) {
	$page_title = single_cat_title( '', false );
} else {
	$page_title = 'お知らせ';
}
?>
	<main id="main" class="page-main">
		<?php
		get_template_part(
			'template-parts/page-header',
			null,
			array(
				'en'    => 'News',
				'title' => $page_title,
			)
		);
		?>
		<div class="page-body container container--narrow">
			<?php
			$categories = get_categories( array( 'hide_empty' => true ) );
			if ( count( $categories ) > 1 ) :
				?>
				<ul class="news-cats" aria-label="カテゴリーで絞り込む">
					<li><a class="news-cats__link<?php echo is_category() ? '' : ' is-current'; ?>" href="<?php echo esc_url( yorucode_news_url() ? yorucode_news_url() : home_url( '/' ) ); ?>"<?php echo is_category() ? '' : ' aria-current="page"'; ?>>すべて</a></li>
					<?php foreach ( $categories as $category ) : ?>
						<?php $current = is_category( $category->term_id ); ?>
						<li><a class="news-cats__link<?php echo $current ? ' is-current' : ''; ?>" href="<?php echo esc_url( get_category_link( $category ) ); ?>"<?php echo $current ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $category->name ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<?php if ( have_posts() ) : ?>
				<ul class="news-list">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/news-item' );
					endwhile;
					?>
				</ul>
				<?php
				the_posts_pagination(
					array(
						'mid_size'           => 1,
						'prev_text'          => '前へ',
						'next_text'          => '次へ',
						'screen_reader_text' => 'お知らせのページ送り',
						'class'              => 'pagination',
					)
				);
				?>
			<?php else : ?>
				<p class="page-empty">お知らせはまだありません。</p>
			<?php endif; ?>
		</div>
	</main>
<?php
get_footer();
