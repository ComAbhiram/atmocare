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
	$unpaid = 'customer_invoice' === $email->id && $order->has_status( 'pending' );
	if ( $unpaid ) {
		$t = array( __( 'Payment Pending', 'atmocare' ), __( 'Your order is waiting for payment.', 'atmocare' ), __( 'Order #%1$s is saved. We’ll start preparing it once the payment is complete.', 'atmocare' ), 'info', 'brand' );
	}
	$admin  = $email->is_customer_email() ? false : true;
	$intro  = sprintf( $t[2], $order->get_order_number(), $order->get_formatted_billing_full_name() );
	$blocks = array( array( 'hero', array( 'eyebrow' => $t[0], 'title' => $t[1], 'text' => esc_html( $intro ), 'icon' => $t[3], 'tone' => $t[4] ) ) );
	if ( '' !== $note ) {
		$blocks[] = array( 'text', '<strong>' . esc_html__( 'Note from Atmocare:', 'atmocare' ) . '</strong><br>' . esc_html( $note ) );
	}
	$blocks[] = array( 'order', array( 'order' => $order ) );
	$blocks[] = array( 'text', $additional_content, true );
	$blocks[] = $admin
		? array( 'button', array( 'label' => __( 'View order', 'atmocare' ), 'url' => $order->get_edit_order_url() ) )
		: array( 'button', $unpaid && $order->needs_payment() ? array( 'label' => __( 'Pay for your order', 'atmocare' ), 'url' => $order->get_checkout_payment_url() ) : array( 'label' => __( 'View your order', 'atmocare' ), 'url' => $order->get_customer_id() ? $order->get_view_order_url() : '' ) );
	return atmocare_email( $email->get_subject(), $intro, $blocks );
}

/**
 * When staff change an order to Pending payment, On hold or Cancelled, the customer is always told (QA #50). WooCommerce
 * has no pending email (the order details email with its payment link is used) and sends the other two only for some
 * previous statuses, listed here so nobody gets the same email twice. On hold and Cancelled can be switched off in
 * WooCommerce > Settings > Emails.
 */
foreach ( array(
	'pending'   => array( 'WC_Email_Customer_Invoice', array() ),
	'on-hold'   => array( 'WC_Email_Customer_On_Hold_Order', array( 'pending', 'failed', 'cancelled' ) ),
	'cancelled' => array( 'WC_Email_Customer_Cancelled_Order', array( 'processing', 'on-hold' ) ),
) as $atmocare_status => $atmocare_mail ) {
	add_action(
		"woocommerce_order_status_{$atmocare_status}",
		static function ( $order_id, $order, $change = array() ) use ( $atmocare_mail ) {
			list( $class, $sent_by_woocommerce ) = $atmocare_mail;
			$from = (string) ( $change['from'] ?? '' );
			if ( empty( $change['manual'] ) || in_array( $from, array_merge( array( '', 'auto-draft', 'checkout-draft' ), $sent_by_woocommerce ), true ) ) {
				return;
			}
			$email = WC()->mailer()->get_emails()[ $class ] ?? null;
			if ( $email ) {
				$email->trigger( $order_id, $order );
			}
		},
		20,
		3
	);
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

/**
 * Stock notifications (backorder, low stock, out of stock): WooCommerce sends these as one line of plain text, outside
 * its email templates, so they get the shared layout here.
 *
 * @param string     $id      backorder, low_stock or no_stock.
 * @param string     $message WooCommerce's own sentence.
 * @param WC_Product $product Product.
 * @param array      $args    Backorder details: quantity, order_id.
 */
function atmocare_stock_email( string $id, string $message, WC_Product $product, array $args = array() ): string {
	$texts = array(
		'backorder' => array( __( 'Backorder', 'atmocare' ), __( 'A product was backordered.', 'atmocare' ), 'info', 'brand' ),
		'low_stock' => array( __( 'Low Stock', 'atmocare' ), __( 'A product is running low.', 'atmocare' ), 'info', 'brand' ),
		'no_stock'  => array( __( 'Out of Stock', 'atmocare' ), __( 'A product is out of stock.', 'atmocare' ), 'cross', 'muted' ),
	);
	$t     = $texts[ $id ];
	$order = empty( $args['order_id'] ) ? false : wc_get_order( $args['order_id'] );
	$rows  = array(
		__( 'Product', 'atmocare' )          => $product->get_name(),
		__( 'SKU', 'atmocare' )              => $product->get_sku(),
		__( 'Order', 'atmocare' )            => $order ? '#' . $order->get_order_number() : '',
		__( 'Customer', 'atmocare' )         => $order ? $order->get_formatted_billing_full_name() : '',
		__( 'Quantity ordered', 'atmocare' ) => $order ? (string) $args['quantity'] : '',
		__( 'Stock now', 'atmocare' )        => (string) $product->get_stock_quantity(),
	);
	$button = $order
		? array( 'label' => __( 'View order', 'atmocare' ), 'url' => $order->get_edit_order_url() )
		: array( 'label' => __( 'View product', 'atmocare' ), 'url' => admin_url( 'post.php?action=edit&post=' . ( $product->get_parent_id() ?: $product->get_id() ) ) );
	return atmocare_email(
		$t[0],
		$message,
		array(
			array( 'hero', array( 'eyebrow' => $t[0], 'title' => $t[1], 'text' => esc_html( $message ), 'icon' => $t[2], 'tone' => $t[3] ) ),
			array( 'text', atmocare_email_rows( array_filter( $rows, 'strlen' ) ) ),
			array( 'button', $button ),
		)
	);
}
add_filter( 'woocommerce_email_content_backorder', static fn( $message, $args ) => atmocare_stock_email( 'backorder', (string) $message, $args['product'], $args ), 20, 2 );
add_filter( 'woocommerce_email_content_low_stock', static fn( $message, $product ) => atmocare_stock_email( 'low_stock', (string) $message, $product ), 20, 2 );
add_filter( 'woocommerce_email_content_no_stock', static fn( $message, $product ) => atmocare_stock_email( 'no_stock', (string) $message, $product ), 20, 2 );
add_filter(
	'woocommerce_email_headers',
	static fn( $headers, $id ) => in_array( $id, array( 'backorder', 'low_stock', 'no_stock' ), true ) ? 'Content-Type: text/html; charset=UTF-8' : $headers,
	20,
	2
);
