<?php
/**
 * Testimonial reel (Shared Sections): photo, video and quote tiles, auto-scrolling, with a video dialog.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$atmocare_pid    = $args['post_id'] ?? false;
$atmocare_quotes = ! empty( $args['quotes_only'] ); // Clients page: written quotes only, with the page's own heading ("testi_*").
if ( ! atmocare_is_visible( 'testimonials_visible', $atmocare_pid ) ) {
	return;
}
$atmocare_tiles = array_filter(
	(array) atmocare_field( 'testimonials_tiles', 'option' ),
	function ( $t ) use ( $atmocare_quotes ) {
		$type = $t['type'] ?? 'quote';
		if ( $atmocare_quotes && 'quote' !== $type ) {
			return false;
		}
		return 'quote' === $type ? ! empty( $t['quote'] ) : ( atmocare_image_id( $t['image'] ?? 0 ) || ( 'video' === $type && ! empty( $t['video'] ) ) );
	}
);
if ( ! $atmocare_tiles ) {
	return;
}

/**
 * Name/role line shared by video and quote tiles.
 */
$atmocare_by = function ( array $t, bool $quote ): string {
	if ( empty( $t['name'] ) ) {
		return '';
	}
	$avatar = atmocare_image_id( $t['avatar'] ?? 0 );
	$img    = $avatar ? wp_get_attachment_image( $avatar, 'thumbnail', false, array( 'alt' => '', 'loading' => 'lazy', 'class' => $quote ? 'testi-quote__avatar' : '' ) ) : ( $quote ? '<span class="testi-quote__avatar testi-quote__avatar--none" aria-hidden="true">' . atmocare_icon( 'i-user' ) . '</span>' : atmocare_icon( 'i-user' ) );
	$who    = '<span><strong>' . esc_html( $t['name'] ) . '</strong>' . ( ! empty( $t['role'] ) ? '<span>' . esc_html( $t['role'] ) . '</span>' : '' ) . '</span>';
	return $quote
		? '<figcaption class="testi-quote__by">' . $img . $who . '</figcaption>'
		: '<div class="testi-tile__by">' . '<span class="testi-tile__avatar">' . $img . '</span>' . $who . '</div>';
};
$atmocare_photo_n = 0;
?>
<section class="section" id="<?php echo $atmocare_quotes ? 'client-testimonials' : 'testimonials'; ?>" aria-labelledby="testimonials-title">
	<div class="container">
		<?php if ( $atmocare_quotes ) : ?>
			<?php atmocare_section_heading( 'testi', 'testimonials-title', 'section-heading--center reveal', $atmocare_pid ); ?>
		<?php else : ?>
		<div class="testi-head reveal">
			<?php
			$atmocare_eyebrow = atmocare_text( 'testimonials_eyebrow', 'option' );
			$atmocare_text    = atmocare_text( 'testimonials_text', 'option' );
			?>
			<div class="section-heading">
				<?php if ( $atmocare_eyebrow ) : ?>
					<span class="section-heading__eyebrow"><?php echo esc_html( $atmocare_eyebrow ); ?></span>
				<?php endif; ?>
				<h2 class="section-heading__title" id="testimonials-title"><?php echo esc_html( atmocare_text( 'testimonials_title', 'option' ) ); ?></h2>
			</div>
			<?php if ( $atmocare_text ) : ?>
				<p class="testi-head__text"><?php echo esc_html( $atmocare_text ); ?></p>
			<?php endif; ?>
		</div>
		<?php endif; ?>
	</div>

	<div class="testi-reel reveal" data-testi>
		<button class="round-btn testi-reel__btn testi-reel__btn--prev" type="button" aria-label="<?php esc_attr_e( 'Previous', 'atmocare' ); ?>" data-testi-prev><?php echo atmocare_icon( 'i-arrow', 'icon icon--sm flip' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
		<button class="round-btn testi-reel__btn testi-reel__btn--next" type="button" aria-label="<?php esc_attr_e( 'Next', 'atmocare' ); ?>" data-testi-next><?php echo atmocare_icon( 'i-arrow', 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>

		<div class="testi-reel__track" data-testi-track role="region" tabindex="0" aria-label="<?php esc_attr_e( 'Testimonials, scrolling automatically. Hover or focus to pause.', 'atmocare' ); ?>">
			<?php
			foreach ( $atmocare_tiles as $atmocare_t ) :
				$atmocare_type  = $atmocare_t['type'] ?? 'quote';
				$atmocare_focus = preg_match( '/^\d{1,3}% \d{1,3}%$/', trim( (string) ( $atmocare_t['focus'] ?? '' ) ) ) ? 'object-position: ' . trim( $atmocare_t['focus'] ) : '';
				$atmocare_img   = atmocare_image_id( $atmocare_t['image'] ?? 0 ) ? wp_get_attachment_image( atmocare_image_id( $atmocare_t['image'] ), 'large', false, array_filter( array( 'alt' => '', 'loading' => 'lazy', 'style' => $atmocare_focus ) ) ) : '';

				if ( 'quote' === $atmocare_type ) :
					?>
					<figure class="testi-quote">
						<?php echo atmocare_icon( 'i-quote', 'testi-quote__mark' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<blockquote class="testi-quote__text"><?php echo esc_html( $atmocare_t['quote'] ); ?></blockquote>
						<?php echo $atmocare_by( $atmocare_t, true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the closure. ?>
					</figure>
				<?php elseif ( 'video' === $atmocare_type ) : ?>
					<?php
					$atmocare_video  = wp_get_attachment_url( (int) ( $atmocare_t['video'] ?? 0 ) );
					$atmocare_poster = (string) wp_get_attachment_image_url( atmocare_image_id( $atmocare_t['image'] ?? 0 ), 'large' );
					?>
					<div class="testi-tile testi-tile--tall testi-tile--video">
						<?php if ( $atmocare_video ) : ?>
							<video src="<?php echo esc_url( $atmocare_video ); ?>" muted loop playsinline <?php echo $atmocare_poster ? 'preload="none" poster="' . esc_url( $atmocare_poster ) . '"' : 'preload="metadata"'; ?> aria-hidden="true"></video>
							<button class="testi-tile__play" type="button" aria-label="<?php esc_attr_e( 'Play video', 'atmocare' ); ?>" data-testi-video="<?php echo esc_url( $atmocare_video ); ?>"><svg aria-hidden="true"><use href="#i-play"/></svg></button>
						<?php else : ?>
							<?php echo $atmocare_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php endif; ?>
						<?php echo $atmocare_by( $atmocare_t, false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
				<?php else : ?>
					<div class="testi-tile testi-tile--short <?php echo 0 === $atmocare_photo_n++ % 2 ? 'testi-tile--low' : 'testi-tile--high'; ?>">
						<?php echo $atmocare_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
					<?php
				endif;
			endforeach;
			?>
		</div>
	</div>
	<dialog class="testi-player" data-testi-player aria-label="<?php esc_attr_e( 'Video', 'atmocare' ); ?>">
		<video controls playsinline></video>
		<button class="round-btn testi-player__close" type="button" aria-label="<?php esc_attr_e( 'Close video', 'atmocare' ); ?>" data-testi-close><?php echo atmocare_icon( 'i-close', 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
	</dialog>
</section>
