<?php
/**
 * Header rule: one service stays a plain link, two or more become one "Services" dropdown. Changes nothing.
 * Usage: bash scripts/wp.sh eval-file scripts/tests/services-menu.php
 */
$services = array();
add_filter( 'get_pages', function () use ( &$services ) { return $services; } );
$item  = static fn( string $title, int $page ) => array( 'title' => $title, 'url' => '#', 'current' => false, 'target' => '', 'classes' => array(), 'page' => $page );
$items = array( $item( 'Home', 0 ), $item( 'Service A', 901 ), $item( 'Sale', 0 ), $item( 'Service B', 902 ) );
$page  = static fn( int $id ) => new WP_Post( (object) array( 'ID' => $id, 'post_type' => 'page', 'post_title' => "Service $id", 'post_status' => 'publish', 'filter' => 'raw' ) );
$names = static fn() => implode( ',', array_column( atmocare_services_menu( $items ), 'title' ) );
$check = static function ( string $label, string $want ) use ( $names ) {
	$got = $names();
	$got === $want ? WP_CLI::log( "ok   $label" ) : WP_CLI::error( "$label: expected $want, got $got" );
};
$check( 'no service', 'Home,Service A,Sale,Service B' );
$services = array( $page( 901 ) );
$check( 'one service', 'Home,Service A,Sale,Service B' );
$services = array( $page( 901 ), $page( 902 ) );
$check( 'two services', 'Home,Services,Sale' );
count( atmocare_services_menu( $items )[1]['children'] ) === 2 || WP_CLI::error( 'the dropdown must list both services' );
WP_CLI::success( 'Services menu rule holds.' );
