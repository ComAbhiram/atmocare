<?php
/**
 * Page fields: every page is edited in the block editor screen through SCF fields, one tab per section of the page.
 *
 * The fields show in the main area, in place of the empty text canvas.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the fields of one page (or page template) as one field group.
 *
 * @param array $page   'key', 'title', 'location' (SCF location rules) and optional 'banner' (true = the shared page
 *                      banner fields come first, see inc/fields/pages.php).
 * @param array $fields Flat field list; each atmocare_f_tab() field starts a section, listed down the left side.
 */
function atmocare_page_fields( array $page, array $fields ): void {
	acf_add_local_field_group(
		array(
			'key'        => $page['key'],
			'title'      => $page['title'],
			'location'   => $page['location'],
			'position'   => 'acf_after_title',
			'fields'     => array_map( static fn( $f ) => 'tab' === $f['type'] ? array( 'placement' => 'left' ) + $f : $f, $fields ),
		)
	);
	if ( ! empty( $page['banner'] ) ) {
		add_filter( 'acf/load_fields', static fn( $loaded, $parent ) => $page['key'] === ( $parent['key'] ?? '' ) ? array_merge( acf_get_fields( 'group_atmo_page_banner' ), $loaded ) : $loaded, 10, 2 );
	}
}

/**
 * How a page is edited: 'fields' (sections only) or '' (no page fields).
 *
 * @param int $post_id Page being edited.
 */
function atmocare_editor_mode( int $post_id ): string {
	if ( 'page' !== get_post_type( $post_id ) || ! function_exists( 'acf_get_field_groups' ) ) {
		return '';
	}
	$groups = array_filter( acf_get_field_groups( array( 'post_id' => $post_id, 'post_type' => 'page' ) ), static fn( $g ) => str_starts_with( $g['key'], 'group_atmo_' ) );
	return $groups ? 'fields' : '';
}

add_filter(
	'admin_body_class',
	static function ( $classes ) {
		$screen = get_current_screen();
		$mode   = $screen && 'post' === $screen->base && $screen->is_block_editor() ? atmocare_editor_mode( (int) get_the_ID() ) : '';
		return $mode ? "$classes atmocare-edit-$mode" : $classes;
	}
);

/**
 * Note above the editor for pages that show WooCommerce data: what is edited elsewhere, with links to it.
 *
 * @param int $post_id Page being edited.
 * @return array{text: string, links: array}|array{} Empty for other pages.
 */
function atmocare_editor_note( int $post_id ): array {
	if ( $post_id <= 0 || ! function_exists( 'wc_get_page_id' ) ) {
		return array();
	}
	$links = array(
		'products'   => array( __( 'Products', 'atmocare' ), 'edit.php?post_type=product' ),
		'categories' => array( __( 'Product categories', 'atmocare' ), 'edit-tags.php?taxonomy=product_cat&post_type=product' ),
		'filters'    => array( __( 'Attributes (filters)', 'atmocare' ), 'edit.php?post_type=product&page=product_attributes' ),
		'orders'     => array( __( 'Orders', 'atmocare' ), 'admin.php?page=wc-orders' ),
		'shipping'   => array( __( 'Shipping', 'atmocare' ), 'admin.php?page=wc-settings&tab=shipping' ),
		'payments'   => array( __( 'Payments', 'atmocare' ), 'admin.php?page=wc-settings&tab=checkout' ),
		'accounts'   => array( __( 'Account and privacy settings', 'atmocare' ), 'admin.php?page=wc-settings&tab=account' ),
		'coupons'    => array( __( 'Coupons', 'atmocare' ), 'edit.php?post_type=shop_coupon' ),
		'view'       => array( __( 'View the page', 'atmocare' ), '' ),
	);
	$notes = array(
		(int) get_option( 'page_on_front' ) => array( __( 'Product names, prices and photos on this page come from WooCommerce. Category pages are edited under Products > Categories.', 'atmocare' ), array( 'products', 'categories' ) ),
		wc_get_page_id( 'shop' )            => array( __( 'This page stores only the banner. The product grid comes from WooCommerce, and its filters from the categories and attributes.', 'atmocare' ), array( 'products', 'categories', 'filters' ) ),
		wc_get_page_id( 'cart' )            => array( __( 'WooCommerce fills this page with the visitor’s cart, so it cannot be previewed here. Keep the shortcode block.', 'atmocare' ), array( 'view', 'coupons', 'shipping' ) ),
		wc_get_page_id( 'checkout' )        => array( __( 'WooCommerce fills this page with the checkout, so it cannot be previewed here. Keep the shortcode block.', 'atmocare' ), array( 'payments', 'shipping', 'accounts', 'orders' ) ),
		wc_get_page_id( 'myaccount' )       => array( __( 'WooCommerce fills this page with the customer’s account, so it cannot be previewed here. Keep the shortcode block.', 'atmocare' ), array( 'view', 'accounts', 'orders' ) ),
	);
	if ( ! isset( $notes[ $post_id ] ) ) {
		return array();
	}
	return array(
		'text'  => $notes[ $post_id ][0],
		'links' => array_map( static fn( $k ) => array( 'label' => $links[ $k ][0], 'url' => $links[ $k ][1] ? admin_url( $links[ $k ][1] ) : get_permalink( $post_id ) ), $notes[ $post_id ][1] ),
	);
}

add_action(
	'enqueue_block_editor_assets',
	static function () {
		wp_enqueue_style( 'atmocare-editor', get_theme_file_uri( 'assets/css/editor.css' ), array( 'wp-edit-post' ), atmocare_asset_version( 'assets/css/editor.css' ) );
		wp_enqueue_script( 'atmocare-editor', get_theme_file_uri( 'assets/js/editor.js' ), array( 'wp-data', 'wp-dom-ready', 'wp-edit-post', 'wp-notices', 'wp-preferences' ), atmocare_asset_version( 'assets/js/editor.js' ), true );
		wp_add_inline_script( 'atmocare-editor', 'window.atmocareEditorTitle = ' . wp_json_encode( __( 'Page title', 'atmocare' ) ) . ';', 'before' );
		$note = atmocare_editor_note( (int) get_the_ID() );
		if ( $note ) {
			wp_add_inline_script( 'atmocare-editor', 'window.atmocareEditorNote = ' . wp_json_encode( $note ) . ';', 'before' );
		}
	}
);

// Readable text while writing policies and articles (the theme has no other editor styles).
add_filter(
	'block_editor_settings_all',
	static function ( array $settings ): array {
		$settings['styles'][] = array( 'css' => 'body { font: 1rem/1.7 system-ui, sans-serif; color: #16141a; } h1, h2, h3 { font-weight: 500; line-height: 1.25; }' );
		return $settings;
	}
);

// The Yoast SEO box of a page always starts open: once collapsed, WordPress kept it that way and it looked missing (QA #75).
add_filter( 'get_user_option_closedpostboxes_page', static fn( $closed ) => is_array( $closed ) ? array_values( array_diff( $closed, array( 'wpseo_meta' ) ) ) : $closed );

// About page: a value's icon or text cannot be used twice (QA #85).
foreach ( array( 'icon' => __( 'This icon is already used by another value. Choose a different one.', 'atmocare' ), 'title' => __( 'This value is already in the list.', 'atmocare' ) ) as $atmocare_key => $atmocare_error ) {
	add_filter(
		"acf/validate_value/key=field_atmo_about_val_{$atmocare_key}",
		static function ( $valid, $value ) use ( $atmocare_key, $atmocare_error ) {
			if ( true !== $valid || ! is_string( $value ) || '' === trim( $value ) ) {
				return $valid;
			}
			$rows = (array) ( $_POST['acf']['field_atmo_about_values_items'] ?? array() ); // phpcs:ignore WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput -- checked by SCF; only compared.
			$same = static fn( $v ) => is_string( $v ) ? mb_strtolower( trim( $v ) ) : '';
			$used = array_map( static fn( $r ) => is_array( $r ) ? $same( $r[ "field_atmo_about_val_{$atmocare_key}" ] ?? '' ) : '', $rows );
			return count( array_keys( $used, $same( $value ), true ) ) > 1 ? $atmocare_error : $valid;
		},
		10,
		2
	);
}
unset( $atmocare_key, $atmocare_error );
