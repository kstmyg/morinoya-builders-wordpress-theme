<?php
/**
 * Fallback index template.
 *
 * @package Morinoya_Builders
 */

get_header();
?>

    <main class="lower-main">
      <section class="page-hero"><div class="page-hero-inner reveal"><p class="section-kicker">JOURNAL</p><h1><?php bloginfo( 'name' ); ?></h1><p><?php bloginfo( 'description' ); ?></p></div></section>
      <section class="page-section"><div class="page-inner page-grid">
        <?php if ( have_posts() ) : ?>
          <?php while ( have_posts() ) : the_post(); ?>
            <article class="page-card reveal">
              <?php if ( has_post_thumbnail() ) : ?>
                <a href="<?php echo esc_url( get_permalink() ); ?>"><?php the_post_thumbnail( 'large' ); ?></a>
              <?php endif; ?>
              <span><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></span>
              <h2><a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a></h2>
              <?php the_excerpt(); ?>
            </article>
          <?php endwhile; ?>
        <?php else : ?>
          <article class="page-card reveal"><h2>記事がありません</h2><p>公開された記事がここに表示されます。</p></article>
        <?php endif; ?>
      </div></section>
    </main>

<?php
get_footer();
