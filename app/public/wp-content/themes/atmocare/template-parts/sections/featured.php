<?php
/**
 * Featured products: product cards with a lifestyle photo.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$atmocare_pid = $args['post_id'] ?? false;
if ( ! atmocare_is_visible( 'featured_visible', $atmocare_pid ) ) {
	return;
}
$atmocare_ids    = array();
$atmocare_images = array();
foreach ( (array) atmocare_field( 'featured_items', $atmocare_pid ) as $atmocare_row ) {
	$atmocare_id = (int) ( $atmocare_row['product'] ?? 0 );
	if ( $atmocare_id ) {
		$atmocare_ids[] = $atmocare_id;
		if ( atmocare_image_id( $atmocare_row['image'] ?? 0 ) ) {
			$atmocare_images[ $atmocare_id ] = atmocare_image_id( $atmocare_row['image'] );
		}
	}
}
$atmocare_cards = atmocare_product_cards( $atmocare_ids, $atmocare_images );
if ( ! $atmocare_cards ) {
	return;
}
?>
<section class="section section--featured" id="featured" aria-labelledby="featured-title">
	<div class="container" data-snap>
		<div class="split-heading split-heading--plain featured-head reveal">
			<?php
			atmocare_section_heading( 'featured', 'featured-title', '', $atmocare_pid );
			atmocare_button( atmocare_field( 'featured_button', $atmocare_pid ), 'btn btn--ghost' );
			?>
		</div>
		<?php get_template_part( 'template-parts/sections/product-track', null, array( 'cards' => $atmocare_cards, 'label' => __( 'Featured products, scroll horizontally', 'atmocare' ), 'prev' => __( 'Previous featured products', 'atmocare' ), 'next' => __( 'Next featured products', 'atmocare' ) ) ); ?>
	</div>
</section>
