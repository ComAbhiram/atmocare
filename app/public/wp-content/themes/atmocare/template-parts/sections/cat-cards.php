<?php
/**
 * "Our Products": heading and large photo cards linking to categories or pages.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$atmocare_pid = $args['post_id'] ?? false;
if ( ! atmocare_is_visible( 'products_visible', $atmocare_pid ) ) {
	return;
}
$atmocare_cards = array_filter( (array) atmocare_field( 'products_cards', $atmocare_pid ), fn( $c ) => atmocare_link( $c['link'] ?? null ) && ! empty( $c['title'] ) );
if ( ! $atmocare_cards ) {
	return;
}
?>
<section class="section" id="products" aria-labelledby="products-title">
	<div class="container cat-wrap">
		<?php atmocare_section_heading( 'products', 'products-title', 'section-heading--center reveal', $atmocare_pid ); ?>
		<ul class="cat-cards reveal">
			<?php
			foreach ( $atmocare_cards as $atmocare_card ) :
				$atmocare_link = atmocare_link( $atmocare_card['link'] );
				?>
				<li>
					<a class="cat-card" <?php echo atmocare_link_attrs( $atmocare_link ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
						<?php echo atmocare_image( $atmocare_card['image'] ?? 0, 'large', array( 'class' => 'cat-card__img', 'alt' => '', 'loading' => 'lazy', 'sizes' => '(max-width: 48rem) 84vw, 33vw' ) ); ?>
						<div class="cat-card__body">
							<h3 class="cat-card__title"><?php echo esc_html( $atmocare_card['title'] ); ?></h3>
							<?php if ( ! empty( $atmocare_card['text'] ) ) : ?>
								<p class="cat-card__label"><?php echo esc_html( $atmocare_card['text'] ); ?></p>
							<?php endif; ?>
							<div class="cat-card__more">
								<div class="cat-card__more-in">
									<span class="btn btn--light btn--sm cat-card__btn"><?php echo esc_html( $atmocare_link['title'] ?: __( 'Explore', 'atmocare' ) ); ?> <?php echo atmocare_icon( 'i-arrow', 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								</div>
							</div>
						</div>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
