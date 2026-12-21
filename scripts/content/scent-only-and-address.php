<?php
/**
 * Owner request, 2026-12-21: remove Hygiene Solutions and Industrial Products as things Atmocare offers, and change the
 * company address and Contact map to Al Raeesi Complex. Replaces exact phrases only, so other edits are kept and running
 * it again changes nothing. Ordinary uses of the words stay ("industrial grade diffusers", "for hygiene and safety reasons").
 * Usage: bash scripts/wp.sh eval-file scripts/content/scent-only-and-address.php
 */
$phrases = array(
	// Home, About and footer.
	'with the right scent, hygiene and industrial solutions for every space' => 'with the right scent solutions for every space',
	'specializes in Scent, Hygiene, and Industrial Product Solutions'        => 'specializes in Scent Solutions',
	'Scent, hygiene and industrial product solutions for'                    => 'Scent solutions for',
	'in specialized domains such as professional Scent, Industrial Products, and Hygiene Solutions' => 'in professional Scent Solutions',
	'top-notch Scent Solutions, Industrial Products, and Hygiene Solutions'  => 'top-notch Scent Solutions',
	'in the realms of Scent, Hygiene, and Industrial product solutions'      => 'in the realm of scent solutions',
	'Aroma Solutions and Hygiene Solutions'                                  => 'Aroma Solutions',
	// Search titles and descriptions.
	'Hygiene Solutions in UAE | Atmocare'                                    => 'Scent Solutions in UAE | Atmocare',
	'hygiene solutions in UAE. We also offer quality industrial products for the oil and gas industry across the…' => 'scent solutions in UAE.',
	'scent and scent solutions'                                              => 'scent solutions',
	'in the scent, hygiene & industrial products market'                     => 'in the scent market',
	'Aroma and Scent & hygiene solutions in UAE. We also offer industrial products like safety, maintenance…' => 'Aroma and Scent solutions in UAE.',
	'latest Aroma, scent, hygiene and industrial products marketing'         => 'latest Aroma and scent marketing',
	'we provide top hygiene solutions in UAE'                                => 'we provide top scent solutions in UAE',
	// Address.
	'Office No 105, Al Kazan Building,'                                      => 'Office No. 3, Al Raeesi Complex,',
	'Office 105, Al Kazan Building, Umm Ramool, Dubai, United Arab Emirates' => 'Office No. 3, Al Raeesi Complex, Street 3 B, Umm Ramool, Dubai',
);
$clean = static function ( string $text ) use ( $phrases ): string {
	$text = strtr( $text, array( "\r\n" => "\n" ) );
	$text = str_replace( array_keys( $phrases ), array_values( $phrases ), $text );
	// The rest of the old product description, cut at different places: "... safeguarding the health and hygiene".
	$text = preg_replace( '~(top scent solutions in UAE\.) Our products have been tested and ensured safeguarding.*$~su', '$1', $text );
	return 'hygiene solutions in UAE' === $text ? 'scent solutions in UAE' : $text; // About page focus keyphrase.
};

global $wpdb;
$changed = array();
foreach ( $wpdb->get_results( "SELECT m.post_id, m.meta_key, m.meta_value FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID = m.post_id AND p.post_type IN ('page','post','product') WHERE m.meta_value REGEXP 'hygien|industrial|kazan'" ) as $row ) {
	$new = is_serialized( $row->meta_value ) ? $row->meta_value : $clean( $row->meta_value );
	if ( 'info_cards_0_lines' === $row->meta_key ) {
		$new = str_replace( 'Umm Ramool, Dubai, United Arab Emirates.', 'Street 3 B, Umm Ramool, Dubai.', $new );
	}
	if ( strtr( $row->meta_value, array( "\r\n" => "\n" ) ) !== $new ) {
		update_post_meta( $row->post_id, $row->meta_key, wp_slash( $new ) );
		$changed[ $row->post_id ] = true;
	}
}
kses_remove_filters(); // Command line has no user; keep the policy markup as it is.
foreach ( $wpdb->get_results( "SELECT ID, post_content FROM {$wpdb->posts} WHERE post_type IN ('page','post','product') AND post_content LIKE '%kazan%'" ) as $row ) {
	$new = str_replace( 'Office 105, Al Kazan Building, Umm Ramool, Dubai, United Arab Emirates', $phrases['Office 105, Al Kazan Building, Umm Ramool, Dubai, United Arab Emirates'], $row->post_content );
	if ( $new !== $row->post_content ) {
		wp_update_post( wp_slash( array( 'ID' => $row->ID, 'post_content' => $new ) ) );
		$changed[ $row->ID ] = true;
	}
}
foreach ( $wpdb->get_results( "SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name LIKE 'options\\_%' AND option_value REGEXP 'hygien|industrial|kazan'" ) as $row ) {
	$new = 'options_address' === $row->option_name ? "Office No. 3,\nAl Raeesi Complex,\nStreet 3 B, Umm Ramool,\nDubai" : ( is_serialized( $row->option_value ) ? $row->option_value : $clean( $row->option_value ) );
	if ( $new !== $row->option_value ) {
		update_option( $row->option_name, $new );
		WP_CLI::log( "Theme Settings: $row->option_name" );
	}
}
// Same Google listing (Atmocare, already at the new address), now centred on it and zoomed to street level.
$contact = get_page_by_path( 'contact' );
$map     = (string) get_post_meta( $contact->ID, 'map_url', true );
$new     = str_replace( '!1d14437.629868870483!2d55.376046!3d25.2231974!', '!1d3609.4!2d55.3632864!3d25.2277491!', $map );
if ( $new !== $map ) {
	update_post_meta( $contact->ID, 'map_url', $new );
	WP_CLI::log( 'Contact map centred.' );
}
if ( function_exists( 'YoastSEO' ) ) {
	$repository = YoastSEO()->classes->get( \Yoast\WP\SEO\Repositories\Indexable_Repository::class );
	$builder    = YoastSEO()->classes->get( \Yoast\WP\SEO\Builders\Indexable_Builder::class );
	foreach ( array_keys( $changed ) as $id ) {
		$builder->build_for_id_and_type( $id, 'post', $repository->find_by_id_and_type( $id, 'post' ) );
	}
}
WP_CLI::log( count( $changed ) . ' pages and products changed.' );
foreach ( $wpdb->get_results( "SELECT p.ID, p.post_title, m.meta_key k, m.meta_value v FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID=m.post_id AND p.post_type<>'revision' WHERE m.meta_value REGEXP 'hygien|industrial|kazan' UNION SELECT ID, post_title, 'content', post_content FROM {$wpdb->posts} WHERE post_type<>'revision' AND CONCAT(post_title,post_content,post_excerpt) REGEXP 'hygien|industrial|kazan'" ) as $row ) {
	preg_match( '~.{0,40}(?:hygien|industrial|kazan).{0,30}~iu', wp_strip_all_tags( $row->v ), $m );
	WP_CLI::log( "still there: $row->ID $row->post_title ($row->k): " . ( $m[0] ?? '' ) );
}
WP_CLI::success( 'Done.' );
