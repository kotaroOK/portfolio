<?php
/**
 * よくある質問（カスタム投稿 faq）
 *
 * @package yorucode
 */

$faqs = yorucode_get_items( 'faq' );
if ( ! $faqs ) {
	return;
}
?>
<section class="faq section section--soft" id="faq">
	<div class="container container--narrow">
		<?php yorucode_section_title( 'FAQ', 'よくある質問' ); ?>
		<div class="faq__list">
			<?php foreach ( $faqs as $faq ) : ?>
				<details class="faq-item">
					<summary class="faq-item__q"><?php echo esc_html( get_the_title( $faq ) ); ?></summary>
					<div class="faq-item__a"><p><?php yorucode_the_multiline( yorucode_field( 'faq_answer', $faq->ID ) ); ?></p></div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
