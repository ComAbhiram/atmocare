<?php
/**
 * WooCommerce base integration shared by every store template. Package-specific behaviour lives in
 * inc/shop-filters.php (WP-A), inc/woocommerce-product.php (WP-B) and inc/woocommerce-checkout.php (WP-C).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

// The approved HTML supplies all store styling; WooCommerce's generic stylesheets would fight it.
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

// Keep the header and floating cart badges current after AJAX add-to-cart / remove.
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_script( 'wc-cart-fragments' );
	}
);

add_filter(
	'woocommerce_add_to_cart_fragments',
	function ( array $fragments ): array {
		ob_start();
		get_template_part( 'template-parts/header/cart-count', null, array( 'count' => WC()->cart ? WC()->cart->get_cart_contents_count() : 0 ) );
		$fragments['span[data-cart-count]'] = trim( (string) ob_get_clean() );
		return $fragments;
	}
);

// The theme wraps store pages in its own <main> (see woocommerce.php wrappers below).
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

// Prices read "AED 1,050" as in the approved HTML: Latin currency code, and no ".00" on whole amounts.
add_filter( 'woocommerce_currency_symbol', fn( $symbol, $currency ) => 'AED' === $currency ? 'AED' : $symbol, 10, 2 );
add_filter( 'woocommerce_price_trim_zeros', '__return_true' );
