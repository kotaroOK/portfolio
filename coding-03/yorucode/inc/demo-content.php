<?php
/**
 * デモ用の初期データ
 *
 * 作例2のLPと同じ内容を、カスタム投稿・入力欄・お知らせとして登録する。
 * WordPress Playgroundのデモ（coding-03/blueprint.json）から呼び出している。
 * WP-CLIなら次のコマンドで実行できる：
 *   wp eval 'yorucode_import_demo_content();'
 *
 * 一度実行すると、二度目以降は何もしない。
 *
 * @package yorucode
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * デモ用の初期データを登録する
 *
 * @return bool 登録したら true.
 */
function yorucode_import_demo_content() {
	if ( get_option( 'yorucode_demo_imported' ) ) {
		return false;
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/post.php';

	// ---------- サイトの基本設定 ----------
	update_option( 'blogname', 'ヨルコード' );
	update_option( 'blogdescription', '仕事終わりの1時間で、「つくれる人」になる。現役エンジニアのマンツーマン指導で、3か月でWordPressのサイトを1つ完成させるオンラインプログラミングスクールです。' );

	// WordPressの初期投稿・サンプルページは使わないので下書きに戻す
	foreach ( array( 'hello-world' => 'post', 'sample-page' => 'page' ) as $slug => $type ) {
		$sample = get_page_by_path( $slug, OBJECT, $type );
		if ( $sample ) {
			wp_update_post(
				array(
					'ID'          => $sample->ID,
					'post_status' => 'draft',
				)
			);
		}
	}

	// ---------- 固定ページ（トップ・お知らせ・プライバシーポリシー） ----------
	$front_id = yorucode_demo_insert(
		array(
			'post_type'  => 'page',
			'post_title' => 'トップページ',
			'post_name'  => 'top',
		)
	);
	$news_id  = yorucode_demo_insert(
		array(
			'post_type'  => 'page',
			'post_title' => 'お知らせ',
			'post_name'  => 'news',
		)
	);
	// プライバシーポリシーは、WordPressが最初に作る下書きがあればそれを使う
	$privacy_id   = (int) get_option( 'wp_page_for_privacy_policy' );
	$privacy_args = array(
		'post_type'    => 'page',
		'post_title'   => 'プライバシーポリシー',
		'post_name'    => 'privacy-policy',
		'post_status'  => 'publish',
		'post_content' => "<!-- wp:paragraph -->\n<p>このサイトはポートフォリオ用の作例です。予約フォームに入力された内容は送信・保存されません。</p>\n<!-- /wp:paragraph -->",
	);
	if ( $privacy_id && get_post( $privacy_id ) ) {
		$privacy_args['ID'] = $privacy_id;
		wp_update_post( wp_slash( $privacy_args ) );
	} else {
		$privacy_id = yorucode_demo_insert( $privacy_args );
	}
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $front_id );
	update_option( 'page_for_posts', $news_id );
	update_option( 'wp_page_for_privacy_policy', $privacy_id );

	// ---------- 予約フォーム（Contact Form 7） ----------
	$form_shortcode = yorucode_demo_create_form();

	// ---------- トップページの入力欄 ----------
	$front_fields                   = yorucode_front_defaults();
	$front_fields['form_shortcode'] = $form_shortcode;
	yorucode_demo_fields( $front_id, $front_fields );

	// ---------- カリキュラム ----------
	$curriculum = array(
		array( 'Webページの基本', '1か月目', 'Month 1', "HTMLとCSSの書き方\n画像や文字のレイアウト\nChromeの検証ツールの使い方", '自己紹介ページ' ),
		array( 'スマホ対応と動き', '2か月目', 'Month 2', "レスポンシブ（スマホ・PCで見た目を切り替える）\nJavaScriptでのメニューやスライダー\nGitでのファイル管理", '架空のお店のLP' ),
		array( 'WordPressと公開', '3か月目', 'Month 3', "WordPressのテーマ作成\nお知らせの更新機能\nサーバーへの公開\nポートフォリオと提案文の作り方", '自分のポートフォリオサイト' ),
	);
	foreach ( $curriculum as $i => $row ) {
		$id = yorucode_demo_insert(
			array(
				'post_type'  => 'curriculum',
				'post_title' => $row[0],
				'menu_order' => $i + 1,
			)
		);
		yorucode_demo_fields(
			$id,
			array(
				'curriculum_label'    => $row[1],
				'curriculum_label_en' => $row[2],
				'curriculum_topics'   => $row[3],
				'curriculum_goal'     => $row[4],
			)
		);
	}

	// ---------- 受講生の声 ----------
	$voices = array(
		array( 'Aさん', '32歳・営業職', '本を買ってHTMLを始めたが、2週間で止まっていた', '知人のカフェのサイトを制作。今は週末に小さな案件を受けています', '仕事の後は集中力が残っていない日もありましたが、面談で「今週はここまで」と区切ってもらえたので、無理なく続けられました。' ),
		array( 'Bさん', '28歳・事務職', '社内のホームページ更新を頼まれても、どこを触ればいいかわからなかった', '社内サイトの更新を任されるように。Web担当への異動を希望中', '質問するとエラーの直し方だけでなく、なぜ起きたのかまで教えてもらえました。自分で調べる力がついたと思います。' ),
		array( 'Cさん', '38歳・製造業', '未経験からの転職は年齢的に難しいと思い込んでいた', 'ポートフォリオを持って転職活動を始め、Web制作会社の選考に進んでいます', '3か月目に作ったサイトを面接で見せられたのが大きかったです。何ができるかを言葉ではなく作品で伝えられました。' ),
	);
	foreach ( $voices as $i => $row ) {
		$id = yorucode_demo_insert(
			array(
				'post_type'  => 'voice',
				'post_title' => $row[0],
				'menu_order' => $i + 1,
			)
		);
		yorucode_demo_fields(
			$id,
			array(
				'voice_meta'    => $row[1],
				'voice_before'  => $row[2],
				'voice_after'   => $row[3],
				'voice_comment' => $row[4],
			)
		);
		yorucode_demo_thumbnail( $id, sprintf( 'voice-%02d.png', $i + 1 ) );
	}

	// ---------- 講師 ----------
	$instructors = array(
		array( '佐藤 遥', 'さとう はるか', 'フロントエンドエンジニア／指導歴4年', '制作会社でコーポレートサイトやLPのコーディングを担当。「わからないところを言葉にする」お手伝いを大切にしています。' ),
		array( '高橋 拓海', 'たかはし たくみ', 'WordPressエンジニア／指導歴3年', 'フリーランスとして中小企業のWordPressサイトを多数制作。副業の始め方や案件の選び方も相談にのります。' ),
		array( '中村 理沙', 'なかむら りさ', 'Webエンジニア／指導歴2年', '事務職から独学でエンジニアに転職。仕事と学習を両立するスケジュールの立て方を一緒に考えます。' ),
	);
	foreach ( $instructors as $i => $row ) {
		$id = yorucode_demo_insert(
			array(
				'post_type'  => 'instructor',
				'post_title' => $row[0],
				'menu_order' => $i + 1,
			)
		);
		yorucode_demo_fields(
			$id,
			array(
				'instructor_kana'    => $row[1],
				'instructor_role'    => $row[2],
				'instructor_profile' => $row[3],
			)
		);
		yorucode_demo_thumbnail( $id, sprintf( 'instructor-%02d.png', $i + 1 ) );
	}

	// ---------- 料金プラン ----------
	$plans = array(
		array(
			'title'  => '3か月集中コース',
			'fields' => array(
				'plan_recommend'    => '1',
				'plan_badge'        => 'おすすめ',
				'plan_target'       => '3か月で一気に形にしたい人に',
				'plan_price'        => '264000',
				'plan_price_unit'   => '（税込・一括）',
				'plan_price_note'   => '分割払いもできます',
				'plan_features_yes' => "マンツーマン面談 週1回・60分\nチャット質問（毎日9〜23時）\nカリキュラム（3か月分）\nポートフォリオ添削\n副業・転職の相談",
				'plan_features_no'  => '',
			),
		),
		array(
			'title'  => 'じっくり月額プラン',
			'fields' => array(
				'plan_recommend'    => '0',
				'plan_badge'        => '',
				'plan_target'       => '忙しい時期があり、ペースを自分で決めたい人に',
				'plan_price'        => '44000',
				'plan_price_unit'   => '（税込）／月',
				'plan_price_note'   => '1か月単位で解約できます',
				'plan_features_yes' => "マンツーマン面談 月2回・60分\nチャット質問（毎日9〜23時）\nカリキュラム（自分のペースで）",
				'plan_features_no'  => "ポートフォリオ添削\n副業・転職の相談",
			),
		),
	);
	foreach ( $plans as $i => $plan ) {
		$id = yorucode_demo_insert(
			array(
				'post_type'  => 'plan',
				'post_title' => $plan['title'],
				'menu_order' => $i + 1,
			)
		);
		yorucode_demo_fields( $id, $plan['fields'] );
	}

	// ---------- よくある質問 ----------
	$faqs = array(
		array( 'パソコンが苦手でも大丈夫ですか？', 'ファイルの保存やコピー＆ペーストができれば大丈夫です。必要なソフトのインストールも、初回の面談で一緒に進めます。' ),
		array( '1日どのくらい勉強すればいいですか？', '1日1時間・週5日ほどが目安です。忙しい週は面談で量を調整できます。' ),
		array( 'MacとWindows、どちらでも受講できますか？', 'どちらでも受講できます。2018年以降に発売されたパソコンをおすすめしています。' ),
		array( '面談の日時は変更できますか？', '前日の20時までなら、チャットで変更できます。' ),
		array( '受講すれば必ず副業で稼げますか？', '収入をお約束することはできません。そのかわり、案件に応募するときに見せられる作品づくりと、提案文の書き方までサポートします。' ),
		array( 'カウンセリングで申し込みを決めないといけませんか？', 'その場で決める必要はありません。無理な勧誘もしませんので、情報収集のつもりでお気軽にどうぞ。' ),
	);
	foreach ( $faqs as $i => $row ) {
		$id = yorucode_demo_insert(
			array(
				'post_type'  => 'faq',
				'post_title' => $row[0],
				'menu_order' => $i + 1,
			)
		);
		yorucode_demo_fields( $id, array( 'faq_answer' => $row[1] ) );
	}

	// ---------- お知らせ ----------
	$news = array(
		array( 'added-git-lesson', 'お知らせ', 'カリキュラムに「Gitでのファイル管理」を追加しました', 40, '2か月目のカリキュラムに、Gitを使ったファイル管理の単元を追加しました。制作会社とのやり取りや、チームでの開発でよく使われる道具です。' ),
		array( 'online-briefing', '説明会', 'オンライン説明会を毎週土曜日に開催しています', 25, '毎週土曜日の20時から、オンラインで説明会（約40分）を開いています。カリキュラムの中身や、仕事と両立している受講生の1週間のスケジュール例をご紹介します。カメラはオフのままご参加いただけます。' ),
		array( 'referral-campaign', 'キャンペーン', 'お友達紹介キャンペーンを始めました', 12, '受講中・修了した方からのご紹介で入学された場合、入学金33,000円（税込）を無料にします。紹介した方にも、面談1回分を追加でプレゼントします。' ),
		array( 'student-works', 'お知らせ', '受講生の作品を紹介するページを準備しています', 3, '修了した受講生が3か月目に作ったサイトを、ご本人の了承を得て紹介するページを準備しています。公開まで、もうしばらくお待ちください。' ),
	);
	foreach ( $news as $row ) {
		list( $slug, $category, $title, $days_ago, $text ) = $row;

		$term = term_exists( $category, 'category' );
		if ( ! $term ) {
			$term = wp_insert_term( $category, 'category' );
		}
		// 日付は「今日から○日前」にして、いつ見ても新しいお知らせに見えるようにする
		$date    = wp_date( 'Y-m-d 10:00:00', time() - DAY_IN_SECONDS * $days_ago );
		$content = '<!-- wp:paragraph --><p>' . esc_html( $text ) . '</p><!-- /wp:paragraph -->'
			. "\n\n" . '<!-- wp:paragraph {"fontSize":"small"} --><p class="has-small-font-size">※作例用の架空のお知らせです。</p><!-- /wp:paragraph -->';
		yorucode_demo_insert(
			array(
				'post_type'     => 'post',
				'post_title'    => $title,
				'post_name'     => $slug,
				'post_content'  => $content,
				'post_date'     => $date,
				'post_category' => array( (int) $term['term_id'] ),
			)
		);
	}

	update_option( 'yorucode_demo_imported', time() );
	flush_rewrite_rules();
	return true;
}

/**
 * 投稿を1件登録する
 *
 * @param array $args wp_insert_post() の引数.
 * @return int 投稿ID.
 */
function yorucode_demo_insert( $args ) {
	$args = wp_parse_args(
		$args,
		array(
			'post_status' => 'publish',
			'post_author' => 1,
		)
	);
	return (int) wp_insert_post( wp_slash( $args ) );
}

/**
 * 入力欄の値を保存する
 *
 * ACFと同じ形（値＋「_フィールド名」にフィールドのキー）で保存するので、
 * ACFの管理画面からそのまま編集できる。
 *
 * @param int   $post_id 投稿ID.
 * @param array $fields  フィールド名 => 値.
 */
function yorucode_demo_fields( $post_id, $fields ) {
	foreach ( $fields as $name => $value ) {
		update_post_meta( $post_id, $name, wp_slash( $value ) );
		update_post_meta( $post_id, '_' . $name, 'field_yc_' . $name );
	}
}

/**
 * テーマに入っている画像をメディアに登録し、アイキャッチにする
 *
 * @param int    $post_id  投稿ID.
 * @param string $filename assets/images/demo/ 内のファイル名.
 */
function yorucode_demo_thumbnail( $post_id, $filename ) {
	$path = get_template_directory() . '/assets/images/demo/' . $filename;
	if ( ! file_exists( $path ) ) {
		return;
	}
	$upload = wp_upload_bits( $filename, null, file_get_contents( $path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( ! empty( $upload['error'] ) ) {
		return;
	}
	$attachment_id = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/png',
			'post_title'     => get_the_title( $post_id ),
			'post_status'    => 'inherit',
		),
		$upload['file'],
		$post_id
	);
	wp_update_attachment_metadata( $attachment_id, wp_generate_attachment_metadata( $attachment_id, $upload['file'] ) );
	set_post_thumbnail( $post_id, $attachment_id );
}

/**
 * 予約フォームをContact Form 7で作る
 *
 * デモでは「demo_mode: on」でメールを送らずに完了メッセージだけを出す。
 * 実際に使うときは、フォームの「その他の設定」からこの1行を消す。
 *
 * @return string フォームのショートコード（Contact Form 7がなければ空）.
 */
function yorucode_demo_create_form() {
	if ( ! function_exists( 'wpcf7_save_contact_form' ) ) {
		return '';
	}

	$form = <<<'FORM'
<div class="form__field">
	<label class="form__label" for="cf7-name">お名前<span class="form__required">必須</span></label>
	[text* your-name id:cf7-name class:form__input autocomplete:name]
</div>
<div class="form__field">
	<label class="form__label" for="cf7-email">メールアドレス<span class="form__required">必須</span></label>
	[email* your-email id:cf7-email class:form__input autocomplete:email]
</div>
<fieldset class="form__field">
	<legend class="form__label">第1希望の日時<span class="form__required">必須</span></legend>
	<div class="form__row">
		<div class="form__col">
			<label class="u-visually-hidden" for="cf7-date">希望日</label>
			[date* your-date id:cf7-date class:form__input min:tomorrow]
		</div>
		<div class="form__col">
			<label class="u-visually-hidden" for="cf7-time">時間帯</label>
			[select* your-time id:cf7-time class:form__input class:form__select first_as_label "時間帯を選択" "10〜13時" "13〜17時" "17〜20時" "20〜22時"]
		</div>
	</div>
</fieldset>
<fieldset class="form__field">
	<legend class="form__label">今の状況<span class="form__required">必須</span></legend>
	[radio your-level class:form__choices use_label_element "まったくの未経験" "独学で少し学んだ" "仕事で少し触れている"]
</fieldset>
<fieldset class="form__field">
	<legend class="form__label">学ぶ目的<span class="form__optional">任意・複数選択可</span></legend>
	[checkbox your-purpose class:form__choices use_label_element "副業" "転職" "今の仕事に活かす" "趣味・教養"]
</fieldset>
<div class="form__field">
	<label class="form__label" for="cf7-message">相談したいこと<span class="form__optional">任意</span></label>
	[textarea your-message id:cf7-message class:form__input class:form__textarea x4 placeholder "例：仕事が忙しい時期でも続けられるか知りたい"]
</div>
<div class="form__field form__field--agree">
	[acceptance your-agree class:form__agree]<a href="%PRIVACY_URL%" target="_blank">プライバシーポリシー</a>に同意する[/acceptance]
</div>
<button class="button button--large form__submit" type="submit">無料カウンセリングを予約する</button>
<p class="form__demo">※作例のため、実際にはメールは送信されません。</p>
FORM;

	// 同意欄のリンク先（プライバシーポリシーのページ）
	$form = str_replace( '%PRIVACY_URL%', esc_url( get_privacy_policy_url() ? get_privacy_policy_url() : home_url( '/' ) ), $form );

	// 送信ボタンは、作例2と同じ見た目（矢印付き）にするため button 要素で書いている。
	// Contact Form 7はフォームの送信を受け取って処理するので、[submit] タグでなくても動く。

	$body = <<<'BODY'
無料カウンセリングの予約がありました。

お名前：[your-name]
メールアドレス：[your-email]
第1希望：[your-date] [your-time]
今の状況：[your-level]
学ぶ目的：[your-purpose]
相談したいこと：
[your-message]

--
[_site_title]（[_site_url]）の予約フォームから送信されました。
BODY;

	$reply = <<<'REPLY'
[your-name] 様

ヨルコードの無料カウンセリングにお申し込みいただき、ありがとうございます。
以下の内容で受け付けました。

第1希望：[your-date] [your-time]

24時間以内に、カウンセリング用のURLをメールでお送りします。
しばらくお待ちください。

--
ヨルコード（[_site_url]）
※このメールは送信専用です。
REPLY;

	$contact_form = wpcf7_save_contact_form(
		array(
			'title'               => '無料カウンセリング予約',
			'locale'              => 'ja',
			'form'                => $form,
			'mail'                => array(
				'subject'   => '[_site_title] 無料カウンセリングの予約（[your-name] 様）',
				'sender'    => '[_site_title] <wordpress@[_site_domain]>',
				'recipient' => '[_site_admin_email]',
				'body'      => $body,
				'additional_headers' => 'Reply-To: [your-email]',
			),
			'mail_2'              => array(
				'active'    => true,
				'subject'   => '【ヨルコード】無料カウンセリングのご予約を受け付けました',
				'sender'    => '[_site_title] <wordpress@[_site_domain]>',
				'recipient' => '[your-email]',
				'body'      => $reply,
				'additional_headers' => 'Reply-To: [_site_admin_email]',
			),
			'messages'            => array(
				'mail_sent_ok'     => 'ご予約ありがとうございます。24時間以内に、カウンセリング用のURLをメールでお送りします。',
				'validation_error' => '入力内容に誤りがあります。赤い文字の項目をご確認ください。',
				'invalid_required' => '入力してください。',
				'invalid_email'    => 'メールアドレスの形式で入力してください（例：name@example.com）。',
				'date_too_early'   => '明日以降の日付を選択してください。',
				'accept_terms'     => 'プライバシーポリシーへの同意が必要です。',
			),
			'additional_settings' => 'demo_mode: on',
		)
	);

	return $contact_form ? $contact_form->shortcode() : '';
}
