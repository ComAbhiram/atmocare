<?php
/**
 * Atmocare theme bootstrap. Each concern lives in its own file under inc/.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

define( 'ATMOCARE_VERSION', '1.0.0' );

require get_theme_file_path( 'inc/helpers.php' );
require get_theme_file_path( 'inc/setup.php' );
require get_theme_file_path( 'inc/page-cache.php' );
require get_theme_file_path( 'inc/enqueue.php' );
require get_theme_file_path( 'inc/page-fields.php' );
require get_theme_file_path( 'inc/scf.php' );
require get_theme_file_path( 'inc/menus.php' );
require get_theme_file_path( 'inc/services.php' );
require get_theme_file_path( 'inc/validation.php' );
require get_theme_file_path( 'inc/contact-form.php' );
require get_theme_file_path( 'inc/legacy-redirects.php' );
require get_theme_file_path( 'inc/security.php' );
require get_theme_file_path( 'inc/mail.php' );
require get_theme_file_path( 'inc/recaptcha.php' );

if ( class_exists( 'WooCommerce' ) ) {
	require get_theme_file_path( 'inc/woocommerce.php' );
}

// Work-package files (WP-A shop, WP-B product, WP-C cart/checkout) register themselves here when present.
foreach ( array( 'inc/shop-filters.php', 'inc/woocommerce-product.php', 'inc/product-enquiry.php', 'inc/woocommerce-cart.php', 'inc/woocommerce-checkout.php', 'inc/woocommerce-emails.php', 'inc/woocommerce-account.php', 'inc/mega-menu.php' ) as $atmocare_file ) {
	if ( class_exists( 'WooCommerce' ) && is_readable( get_theme_file_path( $atmocare_file ) ) ) {
		require get_theme_file_path( $atmocare_file );
	}
}
unset( $atmocare_file );
