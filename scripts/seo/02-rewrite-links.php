<?php
/**
 * Step 2 of 2 (after 01-url-structure.php and a rewrite flush): rewrites internal links stored in the database from
 * the previous new-site URLs (/product/<slug>/, /product-category/<slug>/, /<post>/, /<page>/, trailing slash) to the
 * current permalinks. Idempotent. Run: bash scripts/wp.sh eval-file scripts/seo/02-rewrite-links.php
 *
 * @package Atmocare
 */

require_once __DIR__ . '/slug-map.php';

$home  = untrailingslashit( home_url() );
$pairs = array();
$add   = static function ( string $old, string $new ) use ( &$pairs ) {
	if ( $old !== $new ) {
		$pairs[ $old ] = $new;
	}
};
$old_slug = array_flip( atmocare_seo_product_slugs() );
foreach ( get_posts( array( 'post_type' => 'product', 'post_status' => array( 'publish', 'draft', 'private' ), 'numberposts' => -1 ) ) as $p ) {
	$add( $home . '/product/' . ( $old_slug[ $p->post_name ] ?? $p->post_name ) . '/', get_permalink( $p ) );
}
foreach ( get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false ) ) as $t ) {
	$add( $home . '/product-category/' . $t->slug . '/', get_term_link( $t ) );
}
foreach ( get_posts( array( 'post_type' => 'post', 'post_status' => array( 'publish', 'draft', 'private' ), 'numberposts' => -1 ) ) as $p ) {
	$add( $home . '/' . $p->post_name . '/', get_permalink( $p ) );
}
foreach ( get_pages( array( 'post_status' => 'publish,draft,private' ) ) as $p ) {
	$uri = get_page_uri( $p );
	$add( $home . '/' . ( 'about-us' === $uri ? 'about' : $uri ) . '/', get_permalink( $p ) );
}
uksort( $pairs, static fn( $a, $b ) => strlen( $b ) - strlen( $a ) );
$total = 0;
foreach ( $pairs as $old => $new ) {
	foreach ( array( array( $old, $new ), array( str_replace( '/', '\/', $old ), str_replace( '/', '\/', $new ) ) ) as $pair ) {
		ob_start();
		WP_CLI::run_command( array( 'search-replace', $pair[0], $pair[1] ), array( 'all-tables' => true, 'precise' => true, 'skip-columns' => 'guid', 'format' => 'count' ) );
		$total += (int) trim( ob_get_clean() );
	}
}
WP_CLI::success( count( $pairs ) . " URL pairs checked, $total replacements." );
