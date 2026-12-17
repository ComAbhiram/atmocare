<?php
/** Native submit buttons; Buy Now changes only the successful redirect. @package Atmocare */
defined( 'ABSPATH' ) || exit;
global $product;
$variable = $product->is_type( 'variable' );
wp_nonce_field( 'atmocare_buy_' . $product->get_id(), 'atmocare_buy_nonce', false );
?>
<div class="pd-buy__actions">
	<button class="single_add_to_cart_button btn btn--ghost<?php echo $variable ? ' disabled wc-variation-selection-needed' : ''; ?>" type="submit"<?php disabled( $variable ); ?>><?php echo atmocare_icon( 'i-bag', 'icon icon--sm' ); ?><?php echo esc_html( $product->single_add_to_cart_text() ); ?></button>
	<button class="single_add_to_cart_button btn btn--primary<?php echo $variable ? ' disabled wc-variation-selection-needed' : ''; ?>" type="submit" name="buy-now" value="1"<?php disabled( $variable ); ?>><?php esc_html_e( 'Buy Now', 'atmocare' ); ?><?php echo atmocare_icon( 'i-arrow', 'icon icon--sm' ); ?></button>
</div>
<input type="hidden" name="add-to-cart" value="<?php echo esc_attr( $product->get_id() ); ?>">
