<?php
/**
 * Branded version of WooCommerce's customer-note email (layout: template-parts/email, texts: inc/woocommerce-emails.php).
 *
 * @package Atmocare
 * @version 10.4.0
 *
 * @var WC_Order $order
 * @var WC_Email $email
 */

defined( 'ABSPATH' ) || exit;

echo atmocare_order_email( $order, $email, (string) ( $additional_content ?? '' ), (string) ( $customer_note ?? '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the parts.
