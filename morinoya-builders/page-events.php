<?php
/**
 * Template Name: イベント情報ページ
 *
 * @package Morinoya_Builders
 */

get_header();
?>

    <main class="lower-main">
      <section class="page-hero"><div class="page-hero-inner reveal"><p class="section-kicker">EVENTS</p><h1>見て、触れて、<br>家づくりを体感する。</h1><p>完成見学会や住まいの相談会など、開催中のイベントをご案内します。</p></div></section>
      <section class="page-section"><div class="page-inner page-grid">
        <article class="page-card reveal"><span>完成見学会</span><h2>中庭と土間でつながる平屋見学会</h2><p>光の入り方や素材の手ざわり、室内の心地よさを現地でご体感いただけます。参加は事前予約制です。</p><p><a class="button button-primary" href="<?php echo esc_url( morinoya_page_url( 'contact' ) ); ?>">見学会を予約する</a></p></article>
        <article class="page-card reveal"><span>相談会</span><h2>家づくり無料相談会</h2><p>土地探し、資金計画、間取り、住宅性能など、家づくりに関する疑問を設計スタッフがお伺いします。</p><p><a class="button button-primary" href="<?php echo esc_url( morinoya_page_url( 'contact' ) ); ?>">無料相談を予約する</a></p></article>
      </div></section>
      <section class="page-section alt" id="model-house"><div class="page-inner page-split reveal"><div><p class="section-kicker">MODEL HOUSE</p><h2>素材と性能を確かめられる場所。</h2><p>無垢材の手ざわりや光の入り方、室内の温熱環境を体感できます。見学をご希望の方はお問い合わせページからご予約ください。</p><a class="button button-primary" href="<?php echo esc_url( morinoya_page_url( 'contact' ) ); ?>">モデルハウス見学を予約する</a></div><img src="<?php echo esc_url( morinoya_asset_url( 'img/hero_2.jpg' ) ); ?>" alt="木の温もりを感じるモデルハウス"></div></section>
    </main>

<?php
get_footer();
