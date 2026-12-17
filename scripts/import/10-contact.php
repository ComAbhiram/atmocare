<?php
/**
 * Contact page fields, copied from the approved contact.html. Fills only empty fields.
 * Run: bash scripts/wp.sh eval-file scripts/import/10-contact.php
 *
 * @package Atmocare
 */

require __DIR__ . '/lib.php';

$page = get_page_by_path( 'contact' );
if ( ! $page ) {
	WP_CLI::error( 'Contact page missing.' );
}
$id = $page->ID;
$x  = atmo_xpath( 'contact.html' );
$c  = 'atmo_cls';

$img = atmo_node( $x, '//img[' . $c( 'page-hero__img' ) . ']' );
atmo_field( 'banner_image', atmo_media( $img->getAttribute( 'src' ) ), $id );
atmo_field( 'banner_title', atmo_text( $x, '//h1' ), $id );

$s = atmo_node( $x, '//section[' . $c( 'cu-info' ) . ']' );
atmo_field( 'info_eyebrow', atmo_text( $x, './/*[' . $c( 'section-heading__eyebrow' ) . ']', $s ), $id );
atmo_field( 'info_title', atmo_text( $x, './/h2', $s ), $id );
atmo_field( 'map_url', atmo_node( $x, './/iframe', $s )->getAttribute( 'src' ), $id );
$kinds = array( 'i-pin' => 'address', 'i-phone' => 'phone', 'i-landline' => 'landline', 'i-mail' => 'email' );
$rows  = array();
foreach ( $x->query( './/li[' . $c( 'cu-item' ) . ']', $s ) as $li ) {
	$icon  = ltrim( atmo_node( $x, './/*[local-name()="use"]', $li )->getAttribute( 'href' ), '#' );
	$text  = atmo_node( $x, './/*[' . $c( 'cu-item__text' ) . ']', $li );
	$lines = array();
	$line  = '';
	foreach ( $text->childNodes as $n ) {
		if ( 'br' === $n->nodeName ) {
			$lines[] = trim( $line );
			$line    = '';
		} else {
			$line .= $n->textContent;
		}
	}
	$lines[] = trim( $line );
	$rows[]  = array(
		'kind'  => $kinds[ $icon ] ?? 'address',
		'title' => atmo_text( $x, './/h3', $li ),
		'lines' => implode( "\n", array_filter( array_map( static fn( $l ) => preg_replace( '/\s+/', ' ', $l ), $lines ) ) ),
	);
}
atmo_field( 'info_cards', $rows, $id );

$s = atmo_node( $x, '//section[' . $c( 'cu-form' ) . ']' );
$im = atmo_node( $x, './/figure//img', $s );
atmo_field( 'form_image', atmo_media( $im->getAttribute( 'src' ), $im->getAttribute( 'alt' ) ), $id );
atmo_field( 'form_title', atmo_text( $x, './/h2', $s ), $id );
atmo_field( 'form_text', atmo_text( $x, './/*[' . $c( 'section-heading__text' ) . ']', $s ), $id );
WP_CLI::success( 'Contact page prefilled (' . count( $rows ) . ' cards).' );
