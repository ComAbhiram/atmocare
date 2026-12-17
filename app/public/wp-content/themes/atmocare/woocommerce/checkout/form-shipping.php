<?php
/**
 * Shipping (approved design: "02 Shipping Address", ship to billing or to a different address). The radios post
 * WooCommerce's own ship_to_different_address flag ("0" counts as not set). Overrides
 * woocommerce/templates/checkout/form-shipping.php.
 *
 * @package Atmocare
 * @version 11.2.0
 */

defined( 'ABSPATH' ) || exit;

if ( true !== WC()->cart->needs_shipping_address() ) {
	return;
}
$atmocare_diff = (bool) apply_filters( 'woocommerce_ship_to_different_address_checked', 'shipping' === get_option( 'woocommerce_ship_to_destination' ) ? 1 : 0 );
if ( isset( $_POST['ship_to_different_address'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- re-render after a failed submit
	$atmocare_diff = ! empty( $_POST['ship_to_different_address'] ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
}
$atmocare_check = atmocare_icon( 'i-check' );
?>
<div class="co-group co-ship woocommerce-shipping-fields">
	<h3 class="co-group__title" id="co-ship-title"><span aria-hidden="true">02</span><?php esc_html_e( 'Shipping Address', 'atmocare' ); ?></h3>
	<div class="co-ship__options" role="radiogroup" aria-labelledby="co-ship-title">
		<label class="co-check">
			<input type="radio" name="ship_to_different_address" value="0"<?php checked( ! $atmocare_diff ); ?> data-ship-option>
			<span class="co-check__box" aria-hidden="true"><?php echo $atmocare_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span class="co-check__label"><?php esc_html_e( 'Ship to billing address', 'atmocare' ); ?></span>
		</label>
		<label class="co-check">
			<input type="radio" name="ship_to_different_address" value="1" aria-controls="co-ship-fields"<?php checked( $atmocare_diff ); ?> data-ship-option>
			<span class="co-check__box" aria-hidden="true"><?php echo $atmocare_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span class="co-check__label"><?php esc_html_e( 'Ship to a different address', 'atmocare' ); ?></span>
		</label>
	</div>
	<fieldset class="co-ship__fields shipping_address" id="co-ship-fields"<?php echo $atmocare_diff ? '' : ' disabled hidden'; ?> data-ship-fields>
		<legend class="visually-hidden"><?php esc_html_e( 'Shipping address', 'atmocare' ); ?></legend>
		<?php do_action( 'woocommerce_before_checkout_shipping_form', $checkout ); ?>
		<div class="contact-form__grid woocommerce-shipping-fields__field-wrapper">
			<?php
			foreach ( $checkout->get_checkout_fields( 'shipping' ) as $atmocare_key => $atmocare_field ) {
				woocommerce_form_field( $atmocare_key, $atmocare_field, $checkout->get_value( $atmocare_key ) );
			}
			?>
		</div>
		<?php do_action( 'woocommerce_after_checkout_shipping_form', $checkout ); ?>
	</fieldset>
</div>
<?php do_action( 'woocommerce_before_order_notes', $checkout ); ?>
<?php do_action( 'woocommerce_after_order_notes', $checkout ); ?>
