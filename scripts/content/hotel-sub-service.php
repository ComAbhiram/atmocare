<?php
/**
 * Gives the second Scent Contracting card, "Hotel Reception, Downtown Dubai", its own sub-service page. Its card opened
 * the Corporate page until now, so the new page starts with that page's sections; edit them under Services.
 * Safe to run again: it never overwrites an existing page or a card link that was changed.
 * Usage: bash scripts/wp.sh eval-file scripts/content/hotel-sub-service.php
 */
$title     = 'Hotel Reception, Downtown Dubai';
$service   = get_page_by_path( 'scent-contracting' );
$corporate = get_page_by_path( 'scent-contracting/corporate-scent-contracting' );
if ( ! $service || ! $corporate ) {
	WP_CLI::error( 'Scent Contracting or its Corporate page was not found.' );
}
$page = get_page_by_path( 'scent-contracting/' . sanitize_title( $title ) );
$id   = $page ? $page->ID : 0;
if ( ! $id ) {
	$meta = array();
	foreach ( get_post_meta( $corporate->ID ) as $key => $values ) {
		// Section fields and their "_name" field keys; not SEO data, edit locks or banner texts written for the other page.
		$name = ltrim( $key, '_' );
		if ( preg_match( '~^(banner_(image|visible)|proj_|features_)~', $name ) ) {
			$meta[ $key ] = maybe_unserialize( $values[0] );
		}
	}
	$meta['_wp_page_template'] = 'page-templates/scent-project.php';
	$id = wp_insert_post( wp_slash( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'post_parent' => $service->ID, 'menu_order' => 1, 'post_author' => (int) $corporate->post_author, 'comment_status' => 'closed', 'meta_input' => $meta ) ), true );
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $id );
	}
	WP_CLI::log( "Created page $id: " . get_permalink( $id ) );
}
foreach ( (array) get_field( 'projects_cards', $service->ID, false ) as $i => $unused ) {
	$key = "projects_cards_{$i}_page";
	if ( get_post_meta( $service->ID, "projects_cards_{$i}_title", true ) === $title && (int) get_post_meta( $service->ID, $key, true ) === $corporate->ID ) {
		update_post_meta( $service->ID, $key, $id );
		WP_CLI::log( 'Card ' . ( $i + 1 ) . ' now opens it.' );
	}
}
WP_CLI::success( 'Done.' );
