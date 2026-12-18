<?php
/**
 * URL structure of the old site (www.atmocare.com), so its indexed URLs keep working on the new site:
 *   /product-details/<old product slug>, /products/<category>, /blog-details/<post>, /about-us, no trailing slash.
 * Step 1 of 2: sets the permalink structure, WooCommerce bases and the old slugs. Idempotent. Back up the database
 * first. Run: bash scripts/wp.sh eval-file scripts/seo/01-url-structure.php && bash scripts/wp.sh rewrite flush
 * then step 2: scripts/seo/02-rewrite-links.php
 *
 * @package Atmocare
 */

// Our product slug => old site slug (matched by product name against the old sitemap, 2026-12-18).
require_once __DIR__ . '/slug-map.php';
$product_slugs = atmocare_seo_product_slugs();
$page_slugs = array( 'about' => 'about-us' );

update_option( 'permalink_structure', '/blog-details/%postname%' );
$wc = (array) get_option( 'woocommerce_permalinks', array() );
$wc['product_base']  = 'product-details';
$wc['category_base'] = 'products';
update_option( 'woocommerce_permalinks', $wc );
foreach ( $product_slugs as $from => $to ) {
	$p = get_page_by_path( $from, OBJECT, 'product' );
	if ( $p ) {
		wp_update_post( array( 'ID' => $p->ID, 'post_name' => $to ) );
	}
}
foreach ( $page_slugs as $from => $to ) {
	$p = get_page_by_path( $from );
	if ( $p ) {
		wp_update_post( array( 'ID' => $p->ID, 'post_name' => $to ) );
	}
}
WP_CLI::success( 'Structure and slugs set. Next: bash scripts/wp.sh rewrite flush, then scripts/seo/02-rewrite-links.php' );
