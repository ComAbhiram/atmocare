<?php
/**
 * Branded emails: every order status email, the account emails and the enquiry emails share one layout (the approved
 * order confirmation design, template-parts/email/*). Texts are below; WooCommerce > Settings > Emails still controls
 * which emails are sent, their subjects and recipients, and the "Additional content" shown under the order.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Texts for each WooCommerce email id: eyebrow, title, intro, icon, tone. %1$s = order number, %2$s = customer name.
 */
function atmocare_email_texts(): array {
	return array(
		'customer_processing_order' => array( __( 'Order Confirmed', 'atmocare' ), __( 'Thank you for shopping with Atmocare.', 'atmocare' ), __( 'Your order has been successfully received. We’ll let you know when it’s delivered.', 'atmocare' ), 'check', 'brand' ),
		'customer_on_hold_order'    => array( __( 'Order Received', 'atmocare' ), __( 'We’ve received your order.', 'atmocare' ), __( 'Order #%1$s is on hold for now. We’ll be in touch shortly with an update.', 'atmocare' ), 'info', 'brand' ),
		'customer_completed_order'  => array( __( 'Order Delivered', 'atmocare' ), __( 'Your order has been delivered.', 'atmocare' ), __( 'Thank you for choosing Atmocare. We hope you enjoy your purchase.', 'atmocare' ), 'check', 'brand' ),
		'customer_cancelled_order'  => array( __( 'Order Cancelled', 'atmocare' ), __( 'Your order has been cancelled.', 'atmocare' ), __( 'Order #%1$s has been cancelled. If you didn’t expect this, please contact us.', 'atmocare' ), 'cross', 'muted' ),
		'customer_refunded_order'   => array( __( 'Order Refunded', 'atmocare' ), __( 'Your refund has been processed.', 'atmocare' ), __( 'Order #%1$s has been refunded. Below is a summary of your order.', 'atmocare' ), 'info', 'brand' ),
		'customer_failed_order'     => array( __( 'Order Unsuccessful', 'atmocare' ), __( 'We couldn’t complete your order.', 'atmocare' ), __( 'Order #%1$s could not be processed. Please try again or contact us for help.', 'atmocare' ), 'cross', 'muted' ),
		'customer_invoice'          => array( __( 'Order Details', 'atmocare' ), __( 'Details of your order.', 'atmocare' ), __( 'Here are the details of order #%1$s.', 'atmocare' ), 'info', 'brand' ),
		'customer_note'             => array( __( 'Order Update', 'atmocare' ), __( 'A note about your order.', 'atmocare' ), '', 'info', 'brand' ),
		'new_order'                 => array( __( 'New Order', 'atmocare' ), __( 'You’ve received a new order.', 'atmocare' ), __( 'Order #%1$s from %2$s.', 'atmocare' ), 'check', 'brand' ),
		'cancelled_order'           => array( __( 'Order Cancelled', 'atmocare' ), __( 'An order was cancelled.', 'atmocare' ), __( 'Order #%1$s from %2$s has been cancelled.', 'atmocare' ), 'cross', 'muted' ),
		'failed_order'              => array( __( 'Order Failed', 'atmocare' ), __( 'An order has failed.', 'atmocare' ), __( 'Order #%1$s from %2$s could not be completed.', 'atmocare' ), 'cross', 'muted' ),
	);
}

/**
 * Order email body for the WooCommerce templates in woocommerce/emails/.
 *
 * @param WC_Order $order              Order.
 * @param WC_Email $email              Email object.
 * @param string   $additional_content "Additional content" from the email settings.
 * @param string   $note               Customer note (customer_note email).
 * @param array    $override           Replacement texts by index (1 = title, 2 = intro).
 */
function atmocare_order_email( WC_Order $order, WC_Email $email, string $additional_content = '', string $note = '', array $override = array() ): string {
	$t      = array_replace( atmocare_email_texts()[ $email->id ] ?? array( '', $email->get_heading(), '', 'info', 'brand' ), $override );
	$admin  = $email->is_customer_email() ? false : true;
	$intro  = sprintf( $t[2], $order->get_order_number(), $order->get_formatted_billing_full_name() );
	$blocks = array( array( 'hero', array( 'eyebrow' => $t[0], 'title' => $t[1], 'text' => esc_html( $intro ), 'icon' => $t[3], 'tone' => $t[4] ) ) );
	if ( '' !== $note ) {
		$blocks[] = array( 'text', '<strong>' . esc_html__( 'Note from Atmocare:', 'atmocare' ) . '</strong><br>' . esc_html( $note ) );
	}
	$blocks[] = array( 'order', array( 'order' => $order ) );
	$blocks[] = array( 'text', $additional_content );
	$blocks[] = $admin
		? array( 'button', array( 'label' => __( 'View order', 'atmocare' ), 'url' => $order->get_edit_order_url() ) )
		: array( 'button', array( 'label' => __( 'View your order', 'atmocare' ), 'url' => $order->get_customer_id() ? $order->get_view_order_url() : '' ) );
	return atmocare_email( $email->get_subject(), $intro, $blocks );
}

// These emails carry their own inline styles: skip WooCommerce's email CSS for them.
add_filter(
	'woocommerce_email_styles',
	static function ( $css, $email = null ) {
		$own = array_merge( array_keys( atmocare_email_texts() ), array( 'customer_new_account', 'customer_reset_password' ) );
		return ( $email instanceof WC_Email && in_array( $email->id, $own, true ) ) ? '' : $css;
	},
	20,
	2
);
