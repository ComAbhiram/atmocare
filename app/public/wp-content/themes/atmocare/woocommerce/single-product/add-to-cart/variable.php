<?php
/**
 * Native WooCommerce variation form in the approved layout. The swatches (colour, image, button) are printed by the
 * plugin "Variation Swatches for WooCommerce", which replaces WooCommerce's dropdown; without the plugin the dropdown
 * shows. Full variation data lets both disable unavailable choices, also above WooCommerce's AJAX variation threshold.
 * @package Atmocare
 * @version 11.1.0
 */
defined( 'ABSPATH' ) || exit;
global $product;
if ( false === $available_variations ) {
	$available_variations = $product->get_available_variations();
}
do_action( 'woocommerce_before_add_to_cart_form' );
?>
<form class="variations_form cart pd-buy" action="<?php echo esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', $product->get_permalink() ) ); ?>" method="post" enctype="multipart/form-data" data-product_id="<?php echo esc_attr( $product->get_id() ); ?>" data-product_variations="<?php echo esc_attr( wp_json_encode( $available_variations ) ); ?>">
	<?php do_action( 'woocommerce_before_variations_form' ); ?>
	<?php if ( $available_variations ) : // No purchasable variation: show only the stock message, not empty choices. ?>
	<div class="variations">
		<?php foreach ( $attributes as $attribute_name => $options ) : ?>
			<div class="pd-option">
				<label class="pd-option__label" for="<?php echo esc_attr( sanitize_title( $attribute_name ) ); ?>"><?php echo esc_html( 'pa_colour' === $attribute_name ? __( 'Color', 'atmocare' ) : wc_attribute_label( $attribute_name ) ); ?>: <span data-option-name></span></label>
				<?php wc_dropdown_variation_attribute_options( array( 'options' => $options, 'attribute' => $attribute_name, 'product' => $product ) ); ?>
			</div>
		<?php endforeach; ?>
		<?php // No "Clear options" link: the approved design always keeps one colour selected. ?>
	</div>
	<?php endif; ?>
	<div class="reset_variations_alert screen-reader-text" role="alert" aria-live="polite" aria-relevant="all"></div>
	<?php if ( ! $available_variations && ! atmocare_is_enquiry( $product ) ) : ?><p class="stock out-of-stock"><?php echo esc_html( apply_filters( 'woocommerce_out_of_stock_message', __( 'This product is currently out of stock and unavailable.', 'woocommerce' ) ) ); ?></p><?php endif; ?>
	<?php do_action( 'woocommerce_after_variations_table' ); ?>
	<div class="single_variation_wrap">
		<?php
		do_action( 'woocommerce_before_single_variation' );
		do_action( 'woocommerce_single_variation' );
		do_action( 'woocommerce_after_single_variation' );
		?>
	</div>
	<?php do_action( 'woocommerce_after_variations_form' ); ?>
</form>
<?php do_action( 'woocommerce_after_add_to_cart_form' ); ?>
