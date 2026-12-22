<?php
/**
 * Native product/variation attachments in the approved gallery.
 * Colour tags come from variation image associations and exact colour-slug tokens
 * in approved image filenames. Integrators may override with atmocare_product_image_colours.
 * @package Atmocare
 */
defined( 'ABSPATH' ) || exit;
global $product;
$ids = array_merge( array( $product->get_image_id() ), $product->get_gallery_image_ids() );
$image_colours = array();
$colours = array();
$variation_ids = array(); // Images that belong only to a variation's own gallery; product.js shows them with that variation (QA #70).
if ( $product->is_type( 'variable' ) ) {
	$colours = $product->get_variation_attributes()['pa_colour'] ?? array();
	foreach ( $product->get_children() as $variation_id ) {
		$variation = wc_get_product( $variation_id );
		if ( ! $variation || 'publish' !== $variation->get_status() ) {
			continue;
		}
		$id = $variation->get_image_id();
		$colour = $variation->get_attribute( 'pa_colour' );
		if ( $id ) {
			$ids[] = $id;
			if ( $colour ) {
				$image_colours[ $id ][] = sanitize_title( $colour );
			}
		}
		$variation_ids = array_merge( $variation_ids, $variation->get_gallery_image_ids( 'edit' ) );
	}
}
$ids = array_values( array_unique( array_filter( array_map( 'atmocare_image_id', $ids ) ) ) );
$base_ids = $ids;
$ids = array_values( array_unique( array_merge( $ids, array_filter( array_map( 'atmocare_image_id', $variation_ids ) ) ) ) );
$images = array();
foreach ( $ids as $id ) {
	$src = wp_get_attachment_image_src( $id, 'woocommerce_single' );
	if ( ! $src ) {
		continue;
	}
	$tags = $image_colours[ $id ] ?? array();
	$filename = pathinfo( (string) wp_get_attachment_url( $id ), PATHINFO_FILENAME );
	foreach ( $colours as $colour ) {
		if ( preg_match( '/(?:^|[-_])' . preg_quote( $colour, '/' ) . '(?:[-_]|$)/i', $filename ) ) {
			$tags[] = $colour;
		}
	}
	$tags = array_values( array_unique( array_map( 'sanitize_title', (array) apply_filters( 'atmocare_product_image_colours', $tags, $id, $product ) ) ) );
	$alt = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
	$images[] = array( 'id' => $id, 'src' => $src[0], 'width' => $src[1], 'height' => $src[2], 'alt' => $alt ?: $product->get_name(), 'colours' => $tags );
}
$badge = atmocare_text( 'product_badge', $product->get_id() );
?>
<div class="pd-gallery" data-gallery>
	<div class="pd-gallery__stage">
		<?php if ( in_array( $badge, array( 'new', 'bestseller' ), true ) ) : // Savings show beside the price, as in the approved design. ?>
			<div class="shop-card__tags"><span class="shop-card__badge<?php echo 'new' === $badge ? ' shop-card__badge--new' : ''; ?>"><?php echo esc_html( 'new' === $badge ? __( 'New', 'atmocare' ) : __( 'Best Seller', 'atmocare' ) ); ?></span></div>
		<?php endif; ?>
		<?php if ( ! $images ) : // No photo yet: WooCommerce's placeholder keeps the two-column layout (QA #46, #53). ?>
			<?php echo wc_placeholder_img( 'woocommerce_single', array( 'class' => 'pd-gallery__img', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php else : ?>
		<?php echo atmocare_image( $images[0]['id'], 'woocommerce_single', array( 'class' => 'pd-gallery__img', 'alt' => $images[0]['alt'], 'fetchpriority' => 'high', 'loading' => 'eager', 'data-gallery-img' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php endif; ?>
	</div>
	<?php if ( $images ) : ?>
	<div class="pd-gallery__rail">
	<ul class="pd-gallery__thumbs" data-thumbs aria-label="<?php esc_attr_e( 'Product images', 'atmocare' ); ?>">
		<?php foreach ( $images as $index => $image ) : ?>
			<li<?php echo in_array( $image['id'], $base_ids, true ) ? '' : ' data-variation-only hidden'; ?>><button class="pd-gallery__thumb" type="button" data-image-id="<?php echo esc_attr( $image['id'] ); ?>" data-thumb="<?php echo esc_url( $image['src'] ); ?>" data-srcset="<?php echo esc_attr( wp_get_attachment_image_srcset( $image['id'], 'woocommerce_single' ) ?: '' ); ?>" data-sizes="<?php echo esc_attr( wp_get_attachment_image_sizes( $image['id'], 'woocommerce_single' ) ?: '' ); ?>" data-width="<?php echo esc_attr( $image['width'] ); ?>" data-height="<?php echo esc_attr( $image['height'] ); ?>" data-alt="<?php echo esc_attr( $image['alt'] ); ?>" data-colours="<?php echo esc_attr( wp_json_encode( $image['colours'] ) ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Show image %1$d: %2$s', 'atmocare' ), $index + 1, $image['alt'] ) ); ?>" aria-pressed="<?php echo 0 === $index ? 'true' : 'false'; ?>"<?php echo 0 === $index ? ' aria-current="true"' : ''; ?>><?php echo atmocare_image( $image['id'], 'woocommerce_gallery_thumbnail', array( 'alt' => '', 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button></li>
		<?php endforeach; ?>
	</ul>
	<button class="round-btn pd-gallery__nav pd-gallery__nav--prev" type="button" data-thumbs-prev hidden aria-label="<?php esc_attr_e( 'Previous images', 'atmocare' ); ?>"><?php echo atmocare_icon( 'i-arrow', 'icon icon--sm' ); ?></button>
	<button class="round-btn pd-gallery__nav" type="button" data-thumbs-next hidden aria-label="<?php esc_attr_e( 'Next images', 'atmocare' ); ?>"><?php echo atmocare_icon( 'i-arrow', 'icon icon--sm' ); ?></button>
	</div>
	<?php endif; ?>
</div>
