<?php
/**
 * Template Name: 流れページ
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
          <p class="section-kicker">FLOW</p>
          <h1><?php echo esc_html( get_the_title() ); ?></h1>
          <p>初回相談から完成後の点検まで、必要な判断をひとつずつ共有します。</p>
        </div>
      </section>

      <?php if ( morinoya_page_has_editor_content() ) : ?>
        <?php morinoya_render_editor_content_section(); ?>
      <?php else : ?>
        <section class="page-section">
          <div class="page-inner page-steps reveal">
            <article class="page-step"><span>01</span><h3>初回相談</h3><p>理想の暮らし、予算、土地の状況を整理します。</p></article>
            <article class="page-step"><span>02</span><h3>敷地調査</h3><p>日射、風、法規、インフラ、周辺環境を確認します。</p></article>
            <article class="page-step"><span>03</span><h3>設計契約</h3><p>プラン、仕様、概算費用を共有し詳細設計へ進みます。</p></article>
            <article class="page-step"><span>04</span><h3>施工</h3><p>現場確認を重ねながら、職人と品質を整えます。</p></article>
          </div>
        </section>
        <section class="page-section alt">
          <div class="page-inner page-split reveal">
            <div>
              <p class="section-kicker">AFTER</p>
              <h2>完成してからも、地域の工務店として。</h2>
              <p>定期点検、暮らし方の変化に合わせた改修、メンテナンス相談まで、日南市を中心に身近な距離で支えます。</p>
            </div>
            <img src="<?php echo esc_url( morinoya_asset_url( 'img/hero_3.jpg' ) ); ?>" alt="住まいの点検風景">
          </div>
        </section>
      <?php endif; ?>
    </main>

<?php
get_footer();
