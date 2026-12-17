<?php
/**
 * Checkout (approved design) around WooCommerce's checkout form: billing and shipping on the left, the order summary,
 * coupon, totals, payment, terms and Place Order on the right, all inside the one form checkout.js submits.
 * Overrides woocommerce/templates/checkout/form-checkout.php.
 *
 * @package Atmocare
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="co">
	<div class="container">
		<?php
		do_action( 'woocommerce_before_checkout_form', $checkout );

		if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
			echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'woocommerce' ) ) );
			echo '</div></section>';
			return;
		}
		?>
		<form name="checkout" method="post" class="checkout woocommerce-checkout co__inner" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data" aria-label="<?php echo esc_attr__( 'Checkout', 'woocommerce' ); ?>">
			<div class="co-form">
				<div class="co-form__intro">
					<?php if ( ! is_user_logged_in() ) : ?>
						<p class="section-heading__eyebrow"><?php esc_html_e( 'Guest Checkout', 'atmocare' ); ?></p>
					<?php endif; ?>
					<h2 class="co-form__title"><?php esc_html_e( 'Your Details', 'atmocare' ); ?></h2>
					<?php if ( ! is_user_logged_in() ) : ?>
						<p class="co-form__text"><?php esc_html_e( 'No account needed. We’ll send your order confirmation to your billing email.', 'atmocare' ); ?></p>
					<?php endif; ?>
				</div>
				<?php if ( $checkout->get_checkout_fields() ) : ?>
					<?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>
					<?php do_action( 'woocommerce_checkout_billing' ); ?>
					<?php do_action( 'woocommerce_checkout_shipping' ); ?>
					<?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>
				<?php endif; ?>
			</div>

			<aside class="cart-summary co-summary" aria-labelledby="summary-title">
				<div class="co-summary__head">
					<h2 class="cart-summary__title" id="summary-title"><?php esc_html_e( 'Order Summary', 'atmocare' ); ?></h2>
					<a class="cart__clear" href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'Edit Cart', 'atmocare' ); ?></a>
				</div>
				<div class="co-cols" aria-hidden="true"><span><?php esc_html_e( 'Product', 'atmocare' ); ?></span><span><?php esc_html_e( 'Price', 'atmocare' ); ?></span></div>
				<ul class="co-items">
					<?php
					foreach ( WC()->cart->get_cart() as $atmocare_key => $atmocare_item ) :
						$atmocare_p = apply_filters( 'woocommerce_cart_item_product', $atmocare_item['data'], $atmocare_item, $atmocare_key );
						if ( ! $atmocare_p || ! $atmocare_p->exists() || $atmocare_item['quantity'] <= 0 || ! apply_filters( 'woocommerce_checkout_cart_item_visible', true, $atmocare_item, $atmocare_key ) ) {
							continue;
						}
						list( $atmocare_name, $atmocare_type ) = atmocare_item_label( $atmocare_p );
						?>
						<li class="co-item">
							<span class="co-item__media"><?php echo wp_kses_post( $atmocare_p->get_image( 'woocommerce_thumbnail', array( 'alt' => '' ) ) ); ?></span>
							<span class="co-item__info">
								<span class="co-item__name"><?php echo esc_html( $atmocare_name ); ?></span>
								<?php if ( $atmocare_type ) : ?><span class="co-item__type"><?php echo esc_html( $atmocare_type ); ?></span><?php endif; ?>
								<span class="co-item__each"><span data-item-qty><?php echo esc_html( sprintf( /* translators: %d: quantity */ __( 'Quantity: %d', 'atmocare' ), $atmocare_item['quantity'] ) ); ?></span> <span><?php echo wp_kses_post( sprintf( /* translators: %s: unit price */ __( '%s each', 'atmocare' ), WC()->cart->get_product_price( $atmocare_p ) ) ); ?></span></span>
							</span>
							<span class="co-item__total"><?php echo wp_kses_post( WC()->cart->get_product_subtotal( $atmocare_p, $atmocare_item['quantity'] ) ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
				<?php if ( wc_coupons_enabled() ) : ?>
					<div class="co-coupon">
						<label class="co-coupon__label" for="co-coupon"><?php esc_html_e( 'Coupon Code', 'atmocare' ); ?> <em class="co-optional"><?php esc_html_e( '(if available)', 'atmocare' ); ?></em></label>
						<div class="co-coupon__row">
							<input class="field__input" id="co-coupon" type="text" autocomplete="off" autocapitalize="characters" spellcheck="false" placeholder="<?php esc_attr_e( 'Enter coupon code', 'atmocare' ); ?>" data-coupon-input>
							<button class="btn btn--ghost btn--sm" type="button" data-coupon-apply><?php esc_html_e( 'Apply', 'atmocare' ); ?></button>
						</div>
						<p class="co-coupon__msg" role="status" aria-live="polite" data-coupon-msg hidden></p>
					</div>
				<?php endif; ?>
				<?php do_action( 'woocommerce_checkout_before_order_review' ); ?>
				<div id="order_review" class="woocommerce-checkout-review-order">
					<?php do_action( 'woocommerce_checkout_order_review' ); ?>
				</div>
				<?php do_action( 'woocommerce_checkout_after_order_review' ); ?>
			</aside>
		</form>
		<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
	</div>
</section>
