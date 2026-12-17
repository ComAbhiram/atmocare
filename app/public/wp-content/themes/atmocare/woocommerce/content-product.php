<?php
/**
 * Shared approved article.shop-card. Native product data and native cart links;
 * replaces WC's li/link wrappers, sale flash, price and button placement.
 * @package Atmocare
 * @version 9.4.0
 */
defined( 'ABSPATH' ) || exit;
global $product, $wp_query;
// Optional args (wc_get_template): $card_image_id replaces the photo (home "Featured" lifestyle cards), $card_class adds a modifier.
$card_image_id = isset( $card_image_id ) ? (int) $card_image_id : 0;
$card_class    = isset( $card_class ) ? (string) $card_class : '';
if ( ! $product instanceof WC_Product || ! $product->is_visible() ) {
	return;
}
$atmocare_id       = $product->get_id();
$atmocare_subtitle = atmocare_text( 'product_subtitle', $atmocare_id );
$atmocare_badge    = atmocare_text( 'product_badge', $atmocare_id );
$atmocare_labels   = array( 'new' => __( 'New', 'atmocare' ), 'bestseller' => __( 'Best Seller', 'atmocare' ) );
$atmocare_save     = atmocare_product_saving( $product );
$atmocare_image_id = $card_image_id ?: atmocare_image_id( atmocare_field( 'card_image', $atmocare_id ) );
$atmocare_eager    = wc_get_loop_prop( 'atmocare_archive', false ) && $wp_query->current_post < 4;
$atmocare_price    = $product->get_price_html();
$atmocare_has_price = '' !== $atmocare_price;
// Preserve WC's accessible price text, tax suffixes and variation ranges.
if ( str_contains( $atmocare_price, '<ins' ) ) {
	$atmocare_tags = new WP_HTML_Tag_Processor( $atmocare_price );
	while ( $atmocare_tags->next_tag() ) {
		if ( 'INS' === $atmocare_tags->get_tag() ) {
			$atmocare_tags->add_class( 'shop-card__now' );
		} elseif ( 'DEL' === $atmocare_tags->get_tag() ) {
			$atmocare_tags->add_class( 'shop-card__was' );
		}
	}
	$atmocare_price = $atmocare_tags->get_updated_html();
} else {
	$atmocare_price = '<span class="shop-card__now">' . $atmocare_price . '</span>';
}
?>
<article <?php wc_product_class( trim( 'shop-card ' . $card_class ), $product ); ?>>
	<div class="shop-card__media">
		<?php if ( isset( $atmocare_labels[ $atmocare_badge ] ) || $atmocare_save ) : ?>
			<div class="shop-card__tags">
				<?php if ( isset( $atmocare_labels[ $atmocare_badge ] ) ) : ?><span class="shop-card__badge<?php echo 'new' === $atmocare_badge ? ' shop-card__badge--new' : ''; ?>"><?php echo esc_html( $atmocare_labels[ $atmocare_badge ] ); ?></span><?php endif; ?>
				<?php if ( $atmocare_save ) : ?><span class="shop-card__save"><?php echo esc_html( sprintf( /* translators: %d: discount percentage */ __( 'Save %d%%', 'atmocare' ), $atmocare_save ) ); ?></span><?php endif; ?>
			</div>
		<?php endif; ?>
		<?php
		$atmocare_img_attr = array( 'loading' => $atmocare_eager ? 'eager' : 'lazy', 'decoding' => 'async', 'alt' => $product->get_name() );
		echo $atmocare_image_id ? wp_get_attachment_image( $atmocare_image_id, 'medium_large', false, $atmocare_img_attr ) : $product->get_image( 'medium_large', $atmocare_img_attr ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core image helpers escape attributes.
		?>
		<div class="shop-card__actions">
			<?php
			// WooCommerce chooses Read more for unavailable stock and Select options for variable products.
			woocommerce_template_loop_add_to_cart( array( 'class' => implode( ' ', array_filter( array(
				'shop-card__cart',
				'product_type_' . $product->get_type(),
				$product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() ? 'add_to_cart_button' : '',
				$product->is_type( 'simple' ) && $product->supports( 'ajax_add_to_cart' ) && $product->is_purchasable() && $product->is_in_stock() ? 'ajax_add_to_cart' : '',
			) ) ) ) );
			?>
			<a class="shop-card__view" href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php esc_html_e( 'View', 'atmocare' ); ?><span class="visually-hidden"> <?php echo esc_html( $product->get_name() ); ?></span></a>
		</div>
	</div>
	<div class="shop-card__body">
		<h3 class="shop-card__title"><a href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3>
		<?php if ( $atmocare_subtitle ) : ?><p class="shop-card__type"><?php echo esc_html( $atmocare_subtitle ); ?></p><?php endif; ?>
		<?php if ( wc_review_ratings_enabled() && $product->get_rating_count() ) : ?>
			<p class="rating" data-rating="<?php echo esc_attr( $product->get_average_rating() ); ?>" data-count="<?php echo esc_attr( $product->get_review_count() ); ?>" style="--rating: <?php echo esc_attr( (float) $product->get_average_rating() ); ?>">
				<span class="rating__stars" aria-hidden="true"><span class="rating__fill"></span></span><span class="rating__label"><?php echo esc_html( sprintf( __( 'Rated %1$s out of 5 (%2$d reviews)', 'atmocare' ), $product->get_average_rating(), $product->get_review_count() ) ); ?></span>
			</p>
		<?php endif; ?>
		<?php if ( $atmocare_has_price ) : ?><p class="shop-card__price"><?php echo wp_kses_post( $atmocare_price ); ?></p><?php endif; ?>
	</div>
</article>
