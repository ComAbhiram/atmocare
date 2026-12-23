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

/**
 * Live search suggestions: GET /wp-json/atmocare/v1/search?q=term (public, read-only).
 * Uses the same WordPress search as the results page (title, excerpt and description), so the suggestions match
 * what "search" shows; the Store API only matches titles. An empty term returns the best sellers.
 */
add_action(
	'rest_api_init',
	static function () {
		register_rest_route(
			'atmocare/v1',
			'/search',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'args'                => array(
					'q' => array(
						'type'              => 'string',
						'default'           => '',
						'sanitize_callback' => 'wp_check_invalid_utf8', // Cleaned below: an entry that is only code or symbols finds nothing.
					),
				),
				'callback'            => static function ( WP_REST_Request $request ) {
					$typed   = trim( (string) $request['q'] );
					$term    = mb_substr( sanitize_text_field( $typed ), 0, 100 );
					if ( '' !== $typed && ! preg_match( '/[\p{L}\p{N}]/u', $term ) ) {
						return rest_ensure_response( array() );
					}
					$visible = wc_get_product_visibility_term_ids();
					$hidden  = array( $visible['exclude-from-search'] );
					if ( 'yes' === get_option( 'woocommerce_hide_out_of_stock_items' ) ) {
						$hidden[] = $visible['outofstock'];
					}
					$args = array(
						'post_type'      => 'product',
						'post_status'    => 'publish',
						'posts_per_page' => '' !== $term ? -1 : 6,
						'no_found_rows'  => true,
						'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
							array(
								'taxonomy' => 'product_visibility',
								'field'    => 'term_taxonomy_id',
								'terms'    => array_filter( $hidden ),
								'operator' => 'NOT IN',
							),
						),
					);
					if ( '' !== $term ) {
						$args['s'] = $term;
					} else {
						$args += array( 'meta_key' => 'total_sales', 'orderby' => 'meta_value_num', 'order' => 'DESC' ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
					}
					$posts = ( new WP_Query( $args ) )->posts;
					if ( '' !== $term ) {
						// Best match first: the name, then the URL slug or a category name (e.g. "diffuser", "oil"),
						// then the description only. Ties keep WordPress's order.
						// ponytail: ranks every match in PHP; fine for a catalogue of hundreds, use a search plugin beyond that.
						$rank = static function ( WP_Post $post ) use ( $term ): int {
							$cats = implode( ' ', wp_list_pluck( get_the_terms( $post, 'product_cat' ) ?: array(), 'name' ) );
							return ( false !== mb_stripos( $post->post_title, $term ) ? 4 : 0 )
								+ ( false !== mb_stripos( str_replace( '-', ' ', $post->post_name ) . ' ' . $cats, $term ) ? 2 : 0 );
						};
						$scores = array_map( $rank, $posts );
						$order  = array_keys( $posts );
						usort( $order, static fn( $a, $b ) => $scores[ $b ] <=> $scores[ $a ] ?: $a <=> $b );
						$posts = array_slice( array_map( static fn( $i ) => $posts[ $i ], $order ), 0, 6 );
					}
					$items = array();
					foreach ( $posts as $post ) {
						$image   = get_post_thumbnail_id( $post );
						$items[] = array(
							'name'      => wp_strip_all_tags( $post->post_title ),
							'permalink' => get_permalink( $post ),
							'image'     => $image ? (string) wp_get_attachment_image_url( $image, 'thumbnail' ) : '',
						);
					}
					return rest_ensure_response( $items );
				},
			)
		);
	}
);
