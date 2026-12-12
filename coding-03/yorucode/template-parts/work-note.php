<?php
/**
 * 作例の説明帯（ポートフォリオ用）
 *
 * 実案件で使うときは、functions.php に
 * add_filter( 'yorucode_show_work_note', '__return_false' ); を書けば消せる。
 *
 * @package yorucode
 */

if ( ! apply_filters( 'yorucode_show_work_note', true ) ) {
	return;
}
?>
<aside class="work-note" aria-label="この作例について">
	<div class="work-note__inner">
		<p class="work-note__text"><span class="work-note__label">WordPress作例</span>作例2のLPをオリジナルテーマにしました。講師・受講生の声・料金などを管理画面から更新できます。</p>
		<ul class="work-note__links">
			<?php if ( is_user_logged_in() && current_user_can( 'edit_posts' ) ) : ?>
				<li><a href="<?php echo esc_url( admin_url() ); ?>">管理画面を開く</a></li>
			<?php endif; ?>
			<li><a href="https://kotarook.github.io/portfolio/coding-03/" target="_blank" rel="noopener">作例の説明</a></li>
			<li><a href="https://github.com/kotaroOK/portfolio/tree/main/coding-03" target="_blank" rel="noopener">コード（GitHub）</a></li>
		</ul>
	</div>
</aside>
