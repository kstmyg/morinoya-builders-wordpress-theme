<?php
/**
 * Template Name: 会社案内ページ
 *
 * @package Morinoya_Builders
 */

get_header();
?>

    <main class="lower-main">
      <section class="page-hero"><div class="page-hero-inner reveal"><p class="section-kicker">COMPANY</p><h1>地域の風景を、<br>次の世代へ。</h1><p>日南の気候と素材を知る工務店として、住まいづくりに向き合っています。</p></div></section>
      <section class="page-section"><div class="page-inner page-lead"><div class="reveal"><p class="section-kicker">ABOUT US</p><h2>会社概要</h2></div><div class="reveal"><p><strong>株式会社 杜ノ舎工務店</strong></p><p>宮崎県日南市を中心に、注文住宅、リノベーション、住まいのメンテナンスを行うデモサイト上の工務店です。</p><p>所在地：宮崎県日南市飫肥5-2-3<br>TEL：000-0000-0000<br>営業時間：9:00-18:00（水曜定休）</p></div></div></section>
      <section class="page-section alt" id="staff"><div class="page-inner page-grid"><article class="page-card reveal"><span>ARCHITECT</span><h2>設計担当</h2><p>ご家族の暮らし方と土地の特徴を読み取り、無理のない住まいの形をご提案します。</p></article><article class="page-card reveal"><span>DIRECTOR</span><h2>現場担当</h2><p>設計意図を職人と共有しながら、見えなくなる部分まで丁寧に品質を整えます。</p></article></div></section>
      <section class="page-section" id="migration"><div class="page-inner page-lead"><div class="reveal"><p class="section-kicker">LOCAL LIFE</p><h2>日南での移住・二拠点暮らし</h2></div><div class="reveal"><p>土地探しから地域の気候に合った住まい方まで、移住や二拠点暮らしを検討される方のご相談を承ります。</p><a class="button button-primary" href="<?php echo esc_url( morinoya_page_url( 'contact' ) ); ?>">移住の住まいを相談する</a></div></div></section>
    </main>

<?php
get_footer();
