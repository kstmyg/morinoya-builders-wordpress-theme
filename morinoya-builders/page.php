<?php
/**
 * Generic page template.
 *
 * @package Morinoya_Builders
 */

get_header();
?>

    <main class="lower-main">
      <?php while ( have_posts() ) : the_post(); ?>
        <section class="page-hero"><div class="page-hero-inner reveal"><p class="section-kicker">PAGE</p><h1><?php echo esc_html( get_the_title() ); ?></h1></div></section>
        <section class="page-section"><div class="page-inner page-lead"><div class="reveal"><p class="section-kicker">CONTENT</p><h2><?php echo esc_html( get_the_title() ); ?></h2></div><div class="reveal"><?php the_content(); ?></div></div></section>
      <?php endwhile; ?>
    </main>

<?php
get_footer();
