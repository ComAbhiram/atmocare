<?php
/**
 * Contact enquiry form: script, "Enter the Code" challenge, enquiry store and the admin-ajax handlers.
 *
 * Protection (Forms standard, Sections 5-7): nonce, honeypot, signed minimum fill time, per-IP rate limits,
 * server-issued single-use code checked on the server, server-side validation, header-safe Reply-To.
 * Every accepted enquiry is saved (Enquiries in the admin) before the email is sent, so a mail failure
 * never loses it (Section 17); its delivery state is stored with it.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

const ATMOCARE_CAPTCHA_CHARS = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';

add_action(
	'wp_enqueue_scripts',
	function () {
		// The product enquiry popup uses it too (inc/product-enquiry.php).
		wp_register_script( 'atmocare-contact', get_theme_file_uri( 'assets/js/contact.js' ), array(), atmocare_asset_version( 'assets/js/contact.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
		if ( is_page_template( 'page-templates/contact.php' ) ) {
			wp_enqueue_script( 'atmocare-contact' );
		}
	}
);

/**
 * Stored enquiries: admin-only list, not public, not creatable by hand.
 */
add_action(
	'init',
	function () {
		register_post_type(
			'atmocare_enquiry',
			array(
				'labels'          => array(
					'name'          => __( 'Enquiries', 'atmocare' ),
					'singular_name' => __( 'Enquiry', 'atmocare' ),
					'edit_item'     => __( 'Enquiry', 'atmocare' ),
					'search_items'  => __( 'Search enquiries', 'atmocare' ),
				),
				'public'          => false,
				'show_ui'         => true,
				'show_in_rest'    => false,
				'menu_icon'       => 'dashicons-email-alt',
				'menu_position'   => 26,
				'supports'        => array( 'title', 'editor' ),
				// Only shop managers and administrators (manage_woocommerce) can list, read, edit or delete enquiries.
				'capabilities'    => array(
					'edit_post'              => 'manage_woocommerce',
					'read_post'              => 'manage_woocommerce',
					'delete_post'            => 'manage_woocommerce',
					'edit_posts'             => 'manage_woocommerce',
					'edit_others_posts'      => 'manage_woocommerce',
					'edit_private_posts'     => 'manage_woocommerce',
					'edit_published_posts'   => 'manage_woocommerce',
					'read_private_posts'     => 'manage_woocommerce',
					'delete_posts'           => 'manage_woocommerce',
					'delete_private_posts'   => 'manage_woocommerce',
					'delete_others_posts'    => 'manage_woocommerce',
					'delete_published_posts' => 'manage_woocommerce',
					'publish_posts'          => 'do_not_allow',
					'create_posts'           => 'do_not_allow',
				),
				'map_meta_cap'    => false,
				'exclude_from_search' => true,
				'query_var'       => false,
				'rewrite'         => false,
			)
		);
	}
);
add_filter(
	'manage_atmocare_enquiry_posts_columns',
	static fn( $cols ) => array_slice( $cols, 0, 2, true ) + array( 'atmo_product' => __( 'Product', 'atmocare' ), 'atmo_mail' => __( 'Email delivery', 'atmocare' ) ) + $cols
);
add_action(
	'manage_atmocare_enquiry_posts_custom_column',
	static function ( $col, $id ) {
		if ( 'atmo_product' === $col ) {
			$product = absint( get_post_meta( $id, '_atmo_product', true ) );
			$link    = $product ? get_edit_post_link( $product ) : '';
			echo $link ? '<a href="' . esc_url( $link ) . '">' . esc_html( get_the_title( $product ) ) . '</a>' : '&mdash;';
		}
		if ( 'atmo_mail' === $col ) {
			echo 'sent' === get_post_meta( $id, '_atmo_mail', true ) ? esc_html__( 'Handed to mail server', 'atmocare' ) : '<strong>' . esc_html__( 'Failed: read and reply from here', 'atmocare' ) . '</strong>';
		}
	},
	10,
	2
);

/**
 * Per-IP counter in a transient. Returns false once $max is reached within $window seconds.
 */
function atmocare_contact_allow( string $bucket, int $max, int $window ): bool {
	$key   = 'atmo_' . $bucket . '_' . md5( (string) ( $_SERVER['REMOTE_ADDR'] ?? '' ) );
	$count = (int) get_transient( $key );
	if ( $count >= $max ) {
		return false;
	}
	set_transient( $key, $count + 1, $window );
	return true;
}

/**
 * Success or failure message from the page fields, with a built-in fallback.
 *
 * @param string $key     'success' or 'failure'.
 * @param int    $page_id Contact page.
 */
function atmocare_contact_message( string $key, int $page_id ): string {
	$fallback = array(
		'success' => __( 'Thank you. Your enquiry has been received and our team will be in touch shortly.', 'atmocare' ),
		'failure' => __( 'We could not submit your enquiry right now. Please try again shortly or contact us using the details on this page.', 'atmocare' ),
	);
	return (string) atmocare_text( "form_{$key}", $page_id ) ?: $fallback[ $key ];
}

/**
 * Editable form texts and their built-in wording, which is used while a field on the Contact page is empty.
 */
function atmocare_contact_texts(): array {
	return array(
		'name'         => __( 'Contact Name', 'atmocare' ),
		'name_err'     => __( 'Please enter your name.', 'atmocare' ),
		'email'        => __( 'Email ID', 'atmocare' ),
		'email_err'    => __( 'Please enter a valid email address.', 'atmocare' ),
		'phone'        => __( 'Phone', 'atmocare' ),
		'phone_err'    => __( 'Please enter your phone number.', 'atmocare' ),
		'location'     => __( 'Location', 'atmocare' ),
		'location_err' => __( 'Please enter your location.', 'atmocare' ),
		'comments'     => __( 'Message / Requirement', 'atmocare' ),
		'code'         => __( 'Enter the Code', 'atmocare' ),
		'code_err'     => __( 'The code doesn’t match. Please try again.', 'atmocare' ),
		'submit'       => __( 'Submit', 'atmocare' ),
		'invalid'      => __( 'Please check the highlighted fields.', 'atmocare' ),
	);
}

/**
 * Signed form-start token: "time.signature". Lets the handler reject forms sent in under 3 seconds.
 */
function atmocare_contact_token(): string {
	$t = (string) time();
	return $t . '.' . wp_hash( 'atmocare_contact|' . $t );
}

/**
 * Issues a new "Enter the Code" challenge: {id, code}. The code's hash is kept on the server for 15 minutes.
 */
function atmocare_captcha_issue(): void {
	if ( ! atmocare_contact_allow( 'cap', 40, 10 * MINUTE_IN_SECONDS ) ) {
		wp_send_json_error( array( 'message' => __( 'Too many requests. Please try again later.', 'atmocare' ) ), 429 );
	}
	$code = '';
	for ( $i = 0; $i < 5; $i++ ) {
		$code .= ATMOCARE_CAPTCHA_CHARS[ random_int( 0, strlen( ATMOCARE_CAPTCHA_CHARS ) - 1 ) ];
	}
	$id = wp_generate_password( 24, false );
	set_transient( 'atmo_capc_' . $id, wp_hash( $code ), 15 * MINUTE_IN_SECONDS );
	// Fresh nonce and start time: the page itself may come from the page cache, with old ones.
	wp_send_json_success( array( 'id' => $id, 'code' => $code, 'nonce' => wp_create_nonce( 'atmocare_contact' ), 'started' => atmocare_contact_token() ) );
}
add_action( 'wp_ajax_atmocare_captcha', 'atmocare_captcha_issue' );
add_action( 'wp_ajax_nopriv_atmocare_captcha', 'atmocare_captcha_issue' );

/**
 * Checks and spends a challenge: one attempt per code, right or wrong.
 */
function atmocare_captcha_valid( string $id, string $answer ): bool {
	if ( ! preg_match( '/^[A-Za-z0-9]{24}$/', $id ) ) {
		return false;
	}
	$hash = get_transient( 'atmo_capc_' . $id );
	delete_transient( 'atmo_capc_' . $id );
	return is_string( $hash ) && hash_equals( $hash, wp_hash( strtoupper( trim( $answer ) ) ) );
}

/**
 * Handles the enquiry. Answers JSON; says "received" only once the enquiry is stored.
 */
function atmocare_contact_submit(): void {
	$fail = static fn( string $msg, int $code = 400, string $field = '' ) => wp_send_json_error( array_filter( array( 'message' => $msg, 'field' => $field ) ), $code );

	if ( ! check_ajax_referer( 'atmocare_contact', 'nonce', false ) ) {
		$fail( __( 'Your session expired. Please reload the page and try again.', 'atmocare' ), 403 );
	}
	// Bots fill the hidden field; answer as if accepted so they learn nothing.
	if ( '' !== trim( (string) wp_unslash( $_POST['website'] ?? '' ) ) ) {
		wp_send_json_success( array( 'message' => atmocare_contact_message( 'success', absint( $_POST['page'] ?? 0 ) ) ) );
	}
	$token = explode( '.', (string) wp_unslash( $_POST['started'] ?? '' ) );
	if ( 2 !== count( $token ) || ! hash_equals( wp_hash( 'atmocare_contact|' . $token[0] ), $token[1] ) || time() - (int) $token[0] < 3 ) {
		$fail( __( 'Please take a moment to check your details, then send again.', 'atmocare' ) );
	}
	if ( ! atmocare_contact_allow( 'cf', 5, 10 * MINUTE_IN_SECONDS ) ) {
		$fail( __( 'Too many enquiries from this connection. Please try again later.', 'atmocare' ), 429 );
	}

	$data = array(
		'name'     => sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) ),
		'email'    => sanitize_email( wp_unslash( $_POST['email'] ?? '' ) ),
		'phone'    => trim( (string) preg_replace( '/[^0-9+ ]/', '', (string) wp_unslash( $_POST['phone'] ?? '' ) ) ),
		'location' => sanitize_text_field( wp_unslash( $_POST['location'] ?? '' ) ),
		'comments' => sanitize_textarea_field( wp_unslash( $_POST['comments'] ?? '' ) ),
	);
	// Product popup: only a published enquiry product is accepted; its name comes from the shop, not from the request.
	$product = null;
	$options = '';
	if ( isset( $_POST['product'] ) && function_exists( 'wc_get_product' ) ) {
		$product = wc_get_product( absint( $_POST['product'] ) );
		if ( ! $product || 'publish' !== $product->get_status() || ! atmocare_is_enquiry( $product ) ) {
			$fail( __( 'Please choose a product.', 'atmocare' ), 400, 'product' );
		}
		$options = mb_substr( sanitize_text_field( wp_unslash( $_POST['options'] ?? '' ) ), 0, 200 );
	}
	if ( '' === $data['name'] || '' === $data['email'] || '' === $data['phone'] || '' === $data['location'] ) {
		$fail( __( 'Please check the highlighted fields.', 'atmocare' ) );
	}
	foreach ( array( 'name' => 'name', 'email' => 'email', 'phone' => 'phone', 'location' => 'place', 'comments' => 'message' ) as $field => $check ) {
		$message = atmocare_invalid( $check, atmocare_posted( $field ) );
		if ( $message ) {
			$fail( $message, 400, $field );
		}
	}
	foreach ( $data as $key => $value ) {
		$data[ $key ] = mb_substr( $value, 0, 'comments' === $key ? 5000 : 200 );
	}
	if ( function_exists( 'atmocare_recaptcha_ok' ) && ! atmocare_recaptcha_ok( 'enquiry' ) ) {
		$fail( atmocare_recaptcha_message(), 400 );
	}
	// Checked after the fields, so a typo elsewhere does not spend the code.
	if ( ! atmocare_captcha_valid( (string) wp_unslash( $_POST['captcha_id'] ?? '' ), (string) wp_unslash( $_POST['captcha'] ?? '' ) ) ) {
		$fail( __( 'The code doesn’t match. Please enter the new code.', 'atmocare' ), 400, 'captcha' );
	}

	$page_id = absint( $_POST['page'] ?? 0 );
	$body    = sprintf(
		"Name: %s\nEmail: %s\nPhone: %s\nLocation: %s\n\nMessage / Requirement:\n%s\n\nSent from %s",
		$data['name'],
		$data['email'],
		$data['phone'],
		$data['location'],
		'' !== $data['comments'] ? $data['comments'] : '-',
		home_url( '/' )
	);
	$rows = array();
	if ( $product ) {
		$rows = array_filter( array( __( 'Product', 'atmocare' ) => $product->get_name(), __( 'Options', 'atmocare' ) => $options, __( 'SKU', 'atmocare' ) => $product->get_sku() ), 'strlen' );
		$body = implode( "\n", array_map( static fn( $k, $v ) => "$k: $v", array_keys( $rows ), $rows ) ) . "\n" . $product->get_permalink() . "\n\n" . $body;
	}
	$subject = $product
		/* translators: 1: product name, 2: sender name. */
		? sprintf( __( 'Enquiry about %1$s from %2$s', 'atmocare' ), $product->get_name(), $data['name'] )
		/* translators: %s: sender name. */
		: sprintf( __( 'Website enquiry from %s', 'atmocare' ), $data['name'] );

	$saved = wp_insert_post(
		array(
			'post_type'    => 'atmocare_enquiry',
			'post_status'  => 'private',
			'post_title'   => $subject,
			'post_content' => $body,
		),
		true
	);
	if ( is_wp_error( $saved ) ) {
		$fail( atmocare_contact_message( 'failure', $page_id ), 500 );
	}

	if ( $product ) {
		update_post_meta( $saved, '_atmo_product', $product->get_id() );
	}

	// Recipient comes only from the page settings (trusted), never from the request.
	$to   = is_email( (string) atmocare_field( 'form_recipient', $page_id ) ) ?: atmocare_notify_email();
	$table = atmocare_email_rows(
		$rows + array(
			__( 'Name', 'atmocare' )                  => $data['name'],
			__( 'Email', 'atmocare' )                 => $data['email'],
			__( 'Phone', 'atmocare' )                 => $data['phone'],
			__( 'Location', 'atmocare' )              => $data['location'],
			__( 'Message / requirement', 'atmocare' ) => '' !== $data['comments'] ? $data['comments'] : '-',
		)
	);
	$html  = array( 'Content-Type: text/html; charset=UTF-8' );
	$sent  = wp_mail(
		$to,
		$subject,
		atmocare_email(
			$subject,
			$subject,
			array(
				array( 'hero', array( 'eyebrow' => __( 'New Enquiry', 'atmocare' ), 'title' => $product ? __( 'New product enquiry.', 'atmocare' ) : __( 'New website enquiry.', 'atmocare' ), 'text' => esc_html( sprintf( /* translators: %s: page or product name */ __( 'Sent from the %s page. Reply to this email to answer the customer.', 'atmocare' ), $product ? $product->get_name() : ( get_the_title( $page_id ) ?: home_url( '/' ) ) ) ), 'icon' => 'mail' ) ),
				array( 'text', $table ),
				array( 'button', array( 'label' => __( 'View all enquiries', 'atmocare' ), 'url' => admin_url( 'edit.php?post_type=atmocare_enquiry' ) ) ),
			)
		),
		array_merge( $html, array( 'Reply-To: ' . str_replace( array( "\r", "\n", '<', '>' ), '', $data['name'] ) . ' <' . $data['email'] . '>' ) )
	);
	update_post_meta( $saved, '_atmo_mail', $sent ? 'sent' : 'failed' );

	// Confirmation to the customer, with a copy of what they sent.
	wp_mail(
		$data['email'],
		__( 'We’ve received your enquiry – Atmocare', 'atmocare' ),
		atmocare_email(
			__( 'We’ve received your enquiry', 'atmocare' ),
			__( 'Thank you for contacting Atmocare. Our team will get back to you shortly.', 'atmocare' ),
			array(
				array( 'hero', array( 'eyebrow' => __( 'Enquiry Received', 'atmocare' ), 'title' => sprintf( /* translators: %s: first name */ __( 'Thank you, %s.', 'atmocare' ), strtok( $data['name'], ' ' ) ), 'text' => esc_html__( 'We’ve received your enquiry and our team will get back to you shortly. Here is a copy of what you sent.', 'atmocare' ), 'icon' => 'check' ) ),
				array( 'text', $table ),
				array( 'button', $product ? array( 'label' => __( 'View the product', 'atmocare' ), 'url' => $product->get_permalink() ) : array( 'label' => __( 'Visit Atmocare', 'atmocare' ), 'url' => home_url( '/' ) ) ),
			)
		),
		$html
	);

	wp_send_json_success( array( 'message' => atmocare_contact_message( 'success', $page_id ) ) );
}
add_action( 'wp_ajax_atmocare_contact', 'atmocare_contact_submit' );
add_action( 'wp_ajax_nopriv_atmocare_contact', 'atmocare_contact_submit' );
