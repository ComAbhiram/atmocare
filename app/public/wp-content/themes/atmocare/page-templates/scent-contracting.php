<?php
/**
 * Template Name: Scent Contracting
 *
 * Introduction, project cards linking to the project pages, closing banner.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

get_header();
$atmocare_pid   = get_queried_object_id();
$atmocare_cards = array_filter( (array) atmocare_field( 'projects_cards', $atmocare_pid ), static fn( $r ) => is_array( $r ) && atmocare_image_id( $r['image'] ?? 0 ) && '' !== trim( (string) ( $r['title'] ?? '' ) ) );
?>
<main id="main">
	<?php get_template_part( 'template-parts/sections/page-hero', null, array( 'post_id' => $atmocare_pid ) ); ?>

	<?php if ( atmocare_is_visible( 'intro_visible', $atmocare_pid ) && '' !== atmocare_text( 'intro_title', $atmocare_pid ) ) : ?>
		<?php $atmocare_img = atmocare_image_id( atmocare_field( 'intro_image', $atmocare_pid ) ); ?>
		<section class="section sc-intro" aria-labelledby="intro-title">
			<div class="container sc-intro__inner">
				<?php if ( $atmocare_img ) : ?>
					<div class="sc-intro__shot reveal"><?php echo wp_get_attachment_image( $atmocare_img, 'large', false, array( 'loading' => 'lazy' ) ); ?></div>
				<?php endif; ?>
				<div class="sc-intro__text reveal">
					<?php atmocare_section_heading( 'intro', 'intro-title', '', $atmocare_pid ); ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( atmocare_is_visible( 'projects_visible', $atmocare_pid ) && $atmocare_cards ) : ?>
		<section class="section projects" aria-labelledby="projects-title">
			<div class="container">
				<?php atmocare_section_heading( 'projects', 'projects-title', 'project-head reveal', $atmocare_pid ); ?>
				<ul class="project-grid">
					<?php
					foreach ( $atmocare_cards as $atmocare_card ) :
						$atmocare_url = (string) ( $atmocare_card['page'] ?? '' );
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

	<?php get_template_part( 'template-parts/sections/cta', null, array( 'post_id' => $atmocare_pid ) ); ?>
</main>
<?php
get_footer();
