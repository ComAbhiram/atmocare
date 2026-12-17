<?php
/** Native variation IDs and hook positions with approved purchase controls. @package Atmocare @version 10.5.2 */
defined( 'ABSPATH' ) || exit;
global $product;
?>
<div class="woocommerce-variation-add-to-cart variations_button woocommerce-variation-add-to-cart-disabled">
	<?php
	do_action( 'woocommerce_before_add_to_cart_button' );
	atmocare_product_quantity();
	get_template_part( 'template-parts/product/purchase-buttons' );
	do_action( 'woocommerce_after_add_to_cart_button' );
	?>
	<input type="hidden" name="product_id" value="<?php echo esc_attr( $product->get_id() ); ?>">
	<input type="hidden" name="variation_id" class="variation_id" value="0">
</div>
