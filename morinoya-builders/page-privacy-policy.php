<?php
/**
 * Template Name: プライバシーポリシーページ
 *
 * @package Morinoya_Builders
 */

get_header();
?>

    <main class="lower-main">
      <section class="page-hero"><div class="page-hero-inner reveal"><p class="section-kicker">PRIVACY POLICY</p><h1>プライバシーポリシー</h1><p>お問い合わせなどでお預かりする個人情報の取り扱いについてご案内します。</p></div></section>
      <section class="page-section"><div class="page-inner page-lead"><div class="reveal"><p class="section-kicker">POLICY</p><h2>個人情報の取り扱い</h2></div><div class="reveal"><h3>利用目的</h3><p>お問い合わせへの回答、資料の送付、相談や見学会のご案内に必要な範囲で利用します。</p><h3>第三者への提供</h3><p>法令に基づく場合を除き、ご本人の同意なく第三者へ提供しません。</p><h3>安全管理</h3><p>個人情報への不正アクセス、紛失、漏えいを防止するため、適切な管理に努めます。</p><h3>お問い合わせ</h3><p>個人情報の確認、訂正、削除をご希望の場合は、お問い合わせページからご連絡ください。</p><a class="button button-primary" href="<?php echo esc_url( morinoya_page_url( 'contact' ) ); ?>">お問い合わせ</a></div></div></section>
    </main>

<?php
get_footer();
