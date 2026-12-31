<?php
/**
 * Owner request, 2026-12-31: Blue Host costs the same as Leather Touch.
 * Usage: bash scripts/wp.sh eval-file scripts/content/blue-host-price.php
 */
$find = static function ( string $name ) {
	$found = array_values( array_filter( wc_get_products( array( 'limit' => -1, 'status' => array( 'publish', 'draft' ) ) ), static fn( $p ) => $name === $p->get_name() ) );
	return $found[0] ?? WP_CLI::error( "Product not found: $name" );
};
$from = $find( 'Leather Touch' );
$to   = $find( 'Blue Host' );
if ( ! $from->is_type( 'simple' ) || ! $to->is_type( 'simple' ) || (float) $from->get_regular_price() <= 1 ) {
	WP_CLI::error( 'Expected two simple products and a real price on Leather Touch.' );
}
WP_CLI::log( "Before: {$to->get_regular_price()}/{$to->get_sale_price()}" );
$to->set_regular_price( $from->get_regular_price() );
$to->set_sale_price( $from->get_sale_price() );
$to->delete_meta_data( '_atmocare_placeholder_price' );
$to->save();
delete_transient( 'atmocare_mega_menu' );
do_action( 'cache_enabler_clear_complete_cache' );
WP_CLI::success( "Blue Host: {$to->get_regular_price()}/{$to->get_sale_price()}" );
