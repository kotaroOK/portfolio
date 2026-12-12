<?php
/**
 * ファーストビュー
 *
 * @package yorucode
 */

$hero_image = (int) yorucode_front_field( 'hero_image' );
$img_dir    = get_template_directory_uri() . '/assets/images/';
?>
<section class="hero" id="top">
	<?php if ( $hero_image ) : ?>
		<div class="hero__bg">
			<?php
			// 管理画面で写真を設定したとき（WordPressがサイズ違いの画像を自動で出し分ける）
			echo wp_get_attachment_image(
				$hero_image,
				'full',
				false,
				array(
					'alt'           => '',
					'sizes'         => '100vw',
					'fetchpriority' => 'high',
					'loading'       => false,
				)
			);
			?>
		</div>
	<?php else : ?>
		<?php // 初期の写真：Iewek Gnos / Unsplash（SPとPCで切り出しを変え、WebPとJPEGを出し分ける） ?>
		<picture class="hero__bg">
			<source media="(max-width: 767px)" srcset="<?php echo esc_url( $img_dir . 'hero-photo-sp.webp' ); ?>" type="image/webp">
			<source media="(max-width: 767px)" srcset="<?php echo esc_url( $img_dir . 'hero-photo-sp.jpg' ); ?>">
			<source srcset="<?php echo esc_url( $img_dir . 'hero-photo.webp' ); ?>" type="image/webp">
			<img src="<?php echo esc_url( $img_dir . 'hero-photo.jpg' ); ?>" alt="" width="1600" height="1200" fetchpriority="high">
		</picture>
	<?php endif; ?>
	<div class="hero__inner container">
		<div class="hero__body">
			<p class="hero__sub"><?php echo esc_html( yorucode_front_field( 'hero_sub' ) ); ?></p>
			<h1 class="hero__title"><?php echo esc_html( yorucode_front_field( 'hero_title_before' ) ); ?><br><span class="hero__title-em"><?php echo esc_html( yorucode_front_field( 'hero_title_em' ) ); ?></span><?php echo esc_html( yorucode_front_field( 'hero_title_after' ) ); ?></h1>
			<p class="hero__lead"><?php echo esc_html( yorucode_front_field( 'hero_lead' ) ); ?></p>
			<ul class="hero__points">
				<li class="hero__point"><span class="hero__point-label">受講期間</span><span class="hero__point-num">3<small>か月</small></span></li>
				<li class="hero__point"><span class="hero__point-label">マンツーマン面談</span><span class="hero__point-num"><small>週1回</small>60<small>分</small></span></li>
				<li class="hero__point"><span class="hero__point-label">チャット質問</span><span class="hero__point-num">9<small>〜</small>23<small>時</small></span></li>
			</ul>
			<div class="hero__cta">
				<a class="button button--large" href="#counseling">無料カウンセリングを予約する</a>
				<p class="hero__note"><?php echo esc_html( yorucode_front_field( 'hero_note' ) ); ?></p>
			</div>
		</div>
	</div>
</section>
