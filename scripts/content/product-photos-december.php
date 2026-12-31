<?php
/**
 * Owner request, 2026-12-31: product photos from the "Atmocare products nov_23" folder, prepared as cut-outs on a
 * transparent 1000 x 1000 canvas. New photos come first; older photos stay in the gallery only where they show something
 * the new set does not. Nothing is deleted from the Media Library.
 * Photos are not in Git. Usage: wp eval-file product-photos-december.php <folder with the photos and manifest.json>
 */
require_once ABSPATH . 'wp-admin/includes/image.php';
$dir      = rtrim( $args[0] ?? '', '/' );
$manifest = is_readable( "$dir/manifest.json" ) ? json_decode( file_get_contents( "$dir/manifest.json" ), true ) : null;
if ( ! $manifest ) {
	WP_CLI::error( 'manifest.json not found.' );
}
// Older photos to keep: inside views, oil bottles, the only large black Aura, white Breeze, Spark Pro in a room.
$keep = array( 130 => array( 127 ), 72 => array( 69 ), 68 => array( 66, 67 ), 256 => array( 254, 255 ), 61 => array( 58, 59 ), 144 => array( 141, 143 ), 235 => array( 234 ) );

$import = static function ( string $file, string $title, string $alt, int $parent ) use ( $dir ): int {
	$slug = 'atmocare-' . pathinfo( $file, PATHINFO_FILENAME );
	$old  = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'name' => $slug, 'fields' => 'ids', 'numberposts' => 1 ) );
	if ( $old ) {
		return $old[0];
	}
	if ( ! is_readable( "$dir/$file" ) ) {
		WP_CLI::error( "Missing photo: $file" );
	}
	$up = wp_upload_bits( $file, null, file_get_contents( "$dir/$file" ) );
	if ( $up['error'] ) {
		WP_CLI::error( $up['error'] );
	}
	$id = wp_insert_attachment( array( 'post_title' => $title, 'post_name' => $slug, 'post_mime_type' => 'image/webp', 'post_status' => 'inherit' ), $up['file'], $parent, true );
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $id->get_error_message() );
	}
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $up['file'] ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	return $id;
};

foreach ( $manifest as $pid => $photos ) {
	$pid     = (int) $pid;
	$product = wc_get_product( $pid );
	if ( ! $product ) {
		WP_CLI::error( "Product $pid not found." );
	}
	$name = $product->get_name();
	WP_CLI::log( "$name before: " . $product->get_image_id() . ' / ' . implode( ',', $product->get_gallery_image_ids() ) . ' / card ' . get_post_meta( $pid, 'card_image', true ) );
	$ids   = array();
	$first = array(); // First photo of each colour, for the variations.
	foreach ( $photos as $n => list( $file, $colour ) ) {
		$ids[]  = $import( $file, "$name photo " . ( $n + 1 ), "$name scent diffuser" . ( $colour ? " in $colour" : '' ) . ', view ' . ( $n + 1 ), $pid );
		$first += array( $colour => end( $ids ) );
	}
	$product->set_image_id( $ids[0] );
	$product->set_gallery_image_ids( array_merge( array_slice( $ids, 1 ), $keep[ $pid ] ?? array() ) );
	$product->save();
	$card = preg_replace( '/-scent-diffuser.*/', '-scent-diffuser-card-photo.webp', $photos[0][0] );
	update_field( 'field_atmo_product_card_image', $import( $card, "$name card photo", "$name scent diffuser", $pid ), $pid );
	foreach ( $product->is_type( 'variable' ) ? $product->get_children() : array() as $vid ) {
		$variation = wc_get_product( $vid );
		$colour    = sanitize_title( $variation->get_attribute( 'pa_colour' ) );
		if ( isset( $first[ $colour ] ) ) {
			$variation->set_image_id( $first[ $colour ] );
			$variation->save();
		}
	}
	WP_CLI::log( "$name after: " . implode( ',', $ids ) . ' + ' . implode( ',', $keep[ $pid ] ?? array() ) . ' / card ' . get_post_meta( $pid, 'card_image', true ) );
}
delete_transient( 'atmocare_mega_menu' );
do_action( 'cache_enabler_clear_complete_cache' );
WP_CLI::success( 'Done.' );
