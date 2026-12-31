<?php
/**
 * Owner request, 2026-12-31: no "Hygiene and Industrial products" on the home page, info@atmocare.com as the only contact
 * email shown to visitors, and two buttons (Shop Now, Book a Site Visit) on the Scent Contracting closing banner.
 * Running it again changes nothing. "Hygiene and safety reasons" in the refund policy is ordinary wording and stays.
 * Usage: bash scripts/wp.sh eval-file scripts/content/contact-email-and-site-visit.php
 */
global $wpdb;
$home = (int) get_option( 'page_on_front' );
foreach ( array(
	'about_more' => array( 'specializes in Scent, Hygiene, and Industrial Product Solutions', 'specializes in Scent Solutions' ),
	'cta_text'   => array( 'range of fragrance, scenting, hygiene and industrial solutions', 'range of fragrance and scenting solutions' ),
) as $key => list( $old, $new ) ) {
	$text = (string) get_post_meta( $home, $key, true );
	if ( str_contains( $text, $old ) ) {
		update_post_meta( $home, $key, wp_slash( str_replace( $old, $new, $text ) ) );
		WP_CLI::log( "Home: $key" );
	}
}

$email = static fn( $v ) => map_deep( $v, static fn( $s ) => is_string( $s ) ? str_replace( 'support@atmocare.com', 'info@atmocare.com', $s ) : $s );
foreach ( $wpdb->get_results( "SELECT m.post_id, m.meta_key FROM $wpdb->postmeta m JOIN $wpdb->posts p ON p.ID=m.post_id AND p.post_type IN ('page','post','product') WHERE m.meta_value LIKE '%support@atmocare.com%'" ) as $r ) {
	update_post_meta( $r->post_id, $r->meta_key, wp_slash( $email( get_post_meta( $r->post_id, $r->meta_key, true ) ) ) );
	WP_CLI::log( "Email: $r->post_id $r->meta_key" );
}
foreach ( $wpdb->get_col( "SELECT option_name FROM $wpdb->options WHERE option_name LIKE 'options\\_%' AND option_value LIKE '%support@atmocare.com%'" ) as $name ) {
	update_option( $name, $email( get_option( $name ) ) );
	WP_CLI::log( "Email: $name" );
}
kses_remove_filters(); // Command line has no user; keep the policy markup as it is.
foreach ( $wpdb->get_results( "SELECT ID, post_content FROM $wpdb->posts WHERE post_type IN ('page','post','product') AND post_content LIKE '%support@atmocare.com%'" ) as $r ) {
	wp_update_post( wp_slash( array( 'ID' => $r->ID, 'post_content' => $email( $r->post_content ) ) ) );
	WP_CLI::log( "Email: page $r->ID" );
}

$service = get_page_by_path( 'scent-contracting' )->ID;
foreach ( array(
	'cta_button_primary'   => array( 'title' => 'Shop Now', 'url' => wc_get_page_permalink( 'shop' ), 'target' => '' ),
	'cta_button_secondary' => array( 'title' => 'Book a Site Visit', 'url' => get_permalink( get_page_by_path( 'contact' ) ), 'target' => '' ),
) as $name => $link ) {
	if ( get_post_meta( $service, $name, true ) != $link ) { // phpcs:ignore Universal.Operators.StrictComparisons -- key order may differ.
		update_post_meta( $service, $name, wp_slash( $link ) );
		WP_CLI::log( "Scent Contracting: $name" );
	}
}
do_action( 'cache_enabler_clear_complete_cache' );
WP_CLI::success( 'Done.' );
