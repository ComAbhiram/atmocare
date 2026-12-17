<?php
/**
 * Approved two-column product layout. Default hooks retain extension insertion points.
 * @package Atmocare
 * @version 3.6.0
 */
defined( 'ABSPATH' ) || exit;
global $product;
if ( ! $product instanceof WC_Product || ! atmocare_is_visible( 'page_visible' ) ) {
	return;
}
do_action( 'woocommerce_before_single_product' );
if ( post_password_required() ) {
	echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core form.
	return;
}
?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class( '', $product ); ?>>
	<?php if ( atmocare_is_visible( 'product_visible' ) ) : ?>
	<section class="pd" aria-labelledby="page-title">
		<div class="container">
			<?php get_template_part( 'template-parts/product/breadcrumb' ); ?>
			<div class="pd__inner" data-product-info>
				<?php do_action( 'woocommerce_before_single_product_summary' ); ?>
				<div class="summary entry-summary pd-info"><?php do_action( 'woocommerce_single_product_summary' ); ?></div>
			</div>
		</div>
	</section>
	<?php endif; ?>
	<?php do_action( 'woocommerce_after_single_product_summary' ); ?>
</div>
<?php do_action( 'woocommerce_after_single_product' ); ?>
