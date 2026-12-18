<?php
/**
 * Shop page banner and category banners/introductions, copied from the approved shop.html / shop.js.
 * Idempotent: only empty fields are filled. Run: bash scripts/wp.sh eval-file scripts/import/06-shop.php
 *
 * @package Atmocare
 */

require __DIR__ . '/lib.php';

$shop = wc_get_page_id( 'shop' );
if ( $shop <= 0 ) {
	WP_CLI::error( 'WooCommerce shop page is not set.' );
}
$x = atmo_xpath( 'shop.html' );
if ( ! get_field( 'banner_image', $shop ) ) {
	atmo_field( 'banner_image', atmo_media( 'assets/img/pages/banner-shop-all.webp' ), $shop );
}
if ( ! get_field( 'banner_title', $shop ) ) {
	atmo_field( 'banner_title', atmo_text( $x, '//h1' ), $shop );
}

// Category intro copy lives in shop.js as JS string arrays; read each quoted paragraph.
$js     = (string) file_get_contents( ATMO_SRC . 'assets/js/shop.js' );
$intros = array();
if ( preg_match( '/const CATEGORY_INTROS = \{(.*?)\n  \};/s', $js, $block ) ) {
	foreach ( array( 'oils', 'diffusers' ) as $key ) {
		if ( preg_match( '/\b' . $key . ':\s*\[(.*?)\]/s', $block[1], $list ) && preg_match_all( "/'((?:[^'\\\\]|\\\\.)*)'/", $list[1], $parts ) ) {
			$intros[ $key ] = implode( "\n\n", array_map( 'stripslashes', $parts[1] ) );
		}
	}
}
$map = array(
	'diffusers' => array( 'scent-solutions', 'assets/img/pages/banner-scent-solutions.webp' ),
	'oils'      => array( 'aromatic-oils', 'assets/img/pages/banner-aromatic-oils.webp' ),
);
foreach ( $map as $key => list( $slug, $banner ) ) {
	$term = get_term_by( 'slug', $slug, 'product_cat' );
	if ( ! $term ) {
		WP_CLI::warning( "Category {$slug} missing." );
		continue;
	}
	$id = 'product_cat_' . $term->term_id;
	if ( ! get_field( 'banner_image', $id ) ) {
		update_field( 'banner_image', atmo_media( $banner ), $id );
	}
	if ( ! get_field( 'intro', $id ) && ! empty( $intros[ $key ] ) ) {
		update_field( 'intro', $intros[ $key ], $id );
	}
}
// Category banner sublines, copied from the approved shop.js (CATEGORY_SUBLINES). Fills only empty fields.
foreach ( array( 'scent-solutions' => 'Signature scents and diffusers that shape how every space feels.', 'aromatic-oils' => 'Pure fragrance drawn from flowers, fruits, leaves and bark.' ) as $slug => $line ) {
	$term = get_term_by( 'slug', $slug, 'product_cat' );
	if ( $term ) {
		atmo_field( 'banner_text', $line, 'term_' . $term->term_id );
	}
}
WP_CLI::success( 'Shop banner and category banners/intros prefilled (' . count( $intros ) . ' intros found).' );
