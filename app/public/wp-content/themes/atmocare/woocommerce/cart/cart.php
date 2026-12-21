<?php
/**
 * Cart page (approved design) on WooCommerce's own cart form: quantities post to update_cart, remove links use
 * WooCommerce's nonce URLs, totals come from WC()->cart. Overrides woocommerce/templates/cart/cart.php.
 *
 * @package Atmocare
 * @version 11.3.0
 */

defined( 'ABSPATH' ) || exit;

$atmocare_cart  = WC()->cart;
// Approved summary: Subtotal at regular prices, "You Save" the sale difference, Total what is charged for the items.
$atmocare_saved = 0.0;
foreach ( $atmocare_cart->get_cart() as $atmocare_item ) {
	$atmocare_p = $atmocare_item['data'];
	if ( $atmocare_p->is_on_sale() && (float) $atmocare_p->get_regular_price() > (float) $atmocare_p->get_price() ) {
		$atmocare_saved += ( (float) $atmocare_p->get_regular_price() - (float) $atmocare_p->get_price() ) * $atmocare_item['quantity'];
	}
}
$atmocare_total = (float) $atmocare_cart->get_cart_contents_total() + ( $atmocare_cart->display_prices_including_tax() ? (float) $atmocare_cart->get_cart_contents_tax() : 0 );
$atmocare_count = $atmocare_cart->get_cart_contents_count();
do_action( 'woocommerce_before_cart' );
?>
<section class="cart" aria-label="<?php esc_attr_e( 'Cart items', 'atmocare' ); ?>" data-cart data-updating="<?php esc_attr_e( 'Updating your cart…', 'atmocare' ); ?>" data-updated="<?php esc_attr_e( 'Cart updated.', 'atmocare' ); ?>">
	<div class="container">
		<?php wc_print_notices(); ?>
		<div class="cart__inner">
			<form class="cart__main woocommerce-cart-form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post" data-cart-form>
				<?php do_action( 'woocommerce_before_cart_table' ); ?>
				<div class="cart__head">
					<h2 class="cart__title" id="cart-title"><?php esc_html_e( 'Your Items', 'atmocare' ); ?> <span class="cart__count"><?php echo esc_html( sprintf( /* translators: %d: number of items */ _n( '%d item', '%d items', $atmocare_count, 'atmocare' ), $atmocare_count ) ); ?></span></h2>
					<a class="cart__clear" href="<?php echo esc_url( wp_nonce_url( add_query_arg( 'atmocare-clear-cart', '1', wc_get_cart_url() ), 'atmocare-clear-cart' ) ); ?>"><?php esc_html_e( 'Clear Cart', 'atmocare' ); ?></a>
				</div>
				<div class="cart__cols" aria-hidden="true">
					<span><?php esc_html_e( 'Product', 'atmocare' ); ?></span><span><?php esc_html_e( 'Quantity', 'atmocare' ); ?></span><span><?php esc_html_e( 'Total', 'atmocare' ); ?></span>
				</div>
				<ul class="cart__list">
					<?php
					foreach ( $atmocare_cart->get_cart() as $atmocare_key => $atmocare_item ) :
						$atmocare_p = apply_filters( 'woocommerce_cart_item_product', $atmocare_item['data'], $atmocare_item, $atmocare_key );
						if ( ! $atmocare_p || ! $atmocare_p->exists() || $atmocare_item['quantity'] <= 0 || ! apply_filters( 'woocommerce_cart_item_visible', true, $atmocare_item, $atmocare_key ) ) {
							continue;
						}
						// Approved row: parent name, then "Subtitle · Colour" (e.g. "Diffuser · White").
						$atmocare_parent = $atmocare_p->get_parent_id() ? $atmocare_p->get_parent_id() : $atmocare_p->get_id();
						$atmocare_name   = get_the_title( $atmocare_parent );
						$atmocare_link   = $atmocare_p->is_visible() ? $atmocare_p->get_permalink( $atmocare_item ) : '';
						$atmocare_type   = implode( ' · ', array_filter( array( atmocare_text( 'product_subtitle', $atmocare_parent ), $atmocare_p->is_type( 'variation' ) ? wc_get_formatted_variation( $atmocare_p, true, false ) : '' ) ) );
						$atmocare_max   = $atmocare_p->get_max_purchase_quantity();
						$atmocare_max   = $atmocare_max > 0 ? $atmocare_max : 99;
						$atmocare_qid   = 'qty-' . $atmocare_key;
						$atmocare_sold  = $atmocare_p->is_sold_individually();
						?>
						<li class="cart-item">
							<div class="cart-item__media">
								<?php echo wp_kses_post( $atmocare_p->get_image( 'woocommerce_thumbnail', array( 'alt' => '' ) ) ); ?>
							</div>
							<div class="cart-item__info">
								<h3 class="cart-item__name"><?php echo $atmocare_link ? '<a href="' . esc_url( $atmocare_link ) . '">' . esc_html( $atmocare_name ) . '</a>' : esc_html( $atmocare_name ); ?></h3>
								<?php if ( $atmocare_type ) : ?>
									<p class="cart-item__type"><?php echo esc_html( $atmocare_type ); ?></p>
								<?php endif; ?>
								<p class="cart-item__price"><?php echo wp_kses_post( $atmocare_cart->get_product_price( $atmocare_p ) ); ?>
									<?php if ( $atmocare_p->is_on_sale() && $atmocare_p->get_regular_price() ) : ?>
										<s><?php echo wp_kses_post( wc_price( (float) $atmocare_p->get_regular_price() ) ); ?></s>
									<?php endif; ?>
								</p>
								<?php do_action( 'woocommerce_after_cart_item_name', $atmocare_item, $atmocare_key ); ?>
								<a class="cart-item__remove" href="<?php echo esc_url( wc_get_cart_remove_url( $atmocare_key ) ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: product name */ __( 'Remove %s from cart', 'atmocare' ), $atmocare_name ) ); ?>"><?php esc_html_e( 'Remove', 'atmocare' ); ?></a>
							</div>
							<div class="qty">
								<label class="visually-hidden" for="<?php echo esc_attr( $atmocare_qid ); ?>"><?php echo esc_html( sprintf( /* translators: %s: product name */ __( 'Quantity of %s', 'atmocare' ), $atmocare_name ) ); ?></label>
								<button class="qty__btn" type="button" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: product name */ __( 'Decrease quantity of %s', 'atmocare' ), $atmocare_name ) ); ?>" data-step="-1"<?php disabled( $atmocare_sold || $atmocare_item['quantity'] <= 1 ); ?>><?php echo atmocare_icon( 'i-minus', 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
								<input class="qty__input" id="<?php echo esc_attr( $atmocare_qid ); ?>" type="number" inputmode="numeric" name="cart[<?php echo esc_attr( $atmocare_key ); ?>][qty]" value="<?php echo esc_attr( (string) $atmocare_item['quantity'] ); ?>" min="1" max="<?php echo esc_attr( (string) $atmocare_max ); ?>" step="1"<?php echo $atmocare_sold ? ' readonly' : ''; ?>>
								<button class="qty__btn" type="button" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: product name */ __( 'Increase quantity of %s', 'atmocare' ), $atmocare_name ) ); ?>" data-step="1"<?php disabled( $atmocare_sold || $atmocare_item['quantity'] >= $atmocare_max ); ?>><?php echo atmocare_icon( 'i-plus', 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
							</div>
							<p class="cart-item__total"><?php echo wp_kses_post( $atmocare_cart->get_product_subtotal( $atmocare_p, $atmocare_item['quantity'] ) ); ?></p>
						</li>
					<?php endforeach; ?>
				</ul>
				<?php do_action( 'woocommerce_cart_contents' ); ?>
				<div class="cart__update">
					<button class="btn btn--ghost btn--sm" type="submit" name="update_cart" value="1" data-cart-update><?php esc_html_e( 'Update Cart', 'atmocare' ); ?></button>
					<?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
				</div>
				<?php do_action( 'woocommerce_after_cart_table' ); ?>
			</form>

			<aside class="cart-summary" aria-labelledby="summary-title">
				<h2 class="cart-summary__title" id="summary-title"><?php esc_html_e( 'Order Summary', 'atmocare' ); ?></h2>
				<dl class="cart-summary__rows">
					<div><dt><?php esc_html_e( 'Items', 'atmocare' ); ?></dt><dd><?php echo esc_html( (string) $atmocare_count ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Subtotal', 'atmocare' ); ?></dt><dd><?php echo wp_kses_post( wc_price( (float) $atmocare_cart->get_subtotal() + ( $atmocare_cart->display_prices_including_tax() ? (float) $atmocare_cart->get_subtotal_tax() : 0 ) + $atmocare_saved ) ); ?></dd></div>
					<?php if ( $atmocare_saved > 0 ) : ?>
						<div class="cart-summary__saved"><dt><?php esc_html_e( 'You Save', 'atmocare' ); ?></dt><dd>&minus; <?php echo wp_kses_post( wc_price( $atmocare_saved ) ); ?></dd></div>
					<?php endif; ?>
					<?php foreach ( $atmocare_cart->get_coupons() as $atmocare_code => $atmocare_coupon ) : ?>
						<div class="cart-summary__saved"><dt><?php echo esc_html( sprintf( /* translators: %s: coupon code */ __( 'Coupon %s', 'atmocare' ), strtoupper( $atmocare_code ) ) ); ?></dt><dd>&minus; <?php echo wp_kses_post( wc_price( $atmocare_cart->get_coupon_discount_amount( $atmocare_code, $atmocare_cart->display_cart_ex_tax ) ) ); ?></dd></div>
					<?php endforeach; ?>
					<div class="cart-summary__total"><dt><?php esc_html_e( 'Total', 'atmocare' ); ?></dt><dd><?php echo wp_kses_post( wc_price( $atmocare_total ) ); ?></dd></div>
				</dl>
				<p class="cart-summary__status" role="status" data-cart-status></p>
				<a class="btn btn--primary cart-summary__btn" href="<?php echo esc_url( wc_get_checkout_url() ); ?>"><?php esc_html_e( 'Proceed to Checkout', 'atmocare' ); ?><?php echo atmocare_icon( 'i-arrow', 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				<a class="btn btn--ghost cart-summary__btn" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Continue Shopping', 'atmocare' ); ?></a>
			</aside>
		</div>
	</div>
</section>
<?php
do_action( 'woocommerce_after_cart' );
