<?php
/**
 * Contact enquiry form: script and the admin-ajax handler.
 *
 * Protection: nonce, honeypot field, minimum fill time (signed timestamp), per-IP rate limit, server-side
 * validation. The on-page "Enter the Code" check is the approved design and runs in the browser only.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( is_page_template( 'page-templates/contact.php' ) ) {
			wp_enqueue_script( 'atmocare-contact', get_theme_file_uri( 'assets/js/contact.js' ), array(), atmocare_asset_version( 'assets/js/contact.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
		}
	}
);

/**
 * Success or failure message from the page fields, with a built-in fallback.
 *
 * @param string $key     'success' or 'failure'.
 * @param int    $page_id Contact page.
 */
function atmocare_contact_message( string $key, int $page_id ): string {
	$fallback = array(
		'success' => __( 'Thank you. Your enquiry has been sent and our team will be in touch shortly.', 'atmocare' ),
		'failure' => __( 'Sorry, your enquiry couldn’t be sent. Please try again, or email us directly.', 'atmocare' ),
	);
	return (string) atmocare_text( "form_{$key}", $page_id ) ?: $fallback[ $key ];
}

/**
 * Signed form-start token: "time.signature". Lets the handler reject forms sent in under 3 seconds.
 */
function atmocare_contact_token(): string {
	$t = (string) time();
	return $t . '.' . wp_hash( 'atmocare_contact|' . $t );
}

/**
 * Handles the enquiry. Answers JSON; never says "sent" unless wp_mail() accepted the message.
 */
function atmocare_contact_submit(): void {
	$fail = static fn( string $msg, int $code = 400 ) => wp_send_json_error( array( 'message' => $msg ), $code );

	if ( ! check_ajax_referer( 'atmocare_contact', 'nonce', false ) ) {
		$fail( __( 'Your session expired. Please reload the page and try again.', 'atmocare' ), 403 );
	}
	// Bots fill the hidden field; answer as if sent so they learn nothing.
	if ( '' !== trim( (string) wp_unslash( $_POST['website'] ?? '' ) ) ) {
		wp_send_json_success();
	}
	$token = explode( '.', (string) wp_unslash( $_POST['started'] ?? '' ) );
	if ( 2 !== count( $token ) || ! hash_equals( wp_hash( 'atmocare_contact|' . $token[0] ), $token[1] ) || time() - (int) $token[0] < 3 ) {
		$fail( __( 'Please take a moment to check your details, then send again.', 'atmocare' ) );
	}
	$ip_key = 'atmo_cf_' . md5( (string) ( $_SERVER['REMOTE_ADDR'] ?? '' ) );
	$count  = (int) get_transient( $ip_key );
	if ( $count >= 5 ) {
		$fail( __( 'Too many enquiries from this connection. Please try again later.', 'atmocare' ), 429 );
	}

	$data = array(
		'name'     => sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) ),
		'email'    => sanitize_email( wp_unslash( $_POST['email'] ?? '' ) ),
		'phone'    => preg_replace( '/[^0-9+ ]/', '', (string) wp_unslash( $_POST['phone'] ?? '' ) ),
		'location' => sanitize_text_field( wp_unslash( $_POST['location'] ?? '' ) ),
		'comments' => sanitize_textarea_field( wp_unslash( $_POST['comments'] ?? '' ) ),
	);
	$data['phone'] = trim( (string) $data['phone'] );
	if ( '' === $data['name'] || ! is_email( $data['email'] ) || strlen( preg_replace( '/\D/', '', $data['phone'] ) ) < 4 || strlen( $data['phone'] ) > 15 || '' === $data['location'] ) {
		$fail( __( 'Please check the highlighted fields.', 'atmocare' ) );
	}
	foreach ( $data as $key => $value ) {
		$data[ $key ] = mb_substr( $value, 0, 'comments' === $key ? 5000 : 200 );
	}

	$page_id = absint( $_POST['page'] ?? 0 );
	$to      = is_email( (string) atmocare_field( 'form_recipient', $page_id ) ) ?: get_option( 'admin_email' );
	$body    = sprintf(
		"Name: %s\nEmail: %s\nPhone: %s\nLocation: %s\n\nMessage / Requirement:\n%s\n\nSent from %s",
		$data['name'],
		$data['email'],
		$data['phone'],
		$data['location'],
		'' !== $data['comments'] ? $data['comments'] : '-',
		home_url( '/' )
	);
	/* translators: %s: sender name. */
	$subject = sprintf( __( 'Website enquiry from %s', 'atmocare' ), $data['name'] );
	$sent    = wp_mail( $to, $subject, $body, array( 'Reply-To: ' . str_replace( array( "\r", "\n" ), '', $data['name'] ) . ' <' . $data['email'] . '>' ) );

	set_transient( $ip_key, $count + 1, 10 * MINUTE_IN_SECONDS );
	if ( ! $sent ) {
		$fail( atmocare_contact_message( 'failure', $page_id ), 500 );
	}
	wp_send_json_success( array( 'message' => atmocare_contact_message( 'success', $page_id ) ) );
}
add_action( 'wp_ajax_atmocare_contact', 'atmocare_contact_submit' );
add_action( 'wp_ajax_nopriv_atmocare_contact', 'atmocare_contact_submit' );
