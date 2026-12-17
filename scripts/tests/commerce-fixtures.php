<?php
/**
 * Fixtures for scripts/tests/commerce-security.sh. Run with WP-CLI eval-file and one argument: setup | teardown.
 * setup creates a hidden, stock-managed test product and three test coupons and prints their ids as JSON;
 * teardown permanently deletes them and every order placed with a @example.test billing email.
 *
 * @package Atmocare
 */

$mode = $args[0] ?? '';
if ( 'setup' === $mode ) {
	$p = new WC_Product_Simple();
	$p->set_name( 'QA Stock Test Product' );
	$p->set_status( 'publish' );
	$p->set_catalog_visibility( 'hidden' );
	$p->set_regular_price( '50' );
	$p->set_manage_stock( true );
	$p->set_stock_quantity( 5 );
	$p->save();
	$coupon = static function ( string $code, array $props ) {
		$c = new WC_Coupon();
		$c->set_code( $code );
		$c->set_props( $props );
		$c->save();
		return $c->get_id();
	};
	echo wp_json_encode(
		array(
			'product' => $p->get_id(),
			'coupons' => array(
				$coupon( 'qa-valid-10', array( 'discount_type' => 'percent', 'amount' => 10 ) ),
				$coupon( 'qa-expired', array( 'discount_type' => 'percent', 'amount' => 10, 'date_expires' => time() - DAY_IN_SECONDS ) ),
				$coupon( 'qa-min-1000', array( 'discount_type' => 'fixed_cart', 'amount' => 5, 'minimum_amount' => 1000 ) ),
			),
		)
	);
	return;
}
if ( 'stock' === $mode ) {
	echo wp_json_encode( array( 'stock' => wc_get_product( (int) $args[1] )->get_stock_quantity() ) );
	return;
}
if ( 'cancel' === $mode ) {
	$o = wc_get_order( (int) $args[1] );
	$o->update_status( 'cancelled', 'QA test.' );
	echo wp_json_encode( array( 'status' => $o->get_status() ) );
	return;
}
if ( 'age' === $mode ) {
	$o = wc_get_order( (int) $args[1] );
	$o->set_date_created( time() - HOUR_IN_SECONDS );
	$o->save();
	echo wp_json_encode( array( 'aged' => true ) );
	return;
}
if ( 'order' === $mode ) {
	$o = wc_get_order( (int) $args[1] );
	echo wp_json_encode( array( 'status' => $o->get_status(), 'total' => $o->get_total(), 'method' => $o->get_payment_method(), 'stock_reduced' => (bool) $o->get_data_store()->get_stock_reduced( $o->get_id() ) ) );
	return;
}
if ( 'teardown' === $mode ) {
	global $wpdb;
	$deleted = array();
	foreach ( wc_get_orders( array( 'limit' => -1, 'status' => array_merge( array_keys( wc_get_order_statuses() ), array( 'wc-checkout-draft' ) ) ) ) as $o ) {
		if ( preg_match( '/@example\.test$/i', (string) $o->get_billing_email() ) || ( ! $o->get_billing_email() && 'checkout-draft' === $o->get_status() ) ) {
			$deleted[] = $o->get_id();
			$o->delete( true );
		}
	}
	foreach ( array( 'qa-valid-10', 'qa-expired', 'qa-min-1000' ) as $code ) {
		$id = wc_get_coupon_id_by_code( $code );
		if ( $id ) {
			wp_delete_post( $id, true );
		}
	}
	foreach ( get_posts( array( 'post_type' => 'product', 'post_status' => 'any', 'title' => 'QA Stock Test Product', 'fields' => 'ids', 'numberposts' => -1 ) ) as $pid ) {
		wc_get_product( $pid )->delete( true );
	}
	$wpdb->query( "DELETE FROM {$wpdb->prefix}wc_customer_lookup WHERE email LIKE '%@example.test' AND user_id IS NULL" ); // phpcs:ignore
	$stats = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}wc_order_stats WHERE order_id IN (" . ( $deleted ? implode( ',', array_map( 'intval', $deleted ) ) : '0' ) . ')' ); // phpcs:ignore
	echo wp_json_encode( array( 'deleted_orders' => $deleted, 'stats_rows_left' => $stats ) );
}
