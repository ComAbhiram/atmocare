<?php
/**
 * Terms checkbox (approved wording, one box for the Terms & Conditions and Privacy Policy). WooCommerce validates it
 * when the terms page is set. Overrides woocommerce/templates/checkout/terms.php.
 *
 * @package Atmocare
 * @version 3.4.0
 */

defined( 'ABSPATH' ) || exit;

if ( ! apply_filters( 'woocommerce_checkout_show_terms', true ) || ! function_exists( 'wc_terms_and_conditions_checkbox_enabled' ) ) {
	return;
}
do_action( 'woocommerce_checkout_before_terms_and_conditions' );
?>
<div class="co-terms woocommerce-terms-and-conditions-wrapper">
	<?php do_action( 'woocommerce_checkout_terms_and_conditions' ); ?>
	<?php if ( wc_terms_and_conditions_checkbox_enabled() ) : ?>
		<label class="co-check validate-required">
			<input type="checkbox" name="terms" id="terms" value="on"<?php checked( apply_filters( 'woocommerce_terms_is_checked_default', isset( $_POST['terms'] ) ), true ); // phpcs:ignore WordPress.Security.NonceVerification.Missing ?>>
			<span class="co-check__box" aria-hidden="true"><?php echo atmocare_icon( 'i-check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span class="co-check__label">
				<?php
				printf(
					/* translators: 1: terms link, 2: privacy policy link */
					esc_html__( 'I agree to the %1$s and %2$s', 'atmocare' ),
					'<a href="' . esc_url( get_permalink( wc_terms_and_conditions_page_id() ) ) . '">' . esc_html__( 'Terms & Conditions', 'atmocare' ) . '</a>',
					'<a href="' . esc_url( get_privacy_policy_url() ) . '">' . esc_html__( 'Privacy Policy', 'atmocare' ) . '</a>'
				);
				?>
			</span>
		</label>
		<input type="hidden" name="terms-field" value="1">
	<?php endif; ?>
</div>
<?php
do_action( 'woocommerce_checkout_after_terms_and_conditions' );
