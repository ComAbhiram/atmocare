<?php
/**
 * About page: Aroma Solutions text and photo.
 *
 * Args: post_id (field source).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$atmocare_pid = $args['post_id'] ?? get_queried_object_id();
?>
<?php if ( atmocare_is_visible( 'aroma_visible', $atmocare_pid ) && '' !== atmocare_text( 'aroma_title', $atmocare_pid ) ) : ?>
	<?php $atmocare_aroma = atmocare_image_id( atmocare_field( 'aroma_image', $atmocare_pid ) ); ?>
	<section class="section aroma" id="aroma-solutions" aria-labelledby="aroma-title">
		<div class="container">
			<div class="aroma__grid">
				<div class="aroma__body reveal">
					<?php atmocare_section_heading( 'aroma', 'aroma-title', '', $atmocare_pid ); ?>
					<div class="aroma__text"><?php echo wp_kses_post( (string) atmocare_field( 'aroma_body', $atmocare_pid ) ); ?></div>
				</div>
				<?php if ( $atmocare_aroma ) : ?>
					<figure class="aroma__media reveal"><?php echo wp_get_attachment_image( $atmocare_aroma, 'large', false, array( 'loading' => 'lazy' ) ); ?></figure>
				<?php endif; ?>
			</div>
		</div>
	</section>
<?php endif; ?>
