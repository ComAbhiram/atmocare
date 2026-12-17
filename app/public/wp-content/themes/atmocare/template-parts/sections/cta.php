<?php
/**
 * Closing call-to-action band (fields from atmocare_f_cta()).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$atmocare_pid = $args['post_id'] ?? false;
if ( ! atmocare_is_visible( 'cta_visible', $atmocare_pid ) || '' === atmocare_text( 'cta_title', $atmocare_pid ) ) {
	return;
}
$atmocare_primary   = atmocare_link( atmocare_field( 'cta_button_primary', $atmocare_pid ) );
$atmocare_secondary = atmocare_link( atmocare_field( 'cta_button_secondary', $atmocare_pid ) );
?>
<section class="final-cta" aria-labelledby="cta-title">
	<?php echo atmocare_image( atmocare_field( 'cta_image', $atmocare_pid ), 'full', array( 'class' => 'final-cta__bg', 'alt' => '', 'loading' => 'lazy', 'sizes' => '100vw' ) ); ?>
	<div class="container final-cta__inner reveal">
		<?php atmocare_section_heading( 'cta', 'cta-title', '', $atmocare_pid ); ?>
		<?php if ( $atmocare_primary && $atmocare_secondary ) : ?>
			<div class="btn-group">
				<?php
				atmocare_button( atmocare_field( 'cta_button_primary', $atmocare_pid ), 'btn btn--brand' );
				atmocare_button( atmocare_field( 'cta_button_secondary', $atmocare_pid ), 'btn btn--ghost-light' );
				?>
			</div>
		<?php else : ?>
			<?php atmocare_button( atmocare_field( $atmocare_primary ? 'cta_button_primary' : 'cta_button_secondary', $atmocare_pid ), 'btn btn--ghost-light' ); ?>
		<?php endif; ?>
	</div>
</section>
