<?php
/**
 * Scent Contracting project: feature tiles and photos.
 *
 * Args: post_id (field source).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$atmocare_pid = $args['post_id'] ?? get_queried_object_id();
if ( ! atmocare_is_visible( 'proj_features_visible', $atmocare_pid ) ) {
	return;
}
$atmocare_tiles = array_filter(
	(array) atmocare_field( 'features_items', $atmocare_pid ),
	static fn( $t ) => is_array( $t ) && ( 'photo' === ( $t['kind'] ?? '' ) ? atmocare_image_id( $t['image'] ?? 0 ) : '' !== trim( (string) ( $t['title'] ?? '' ) ) )
);
?>
<?php if ( $atmocare_tiles ) : ?>
	<section class="section sd-features" aria-labelledby="features-title">
		<div class="container">
			<h2 class="sd-features__title reveal" id="features-title"><?php echo esc_html( atmocare_text( 'features_title', $atmocare_pid ) ); ?></h2>
			<ul class="sd-bento reveal">
				<?php foreach ( $atmocare_tiles as $atmocare_t ) : ?>
					<?php if ( 'photo' === $atmocare_t['kind'] ) : ?>
						<li class="sd-photo" aria-hidden="true"><?php echo wp_get_attachment_image( atmocare_image_id( $atmocare_t['image'] ), 'medium_large', false, array( 'alt' => '', 'loading' => 'lazy' ) ); ?></li>
					<?php else : ?>
						<li class="sd-card<?php echo 'wide' === $atmocare_t['kind'] ? ' sd-card--wide' : ''; ?>">
							<span class="sd-card__icon" aria-hidden="true"><?php echo atmocare_icon( (string) ( $atmocare_t['icon'] ?? 'i-sf-profile' ), 'icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<h3 class="sd-card__title"><?php echo esc_html( $atmocare_t['title'] ); ?></h3>
							<?php if ( ! empty( $atmocare_t['text'] ) ) : ?>
								<p class="sd-card__text"><?php echo esc_html( $atmocare_t['text'] ); ?></p>
							<?php endif; ?>
						</li>
					<?php endif; ?>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
<?php endif; ?>
