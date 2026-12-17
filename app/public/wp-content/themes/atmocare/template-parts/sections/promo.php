<?php
/**
 * Offer banner: full-width photo with heading, text and buttons.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$atmocare_pid   = $args['post_id'] ?? false;
$atmocare_title = atmocare_text( 'promo_title', $atmocare_pid );
if ( ! atmocare_is_visible( 'promo_visible', $atmocare_pid ) || '' === $atmocare_title ) {
	return;
}
$atmocare_text = atmocare_text( 'promo_text', $atmocare_pid );
?>
<section class="section section--flush-top promo-wrap" aria-labelledby="promo-title">
	<div class="container">
		<div class="promo reveal">
			<?php echo atmocare_image( atmocare_field( 'promo_image', $atmocare_pid ), 'full', array( 'class' => 'promo__img', 'loading' => 'lazy', 'sizes' => '(max-width: 90rem) 100vw, 90rem' ) ); ?>
			<div class="promo__content">
				<h2 class="section-heading__title promo__title" id="promo-title"><?php echo esc_html( $atmocare_title ); ?></h2>
				<?php if ( $atmocare_text ) : ?>
					<p class="promo__text"><?php echo esc_html( $atmocare_text ); ?></p>
				<?php endif; ?>
				<div class="btn-group">
					<?php
					atmocare_button( atmocare_field( 'promo_button_primary', $atmocare_pid ), 'btn btn--brand' );
					atmocare_button( atmocare_field( 'promo_button_secondary', $atmocare_pid ), 'btn btn--ghost-light' );
					?>
				</div>
			</div>
		</div>
	</div>
</section>
