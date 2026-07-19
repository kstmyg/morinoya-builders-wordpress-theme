<?php
/**
 * Header template.
 *
 * @package Morinoya_Builders
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
  <head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
  </head>
  <body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <header class="site-header<?php echo is_front_page() ? '' : ' is-scrolled'; ?>" data-header>
      <?php morinoya_render_brand(); ?>
      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" data-nav-toggle><span></span><span></span><span></span><span class="sr-only">メニュー</span></button>
      <nav class="site-nav" id="site-nav" data-nav>
        <?php
        if ( has_nav_menu( 'primary' ) ) {
          wp_nav_menu(
            array(
              'theme_location' => 'primary',
              'container'      => false,
              'menu_class'     => 'site-nav-menu',
              'depth'          => 1,
            )
          );
        } else {
          morinoya_render_header_nav();
        }
        ?>
      </nav>
    </header>
