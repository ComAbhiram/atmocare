<?php
/** Real product/category breadcrumb in the approved markup. @package Atmocare */
defined( 'ABSPATH' ) || exit;
$breadcrumb = new WC_Breadcrumb();
$breadcrumb->add_crumb( __( 'Home', 'atmocare' ), home_url( '/' ) );
$crumbs = $breadcrumb->generate();
// WooCommerce adds Shop only for certain permalink structures; this design always has it.
$shop_url = wc_get_page_permalink( 'shop' );
$has_shop = false;
foreach ( $crumbs as $crumb ) {
	if ( ! empty( $crumb[1] ) && untrailingslashit( $crumb[1] ) === untrailingslashit( $shop_url ) ) {
		$has_shop = true;
	}
}
if ( ! $has_shop && $shop_url ) {
	array_splice( $crumbs, 1, 0, array( array( __( 'Shop', 'atmocare' ), $shop_url ) ) );
}
?>
<nav class="breadcrumb breadcrumb--dark pd__crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'atmocare' ); ?>">
	<ol>
		<?php foreach ( $crumbs as $index => $crumb ) : ?>
			<li<?php echo count( $crumbs ) - 1 === $index ? ' aria-current="page"' : ''; ?>><?php if ( ! empty( $crumb[1] ) && count( $crumbs ) - 1 !== $index ) : ?><a href="<?php echo esc_url( $crumb[1] ); ?>"><?php echo esc_html( $crumb[0] ); ?></a><?php else : ?><?php echo esc_html( $crumb[0] ); ?><?php endif; ?></li>
		<?php endforeach; ?>
	</ol>
</nav>
