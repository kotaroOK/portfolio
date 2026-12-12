<?php
/**
 * ページが見つからないとき
 *
 * @package yorucode
 */

get_header();
?>
	<main id="main" class="page-main">
		<?php
		get_template_part(
			'template-parts/page-header',
			null,
			array(
				'en'    => '404 Not Found',
				'title' => 'ページが見つかりません',
			)
		);
		?>
		<div class="page-body container container--narrow not-found">
			<p>お探しのページは、移動したか削除された可能性があります。<br>お手数ですが、トップページからお探しください。</p>
			<p class="not-found__button"><a class="button button--large" href="<?php echo esc_url( home_url( '/' ) ); ?>">トップページへ戻る</a></p>
		</div>
	</main>
<?php
get_footer();
