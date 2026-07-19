<?php
/**
 * News archive page template.
 *
 * @package Morinoya_Builders
 */

get_header();

$paged      = max( 1, get_query_var( 'paged' ), get_query_var( 'page' ) );
$news_query = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => (int) get_option( 'posts_per_page' ),
		'paged'               => $paged,
		'ignore_sticky_posts' => true,
	)
);
?>

    <main class="lower-main">
      <section class="page-hero">
        <div class="page-hero-inner reveal">
          <p class="section-kicker">NEWS</p>
          <h1><?php echo esc_html( get_the_title() ); ?></h1>
          <p>杜ノ舎工務店から、見学会や家づくりに関する最新情報をお届けします。</p>
        </div>
      </section>

      <section class="page-section">
        <div class="page-inner">
          <div class="page-grid">
            <?php if ( $news_query->have_posts() ) : ?>
              <?php while ( $news_query->have_posts() ) : ?>
                <?php $news_query->the_post(); ?>
                <article class="page-card reveal">
                  <?php if ( has_post_thumbnail() ) : ?>
                    <a href="<?php echo esc_url( get_permalink() ); ?>" aria-hidden="true" tabindex="-1"><?php the_post_thumbnail( 'large' ); ?></a>
                  <?php endif; ?>
                  <span><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></span>
                  <h2><a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a></h2>
                  <?php the_excerpt(); ?>
                </article>
              <?php endwhile; ?>
            <?php else : ?>
              <article class="page-card news-empty reveal">
                <h2>現在、お知らせはありません</h2>
                <p>新しいお知らせが公開されるまで、しばらくお待ちください。</p>
              </article>
            <?php endif; ?>
          </div>

          <?php if ( 1 < $news_query->max_num_pages ) : ?>
            <nav class="page-pagination" aria-label="ニュース一覧のページ送り">
              <div class="nav-links">
                <?php
				echo wp_kses_post(
					paginate_links(
						array(
							'current'   => $paged,
							'total'     => $news_query->max_num_pages,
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
