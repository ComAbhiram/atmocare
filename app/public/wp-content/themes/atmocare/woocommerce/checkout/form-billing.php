<?php
/**
 * Billing fields (approved design: "01 Billing Address"). Overrides woocommerce/templates/checkout/form-billing.php.
 *
 * @package Atmocare
 * @version 3.6.0
 */

defined( 'ABSPATH' ) || exit;
?>
<fieldset class="co-group woocommerce-billing-fields">
	<?php // Safari draws the fieldset border through a visible legend (QA #90), so the seen title is a separate element. ?>
	<legend class="visually-hidden"><?php esc_html_e( 'Billing Address', 'atmocare' ); ?></legend>
	<p class="co-group__title" aria-hidden="true"><span>01</span><?php esc_html_e( 'Billing Address', 'atmocare' ); ?></p>
	<?php do_action( 'woocommerce_before_checkout_billing_form', $checkout ); ?>
	<div class="contact-form__grid woocommerce-billing-fields__field-wrapper">
		<?php
		foreach ( $checkout->get_checkout_fields( 'billing' ) as $atmocare_key => $atmocare_field ) {
			woocommerce_form_field( $atmocare_key, $atmocare_field, $checkout->get_value( $atmocare_key ) );
		}
		?>
	</div>
	<?php do_action( 'woocommerce_after_checkout_billing_form', $checkout ); ?>

	<?php if ( ! is_user_logged_in() && $checkout->is_registration_enabled() ) : ?>
		<div class="woocommerce-account-fields">
			<?php if ( ! $checkout->is_registration_required() ) : ?>
				<label class="co-check">
					<input id="createaccount" <?php checked( ( true === $checkout->get_value( 'createaccount' ) || ( true === apply_filters( 'woocommerce_create_account_default_checked', false ) ) ), true ); ?> type="checkbox" name="createaccount" value="1">
					<span class="co-check__box" aria-hidden="true"><?php echo atmocare_icon( 'i-check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="co-check__label"><?php esc_html_e( 'Create an account for faster checkout next time', 'atmocare' ); ?></span>
				</label>
			<?php endif; ?>
			<?php do_action( 'woocommerce_before_checkout_registration_form', $checkout ); ?>
			<?php if ( $checkout->get_checkout_fields( 'account' ) ) : ?>
				<div class="create-account contact-form__grid">
					<?php
					foreach ( $checkout->get_checkout_fields( 'account' ) as $atmocare_key => $atmocare_field ) {
						woocommerce_form_field( $atmocare_key, $atmocare_field, $checkout->get_value( $atmocare_key ) );
					}
					?>
				</div>
			<?php endif; ?>
			<?php do_action( 'woocommerce_after_checkout_registration_form', $checkout ); ?>
		</div>
	<?php endif; ?>
</fieldset>
