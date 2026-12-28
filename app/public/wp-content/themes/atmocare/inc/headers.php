<?php
/**
 * Security headers of every visitor page. Loaded by inc/security.php and, because the page cache answers before
 * WordPress and the theme start, also by wp-config.php (deploy/README.md). So: plain PHP only, no WordPress functions.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'add_filter' ) ) {
	require __DIR__ . '/page-cache.php'; // Before WordPress: lets the page cache store the home page of a subfolder site.
}

header( 'X-Frame-Options: SAMEORIGIN' );
header( 'X-Content-Type-Options: nosniff' );
header( 'X-XSS-Protection: 1; mode=block' ); // Ignored by current browsers; kept for scanners and old browsers.
header( 'Referrer-Policy: strict-origin-when-cross-origin' );
header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()' );
// Scripts, frames and form targets only from this site and Google (reCAPTCHA, map). WordPress and WooCommerce print
// inline scripts and compile their templates in the browser, so 'unsafe-inline' and 'unsafe-eval' cannot be dropped.
// Add the hosts of a new service (payment, analytics) here.
header(
	'Content-Security-Policy: ' . implode(
		'; ',
		array(
			"default-src 'self'",
			"script-src 'self' 'unsafe-inline' 'unsafe-eval' https://www.google.com https://www.gstatic.com",
			"style-src 'self' 'unsafe-inline'",
			"img-src 'self' data: blob: https:",
			"font-src 'self' data:",
			"media-src 'self' blob:",
			"connect-src 'self' https://www.google.com",
			"frame-src 'self' https://www.google.com https://www.youtube.com https://www.youtube-nocookie.com https://player.vimeo.com",
			"worker-src 'self' blob:",
			"object-src 'none'",
			"base-uri 'self'",
			"form-action 'self'",
			"frame-ancestors 'self'",
		)
	)
);
if ( ! empty( $_SERVER['HTTPS'] ) && 'off' !== strtolower( (string) $_SERVER['HTTPS'] ) ) {
	// No includeSubDomains or preload: those affect other sites on the same domain and cannot be undone quickly.
	header( 'Strict-Transport-Security: max-age=31536000' );
}
