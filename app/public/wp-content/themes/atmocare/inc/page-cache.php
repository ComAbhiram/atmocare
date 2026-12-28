<?php
/**
 * Page cache helpers (Cache Enabler, when installed). Loaded twice: by wp-config.php through inc/headers.php, before
 * WordPress starts, for the first part; by functions.php for the rest.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'add_filter' ) ) {
	// The site has no trailing slashes, so the plugin never caches an address like /folder/. On a site in a subfolder
	// that is the home page: ask the plugin again with the folder removed; all its other exclusions still count.
	// WordPress accepts filters preset in $wp_filter this way.
	$GLOBALS['wp_filter']['cache_enabler_bypass_cache'][10]['atmocare_home'] = array(
		'accepted_args' => 1,
		'function'      => static function ( $bypass ) {
			$uri  = (string) ( $_SERVER['REQUEST_URI'] ?? '' ); // phpcs:ignore WordPress.Security -- compared only.
			$home = rtrim( dirname( (string) ( $_SERVER['SCRIPT_NAME'] ?? '' ) ), '/\\' ) . '/'; // phpcs:ignore WordPress.Security
			if ( ! $bypass || strtok( $uri, '?' ) !== $home || ! method_exists( 'Cache_Enabler_Engine', 'is_excluded' ) ) {
				return $bypass;
			}
			$_SERVER['REQUEST_URI'] = '/' . substr( $uri, strlen( $home ) );
			$bypass                 = ( new ReflectionMethod( 'Cache_Enabler_Engine', 'is_excluded' ) )->invoke( null );
			$_SERVER['REQUEST_URI'] = $uri;
			return $bypass;
		},
	);
	return;
}

// It empties itself when a page, article or product is saved, but not for Theme Settings, Footer, Shared Sections, menus
// and categories. Without this those edits show up hours later.
foreach ( array( 'acf/options_page/save', 'wp_update_nav_menu', 'created_term', 'edited_term', 'delete_term', 'customize_save_after' ) as $atmocare_hook ) {
	add_action( $atmocare_hook, static fn() => do_action( 'cache_enabler_clear_complete_cache' ), 99, 0 );
}
unset( $atmocare_hook );

// Ratings also show on product cards, so a review added, deleted or moderated empties the page cache (QA #12). Products
// only: this hook runs for order notes too.
add_action(
	'wp_update_comment_count',
	static function ( $post_id ) {
		if ( 'product' === get_post_type( $post_id ) ) {
			do_action( 'cache_enabler_clear_complete_cache' );
		}
	},
	99
);

// A page showing one visitor's shop notice ("added to your cart") must never be stored for everyone.
add_action(
	'template_redirect',
	static function () {
		if ( function_exists( 'wc_notice_count' ) && WC()->session && wc_notice_count() && ! defined( 'DONOTCACHEPAGE' ) ) {
			define( 'DONOTCACHEPAGE', true );
		}
	}
);

// Building a page takes seconds on shared hosting. After the cache is emptied, and hourly for expired pages, the site
// opens its own pages in the background, so visitors get stored copies.
foreach ( array( 'cache_enabler_clear_complete_cache', 'cache_enabler_complete_cache_cleared', 'cache_enabler_site_cache_cleared', 'cache_enabler_clear_expired_cache' ) as $atmocare_hook ) {
	add_action( $atmocare_hook, static fn() => wp_schedule_single_event( time(), 'atmocare_warm_cache', array( 0 ) ), 20, 0 );
}
unset( $atmocare_hook );

// Opens the public pages one after another, home and product lists first, and continues in a new run after about a minute.
// Closures only in this file: a named function would be declared twice, because the file is loaded twice.
add_action(
	'atmocare_warm_cache',
	static function ( $offset = 0 ) {
		$skip  = function_exists( 'wc_get_page_id' ) ? array_map( 'wc_get_page_id', array( 'cart', 'checkout', 'myaccount' ) ) : array();
		$terms = taxonomy_exists( 'product_cat' ) ? get_terms( array( 'taxonomy' => 'product_cat' ) ) : array();
		$posts = get_posts(
			array(
				'post_type'    => array( 'page', 'product', 'post' ),
				'numberposts'  => 300,
				'orderby'      => array( 'type' => 'ASC', 'ID' => 'ASC' ),
				'post__not_in' => $skip, // phpcs:ignore WordPressVIPMinimum -- three IDs.
				'has_password' => false,
				'fields'       => 'ids',
			)
		);
		$urls  = array_values( array_unique( array_filter( array_merge( array( home_url( '/' ) ), array_map( 'get_term_link', is_array( $terms ) ? $terms : array() ), array_map( 'get_permalink', $posts ) ), 'is_string' ) ) );

		$start = time();
		$count = count( $urls );
		for ( $i = max( 0, (int) $offset ); $i < $count; $i++ ) {
			// Over 60 seconds: WordPress lets a new cron run start only after its one-minute lock ends.
			if ( time() - $start > 62 ) {
				wp_schedule_single_event( time(), 'atmocare_warm_cache', array( $i ) );
				wp_remote_get( site_url( 'wp-cron.php' ), array( 'blocking' => false, 'timeout' => 1 ) );
				return;
			}
			wp_remote_get( $urls[ $i ], array( 'timeout' => 20, 'headers' => array( 'Accept' => 'text/html' ) ) );
		}
	}
);
