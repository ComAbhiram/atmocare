<?php
/**
 * 404 page copy (Shared Sections > 404 Page), copied from the approved 404.html. Fills only empty fields.
 * Run: bash scripts/wp.sh eval-file scripts/import/13-404.php
 *
 * @package Atmocare
 */

require __DIR__ . '/lib.php';

$x = atmo_xpath( '404.html' );
$c = 'atmo_cls';
$s = atmo_node( $x, '//section[' . $c( 'err' ) . ']' );
atmo_field( 'error_title', atmo_text( $x, './/h1', $s ), 'option' );
atmo_field( 'error_text', atmo_text( $x, './/*[' . $c( 'pay-status__text' ) . ']', $s ), 'option' );
$actions = $x->query( './/*[' . $c( 'pay-status__actions' ) . ']/a', $s );
atmo_field( 'error_home', atmo_link( $actions->item( 0 ) ), 'option' );
atmo_field( 'error_shop', atmo_link( $actions->item( 1 ) ), 'option' );
atmo_field( 'error_search_label', atmo_text( $x, './/*[' . $c( 'pay-status__actions' ) . ']/button', $s ), 'option' );
atmo_field( 'error_more_title', atmo_text( $x, './/*[' . $c( 'err__more-title' ) . ']', $s ), 'option' );
atmo_field( 'error_contact', atmo_link( atmo_node( $x, './/*[' . $c( 'err__more-head' ) . ']/a', $s ) ), 'option' );
$cards = array();
foreach ( $x->query( './/a[' . $c( 'err__card' ) . ']', $s ) as $a ) {
	$cards[] = array(
		'image' => atmo_media( atmo_node( $x, './/img', $a )->getAttribute( 'src' ) ),
		'title' => atmo_text( $x, './/*[' . $c( 'err__card-name' ) . ']', $a ),
		'url'   => atmo_url( $a->getAttribute( 'href' ) ),
	);
}
atmo_field( 'error_cards', $cards, 'option' );
WP_CLI::success( '404 page copy imported (' . count( $cards ) . ' cards).' );
