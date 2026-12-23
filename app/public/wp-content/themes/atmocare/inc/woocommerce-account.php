<?php
/**
 * My Account: email code at sign-up, saved addresses, cancel / return / review from an order, and password rules.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

const ATMOCARE_CODE_MINUTES = 10; // How long a sign-up code works.
const ATMOCARE_CODE_TRIES   = 5;  // Wrong entries before a new code is needed.
const ATMOCARE_ADDRESS_MAX  = 10; // Saved addresses per customer.
const ATMOCARE_RETURN_DAYS  = 7;  // Days after completion in which a return can be requested.

/* ---------- Sign-up: the account is created only after the emailed code is entered ---------- */

/**
 * Emails a new code and keeps its hash in the visitor's WooCommerce session.
 *
 * @param string $email Address to verify.
 * @return string Error message, empty when sent.
 */
function atmocare_send_signup_code( string $email ): string {
	// Limits per address and per visitor, so the form cannot be used to flood a mailbox.
	$ip = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ?? '' ) );
	foreach ( array( 'atmo_code_e_' . md5( strtolower( $email ) ) => 5, 'atmo_code_i_' . md5( $ip ) => 20 ) as $key => $max ) {
		$sent = (int) get_transient( $key );
		if ( $sent >= $max ) {
			return __( 'Too many codes were requested. Please try again in an hour.', 'atmocare' );
		}
		set_transient( $key, $sent + 1, HOUR_IN_SECONDS );
	}
	$code    = str_pad( (string) random_int( 0, 999999 ), 6, '0', STR_PAD_LEFT );
	$subject = __( 'Your Atmocare verification code', 'atmocare' );
	$mailed  = wp_mail(
		$email,
		$subject,
		atmocare_email(
			$subject,
			__( 'Enter this code to finish creating your account.', 'atmocare' ),
			array(
				array( 'hero', array( 'eyebrow' => __( 'Verify Your Email', 'atmocare' ), 'title' => $code, 'text' => esc_html( sprintf( /* translators: %d: minutes */ __( 'Enter this code to finish creating your Atmocare account. It works for %d minutes.', 'atmocare' ), ATMOCARE_CODE_MINUTES ) ), 'icon' => 'mail' ) ),
				array( 'text', esc_html__( 'If you didn’t ask for an account, you can ignore this email.', 'atmocare' ) ),
			)
		),
		array( 'Content-Type: text/html; charset=UTF-8' )
	);
	if ( ! $mailed ) {
		return __( 'We couldn’t send the code. Please try again in a moment.', 'atmocare' );
	}
	if ( ! WC()->session->has_session() ) {
		WC()->session->set_customer_session_cookie( true );
	}
	WC()->session->set( 'atmocare_signup', array( 'email' => $email, 'hash' => wp_hash_password( $code ), 'expires' => time() + ATMOCARE_CODE_MINUTES * MINUTE_IN_SECONDS, 'tries' => 0 ) );
	return '';
}

/**
 * Address of the code screen.
 */
function atmocare_verify_url(): string {
	return add_query_arg( 'verify-email', '1', wc_get_page_permalink( 'myaccount' ) );
}

// My Account registration: all other checks passed, so send the code instead of creating the account.
add_filter(
	'woocommerce_process_registration_errors',
	static function ( $error, $username, $password, $email ) {
		$email = sanitize_email( $email );
		if ( ! $error instanceof WP_Error || $error->has_errors() || ! is_email( $email ) || email_exists( $email ) ) {
			return $error; // WooCommerce shows its own message for these.
		}
		$failed = atmocare_send_signup_code( $email );
		if ( $failed ) {
			$error->add( 'atmocare_code', $failed );
			return $error;
		}
		wp_safe_redirect( atmocare_verify_url() );
		exit;
	},
	99,
	4
);

// The code form: check the code, then create the account with the chosen password and log in.
add_action(
	'template_redirect',
	static function () {
		if ( ! isset( $_POST['atmocare_verify'] ) || is_user_logged_in() ) {
			return;
		}
		if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['atmocare_verify_nonce'] ?? '' ) ), 'atmocare_verify' ) ) {
			wc_add_notice( __( 'This page has expired. Please try again.', 'atmocare' ), 'error' );
			wp_safe_redirect( atmocare_verify_url() );
			exit;
		}
		$signup = WC()->session->get( 'atmocare_signup' );
		if ( ! is_array( $signup ) ) {
			wc_add_notice( __( 'Please enter your email again to get a new code.', 'atmocare' ), 'error' );
			wp_safe_redirect( wc_get_page_permalink( 'myaccount' ) );
			exit;
		}
		if ( 'resend' === $_POST['atmocare_verify'] ) {
			$failed = atmocare_send_signup_code( $signup['email'] );
			wc_add_notice( $failed ? $failed : __( 'A new code is on its way.', 'atmocare' ), $failed ? 'error' : 'success' );
			wp_safe_redirect( atmocare_verify_url() );
			exit;
		}

		$code     = preg_replace( '/\D/', '', sanitize_text_field( wp_unslash( $_POST['verify_code'] ?? '' ) ) );
		$password = is_string( $_POST['password'] ?? null ) ? $_POST['password'] : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- handled as WooCommerce handles its own password fields.
		$error    = '';
		if ( time() > $signup['expires'] || $signup['tries'] >= ATMOCARE_CODE_TRIES ) {
			$error = __( 'This code no longer works. Please ask for a new one.', 'atmocare' );
		} else {
			++$signup['tries'];
			WC()->session->set( 'atmocare_signup', $signup );
			if ( ! wp_check_password( $code, $signup['hash'] ) ) {
				$error = __( 'That code is not correct. Please check the email and try again.', 'atmocare' );
			} elseif ( strlen( $password ) < 8 ) {
				$error = __( 'Please choose a password with at least 8 characters.', 'atmocare' );
				--$signup['tries']; // The code was right.
				WC()->session->set( 'atmocare_signup', $signup );
			}
		}
		if ( ! $error ) {
			$customer = wc_create_new_customer( $signup['email'], '', $password );
			$error    = is_wp_error( $customer ) ? $customer->get_error_message() : '';
		}
		if ( $error ) {
			wc_add_notice( $error, 'error' );
			wp_safe_redirect( atmocare_verify_url() );
			exit;
		}
		WC()->session->set( 'atmocare_signup', null );
		wc_add_notice( __( 'Your email is verified and your account is ready.', 'atmocare' ) );
		wc_set_customer_auth_cookie( $customer );
		wp_safe_redirect( wc_get_page_permalink( 'myaccount' ) );
		exit;
	},
	5
);

add_filter(
	'wc_get_template',
	static function ( $file, $name ) {
		$show = 'myaccount/form-login.php' === $name && isset( $_GET['verify-email'] ) && WC()->session && WC()->session->get( 'atmocare_signup' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only chooses the screen.
		return $show ? get_theme_file_path( 'template-parts/account/verify.php' ) : $file;
	},
	10,
	2
);

// The registration form promises a password link; customers now get a code and choose the password themselves.
add_filter(
	'gettext_woocommerce',
	static fn( $text, $source ) => 'A link to set a new password will be sent to your email address.' === $source ? __( 'We’ll email you a code to verify your address. You choose your password in the next step.', 'atmocare' ) : $text,
	10,
	2
);

/* ---------- Account details ---------- */

// Browsers fill "Current password" by themselves. Without a new password there is nothing to change, so ignore it (QA #40).
add_action(
	'template_redirect',
	static function () {
		if ( 'save_account_details' === ( $_POST['action'] ?? '' ) && empty( $_POST['password_1'] ) && empty( $_POST['password_2'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- WooCommerce checks the nonce next.
			$_POST['password_current'] = '';
		}
	},
	5
);

// A new password must differ from the current one (QA #35).
add_action(
	'woocommerce_save_account_details_errors',
	static function ( $errors, $user ) {
		if ( ! empty( $user->user_pass ) && wp_check_password( $user->user_pass, wp_get_current_user()->user_pass, $user->ID ) ) {
			$errors->add( 'atmocare_same_password', __( 'Your new password must be different from your current password.', 'atmocare' ) );
		}
	},
	10,
	2
);

/* ---------- Orders: cancel, return, review ---------- */

// Customers can cancel until the order is completed. WooCommerce restocks the items and emails the shop.
add_filter( 'woocommerce_valid_order_statuses_for_cancel', static fn( $statuses ) => array_unique( array_merge( (array) $statuses, array( 'on-hold', 'processing' ) ) ) );

/**
 * True while the customer may ask to return the order.
 *
 * @param WC_Order $order Order.
 */
function atmocare_can_return( WC_Order $order ): bool {
	$done = $order->get_date_completed();
	return $order->has_status( 'completed' ) && $done && time() < $done->getTimestamp() + ATMOCARE_RETURN_DAYS * DAY_IN_SECONDS && ! $order->get_meta( '_atmocare_return_requested' );
}

/**
 * Product id to review for an order item: the parent product, 0 when it cannot be reviewed any more.
 *
 * @param WC_Order_Item $item Order item.
 */
function atmocare_review_product( WC_Order_Item $item ): int {
	$id = $item instanceof WC_Order_Item_Product ? $item->get_product_id() : 0;
	return $id && 'publish' === get_post_status( $id ) && comments_open( $id ) && ! atmocare_has_reviewed( $id, get_current_user_id() ) ? $id : 0;
}

add_filter(
	'woocommerce_my_account_my_orders_actions',
	static function ( array $actions, WC_Order $order ): array {
		// The view screen has the return form and a review link per product.
		if ( is_wc_endpoint_url( 'view-order' ) || ! $order->has_status( 'completed' ) ) {
			return $actions;
		}
		foreach ( $order->get_items() as $item ) {
			if ( atmocare_review_product( $item ) ) {
				$actions['review'] = array( 'url' => $order->get_view_order_url() . '#order-items', 'name' => __( 'Rate & review', 'atmocare' ) );
				break;
			}
		}
		if ( atmocare_can_return( $order ) ) {
			$actions['return'] = array( 'url' => $order->get_view_order_url() . '#request-return', 'name' => __( 'Return', 'atmocare' ) );
		}
		return $actions;
	},
	10,
	2
);

add_action( 'woocommerce_order_details_before_order_table', static function () { echo '<span id="order-items"></span>'; } );

add_action(
	'woocommerce_order_item_meta_end',
	static function ( $item_id, $item, $order, $plain = false ) {
		if ( $plain || ! is_wc_endpoint_url( 'view-order' ) || ! $order->has_status( 'completed' ) ) {
			return; // This hook also runs in emails.
		}
		$id = atmocare_review_product( $item );
		if ( $id ) {
			echo '<br><a class="account__review" href="' . esc_url( get_permalink( $id ) . '#reviews' ) . '">' . esc_html__( 'Rate & review', 'atmocare' ) . '<span class="visually-hidden"> ' . esc_html( $item->get_name() ) . '</span></a>';
		}
	},
	10,
	4
);

add_action(
	'woocommerce_order_details_after_order_table',
	static function ( $order ) {
		if ( ! is_wc_endpoint_url( 'view-order' ) ) {
			return;
		}
		if ( $order->get_meta( '_atmocare_return_requested' ) ) {
			echo '<p class="account__note">' . esc_html__( 'You asked to return this order. We’ll contact you about the next steps.', 'atmocare' ) . '</p>';
		} elseif ( atmocare_can_return( $order ) ) {
			get_template_part( 'template-parts/account/return', null, array( 'order' => $order ) );
		}
	}
);

add_action(
	'template_redirect',
	static function () {
		if ( ! isset( $_POST['atmocare_return'] ) ) {
			return;
		}
		$order = wc_get_order( absint( $_POST['atmocare_return'] ) );
		if ( ! $order instanceof WC_Order || ! is_user_logged_in() || $order->get_customer_id() !== get_current_user_id() || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['atmocare_return_nonce'] ?? '' ) ), 'atmocare_return_' . $order->get_id() ) ) {
			wc_add_notice( __( 'We couldn’t send this request. Please reload the page and try again.', 'atmocare' ), 'error' );
			wp_safe_redirect( wc_get_account_endpoint_url( 'orders' ) );
			exit;
		}
		$reason = trim( mb_substr( sanitize_textarea_field( wp_unslash( $_POST['return_reason'] ?? '' ) ), 0, 1000 ) );
		if ( ! atmocare_can_return( $order ) ) {
			wc_add_notice( __( 'This order can no longer be returned online. Please contact us.', 'atmocare' ), 'error' );
		} elseif ( '' === $reason ) {
			wc_add_notice( __( 'Please tell us why you want to return the order.', 'atmocare' ), 'error' );
		} else {
			$order->update_meta_data( '_atmocare_return_requested', time() );
			$order->save();
			$order->add_order_note( sprintf( /* translators: %s: reason */ __( 'Return requested by the customer: %s', 'atmocare' ), $reason ) );
			$subject = sprintf( /* translators: %s: order number */ __( 'Return requested for order #%s', 'atmocare' ), $order->get_order_number() );
			wp_mail(
				atmocare_notify_email(),
				$subject,
				atmocare_email(
					$subject,
					$subject,
					array(
						array( 'hero', array( 'eyebrow' => __( 'Return Request', 'atmocare' ), 'title' => __( 'A customer wants to return an order.', 'atmocare' ), 'text' => esc_html( sprintf( /* translators: 1: order number, 2: customer name */ __( 'Order #%1$s from %2$s. Nothing changes on the order until you decide.', 'atmocare' ), $order->get_order_number(), $order->get_formatted_billing_full_name() ) ), 'icon' => 'info' ) ),
						array( 'text', atmocare_email_rows( array( __( 'Reason', 'atmocare' ) => $reason, __( 'Email', 'atmocare' ) => $order->get_billing_email(), __( 'Phone', 'atmocare' ) => $order->get_billing_phone() ) ) ),
						array( 'order', array( 'order' => $order ) ),
						array( 'button', array( 'label' => __( 'View order', 'atmocare' ), 'url' => $order->get_edit_order_url() ) ),
					)
				),
				array( 'Content-Type: text/html; charset=UTF-8' )
			);
			wc_add_notice( __( 'Your return request was sent. We’ll contact you about the next steps.', 'atmocare' ) );
		}
		wp_safe_redirect( $order->get_view_order_url() );
		exit;
	}
);

/* ---------- Saved addresses (QA #39) ---------- */

/**
 * Fields of a saved address: key => [ label, required, autocomplete ].
 */
function atmocare_address_fields(): array {
	return array(
		'first_name' => array( __( 'First Name', 'atmocare' ), true, 'given-name' ),
		'last_name'  => array( __( 'Last Name', 'atmocare' ), true, 'family-name' ),
		'phone'      => array( __( 'Phone', 'atmocare' ), true, 'tel' ),
		'state'      => array( __( 'Emirate', 'atmocare' ), true, 'address-level1' ),
		'address_1'  => array( __( 'Address', 'atmocare' ), true, 'address-line1' ),
		'city'       => array( __( 'City', 'atmocare' ), true, 'address-level2' ),
		'postcode'   => array( __( 'Postal Code', 'atmocare' ), false, 'postal-code' ),
	);
}

/**
 * Saved addresses of a customer: id => address.
 *
 * @param int $user_id Customer.
 */
function atmocare_addresses( int $user_id ): array {
	$saved = get_user_meta( $user_id, '_atmocare_addresses', true );
	return is_array( $saved ) ? $saved : array();
}

/**
 * One-line text of an address.
 *
 * @param array $a Address.
 */
function atmocare_address_line( array $a ): string {
	$state = WC()->countries->get_states( 'AE' )[ $a['state'] ?? '' ] ?? '';
	return implode( ', ', array_filter( array( trim( ( $a['first_name'] ?? '' ) . ' ' . ( $a['last_name'] ?? '' ) ), $a['address_1'] ?? '', $a['city'] ?? '', $state ) ) );
}

/**
 * Text used to recognise the same address.
 *
 * @param array $a Address.
 */
function atmocare_address_key( array $a ): string {
	return strtolower( preg_replace( '/\s+/', ' ', atmocare_address_line( $a ) . '|' . ( $a['postcode'] ?? '' ) ) );
}

/**
 * Adds an address unless the customer already has it or the list is full.
 *
 * @param int   $user_id Customer.
 * @param array $address Clean address.
 */
function atmocare_remember_address( int $user_id, array $address ): void {
	$saved = atmocare_addresses( $user_id );
	if ( empty( $address['address_1'] ) || count( $saved ) >= ATMOCARE_ADDRESS_MAX || in_array( atmocare_address_key( $address ), array_map( 'atmocare_address_key', $saved ), true ) ) {
		return;
	}
	$saved[ 'a' . strtolower( wp_generate_password( 8, false ) ) ] = $address;
	update_user_meta( $user_id, '_atmocare_addresses', $saved );
}

/**
 * Billing or shipping address of a customer or order in the saved-address shape.
 *
 * @param WC_Customer|WC_Order $source Customer or order.
 * @param string               $type   billing or shipping.
 */
function atmocare_address_from( $source, string $type ): array {
	$address = array();
	foreach ( array_keys( atmocare_address_fields() ) as $key ) {
		$address[ $key ] = (string) $source->{"get_{$type}_{$key}"}();
	}
	return $address;
}

// Addresses used on an order are kept for next time.
add_action(
	'woocommerce_checkout_order_processed',
	static function ( $order_id, $data, $order ) {
		$user = $order instanceof WC_Order ? $order->get_customer_id() : 0;
		if ( $user ) {
			atmocare_remember_address( $user, atmocare_address_from( $order, 'billing' ) );
			if ( ! empty( $data['ship_to_different_address'] ) ) {
				atmocare_remember_address( $user, atmocare_address_from( $order, 'shipping' ) );
			}
		}
	},
	10,
	3
);

// Checkout: a "Use a saved address" list above the billing and shipping fields.
$atmocare_picker = static function ( string $type ) {
	if ( ! is_user_logged_in() ) {
		return;
	}
	$list     = array();
	$customer = new WC_Customer( get_current_user_id() );
	foreach ( array_merge( array( atmocare_address_from( $customer, 'billing' ), atmocare_address_from( $customer, 'shipping' ) ), array_values( atmocare_addresses( get_current_user_id() ) ) ) as $address ) {
		if ( '' !== $address['address_1'] ) {
			$list[ atmocare_address_key( $address ) ] ??= $address;
		}
	}
	if ( $list ) {
		get_template_part( 'template-parts/account/address-picker', null, array( 'type' => $type, 'addresses' => array_values( $list ) ) );
	}
};
add_action( 'woocommerce_before_checkout_billing_form', static fn() => $atmocare_picker( 'billing' ) );
add_action( 'woocommerce_before_checkout_shipping_form', static fn() => $atmocare_picker( 'shipping' ) );

/**
 * Posted address and the labels of the fields that are missing or wrong.
 *
 * @param string $prefix '' for the My Account form, 'billing_' or 'shipping_' for checkout.
 * @return array{0: array, 1: string[]}
 */
function atmocare_posted_address( string $prefix = '' ): array {
	$address = array();
	$missing = array();
	foreach ( atmocare_address_fields() as $key => $field ) {
		$raw             = atmocare_posted( $prefix . $key );
		$address[ $key ] = mb_substr( wc_clean( $raw ), 0, 200 );
		$required        = $field[1] && ! ( 'shipping_' === $prefix && 'last_name' === $key ); // The shipping form has one Name field.
		if ( ( $required && '' === $address[ $key ] ) || atmocare_invalid( atmocare_field_check( $key ), $raw ) ) {
			$missing[] = $field[0];
		}
	}
	if ( $address['state'] && ! isset( WC()->countries->get_states( 'AE' )[ $address['state'] ] ) ) {
		$missing[] = __( 'Emirate', 'atmocare' );
	}
	if ( 'shipping_' === $prefix && '' === $address['last_name'] && preg_match( '/^(.+)\s+(\S+)$/u', $address['first_name'], $m ) ) {
		list( , $address['first_name'], $address['last_name'] ) = $m;
	}
	return array( $address, array_unique( $missing ) );
}

// Checkout: "Save this address" under the billing and shipping fields of a signed-in customer (QA #13).
$atmocare_save = static function ( string $type ) {
	if ( is_user_logged_in() ) {
		printf(
			'<div class="co-save"><button class="btn btn--ghost" type="button" data-save-address="%s" data-nonce="%s">%s</button><p class="contact-form__status" role="status" hidden></p></div>',
			esc_attr( $type ),
			esc_attr( wp_create_nonce( 'atmocare_address' ) ),
			esc_html__( 'Save this address', 'atmocare' )
		);
	}
};
add_action( 'woocommerce_after_checkout_billing_form', static fn() => $atmocare_save( 'billing' ) );
add_action( 'woocommerce_after_checkout_shipping_form', static fn() => $atmocare_save( 'shipping' ) );

add_action(
	'wp_ajax_atmocare_save_address',
	static function () {
		$user = get_current_user_id();
		if ( ! check_ajax_referer( 'atmocare_address', 'nonce', false ) ) {
			wp_send_json_error( __( 'Your session expired. Please reload the page and try again.', 'atmocare' ), 403 );
		}
		list( $address, $missing ) = atmocare_posted_address( 'shipping' === ( $_POST['type'] ?? '' ) ? 'shipping_' : 'billing_' );
		if ( $missing ) {
			wp_send_json_error( sprintf( /* translators: %s: field names */ __( 'Please check these fields: %s.', 'atmocare' ), implode( ', ', $missing ) ), 400 );
		}
		$saved = atmocare_addresses( $user );
		if ( in_array( atmocare_address_key( $address ), array_map( 'atmocare_address_key', $saved ), true ) ) {
			wp_send_json_success( __( 'This address is already saved.', 'atmocare' ) );
		}
		if ( count( $saved ) >= ATMOCARE_ADDRESS_MAX ) {
			wp_send_json_error( sprintf( /* translators: %d: number */ __( 'You can save up to %d addresses. Please delete one first.', 'atmocare' ), ATMOCARE_ADDRESS_MAX ), 400 );
		}
		atmocare_remember_address( $user, $address );
		wp_send_json_success( __( 'Address saved. You can choose it on your next order.', 'atmocare' ) );
	}
);

// My Account > Addresses: the list and its form, under the two default addresses.
add_action(
	'woocommerce_account_edit-address_endpoint',
	static function ( $type ) {
		if ( ! $type ) {
			get_template_part( 'template-parts/account/addresses' );
		}
	},
	20
);

add_action(
	'template_redirect',
	static function () {
		if ( ! isset( $_POST['atmocare_address'] ) || ! is_user_logged_in() ) {
			return;
		}
		$user  = get_current_user_id();
		$back  = wc_get_account_endpoint_url( 'edit-address' );
		$do    = sanitize_key( $_POST['atmocare_address'] );
		$id    = sanitize_key( $_POST['address_id'] ?? '' );
		$saved = atmocare_addresses( $user );
		if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['atmocare_address_nonce'] ?? '' ) ), 'atmocare_address' ) || ( $id && ! isset( $saved[ $id ] ) ) ) {
			wc_add_notice( __( 'We couldn’t update your addresses. Please reload the page and try again.', 'atmocare' ), 'error' );
			wp_safe_redirect( $back );
			exit;
		}

		if ( 'save' === $do ) {
			list( $address, $missing ) = atmocare_posted_address();
			if ( $missing ) {
				wc_add_notice( sprintf( /* translators: %s: field names */ __( 'Please check these fields: %s.', 'atmocare' ), esc_html( implode( ', ', $missing ) ) ), 'error' );
				WC()->session->set( 'atmocare_address_draft', $address );
				wp_safe_redirect( add_query_arg( 'address', $id ? $id : 'new', $back ) . '#address-form' );
				exit;
			}
			if ( $id ) {
				$saved[ $id ] = $address;
				update_user_meta( $user, '_atmocare_addresses', $saved );
			} elseif ( count( $saved ) >= ATMOCARE_ADDRESS_MAX ) {
				wc_add_notice( sprintf( /* translators: %d: number */ __( 'You can save up to %d addresses. Please delete one first.', 'atmocare' ), ATMOCARE_ADDRESS_MAX ), 'error' );
				wp_safe_redirect( $back );
				exit;
			} else {
				atmocare_remember_address( $user, $address );
			}
			wc_add_notice( __( 'Address saved.', 'atmocare' ) );
		} elseif ( 'delete' === $do && $id ) {
			unset( $saved[ $id ] );
			update_user_meta( $user, '_atmocare_addresses', $saved );
			wc_add_notice( __( 'Address deleted.', 'atmocare' ) );
		} elseif ( in_array( $do, array( 'billing', 'shipping' ), true ) && $id ) {
			$customer = new WC_Customer( $user );
			atmocare_remember_address( $user, atmocare_address_from( $customer, $do ) ); // The old default stays available.
			foreach ( $saved[ $id ] as $key => $value ) {
				$customer->{"set_{$do}_{$key}"}( $value );
			}
			$customer->{"set_{$do}_country"}( 'AE' );
			$customer->save();
			wc_add_notice( 'billing' === $do ? __( 'Default billing address changed.', 'atmocare' ) : __( 'Default shipping address changed.', 'atmocare' ) );
		}
		wp_safe_redirect( $back );
		exit;
	}
);
