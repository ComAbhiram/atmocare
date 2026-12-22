<?php
/**
 * Checkout in the approved design on WooCommerce's own checkout (shortcode form, checkout.js, order processing).
 * Field set and wording follow checkout.html; the emirates are the UAE's seven (ISO 3166-2:AE). No VAT or shipping
 * rules are set here: totals rows come from WooCommerce's settings (taxes disabled until VAT is confirmed).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

// WooCommerce ships no states for AE; the approved form asks for the emirate.
add_filter(
	'woocommerce_states',
	static function ( array $states ): array {
		$states['AE'] = array(
			'AZ' => __( 'Abu Dhabi', 'atmocare' ),
			'DU' => __( 'Dubai', 'atmocare' ),
			'SH' => __( 'Sharjah', 'atmocare' ),
			'AJ' => __( 'Ajman', 'atmocare' ),
			'UQ' => __( 'Umm Al Quwain', 'atmocare' ),
			'RK' => __( 'Ras Al Khaimah', 'atmocare' ),
			'FU' => __( 'Fujairah', 'atmocare' ),
		);
		return $states;
	}
);

// Labels and required flags per country locale (address-i18n.js re-applies these in the browser).
add_filter(
	'woocommerce_get_country_locale',
	static function ( array $locale ): array {
		$locale['AE'] = array(
			'state'     => array( 'label' => __( 'Emirate', 'atmocare' ), 'placeholder' => __( 'Select an emirate', 'atmocare' ), 'required' => true, 'hidden' => false, 'priority' => 65 ),
			'city'      => array( 'label' => __( 'City', 'atmocare' ), 'required' => true, 'hidden' => false, 'priority' => 70 ),
			'postcode'  => array( 'label' => __( 'Postal Code', 'atmocare' ), 'required' => false, 'hidden' => false, 'priority' => 90 ),
			'address_1' => array( 'label' => __( 'Address', 'atmocare' ), 'placeholder' => __( 'Building, street, apartment / office', 'atmocare' ), 'required' => true, 'priority' => 50 ),
			// Phone is an address field: the approved form requires it and lists it after the email.
			'phone'     => array( 'required' => true, 'priority' => 24 ),
		);
		return $locale;
	}
);

add_filter(
	'woocommerce_checkout_fields',
	static function ( array $fields ): array {
		$set = static function ( array &$field, string $label, string $placeholder, bool $full = false ) {
			$field['label']       = $label;
			$field['placeholder'] = $placeholder;
			$field['class']       = array_merge( array( 'field' ), $full ? array( 'field--full' ) : array() );
		};
		unset( $fields['billing']['billing_company'], $fields['billing']['billing_address_2'], $fields['shipping']['shipping_company'], $fields['shipping']['shipping_address_2'], $fields['shipping']['shipping_last_name'] );

		$b = &$fields['billing'];
		$set( $b['billing_first_name'], __( 'First Name', 'atmocare' ), __( 'Enter your first name', 'atmocare' ) );
		$set( $b['billing_last_name'], __( 'Last Name', 'atmocare' ), __( 'Enter your last name', 'atmocare' ) );
		$set( $b['billing_email'], __( 'Email', 'atmocare' ), __( 'Enter your email', 'atmocare' ) );
		$set( $b['billing_phone'], __( 'Phone', 'atmocare' ), __( 'Enter your phone', 'atmocare' ) );
		$set( $b['billing_address_1'], __( 'Address', 'atmocare' ), __( 'Building, street, apartment / office', 'atmocare' ), true );
		$set( $b['billing_state'], __( 'Emirate', 'atmocare' ), __( 'Select an emirate', 'atmocare' ) );
		$set( $b['billing_city'], __( 'City', 'atmocare' ), __( 'Enter your city', 'atmocare' ) );
		$set( $b['billing_postcode'], __( 'Postal Code', 'atmocare' ), __( 'Enter your postal code', 'atmocare' ) );
		$b['billing_email']['priority'] = 22;
		$b['billing_phone']['priority'] = 24;
		$b['billing_phone']['required'] = true;
		$b['billing_country']['class']  = array( 'field', 'co-country' );

		$s = &$fields['shipping'];
		$set( $s['shipping_first_name'], __( 'Name', 'atmocare' ), __( 'Recipient’s full name', 'atmocare' ), true );
		$s['shipping_first_name']['autocomplete'] = 'shipping name';
		$set( $s['shipping_address_1'], __( 'Address', 'atmocare' ), __( 'Building, street, apartment / office', 'atmocare' ), true );
		$set( $s['shipping_state'], __( 'Emirate', 'atmocare' ), __( 'Select an emirate', 'atmocare' ) );
		$set( $s['shipping_city'], __( 'City', 'atmocare' ), __( 'Enter the city', 'atmocare' ) );
		$set( $s['shipping_postcode'], __( 'Postal Code', 'atmocare' ), __( 'Enter the postal code', 'atmocare' ) );
		$s['shipping_country']['class'] = array( 'field', 'co-country' );
		// WooCommerce stores shipping_phone on the order natively.
		$s['shipping_phone'] = array(
			'type'         => 'tel',
			'label'        => __( 'Phone', 'atmocare' ),
			'placeholder'  => __( 'Enter your phone', 'atmocare' ),
			'required'     => true,
			'class'        => array( 'field' ),
			'validate'     => array( 'phone' ),
			'autocomplete' => 'shipping tel',
			'priority'     => 100,
		);
		return $fields;
	}
);

// Approved form classes on WooCommerce's field markup.
add_filter(
	'woocommerce_form_field_args',
	static function ( array $args ): array {
		$args['input_class'][] = 'field__input';
		$args['label_class'][] = 'contact-form__label';
		return $args;
	}
);
add_filter(
	'woocommerce_form_field',
	static function ( string $html, string $key, array $args ): string {
		if ( 'select' === $args['type'] || 'state' === $args['type'] ) {
			$html = str_replace( 'woocommerce-input-wrapper', 'woocommerce-input-wrapper field__select', $html );
			$html = str_replace( '</select>', '</select>' . atmocare_icon( 'i-chevron', 'icon icon--sm' ), $html );
		}
		return $html;
	},
	10,
	3
);

add_filter( 'woocommerce_enable_order_notes_field', '__return_false' );

// "Create an account" next to "Click here to login" (QA #19): ticks the account checkbox of the billing section.
add_filter(
	'woocommerce_checkout_login_message',
	static function ( string $message ): string {
		if ( WC()->checkout()->is_registration_enabled() ) {
			$message = esc_html__( 'New here?', 'atmocare' ) . ' <a href="#createaccount" data-create-account>' . esc_html__( 'Create an account', 'atmocare' ) . '</a> ' . esc_html__( 'with your order.', 'atmocare' ) . '<br>' . $message;
		}
		return $message;
	}
);

add_action(
	'wp',
	static function () {
		if ( ! is_checkout() ) {
			return;
		}
		// The coupon field sits in the order summary (approved design).
		remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form', 10 );
	}
);
// One approved checkbox links both policies; runs first in the hook, so it also applies to the AJAX-rendered payment box.
add_action(
	'woocommerce_checkout_terms_and_conditions',
	static function () {
		remove_action( 'woocommerce_checkout_terms_and_conditions', 'wc_checkout_privacy_policy_text', 20 );
		remove_action( 'woocommerce_checkout_terms_and_conditions', 'wc_terms_and_conditions_page_content', 30 );
	},
	1
);

add_filter(
	'woocommerce_order_button_html',
	static function (): string {
		return '<button type="submit" class="btn btn--primary cart-summary__btn" name="woocommerce_checkout_place_order" id="place_order" value="' . esc_attr__( 'Place Order', 'atmocare' ) . '" data-value="' . esc_attr__( 'Place Order', 'atmocare' ) . '">' . atmocare_icon( 'i-lock', 'icon icon--sm' ) . esc_html__( 'Place Order', 'atmocare' ) . '</button>';
	}
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( is_order_received_page() ) {
			wp_enqueue_script( 'atmocare-confirmation', get_theme_file_uri( 'assets/js/confirmation.js' ), array(), atmocare_asset_version( 'assets/js/confirmation.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
			return;
		}
		if ( is_account_page() ) {
			// Edit-address emirate select in the site style, as on checkout.
			wp_dequeue_script( 'selectWoo' );
			wp_dequeue_style( 'select2' );
			return;
		}
		if ( ! is_checkout() ) {
			return;
		}
		// Native selects in the approved style instead of selectWoo dropdowns (country-select.js skips it when absent).
		wp_dequeue_script( 'selectWoo' );
		wp_dequeue_style( 'select2' );
		wp_enqueue_script( 'atmocare-checkout', get_theme_file_uri( 'assets/js/checkout.js' ), array( 'jquery', 'wc-checkout' ), atmocare_asset_version( 'assets/js/checkout.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	},
	20
);

/**
 * Item line for the order summary and the confirmation: parent name and "Subtitle · Colour".
 *
 * @param WC_Product $product Cart or order product.
 * @return array{0:string,1:string} Name and type line.
 */
function atmocare_item_label( WC_Product $product ): array {
	$parent = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
	$type   = array( atmocare_text( 'product_subtitle', $parent ) );
	if ( $product->is_type( 'variation' ) ) {
		$type[] = wc_get_formatted_variation( $product, true, false );
	}
	return array( get_the_title( $parent ), implode( ' · ', array_filter( $type ) ) );
}

// country-select.js rebuilds the emirate list with its own first option; use the approved prompt (AE is the only country).
add_filter(
	'woocommerce_get_script_data',
	static function ( $params, $handle ) {
		if ( 'wc-country-select' === $handle && is_array( $params ) ) {
			$params['i18n_select_state_text'] = esc_attr__( 'Select an emirate', 'atmocare' );
		}
		return $params;
	},
	10,
	2
);

// The shipping form has one Name field (shipping_first_name). When shipping to the billing address, WooCommerce copies
// only the fields the shipping form has, so carry the billing last name over too.
add_action(
	'woocommerce_checkout_create_order',
	static function ( WC_Order $order, array $data ) {
		if ( empty( $data['ship_to_different_address'] ) && $order->has_shipping_address() ) {
			$order->set_shipping_last_name( $order->get_billing_last_name() );
		}
	},
	10,
	2
);

// The catalogue has no downloadable products: hide the empty Downloads tab (it returns if any product becomes downloadable).
add_filter(
	'woocommerce_account_menu_items',
	static function ( array $items ): array {
		global $wpdb;
		$has = (int) $wpdb->get_var( "SELECT 1 FROM {$wpdb->postmeta} WHERE meta_key = '_downloadable' AND meta_value = 'yes' LIMIT 1" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		if ( ! $has ) {
			unset( $items['downloads'] );
		}
		return $items;
	}
);
// Same for the customer's saved shipping address (My Account > Addresses).
add_action(
	'woocommerce_checkout_update_customer',
	static function ( WC_Customer $customer, array $data ) {
		if ( empty( $data['ship_to_different_address'] ) ) {
			$customer->set_shipping_last_name( $customer->get_billing_last_name() );
		}
	},
	10,
	2
);
