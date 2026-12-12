<?php
/**
 * 固定ページ（プライバシーポリシーなど）
 *
 * @package yorucode
 */

get_header();
the_post();
?>
	<main id="main" class="page-main">
		<?php get_template_part( 'template-parts/page-header', null, array( 'title' => get_the_title() ) ); ?>
		<div class="page-body container container--narrow">
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</div>
	</main>
<?php
get_footer();
