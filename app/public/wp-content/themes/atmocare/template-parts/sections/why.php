<?php
/**
 * "Why Choose": split heading and a full-bleed row of photo panels.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$atmocare_pid   = $args['post_id'] ?? false;
$atmocare_items = array_filter( (array) atmocare_field( 'why_items', $atmocare_pid ), fn( $i ) => ! empty( $i['title'] ) );
if ( ! atmocare_is_visible( 'why_visible', $atmocare_pid ) || ! $atmocare_items ) {
	return;
}
$atmocare_text = atmocare_text( 'why_text', $atmocare_pid );
?>
<section class="section" id="why" aria-labelledby="why-title">
	<div class="container">
		<div class="split-heading split-heading--plain why-head reveal">
			<?php
			// The intro text sits beside the heading here, not under it.
			$atmocare_eyebrow = atmocare_text( 'why_eyebrow', $atmocare_pid );
			?>
			<div class="section-heading">
				<?php if ( $atmocare_eyebrow ) : ?>
					<span class="section-heading__eyebrow"><?php echo esc_html( $atmocare_eyebrow ); ?></span>
				<?php endif; ?>
				<h2 class="section-heading__title" id="why-title"><?php echo esc_html( atmocare_text( 'why_title', $atmocare_pid ) ); ?></h2>
			</div>
			<?php if ( $atmocare_text ) : ?>
				<p class="split-heading__text"><?php echo esc_html( $atmocare_text ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<ul class="why-panels reveal">
		<?php
		$atmocare_icons = array( 'why-fragrance', 'why-expertise', 'why-spaces', 'why-selection', 'why-support' );
		foreach ( $atmocare_items as $atmocare_item ) :
			$atmocare_icon = in_array( $atmocare_item['icon'] ?? '', $atmocare_icons, true ) ? $atmocare_item['icon'] : '';
			?>
			<li class="why-panel">
				<?php echo atmocare_image( $atmocare_item['image'] ?? 0, 'large', array( 'class' => 'why-panel__img', 'alt' => '', 'loading' => 'lazy', 'sizes' => '(max-width: 48rem) 100vw, 40vw' ) ); ?>
				<?php if ( $atmocare_icon ) : ?>
					<span class="why-panel__icon" aria-hidden="true"><img src="<?php echo esc_url( get_theme_file_uri( "assets/img/icons/{$atmocare_icon}.svg" ) ); ?>" alt="" width="24" height="24"></span>
				<?php endif; ?>
				<div class="why-panel__foot">
					<h3 class="why-panel__title"><?php echo esc_html( $atmocare_item['title'] ); ?></h3>
					<?php if ( ! empty( $atmocare_item['text'] ) ) : ?>
						<p class="why-panel__text"><?php echo esc_html( $atmocare_item['text'] ); ?></p>
					<?php endif; ?>
				</div>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
