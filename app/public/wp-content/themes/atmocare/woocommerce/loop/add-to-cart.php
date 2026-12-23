<?php
/**
 * Loop add to cart (WooCommerce core template, one change): the screen-reader description id gets a per-request
 * counter, so a product shown in two tracks on one page does not repeat an id (HTML validator: duplicate ID).
 *
 * @package Atmocare
 * @version 9.2.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( atmocare_is_enquiry( $product ) ) {
	echo atmocare_enquire_button( $product, trim( 'shop-card__cart ' . ( str_contains( $args['class'] ?? '', 'shop-card__cart' ) ? '' : 'button' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper.
	return;
}

$GLOBALS['atmocare_loop_n'] = ( $GLOBALS['atmocare_loop_n'] ?? 0 ) + 1; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
$atmocare_desc_id = 'woocommerce_loop_add_to_cart_link_describedby_' . $product->get_id() . '_' . $GLOBALS['atmocare_loop_n'];
$aria_describedby   = isset( $args['aria-describedby_text'] ) ? 'aria-describedby="' . esc_attr( $atmocare_desc_id ) . '"' : '';

echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core filter, link markup.
	'woocommerce_loop_add_to_cart_link',
	sprintf(
		'<a href="%s" %s data-quantity="%s" class="%s" %s>%s</a>',
		esc_url( $product->add_to_cart_url() ),
		$aria_describedby,
		esc_attr( isset( $args['quantity'] ) ? $args['quantity'] : 1 ),
		esc_attr( isset( $args['class'] ) ? $args['class'] : 'button' ),
		isset( $args['attributes'] ) ? wc_implode_html_attributes( $args['attributes'] ) : '',
		esc_html( $product->add_to_cart_text() )
	),
	$product,
	$args
);
?>
<?php if ( isset( $args['aria-describedby_text'] ) ) : ?>
	<span id="<?php echo esc_attr( $atmocare_desc_id ); ?>" class="screen-reader-text">
		<?php echo esc_html( $args['aria-describedby_text'] ); ?>
	</span>
<?php endif; ?>
