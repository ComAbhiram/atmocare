<?php
/**
 * Scent Contracting: project cards.
 *
 * Args: post_id (field source).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$atmocare_pid = $args['post_id'] ?? get_queried_object_id();
$atmocare_cards = array_filter( (array) atmocare_field( 'projects_cards', $atmocare_pid ), static fn( $r ) => is_array( $r ) && atmocare_image_id( $r['image'] ?? 0 ) && '' !== trim( (string) ( $r['title'] ?? '' ) ) );
?>
<?php if ( atmocare_is_visible( 'projects_visible', $atmocare_pid ) && $atmocare_cards ) : ?>
	<section class="section projects" aria-labelledby="projects-title">
		<div class="container">
			<?php atmocare_section_heading( 'projects', 'projects-title', 'project-head reveal', $atmocare_pid ); ?>
			<ul class="project-grid">
				<?php
				foreach ( $atmocare_cards as $atmocare_card ) :
					$atmocare_to  = absint( $atmocare_card['page'] ?? 0 );
					$atmocare_url = $atmocare_to && 'publish' === get_post_status( $atmocare_to ) ? (string) get_permalink( $atmocare_to ) : '';
					$atmocare_pic = wp_get_attachment_image( atmocare_image_id( $atmocare_card['image'] ), 'large', false, array( 'alt' => '', 'loading' => 'lazy' ) );
					?>
					<li class="project-card reveal">
						<?php if ( $atmocare_url ) : ?>
							<a class="project-card__media" href="<?php echo esc_url( $atmocare_url ); ?>" tabindex="-1" aria-hidden="true"><?php echo $atmocare_pic; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
						<?php else : ?>
							<div class="project-card__media"><?php echo $atmocare_pic; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<?php endif; ?>
						<div class="project-card__foot">
							<h3 class="project-card__title"><?php echo esc_html( $atmocare_card['title'] ); ?></h3>
							<?php if ( $atmocare_url ) : ?>
								<a class="btn btn--light btn--sm" href="<?php echo esc_url( $atmocare_url ); ?>"><?php esc_html_e( 'View More', 'atmocare' ); ?><span class="visually-hidden">: <?php echo esc_html( $atmocare_card['title'] ); ?></span></a>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
<?php endif; ?>
