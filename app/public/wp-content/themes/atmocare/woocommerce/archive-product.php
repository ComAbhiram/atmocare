<?php
/**
 * Approved shop layout, using the native main product query and pagination.
 * Replaces default archive wrappers, breadcrumb, toolbar and empty-state markup.
 * @package Atmocare
 * @version 8.6.0
 */
defined( 'ABSPATH' ) || exit;

global $wp_query;
$atmocare_context = is_product_category() ? 'term_' . get_queried_object_id() : wc_get_page_id( 'shop' );
$atmocare_term    = is_product_category() ? get_queried_object() : null;
$atmocare_state   = atmocare_shop_state();
$atmocare_total   = (int) $wp_query->found_posts;
$atmocare_page    = max( 1, absint( get_query_var( 'paged' ) ) );
$atmocare_heading = $atmocare_term instanceof WP_Term ? $atmocare_term->name : __( 'Shop All', 'atmocare' );
if ( ! $atmocare_term && 1 === count( $atmocare_state['show'] ) ) {
	$atmocare_heading = atmocare_shop_show_labels()[ $atmocare_state['show'][0] ];
}
$atmocare_search = atmocare_shop_search();
if ( '' !== $atmocare_search ) {
	/* translators: %s: search words */
	$atmocare_heading = sprintf( __( 'Search results for “%s”', 'atmocare' ), $atmocare_search );
}
// Each listing has its own banner heading: the one typed in the admin, else the name of the listing.
if ( '' !== $atmocare_search ) {
	$atmocare_title = __( 'Search', 'atmocare' );
} elseif ( ! $atmocare_term && 1 === count( $atmocare_state['show'] ) ) {
	$atmocare_title = atmocare_text( 'banner_title_' . $atmocare_state['show'][0], $atmocare_context ) ?: $atmocare_heading;
} else {
	$atmocare_title = atmocare_text( 'banner_title', $atmocare_context ) ?: ( $atmocare_term ? $atmocare_heading : get_the_title( $atmocare_context ) );
}
$atmocare_has_banner = atmocare_is_visible( 'banner_visible', $atmocare_context );
$atmocare_active = count( $atmocare_state['show'] );
foreach ( array_keys( atmocare_shop_groups() ) as $atmocare_group ) {
	$atmocare_active += count( $atmocare_state[ $atmocare_group ] );
}
$atmocare_active += ( null !== $atmocare_state['min_price'] || null !== $atmocare_state['max_price'] ) ? 1 : 0;

get_header( 'shop' );
// Keep extension hooks, replacing only the default components that this layout renders itself.
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
remove_action( 'woocommerce_after_shop_loop', 'woocommerce_pagination', 10 );
remove_action( 'woocommerce_no_products_found', 'wc_no_products_found', 10 );
?>
<main id="main">
	<?php do_action( 'woocommerce_before_main_content' ); ?>
	<?php if ( $atmocare_has_banner ) : ?>
		<section class="page-hero" aria-labelledby="page-title">
			<div class="page-hero__frame">
				<?php
				$atmocare_banner = atmocare_image( atmocare_field( 'banner_image', $atmocare_context ), 'full', array( 'class' => 'page-hero__img', 'alt' => '', 'loading' => 'eager', 'fetchpriority' => 'high', 'data-shop-banner' => '' ) );
				if ( ! $atmocare_banner && $atmocare_term ) { // Then the category thumbnail, then the shop banner.
					$atmocare_banner = atmocare_image( atmocare_category_thumbnail( $atmocare_term->term_id ), 'full', array( 'class' => 'page-hero__img', 'alt' => '', 'loading' => 'eager', 'fetchpriority' => 'high', 'data-shop-banner' => '' ) );
				}
				if ( ! $atmocare_banner && $atmocare_term ) {
					$atmocare_banner = atmocare_image( atmocare_field( 'banner_image', wc_get_page_id( 'shop' ) ), 'full', array( 'class' => 'page-hero__img', 'alt' => '', 'loading' => 'eager', 'fetchpriority' => 'high', 'data-shop-banner' => '' ) );
				}
				?>
				<?php echo $atmocare_banner; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped attachment helper; empty when no banner is set. ?>
				<div class="container page-hero__inner"><div class="page-hero__content">
					<nav class="breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'atmocare' ); ?>"><ol>
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'atmocare' ); ?></a></li>
						<?php if ( $atmocare_term ) : ?><li><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php echo esc_html( get_the_title( wc_get_page_id( 'shop' ) ) ); ?></a></li><?php endif; ?>
						<li aria-current="page"><?php echo esc_html( $atmocare_term ? $atmocare_term->name : ( '' !== $atmocare_search ? __( 'Search', 'atmocare' ) : get_the_title( wc_get_page_id( 'shop' ) ) ) ); ?></li>
					</ol></nav>
					<h1 class="page-hero__title" id="page-title"><?php echo esc_html( $atmocare_title ); ?></h1>
					<?php $atmocare_sub = atmocare_text( 'banner_text', $atmocare_context ); ?>
					<?php if ( $atmocare_sub ) : ?>
						<p class="page-hero__sub"><?php echo esc_html( $atmocare_sub ); ?></p>
					<?php endif; ?>
				</div></div>
			</div>
		</section>
	<?php else : ?>
		<h1 class="visually-hidden"><?php echo esc_html( $atmocare_heading ); ?></h1>
	<?php endif; ?>
	<?php if ( atmocare_is_visible( 'products_visible', $atmocare_context ) ) : ?>
		<section class="section shop" aria-labelledby="shop-title" data-shop>
			<div class="container">
				<?php do_action( 'woocommerce_before_shop_loop' ); ?>
				<div class="shop-bar" data-shop-bar>
					<div class="shop-bar__start">
						<button class="shop-bar__toggle" type="button" aria-controls="shop-filters" aria-expanded="true" data-filter-toggle>
							<?php echo atmocare_icon( 'i-sliders', 'icon icon--sm' ); ?>
							<span data-filter-toggle-label><?php esc_html_e( 'Hide Filters', 'atmocare' ); ?></span>
							<?php if ( $atmocare_active ) : ?><span class="shop-bar__active" data-filter-active><?php echo esc_html( $atmocare_active ); ?><span class="visually-hidden"> <?php esc_html_e( 'active filters', 'atmocare' ); ?></span></span><?php endif; ?>
						</button>
						<p class="shop-bar__count" aria-live="polite" aria-atomic="true" data-shop-count>
							<?php
							if ( $atmocare_total > 12 ) {
								echo esc_html( sprintf( /* translators: 1: first result, 2: last result, 3: total */ __( 'Showing %1$d–%2$d of %3$d products', 'atmocare' ), ( $atmocare_page - 1 ) * 12 + 1, min( $atmocare_page * 12, $atmocare_total ), $atmocare_total ) );
							} else {
								echo esc_html( sprintf( _n( '%d product', '%d products', $atmocare_total, 'atmocare' ), $atmocare_total ) );
							}
							?>
						</p>
					</div>
				</div>
				<div class="shop-layout" data-shop-layout>
					<?php get_template_part( 'template-parts/shop/filters' ); ?>
					<div class="shop-results">
						<?php
						$atmocare_list_title = $atmocare_term && '' === $atmocare_search ? atmocare_text( 'list_title', $atmocare_context ) : '';
						if ( $atmocare_list_title || ! $atmocare_has_banner || $atmocare_title !== $atmocare_heading ) : // Not twice when the banner already says it.
							?>
							<h2 class="shop-results__title" id="shop-title" data-shop-heading><?php echo esc_html( $atmocare_list_title ?: $atmocare_heading ); ?></h2>
						<?php else : ?>
							<h2 class="visually-hidden" id="shop-title"><?php esc_html_e( 'Products', 'atmocare' ); ?></h2>
						<?php endif; ?>
						<?php get_template_part( 'template-parts/shop/chips' ); ?>
						<?php if ( have_posts() ) : ?>
							<?php wc_set_loop_prop( 'atmocare_archive', true ); ?>
							<div class="shop-grid" data-shop-grid>
								<?php while ( have_posts() ) : the_post(); ?>
									<?php do_action( 'woocommerce_shop_loop' ); ?>
									<?php wc_get_template_part( 'content', 'product' ); ?>
								<?php endwhile; ?>
							</div>
							<?php wc_set_loop_prop( 'atmocare_archive', false ); ?>
							<?php get_template_part( 'template-parts/shop/pagination' ); ?>
							<?php do_action( 'woocommerce_after_shop_loop' ); ?>
						<?php else : ?>
							<?php do_action( 'woocommerce_no_products_found' ); ?>
							<div class="shop-empty" data-shop-empty>
								<?php if ( '' !== $atmocare_search ) : ?>
									<p class="shop-empty__title"><?php echo esc_html( sprintf( $atmocare_active ? /* translators: %s: search words */ __( 'No products for “%s” match these filters.', 'atmocare' ) : /* translators: %s: search words */ __( 'No products found for “%s”.', 'atmocare' ), $atmocare_search ) ); ?></p>
								<?php else : ?>
									<p class="shop-empty__title"><?php esc_html_e( 'No products match these filters.', 'atmocare' ); ?></p>
								<?php endif; ?>
								<?php if ( '' !== $atmocare_search && ! $atmocare_active ) : ?>
									<a class="btn btn--ghost" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'View All Products', 'atmocare' ); ?></a>
								<?php else : ?>
									<a class="btn btn--ghost" href="<?php echo esc_url( atmocare_shop_base_url() ); ?>" data-filter-clear><?php esc_html_e( 'Clear All Filters', 'atmocare' ); ?></a>
								<?php endif; ?>
							</div>
						<?php endif; ?>
						<?php
						$atmocare_intro = atmocare_text( 'intro', $atmocare_context );
						if ( ! $atmocare_intro && $atmocare_term ) {
							$atmocare_intro = atmocare_text( 'intro', wc_get_page_id( 'shop' ) );
						}
						// Shop All has no introduction in the approved HTML: an empty fallback stays absent.
						if ( $atmocare_intro && 1 === $atmocare_page && atmocare_is_visible( 'intro_visible', $atmocare_context ) ) :
							?>
							<div class="shop-intro is-open" data-shop-intro>
								<div class="shop-intro__text" id="shop-intro-text" data-shop-intro-text><?php echo wp_kses_post( wpautop( $atmocare_intro ) ); ?></div>
								<button class="shop-intro__more" type="button" aria-controls="shop-intro-text" aria-expanded="true" data-shop-intro-more hidden><?php esc_html_e( 'View More', 'atmocare' ); ?></button>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
			<div class="shop-filters__backdrop" data-filter-backdrop hidden></div>
		</section>
	<?php endif; ?>
	<?php do_action( 'woocommerce_after_main_content' ); ?>
</main>
<?php get_footer( 'shop' ); ?>
