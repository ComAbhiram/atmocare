<?php
/**
 * Policy pages from the approved HTML: introduction, date, and the text as Heading 2 sections in the page
 * content. Content is written only when empty or still WordPress's own privacy-policy template. Every page
 * is marked "provisional": the text is the approved design copy, not client-approved legal text.
 * Run: bash scripts/wp.sh eval-file scripts/import/11-legal.php
 *
 * @package Atmocare
 */

require __DIR__ . '/lib.php';

$pages = array(
	'privacy-policy'               => 'privacy-policy.html',
	'terms-and-conditions'         => 'terms-and-conditions.html',
	'shipping-and-delivery-policy' => 'shipping-and-delivery-policy.html',
	'refund-and-returns-policy'    => 'refund-and-returns-policy.html',
);
$c     = 'atmo_cls';
$order = 0;
foreach ( $pages as $slug => $file ) {
	$page = get_page_by_path( $slug );
	if ( ! $page ) {
		WP_CLI::warning( "Page {$slug} missing." );
		continue;
	}
	$id  = $page->ID;
	$x   = atmo_xpath( $file );
	$doc = $x->document;

	$html = '';
	foreach ( $x->query( '//article[' . $c( 'lg-content' ) . ']/section' ) as $sec ) {
		foreach ( $sec->childNodes as $n ) {
			if ( XML_ELEMENT_NODE !== $n->nodeType ) {
				continue;
			}
			if ( 'h2' === $n->nodeName ) {
				foreach ( $x->query( './/*[' . $c( 'lg-section__num' ) . ']', $n ) as $num ) {
					$num->parentNode->removeChild( $num );
				}
				$html .= '<h2>' . esc_html( trim( $n->textContent ) ) . "</h2>\n";
				continue;
			}
			$html .= $doc->saveHTML( $n ) . "\n";
		}
	}
	$html = trim( preg_replace( '/ (class|aria-labelledby)="[^"]*"/', '', $html ) );
	$html = preg_replace_callback( '/href="([^"]*)"/', static fn( $m ) => 'href="' . esc_url( atmo_url( html_entity_decode( $m[1] ) ) ) . '"', $html );

	$current = (string) $page->post_content;
	$update  = array( 'ID' => $id, 'menu_order' => $order++ );
	if ( '' === trim( $current ) || str_contains( $current, 'Suggested text:' ) ) {
		$update['post_content'] = $html;
	}
	if ( 'publish' !== $page->post_status ) {
		$update['post_status'] = 'publish';
	}
	wp_update_post( $update );

	atmo_field( 'legal_lead', atmo_text( $x, '//*[' . $c( 'lg-hero__lead' ) . ']' ), $id );
	$time = atmo_node( $x, '//*[' . $c( 'lg-hero__date' ) . ']/time' );
	atmo_field( 'legal_updated', $time ? str_replace( '-', '', $time->getAttribute( 'datetime' ) ) : '', $id ); // date_picker stores Ymd
	atmo_field( 'legal_more_title', atmo_text( $x, '//*[' . $c( 'lg-more__title' ) . ']' ), $id );
	atmo_field( 'legal_status', 'provisional', $id );
	WP_CLI::log( "{$slug}: " . ( isset( $update['post_content'] ) ? 'content written' : 'content kept' ) );
}
WP_CLI::success( 'Policy pages prefilled (provisional).' );
