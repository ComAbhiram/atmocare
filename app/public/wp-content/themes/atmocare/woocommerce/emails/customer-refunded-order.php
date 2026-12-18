<?php
/**
 * Branded version of WooCommerce's customer-refunded-order email (layout: template-parts/email, texts: inc/woocommerce-emails.php).
 *
 * @package Atmocare
 * @version 10.4.0
 *
 * @var WC_Order $order
 * @var WC_Email $email
 */

defined( 'ABSPATH' ) || exit;

echo atmocare_order_email( $order, $email, (string) ( $additional_content ?? '' ), '', ! empty( $partial_refund ) ? array( 1 => __( 'Part of your order has been refunded.', 'atmocare' ), 2 => __( 'A partial refund for order #%1$s has been processed.', 'atmocare' ) ) : array() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the parts.
