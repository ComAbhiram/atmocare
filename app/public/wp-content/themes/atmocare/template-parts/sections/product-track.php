<?php
/**
 * Horizontal product track with previous/next buttons (the HTML "shop-slider"), run by Swiper (assets/js/rails.js)
 * with the approved look; without JavaScript it stays a native scroll-snap track. Renders nothing without cards.
 *
 * Args: cards (string[] card HTML), label (accessible name), prev / next (button labels).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

if ( empty( $args['cards'] ) ) {
	return;
}
atmocare_enqueue_rails();
?>
<div class="shop-slider" data-shop-slider>
	<button class="round-btn shop-slider__btn shop-slider__btn--prev" type="button" aria-label="<?php echo esc_attr( $args['prev'] ?? __( 'Previous products', 'atmocare' ) ); ?>" data-prev><?php echo atmocare_icon( 'i-arrow', 'icon icon--sm flip' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
	<button class="round-btn shop-slider__btn shop-slider__btn--next" type="button" aria-label="<?php echo esc_attr( $args['next'] ?? __( 'Next products', 'atmocare' ) ); ?>" data-next><?php echo atmocare_icon( 'i-arrow', 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
	<div class="shop-track swiper reveal" role="region" aria-label="<?php echo esc_attr( $args['label'] ?? '' ); ?>">
		<div class="swiper-wrapper" role="list">
			<?php foreach ( $args['cards'] as $atmocare_card ) : ?>
				<div class="swiper-slide" role="listitem"><?php echo $atmocare_card; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- card templates escape their output. ?></div>
			<?php endforeach; ?>
		</div>
	</div>
</div>
