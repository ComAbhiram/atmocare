<?php
/**
 * Shared checks for names, phones, emails and addresses (QA #5): enquiry form, reviews, checkout and My Account.
 * assets/js/contact.js and assets/js/product.js repeat the same rules in the browser for instant feedback.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Error message for a value, '' when it is fine. Empty values pass: "required" is checked by each form.
 *
 * @param string $type  name, phone, email, place (city, location), address, postcode or message.
 * @param string $value Raw value, before tags are stripped.
 */
function atmocare_invalid( string $type, string $value ): string {
	$value = trim( $value );
	if ( '' === $value ) {
		return '';
	}
	$digits = strlen( (string) preg_replace( '/\D/', '', $value ) );
	switch ( $type ) {
		case 'name':
			return preg_match( '/^[\p{L}\p{M}][\p{L}\p{M} .\'’\-]*$/u', $value ) ? '' : __( 'Please use letters only in the name.', 'atmocare' );
		case 'phone':
			return preg_match( '/^\+?[0-9 ()\-]+$/', $value ) && $digits >= 7 && $digits <= 15 ? '' : __( 'Please enter a phone number with 7 to 15 digits.', 'atmocare' );
		case 'email':
			return is_email( $value ) && preg_match( '/\.[a-z][a-z0-9\-]*[a-z0-9]$/i', $value ) ? '' : __( 'Please enter a valid email address, for example name@example.com.', 'atmocare' );
		case 'place':
			return preg_match( '/^[\p{L}\p{M}\p{N} ,.\'’()\/&\-]+$/u', $value ) && preg_match( '/\p{L}/u', $value ) ? '' : __( 'Please enter a place name without symbols.', 'atmocare' );
		case 'address':
			return ! preg_match( '/[<>{}\[\]$^*=|\\\\]/', $value ) && preg_match( '/\p{L}/u', $value ) ? '' : __( 'Please enter a valid address without special symbols.', 'atmocare' );
		case 'postcode':
			return preg_match( '/^[A-Za-z0-9][A-Za-z0-9 \-]{2,9}$/', $value ) ? '' : __( 'Please enter a valid postal code.', 'atmocare' );
		case 'message':
			return preg_match( '/<[\/!a-z][^>]*>/i', $value ) ? __( 'Please remove the HTML code from your message.', 'atmocare' ) : '';
	}
	return '';
}

/**
 * Check type for a WooCommerce address field key such as billing_first_name; '' when there is none.
 *
 * @param string $key Field key.
 */
function atmocare_field_check( string $key ): string {
	$types = array( 'first_name' => 'name', 'last_name' => 'name', 'phone' => 'phone', 'email' => 'email', 'city' => 'place', 'address_1' => 'address', 'postcode' => 'postcode' );
	return $types[ preg_replace( '/^(billing|shipping|account)_/', '', $key ) ] ?? '';
}

/**
 * Raw posted text (tags kept), for the checks only.
 *
 * @param string $key POST key.
 */
function atmocare_posted( string $key ): string {
	return is_string( $_POST[ $key ] ?? null ) ? wp_check_invalid_utf8( wp_unslash( $_POST[ $key ] ) ) : ''; // phpcs:ignore WordPress.Security -- only validated here; every form verifies its nonce and sanitizes before saving.
}

// Checkout: one message per field, shown under the field by WooCommerce.
add_action(
	'woocommerce_after_checkout_validation',
	static function ( $data, $errors ) {
		foreach ( array( 'billing', 'shipping' ) as $type ) {
			if ( 'shipping' === $type && empty( $data['ship_to_different_address'] ) ) {
				continue;
			}
			foreach ( array( 'first_name', 'last_name', 'phone', 'email', 'address_1', 'city', 'postcode' ) as $field ) {
				$key     = "{$type}_{$field}";
				$message = atmocare_invalid( atmocare_field_check( $key ), atmocare_posted( $key ) );
				if ( $message && ! $errors->get_error_message( $key . '_validation' ) && ! $errors->get_error_message( $key . '_required' ) ) {
					$errors->add( $key . '_validation', $message, array( 'id' => $key ) );
				}
			}
		}
	},
	10,
	2
);

// My Account > Addresses (billing and shipping).
add_action(
	'woocommerce_after_save_address_validation',
	static function ( $user_id, $type, $address ) {
		foreach ( array_keys( (array) $address ) as $key ) {
			$message = atmocare_invalid( atmocare_field_check( $key ), atmocare_posted( $key ) );
			if ( $message ) {
				wc_add_notice( '<strong>' . esc_html( $address[ $key ]['label'] ?? '' ) . ':</strong> ' . esc_html( $message ), 'error', array( 'id' => $key ) );
			}
		}
	},
	10,
	3
);

// My Account > Account details.
add_action(
	'woocommerce_save_account_details_errors',
	static function ( $errors ) {
		foreach ( array( 'account_first_name', 'account_last_name', 'account_email' ) as $key ) {
			$message = atmocare_invalid( atmocare_field_check( $key ), atmocare_posted( $key ) );
			if ( $message && ! ( 'account_email' === $key && ! is_email( atmocare_posted( $key ) ) ) ) { // WooCommerce reports a malformed email itself.
				$errors->add( $key, $message );
			}
		}
	}
);

// Product reviews. Replies from the dashboard are not checked.
add_filter(
	'preprocess_comment',
	static function ( $comment ) {
		if ( is_admin() || 'product' !== get_post_type( (int) ( $comment['comment_post_ID'] ?? 0 ) ) ) {
			return $comment;
		}
		$message = atmocare_invalid( 'message', atmocare_posted( 'comment' ) ) ?: atmocare_invalid( 'name', atmocare_posted( 'author' ) ) ?: atmocare_invalid( 'email', atmocare_posted( 'email' ) );
		if ( $message ) {
			wp_die( esc_html( $message ), '', array( 'response' => 400, 'back_link' => true ) );
		}
		return $comment;
	},
	5
);
