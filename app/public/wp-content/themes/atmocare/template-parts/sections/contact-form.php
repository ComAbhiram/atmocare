<?php
/**
 * Contact page: enquiry form (handled in inc/contact-form.php).
 *
 * Args: post_id (field source).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$atmocare_pid  = $args['post_id'] ?? get_queried_object_id();
?>
<?php if ( atmocare_is_visible( 'form_visible', $atmocare_pid ) ) : ?>
	<?php $atmocare_img = atmocare_image_id( atmocare_field( 'form_image', $atmocare_pid ) ); ?>
	<section class="section cu-form" aria-labelledby="form-title">
		<div class="container cu-form__inner">
			<?php if ( $atmocare_img ) : ?>
				<figure class="cu-form__shot reveal"><?php echo wp_get_attachment_image( $atmocare_img, 'large', false, array( 'loading' => 'lazy' ) ); ?></figure>
			<?php endif; ?>
			<div class="cu-form__body reveal">
				<?php atmocare_section_heading( 'form', 'form-title', '', $atmocare_pid ); ?>
				<?php get_template_part( 'template-parts/components/enquiry-form', null, array( 'post_id' => $atmocare_pid ) ); ?>
			</div>
		</div>
	</section>
<?php endif; ?>
