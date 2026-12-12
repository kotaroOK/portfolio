<?php
/**
 * トップページ（LP）
 *
 * セクションの順番とレイアウトは固定。中身は管理画面の入力欄とカスタム投稿から読み込む。
 * 各セクションは template-parts/front/ に分けてある。
 *
 * @package yorucode
 */

get_header();
?>
	<main id="main">
		<?php
		$sections = array(
			'hero',        // 1. ファーストビュー（トップページの入力欄）
			'news',        // 2. お知らせ（投稿の新着3件）
			'worries',     // 3. お悩み
			'reasons',     // 4. 選ばれる理由
			'curriculum',  // 5. カリキュラム（カスタム投稿 curriculum）
			'voice',       // 6. 受講生の声（カスタム投稿 voice）
			'instructors', // 7. 講師紹介（カスタム投稿 instructor）
			'price',       // 8. 料金プラン（カスタム投稿 plan）
			'flow',        // 9. 受講までの流れ
			'faq',         // 10. よくある質問（カスタム投稿 faq）
			'counseling',  // 11. 予約フォーム（Contact Form 7）
		);
		foreach ( $sections as $section ) {
			get_template_part( 'template-parts/front/' . $section );
		}
		?>
	</main>
<?php
get_footer();
