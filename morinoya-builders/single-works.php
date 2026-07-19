<?php
/**
 * Single works template.
 *
 * @package Morinoya_Builders
 */

get_header();
?>

    <main class="lower-main">
      <?php while ( have_posts() ) : ?>
        <?php
        the_post();
        $work_parts  = morinoya_get_work_meta_parts();
        $work_details = array(
			'種別' => get_post_meta( get_the_ID(), '_work_type', true ),
			'地域' => get_post_meta( get_the_ID(), '_area', true ),
			'坪数' => get_post_meta( get_the_ID(), '_tsubo', true ),
		);
        ?>
        <article>
          <section class="page-hero"<?php if ( has_post_thumbnail() ) : ?> style="--page-hero-image: url('<?php echo esc_url( get_the_post_thumbnail_url( get_the_ID(), 'full' ) ); ?>');"<?php endif; ?>>
            <div class="page-hero-inner reveal">
              <p class="section-kicker">WORKS</p>
              <h1><?php echo esc_html( get_the_title() ); ?></h1>
              <?php if ( ! empty( $work_parts ) ) : ?>
                <p><?php echo esc_html( implode( ' / ', $work_parts ) ); ?></p>
              <?php endif; ?>
            </div>
          </section>

          <section class="page-section">
            <div class="page-inner page-lead">
              <div class="reveal">
                <p class="section-kicker">DETAIL</p>
                <h2><?php echo esc_html( get_the_title() ); ?></h2>
                <?php if ( ! empty( array_filter( $work_details ) ) ) : ?>
                  <dl class="spec-list works-detail-spec">
                    <?php foreach ( $work_details as $label => $value ) : ?>
                      <?php if ( '' !== $value ) : ?>
                        <div>
                          <dt><?php echo esc_html( $label ); ?></dt>
                          <dd><?php echo esc_html( $value ); ?></dd>
                        </div>
                      <?php endif; ?>
                    <?php endforeach; ?>
                  </dl>
                <?php endif; ?>
              </div>
              <div class="reveal">
                <?php the_content(); ?>
              </div>
            </div>
          </section>

          <?php if ( has_post_thumbnail() ) : ?>
            <section class="page-section alt">
              <div class="page-inner page-split reveal">
                <div>
                  <p class="section-kicker">PHOTO</p>
                  <h2>住まいの表情。</h2>
                  <p>アイキャッチ画像に登録した施工写真を大きく表示しています。</p>
                </div>
                <?php the_post_thumbnail( 'large' ); ?>
              </div>
            </section>
          <?php endif; ?>
        </article>
      <?php endwhile; ?>
    </main>

<?php
get_footer();
