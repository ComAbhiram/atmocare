<?php
/**
 * Owner decision 2026-12-17: products with no price in the spreadsheet get a placeholder price of AED 1
 * and are published, so the catalogue can be reviewed. Each is flagged with _atmocare_placeholder_price
 * so it can be listed and must be replaced before launch:
 *   wp post list --post_type=product --meta_key=_atmocare_placeholder_price --fields=ID,post_title
 * Only products and variations with no price at all are touched; real prices are never overwritten.
 * Run: bash scripts/wp.sh eval-file scripts/import/07-placeholder-prices.php
 *
 * @package Atmocare
 */

defined( 'WP_CLI' ) || exit;

const ATMO_PLACEHOLDER_PRICE = '1';

$ids = get_posts(
	array(
		'post_type'   => 'product',
		'post_status' => array( 'draft', 'publish' ),
		'fields'      => 'ids',
		'numberposts' => -1,
		'meta_key'    => '_atmocare_source', // phpcs:ignore WordPress.DB.SlowDBQuery
	)
);
$done = 0;
foreach ( $ids as $id ) {
	$product = wc_get_product( $id );
	if ( ! $product ) {
		continue;
	}
	$items = $product->is_type( 'variable' ) ? array_filter( array_map( 'wc_get_product', $product->get_children() ) ) : array( $product );
	$set   = false;
	foreach ( $items as $item ) {
		if ( '' === (string) $item->get_regular_price() ) {
			$item->set_regular_price( ATMO_PLACEHOLDER_PRICE );
			$item->save();
			$set = true;
		}
	}
	if ( ! $set ) {
		continue;
	}
	if ( $product->is_type( 'variable' ) ) {
		WC_Product_Variable::sync( $id );
		$product = wc_get_product( $id );
	}
	$product->update_meta_data( '_atmocare_placeholder_price', '1' );
	$product->set_status( 'publish' );
	$product->save();
	++$done;
	WP_CLI::log( "AED 1  {$product->get_name()}" );
}
WP_CLI::success( "{$done} products given the AED 1 placeholder price and published." );
