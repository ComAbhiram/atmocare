<?php
/**
 * Home "About": story text and button beside a looping video (or poster photo) with the experience badge.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$atmocare_pid = $args['post_id'] ?? false;
if ( ! atmocare_is_visible( 'about_visible', $atmocare_pid ) || '' === atmocare_text( 'about_title', $atmocare_pid ) ) {
	return;
}
$atmocare_video  = wp_get_attachment_url( (int) atmocare_field( 'about_video', $atmocare_pid ) );
$atmocare_poster = atmocare_image_id( atmocare_field( 'about_poster', $atmocare_pid ) );
$atmocare_label  = atmocare_text( 'about_media_label', $atmocare_pid );
$atmocare_num    = atmocare_text( 'about_stat_number', $atmocare_pid );
$atmocare_text   = atmocare_text( 'about_body', $atmocare_pid );
$atmocare_more   = atmocare_text( 'about_more', $atmocare_pid );
?>
<section class="section" id="about" aria-labelledby="about-title">
	<div class="container">
		<div class="about">
			<div class="about__intro reveal">
				<?php atmocare_section_heading( 'about', 'about-title', '', $atmocare_pid ); ?>
				<?php if ( $atmocare_text ) : ?>
					<p class="about__text"><?php echo esc_html( $atmocare_text ); ?></p>
				<?php endif; ?>
				<?php if ( $atmocare_more ) : ?>
					<details class="about__more">
						<summary><?php esc_html_e( 'Read more', 'atmocare' ); ?></summary>
						<p class="about__text"><?php echo esc_html( $atmocare_more ); ?></p>
					</details>
				<?php endif; ?>
				<?php atmocare_button( atmocare_field( 'about_button', $atmocare_pid ), 'btn btn--primary' ); ?>
			</div>

			<?php if ( $atmocare_video || $atmocare_poster ) : ?>
				<div class="about__media reveal">
					<div class="about__photo">
						<?php if ( $atmocare_video ) : ?>
							<video src="<?php echo esc_url( $atmocare_video ); ?>"<?php echo $atmocare_poster ? ' poster="' . esc_url( (string) wp_get_attachment_image_url( $atmocare_poster, 'large' ) ) . '"' : ''; ?> muted loop playsinline preload="<?php echo $atmocare_poster ? 'none' : 'metadata'; ?>" data-play-visible<?php echo $atmocare_label ? ' aria-label="' . esc_attr( $atmocare_label ) . '"' : ' aria-hidden="true"'; ?>></video>
						<?php else : ?>
							<?php echo wp_get_attachment_image( $atmocare_poster, 'large', false, array( 'alt' => $atmocare_label, 'loading' => 'lazy' ) ); ?>
						<?php endif; ?>
					</div>
					<?php if ( '' !== $atmocare_num ) : ?>
						<div class="about__stat">
							<svg class="about__stat-ring" viewBox="0 0 200 200" aria-hidden="true" focusable="false">
								<defs><path id="about-stat-path" d="M100,100 m-76,0 a76,76 0 1,1 152,0 a76,76 0 1,1 -152,0"/></defs>
								<?php $atmocare_ring = atmocare_text( 'about_stat_ring', $atmocare_pid ); // Long texts get smaller letters, so the whole text fits round the circle once. ?>
								<text style="font-size: <?php echo esc_attr( (string) round( max( 5.5, min( 11.5, 474 / ( max( 1, mb_strlen( $atmocare_ring ) ) * 0.68 ) ) ), 2 ) ); ?>px; letter-spacing: 0"><textPath href="#about-stat-path" textLength="474" lengthAdjust="spacing"><?php echo esc_html( $atmocare_ring ); ?></textPath></text>
							</svg>
							<span class="about__stat-core" aria-hidden="true">
								<span class="about__stat-num"><?php echo esc_html( $atmocare_num ); ?><span class="about__stat-plus"><?php echo esc_html( atmocare_text( 'about_stat_suffix', $atmocare_pid ) ); ?></span></span>
								<span class="about__stat-unit"><?php echo esc_html( atmocare_text( 'about_stat_unit', $atmocare_pid ) ); ?></span>
							</span>
							<span class="visually-hidden"><?php echo esc_html( atmocare_text( 'about_stat_label', $atmocare_pid ) ); ?></span>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
