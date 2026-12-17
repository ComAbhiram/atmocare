<?php
/**
 * Card rail: static grid while the cards fit, Swiper carousel only when they exceed the measured capacity.
 *
 * Args:
 *   slides  (string[]) Pre-rendered card HTML, one per slide (already escaped by the card template).
 *   class   (string)   Extra classes on .card-rail (section-specific styling).
 *   label   (string)   Accessible name for the rail region.
 *   options (array)    Optional Swiper options merged per rail (data-rail-options).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$atmocare_slides = array_values( array_filter( (array) ( $args['slides'] ?? array() ) ) );
if ( ! $atmocare_slides ) {
	return;
}
if ( count( $atmocare_slides ) > 1 ) {
	atmocare_enqueue_rails();
}
?>
<div class="card-rail <?php echo esc_attr( $args['class'] ?? '' ); ?>" data-carousel="static"<?php echo ! empty( $args['options'] ) ? ' data-rail-options="' . esc_attr( wp_json_encode( $args['options'] ) ) . '"' : ''; ?>>
	<div class="swiper"<?php echo ! empty( $args['label'] ) ? ' role="region" aria-label="' . esc_attr( $args['label'] ) . '"' : ''; ?>>
		<ul class="swiper-wrapper">
			<?php foreach ( $atmocare_slides as $atmocare_slide ) : ?>
				<li class="swiper-slide"><?php echo $atmocare_slide; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- card templates escape their output. ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php if ( count( $atmocare_slides ) > 1 ) : ?>
		<div class="card-rail__controls" hidden>
			<button class="icon-btn card-rail__prev" type="button" data-prev aria-label="<?php esc_attr_e( 'Previous', 'atmocare' ); ?>"><?php echo atmocare_icon( 'i-arrow', 'icon icon--flip' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
			<button class="icon-btn card-rail__next" type="button" data-next aria-label="<?php esc_attr_e( 'Next', 'atmocare' ); ?>"><?php echo atmocare_icon( 'i-arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
		</div>
	<?php endif; ?>
</div>
