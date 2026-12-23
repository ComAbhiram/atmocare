<?php
/**
 * Scent Contracting project: introduction.
 *
 * Args: post_id (field source).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$atmocare_pid = $args['post_id'] ?? get_queried_object_id();
if ( ! atmocare_is_visible( 'proj_intro_visible', $atmocare_pid ) ) {
	return;
}
$atmocare_img   = atmocare_image_or_default( atmocare_field( 'proj_image', $atmocare_pid ), 'large', array( 'loading' => 'lazy' ) );
$atmocare_title = atmocare_text( 'proj_title', $atmocare_pid );
$atmocare_text  = atmocare_text( 'proj_text', $atmocare_pid );
?>
<?php if ( $atmocare_title || $atmocare_text ) : ?>
	<section class="section sd-intro" aria-labelledby="intro-title">
		<div class="container sd-intro__inner">
			<?php if ( $atmocare_img ) : ?>
				<div class="sd-intro__shot reveal"><?php echo $atmocare_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<?php endif; ?>
			<div class="sd-intro__text reveal">
				<?php if ( $atmocare_title ) : ?>
					<h2 class="section-heading__title" id="intro-title"><?php echo esc_html( $atmocare_title ); ?></h2>
				<?php endif; ?>
				<?php if ( $atmocare_text ) : ?>
					<p class="sd-intro__desc"><?php echo esc_html( $atmocare_text ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</section>
<?php endif; ?>
