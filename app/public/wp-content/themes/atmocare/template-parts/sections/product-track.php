<?php
/**
 * Horizontal product track with previous/next buttons (the HTML "shop-slider"); renders nothing without cards.
 *
 * Args: cards (string[] card HTML), label (accessible name), prev / next (button labels).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

if ( empty( $args['cards'] ) ) {
	return;
}
?>
<div class="shop-slider">
	<button class="round-btn shop-slider__btn shop-slider__btn--prev" type="button" aria-label="<?php echo esc_attr( $args['prev'] ?? __( 'Previous products', 'atmocare' ) ); ?>" data-snap-prev><?php echo atmocare_icon( 'i-arrow', 'icon icon--sm flip' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
	<button class="round-btn shop-slider__btn shop-slider__btn--next" type="button" aria-label="<?php echo esc_attr( $args['next'] ?? __( 'Next products', 'atmocare' ) ); ?>" data-snap-next><?php echo atmocare_icon( 'i-arrow', 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
	<div class="shop-track reveal" data-snap-track tabindex="0" aria-label="<?php echo esc_attr( $args['label'] ?? '' ); ?>">
		<?php echo implode( '', $args['cards'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- card templates escape their output. ?>
	</div>
</div>
