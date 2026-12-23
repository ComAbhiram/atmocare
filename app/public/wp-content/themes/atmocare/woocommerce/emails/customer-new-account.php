<?php
/**
 * Branded new account email (layout: template-parts/email).
 *
 * @package Atmocare
 * @version 10.9.0
 *
 * @var string   $user_login
 * @var bool     $password_generated
 * @var string   $set_password_url
 * @var WC_Email $email
 */

defined( 'ABSPATH' ) || exit;

$atmocare_pw = ! empty( $password_generated ) && ! empty( $set_password_url );
echo atmocare_email( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the parts.
	$email->get_subject(),
	__( 'Your Atmocare account is ready.', 'atmocare' ),
	array(
		array( 'hero', array( 'eyebrow' => __( 'Welcome', 'atmocare' ), 'title' => __( 'Your account is ready.', 'atmocare' ), 'text' => esc_html( sprintf( /* translators: %s: username */ __( 'Thanks for creating an account with Atmocare. Your username is %s. You can view orders, manage addresses and update your details from your account.', 'atmocare' ), $user_login ) ), 'icon' => 'check' ) ),
		array( 'button', $atmocare_pw ? array( 'label' => __( 'Set your password', 'atmocare' ), 'url' => $set_password_url ) : array( 'label' => __( 'Go to my account', 'atmocare' ), 'url' => wc_get_page_permalink( 'myaccount' ) ) ),
		array( 'text', (string) ( $additional_content ?? '' ), true ),
	)
);
