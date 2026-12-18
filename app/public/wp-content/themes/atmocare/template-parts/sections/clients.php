<?php
/**
 * Client logo coverflow (Shared Sections).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$atmocare_pid   = $args['post_id'] ?? false;
$atmocare_logos = array_filter( array_map( 'atmocare_image_id', (array) atmocare_field( 'clients_logos', 'option' ) ) );
if ( ! atmocare_is_visible( 'clients_visible', $atmocare_pid ) || ! $atmocare_logos ) {
	return;
}
wp_enqueue_script( 'swiper' );
?>
<section class="section" id="clients" aria-labelledby="clients-title">
	<div class="container">
		<?php atmocare_section_heading( 'clients', 'clients-title', 'section-heading--center reveal', 'option' ); ?>
		<div class="coverflow reveal" data-coverflow role="region" aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Client logos', 'atmocare' ); ?>">
			<ul class="coverflow__track" data-coverflow-track>
				<?php foreach ( $atmocare_logos as $atmocare_logo ) : ?>
					<?php $atmocare_alt = trim( (string) get_post_meta( $atmocare_logo, '_wp_attachment_image_alt', true ) ); ?>
					<li class="coverflow__item"><?php echo wp_get_attachment_image( $atmocare_logo, 'medium', false, array( 'alt' => $atmocare_alt ?: __( 'Atmocare client logo', 'atmocare' ), 'loading' => 'lazy' ) ); ?></li>
				<?php endforeach; ?>
			</ul>
			<button class="round-btn coverflow__nav coverflow__nav--prev" type="button" aria-label="<?php esc_attr_e( 'Previous client', 'atmocare' ); ?>" data-coverflow-prev><?php echo atmocare_icon( 'i-arrow', 'icon icon--sm flip' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
			<button class="round-btn coverflow__nav coverflow__nav--next" type="button" aria-label="<?php esc_attr_e( 'Next client', 'atmocare' ); ?>" data-coverflow-next><?php echo atmocare_icon( 'i-arrow', 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
		</div>
	</div>
</section>
