<?php
/**
 * Order emails: the approved customer confirmation (woocommerce/emails/customer-processing-order.php) carries its own
 * inline styles, so WooCommerce's email CSS is not inlined into it. Other emails keep WooCommerce's layout in the
 * site colours (WooCommerce > Settings > Emails).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'woocommerce_email_styles',
	static function ( $css, $email = null ) {
		return ( $email instanceof WC_Email && 'customer_processing_order' === $email->id ) ? '' : $css;
	},
	20,
	2
);
