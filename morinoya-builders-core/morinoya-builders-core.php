<?php
/**
 * Plugin Name: Morinoya Builders Core
 * Description: Registers custom post types and custom fields for the Morinoya Builders portfolio theme.
 * Version: 1.0.0
 * Author: Morinoya Builders
 * Text Domain: morinoya-builders-core
 *
 * @package Morinoya_Builders_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MORINOYA_BUILDERS_CORE_VERSION', '1.0.0' );

if ( ! function_exists( 'morinoya_register_works_post_type' ) ) {
	function morinoya_register_works_post_type() {
		register_post_type(
			'works',
			array(
				'labels'        => array(
					'name'               => '施工事例',
					'singular_name'      => '施工事例',
					'add_new'            => '新規追加',
					'add_new_item'       => '施工事例を追加',
					'edit_item'          => '施工事例を編集',
					'new_item'           => '新しい施工事例',
					'view_item'          => '施工事例を表示',
					'search_items'       => '施工事例を検索',
					'not_found'          => '施工事例が見つかりません',
					'not_found_in_trash' => 'ゴミ箱に施工事例はありません',
					'all_items'          => '施工事例一覧',
					'menu_name'          => '施工事例',
				),
				'public'        => true,
				'has_archive'   => false,
				'menu_position' => 5,
				'menu_icon'     => 'dashicons-admin-home',
				'rewrite'       => array(
					'slug'       => 'works',
					'with_front' => false,
				),
				'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
				'show_in_rest'  => true,
			)
		);
	}
}
add_action( 'init', 'morinoya_register_works_post_type' );

if ( ! function_exists( 'morinoya_builders_core_register_rewrite_rules' ) ) {
	function morinoya_builders_core_register_rewrite_rules() {
		add_rewrite_rule(
			'^works/([^/]+)/?$',
			'index.php?post_type=works&name=$matches[1]',
			'top'
		);
	}
}
add_action( 'init', 'morinoya_builders_core_register_rewrite_rules', 20 );

if ( ! function_exists( 'morinoya_register_event_post_type' ) ) {
	function morinoya_register_event_post_type() {
		register_post_type(
			'event',
			array(
				'labels'        => array(
					'name'               => 'イベント',
					'singular_name'      => 'イベント',
					'add_new'            => '新規追加',
					'add_new_item'       => 'イベントを追加',
					'edit_item'          => 'イベントを編集',
					'new_item'           => '新しいイベント',
					'view_item'          => 'イベントを表示',
					'search_items'       => 'イベントを検索',
					'not_found'          => 'イベントが見つかりません',
					'not_found_in_trash' => 'ゴミ箱にイベントはありません',
					'all_items'          => 'イベント一覧',
					'menu_name'          => 'イベント',
				),
				'public'        => true,
				'has_archive'   => false,
				'menu_position' => 6,
				'menu_icon'     => 'dashicons-calendar-alt',
				'rewrite'       => array(
					'slug'       => 'event',
					'with_front' => false,
				),
				'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
				'show_in_rest'  => true,
			)
		);
	}
}
add_action( 'init', 'morinoya_register_event_post_type' );

if ( ! function_exists( 'morinoya_add_works_meta_boxes' ) ) {
	function morinoya_add_works_meta_boxes() {
		add_meta_box(
			'morinoya_works_details',
			'施工事例の詳細情報',
			'morinoya_render_works_meta_box',
			'works',
			'normal',
			'high'
		);
	}
}
add_action( 'add_meta_boxes', 'morinoya_add_works_meta_boxes' );

if ( ! function_exists( 'morinoya_render_works_meta_box' ) ) {
	function morinoya_render_works_meta_box( $post ) {
		wp_nonce_field( 'morinoya_save_works_meta', 'morinoya_works_meta_nonce' );

		$fields = array(
			'work_type' => array(
				'label'       => '種別',
				'placeholder' => '例：注文住宅、平屋、リノベーション',
			),
			'area'      => array(
				'label'       => '地域',
				'placeholder' => '例：日南市、宮崎市',
			),
			'tsubo'     => array(
				'label'       => '坪数',
				'placeholder' => '例：34坪、築42年',
			),
		);
		?>
		<table class="form-table" role="presentation">
			<tbody>
				<?php foreach ( $fields as $key => $field ) : ?>
					<tr>
						<th scope="row"><label for="morinoya_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field['label'] ); ?></label></th>
						<td>
							<input
								type="text"
								id="morinoya_<?php echo esc_attr( $key ); ?>"
								name="morinoya_works_meta[<?php echo esc_attr( $key ); ?>]"
								value="<?php echo esc_attr( get_post_meta( $post->ID, '_' . $key, true ) ); ?>"
								class="regular-text"
								placeholder="<?php echo esc_attr( $field['placeholder'] ); ?>"
							>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<?php
	}
}

if ( ! function_exists( 'morinoya_save_works_meta' ) ) {
	function morinoya_save_works_meta( $post_id ) {
		if ( ! isset( $_POST['morinoya_works_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['morinoya_works_meta_nonce'] ) ), 'morinoya_save_works_meta' ) ) {
			return;
		}

		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		if ( ! isset( $_POST['morinoya_works_meta'] ) || ! is_array( $_POST['morinoya_works_meta'] ) ) {
			return;
		}

		$allowed_fields = array( 'work_type', 'area', 'tsubo' );
		$meta           = wp_unslash( $_POST['morinoya_works_meta'] );

		foreach ( $allowed_fields as $field ) {
			$value = isset( $meta[ $field ] ) ? sanitize_text_field( $meta[ $field ] ) : '';

			if ( '' === $value ) {
				delete_post_meta( $post_id, '_' . $field );
			} else {
				update_post_meta( $post_id, '_' . $field, $value );
			}
		}
	}
}
add_action( 'save_post_works', 'morinoya_save_works_meta' );

if ( ! function_exists( 'morinoya_add_event_meta_boxes' ) ) {
	function morinoya_add_event_meta_boxes() {
		add_meta_box(
			'morinoya_event_details',
			'イベントの詳細情報',
			'morinoya_render_event_meta_box',
			'event',
			'normal',
			'high'
		);
	}
}
add_action( 'add_meta_boxes', 'morinoya_add_event_meta_boxes' );

if ( ! function_exists( 'morinoya_render_event_meta_box' ) ) {
	function morinoya_render_event_meta_box( $post ) {
		wp_nonce_field( 'morinoya_save_event_meta', 'morinoya_event_meta_nonce' );

		$fields = array(
			'event_start_date'      => array(
				'label' => '開催開始日',
				'type'  => 'date',
			),
			'event_end_date'        => array(
				'label' => '開催終了日',
				'type'  => 'date',
			),
			'event_location'        => array(
				'label'       => '場所',
				'type'        => 'text',
				'placeholder' => '例：宮崎県日南市',
			),
			'event_reservation_url' => array(
				'label'       => '予約URL',
				'type'        => 'text',
				'placeholder' => '例：/contact/ または https://example.com/contact/',
			),
		);
		?>
		<table class="form-table" role="presentation">
			<tbody>
				<?php foreach ( $fields as $key => $field ) : ?>
					<tr>
						<th scope="row"><label for="morinoya_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field['label'] ); ?></label></th>
						<td>
							<input
								type="<?php echo esc_attr( $field['type'] ); ?>"
								id="morinoya_<?php echo esc_attr( $key ); ?>"
								name="morinoya_event_meta[<?php echo esc_attr( $key ); ?>]"
								value="<?php echo esc_attr( get_post_meta( $post->ID, '_' . $key, true ) ); ?>"
								class="regular-text"
								<?php if ( ! empty( $field['placeholder'] ) ) : ?>
									placeholder="<?php echo esc_attr( $field['placeholder'] ); ?>"
								<?php endif; ?>
							>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<p class="description">終了日を空欄にした場合は、開始日と同じ日として保存します。</p>
		<?php
	}
}

if ( ! function_exists( 'morinoya_sanitize_event_date' ) ) {
	function morinoya_sanitize_event_date( $date ) {
		$date = sanitize_text_field( $date );

		if ( '' === $date || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
			return '';
		}

		list( $year, $month, $day ) = array_map( 'intval', explode( '-', $date ) );

		return checkdate( $month, $day, $year ) ? $date : '';
	}
}

if ( ! function_exists( 'morinoya_save_event_meta' ) ) {
	function morinoya_save_event_meta( $post_id ) {
		if ( ! isset( $_POST['morinoya_event_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['morinoya_event_meta_nonce'] ) ), 'morinoya_save_event_meta' ) ) {
			return;
		}

		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		if ( ! isset( $_POST['morinoya_event_meta'] ) || ! is_array( $_POST['morinoya_event_meta'] ) ) {
			return;
		}

		$meta       = wp_unslash( $_POST['morinoya_event_meta'] );
		$start_date = isset( $meta['event_start_date'] ) ? morinoya_sanitize_event_date( $meta['event_start_date'] ) : '';
		$end_date   = isset( $meta['event_end_date'] ) ? morinoya_sanitize_event_date( $meta['event_end_date'] ) : '';
		$location   = isset( $meta['event_location'] ) ? sanitize_text_field( $meta['event_location'] ) : '';
		$url        = isset( $meta['event_reservation_url'] ) ? esc_url_raw( trim( $meta['event_reservation_url'] ) ) : '';

		if ( '' !== $start_date && '' === $end_date ) {
			$end_date = $start_date;
		}

		$values = array(
			'_event_start_date'      => $start_date,
			'_event_end_date'        => $end_date,
			'_event_location'        => $location,
			'_event_reservation_url' => $url,
		);

		foreach ( $values as $key => $value ) {
			if ( '' === $value ) {
				delete_post_meta( $post_id, $key );
			} else {
				update_post_meta( $post_id, $key, $value );
			}
		}
	}
}
add_action( 'save_post_event', 'morinoya_save_event_meta' );

function morinoya_builders_core_activate() {
	morinoya_register_works_post_type();
	morinoya_register_event_post_type();
	morinoya_builders_core_register_rewrite_rules();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'morinoya_builders_core_activate' );

function morinoya_builders_core_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'morinoya_builders_core_deactivate' );
