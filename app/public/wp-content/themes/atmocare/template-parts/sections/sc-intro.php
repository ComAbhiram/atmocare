<?php
/**
 * Scent Contracting: introduction.
 *
 * Args: post_id (field source).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$atmocare_pid = $args['post_id'] ?? get_queried_object_id();
?>
<?php if ( atmocare_is_visible( 'intro_visible', $atmocare_pid ) && '' !== atmocare_text( 'intro_title', $atmocare_pid ) ) : ?>
	<?php $atmocare_img = atmocare_image_or_default( atmocare_field( 'intro_image', $atmocare_pid ), 'large', array( 'loading' => 'lazy' ) ); ?>
	<section class="section sc-intro" aria-labelledby="intro-title">
		<div class="container sc-intro__inner">
			<?php if ( $atmocare_img ) : ?>
				<div class="sc-intro__shot reveal"><?php echo $atmocare_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<?php endif; ?>
			<div class="sc-intro__text reveal">
				<?php atmocare_section_heading( 'intro', 'intro-title', '', $atmocare_pid ); ?>
			</div>
		</div>
	</section>
<?php endif; ?>
