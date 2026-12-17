<?php
/**
 * Cart page: script and the "Clear Cart" link (nonce-checked).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( is_cart() ) {
			// WooCommerce's cart script re-renders its own table markup over AJAX; this cart posts the form instead.
			wp_dequeue_script( 'wc-cart' );
			wp_enqueue_script( 'atmocare-cart', get_theme_file_uri( 'assets/js/cart.js' ), array(), atmocare_asset_version( 'assets/js/cart.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
		}
	},
	20
);

add_action(
	'wp_loaded',
	function () {
		if ( empty( $_GET['atmocare-clear-cart'] ) || ! WC()->cart ) {
			return;
		}
		if ( wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ?? '' ) ), 'atmocare-clear-cart' ) ) {
			WC()->cart->empty_cart();
		}
		wp_safe_redirect( wc_get_cart_url() );
		exit;
	},
	20
);
