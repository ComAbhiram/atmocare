<?php
/**
 * Payment, terms and Place Order (approved design). checkout.js replaces .woocommerce-checkout-payment after every
 * update. Lists only the enabled gateways (Cash on Delivery). Overrides woocommerce/templates/checkout/payment.php.
 *
 * @package Atmocare
 * @version 10.9.0
 */

defined( 'ABSPATH' ) || exit;

if ( ! wp_doing_ajax() ) {
	do_action( 'woocommerce_review_order_before_payment' );
}
?>
<div id="payment" class="woocommerce-checkout-payment">
	<?php if ( WC()->cart && WC()->cart->needs_payment() ) : ?>
		<fieldset class="co-pay">
			<legend class="co-pay__title"><?php esc_html_e( 'Payment', 'atmocare' ); ?></legend>
			<p class="co-pay__text"><?php esc_html_e( 'Choose your preferred payment method.', 'atmocare' ); ?></p>
			<?php if ( ! empty( $available_gateways ) ) : ?>
				<div class="co-pay__options wc_payment_methods payment_methods methods">
					<?php
					foreach ( $available_gateways as $atmocare_gateway ) {
						wc_get_template( 'checkout/payment-method.php', array( 'gateway' => $atmocare_gateway ) );
					}
					?>
				</div>
			<?php else : ?>
				<?php wc_print_notice( esc_html__( 'Sorry, it seems that there are no available payment methods. Please contact us if you require assistance or wish to make alternate arrangements.', 'woocommerce' ), 'notice' ); ?>
			<?php endif; ?>
		</fieldset>
	<?php endif; ?>
	<div class="place-order co-place">
		<noscript>
			<?php printf( esc_html__( 'Since your browser does not support JavaScript, or it is disabled, please ensure you click the %1$sUpdate Totals%2$s button before placing your order. You may be charged more than the amount stated above if you fail to do so.', 'woocommerce' ), '<em>', '</em>' ); ?>
			<br><button type="submit" class="btn btn--ghost btn--sm" name="woocommerce_checkout_update_totals" value="<?php esc_attr_e( 'Update totals', 'woocommerce' ); ?>"><?php esc_html_e( 'Update totals', 'woocommerce' ); ?></button>
		</noscript>
		<?php wc_get_template( 'checkout/terms.php' ); ?>
		<?php do_action( 'woocommerce_review_order_before_submit' ); ?>
		<?php echo apply_filters( 'woocommerce_order_button_html', '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built and escaped in inc/woocommerce-checkout.php ?>
		<?php do_action( 'woocommerce_review_order_after_submit' ); ?>
		<?php wp_nonce_field( 'woocommerce-process_checkout', 'woocommerce-process-checkout-nonce' ); ?>
	</div>
</div>
<?php
if ( ! wp_doing_ajax() ) {
	do_action( 'woocommerce_review_order_after_payment' );
}
