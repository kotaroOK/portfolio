<?php
/**
 * 受講生の声（カスタム投稿 voice）
 *
 * スライダーのドットは件数に合わせてJavaScriptで作るので、何件でも動く。
 *
 * @package yorucode
 */

$voices = yorucode_get_items( 'voice' );
if ( ! $voices ) {
	return;
}
?>
<section class="voice section section--soft" id="voice">
	<div class="container">
		<?php yorucode_section_title( 'Voice', '受講生の声' ); ?>
		<p class="voice__notice">※掲載している受講生の声は、作例用の架空のものです。</p>

		<div class="voice__slider" data-slider>
			<ul class="voice__list" data-slider-track>
				<?php foreach ( $voices as $voice ) : ?>
					<?php
					$meta   = yorucode_field( 'voice_meta', $voice->ID );
					$before = yorucode_field( 'voice_before', $voice->ID );
					$after  = yorucode_field( 'voice_after', $voice->ID );
					?>
					<li class="voice-card">
						<div class="voice-card__head">
							<?php yorucode_the_photo( $voice->ID, 'voice-card__img', 72 ); ?>
							<p class="voice-card__name"><?php echo esc_html( get_the_title( $voice ) ); ?>
								<?php if ( $meta ) : ?>
									<span class="voice-card__meta"><?php echo esc_html( $meta ); ?></span>
								<?php endif; ?>
							</p>
						</div>
						<?php if ( $before || $after ) : ?>
							<dl class="voice-card__change">
								<?php if ( $before ) : ?>
									<div class="voice-card__row"><dt>受講前</dt><dd><?php echo esc_html( $before ); ?></dd></div>
								<?php endif; ?>
								<?php if ( $after ) : ?>
									<div class="voice-card__row voice-card__row--after"><dt>受講後</dt><dd><?php echo esc_html( $after ); ?></dd></div>
								<?php endif; ?>
							</dl>
						<?php endif; ?>
						<p class="voice-card__comment"><?php yorucode_the_multiline( yorucode_field( 'voice_comment', $voice->ID ) ); ?></p>
					</li>
				<?php endforeach; ?>
			</ul>
			<div class="slider-nav" data-slider-nav>
				<button class="slider-nav__arrow slider-nav__arrow--prev" type="button" aria-label="前の受講生の声" data-slider-prev></button>
				<div class="slider-nav__dots" data-slider-dots></div>
				<button class="slider-nav__arrow slider-nav__arrow--next" type="button" aria-label="次の受講生の声" data-slider-next></button>
			</div>
		</div>
	</div>
</section>
