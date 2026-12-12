<?php
/**
 * 無料カウンセリング予約
 *
 * トップページの入力欄にContact Form 7のショートコードがあればそのフォームを、
 * なければ送信しないデモ用のフォーム（作例2と同じもの）を表示する。
 *
 * @package yorucode
 */

$shortcode = yorucode_front_field( 'form_shortcode' );
$use_cf7   = $shortcode && shortcode_exists( 'contact-form-7' ) && has_shortcode( $shortcode, 'contact-form-7' );
?>
<section class="counseling section" id="counseling">
	<div class="container container--narrow">
		<?php yorucode_section_title( 'Free Counseling', 'まずは無料カウンセリングで<br class="u-sp">話してみませんか', 'section-title--light' ); ?>
		<p class="section-lead section-lead--light">オンラインで30分。学習の進め方や、副業・転職について気軽に相談できます。</p>

		<?php if ( $use_cf7 ) : ?>
			<div class="form form--cf7">
				<?php echo do_shortcode( $shortcode ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- フォームのHTMLはContact Form 7が出力する ?>
			</div>
		<?php else : ?>
			<form class="form js-demo-form" novalidate>
				<div class="form__field">
					<label class="form__label" for="name">お名前<span class="form__required">必須</span></label>
					<input class="form__input" type="text" id="name" name="name" autocomplete="name" required aria-describedby="name-error">
					<p class="form__error" id="name-error" aria-live="polite"></p>
				</div>
				<div class="form__field">
					<label class="form__label" for="email">メールアドレス<span class="form__required">必須</span></label>
					<input class="form__input" type="email" id="email" name="email" autocomplete="email" required aria-describedby="email-error">
					<p class="form__error" id="email-error" aria-live="polite"></p>
				</div>
				<fieldset class="form__field">
					<legend class="form__label">第1希望の日時<span class="form__required">必須</span></legend>
					<div class="form__row">
						<div class="form__col">
							<label class="u-visually-hidden" for="date">希望日</label>
							<input class="form__input" type="date" id="date" name="date" required aria-describedby="date-error">
							<p class="form__error" id="date-error" aria-live="polite"></p>
						</div>
						<div class="form__col">
							<label class="u-visually-hidden" for="time">時間帯</label>
							<select class="form__input form__select" id="time" name="time" required aria-describedby="time-error">
								<option value="">時間帯を選択</option>
								<option>10〜13時</option>
								<option>13〜17時</option>
								<option>17〜20時</option>
								<option>20〜22時</option>
							</select>
							<p class="form__error" id="time-error" aria-live="polite"></p>
						</div>
					</div>
				</fieldset>
				<fieldset class="form__field" data-required-group>
					<legend class="form__label">今の状況<span class="form__required">必須</span></legend>
					<div class="form__choices">
						<label class="form__choice"><input type="radio" name="level" value="未経験" required>まったくの未経験</label>
						<label class="form__choice"><input type="radio" name="level" value="独学">独学で少し学んだ</label>
						<label class="form__choice"><input type="radio" name="level" value="仕事で">仕事で少し触れている</label>
					</div>
					<p class="form__error" aria-live="polite"></p>
				</fieldset>
				<fieldset class="form__field">
					<legend class="form__label">学ぶ目的<span class="form__optional">任意・複数選択可</span></legend>
					<div class="form__choices">
						<label class="form__choice"><input type="checkbox" name="purpose[]" value="副業">副業</label>
						<label class="form__choice"><input type="checkbox" name="purpose[]" value="転職">転職</label>
						<label class="form__choice"><input type="checkbox" name="purpose[]" value="今の仕事">今の仕事に活かす</label>
						<label class="form__choice"><input type="checkbox" name="purpose[]" value="趣味">趣味・教養</label>
					</div>
				</fieldset>
				<div class="form__field">
					<label class="form__label" for="message">相談したいこと<span class="form__optional">任意</span></label>
					<textarea class="form__input form__textarea" id="message" name="message" rows="4" placeholder="例：仕事が忙しい時期でも続けられるか知りたい"></textarea>
				</div>
				<div class="form__field form__field--agree">
					<label class="form__choice form__agree"><input type="checkbox" id="agree" name="agree" required aria-describedby="agree-error"><span><a href="#" class="js-dummy-link">プライバシーポリシー</a>に同意する</span></label>
					<p class="form__error" id="agree-error" aria-live="polite"></p>
				</div>
				<button class="button button--large form__submit" type="submit">無料カウンセリングを予約する</button>
				<p class="form__demo">※作例のため、実際には送信されません。</p>
			</form>

			<div class="form-done" tabindex="-1" hidden>
				<p class="form-done__title">ご予約ありがとうございます</p>
				<p class="form-done__text">24時間以内に、カウンセリング用のURLをメールでお送りします。</p>
				<p class="form__demo">※作例のため、実際には送信されていません。</p>
			</div>
		<?php endif; ?>
	</div>
</section>
