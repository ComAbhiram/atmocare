<?php
/**
 * Home hero: one or more slides, each with its photo (desktop + optional mobile via <picture>), heading, text and buttons.
 *
 * The editor preview shows every slide, one under the other.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$atmocare_pid = $args['post_id'] ?? false;
if ( ! atmocare_is_visible( 'hero_visible', $atmocare_pid ) ) {
	return;
}
$atmocare_slides = array_values( array_filter( (array) atmocare_field( 'hero_slides', $atmocare_pid ), fn( $s ) => is_array( $s ) && atmocare_image_id( $s['image'] ?? 0 ) ) );
if ( ! $atmocare_slides ) {
	return;
}
if ( count( $atmocare_slides ) > 1 ) {
	wp_enqueue_script( 'swiper' );
}
$atmocare_copy = array();
foreach ( $atmocare_slides as $atmocare_i => $atmocare_slide ) {
	foreach ( array( 'eyebrow', 'title', 'text' ) as $atmocare_key ) {
		$atmocare_copy[ $atmocare_i ][ $atmocare_key ] = trim( (string) ( $atmocare_slide[ $atmocare_key ] ?? '' ) );
	}
	$atmocare_copy[ $atmocare_i ]['title']   = $atmocare_copy[ $atmocare_i ]['title'] ?: get_bloginfo( 'name' );
	$atmocare_copy[ $atmocare_i ]['buttons'] = array( $atmocare_slide['button_primary'] ?? '', $atmocare_slide['button_secondary'] ?? '' );
}
$atmocare_preview = ! empty( $args['preview'] );
if ( ! $atmocare_preview && 1 === count( array_unique( $atmocare_copy, SORT_REGULAR ) ) ) {
	$atmocare_copy = array_slice( $atmocare_copy, 0, 1 ); // Same words on every slide: they stay still while the photos change.
}

foreach ( $atmocare_preview ? array_keys( $atmocare_slides ) : array( null ) as $atmocare_only ) :
	$atmocare_photos = null === $atmocare_only ? $atmocare_slides : array( $atmocare_slides[ $atmocare_only ] );
	$atmocare_texts  = null === $atmocare_only ? $atmocare_copy : array( $atmocare_copy[ $atmocare_only ] );
	?>
<section class="hero" aria-labelledby="hero-title">
	<?php if ( $atmocare_preview ) : ?>
		<p class="atmocare-preview__slide"><?php echo esc_html( sprintf( /* translators: 1: slide number, 2: number of slides */ __( 'Slide %1$d of %2$d', 'atmocare' ), $atmocare_only + 1, count( $atmocare_slides ) ) ); ?></p>
	<?php endif; ?>
	<div class="hero__media">
		<?php
		foreach ( $atmocare_photos as $atmocare_i => $atmocare_slide ) :
			$atmocare_desktop = atmocare_image_id( $atmocare_slide['image'] );
			$atmocare_mobile  = atmocare_image_id( $atmocare_slide['image_mobile'] ?? 0 );
			$atmocare_focus   = preg_match( '/^\d{1,3}% \d{1,3}%$/', trim( (string) ( $atmocare_slide['focus'] ?? '' ) ) ) ? trim( $atmocare_slide['focus'] ) : '';
			$atmocare_attr    = array(
				'class'         => 'hero__banner',
				'alt'           => '',
				'data-label'    => trim( (string) ( $atmocare_slide['label'] ?? '' ) ) ?: (string) ( $atmocare_slide['title'] ?? '' ),
				'sizes'         => '100vw',
				'loading'       => 0 === $atmocare_i ? 'eager' : 'lazy',
				'fetchpriority' => 0 === $atmocare_i ? 'high' : 'auto',
				'decoding'      => 0 === $atmocare_i ? 'auto' : 'async',
			);
			if ( $atmocare_focus ) {
				$atmocare_attr['style'] = 'object-position: ' . $atmocare_focus . ';';
			}
			?>
			<picture class="hero__slide">
				<?php if ( $atmocare_mobile ) : ?>
					<source media="(max-width: 48rem)" srcset="<?php echo esc_attr( (string) wp_get_attachment_image_srcset( $atmocare_mobile, 'atmocare_hero_mobile' ) ?: wp_get_attachment_image_url( $atmocare_mobile, 'atmocare_hero_mobile' ) ); ?>" sizes="100vw">
				<?php endif; ?>
				<?php echo wp_get_attachment_image( $atmocare_desktop, 'atmocare_hero_desktop', false, $atmocare_attr ); ?>
			</picture>
		<?php endforeach; ?>
	</div>

	<div class="container hero__inner">
		<?php echo count( $atmocare_texts ) > 1 ? '<div class="hero__contents">' : ''; ?>
		<?php foreach ( $atmocare_texts as $atmocare_i => $atmocare_text ) : ?>
			<?php $atmocare_first = 0 === $atmocare_i; ?>
			<div class="hero__content<?php echo $atmocare_first ? ' is-active' : ''; ?>"<?php echo $atmocare_first ? '' : ' inert'; ?>>
				<?php if ( $atmocare_text['eyebrow'] ) : ?>
					<p class="hero__eyebrow"><?php echo esc_html( $atmocare_text['eyebrow'] ); ?></p>
				<?php endif; ?>
				<?php if ( $atmocare_first ) : ?>
					<h1 class="hero__title" id="hero-title"><?php echo esc_html( $atmocare_text['title'] ); ?></h1>
				<?php else : ?>
					<h2 class="hero__title"><?php echo esc_html( $atmocare_text['title'] ); ?></h2>
				<?php endif; ?>
				<?php if ( $atmocare_text['text'] ) : ?>
					<p class="hero__text"><?php echo esc_html( $atmocare_text['text'] ); ?></p>
				<?php endif; ?>
				<div class="btn-group">
					<?php
					atmocare_button( $atmocare_text['buttons'][0], 'btn btn--brand' );
					atmocare_button( $atmocare_text['buttons'][1], 'btn btn--ghost-light', false );
					?>
				</div>
			</div>
		<?php endforeach; ?>
		<?php echo count( $atmocare_texts ) > 1 ? '</div>' : ''; ?>
	</div>
</section>
	<?php
endforeach;
