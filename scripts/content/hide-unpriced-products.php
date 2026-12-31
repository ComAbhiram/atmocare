<?php
/**
 * Owner request, 2026-12-31: hide the five products that still have the AED 1 placeholder price (draft, nothing deleted).
 * Blue Host stays published on purpose. Publish a product again once its real price is set.
 * Usage: bash scripts/wp.sh eval-file scripts/content/hide-unpriced-products.php
 */
foreach ( array( 'aromatic-candles', 'fabric-spray', 'car-mist', 'perfumes', 'fragrance-mist-commercial' ) as $slug ) {
	$post    = get_page_by_path( $slug, OBJECT, 'product' );
	$product = $post ? wc_get_product( $post->ID ) : WP_CLI::error( "Product not found: $slug" );
	if ( 'publish' === $product->get_status() && (float) $product->get_price() <= 1 ) {
		$product->set_status( 'draft' );
		$product->save();
		WP_CLI::log( 'Hidden: ' . $product->get_name() );
	}
}
delete_transient( 'atmocare_mega_menu' );
do_action( 'cache_enabler_clear_complete_cache' );
WP_CLI::success( 'Done.' );
