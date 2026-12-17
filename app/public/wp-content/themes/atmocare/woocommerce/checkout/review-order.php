<?php
/**
 * Order summary totals (approved design). checkout.js replaces this element after every update_order_review.
 * Rows come from WooCommerce: no VAT row while taxes are disabled, shipping from the configured zone.
 * Overrides woocommerce/templates/checkout/review-order.php.
 *
 * @package Atmocare
 * @version 11.2.2
 */

defined( 'ABSPATH' ) || exit;

$atmocare_cart = WC()->cart;
?>
<dl class="cart-summary__rows woocommerce-checkout-review-order-table">
	<div><dt><?php esc_html_e( 'Subtotal', 'atmocare' ); ?></dt><dd><?php wc_cart_totals_subtotal_html(); ?></dd></div>

	<?php foreach ( $atmocare_cart->get_coupons() as $atmocare_code => $atmocare_coupon ) : ?>
		<div class="cart-summary__saved coupon-<?php echo esc_attr( sanitize_title( $atmocare_code ) ); ?>"><dt><?php echo esc_html( sprintf( /* translators: %s: coupon code */ __( 'Coupon %s', 'atmocare' ), strtoupper( $atmocare_code ) ) ); ?></dt><dd><?php wc_cart_totals_coupon_html( $atmocare_coupon ); ?></dd></div>
	<?php endforeach; ?>

	<?php if ( $atmocare_cart->needs_shipping() && $atmocare_cart->show_shipping() ) : ?>
		<?php
		$atmocare_chosen = WC()->session->get( 'chosen_shipping_methods' );
		foreach ( WC()->shipping()->get_packages() as $atmocare_i => $atmocare_package ) :
			$atmocare_rates = $atmocare_package['rates'];
			$atmocare_pick  = $atmocare_chosen[ $atmocare_i ] ?? '';
			?>
			<div class="co-shipping"><dt><?php esc_html_e( 'Shipping', 'atmocare' ); ?></dt><dd>
				<?php if ( ! $atmocare_rates ) : ?>
					<?php echo wp_kses_post( apply_filters( 'woocommerce_no_shipping_available_html', __( 'There are no shipping options available. Please ensure that your address has been entered correctly, or contact us if you need any help.', 'woocommerce' ) ) ); ?>
				<?php elseif ( 1 === count( $atmocare_rates ) ) : ?>
					<?php $atmocare_rate = reset( $atmocare_rates ); ?>
					<input type="hidden" name="shipping_method[<?php echo esc_attr( (string) $atmocare_i ); ?>]" data-index="<?php echo esc_attr( (string) $atmocare_i ); ?>" value="<?php echo esc_attr( $atmocare_rate->id ); ?>" class="shipping_method">
					<?php echo wp_kses_post( wc_cart_totals_shipping_method_label( $atmocare_rate ) ); ?>
				<?php else : ?>
					<?php foreach ( $atmocare_rates as $atmocare_rate ) : ?>
						<label class="co-ship-rate"><input type="radio" name="shipping_method[<?php echo esc_attr( (string) $atmocare_i ); ?>]" data-index="<?php echo esc_attr( (string) $atmocare_i ); ?>" value="<?php echo esc_attr( $atmocare_rate->id ); ?>" class="shipping_method"<?php checked( $atmocare_rate->id, $atmocare_pick ); ?>> <?php echo wp_kses_post( wc_cart_totals_shipping_method_label( $atmocare_rate ) ); ?></label>
					<?php endforeach; ?>
				<?php endif; ?>
			</dd></div>
		<?php endforeach; ?>
	<?php endif; ?>

	<?php foreach ( $atmocare_cart->get_fees() as $atmocare_fee ) : ?>
		<div><dt><?php echo esc_html( $atmocare_fee->name ); ?></dt><dd><?php wc_cart_totals_fee_html( $atmocare_fee ); ?></dd></div>
	<?php endforeach; ?>

	<?php if ( wc_tax_enabled() && ! $atmocare_cart->display_prices_including_tax() ) : ?>
		<?php if ( 'itemized' === get_option( 'woocommerce_tax_total_display' ) ) : ?>
			<?php foreach ( $atmocare_cart->get_tax_totals() as $atmocare_tax ) : ?>
				<div><dt><?php echo esc_html( $atmocare_tax->label ); ?></dt><dd><?php echo wp_kses_post( $atmocare_tax->formatted_amount ); ?></dd></div>
			<?php endforeach; ?>
		<?php else : ?>
			<div><dt><?php echo esc_html( WC()->countries->tax_or_vat() ); ?></dt><dd><?php wc_cart_totals_taxes_total_html(); ?></dd></div>
		<?php endif; ?>
	<?php endif; ?>

	<div class="cart-summary__total"><dt><?php esc_html_e( 'Total', 'atmocare' ); ?></dt><dd><?php wc_cart_totals_order_total_html(); ?></dd></div>
</dl>
