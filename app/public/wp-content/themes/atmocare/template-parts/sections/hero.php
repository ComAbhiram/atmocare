<?php
/**
 * Home hero: one or more background photos (desktop + optional mobile via <picture>), heading and two buttons.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$atmocare_pid = $args['post_id'] ?? false;
if ( ! atmocare_is_visible( 'hero_visible', $atmocare_pid ) ) {
	return;
}
$atmocare_slides = array_values( array_filter( (array) atmocare_field( 'hero_slides', $atmocare_pid ), fn( $s ) => atmocare_image_id( $s['image'] ?? 0 ) ) );
$atmocare_title  = atmocare_text( 'hero_title', $atmocare_pid );
if ( ! $atmocare_slides && '' === $atmocare_title ) {
	return;
}
$atmocare_eyebrow = atmocare_text( 'hero_eyebrow', $atmocare_pid );
$atmocare_text    = atmocare_text( 'hero_text', $atmocare_pid );
if ( count( $atmocare_slides ) > 1 ) {
	wp_enqueue_script( 'swiper' );
}
?>
<section class="hero" aria-labelledby="hero-title">
	<?php if ( $atmocare_slides ) : ?>
		<div class="hero__media">
			<?php
			foreach ( $atmocare_slides as $atmocare_i => $atmocare_slide ) :
				$atmocare_desktop = atmocare_image_id( $atmocare_slide['image'] );
				$atmocare_mobile  = atmocare_image_id( $atmocare_slide['image_mobile'] ?? 0 );
				$atmocare_focus   = preg_match( '/^\d{1,3}% \d{1,3}%$/', trim( (string) ( $atmocare_slide['focus'] ?? '' ) ) ) ? trim( $atmocare_slide['focus'] ) : '';
				$atmocare_attr    = array(
					'class'         => 'hero__banner',
					'alt'           => '',
					'data-label'    => (string) ( $atmocare_slide['label'] ?? '' ),
					'sizes'         => '100vw',
					'loading'       => 0 === $atmocare_i ? 'eager' : 'lazy',
					'fetchpriority' => 0 === $atmocare_i ? 'high' : 'auto',
					'decoding'      => 0 === $atmocare_i ? 'auto' : 'async',
				);
				if ( $atmocare_focus ) {
					$atmocare_attr['style'] = 'object-position: ' . $atmocare_focus . ';';
				}
				?>
				<picture class="hero__slide">
					<?php if ( $atmocare_mobile ) : ?>
						<source media="(max-width: 48rem)" srcset="<?php echo esc_attr( (string) wp_get_attachment_image_srcset( $atmocare_mobile, 'atmocare_hero_mobile' ) ?: wp_get_attachment_image_url( $atmocare_mobile, 'atmocare_hero_mobile' ) ); ?>" sizes="100vw">
					<?php endif; ?>
					<?php echo wp_get_attachment_image( $atmocare_desktop, 'atmocare_hero_desktop', false, $atmocare_attr ); ?>
				</picture>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<div class="container hero__inner">
		<div class="hero__content">
			<?php if ( $atmocare_eyebrow ) : ?>
				<p class="hero__eyebrow"><?php echo esc_html( $atmocare_eyebrow ); ?></p>
			<?php endif; ?>
			<h1 class="hero__title" id="hero-title"><?php echo esc_html( $atmocare_title ?: get_bloginfo( 'name' ) ); ?></h1>
			<?php if ( $atmocare_text ) : ?>
				<p class="hero__text"><?php echo esc_html( $atmocare_text ); ?></p>
			<?php endif; ?>
			<div class="btn-group">
				<?php
				atmocare_button( atmocare_field( 'hero_button_primary', $atmocare_pid ), 'btn btn--brand' );
				atmocare_button( atmocare_field( 'hero_button_secondary', $atmocare_pid ), 'btn btn--ghost-light', false );
				?>
			</div>
		</div>
	</div>
</section>
