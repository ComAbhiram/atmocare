<?php
/** Native upsell selection uses the same shared card rail as related products. @package Atmocare @version 9.6.0 */
defined( 'ABSPATH' ) || exit;
if ( atmocare_is_visible( 'related_products_visible' ) && ! empty( $upsells ) ) {
	atmocare_product_rail( $upsells, apply_filters( 'woocommerce_product_upsells_products_heading', __( 'You may also like…', 'woocommerce' ) ), 'upsells' );
}
