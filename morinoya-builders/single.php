<?php
/**
 * Single post template.
 *
 * @package Morinoya_Builders
 */

get_header();
?>

    <main class="lower-main">
      <?php while ( have_posts() ) : the_post(); ?>
        <article>
          <section class="page-hero"><div class="page-hero-inner reveal"><p class="section-kicker"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></p><h1><?php echo esc_html( get_the_title() ); ?></h1></div></section>
          <section class="page-section"><div class="page-inner page-lead"><div class="reveal"><p class="section-kicker">JOURNAL</p><h2><?php echo esc_html( get_the_title() ); ?></h2></div><div class="reveal"><?php the_content(); ?></div></div></section>
        </article>
      <?php endwhile; ?>
    </main>

<?php
get_footer();
