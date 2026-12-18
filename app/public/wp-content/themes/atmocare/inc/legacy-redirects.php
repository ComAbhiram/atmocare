<?php
/**
 * 301 redirects for URLs that do not exist on the new site: pages of the old www.atmocare.com that have no direct
 * equivalent, and the earlier new-site bases (/product/, /product-category/). Runs only on 404s, so a real page with
 * the same URL always wins. Paths are relative to the site home (works in a sub-folder too).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'template_redirect',
	static function () {
		if ( ! is_404() ) {
			return;
		}
		$base = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
		$path = '/' . trim( substr( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), strlen( rtrim( $base, '/' ) ) ), '/' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		$path = strtolower( $path );

		// Old site pages with no direct equivalent (from its sitemap, 2026-12-18).
		$map = array(
			'/about'                                                  => '/about-us',
			'/products/scent-contracting'                             => '/scent-contracting',
			'/products/hygiene-solutions'                             => '/shop',
			'/product-details/corporate-scent-contracting'            => '/scent-contracting/corporate-scent-contracting',
			'/product-details/aromella-medium-area-scent-diffuser'    => '/products/scent-solutions',
			'/product-details/bliss-plug-in-scent-diffuser'           => '/products/scent-solutions',
		);
		$to = $map[ $path ] ?? '';
		if ( $to ) {
			$to = home_url( $to );
		} elseif ( preg_match( '#^/product/([^/]+)$#', $path, $m ) ) {
			$to = atmocare_legacy_product_url( $m[1] );
		} elseif ( preg_match( '#^/product-category/([^/]+)$#', $path, $m ) ) {
			$term = get_term_by( 'slug', $m[1], 'product_cat' );
			$to   = $term ? get_term_link( $term ) : '';
		} elseif ( str_starts_with( $path, '/blog-details/' ) ) {
			$to = get_permalink( (int) get_option( 'page_for_posts' ) ); // Old blog posts not carried over.
		} elseif ( str_starts_with( $path, '/product-details/' ) || str_starts_with( $path, '/products/' ) || str_starts_with( $path, '/product/' ) ) {
			$to = wc_get_page_permalink( 'shop' );
		}
		if ( $to && ! is_wp_error( $to ) ) {
			wp_safe_redirect( $to, 301, 'Atmocare legacy URL' );
			exit;
		}
	},
	1
);

/**
 * Current URL of a product by its slug or a previous slug; '' when unknown.
 *
 * @param string $slug Slug from the old URL.
 */
function atmocare_legacy_product_url( string $slug ): string {
	$p = get_page_by_path( $slug, OBJECT, 'product' );
	if ( ! $p ) {
		$ids = get_posts( array( 'post_type' => 'product', 'post_status' => 'publish', 'fields' => 'ids', 'numberposts' => 1, 'meta_key' => '_wp_old_slug', 'meta_value' => $slug ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		$p   = $ids ? get_post( $ids[0] ) : null;
	}
	return $p && 'publish' === $p->post_status ? (string) get_permalink( $p ) : '';
}
