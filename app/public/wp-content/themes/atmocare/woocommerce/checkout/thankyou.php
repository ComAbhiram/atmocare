<?php
/**
 * Order confirmation (approved design: order-confirmation.html; failed orders: payment-failed.html). WooCommerce
 * only passes $order here once the order key (and, for guests, the session or email check) matches.
 * Overrides woocommerce/templates/checkout/thankyou.php.
 *
 * @package Atmocare
 * @version 11.2.0
 */

defined( 'ABSPATH' ) || exit;

$atmocare_arrow = atmocare_icon( 'i-arrow', 'icon icon--sm' );
$atmocare_check = atmocare_icon( 'i-check', 'icon icon--sm' );

if ( $order && $order->has_status( 'failed' ) ) :
	do_action( 'woocommerce_before_thankyou', $order->get_id() );
	?>
	<section class="pay-status" aria-labelledby="page-title">
		<div class="container">
			<div class="pay-status__inner">
				<span class="pay-status__mark" aria-hidden="true"><?php echo atmocare_icon( 'i-alert' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<p class="pay-status__eyebrow"><?php esc_html_e( 'Payment Failed', 'atmocare' ); ?></p>
				<h1 class="pay-status__title" id="page-title"><?php esc_html_e( 'Payment Could Not Be Completed', 'atmocare' ); ?></h1>
				<p class="pay-status__text"><?php echo wp_kses_post( apply_filters( 'woocommerce_thankyou_order_failed_text', __( 'We couldn’t complete your payment. Please try again or choose another payment method.', 'atmocare' ), $order ) ); ?></p>
				<div class="pay-status__actions">
					<a class="btn btn--primary" href="<?php echo esc_url( $order->get_checkout_payment_url() ); ?>"><?php esc_html_e( 'Retry Payment', 'atmocare' ); ?><?php echo $atmocare_arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
					<a class="btn btn--ghost" href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'Return to Cart', 'atmocare' ); ?></a>
				</div>
				<?php $atmocare_contact = get_page_by_path( 'contact' ); ?>
				<?php if ( $atmocare_contact ) : ?>
					<a class="link-arrow pay-status__contact" href="<?php echo esc_url( get_permalink( $atmocare_contact ) ); ?>"><?php esc_html_e( 'Contact Us', 'atmocare' ); ?><?php echo $atmocare_arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
	return;
endif;
?>
<section class="oc-hero" aria-labelledby="page-title">
	<div class="container">
		<ol class="co-steps oc-steps" aria-label="<?php esc_attr_e( 'Checkout progress', 'atmocare' ); ?>">
			<li class="co-step is-done"><span class="co-step__dot" aria-hidden="true"><?php echo $atmocare_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><span class="co-step__label"><?php esc_html_e( 'Cart', 'atmocare' ); ?><span class="visually-hidden"> <?php esc_html_e( '(completed)', 'atmocare' ); ?></span></span></li>
			<li class="co-step is-done"><span class="co-step__dot" aria-hidden="true"><?php echo $atmocare_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><span class="co-step__label"><?php esc_html_e( 'Details & Payment', 'atmocare' ); ?><span class="visually-hidden"> <?php esc_html_e( '(completed)', 'atmocare' ); ?></span></span></li>
			<li class="co-step is-current" aria-current="step"><span class="co-step__dot" aria-hidden="true"><?php echo $atmocare_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><span class="co-step__label"><?php esc_html_e( 'Confirmation', 'atmocare' ); ?></span></li>
		</ol>
		<div class="oc-hero__inner">
			<span class="oc-hero__mark" aria-hidden="true"><?php echo atmocare_icon( 'i-check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<h1 class="oc-hero__title" id="page-title"><?php esc_html_e( 'Order confirmed', 'atmocare' ); ?></h1>
			<p class="oc-hero__text"><?php echo esc_html( sprintf( /* translators: %s: site name */ __( 'Thank you for shopping with %s. Your order has been successfully placed.', 'atmocare' ), 'ATMOCARE' ) ); ?></p>
			<?php if ( $order ) : ?>
				<p class="oc-hero__number"><?php esc_html_e( 'Order Number:', 'atmocare' ); ?> <strong>#<?php echo esc_html( $order->get_order_number() ); ?></strong></p>
				<p class="oc-hero__note"><?php esc_html_e( 'We’ve sent a confirmation email with your order details to your registered email address.', 'atmocare' ); ?></p>
			<?php endif; ?>
			<div class="oc-hero__actions">
				<?php if ( $order ) : ?>
					<button class="btn btn--primary" type="button" data-print-invoice><?php echo atmocare_icon( 'i-download', 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Download Invoice', 'atmocare' ); ?></button>
				<?php endif; ?>
				<a class="btn btn--ghost" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Continue Shopping', 'atmocare' ); ?></a>
			</div>
		</div>
	</div>
</section>
<?php
if ( ! $order ) {
	return;
}
do_action( 'woocommerce_before_thankyou', $order->get_id() );

$atmocare_logo    = atmocare_image( atmocare_field( 'header_logo', 'option' ), 'full', array( 'class' => 'oc-invoice__logo', 'alt' => get_bloginfo( 'name' ) ) );
$atmocare_totals  = $order->get_order_item_totals();
unset( $atmocare_totals['payment_method'] );
$atmocare_ship    = $order->get_formatted_shipping_address();
$atmocare_bill    = $order->get_formatted_billing_address();
$atmocare_address = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) atmocare_field( 'address', 'option' ) ) ) );
?>
<section class="oc-details" aria-labelledby="details-title">
	<div class="container">
		<div class="oc-invoice">
			<div class="oc-invoice__head">
				<?php echo $atmocare_logo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core image markup ?>
				<div>
					<h2 class="oc-invoice__title" id="details-title"><?php esc_html_e( 'Order Details', 'atmocare' ); ?></h2>
					<p class="oc-invoice__print-only"><?php echo esc_html( sprintf( /* translators: %s: order number */ __( 'Invoice for order #%s', 'atmocare' ), $order->get_order_number() ) ); ?></p>
				</div>
			</div>
			<dl class="ct-details oc-meta">
				<div class="ct-details__item"><dt><?php esc_html_e( 'Order Number', 'atmocare' ); ?></dt><dd>#<?php echo esc_html( $order->get_order_number() ); ?></dd></div>
				<div class="ct-details__item"><dt><?php esc_html_e( 'Order Date', 'atmocare' ); ?></dt><dd><?php echo esc_html( wc_format_datetime( $order->get_date_created(), 'j F Y' ) ); ?></dd></div>
				<div class="ct-details__item"><dt><?php esc_html_e( 'Payment Method', 'atmocare' ); ?></dt><dd><?php echo esc_html( $order->get_payment_method_title() ); ?></dd></div>
				<div class="ct-details__item"><dt><?php esc_html_e( 'Total', 'atmocare' ); ?></dt><dd><?php echo wp_kses_post( wc_price( $order->get_total(), array( 'currency' => $order->get_currency() ) ) ); ?></dd></div>
			</dl>
			<div class="oc-grid">
				<div class="oc-items">
					<div class="co-cols" aria-hidden="true"><span><?php esc_html_e( 'Product', 'atmocare' ); ?></span><span><?php esc_html_e( 'Price', 'atmocare' ); ?></span></div>
					<ul class="co-items">
						<?php
						foreach ( $order->get_items() as $atmocare_item ) :
							$atmocare_p = $atmocare_item->get_product();
							list( $atmocare_name, $atmocare_type ) = $atmocare_p ? atmocare_item_label( $atmocare_p ) : array( $atmocare_item->get_name(), '' );
							$atmocare_qty = $atmocare_item->get_quantity();
							?>
							<li class="co-item">
								<span class="co-item__media"><?php echo $atmocare_p ? wp_kses_post( $atmocare_p->get_image( 'woocommerce_thumbnail', array( 'alt' => '' ) ) ) : ''; ?></span>
								<span class="co-item__info">
									<span class="co-item__name"><?php echo esc_html( $atmocare_name ); ?></span>
									<?php if ( $atmocare_type ) : ?><span class="co-item__type"><?php echo esc_html( $atmocare_type ); ?></span><?php endif; ?>
									<span class="co-item__each"><span data-item-qty><?php echo esc_html( sprintf( /* translators: %d: quantity */ __( 'Quantity: %d', 'atmocare' ), $atmocare_qty ) ); ?></span> <span><?php echo wp_kses_post( sprintf( /* translators: %s: unit price */ __( '%s each', 'atmocare' ), wc_price( $order->get_item_subtotal( $atmocare_item, 'incl' === get_option( 'woocommerce_tax_display_cart' ) ), array( 'currency' => $order->get_currency() ) ) ) ); ?></span></span>
								</span>
								<span class="co-item__total"><?php echo wp_kses_post( $order->get_formatted_line_subtotal( $atmocare_item ) ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
					<dl class="cart-summary__rows oc-totals">
						<?php foreach ( $atmocare_totals as $atmocare_key => $atmocare_row ) : ?>
							<div<?php echo 'order_total' === $atmocare_key ? ' class="cart-summary__total"' : ''; ?>><dt><?php echo esc_html( rtrim( wp_strip_all_tags( $atmocare_row['label'] ), ': ' ) ); ?></dt><dd><?php echo wp_kses_post( $atmocare_row['value'] ); ?></dd></div>
						<?php endforeach; ?>
					</dl>
				</div>
				<div class="oc-customer">
					<div class="oc-block">
						<h3 class="oc-block__title"><?php esc_html_e( 'Customer', 'atmocare' ); ?></h3>
						<p><?php echo esc_html( $order->get_formatted_billing_full_name() ); ?>
							<?php if ( $order->get_billing_email() ) : ?><br><a href="mailto:<?php echo esc_attr( $order->get_billing_email() ); ?>"><?php echo esc_html( $order->get_billing_email() ); ?></a><?php endif; ?>
							<?php if ( $order->get_billing_phone() ) : ?><br><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $order->get_billing_phone() ) ); ?>"><?php echo esc_html( $order->get_billing_phone() ); ?></a><?php endif; ?>
						</p>
					</div>
					<div class="oc-block">
						<h3 class="oc-block__title"><?php esc_html_e( 'Billing Address', 'atmocare' ); ?></h3>
						<address><?php echo wp_kses_post( $atmocare_bill ? $atmocare_bill : esc_html__( 'N/A', 'woocommerce' ) ); ?></address>
					</div>
					<?php if ( $order->needs_shipping_address() ) : ?>
						<div class="oc-block">
							<h3 class="oc-block__title"><?php esc_html_e( 'Shipping Address', 'atmocare' ); ?></h3>
							<address><?php echo wp_kses_post( $atmocare_ship && $atmocare_ship !== $atmocare_bill ? $atmocare_ship . ( $order->get_shipping_phone() ? '<br>' . esc_html( $order->get_shipping_phone() ) : '' ) : esc_html__( 'Same as billing address', 'atmocare' ) ); ?></address>
						</div>
					<?php endif; ?>
				</div>
			</div>
			<?php
			// Gateway notes and tracking hooks; the order table itself is printed above.
			remove_action( 'woocommerce_thankyou', 'woocommerce_order_details_table', 10 );
			ob_start();
			do_action( 'woocommerce_thankyou_' . $order->get_payment_method(), $order->get_id() );
			do_action( 'woocommerce_thankyou', $order->get_id() );
			$atmocare_extra = trim( (string) ob_get_clean() );
			if ( $atmocare_extra ) {
				echo '<div class="oc-note">' . $atmocare_extra . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WooCommerce and gateway output
			}
			?>
			<p class="oc-invoice__print-only oc-invoice__foot"><?php echo esc_html( implode( ' · ', array_filter( array( get_bloginfo( 'name' ), $atmocare_address ) ) ) ); ?></p>
		</div>
	</div>
</section>
