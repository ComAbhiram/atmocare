<?php
/**
 * One payment option as an approved selectable card. Overrides woocommerce/templates/checkout/payment-method.php.
 *
 * @package Atmocare
 * @version 3.5.0
 */

defined( 'ABSPATH' ) || exit;

$atmocare_id = $gateway->id;
?>
<div class="wc_payment_method payment_method_<?php echo esc_attr( $atmocare_id ); ?>">
	<label class="co-pay__option">
		<input id="payment_method_<?php echo esc_attr( $atmocare_id ); ?>" type="radio" class="input-radio" name="payment_method" value="<?php echo esc_attr( $atmocare_id ); ?>" <?php checked( $gateway->chosen, true ); ?> data-order_button_text="<?php echo esc_attr( $gateway->order_button_text ); ?>">
		<span class="co-pay__radio" aria-hidden="true"></span>
		<span class="co-pay__icon" aria-hidden="true"><?php echo atmocare_icon( 'cod' === $atmocare_id ? 'i-cash' : 'i-card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		<span class="co-pay__body"><span class="co-pay__name"><?php echo wp_kses_post( $gateway->get_title() ); ?></span><?php if ( ! $gateway->has_fields() && $gateway->get_description() ) : ?><span class="co-pay__desc"><?php echo wp_kses_post( wp_strip_all_tags( $gateway->get_description() ) ); ?></span><?php endif; ?></span>
	</label>
	<?php if ( $gateway->has_fields() ) : ?>
		<div class="payment_box payment_method_<?php echo esc_attr( $atmocare_id ); ?>"<?php echo $gateway->chosen ? '' : ' style="display:none;"'; ?>>
			<?php $gateway->payment_fields(); ?>
		</div>
	<?php endif; ?>
</div>
