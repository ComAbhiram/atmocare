<?php
/**
 * Yoast SEO: site settings and per-page SEO title, meta description and focus keyphrase from seo-meta.json (old-site
 * meta where it existed, otherwise text from the page itself; see docs/SEO.md). Fills only empty values unless run
 * with --force. Run: bash scripts/wp.sh eval-file scripts/seo/03-yoast-meta.php [force]
 *
 * @package Atmocare
 */

$force = in_array( 'force', $args ?? array(), true );
$rows  = json_decode( (string) file_get_contents( __DIR__ . '/seo-meta.json' ), true );

// Site-wide settings.
$titles = (array) get_option( 'wpseo_titles', array() );
$logo   = (int) get_field( 'header_logo', 'option' );
$titles = array_merge(
	$titles,
	array(
		'separator'            => 'sc-pipe',
		'website_name'         => 'Atmocare',
		'company_or_person'    => 'company',
		'company_name'         => (string) ( get_field( 'company_name', 'option' ) ?: 'Atmocare International LLC' ),
		'company_logo'         => $logo ? wp_get_attachment_url( $logo ) : '',
		'company_logo_id'      => $logo,
		'disable-author'       => true,
		'disable-date'         => true,
		'disable-post_format'  => true,
		'disable-attachment'   => true,
		'breadcrumbs-enable'   => false,
		'noindex-tax-product_tag' => true,
	)
);
update_option( 'wpseo_titles', $titles );
$social  = (array) get_option( 'wpseo_social', array() );
$profiles = array();
foreach ( (array) get_field( 'social_links', 'option' ) as $row ) {
	if ( ! empty( $row['url'] ) ) {
		if ( 'facebook' === ( $row['network'] ?? '' ) ) {
			$social['facebook_site'] = $row['url'];
		} else {
			$profiles[] = $row['url'];
		}
	}
}
$social['other_social_urls'] = $profiles;
$social['opengraph']         = true;
$og = get_term_by( 'slug', 'scent-solutions', 'product_cat' );
$og_img = $og ? (int) get_field( 'menu_image', 'term_' . $og->term_id, false ) : 0;
if ( $og_img ) {
	$social['og_default_image']    = wp_get_attachment_url( $og_img );
	$social['og_default_image_id'] = $og_img;
}
update_option( 'wpseo_social', $social );
$wpseo = (array) get_option( 'wpseo', array() );
$wpseo['googleverify'] = '36f6kKsPQjC5GL5Ae7QOBGrtMnmZK3Iq2RQztB-XN20'; // From the old site's <head> (same Search Console property).
update_option( 'wpseo', $wpseo );

// Per object.
$done = 0;
$tax  = (array) get_option( 'wpseo_taxonomy_meta', array() );
foreach ( $rows as $r ) {
	$values = array_filter( array( 'title' => $r['title'], 'metadesc' => $r['desc'], 'focuskw' => $r['focus'] ) );
	if ( 'term' === $r['kind'] ) {
		$cur = $tax[ $r['type'] ][ $r['id'] ] ?? array();
		foreach ( array( 'title' => 'wpseo_title', 'metadesc' => 'wpseo_desc', 'focuskw' => 'wpseo_focuskw' ) as $k => $key ) {
			if ( isset( $values[ $k ] ) && ( $force || empty( $cur[ $key ] ) ) ) {
				$cur[ $key ] = $values[ $k ];
			}
		}
		$tax[ $r['type'] ][ $r['id'] ] = $cur;
	} else {
		foreach ( $values as $k => $v ) {
			if ( $force || '' === (string) get_post_meta( $r['id'], '_yoast_wpseo_' . $k, true ) ) {
				update_post_meta( $r['id'], '_yoast_wpseo_' . $k, $v );
			}
		}
	}
	++$done;
}
update_option( 'wpseo_taxonomy_meta', $tax );
WP_CLI::success( "$done items filled. Rebuild Yoast's index: bash scripts/wp.sh yoast index --reindex --skip-confirmation" );
