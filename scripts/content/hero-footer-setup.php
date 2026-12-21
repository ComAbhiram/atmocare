<?php
/**
 * One-time move to the per-slide hero and the Footer screen, using the site's own current content:
 *  - every home hero slide without a heading gets the heading, text and buttons all slides shared until now;
 *  - the footer link lists are filled from the footer menus.
 * Anything already filled in is left alone, so it can run again. Run: bash scripts/wp.sh eval-file scripts/content/hero-footer-setup.php
 */

defined( 'WP_CLI' ) || exit;

$home = (int) get_option( 'page_on_front' );
$n    = (int) get_post_meta( $home, 'hero_slides', true );
$map  = array( 'eyebrow' => 'hero_eyebrow', 'title' => 'hero_title', 'text' => 'hero_text', 'button_primary' => 'hero_button_primary', 'button_secondary' => 'hero_button_secondary' );
for ( $i = 0; $i < $n; $i++ ) {
	if ( '' !== (string) get_post_meta( $home, "hero_slides_{$i}_title", true ) ) {
		WP_CLI::log( "Slide {$i}: already has a heading." );
		continue;
	}
	foreach ( $map as $sub => $old ) {
		update_post_meta( $home, "hero_slides_{$i}_{$sub}", wp_slash( get_post_meta( $home, $old, true ) ) );
		update_post_meta( $home, "_hero_slides_{$i}_{$sub}", "field_atmo_home_hero_{$sub}" );
	}
	WP_CLI::log( "Slide {$i}: filled." );
}

foreach ( array( 'footer_quick' => 'footer_quick_links', 'footer_products' => 'footer_products_links', 'legal' => 'footer_legal_links' ) as $location => $field ) {
	if ( false !== get_option( "options_{$field}" ) ) {
		WP_CLI::log( "{$field}: already saved." );
		continue;
	}
	$rows = array_map(
		static fn( $i ) => array( 'link' => array( 'title' => $i['title'], 'url' => $i['url'], 'target' => $i['target'] ) ),
		atmocare_menu_items( $location )
	);
	update_field( "field_atmo_ts_{$field}", $rows, 'option' );
	WP_CLI::log( "{$field}: " . count( $rows ) . ' links.' );
}
do_action( 'cache_enabler_clear_complete_cache' );
WP_CLI::success( 'Hero slides and footer links are ready.' );
