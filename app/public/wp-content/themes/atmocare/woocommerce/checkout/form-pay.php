<?php
/**
 * Pay for order (My Account "Pay" button, admin "Customer payment page") in the checkout design: payment, terms and
 * the pay button on the left, the order summary on the right. Same fields and hooks as WooCommerce's template.
 * Overrides woocommerce/templates/checkout/form-pay.php.
 *
 * @package Atmocare
 * @version 8.2.0
 */

defined( 'ABSPATH' ) || exit;

$totals = $order->get_order_item_totals(); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- WooCommerce template variable.
?>
<section class="co co--pay">
	<div class="container">
	<form id="order_review" method="post" class="co__inner">
		<div class="co-form">
			<div class="co-form__intro">
				<p class="section-heading__eyebrow"><?php echo esc_html( sprintf( /* translators: %s: order number */ __( 'Order #%s', 'atmocare' ), $order->get_order_number() ) ); ?></p>
				<h2 class="co-form__title"><?php esc_html_e( 'Pay for your order', 'atmocare' ); ?></h2>
				<p class="co-form__text"><?php esc_html_e( 'Check the order summary, choose a payment method and confirm.', 'atmocare' ); ?></p>
			</div>

			<?php do_action( 'woocommerce_pay_order_before_payment' ); ?>

			<div id="payment" class="woocommerce-checkout-payment">
				<?php if ( $order->needs_payment() ) : ?>
					<fieldset class="co-pay">
						<legend class="co-pay__title"><?php esc_html_e( 'Payment', 'atmocare' ); ?></legend>
						<?php if ( ! empty( $available_gateways ) ) : ?>
							<div class="co-pay__options wc_payment_methods payment_methods methods">
								<?php
								foreach ( $available_gateways as $atmocare_gateway ) {
									wc_get_template( 'checkout/payment-method.php', array( 'gateway' => $atmocare_gateway ) );
								}
								?>
							</div>
						<?php else : ?>
							<?php wc_print_notice( esc_html__( 'Sorry, it seems that there are no available payment methods for your location. Please contact us if you require assistance or wish to make alternate arrangements.', 'woocommerce' ), 'notice' ); ?>
						<?php endif; ?>
					</fieldset>
				<?php endif; ?>
				<div class="form-row place-order co-place">
					<input type="hidden" name="woocommerce_pay" value="1" />
					<?php wc_get_template( 'checkout/terms.php' ); ?>
					<?php do_action( 'woocommerce_pay_order_before_submit' ); ?>
					<?php echo apply_filters( 'woocommerce_pay_order_button_html', '<button type="submit" class="btn btn--primary cart-summary__btn" id="place_order" value="' . esc_attr( $order_button_text ) . '" data-value="' . esc_attr( $order_button_text ) . '">' . atmocare_icon( 'i-lock', 'icon icon--sm' ) . esc_html( $order_button_text ) . '</button>' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>
					<?php do_action( 'woocommerce_pay_order_after_submit' ); ?>
					<?php wp_nonce_field( 'woocommerce-pay', 'woocommerce-pay-nonce' ); ?>
				</div>
			</div>
		</div>

		<aside class="cart-summary co-summary" aria-labelledby="summary-title">
			<div class="co-summary__head">
				<h2 class="cart-summary__title" id="summary-title"><?php esc_html_e( 'Order Summary', 'atmocare' ); ?></h2>
			</div>
			<div class="co-cols" aria-hidden="true"><span><?php esc_html_e( 'Product', 'atmocare' ); ?></span><span><?php esc_html_e( 'Price', 'atmocare' ); ?></span></div>
			<ul class="co-items">
				<?php
				foreach ( $order->get_items() as $item_id => $item ) :
					if ( ! apply_filters( 'woocommerce_order_item_visible', true, $item ) ) {
						continue;
					}
					$atmocare_p = $item->get_product();
					?>
					<li class="co-item">
						<span class="co-item__media"><?php echo $atmocare_p ? wp_kses_post( $atmocare_p->get_image( 'woocommerce_thumbnail', array( 'alt' => '' ) ) ) : ''; ?></span>
						<span class="co-item__info">
							<span class="co-item__name"><?php echo wp_kses_post( apply_filters( 'woocommerce_order_item_name', $item->get_name(), $item, false ) ); ?></span>
							<?php do_action( 'woocommerce_order_item_meta_start', $item_id, $item, $order, false ); ?>
							<?php wc_display_item_meta( $item ); ?>
							<?php do_action( 'woocommerce_order_item_meta_end', $item_id, $item, $order, false ); ?>
							<span class="co-item__each"><?php echo esc_html( sprintf( /* translators: %d: quantity */ __( 'Quantity: %d', 'atmocare' ), $item->get_quantity() ) ); ?></span>
						</span>
						<span class="co-item__total"><?php echo wp_kses_post( $order->get_formatted_line_subtotal( $item ) ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
			<?php if ( $totals ) : ?>
				<dl class="cart-summary__rows">
					<?php foreach ( $totals as $atmocare_key => $atmocare_total ) : ?>
						<div<?php echo 'order_total' === $atmocare_key ? ' class="cart-summary__total"' : ''; ?>><dt><?php echo wp_kses_post( rtrim( $atmocare_total['label'], ':' ) ); ?></dt><dd><?php echo wp_kses_post( $atmocare_total['value'] ); ?></dd></div>
					<?php endforeach; ?>
				</dl>
			<?php endif; ?>
		</aside>
	</form>
	</div>
</section>
