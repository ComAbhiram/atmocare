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
