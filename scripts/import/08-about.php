<?php
/**
 * About page fields, copied from the approved about.html. Fills only empty fields.
 * Run: bash scripts/wp.sh eval-file scripts/import/08-about.php
 *
 * @package Atmocare
 */

require __DIR__ . '/lib.php';

$page = get_page_by_path( 'about' );
if ( ! $page ) {
	WP_CLI::error( 'About page missing.' );
}
$id = $page->ID;
$x  = atmo_xpath( 'about.html' );
$c  = 'atmo_cls';
$paras = static function ( DOMXPath $x, string $query, ?DOMNode $ctx ): string {
	$out = array();
	foreach ( $x->query( $query, $ctx ) as $p ) {
		$out[] = trim( preg_replace( '/\s+/', ' ', $p->textContent ) );
	}
	return implode( "\n\n", $out );
};
$heading = static function ( string $prefix, ?DOMNode $s ) use ( $x, $c, $id ): void {
	atmo_field( "{$prefix}_eyebrow", atmo_text( $x, './/*[' . $c( 'section-heading__eyebrow' ) . ']', $s ), $id );
	$h2 = atmo_node( $x, './/h2', $s );
	atmo_field( "{$prefix}_title", trim( $h2->firstChild->textContent ), $id );
	$span = atmo_node( $x, './span', $h2 );
	if ( $span ) {
		atmo_field( "{$prefix}_highlight", trim( $span->textContent ), $id );
	}
};

// Banner.
$img = atmo_node( $x, '//img[' . $c( 'page-hero__img' ) . ']' );
atmo_field( 'banner_image', atmo_media( $img->getAttribute( 'src' ) ), $id );
atmo_field( 'banner_title', atmo_text( $x, '//h1' ), $id );

// Profile.
$s = atmo_node( $x, '//section[@id="profile"]' );
$heading( 'profile', $s );
atmo_field( 'profile_body', $paras( $x, './/*[' . $c( 'profile__intro' ) . ']//p', $s ), $id );
$shots = array();
foreach ( $x->query( './/*[' . $c( 'profile__shot' ) . ']/img', $s ) as $im ) {
	$shots[] = atmo_media( $im->getAttribute( 'src' ) );
}
atmo_field( 'profile_photo_wide', $shots[0] ?? 0, $id );
atmo_field( 'profile_photo_tall', $shots[1] ?? 0, $id );
atmo_field( 'profile_photo_side', $shots[2] ?? 0, $id );
atmo_field( 'profile_more', $paras( $x, './/*[' . $c( 'profile__more' ) . ']/*[' . $c( 'profile__text' ) . ']/p', $s ), $id );
$cert = atmo_node( $x, './/a[' . $c( 'cert-link' ) . ']', $s );
atmo_field( 'cert_file', atmo_media( $cert->getAttribute( 'href' ), 'ISO 9001:2015 certificate' ), $id );
atmo_field( 'cert_title', atmo_text( $x, './/*[' . $c( 'cert-link__title' ) . ']', $cert ), $id );
atmo_field( 'cert_sub', atmo_text( $x, './/*[' . $c( 'cert-link__sub' ) . ']', $cert ), $id );
$figs = array();
foreach ( $x->query( './/li[' . $c( 'profile__usp' ) . ']', $s ) as $li ) {
	$figs[] = array(
		'number' => (int) atmo_node( $x, './/*[@data-countup]', $li )->getAttribute( 'data-countup' ),
		'plus'   => (bool) atmo_node( $x, './/*[' . $c( 'profile__plus' ) . ']', $li ),
		'label'  => atmo_text( $x, './/*[' . $c( 'profile__usp-label' ) . ']', $li ),
		'note'   => atmo_text( $x, './/*[' . $c( 'profile__usp-note' ) . ']', $li ),
	);
}
atmo_field( 'profile_figures', $figs, $id );
$video = atmo_node( $x, './/*[' . $c( 'profile__clip' ) . ']/video', $s );
if ( $video ) {
	atmo_field( 'profile_video', atmo_media( $video->getAttribute( 'src' ) ), $id );
	atmo_field( 'profile_video_poster', atmo_media( $video->getAttribute( 'poster' ) ), $id );
	$label = atmo_node( $x, './/button[@data-clip-video]', $s )->getAttribute( 'aria-label' );
	atmo_field( 'profile_video_label', preg_replace( '/^Play video:\s*/', '', $label ), $id );
}

// Aroma Solutions.
$s = atmo_node( $x, '//section[@id="aroma-solutions"]' );
$heading( 'aroma', $s );
atmo_field( 'aroma_body', atmo_text( $x, './/*[' . $c( 'aroma__text' ) . ']', $s ), $id );
$im = atmo_node( $x, './/figure//img', $s );
atmo_field( 'aroma_image', atmo_media( $im->getAttribute( 'src' ), $im->getAttribute( 'alt' ) ), $id );

// Vision, Mission & Values.
$s = atmo_node( $x, '//section[@id="values"]' );
$heading( 'values', $s );
foreach ( array( 'vision', 'mission' ) as $k ) {
	atmo_field( "{$k}_title", atmo_text( $x, './/*[@id="' . $k . '-title"]', $s ), $id );
	$rows = array();
	foreach ( $x->query( './/*[@aria-labelledby="' . $k . '-title"]//ol/li', $s ) as $li ) {
		$rows[] = array( 'text' => trim( $li->textContent ) );
	}
	atmo_field( "{$k}_items", $rows, $id );
}
atmo_field( 'values_label', atmo_text( $x, './/*[@id="values-list-title"]', $s ), $id );
$rows = array();
foreach ( $x->query( './/li[' . $c( 'value' ) . ']', $s ) as $li ) {
	$rows[] = array( 'icon' => ltrim( atmo_node( $x, './/*[local-name()="use"]', $li )->getAttribute( 'href' ), '#' ), 'title' => atmo_text( $x, './/h4', $li ) );
}
atmo_field( 'values_items', $rows, $id );

atmo_cta( $x, $id );
WP_CLI::success( 'About page prefilled.' );
