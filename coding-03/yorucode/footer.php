<?php
/**
 * フッター
 *
 * @package yorucode
 */

?>
	<footer class="footer">
		<div class="footer__inner container">
			<p class="footer__logo"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.svg' ); ?>" alt="" width="28" height="28"><?php bloginfo( 'name' ); ?><span lang="en">YORU CODE</span></p>
			<?php
			if ( has_nav_menu( 'footer' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'footer__links',
						'depth'          => 1,
					)
				);
			} else {
				$privacy_url = get_privacy_policy_url();
				echo '<ul class="footer__links">';
				if ( yorucode_news_url() ) {
					printf( '<li><a href="%s">お知らせ</a></li>', esc_url( yorucode_news_url() ) );
				}
				if ( $privacy_url ) {
					printf( '<li><a href="%s">プライバシーポリシー</a></li>', esc_url( $privacy_url ) );
				}
				echo '</ul>';
			}
			?>
			<p class="footer__notice">このサイトはポートフォリオ用の作例です。ヨルコードは架空のサービスで、実在の団体・人物とは関係ありません。</p>
			<p class="footer__copy"><small lang="en">&copy; YORU CODE (fictional)</small></p>
		</div>
	</footer>

	<?php if ( is_front_page() ) : ?>
		<div class="fixed-cta">
			<a class="button fixed-cta__button" href="#counseling">無料カウンセリングを予約する<span class="fixed-cta__sub">オンライン30分</span></a>
		</div>
	<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
