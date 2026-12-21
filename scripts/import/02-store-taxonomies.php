<?php
/**
 * Global product attributes and their terms. Values come only from the approved HTML (shop filters, colour swatches)
 * and the owner's product sheet "Lists" tab. Idempotent.
 */

defined( 'WP_CLI' ) || exit;
require __DIR__ . '/lib.php';

/**
 * Create a global attribute once; returns its taxonomy name.
 */
function atmo_attribute( string $slug, string $label ): string {
	$id = wc_attribute_taxonomy_id_by_name( $slug );
	if ( ! $id ) {
		$id = wc_create_attribute( array( 'name' => $label, 'slug' => $slug, 'type' => 'select', 'order_by' => 'menu_order', 'has_archives' => false ) );
		if ( is_wp_error( $id ) ) {
			WP_CLI::error( $id->get_error_message() );
		}
	}
	$tax = wc_attribute_taxonomy_name( $slug );
	if ( ! taxonomy_exists( $tax ) ) {
		register_taxonomy( $tax, 'product', array( 'hierarchical' => false ) ); // available within this run
	}
	return $tax;
}

function atmo_term( string $tax, string $name, string $slug = '', int $order = 0 ): int {
	$slug = $slug ?: sanitize_title( $name );
	$term = get_term_by( 'slug', $slug, $tax );
	$id   = $term ? $term->term_id : wp_insert_term( $name, $tax, array( 'slug' => $slug ) )['term_id'];
	update_term_meta( $id, 'order', $order );
	return (int) $id;
}

$colour = atmo_attribute( 'colour', 'Colour' );
foreach ( array( array( 'Black', '#16141A' ), array( 'White', '#FFFFFF' ), array( 'Silver', '#C9CBCF' ) ) as $i => [ $name, $hex ] ) {
	$id = atmo_term( $colour, $name, '', $i );
	if ( ! get_term_meta( $id, 'product_attribute_color', true ) ) { // Field of the Variation Swatches plugin.
		update_term_meta( $id, 'product_attribute_color', $hex );
	}
}

$type = atmo_attribute( 'product-type', 'Product Type' );
foreach ( array( 'Scent Diffuser', 'Commercial Diffuser', 'Home Scent', 'Corporate Gifts', 'Fragrance Mist' ) as $i => $name ) {
	atmo_term( $type, $name, '', $i );
}

$coverage = atmo_attribute( 'coverage', 'Coverage' );
foreach ( array( array( 'Small Area', 'small' ), array( 'Small to Medium Area', 'small-to-medium' ), array( 'Medium Area', 'medium' ), array( 'Large Area', 'large' ), array( 'Lobby / Commercial', 'lobby' ), array( 'Car & Table Top', 'car-and-table-top' ), array( 'Home & Office', 'home-and-office' ), array( 'Eco Friendly', 'eco-friendly' ), array( 'White Label', 'white-label' ) ) as $i => [ $name, $slug ] ) {
	atmo_term( $coverage, $name, $slug, $i );
}

$collection = atmo_attribute( 'collection', 'Collection' );
foreach ( array( array( 'Luxurious', 'luxurious' ), array( 'Signature Collection', 'signature' ), array( 'Aquatic', 'aquatic' ), array( 'Arabic', 'arabic' ) ) as $i => [ $name, $slug ] ) {
	atmo_term( $collection, $name, $slug, $i );
}

$family = atmo_attribute( 'fragrance-family', 'Fragrance Family' );
foreach ( array( array( 'Fresh & Sweet', 'fresh-sweet' ), array( 'Citrus', 'citrus' ), array( 'Floral', 'floral' ), array( 'Fruity', 'fruity' ), array( 'Woody', 'woody' ), array( 'Foody', 'foody' ) ) as $i => [ $name, $slug ] ) {
	$id = atmo_term( $family, $name, $slug, $i );
	if ( ! get_term_meta( $id, 'tile_image', true ) ) {
		$img = atmo_media( "assets/img/filters/family-{$slug}.jpg", '' );
		if ( $img ) {
			update_field( 'tile_image', $img, "term_{$id}" );
		}
	}
}

$usage = atmo_attribute( 'usage', 'Usage' );
foreach ( array( array( 'Home', 'home' ), array( 'Office', 'office' ), array( 'Hotel & Lobby', 'hotel' ), array( 'Retail', 'retail' ), array( 'Commercial', 'commercial' ), array( 'Car', 'car' ) ) as $i => [ $name, $slug ] ) {
	atmo_term( $usage, $name, $slug, $i );
}

delete_transient( 'wc_attribute_taxonomies' );
WP_CLI::success( 'Store attributes ready.' );
