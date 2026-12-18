<?php
/**
 * WooCommerce email settings for the branded emails: customer cancellation email on, "delivered" wording for the
 * completed email. Idempotent. Run: bash scripts/wp.sh eval-file scripts/content/email-settings.php
 *
 * @package Atmocare
 */

$set = static function ( string $id, array $values ) {
	$key = 'woocommerce_' . $id . '_settings';
	update_option( $key, array_merge( (array) get_option( $key, array() ), $values ) );
};
$set( 'customer_cancelled_order', array( 'enabled' => 'yes' ) );
$set( 'customer_completed_order', array( 'subject' => 'Your {site_title} order #{order_number} has been delivered', 'heading' => 'Your order has been delivered' ) );
$set( 'customer_cancelled_order', array( 'subject' => 'Your {site_title} order #{order_number} has been cancelled' ) );
WP_CLI::success( 'Email settings applied.' );
