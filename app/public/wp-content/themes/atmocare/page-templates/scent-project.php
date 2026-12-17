<?php
/**
 * Template Name: Scent Contracting project
 *
 * One scent contracting service or project: introduction, feature tiles with photos, enquiry and call buttons.
 * Create it as a child page of Scent Contracting so the breadcrumb leads back there.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

get_header();
$atmocare_pid   = get_queried_object_id();
$atmocare_img   = atmocare_image_id( atmocare_field( 'proj_image', $atmocare_pid ) );
$atmocare_title = atmocare_text( 'proj_title', $atmocare_pid );
$atmocare_text  = atmocare_text( 'proj_text', $atmocare_pid );
$atmocare_tiles = array_filter(
	(array) atmocare_field( 'features_items', $atmocare_pid ),
	static fn( $t ) => is_array( $t ) && ( 'photo' === ( $t['kind'] ?? '' ) ? atmocare_image_id( $t['image'] ?? 0 ) : '' !== trim( (string) ( $t['title'] ?? '' ) ) )
);
$atmocare_btns  = array_filter( array( 'i-whatsapp' => atmocare_link( atmocare_field( 'proj_enquiry', $atmocare_pid ) ), 'i-phone' => atmocare_link( atmocare_field( 'proj_call', $atmocare_pid ) ) ) );
?>
<main id="main">
	<?php get_template_part( 'template-parts/sections/page-hero', null, array( 'post_id' => $atmocare_pid ) ); ?>

	<?php if ( $atmocare_title || $atmocare_text ) : ?>
		<section class="section sd-intro" aria-labelledby="intro-title">
			<div class="container sd-intro__inner">
				<?php if ( $atmocare_img ) : ?>
					<div class="sd-intro__shot reveal"><?php echo wp_get_attachment_image( $atmocare_img, 'large', false, array( 'loading' => 'lazy' ) ); ?></div>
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

	<?php if ( $atmocare_btns ) : ?>
		<section class="sd-cta" aria-label="<?php esc_attr_e( 'Contact us', 'atmocare' ); ?>">
			<div class="container">
				<div class="btn-group sd-cta__actions reveal">
					<?php foreach ( $atmocare_btns as $atmocare_icon => $atmocare_btn ) : ?>
						<a class="btn <?php echo 'i-whatsapp' === $atmocare_icon ? 'btn--primary' : 'btn--ghost'; ?>" <?php echo atmocare_link_attrs( $atmocare_btn ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo atmocare_icon( $atmocare_icon, 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $atmocare_btn['title'] ); ?></a>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>
</main>
<?php
get_footer();
