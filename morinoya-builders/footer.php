<?php
/**
 * Footer template.
 *
 * @package Morinoya_Builders
 */
?>
    <footer class="site-footer">
      <section class="footer-cta" aria-label="お問い合わせ">
        <a class="footer-cta-card" href="<?php echo esc_url( morinoya_page_url( 'contact' ) ); ?>"><span class="footer-cta-en">Consultation</span><strong>無料相談</strong><span class="footer-cta-link">click here</span></a>
        <a class="footer-cta-card" href="<?php echo esc_url( morinoya_page_url( 'contact' ) ); ?>"><span class="footer-cta-en">Request</span><strong>資料請求</strong><span class="footer-cta-link">click here</span></a>
      </section>
      <section class="footer-map" aria-label="所在地"><div class="footer-map-content"><p class="footer-map-en">SHOWROOM / OFFICE</p><h2>土地と暮らしを見ながら、家づくりを話せる場所。</h2><p>〒889-2535 宮崎県日南市飫肥5-2-3</p><a href="<?php echo esc_url( morinoya_page_url( 'contact' ) ); ?>" class="footer-map-link">来店予約をする</a></div></section>
      <section class="footer-main">
        <div class="footer-main-inner">
          <div class="footer-company">
            <?php morinoya_render_brand( array( 'class' => 'footer-brand' ) ); ?>
            <p>日南市を中心に、飫肥杉などの自然素材と高性能を両立した注文住宅・リノベーションを手がける地域密着の工務店です。土地探しから設計、施工、アフターメンテナンスまで一貫して伴走します。</p>
            <p class="footer-company-name">株式会社 <?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
            <address>宮崎県日南市飫肥5-2-3<br>TEL 000-0000-0000　FAX 000-0000-0000</address>
            <ul class="footer-links-inline"><li><a href="<?php echo esc_url( morinoya_page_url( 'performance' ) ); ?>">性能と素材</a></li><li><a href="<?php echo esc_url( morinoya_page_url( 'flow' ) ); ?>">家づくりの流れ</a></li></ul>
            <div class="footer-social-block"><p class="footer-social-title">公式SNS</p><ul class="footer-social"><li><a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram（外部サイト）"><img src="<?php echo esc_url( morinoya_asset_url( 'icon/Instagram.png' ) ); ?>" alt=""></a></li><li><a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" aria-label="Facebook（外部サイト）"><img src="<?php echo esc_url( morinoya_asset_url( 'icon/Facebook.png' ) ); ?>" alt=""></a></li><li><a href="https://www.youtube.com/" target="_blank" rel="noopener noreferrer" aria-label="YouTube（外部サイト）"><img src="<?php echo esc_url( morinoya_asset_url( 'icon/YouTube.png' ) ); ?>" alt=""></a></li><li><a href="https://line.me/" target="_blank" rel="noopener noreferrer" aria-label="LINE（外部サイト）"><img src="<?php echo esc_url( morinoya_asset_url( 'icon/LINE.png' ) ); ?>" alt=""></a></li></ul></div>
            <small>&copy; <?php echo esc_html( get_bloginfo( 'name' ) ); ?></small>
          </div>
          <nav class="footer-nav<?php echo has_nav_menu( 'footer' ) ? ' has-wp-menu' : ''; ?>" aria-label="フッターナビゲーション">
            <?php if ( has_nav_menu( 'footer' ) ) : ?>
              <?php
              wp_nav_menu(
                array(
                  'theme_location' => 'footer',
                  'container'      => false,
                  'menu_class'     => 'footer-menu',
                  'depth'          => 1,
                )
              );
              ?>
            <?php else : ?>
              <div><a href="<?php echo esc_url( home_url( '/' ) ); ?>">トップページ</a><a href="<?php echo esc_url( morinoya_page_url( 'house-building' ) ); ?>">コンセプト</a><a href="<?php echo esc_url( morinoya_page_url( 'house-building' ) ); ?>">杜ノ舎の家づくり</a><a href="<?php echo esc_url( morinoya_page_url( 'performance' ) ); ?>">性能について</a><a href="<?php echo esc_url( morinoya_page_url( 'flow' ) ); ?>">家づくりの流れ</a><a href="<?php echo esc_url( morinoya_page_url( 'works' ) ); ?>">施工例</a></div>
              <div><a href="<?php echo esc_url( morinoya_page_url( 'works' ) ); ?>">注文住宅</a><a href="<?php echo esc_url( morinoya_page_url( 'works' ) ); ?>">平屋</a><a href="<?php echo esc_url( morinoya_page_url( 'works' ) ); ?>">リノベーション</a><a href="<?php echo esc_url( morinoya_page_url( 'performance' ) ); ?>">自然素材</a></div>
              <div><a href="<?php echo esc_url( morinoya_page_url( 'events' ) ); ?>">イベント情報</a><a href="<?php echo esc_url( morinoya_page_url( 'events' ) . '#model-house' ); ?>">モデルハウス</a><a href="<?php echo esc_url( morinoya_page_url( 'contact' ) ); ?>">土地探し相談</a></div>
              <div><a href="<?php echo esc_url( morinoya_page_url( 'company' ) ); ?>">会社概要</a><a href="<?php echo esc_url( morinoya_page_url( 'company' ) . '#staff' ); ?>">スタッフ紹介</a><a href="<?php echo esc_url( morinoya_page_url( 'news' ) ); ?>">ブログ</a><a href="<?php echo esc_url( morinoya_page_url( 'privacy-policy' ) ); ?>">プライバシーポリシー</a></div>
              <a href="<?php echo esc_url( morinoya_page_url( 'company' ) . '#migration' ); ?>" class="footer-migration-link">日南で移住・二拠点暮らし</a>
            <?php endif; ?>
          </nav>
        </div>
      </section>
    </footer>
    <?php wp_footer(); ?>
  </body>
</html>
