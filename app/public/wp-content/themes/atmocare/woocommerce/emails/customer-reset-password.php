<?php
/**
 * Branded password reset email (layout: template-parts/email).
 *
 * @package Atmocare
 * @version 10.9.0
 *
 * @var string   $user_login
 * @var string   $reset_key
 * @var int      $user_id
 * @var WC_Email $email
 */

defined( 'ABSPATH' ) || exit;

$atmocare_url = add_query_arg( array( 'key' => $reset_key, 'id' => $user_id, 'login' => rawurlencode( $user_login ) ), wc_get_endpoint_url( 'lost-password', '', wc_get_page_permalink( 'myaccount' ) ) );
echo atmocare_email( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the parts.
	$email->get_subject(),
	__( 'Reset your Atmocare password.', 'atmocare' ),
	array(
		array( 'hero', array( 'eyebrow' => __( 'Password Reset', 'atmocare' ), 'title' => __( 'Reset your password.', 'atmocare' ), 'text' => esc_html( sprintf( /* translators: %s: username */ __( 'Someone asked to reset the password for the account %s. If that was you, use the button below. If not, you can ignore this email and nothing will change.', 'atmocare' ), $user_login ) ), 'icon' => 'info' ) ),
		array( 'button', array( 'label' => __( 'Reset password', 'atmocare' ), 'url' => $atmocare_url ) ),
		array( 'text', (string) ( $additional_content ?? '' ), true ),
	)
);
