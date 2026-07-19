<?php
/**
 * Template Name: 相談予約ページ
 *
 * @package Morinoya_Builders
 */

get_header();

if ( have_posts() ) {
	the_post();
}
?>

    <main class="lower-main">
      <section class="page-hero"><div class="page-hero-inner reveal"><p class="section-kicker">CONTACT</p><h1>まずは、暮らしの話から。</h1><p>土地探し中の方、建て替え・リノベーションを検討中の方もお気軽にご相談ください。</p></div></section>
      <section class="page-section"><div class="page-inner contact-page-grid"><div class="contact-copy reveal"><p class="section-kicker">CONTACT FORM</p><h2><span class="contact-heading-part">無料相談・</span><wbr><span class="contact-heading-part">資料請求</span></h2><p>必要事項をご入力のうえ送信してください。内容を確認後、設計士または家づくり担当よりご連絡します。</p><div class="contact-info"><a href="tel:00000000000">000-0000-0000</a><span>営業時間 9:00-18:00 / 水曜定休</span></div></div>
        <div class="contact-form reveal"><?php the_content(); ?></div>
      </div></section>
    </main>

<?php
get_footer();
