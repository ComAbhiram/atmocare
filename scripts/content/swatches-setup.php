<?php
/**
 * Variation Swatches for WooCommerce (woo-variation-swatches): attribute types, swatch colours and plugin settings.
 * Colours come from the old "Swatch colour" term field and are not overwritten once set in the plugin. Safe to re-run.
 * Run: bash scripts/wp.sh eval-file scripts/content/swatches-setup.php
 */

defined( 'WP_CLI' ) || exit;

if ( ! function_exists( 'woo_variation_swatches' ) ) {
	WP_CLI::error( 'Install and activate the plugin first: wp plugin install woo-variation-swatches --activate' );
}

$id = wc_attribute_taxonomy_id_by_name( 'pa_colour' );
if ( ! $id ) {
	WP_CLI::error( 'Attribute "Colour" (pa_colour) not found.' );
}
$attribute = wc_get_attribute( $id );
$result    = wc_update_attribute( $id, array( 'name' => $attribute->name, 'slug' => $attribute->slug, 'type' => 'color', 'order_by' => $attribute->order_by, 'has_archives' => $attribute->has_archives ) );
if ( is_wp_error( $result ) ) {
	WP_CLI::error( $result );
}

foreach ( get_terms( array( 'taxonomy' => 'pa_colour', 'hide_empty' => false ) ) as $term ) {
	$hex = sanitize_hex_color( (string) get_term_meta( $term->term_id, 'swatch_hex', true ) );
	if ( $hex && ! get_term_meta( $term->term_id, 'product_attribute_color', true ) ) {
		update_term_meta( $term->term_id, 'product_attribute_color', $hex );
	}
	WP_CLI::log( "{$term->name}: " . get_term_meta( $term->term_id, 'product_attribute_color', true ) );
}

// Look of the approved design (round, no tooltip, name in the option label); the theme styles the swatches.
update_option(
	'woo_variation_swatches',
	array_merge(
		(array) get_option( 'woo_variation_swatches', array() ),
		array(
			'enable_tooltip'       => 'no',
			'shape_style'          => 'rounded',
			'show_variation_label' => 'no',
			'show_on_archive'      => 'no',
		)
	)
);
WP_CLI::success( 'Colour swatches are ready.' );
