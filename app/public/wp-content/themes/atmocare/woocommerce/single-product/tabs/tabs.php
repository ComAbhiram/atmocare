<?php
/** Conditional approved tab bar; native tab filters/callbacks remain available. @package Atmocare @version 9.8.0 */
defined( 'ABSPATH' ) || exit;
$product_tabs = apply_filters( 'woocommerce_product_tabs', array() );
if ( ! $product_tabs ) {
	return;
}
?>
<section class="section pd-specs" aria-label="<?php esc_attr_e( 'Product details', 'atmocare' ); ?>">
	<div class="container pd-specs__inner">
		<div class="section-heading">
			<div class="pd-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Product details', 'atmocare' ); ?>" data-tabs>
				<?php $index = 0; foreach ( $product_tabs as $key => $tab ) : ?>
					<button class="pd-tabs__tab" type="button" role="tab" id="<?php echo esc_attr( $key ); ?>-tab" aria-controls="<?php echo esc_attr( $key ); ?>-panel" aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>" tabindex="<?php echo 0 === $index++ ? '0' : '-1'; ?>"><?php echo wp_kses_post( apply_filters( 'woocommerce_product_' . $key . '_tab_title', $tab['title'], $key ) ); ?></button>
				<?php endforeach; ?>
			</div>
		</div>
		<?php foreach ( $product_tabs as $key => $tab ) : ?>
			<div class="pd-tabs__panel" role="tabpanel" id="<?php echo esc_attr( $key ); ?>-panel" aria-labelledby="<?php echo esc_attr( $key ); ?>-tab" tabindex="0">
				<?php if ( isset( $tab['callback'] ) && is_callable( $tab['callback'] ) ) { call_user_func( $tab['callback'], $key, $tab ); } ?>
			</div>
		<?php endforeach; ?>
		<?php do_action( 'woocommerce_product_after_tabs' ); ?>
	</div>
</section>
