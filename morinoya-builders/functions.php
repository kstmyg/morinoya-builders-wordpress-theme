<?php
/**
 * Theme functions for Morinoya Builders.
 *
 * @package Morinoya_Builders
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MORINOYA_VERSION', '1.0.17' );

function morinoya_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 84,
			'width'       => 84,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus(
		array(
			'primary' => 'グローバルナビゲーション',
			'footer'  => 'フッターナビゲーション',
		)
	);
}
add_action( 'after_setup_theme', 'morinoya_theme_setup' );

function morinoya_asset_url( $path ) {
	return get_template_directory_uri() . '/' . ltrim( $path, '/' );
}

function morinoya_page_url( $slug ) {
	if ( 'home' === $slug ) {
		return home_url( '/' );
	}

	$page = get_page_by_path( $slug );

	if ( $page ) {
		return get_permalink( $page );
	}

	return home_url( '/' . trim( $slug, '/' ) . '/' );
}

function morinoya_page_has_editor_content( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$content = get_post_field( 'post_content', $post_id );

	return '' !== trim( $content );
}

function morinoya_render_editor_content_section( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$content = get_post_field( 'post_content', $post_id );

	if ( '' === trim( $content ) ) {
		return;
	}
	?>
	<section class="page-section">
		<div class="page-inner wp-page-content reveal">
			<?php echo apply_filters( 'the_content', $content ); ?>
		</div>
	</section>
	<?php
}

function morinoya_home_defaults() {
	return array(
		'hero_image_1'             => morinoya_asset_url( 'img/hero_1.jpg' ),
		'hero_image_2'             => morinoya_asset_url( 'img/hero_2.jpg' ),
		'hero_image_3'             => morinoya_asset_url( 'img/hero_3.jpg' ),
		'hero_kicker'              => 'LOCAL CRAFT / CUSTOM HOME',
		'hero_title'               => '木と光で、暮らしの余白まで設計する。',
		'hero_text'                => '家族の習慣、土地の風、季節の光。ひとつずつ確かめながら、永く心地よく住み継げる家をつくります。',
		'intro_kicker'             => 'OUR STANDARD',
		'intro_title'              => '見た目のよさを、毎日の使いやすさまで。',
		'intro_text_1'             => '杜ノ舎工務店は、地域の気候を読み、素材の手ざわりを活かし、設計士と職人が同じテーブルで考える工務店です。',
		'intro_text_2'             => '断熱・耐震・メンテナンス性は数字で確認し、間取りや居場所はご家族の暮らし方から組み立てます。',
		'stat_1_value'             => '38',
		'stat_1_label'             => '年間施工棟数',
		'stat_2_value'             => '0.46',
		'stat_2_label'             => '平均UA値',
		'stat_3_value'             => '92%',
		'stat_3_label'             => '紹介・OB相談率',
		'concept_kicker'           => 'CONCEPT',
		'concept_title'            => '土地になじみ、家族に育つ。',
		'concept_text'             => '流行だけに寄せず、暮らしの変化に応えられる骨格を大切にしています。',
		'concept_image'            => morinoya_asset_url( 'img/kazuend-19SC2oaVZW0-unsplash.jpg' ),
		'concept_item_1_title'     => '光と風を読む設計',
		'concept_item_1_text'      => '窓の大きさだけでなく、視線の抜けや隣地との距離を整えます。',
		'concept_item_2_title'     => '素材の経年を味方に',
		'concept_item_2_text'      => '飫肥杉、左官、紙、石など、手入れしながら深まる素材を選びます。',
		'concept_item_3_title'     => '数字で支える安心',
		'concept_item_3_text'      => '断熱、気密、耐震、換気計画まで見える化して伴走します。',
		'works_kicker'             => 'WORKS',
		'works_title'              => '施工事例',
		'works_text'               => '注文住宅、平屋、性能リノベーションまで、暮らしの輪郭から設計しています。',
		'performance_kicker'       => 'PERFORMANCE & MATERIAL',
		'performance_title'        => '自然素材と高性能を、どちらもあきらめない。',
		'performance_text'         => '見えなくなる部分ほど丁寧に。断熱性、耐久性、メンテナンスまで見据えた標準仕様です。',
		'performance_item_1_title' => '耐震等級3相当',
		'performance_item_1_text'  => '地域条件とプランに合わせて構造を検討します。',
		'performance_item_2_title' => '高断熱・高気密',
		'performance_item_2_text'  => '温度差の少ない室内環境を目指します。',
		'performance_item_3_title' => '県産材と手仕事',
		'performance_item_3_text'  => '飫肥杉の表情や職人の寸法感を現場で整えます。',
		'performance_item_4_title' => '長期メンテナンス',
		'performance_item_4_text'  => '点検、補修、暮らしの変化に合わせた改修まで支えます。',
		'flow_kicker'              => 'FLOW',
		'flow_title'               => '家づくりの流れ',
		'flow_item_1_title'        => '初回相談',
		'flow_item_1_text'         => '土地、予算、暮らしの希望を整理します。',
		'flow_item_2_title'        => '敷地調査',
		'flow_item_2_text'         => '光、風、法規、予算を確認します。',
		'flow_item_3_title'        => 'プラン提案',
		'flow_item_3_text'         => '模型や素材サンプルで共有します。',
		'flow_item_4_title'        => '施工・引き渡し',
		'flow_item_4_text'         => '現場確認を重ね、完成後も点検します。',
	);
}

function morinoya_get_home_page_id() {
	$page_id = (int) get_option( 'page_on_front' );

	if ( 0 < $page_id ) {
		return $page_id;
	}

	return (int) get_queried_object_id();
}

function morinoya_home_setting( $key ) {
	$defaults = morinoya_home_defaults();
	$page_id  = morinoya_get_home_page_id();
	$value    = $page_id ? get_post_meta( $page_id, '_morinoya_home_' . $key, true ) : '';

	if ( '' === $value && array_key_exists( $key, $defaults ) ) {
		return $defaults[ $key ];
	}

	return $value;
}

function morinoya_add_home_meta_box() {
	add_meta_box(
		'morinoya_home_settings',
		'トップページ設定',
		'morinoya_render_home_meta_box',
		'page',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'morinoya_add_home_meta_box' );

function morinoya_current_admin_post_id() {
	global $post;

	if ( $post instanceof WP_Post ) {
		return (int) $post->ID;
	}

	return (int) get_the_ID();
}

function morinoya_render_home_text_field( $key, $label, $type = 'text' ) {
	$value = morinoya_home_setting_for_admin( morinoya_current_admin_post_id(), $key );
	?>
	<p class="morinoya-home-field">
		<label for="morinoya_home_<?php echo esc_attr( $key ); ?>"><strong><?php echo esc_html( $label ); ?></strong></label><br>
		<?php if ( 'textarea' === $type ) : ?>
			<textarea id="morinoya_home_<?php echo esc_attr( $key ); ?>" name="morinoya_home_settings[<?php echo esc_attr( $key ); ?>]" rows="3" style="width:100%;"><?php echo esc_textarea( $value ); ?></textarea>
		<?php else : ?>
			<input type="text" id="morinoya_home_<?php echo esc_attr( $key ); ?>" name="morinoya_home_settings[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $value ); ?>" style="width:100%;">
		<?php endif; ?>
	</p>
	<?php
}

function morinoya_render_home_image_field( $key, $label ) {
	$value = morinoya_home_setting_for_admin( morinoya_current_admin_post_id(), $key );
	?>
	<p class="morinoya-home-field morinoya-media-field">
		<label for="morinoya_home_<?php echo esc_attr( $key ); ?>"><strong><?php echo esc_html( $label ); ?></strong></label><br>
		<input type="text" id="morinoya_home_<?php echo esc_attr( $key ); ?>" class="morinoya-media-url" name="morinoya_home_settings[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $value ); ?>" style="width:75%;">
		<button type="button" class="button morinoya-media-select">画像を選択</button>
		<button type="button" class="button morinoya-media-clear">クリア</button>
		<span class="morinoya-media-preview" style="display:block;margin-top:8px;">
			<?php if ( '' !== $value ) : ?>
				<img src="<?php echo esc_url( $value ); ?>" alt="" style="max-width:180px;height:auto;">
			<?php endif; ?>
		</span>
	</p>
	<?php
}

function morinoya_home_setting_for_admin( $post_id, $key ) {
	$defaults = morinoya_home_defaults();
	$value    = $post_id ? get_post_meta( $post_id, '_morinoya_home_' . $key, true ) : '';

	if ( '' === $value && array_key_exists( $key, $defaults ) ) {
		return $defaults[ $key ];
	}

	return $value;
}

function morinoya_render_home_meta_box( $post ) {
	wp_nonce_field( 'morinoya_save_home_settings', 'morinoya_home_settings_nonce' );
	?>
	<p>トップページとして使用している固定ページで設定してください。空欄の場合はテーマ側の初期値を表示します。</p>

	<h3>メインビジュアル</h3>
	<?php
	morinoya_render_home_image_field( 'hero_image_1', 'メインビジュアル画像 1' );
	morinoya_render_home_image_field( 'hero_image_2', 'メインビジュアル画像 2' );
	morinoya_render_home_image_field( 'hero_image_3', 'メインビジュアル画像 3' );
	morinoya_render_home_text_field( 'hero_kicker', '英字ラベル' );
	morinoya_render_home_text_field( 'hero_title', 'キャッチコピー', 'textarea' );
	morinoya_render_home_text_field( 'hero_text', '紹介文章', 'textarea' );
	?>

	<h3>導入・実績</h3>
	<?php
	morinoya_render_home_text_field( 'intro_kicker', '英字ラベル' );
	morinoya_render_home_text_field( 'intro_title', '導入タイトル', 'textarea' );
	morinoya_render_home_text_field( 'intro_text_1', '導入文章 1', 'textarea' );
	morinoya_render_home_text_field( 'intro_text_2', '導入文章 2', 'textarea' );
	for ( $i = 1; $i <= 3; $i++ ) {
		morinoya_render_home_text_field( 'stat_' . $i . '_value', '実績 ' . $i . ' 数値' );
		morinoya_render_home_text_field( 'stat_' . $i . '_label', '実績 ' . $i . ' ラベル' );
	}
	?>

	<h3>コンセプト</h3>
	<?php
	morinoya_render_home_text_field( 'concept_kicker', '英字ラベル' );
	morinoya_render_home_text_field( 'concept_title', 'タイトル', 'textarea' );
	morinoya_render_home_text_field( 'concept_text', '説明文', 'textarea' );
	morinoya_render_home_image_field( 'concept_image', 'コンセプト画像' );
	for ( $i = 1; $i <= 3; $i++ ) {
		morinoya_render_home_text_field( 'concept_item_' . $i . '_title', '項目 ' . $i . ' タイトル' );
		morinoya_render_home_text_field( 'concept_item_' . $i . '_text', '項目 ' . $i . ' 説明文', 'textarea' );
	}
	?>

	<h3>施工事例見出し</h3>
	<?php
	morinoya_render_home_text_field( 'works_kicker', '英字ラベル' );
	morinoya_render_home_text_field( 'works_title', 'タイトル' );
	morinoya_render_home_text_field( 'works_text', '説明文', 'textarea' );
	?>

	<h3>性能・素材</h3>
	<?php
	morinoya_render_home_text_field( 'performance_kicker', '英字ラベル' );
	morinoya_render_home_text_field( 'performance_title', 'タイトル', 'textarea' );
	morinoya_render_home_text_field( 'performance_text', '説明文', 'textarea' );
	for ( $i = 1; $i <= 4; $i++ ) {
		morinoya_render_home_text_field( 'performance_item_' . $i . '_title', '項目 ' . $i . ' タイトル' );
		morinoya_render_home_text_field( 'performance_item_' . $i . '_text', '項目 ' . $i . ' 説明文', 'textarea' );
	}
	?>

	<h3>家づくりの流れ</h3>
	<?php
	morinoya_render_home_text_field( 'flow_kicker', '英字ラベル' );
	morinoya_render_home_text_field( 'flow_title', 'タイトル' );
	for ( $i = 1; $i <= 4; $i++ ) {
		morinoya_render_home_text_field( 'flow_item_' . $i . '_title', 'ステップ ' . $i . ' タイトル' );
		morinoya_render_home_text_field( 'flow_item_' . $i . '_text', 'ステップ ' . $i . ' 説明文', 'textarea' );
	}
}

function morinoya_save_home_settings( $post_id ) {
	if ( ! isset( $_POST['morinoya_home_settings_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['morinoya_home_settings_nonce'] ) ), 'morinoya_save_home_settings' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( ! isset( $_POST['morinoya_home_settings'] ) || ! is_array( $_POST['morinoya_home_settings'] ) ) {
		return;
	}

	$settings   = wp_unslash( $_POST['morinoya_home_settings'] );
	$keys       = array_keys( morinoya_home_defaults() );
	$image_keys = array( 'hero_image_1', 'hero_image_2', 'hero_image_3', 'concept_image' );

	foreach ( $keys as $key ) {
		$raw_value = isset( $settings[ $key ] ) ? $settings[ $key ] : '';
		$value     = in_array( $key, $image_keys, true )
			? esc_url_raw( $raw_value )
			: sanitize_textarea_field( $raw_value );

		if ( '' === $value ) {
			delete_post_meta( $post_id, '_morinoya_home_' . $key );
		} else {
			update_post_meta( $post_id, '_morinoya_home_' . $key, $value );
		}
	}
}
add_action( 'save_post_page', 'morinoya_save_home_settings' );

function morinoya_enqueue_admin_assets( $hook ) {
	if ( 'post.php' !== $hook && 'post-new.php' !== $hook ) {
		return;
	}

	$screen = get_current_screen();

	if ( ! $screen || 'page' !== $screen->post_type ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_script( 'morinoya-admin-front-page', morinoya_asset_url( 'js/admin-front-page.js' ), array( 'jquery' ), MORINOYA_VERSION, true );
}
add_action( 'admin_enqueue_scripts', 'morinoya_enqueue_admin_assets' );

function morinoya_get_site_tagline() {
	$tagline = get_bloginfo( 'description' );

	if ( 'Just another WordPress site' === $tagline ) {
		return '';
	}

	return $tagline;
}

function morinoya_get_brand_initial() {
	$site_name = get_bloginfo( 'name' );
	$initial   = function_exists( 'mb_substr' ) ? mb_substr( $site_name, 0, 1 ) : substr( $site_name, 0, 1 );

	return '' !== $initial ? $initial : 'M';
}

function morinoya_render_brand( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'class' => '',
		)
	);

	$site_name = get_bloginfo( 'name' );
	$tagline   = morinoya_get_site_tagline();
	$classes   = trim( 'brand ' . $args['class'] );
	$logo_id   = (int) get_theme_mod( 'custom_logo' );
	?>
	<a class="<?php echo esc_attr( $classes ); ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( $site_name . ' トップへ' ); ?>">
		<?php if ( 0 < $logo_id ) : ?>
			<span class="brand-logo" aria-hidden="true"><?php echo wp_get_attachment_image( $logo_id, 'full', false, array( 'class' => 'custom-logo' ) ); ?></span>
		<?php else : ?>
			<span class="brand-mark" aria-hidden="true"><?php echo esc_html( morinoya_get_brand_initial() ); ?></span>
		<?php endif; ?>
		<span class="brand-text">
			<span class="brand-name"><?php echo esc_html( $site_name ); ?></span>
			<?php if ( '' !== $tagline ) : ?>
				<span class="brand-sub"><?php echo esc_html( $tagline ); ?></span>
			<?php endif; ?>
		</span>
	</a>
	<?php
}

function morinoya_nav_items() {
	return array(
		array(
			'key'   => 'house-building',
			'href'  => morinoya_page_url( 'house-building' ),
			'label' => '家づくり',
		),
		array(
			'key'   => 'works',
			'href'  => morinoya_page_url( 'works' ),
			'label' => '施工事例',
		),
		array(
			'key'   => 'performance',
			'href'  => morinoya_page_url( 'performance' ),
			'label' => '性能と素材',
		),
		array(
			'key'   => 'flow',
			'href'  => morinoya_page_url( 'flow' ),
			'label' => '流れ',
		),
		array(
			'key'   => 'contact',
			'href'  => morinoya_page_url( 'contact' ),
			'label' => '相談予約',
			'cta'   => true,
		),
	);
}

function morinoya_menu_item_has_class( $menu_item, $class_name ) {
	if ( empty( $menu_item->classes ) || ! is_array( $menu_item->classes ) ) {
		return false;
	}

	return in_array( $class_name, array_map( 'sanitize_html_class', $menu_item->classes ), true );
}

function morinoya_normalize_menu_path( $url ) {
	$path = wp_parse_url( $url, PHP_URL_PATH );

	if ( ! is_string( $path ) || '' === $path ) {
		return '';
	}

	return untrailingslashit( '/' . ltrim( $path, '/' ) );
}

function morinoya_is_primary_cta_menu_item( $menu_item ) {
	if ( morinoya_menu_item_has_class( $menu_item, 'nav-cta' ) ) {
		return true;
	}

	$item_path    = morinoya_normalize_menu_path( $menu_item->url );
	$contact_path = morinoya_normalize_menu_path( morinoya_page_url( 'contact' ) );

	if (
		'' !== $item_path &&
		'' !== $contact_path &&
		( $item_path === $contact_path || basename( $item_path ) === basename( $contact_path ) )
	) {
		return true;
	}

	return false !== strpos( $menu_item->title, '相談予約' );
}

function morinoya_is_footer_featured_menu_item( $menu_item ) {
	return morinoya_menu_item_has_class( $menu_item, 'footer-migration-link' ) || false !== strpos( $menu_item->title, '移住' );
}

function morinoya_nav_menu_css_class( $classes, $menu_item, $args, $depth ) {
	$theme_location = isset( $args->theme_location ) ? $args->theme_location : '';

	if ( 'primary' === $theme_location && morinoya_is_primary_cta_menu_item( $menu_item ) ) {
		$classes[] = 'nav-cta-item';
	}

	if ( 'footer' === $theme_location && morinoya_is_footer_featured_menu_item( $menu_item ) ) {
		$classes[] = 'footer-migration-item';
	}

	return $classes;
}
add_filter( 'nav_menu_css_class', 'morinoya_nav_menu_css_class', 10, 4 );

function morinoya_nav_menu_link_attributes( $atts, $menu_item, $args, $depth ) {
	$theme_location = isset( $args->theme_location ) ? $args->theme_location : '';
	$classes        = isset( $atts['class'] ) ? preg_split( '/\s+/', $atts['class'] ) : array();

	if ( ! is_array( $classes ) ) {
		$classes = array();
	}

	if ( 'primary' === $theme_location && morinoya_is_primary_cta_menu_item( $menu_item ) ) {
		$classes[] = 'nav-cta';
	}

	if ( 'footer' === $theme_location && morinoya_is_footer_featured_menu_item( $menu_item ) ) {
		$classes[] = 'footer-migration-link';
	}

	$classes = array_filter( array_unique( array_map( 'sanitize_html_class', $classes ) ) );

	if ( ! empty( $classes ) ) {
		$atts['class'] = implode( ' ', $classes );
	}

	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'morinoya_nav_menu_link_attributes', 10, 4 );

function morinoya_current_page_key() {
	if ( is_front_page() ) {
		return 'home';
	}

	if ( is_singular( 'works' ) ) {
		return 'works';
	}

	if ( is_page() ) {
		$post = get_queried_object();

		if ( $post && ! empty( $post->post_name ) ) {
			return $post->post_name;
		}
	}

	return '';
}

function morinoya_body_classes( $classes ) {
	$current = morinoya_current_page_key();

	if ( 'home' === $current ) {
		$classes[] = 'page-home';
	} elseif ( $current ) {
		$classes[] = 'page-' . sanitize_html_class( $current );
	}

	return $classes;
}
add_filter( 'body_class', 'morinoya_body_classes' );

function morinoya_render_header_nav() {
	$current = morinoya_current_page_key();

	foreach ( morinoya_nav_items() as $item ) {
		$classes = ! empty( $item['cta'] ) ? ' class="nav-cta"' : '';
		$aria    = $current === $item['key'] ? ' aria-current="page"' : '';

		printf(
			'<a href="%1$s"%2$s%3$s>%4$s</a>',
			esc_url( $item['href'] ),
			$classes,
			$aria,
			esc_html( $item['label'] )
		);
	}
}

function morinoya_enqueue_assets() {
	$current = morinoya_current_page_key();

	wp_enqueue_style( 'morinoya-common', morinoya_asset_url( 'css/common.css' ), array(), MORINOYA_VERSION );

	if ( 'home' === $current ) {
		wp_enqueue_style( 'morinoya-home', morinoya_asset_url( 'css/home.css' ), array( 'morinoya-common' ), MORINOYA_VERSION );
	} else {
		wp_enqueue_style( 'morinoya-page', morinoya_asset_url( 'css/page.css' ), array( 'morinoya-common' ), MORINOYA_VERSION );

		$page_styles = array( 'house-building', 'works', 'performance', 'flow', 'contact' );

		if ( in_array( $current, $page_styles, true ) ) {
			wp_enqueue_style( 'morinoya-' . $current, morinoya_asset_url( 'css/' . $current . '.css' ), array( 'morinoya-page' ), MORINOYA_VERSION );
		}
	}

	wp_enqueue_script( 'morinoya-common', morinoya_asset_url( 'js/common.js' ), array(), MORINOYA_VERSION, true );

	if ( 'home' === $current ) {
		wp_enqueue_script( 'morinoya-home', morinoya_asset_url( 'js/home.js' ), array( 'morinoya-common' ), MORINOYA_VERSION, true );
	}

}
add_action( 'wp_enqueue_scripts', 'morinoya_enqueue_assets' );

function morinoya_get_news_items() {
	$query = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 3,
			'orderby'             => 'date',
			'order'               => 'DESC',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);

	if ( $query->have_posts() ) {
		$items = array();

		while ( $query->have_posts() ) {
			$query->the_post();
			$items[] = array(
				'url'   => get_permalink(),
				'date'  => get_the_date( 'Y.m.d' ),
				'iso'   => get_the_date( 'Y-m-d' ),
				'title' => get_the_title(),
			);
		}

		wp_reset_postdata();

		return $items;
	}

	wp_reset_postdata();

	return array();
}

function morinoya_format_event_date( $date ) {
	if ( '' === $date ) {
		return '';
	}

	$timestamp = strtotime( $date );

	if ( false === $timestamp ) {
		return '';
	}

	$weekdays = array( 'sun', 'mon', 'tue', 'wed', 'thu', 'fri', 'sat' );
	$weekday  = $weekdays[ (int) wp_date( 'w', $timestamp ) ];

	return wp_date( 'n/j', $timestamp ) . ' ' . $weekday;
}

function morinoya_format_event_period( $start_date, $end_date ) {
	$start = morinoya_format_event_date( $start_date );
	$end   = morinoya_format_event_date( $end_date );

	if ( '' === $start ) {
		return '';
	}

	if ( '' === $end || $start === $end ) {
		return $start;
	}

	return $start . ' - ' . $end;
}

function morinoya_get_featured_event() {
	$today = current_time( 'Y-m-d' );
	$query = new WP_Query(
		array(
			'post_type'      => 'event',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'meta_key'       => '_event_start_date',
			'orderby'        => 'meta_value',
			'order'          => 'ASC',
			'no_found_rows'  => true,
			'meta_query'     => array(
				array(
					'key'     => '_event_start_date',
					'compare' => 'EXISTS',
				),
				array(
					'key'     => '_event_end_date',
					'value'   => $today,
					'compare' => '>=',
					'type'    => 'DATE',
				),
			),
		)
	);

	if ( ! $query->have_posts() ) {
		wp_reset_postdata();
		return array();
	}

	$query->the_post();

	$post_id         = get_the_ID();
	$start_date      = get_post_meta( $post_id, '_event_start_date', true );
	$end_date        = get_post_meta( $post_id, '_event_end_date', true );
	$location        = get_post_meta( $post_id, '_event_location', true );
	$reservation_url = get_post_meta( $post_id, '_event_reservation_url', true );
	$description     = has_excerpt()
		? get_the_excerpt()
		: wp_html_excerpt( wp_strip_all_tags( get_the_content() ), 90, '…' );

	$item = array(
		'title'           => get_the_title(),
		'description'     => $description,
		'period'          => morinoya_format_event_period( $start_date, $end_date ),
		'location'        => $location,
		'reservation_url' => '' !== $reservation_url ? $reservation_url : morinoya_page_url( 'contact' ),
	);

	wp_reset_postdata();

	return $item;
}

function morinoya_get_work_meta_parts( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$parts   = array();

	foreach ( array( '_work_type', '_area', '_tsubo' ) as $key ) {
		$value = get_post_meta( $post_id, $key, true );

		if ( '' !== $value ) {
			$parts[] = $value;
		}
	}

	return $parts;
}

function morinoya_get_work_meta_label( $post_id = null ) {
	$parts = morinoya_get_work_meta_parts( $post_id );

	if ( empty( $parts ) ) {
		return '';
	}

	return implode( ' / ', $parts );
}
