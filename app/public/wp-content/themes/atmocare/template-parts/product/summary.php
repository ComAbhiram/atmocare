<?php
/** Product line, price and editor content. @package Atmocare */
defined( 'ABSPATH' ) || exit;
global $product;
$subtitle = atmocare_text( 'product_subtitle', $product->get_id() );
$price = atmocare_product_price( $product );
?>
<div class="pd-info__top">
	<?php if ( '' !== $subtitle ) : ?><p class="pd-info__type shop-card__type"><?php echo esc_html( $subtitle ); ?></p><?php endif; ?>
	<?php get_template_part( 'template-parts/product/share' ); ?>
</div>
<h1 class="pd-info__title shop-card__title" id="page-title"><?php echo esc_html( $product->get_name() ); ?></h1>
<div class="pd-info__price shop-card__price" data-product-price aria-live="polite"<?php echo '' === $price ? ' hidden' : ''; ?>><?php echo $price; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helper sanitizes. ?></div>
<?php
$tagline     = trim( wp_strip_all_tags( $product->get_short_description() ) );
$description = trim( $product->get_description() );
$description = '' !== $description ? apply_filters( 'the_content', $description ) : '';
if ( '' !== $tagline || '' !== $description ) : ?>
	<div class="pd-info__desc">
		<?php if ( '' !== $tagline ) : ?><p class="pd-info__tagline"><?php echo esc_html( $tagline ); ?></p><?php endif; ?>
		<?php echo wp_kses_post( $description ); ?>
	</div>
<?php endif; ?>
<?php
$features = array_filter( array_map( static fn( $row ) => trim( (string) ( $row['feature_text'] ?? '' ) ), (array) atmocare_field( 'product_features', $product->get_id() ) ) );
if ( $features ) : ?>
	<ul class="pd-features" aria-label="<?php esc_attr_e( 'Key features', 'atmocare' ); ?>">
		<?php foreach ( $features as $feature ) : ?><li><?php echo atmocare_icon( 'i-check', 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $feature ); ?></li><?php endforeach; ?>
	</ul>
<?php endif; ?>
<?php get_template_part( 'template-parts/product/notes' ); ?>
