<?php
/**
 * Template Name: 施工事例ページ
 *
 * @package Morinoya_Builders
 */

get_header();

if ( have_posts() ) {
	the_post();
}

$paged       = max( 1, get_query_var( 'paged' ), get_query_var( 'page' ) );
$works_query = new WP_Query(
	array(
		'post_type'      => 'works',
		'post_status'    => 'publish',
		'posts_per_page' => (int) get_option( 'posts_per_page' ),
		'paged'          => $paged,
		'orderby'        => 'date',
		'order'          => 'DESC',
	)
);
?>

    <main class="lower-main">
      <section class="page-hero">
        <div class="page-hero-inner reveal">
          <p class="section-kicker">WORKS</p>
          <h1>暮らしの輪郭から生まれた<br>施工事例。</h1>
          <p>家族ごとの習慣と土地の個性を読み、長く使える住まいとして形にしました。</p>
        </div>
      </section>

      <?php if ( morinoya_page_has_editor_content() ) : ?>
        <?php morinoya_render_editor_content_section(); ?>
      <?php endif; ?>

      <section class="page-section">
        <div class="page-inner works-archive-inner">
          <div class="works-archive-grid">
            <?php if ( $works_query->have_posts() ) : ?>
              <?php while ( $works_query->have_posts() ) : ?>
                <?php
                $works_query->the_post();
                $work_label   = morinoya_get_work_meta_label();
                $work_excerpt = wp_html_excerpt( wp_strip_all_tags( get_the_excerpt() ), 64, '…' );
                ?>
                <article class="works-archive-card reveal">
                  <a class="works-card-link" href="<?php echo esc_url( get_permalink() ); ?>" aria-label="<?php echo esc_attr( sprintf( '%sの詳細を見る', get_the_title() ) ); ?>">
                    <span class="works-card-image" aria-hidden="true">
                      <?php if ( has_post_thumbnail() ) : ?>
                        <?php the_post_thumbnail( 'large' ); ?>
                      <?php else : ?>
                        <img src="<?php echo esc_url( morinoya_asset_url( 'img/hero_1.jpg' ) ); ?>" alt="">
                      <?php endif; ?>
                    </span>
                    <?php if ( '' !== $work_label ) : ?>
                      <span class="works-card-meta"><?php echo esc_html( $work_label ); ?></span>
                    <?php endif; ?>
                    <h2><?php echo esc_html( get_the_title() ); ?></h2>
                    <?php if ( '' !== $work_excerpt ) : ?>
                      <p class="works-card-excerpt"><?php echo esc_html( $work_excerpt ); ?></p>
                    <?php endif; ?>
                  </a>
                </article>
              <?php endwhile; ?>
            <?php else : ?>
              <article class="works-archive-empty reveal">
                <h2>施工事例はまだありません</h2>
                <p>管理画面の「施工事例」から登録すると、このページに一覧表示されます。</p>
              </article>
            <?php endif; ?>
          </div>

          <?php if ( 1 < $works_query->max_num_pages ) : ?>
            <nav class="page-pagination" aria-label="施工事例一覧のページ送り">
              <div class="nav-links">
                <?php
				echo wp_kses_post(
					paginate_links(
						array(
							'current'   => $paged,
							'total'     => $works_query->max_num_pages,
							'mid_size'  => 1,
							'prev_text' => '前へ',
							'next_text' => '次へ',
							'type'      => 'plain',
						)
					)
				);
				?>
              </div>
            </nav>
          <?php endif; ?>
        </div>
      </section>
    </main>

<?php
wp_reset_postdata();
get_footer();
