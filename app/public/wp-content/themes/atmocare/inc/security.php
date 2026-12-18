<?php
/**
 * Security headers on every page WordPress serves, and robots.txt while the site is not public.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'send_headers',
	static function () {
		header( 'X-Frame-Options: SAMEORIGIN' );
		header( 'X-Content-Type-Options: nosniff' );
		header( 'X-XSS-Protection: 1; mode=block' ); // Ignored by current browsers; kept for scanners and old browsers.
		header( 'Referrer-Policy: strict-origin-when-cross-origin' );
		header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()' );
		if ( is_ssl() ) {
			// No includeSubDomains or preload: those affect other sites on the same domain and cannot be undone quickly.
			header( 'Strict-Transport-Security: max-age=31536000' );
		}
	}
);

// Beta and staging: block all crawling (the live flag is Settings > Reading, "Search engine visibility").
add_filter(
	'robots_txt',
	static function ( string $output, $public ): string {
		if ( ! $public || 'production' !== wp_get_environment_type() ) {
			return "User-agent: *\nDisallow: /\n";
		}
		return $output;
	},
	PHP_INT_MAX, // after Yoast, which adds its own block
	2
);

/**
 * REST API and author archives are not public. Visitors (and customers) get the theme's 404 page for:
 * - any REST route except the two the front end uses: the WooCommerce Store API cart and the theme's search
 *   (/wp-json/, /wp-json/wp/v2/users, ?rest_route=/ ...); staff who can edit posts keep the full API for wp-admin;
 * - author archives and ?author=N (user-name enumeration).
 * ponytail: cookie login only; Application Passwords cannot reach the API. Allow them here if an integration needs it.
 */
add_filter(
	'request',
	static function ( array $query_vars ): array {
		if ( is_admin() ) {
			return $query_vars;
		}
		if ( isset( $query_vars['rest_route'] ) ) {
			$route = '/' . ltrim( (string) $query_vars['rest_route'], '/' );
			if ( preg_match( '#^/(wc/store/v1/cart|atmocare/v1/search)(/|$)#', $route ) || current_user_can( 'edit_posts' ) ) {
				return $query_vars;
			}
			return array( 'error' => '404' );
		}
		if ( isset( $query_vars['author'] ) || isset( $query_vars['author_name'] ) ) {
			return array( 'error' => '404' );
		}
		return $query_vars;
	}
);

// Do not advertise the API: no REST discovery link (head and HTTP header), no oEmbed discovery or RSD link.
remove_action( 'wp_head', 'rest_output_link_wp_head', 10 );
remove_action( 'template_redirect', 'rest_output_link_header', 11 );
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
remove_action( 'wp_head', 'rsd_link' );
add_filter( 'xmlrpc_enabled', '__return_false' );
