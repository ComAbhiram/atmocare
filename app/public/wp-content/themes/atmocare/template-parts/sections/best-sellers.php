<?php
/**
 * Best sellers: chosen products, or products with the Bestseller badge.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$atmocare_pid = $args['post_id'] ?? false;
if ( ! atmocare_is_visible( 'best_visible', $atmocare_pid ) ) {
	return;
}
$atmocare_ids = array_map( 'intval', (array) atmocare_field( 'best_products', $atmocare_pid ) );
if ( ! $atmocare_ids && function_exists( 'wc_get_products' ) ) {
	$atmocare_ids = wc_get_products(
		array(
			'status'     => 'publish',
			'visibility' => 'catalog',
			'limit'      => 12,
			'return'     => 'ids',
			'meta_key'   => 'product_badge', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value' => 'bestseller', // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
}
$atmocare_cards = atmocare_product_cards( array_filter( $atmocare_ids ) );
if ( ! $atmocare_cards ) {
	return;
}
?>
<section class="section section--flush-top" id="best-sellers" aria-labelledby="best-title">
	<div class="container">
		<div data-snap>
			<?php
			atmocare_section_heading( 'best', 'best-title', 'section-heading--center section-heading--wide reveal', $atmocare_pid );
			get_template_part( 'template-parts/sections/product-track', null, array( 'cards' => $atmocare_cards, 'label' => __( 'Best sellers, scroll horizontally', 'atmocare' ) ) );
			?>
		</div>
	</div>
</section>
