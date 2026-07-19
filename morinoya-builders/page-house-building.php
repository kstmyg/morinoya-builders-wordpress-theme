<?php
/**
 * Template Name: 家づくりページ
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
          <p class="section-kicker">CONCEPT</p>
          <h1><?php echo esc_html( get_the_title() ); ?></h1>
          <p>土地になじみ、家族に育つ住まいを、設計・素材・性能のバランスから考えます。</p>
        </div>
      </section>

      <?php if ( morinoya_page_has_editor_content() ) : ?>
        <?php morinoya_render_editor_content_section(); ?>
      <?php else : ?>
        <section class="page-section">
          <div class="page-inner page-lead">
            <div class="reveal">
              <p class="section-kicker">OUR APPROACH</p>
              <h2>最初に聞くのは、間取りではなく暮らしです。</h2>
            </div>
            <div class="reveal">
              <p>朝の動き、休日の過ごし方、片付けの癖、庭との距離。図面にする前の会話を丁寧に重ね、土地の光や風とつなげていきます。</p>
              <p>日南の気候や県産材の表情を活かしながら、年月とともに愛着が増す住まいを目指します。</p>
            </div>
          </div>
        </section>
        <section class="page-section alt">
          <div class="page-inner page-grid">
            <article class="page-card reveal"><span>01</span><h3>土地を読む</h3><p>隣地、道路、日射、風、街の流れを確認し、無理のない配置を考えます。</p></article>
            <article class="page-card reveal"><span>02</span><h3>素材を選ぶ</h3><p>飫肥杉、左官、紙、石など、手入れしながら育つ素材を選びます。</p></article>
            <article class="page-card reveal"><span>03</span><h3>性能を整える</h3><p>断熱、耐震、換気、メンテナンスまで、数字と現場品質で支えます。</p></article>
          </div>
        </section>
      <?php endif; ?>
    </main>

<?php
get_footer();
