<?php
/**
 * Template Name: 性能と素材ページ
 *
 * @package Morinoya_Builders
 */

get_header();

if ( have_posts() ) {
	the_post();
}
?>

    <main class="lower-main">
      <section class="page-hero">
        <div class="page-hero-inner reveal">
          <p class="section-kicker">PERFORMANCE</p>
          <h1><?php echo esc_html( get_the_title() ); ?></h1>
          <p>自然素材の心地よさと、見えない部分の安心を両立する標準仕様です。</p>
        </div>
      </section>

      <?php if ( morinoya_page_has_editor_content() ) : ?>
        <?php morinoya_render_editor_content_section(); ?>
      <?php else : ?>
        <section class="page-section">
          <div class="page-inner page-lead">
            <div class="reveal">
              <p class="section-kicker">MATERIAL</p>
              <h2>経年変化まで、美しさとして設計する。</h2>
            </div>
            <div class="reveal">
              <p>飫肥杉をはじめとした県産材、左官、紙、石など、時間とともに味わいが増す素材を選びます。傷や色の変化も暮らしの記憶として受け止められる家を目指します。</p>
            </div>
          </div>
        </section>
        <section class="page-section alt">
          <dl class="page-inner spec-list reveal">
            <div><dt>断熱</dt><dd>地域の気候に合わせ、冷暖房負荷を抑える外皮性能を計画します。</dd></div>
            <div><dt>耐震</dt><dd>耐震等級3相当を基準に、構造計画を丁寧に確認します。</dd></div>
            <div><dt>換気</dt><dd>空気の流れを整え、湿気やにおいがこもりにくい住まいにします。</dd></div>
            <div><dt>維持管理</dt><dd>点検しやすく、更新しやすい納まりで、長く使える家にします。</dd></div>
          </dl>
        </section>
      <?php endif; ?>
    </main>

<?php
get_footer();
