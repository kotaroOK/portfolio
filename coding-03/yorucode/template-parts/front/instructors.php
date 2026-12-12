<?php
/**
 * 講師紹介（カスタム投稿 instructor）
 *
 * @package yorucode
 */

$instructors = yorucode_get_items( 'instructor' );
if ( ! $instructors ) {
	return;
}
?>
<section class="instructors section" id="instructors">
	<div class="container">
		<?php yorucode_section_title( 'Instructors', 'あなたを担当する講師' ); ?>
		<p class="section-lead">講師は全員、Web制作やシステム開発の仕事を続けている現役のエンジニアです。<br><small>※講師名・経歴は作例用の架空のものです。</small></p>
		<ul class="instructors__list">
			<?php foreach ( $instructors as $instructor ) : ?>
				<?php
				$role = yorucode_field( 'instructor_role', $instructor->ID );
				$kana = yorucode_field( 'instructor_kana', $instructor->ID );
				?>
				<li class="instructor js-fade">
					<?php yorucode_the_photo( $instructor->ID, 'instructor__img', 120 ); ?>
					<?php if ( $role ) : ?>
						<p class="instructor__role"><?php echo esc_html( $role ); ?></p>
					<?php endif; ?>
					<h3 class="instructor__name"><?php echo esc_html( get_the_title( $instructor ) ); ?>
						<?php if ( $kana ) : ?>
							<span class="instructor__kana"><?php echo esc_html( $kana ); ?></span>
						<?php endif; ?>
					</h3>
					<p class="instructor__text"><?php yorucode_the_multiline( yorucode_field( 'instructor_profile', $instructor->ID ) ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
