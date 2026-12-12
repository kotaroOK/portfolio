<?php
/**
 * お知らせの詳細
 *
 * @package yorucode
 */

get_header();
the_post();
$category = yorucode_news_category( get_the_ID() );
?>
	<main id="main" class="page-main">
		<?php
		get_template_part(
			'template-parts/page-header',
			null,
			array(
				'en'    => 'News',
				'title' => 'お知らせ',
			)
		);
		?>
		<article class="page-body container container--narrow">
			<header class="entry-header">
				<p class="entry-header__meta">
					<time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time>
					<?php if ( $category ) : ?>
						<span class="news-item__cat"><?php echo esc_html( $category ); ?></span>
					<?php endif; ?>
				</p>
				<h2 class="entry-header__title"><?php the_title(); ?></h2>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="entry-thumbnail"><?php the_post_thumbnail( 'large' ); ?></figure>
			<?php endif; ?>
			<div class="entry-content">
				<?php the_content(); ?>
			</div>

			<?php if ( yorucode_news_url() ) : ?>
				<p class="post-back"><a class="post-back__link" href="<?php echo esc_url( yorucode_news_url() ); ?>">お知らせ一覧へ戻る</a></p>
			<?php endif; ?>
		</article>

		<?php get_template_part( 'template-parts/cta' ); ?>
	</main>
<?php
get_footer();
