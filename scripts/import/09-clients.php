<?php
/**
 * Clients page fields, copied from the approved clients.html. Fills only empty fields.
 * Run: bash scripts/wp.sh eval-file scripts/import/09-clients.php
 *
 * @package Atmocare
 */

require __DIR__ . '/lib.php';

$page = get_page_by_path( 'clients' );
if ( ! $page ) {
	WP_CLI::error( 'Clients page missing.' );
}
$id = $page->ID;
$x  = atmo_xpath( 'clients.html' );
$c  = 'atmo_cls';

$img = atmo_node( $x, '//img[' . $c( 'page-hero__img' ) . ']' );
atmo_field( 'banner_image', atmo_media( $img->getAttribute( 'src' ) ), $id );
atmo_field( 'banner_title', atmo_text( $x, '//h1' ), $id );

$s = atmo_node( $x, '//section[' . $c( 'client-wall' ) . ']' );
atmo_field( 'wall_eyebrow', atmo_text( $x, './/*[' . $c( 'section-heading__eyebrow' ) . ']', $s ), $id );
atmo_field( 'wall_title', atmo_text( $x, './/h2', $s ), $id );
atmo_field( 'wall_text', atmo_text( $x, './/*[' . $c( 'section-heading__text' ) . ']', $s ), $id );
$rows = array();
foreach ( $x->query( './/li[' . $c( 'client-cell' ) . ']', $s ) as $li ) {
	$main  = atmo_node( $x, './img[not(' . $c( 'client-cell__logo--hover' ) . ')]', $li );
	$hover = atmo_node( $x, './img[' . $c( 'client-cell__logo--hover' ) . ']', $li );
	preg_match( '/client-cell__logo--(lg-mark|lg|solid)\b/', $main->getAttribute( 'class' ), $m );
	$rows[] = array(
		'logo'       => atmo_media( $main->getAttribute( 'src' ), $main->getAttribute( 'alt' ) ),
		'size'       => $m[1] ?? '',
		'hover_logo' => $hover ? atmo_media( $hover->getAttribute( 'src' ) ) : 0,
	);
}
atmo_field( 'wall_logos', $rows, $id );

$s = atmo_node( $x, '//section[@id="client-testimonials"]' );
atmo_field( 'testi_eyebrow', atmo_text( $x, './/*[' . $c( 'section-heading__eyebrow' ) . ']', $s ), $id );
atmo_field( 'testi_title', atmo_text( $x, './/h2', $s ), $id );

atmo_cta( $x, $id );
WP_CLI::success( 'Clients page prefilled (' . count( $rows ) . ' logos).' );
