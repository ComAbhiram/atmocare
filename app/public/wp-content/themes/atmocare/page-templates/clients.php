<?php
/**
 * Template Name: Clients
 *
 * Logo wall, written testimonials (shared quotes) and the closing banner, from the "Clients page" fields.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

get_header();
$atmocare_pid   = get_queried_object_id();
$atmocare_logos = array_filter( (array) atmocare_field( 'wall_logos', $atmocare_pid ), static fn( $r ) => is_array( $r ) && atmocare_image_id( $r['logo'] ?? 0 ) );
?>
<main id="main">
	<?php get_template_part( 'template-parts/sections/page-hero', null, array( 'post_id' => $atmocare_pid ) ); ?>

	<?php if ( atmocare_is_visible( 'wall_visible', $atmocare_pid ) && $atmocare_logos ) : ?>
		<section class="section client-wall" aria-labelledby="clients-title">
			<div class="container">
				<?php atmocare_section_heading( 'wall', 'clients-title', 'section-heading--center reveal', $atmocare_pid ); ?>
				<ul class="client-grid reveal">
					<?php
					foreach ( $atmocare_logos as $atmocare_row ) :
						$atmocare_logo  = atmocare_image_id( $atmocare_row['logo'] );
						$atmocare_hover = atmocare_image_id( $atmocare_row['hover_logo'] ?? 0 );
						$atmocare_size  = in_array( $atmocare_row['size'] ?? '', array( 'lg', 'lg-mark', 'solid' ), true ) ? ' client-cell__logo--' . $atmocare_row['size'] : '';
						$atmocare_alt   = trim( (string) get_post_meta( $atmocare_logo, '_wp_attachment_image_alt', true ) );
						?>
						<li class="client-cell">
							<?php echo wp_get_attachment_image( $atmocare_logo, 'medium_large', false, array( 'class' => 'client-cell__logo' . $atmocare_size, 'alt' => $atmocare_alt ?: __( 'Atmocare client logo', 'atmocare' ), 'loading' => 'lazy' ) ); ?>
							<?php if ( $atmocare_hover ) : ?>
								<?php echo wp_get_attachment_image( $atmocare_hover, 'medium_large', false, array( 'class' => 'client-cell__logo client-cell__logo--hover', 'alt' => '', 'loading' => 'lazy' ) ); ?>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

	<?php get_template_part( 'template-parts/sections/testimonials', null, array( 'post_id' => $atmocare_pid, 'quotes_only' => true ) ); ?>
	<?php get_template_part( 'template-parts/sections/cta', null, array( 'post_id' => $atmocare_pid ) ); ?>
</main>
<?php
get_footer();
