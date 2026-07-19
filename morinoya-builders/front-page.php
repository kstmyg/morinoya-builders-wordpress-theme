<?php
/**
 * Front page template.
 *
 * @package Morinoya_Builders
 */

get_header();

$news_items           = morinoya_get_news_items();
$featured_event       = morinoya_get_featured_event();
$contact_page         = get_page_by_path( 'contact' );
$contact_page_content = $contact_page instanceof WP_Post && 'publish' === $contact_page->post_status
	? trim( $contact_page->post_content )
	: '';
$works_query          = new WP_Query(
	array(
		'post_type'      => 'works',
		'post_status'    => 'publish',
		'posts_per_page' => 3,
		'orderby'        => 'date',
		'order'          => 'DESC',
		'no_found_rows'  => true,
	)
);
$hero_images          = array_values(
	array_filter(
		array(
			morinoya_home_setting( 'hero_image_1' ),
			morinoya_home_setting( 'hero_image_2' ),
			morinoya_home_setting( 'hero_image_3' ),
		)
	)
);
?>

    <main id="top">
      <section class="hero" aria-label="杜ノ舎工務店のメインビジュアル">
        <div class="hero-slider" data-hero-slider aria-hidden="true">
          <?php foreach ( $hero_images as $index => $image_url ) : ?>
            <img class="hero-slide<?php echo 0 === $index ? ' is-active' : ''; ?>" src="<?php echo esc_url( $image_url ); ?>" alt="" data-hero-slide<?php echo 0 === $index ? ' fetchpriority="high"' : ''; ?>>
          <?php endforeach; ?>
        </div>
        <div class="hero-shade" aria-hidden="true"></div>
        <div class="hero-copy reveal">
          <p class="section-kicker"><?php echo esc_html( morinoya_home_setting( 'hero_kicker' ) ); ?></p>
          <h1><?php echo nl2br( esc_html( morinoya_home_setting( 'hero_title' ) ) ); ?></h1>
          <p><?php echo nl2br( esc_html( morinoya_home_setting( 'hero_text' ) ) ); ?></p>
          <div class="hero-actions">
            <a href="<?php echo esc_url( morinoya_page_url( 'works' ) ); ?>" class="button button-primary">施工事例を見る</a>
            <a href="<?php echo esc_url( morinoya_page_url( 'contact' ) ); ?>" class="button button-ghost">無料相談を予約</a>
          </div>
        </div>
        <?php if ( ! empty( $news_items ) ) : ?>
          <aside class="hero-panel reveal" aria-label="ニュース" data-hero-news>
            <p class="hero-news-label">News</p>
            <div class="hero-news-list">
              <?php foreach ( $news_items as $index => $item ) : ?>
                <a class="hero-news-item<?php echo 0 === $index ? ' is-active' : ''; ?>" href="<?php echo esc_url( $item['url'] ); ?>" data-hero-news-item><time datetime="<?php echo esc_attr( $item['iso'] ); ?>"><?php echo esc_html( $item['date'] ); ?></time><span><?php echo esc_html( $item['title'] ); ?></span></a>
              <?php endforeach; ?>
            </div>
            <a class="hero-news-arrow" href="<?php echo esc_url( morinoya_page_url( 'news' ) ); ?>" aria-label="ニュース一覧を見る"></a>
          </aside>
        <?php endif; ?>
        <div class="hero-dots" aria-label="メインビジュアル切り替え" data-hero-dots>
          <?php foreach ( $hero_images as $index => $image_url ) : ?>
            <button class="<?php echo 0 === $index ? 'is-active' : ''; ?>" type="button" aria-label="<?php echo esc_attr( $index + 1 ); ?>枚目を表示" data-hero-dot="<?php echo esc_attr( $index ); ?>"></button>
          <?php endforeach; ?>
        </div>
        <a class="scroll-cue" href="#intro" aria-label="次のセクションへ">SCROLL</a>
      </section>

      <section class="intro section" id="intro">
        <div class="intro-grid">
          <div class="intro-heading reveal">
            <p class="section-kicker"><?php echo esc_html( morinoya_home_setting( 'intro_kicker' ) ); ?></p>
            <h2><?php echo nl2br( esc_html( morinoya_home_setting( 'intro_title' ) ) ); ?></h2>
          </div>
          <div class="intro-text reveal">
            <p><?php echo nl2br( esc_html( morinoya_home_setting( 'intro_text_1' ) ) ); ?></p>
            <p><?php echo nl2br( esc_html( morinoya_home_setting( 'intro_text_2' ) ) ); ?></p>
          </div>
        </div>
        <div class="stats reveal" aria-label="杜ノ舎工務店の実績">
          <?php for ( $i = 1; $i <= 3; $i++ ) : ?>
            <div><strong><?php echo esc_html( morinoya_home_setting( 'stat_' . $i . '_value' ) ); ?></strong><span><?php echo esc_html( morinoya_home_setting( 'stat_' . $i . '_label' ) ); ?></span></div>
          <?php endfor; ?>
        </div>
      </section>

      <section class="section concept" id="concept">
        <div class="section-head reveal">
          <p class="section-kicker"><?php echo esc_html( morinoya_home_setting( 'concept_kicker' ) ); ?></p>
          <h2><?php echo nl2br( esc_html( morinoya_home_setting( 'concept_title' ) ) ); ?></h2>
          <p><?php echo nl2br( esc_html( morinoya_home_setting( 'concept_text' ) ) ); ?></p>
        </div>
        <div class="concept-layout">
          <div class="concept-photo reveal"><img src="<?php echo esc_url( morinoya_home_setting( 'concept_image' ) ); ?>" alt=""></div>
          <div class="concept-list reveal">
            <?php for ( $i = 1; $i <= 3; $i++ ) : ?>
              <article><span><?php echo esc_html( sprintf( '%02d', $i ) ); ?></span><h3><?php echo esc_html( morinoya_home_setting( 'concept_item_' . $i . '_title' ) ); ?></h3><p><?php echo nl2br( esc_html( morinoya_home_setting( 'concept_item_' . $i . '_text' ) ) ); ?></p></article>
            <?php endfor; ?>
          </div>
        </div>
      </section>

      <section class="section works" id="works">
        <div class="section-head reveal">
          <p class="section-kicker"><?php echo esc_html( morinoya_home_setting( 'works_kicker' ) ); ?></p>
          <h2><?php echo esc_html( morinoya_home_setting( 'works_title' ) ); ?></h2>
          <p><?php echo nl2br( esc_html( morinoya_home_setting( 'works_text' ) ) ); ?></p>
        </div>
        <div class="work-grid">
          <?php if ( $works_query->have_posts() ) : ?>
            <?php while ( $works_query->have_posts() ) : ?>
              <?php
              $works_query->the_post();
              $work_label = morinoya_get_work_meta_label();
              ?>
              <article class="work-card reveal">
                <a href="<?php echo esc_url( get_permalink() ); ?>">
                  <div class="work-card-image">
                    <?php if ( has_post_thumbnail() ) : ?>
                      <?php the_post_thumbnail( 'large' ); ?>
                    <?php else : ?>
                      <img src="<?php echo esc_url( morinoya_asset_url( 'img/hero_1.jpg' ) ); ?>" alt="">
                    <?php endif; ?>
                  </div>
                  <div class="work-card-body">
                    <?php if ( '' !== $work_label ) : ?>
                      <span><?php echo esc_html( $work_label ); ?></span>
                    <?php endif; ?>
                    <h3><?php echo esc_html( get_the_title() ); ?></h3>
                    <?php the_excerpt(); ?>
                  </div>
                </a>
              </article>
            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
          <?php else : ?>
            <article class="work-card work-card-empty reveal">
              <div class="work-card-body">
                <span>WORKS</span>
                <h3>施工事例はまだありません</h3>
                <p>管理画面の「施工事例」から登録すると、ここに最新3件が表示されます。</p>
              </div>
            </article>
          <?php endif; ?>
        </div>
      </section>

      <section class="section performance" id="performance">
        <div class="performance-copy reveal">
          <p class="section-kicker"><?php echo esc_html( morinoya_home_setting( 'performance_kicker' ) ); ?></p>
          <h2><?php echo nl2br( esc_html( morinoya_home_setting( 'performance_title' ) ) ); ?></h2>
          <p><?php echo nl2br( esc_html( morinoya_home_setting( 'performance_text' ) ) ); ?></p>
        </div>
        <div class="performance-grid reveal">
          <?php for ( $i = 1; $i <= 4; $i++ ) : ?>
            <article><span><?php echo esc_html( sprintf( '%02d', $i ) ); ?></span><h3><?php echo esc_html( morinoya_home_setting( 'performance_item_' . $i . '_title' ) ); ?></h3><p><?php echo nl2br( esc_html( morinoya_home_setting( 'performance_item_' . $i . '_text' ) ) ); ?></p></article>
          <?php endfor; ?>
        </div>
      </section>

      <section class="section story">
        <div class="story-photo reveal"><img src="<?php echo esc_url( morinoya_asset_url( 'img/long-chung-OJi0X2K0tnY-unsplash.jpg' ) ); ?>" alt="和紙の照明と木の空間"></div>
        <div class="story-copy reveal"><p class="section-kicker">JOURNAL</p><h2>暮らしから考える家づくり。</h2><p>朝食の場所、洗濯の動線、子どもが本を読む場所。図面になる前の会話を住まいの中心に置いています。</p><a href="<?php echo esc_url( morinoya_page_url( 'contact' ) ); ?>" class="text-link">家づくりノートを相談する</a></div>
      </section>

      <section class="section flow" id="flow">
        <div class="section-head reveal">
          <p class="section-kicker"><?php echo esc_html( morinoya_home_setting( 'flow_kicker' ) ); ?></p>
          <h2><?php echo esc_html( morinoya_home_setting( 'flow_title' ) ); ?></h2>
        </div>
        <ol class="flow-list reveal">
          <?php for ( $i = 1; $i <= 4; $i++ ) : ?>
            <li><span><?php echo esc_html( sprintf( '%02d', $i ) ); ?></span><h3><?php echo esc_html( morinoya_home_setting( 'flow_item_' . $i . '_title' ) ); ?></h3><p><?php echo nl2br( esc_html( morinoya_home_setting( 'flow_item_' . $i . '_text' ) ) ); ?></p></li>
          <?php endfor; ?>
        </ol>
      </section>

      <?php if ( ! empty( $featured_event ) ) : ?>
        <section class="section events">
          <div class="event-card reveal">
            <div>
              <p class="section-kicker">EVENT</p>
              <h2><?php echo esc_html( $featured_event['title'] ); ?></h2>
              <?php if ( '' !== $featured_event['description'] ) : ?>
                <p><?php echo esc_html( $featured_event['description'] ); ?></p>
              <?php endif; ?>
            </div>
            <dl>
              <?php if ( '' !== $featured_event['period'] ) : ?>
                <div><dt>日時</dt><dd><?php echo esc_html( $featured_event['period'] ); ?></dd></div>
              <?php endif; ?>
              <?php if ( '' !== $featured_event['location'] ) : ?>
                <div><dt>場所</dt><dd><?php echo esc_html( $featured_event['location'] ); ?></dd></div>
              <?php endif; ?>
              <div><dt>参加</dt><dd>完全予約制</dd></div>
            </dl>
            <a href="<?php echo esc_url( $featured_event['reservation_url'] ); ?>" class="button button-dark">見学会を予約</a>
          </div>
        </section>
      <?php endif; ?>

      <section class="section contact" id="contact">
        <div class="contact-copy reveal"><p class="section-kicker">CONTACT</p><h2>まずは、暮らしの話から。</h2><p>土地探し中の方、建て替え・リノベーションを検討中の方もお気軽にご相談ください。</p><div class="contact-info"><a href="tel:00000000000">000-0000-0000</a><span>営業時間 9:00-18:00 / 水曜定休</span></div></div>
        <?php if ( '' !== $contact_page_content ) : ?>
          <div class="contact-form reveal"><?php echo apply_filters( 'the_content', $contact_page_content ); ?></div>
        <?php else : ?>
          <div class="contact-form reveal">
            <p>お問い合わせフォームは相談予約ページからご利用いただけます。</p>
            <a href="<?php echo esc_url( morinoya_page_url( 'contact' ) ); ?>" class="button button-primary">お問い合わせページへ進む</a>
          </div>
        <?php endif; ?>
      </section>
    </main>

<?php
get_footer();
