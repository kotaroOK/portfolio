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

			<nav class="post-nav" aria-label="前後のお知らせ">
				<div class="post-nav__prev"><?php previous_post_link( '%link', '前のお知らせ' ); ?></div>
				<?php if ( yorucode_news_url() ) : ?>
					<a class="post-nav__list" href="<?php echo esc_url( yorucode_news_url() ); ?>">一覧へ戻る</a>
				<?php endif; ?>
				<div class="post-nav__next"><?php next_post_link( '%link', '次のお知らせ' ); ?></div>
			</nav>
		</article>

		<?php get_template_part( 'template-parts/cta' ); ?>
	</main>
<?php
get_footer();
