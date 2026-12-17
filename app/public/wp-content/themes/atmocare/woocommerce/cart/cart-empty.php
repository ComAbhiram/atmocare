<?php
/**
 * Empty cart (approved design). Overrides woocommerce/templates/cart/cart-empty.php.
 *
 * @version 7.0.1
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="cart" aria-label="<?php esc_attr_e( 'Cart items', 'atmocare' ); ?>">
	<div class="container">
		<?php wc_print_notices(); ?>
		<div class="cart__empty">
			<h2 class="cart__empty-title"><?php esc_html_e( 'Your cart is empty', 'atmocare' ); ?></h2>
			<p class="cart__empty-text"><?php esc_html_e( 'Browse our diffusers, aromatic oils and home scent to find the right fragrance for your space.', 'atmocare' ); ?></p>
			<a class="btn btn--primary" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Continue Shopping', 'atmocare' ); ?><?php echo atmocare_icon( 'i-arrow', 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		</div>
	</div>
</section>
