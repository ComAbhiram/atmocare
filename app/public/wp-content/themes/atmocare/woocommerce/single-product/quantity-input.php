<?php
/**
 * Scoped override of global/quantity-input.php, located only in the product summary.
 * Keeps WooCommerce quantity arguments and input hooks. @package Atmocare @version 10.1.0
 */
defined( 'ABSPATH' ) || exit;
$minimum = max( 1, (float) $min_value );
$maximum = '' !== $max_value && (float) $max_value >= 0 ? max( $minimum, (float) $max_value ) : '';
$input_classes = array_unique( array_merge( (array) $classes, array( 'qty', 'qty__input' ) ) );
?>
<div class="pd-option pd-quantity"<?php echo 'hidden' === $type ? ' hidden' : ''; ?>>
	<label class="pd-option__label" for="<?php echo esc_attr( $input_id ); ?>"><?php esc_html_e( 'Quantity', 'atmocare' ); ?></label>
	<div class="quantity qty">
		<?php do_action( 'woocommerce_before_quantity_input_field' ); ?>
		<button class="qty__btn" type="button" aria-label="<?php esc_attr_e( 'Decrease quantity', 'atmocare' ); ?>" data-qty-dec disabled><?php echo atmocare_icon( 'i-minus', 'icon icon--sm' ); ?></button>
		<input class="<?php echo esc_attr( implode( ' ', $input_classes ) ); ?>" id="<?php echo esc_attr( $input_id ); ?>" name="<?php echo esc_attr( $input_name ); ?>" type="<?php echo esc_attr( $type ); ?>" inputmode="<?php echo esc_attr( $inputmode ); ?>" min="<?php echo esc_attr( $minimum ); ?>"<?php echo '' !== $maximum ? ' max="' . esc_attr( $maximum ) . '"' : ''; ?> step="<?php echo esc_attr( $step ); ?>" value="<?php echo esc_attr( $input_value ); ?>" autocomplete="<?php echo esc_attr( $autocomplete ?? 'off' ); ?>" data-qty-input<?php echo ! empty( $readonly ) ? ' readonly' : ''; ?>>
		<button class="qty__btn" type="button" aria-label="<?php esc_attr_e( 'Increase quantity', 'atmocare' ); ?>" data-qty-inc><?php echo atmocare_icon( 'i-plus', 'icon icon--sm' ); ?></button>
		<?php do_action( 'woocommerce_after_quantity_input_field' ); ?>
	</div>
</div>
