<?php
/**
 * カリキュラム（カスタム投稿 curriculum）
 *
 * 1件＝1か月分。登録した件数だけタブが並ぶ。
 *
 * @package yorucode
 */

$months = yorucode_get_items( 'curriculum' );
if ( ! $months ) {
	return;
}
?>
<section class="curriculum section" id="curriculum">
	<div class="container">
		<?php yorucode_section_title( 'Curriculum', '3か月で、自分のサイトを<br class="u-sp">公開するまで' ); ?>
		<p class="section-lead">1日1時間・週5日ほどの学習を目安に、月ごとにひとつずつ「つくれるもの」を増やしていきます。</p>

		<div class="tabs js-fade">
			<div class="tabs__list" role="tablist" aria-label="カリキュラムの月">
				<?php foreach ( $months as $i => $month ) : ?>
					<?php
					$n     = $i + 1;
					$label = yorucode_field( 'curriculum_label', $month->ID );
					?>
					<button class="tabs__tab<?php echo 0 === $i ? ' is-active' : ''; ?>" type="button" role="tab" id="curriculum-tab-<?php echo esc_attr( $n ); ?>" aria-controls="curriculum-panel-<?php echo esc_attr( $n ); ?>" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"<?php echo 0 === $i ? '' : ' tabindex="-1"'; ?>><?php echo esc_html( $label ? $label : $n . 'か月目' ); ?></button>
				<?php endforeach; ?>
			</div>

			<?php foreach ( $months as $i => $month ) : ?>
				<?php
				$n        = $i + 1;
				$label_en = yorucode_field( 'curriculum_label_en', $month->ID );
				$topics   = yorucode_lines( yorucode_field( 'curriculum_topics', $month->ID ) );
				$goal     = yorucode_field( 'curriculum_goal', $month->ID );
				?>
				<div class="tabs__panel curriculum-panel<?php echo 0 === $i ? ' is-active' : ''; ?>" role="tabpanel" id="curriculum-panel-<?php echo esc_attr( $n ); ?>" aria-labelledby="curriculum-tab-<?php echo esc_attr( $n ); ?>"<?php echo 0 === $i ? '' : ' hidden'; ?>>
					<?php if ( $label_en ) : ?>
						<p class="curriculum-panel__month" lang="en"><?php echo esc_html( $label_en ); ?></p>
					<?php endif; ?>
					<h3 class="curriculum-panel__title"><?php echo esc_html( get_the_title( $month ) ); ?></h3>
					<?php if ( $topics ) : ?>
						<ul class="curriculum-panel__topics">
							<?php foreach ( $topics as $topic ) : ?>
								<li><?php echo esc_html( $topic ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<?php if ( $goal ) : ?>
						<p class="curriculum-panel__goal"><span class="curriculum-panel__goal-label">完成するもの</span><?php echo esc_html( $goal ); ?></p>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
