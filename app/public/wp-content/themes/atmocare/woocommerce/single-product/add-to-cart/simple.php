<?php
/** Approved controls; WooCommerce retains simple-product validation. @package Atmocare @version 10.2.0 */
defined( 'ABSPATH' ) || exit;
global $product;
if ( atmocare_is_enquiry( $product ) ) {
	echo '<div class="pd-buy">' . atmocare_enquire_button( $product, 'btn btn--primary' ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper.
	return;
}
echo wp_kses_post( wc_get_stock_html( $product ) );
if ( ! $product->is_purchasable() || ! $product->is_in_stock() ) {
	return;
}
do_action( 'woocommerce_before_add_to_cart_form' );
?>
<form class="cart pd-buy" action="<?php echo esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', $product->get_permalink() ) ); ?>" method="post" enctype="multipart/form-data">
	<?php
	do_action( 'woocommerce_before_add_to_cart_button' );
	atmocare_product_quantity();
	get_template_part( 'template-parts/product/purchase-buttons' );
	do_action( 'woocommerce_after_add_to_cart_button' );
	?>
</form>
<?php do_action( 'woocommerce_after_add_to_cart_form' ); ?>
