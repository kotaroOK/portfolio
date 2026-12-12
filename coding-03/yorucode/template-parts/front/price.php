<?php
/**
 * 料金プラン（カスタム投稿 plan）
 *
 * @package yorucode
 */

$plans = yorucode_get_items( 'plan' );
if ( ! $plans ) {
	return;
}
?>
<section class="price section section--soft" id="price">
	<div class="container">
		<?php yorucode_section_title( 'Price', '料金プラン' ); ?>
		<p class="section-lead"><?php yorucode_the_multiline( yorucode_front_field( 'price_lead' ) ); ?></p>

		<div class="price__plans">
			<?php foreach ( $plans as $plan ) : ?>
				<?php
				$recommend = (bool) yorucode_field( 'plan_recommend', $plan->ID );
				$badge     = yorucode_field( 'plan_badge', $plan->ID );
				$target    = yorucode_field( 'plan_target', $plan->ID );
				$price     = yorucode_field( 'plan_price', $plan->ID );
				$unit      = yorucode_field( 'plan_price_unit', $plan->ID );
				$note      = yorucode_field( 'plan_price_note', $plan->ID );
				$yes       = yorucode_lines( yorucode_field( 'plan_features_yes', $plan->ID ) );
				$no        = yorucode_lines( yorucode_field( 'plan_features_no', $plan->ID ) );
				?>
				<article class="plan<?php echo $recommend ? ' plan--recommend' : ''; ?> js-fade">
					<?php if ( $recommend ) : ?>
						<p class="plan__badge"><?php echo esc_html( $badge ? $badge : 'おすすめ' ); ?></p>
					<?php endif; ?>
					<h3 class="plan__name"><?php echo esc_html( get_the_title( $plan ) ); ?></h3>
					<?php if ( $target ) : ?>
						<p class="plan__target"><?php echo esc_html( $target ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== (string) $price ) : ?>
						<p class="plan__price"><span class="plan__price-num"><?php echo esc_html( yorucode_format_price( $price ) ); ?></span>円<?php if ( $unit ) : ?><span class="plan__price-unit"><?php echo esc_html( $unit ); ?></span><?php endif; ?></p>
					<?php endif; ?>
					<?php if ( $note ) : ?>
						<p class="plan__price-note"><?php echo esc_html( $note ); ?></p>
					<?php endif; ?>
					<?php if ( $yes || $no ) : ?>
						<ul class="plan__features">
							<?php foreach ( $yes as $feature ) : ?>
								<li class="is-yes"><?php echo esc_html( $feature ); ?></li>
							<?php endforeach; ?>
							<?php foreach ( $no as $feature ) : ?>
								<li class="is-no"><?php echo esc_html( $feature ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
		<div class="section-cta">
			<a class="button button--large" href="#counseling">無料カウンセリングを予約する</a>
		</div>
	</div>
</section>
