<?php
/**
 * Sign-up code screen, shown in place of the login and registration forms (inc/woocommerce-account.php).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;
$atmocare_email = (string) ( WC()->session->get( 'atmocare_signup' )['email'] ?? '' );
do_action( 'woocommerce_before_customer_login_form' ); // Prints the messages, as on the login screen.
?>
<div class="account__verify">
	<h2><?php esc_html_e( 'Verify your email', 'atmocare' ); ?></h2>
	<p><?php echo esc_html( sprintf( /* translators: 1: email, 2: minutes */ __( 'We sent a 6-digit code to %1$s. It works for %2$d minutes.', 'atmocare' ), $atmocare_email, ATMOCARE_CODE_MINUTES ) ); ?></p>
	<form class="woocommerce-form woocommerce-form-register register" method="post">
		<?php wp_nonce_field( 'atmocare_verify', 'atmocare_verify_nonce' ); ?>
		<p class="form-row">
			<label for="verify_code"><?php esc_html_e( 'Verification code', 'atmocare' ); ?> <span class="required" aria-hidden="true">*</span></label>
			<input class="input-text account__code" type="text" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" name="verify_code" id="verify_code" required autofocus>
		</p>
		<p class="form-row">
			<label for="verify_password"><?php esc_html_e( 'Choose a password (at least 8 characters)', 'atmocare' ); ?> <span class="required" aria-hidden="true">*</span></label>
			<input class="input-text" type="password" autocomplete="new-password" minlength="8" name="password" id="verify_password" required>
		</p>
		<button type="submit" class="button" name="atmocare_verify" value="check"><?php esc_html_e( 'Create account', 'atmocare' ); ?></button>
	</form>
	<form class="account__links" method="post">
		<?php wp_nonce_field( 'atmocare_verify', 'atmocare_verify_nonce', true ); ?>
		<button type="submit" class="account__link" name="atmocare_verify" value="resend"><?php esc_html_e( 'Send a new code', 'atmocare' ); ?></button>
		<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'Use a different email', 'atmocare' ); ?></a>
	</form>
</div>
