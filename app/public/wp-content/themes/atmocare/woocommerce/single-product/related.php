<?php
/** Native related-product selection, shared WP-A cards and conditional Swiper rail. @package Atmocare @version 10.3.0 */
defined( 'ABSPATH' ) || exit;
if ( atmocare_is_visible( 'related_products_visible' ) && ! empty( $related_products ) ) {
	atmocare_product_rail( $related_products, apply_filters( 'woocommerce_product_related_products_heading', __( 'Related Products', 'atmocare' ) ), 'related' );
}
