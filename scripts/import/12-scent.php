<?php
/**
 * Scent Contracting page and its project page "Corporate Scent Contracting" (child page), from the approved
 * scent-contracting.html and project-detail.html. Fills only empty fields.
 * Both cards in the HTML open project-detail.html, so both link to the one project page; the second card
 * ("Hotel Reception, Downtown Dubai") has no detail content of its own (recorded in PENDING_DECISIONS).
 * Run: bash scripts/wp.sh eval-file scripts/import/12-scent.php
 *
 * @package Atmocare
 */

require __DIR__ . '/lib.php';

$page = get_page_by_path( 'scent-contracting' );
if ( ! $page ) {
	WP_CLI::error( 'Scent Contracting page missing.' );
}
$id = $page->ID;
$c  = 'atmo_cls';

// Project page first, so the cards can link to it.
$x    = atmo_xpath( 'project-detail.html' );
$pt   = atmo_text( $x, '//h1' );
$proj = get_page_by_path( 'scent-contracting/' . sanitize_title( $pt ) );
$pid  = $proj ? $proj->ID : wp_insert_post(
	array(
		'post_type'   => 'page',
		'post_status' => 'publish',
		'post_title'  => $pt,
		'post_name'   => sanitize_title( $pt ),
		'post_parent' => $id,
	)
);
update_post_meta( $pid, '_wp_page_template', 'page-templates/scent-project.php' );
$img = atmo_node( $x, '//img[' . $c( 'page-hero__img' ) . ']' );
atmo_field( 'banner_image', atmo_media( $img->getAttribute( 'src' ) ), $pid );
$s  = atmo_node( $x, '//section[' . $c( 'sd-intro' ) . ']' );
$im = atmo_node( $x, './/img', $s );
atmo_field( 'proj_image', atmo_media( $im->getAttribute( 'src' ), $im->getAttribute( 'alt' ) ), $pid );
atmo_field( 'proj_title', atmo_text( $x, './/h2', $s ), $pid );
atmo_field( 'proj_text', atmo_text( $x, './/*[' . $c( 'sd-intro__desc' ) . ']', $s ), $pid );
atmo_field( 'features_title', atmo_text( $x, '//*[' . $c( 'sd-features__title' ) . ']' ), $pid );
$tiles = array();
foreach ( $x->query( '//ul[' . $c( 'sd-bento' ) . ']/li' ) as $li ) {
	if ( str_contains( $li->getAttribute( 'class' ), 'sd-photo' ) ) {
		$tiles[] = array( 'kind' => 'photo', 'image' => atmo_media( atmo_node( $x, './/img', $li )->getAttribute( 'src' ) ) );
		continue;
	}
	$tiles[] = array(
		'kind'  => str_contains( $li->getAttribute( 'class' ), 'sd-card--wide' ) ? 'wide' : 'card',
		'icon'  => ltrim( atmo_node( $x, './/*[local-name()="use"]', $li )->getAttribute( 'href' ), '#' ),
		'title' => atmo_text( $x, './/h3', $li ),
		'text'  => atmo_text( $x, './/p', $li ),
	);
}
atmo_field( 'features_items', $tiles, $pid );
$btns = $x->query( '//*[' . $c( 'sd-cta__actions' ) . ']/a' );
foreach ( array( 'proj_enquiry' => 0, 'proj_call' => 1 ) as $field => $i ) {
	$a = $btns->item( $i );
	if ( $a ) {
		atmo_field( $field, array( 'url' => $a->getAttribute( 'href' ), 'title' => trim( $a->textContent ), 'target' => $a->getAttribute( 'target' ) ), $pid );
	}
}

// Scent Contracting page.
$x   = atmo_xpath( 'scent-contracting.html' );
$img = atmo_node( $x, '//img[' . $c( 'page-hero__img' ) . ']' );
atmo_field( 'banner_image', atmo_media( $img->getAttribute( 'src' ) ), $id );
atmo_field( 'banner_title', atmo_text( $x, '//h1' ), $id );
atmo_field( 'banner_text', atmo_text( $x, '//p[' . $c( 'page-hero__sub' ) . ']' ), $id );
foreach ( array( 'intro' => 'sc-intro', 'projects' => 'projects' ) as $prefix => $cls ) {
	$s = atmo_node( $x, '//section[' . $c( $cls ) . ']' );
	atmo_field( "{$prefix}_eyebrow", atmo_text( $x, './/*[' . $c( 'section-heading__eyebrow' ) . ']', $s ), $id );
	atmo_field( "{$prefix}_title", atmo_text( $x, './/h2', $s ), $id );
	atmo_field( "{$prefix}_text", atmo_text( $x, './/*[' . $c( 'section-heading__text' ) . ']', $s ), $id );
}
$im = atmo_node( $x, '//*[' . $c( 'sc-intro__shot' ) . ']//img' );
atmo_field( 'intro_image', atmo_media( $im->getAttribute( 'src' ), $im->getAttribute( 'alt' ) ), $id );
$cards = array();
foreach ( $x->query( '//li[' . $c( 'project-card' ) . ']' ) as $li ) {
	$cards[] = array(
		'image' => atmo_media( atmo_node( $x, './/img', $li )->getAttribute( 'src' ) ),
		'title' => atmo_text( $x, './/h3', $li ),
		'page'  => $pid,
	);
}
atmo_field( 'projects_cards', $cards, $id );
atmo_cta( $x, $id );
WP_CLI::success( 'Scent Contracting prefilled: ' . count( $cards ) . " cards, project page {$pid} with " . count( $tiles ) . ' tiles.' );
