<?php
/**
 * Approved swatches backed by native variation selects/events and validation.
 * Full native variation data is required to disable unavailable colour choices,
 * including products exceeding WooCommerce's AJAX variation threshold.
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
	<div class="variations">
		<?php foreach ( $attributes as $attribute_name => $options ) : ?>
			<?php if ( 'pa_colour' === $attribute_name ) : ?>
				<fieldset class="pd-option" data-colour-options>
					<legend class="pd-option__label"><?php esc_html_e( 'Color:', 'atmocare' ); ?> <span data-colour-name></span></legend>
					<div class="pd-swatches" hidden>
						<?php foreach ( $options as $option ) :
							$term = get_term_by( 'slug', $option, 'pa_colour' );
							if ( ! $term instanceof WP_Term ) { continue; }
							$hex = sanitize_hex_color( atmocare_text( 'swatch_hex', 'term_' . $term->term_id ) );
							?>
							<label class="pd-swatch"><input type="radio" name="atmocare_colour" value="<?php echo esc_attr( $option ); ?>" data-colour="<?php echo esc_attr( $option ); ?>" data-colour-label="<?php echo esc_attr( $term->name ); ?>"><span class="pd-swatch__dot"<?php echo $hex ? ' style="--swatch: ' . esc_attr( $hex ) . '"' : ''; ?> aria-hidden="true"></span><span class="visually-hidden"><?php echo esc_html( $term->name ); ?></span></label>
						<?php endforeach; ?>
					</div>
					<div data-colour-select>
						<label class="visually-hidden" for="pa_colour"><?php esc_html_e( 'Color', 'atmocare' ); ?></label>
						<?php wc_dropdown_variation_attribute_options( array( 'options' => $options, 'attribute' => $attribute_name, 'product' => $product ) ); ?>
					</div>
				</fieldset>
			<?php else : ?>
				<div class="pd-option"><label class="pd-option__label" for="<?php echo esc_attr( sanitize_title( $attribute_name ) ); ?>"><?php echo esc_html( wc_attribute_label( $attribute_name ) ); ?></label><?php wc_dropdown_variation_attribute_options( array( 'options' => $options, 'attribute' => $attribute_name, 'product' => $product ) ); ?></div>
			<?php endif; ?>
		<?php endforeach; ?>
		<?php // No "Clear options" link: the approved design always keeps one colour selected. ?>
	</div>
	<div class="reset_variations_alert screen-reader-text" role="alert" aria-live="polite" aria-relevant="all"></div>
	<?php if ( ! $available_variations ) : ?><p class="stock out-of-stock"><?php echo esc_html( apply_filters( 'woocommerce_out_of_stock_message', __( 'This product is currently out of stock and unavailable.', 'woocommerce' ) ) ); ?></p><?php endif; ?>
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
