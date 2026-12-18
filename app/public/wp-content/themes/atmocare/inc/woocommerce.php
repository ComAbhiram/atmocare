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

/**
 * Largest whole-percent saving of a product on sale, from its real regular and sale prices (variable: best variation).
 *
 * @param WC_Product $product Product.
 * @return int 0 when not on sale.
 */
function atmocare_product_saving( WC_Product $product ): int {
	if ( ! $product->is_on_sale() ) {
		return 0;
	}
	$pairs = array();
	if ( $product->is_type( 'variable' ) ) {
		$prices = $product->get_variation_prices( false );
		foreach ( $prices['regular_price'] as $id => $regular ) {
			$pairs[] = array( (float) $regular, (float) ( $prices['sale_price'][ $id ] ?? 0 ) );
		}
	} else {
		$pairs[] = array( (float) $product->get_regular_price(), (float) $product->get_sale_price() );
	}
	$best = 0;
	foreach ( $pairs as list( $regular, $sale ) ) {
		if ( $regular > 0 && $sale > 0 && $sale < $regular ) {
			$best = max( $best, (int) floor( ( $regular - $sale ) / $regular * 100 ) );
		}
	}
	return $best;
}

// Approved copy: "Add to Cart" on cards and product pages (WooCommerce default is "Add to cart"); other button texts unchanged.
add_filter( 'woocommerce_product_single_add_to_cart_text', static fn( $text ) => 'Add to cart' === $text ? __( 'Add to Cart', 'atmocare' ) : $text );
// Variable cards keep the approved "Add to Cart" label but link to the product page (aria-label below names the options step).
add_filter( 'woocommerce_product_add_to_cart_text', static fn( $text, $product = null ) => ( 'Add to cart' === $text || ( $product instanceof WC_Product && $product->is_type( 'variable' ) && $product->is_purchasable() ) ) ? __( 'Add to Cart', 'atmocare' ) : $text, 10, 2 );
// The accessible name must contain the visible "Add to Cart" (WCAG 2.5.3 label in name).
add_filter(
	'woocommerce_product_add_to_cart_description',
	static fn( $text, $product = null ) => ( $product instanceof WC_Product && $product->is_type( 'variable' ) && $product->is_purchasable() )
		/* translators: %s: product name */
		? sprintf( __( 'Add to Cart: choose options for &ldquo;%s&rdquo;', 'atmocare' ), $product->get_name() )
		: $text,
	10,
	2
);

// Approved tab label is "Reviews"; the count is added only once reviews exist.
add_filter(
	'woocommerce_product_tabs',
	static function ( array $tabs ): array {
		global $product;
		if ( isset( $tabs['reviews'] ) && $product instanceof WC_Product ) {
			$count                    = $product->get_review_count();
			$tabs['reviews']['title'] = $count ? sprintf( /* translators: %d: review count */ __( 'Reviews (%d)', 'atmocare' ), $count ) : __( 'Reviews', 'atmocare' );
		}
		return $tabs;
	},
	20
);
