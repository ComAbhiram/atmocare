<?php
/**
 * Google reCAPTCHA v3 on the site's forms: enquiry, login, registration, password reset, checkout and reviews.
 * Off until both keys are entered in Theme Settings > reCAPTCHA (then every protected form needs a passing token).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Keys and minimum score; empty array while reCAPTCHA is not configured.
 */
function atmocare_recaptcha(): array {
	$site   = trim( (string) atmocare_field( 'recaptcha_site_key', 'option' ) );
	$secret = trim( (string) atmocare_field( 'recaptcha_secret_key', 'option' ) );
	if ( '' === $site || '' === $secret ) {
		return array();
	}
	$min = atmocare_field( 'recaptcha_threshold', 'option' );
	return array( 'site' => $site, 'secret' => $secret, 'min' => is_numeric( $min ) ? (float) $min : 0.5 );
}

/**
 * True when the request carries a valid token for $action, or when reCAPTCHA is off.
 *
 * @param string $action Expected action name (matches data-recaptcha on the form).
 */
function atmocare_recaptcha_ok( string $action ): bool {
	$keys = atmocare_recaptcha();
	if ( ! $keys ) {
		return true;
	}
	$token = sanitize_text_field( wp_unslash( $_POST['g-recaptcha-response'] ?? '' ) ); // phpcs:ignore WordPress.Security.NonceVerification -- checked alongside each form's own nonce.
	if ( '' === $token ) {
		return false;
	}
	$res = wp_remote_post(
		'https://www.google.com/recaptcha/api/siteverify',
		array(
			'timeout' => 10,
			'body'    => array( 'secret' => $keys['secret'], 'response' => $token, 'remoteip' => sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ?? '' ) ) ),
		)
	);
	if ( is_wp_error( $res ) ) {
		error_log( 'Atmocare reCAPTCHA: ' . $res->get_error_message() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
		return false;
	}
	$body = json_decode( (string) wp_remote_retrieve_body( $res ), true );
	return ! empty( $body['success'] ) && ( $body['action'] ?? '' ) === $action && (float) ( $body['score'] ?? 0 ) >= $keys['min'];
}

/**
 * Message shown when a form fails the check.
 */
function atmocare_recaptcha_message(): string {
	return __( 'We couldn’t confirm you’re not a robot. Please try again.', 'atmocare' );
}

// Script: only when configured; recaptcha.js loads Google's script on the first interaction with a protected form.
add_action(
	'wp_enqueue_scripts',
	static function () {
		$keys = atmocare_recaptcha();
		if ( ! $keys ) {
			return;
		}
		wp_enqueue_script( 'atmocare-recaptcha', get_theme_file_uri( 'assets/js/recaptcha.js' ), array(), atmocare_asset_version( 'assets/js/recaptcha.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
		wp_localize_script(
			'atmocare-recaptcha',
			'atmocareRecaptcha',
			array(
				'key'   => $keys['site'],
				'forms' => array(
					'form[data-contact-form], .contact-form form, form.contact-form' => 'enquiry',
					'form.woocommerce-form-login'    => 'login',
					'form.woocommerce-form-register' => 'register',
					'form.woocommerce-ResetPassword' => 'lost_password',
					'form.checkout'                  => 'checkout',
					'#commentform'                   => 'review',
				),
			)
		);
	}
);

// Server-side checks, one per form.
add_filter(
	'woocommerce_process_login_errors',
	static function ( $error ) {
		if ( ! atmocare_recaptcha_ok( 'login' ) ) {
			$error->add( 'recaptcha', atmocare_recaptcha_message() );
		}
		return $error;
	}
);
add_filter(
	'woocommerce_process_registration_errors',
	static function ( $error ) {
		if ( ! atmocare_recaptcha_ok( 'register' ) ) {
			$error->add( 'recaptcha', atmocare_recaptcha_message() );
		}
		return $error;
	}
);
add_action(
	'lostpassword_post',
	static function ( $errors ) {
		// Only the shop's form (wp-login.php keeps working for administrators).
		if ( isset( $_POST['wc_reset_password'] ) && ! atmocare_recaptcha_ok( 'lost_password' ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$errors->add( 'recaptcha', atmocare_recaptcha_message() );
		}
	}
);
add_action(
	'woocommerce_after_checkout_validation',
	static function ( $data, $errors ) {
		if ( ! atmocare_recaptcha_ok( 'checkout' ) ) {
			$errors->add( 'recaptcha', atmocare_recaptcha_message() );
		}
	},
	10,
	2
);
add_filter(
	'preprocess_comment',
	static function ( $comment ) {
		// Front-end review/comment form only; replies from the dashboard are not checked.
		if ( ! is_admin() && ! wp_doing_ajax() && ! current_user_can( 'moderate_comments' ) && ! atmocare_recaptcha_ok( 'review' ) ) {
			wp_die( esc_html( atmocare_recaptcha_message() ), '', array( 'response' => 403, 'back_link' => true ) );
		}
		return $comment;
	}
);
