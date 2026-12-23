<?php
/** Approved filter sidebar, with a GET form usable without JavaScript. @package Atmocare */
defined( 'ABSPATH' ) || exit;
$atmocare_state = atmocare_shop_state();
$atmocare_groups = atmocare_shop_groups();
$atmocare_rendered = array();
$atmocare_categories = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true, 'parent' => 0, 'orderby' => 'menu_order' ) );
// A category page lists only its own category and filters; the breadcrumb and main menu lead back to the whole shop.
$atmocare_current = is_product_category() ? get_queried_object() : null;
if ( $atmocare_current instanceof WP_Term ) {
	$atmocare_parents = get_ancestors( $atmocare_current->term_id, 'product_cat', 'taxonomy' );
	$atmocare_categories = array( $atmocare_parents ? get_term( end( $atmocare_parents ), 'product_cat' ) : $atmocare_current );
}
$atmocare_ceiling = atmocare_shop_price_ceiling();
$atmocare_min = null !== $atmocare_state['min_price'] ? (float) $atmocare_state['min_price'] : 0;
$atmocare_max = null !== $atmocare_state['max_price'] ? (float) $atmocare_state['max_price'] : $atmocare_ceiling;
$atmocare_route = array();
wp_parse_str( (string) wp_parse_url( atmocare_shop_base_url(), PHP_URL_QUERY ), $atmocare_route );
?>
<aside class="shop-filters" id="shop-filters" aria-label="<?php esc_attr_e( 'Product filters', 'atmocare' ); ?>" tabindex="-1" data-shop-filters>
	<div class="shop-filters__head">
		<p class="shop-filters__title"><?php esc_html_e( 'Filters', 'atmocare' ); ?></p>
		<button class="round-btn shop-filters__close" type="button" aria-label="<?php esc_attr_e( 'Close filters', 'atmocare' ); ?>" data-filter-close><?php echo atmocare_icon( 'i-close', 'icon icon--sm' ); ?></button>
	</div>
	<form class="shop-filters__form" id="shop-filter-form" method="get" action="<?php echo esc_url( atmocare_shop_base_url() ); ?>" data-filter-form>
		<?php foreach ( $atmocare_route as $atmocare_key => $atmocare_value ) : ?>
			<?php if ( is_scalar( $atmocare_value ) ) : ?><input type="hidden" name="<?php echo esc_attr( $atmocare_key ); ?>" value="<?php echo esc_attr( $atmocare_value ); ?>"><?php endif; ?>
		<?php endforeach; ?>
		<a class="shop-filters__reset" href="<?php echo esc_url( atmocare_shop_base_url() ); ?>" data-filter-clear><?php esc_html_e( 'Clear filters', 'atmocare' ); ?></a>
		<details class="filter-section" open>
			<summary class="filter-section__head"><?php $atmocare_current ? esc_html_e( 'Category', 'atmocare' ) : esc_html_e( 'Categories', 'atmocare' ); ?><?php echo atmocare_icon( 'i-chevron', 'filter-acc__chev' ); ?></summary>
			<div class="filter-section__body">
				<?php if ( ! is_wp_error( $atmocare_categories ) ) : ?>
					<?php foreach ( $atmocare_categories as $atmocare_category ) : ?>
						<?php
						$atmocare_branch = atmocare_shop_category_groups( $atmocare_category );
						$atmocare_used   = atmocare_shop_category_attributes()[ $atmocare_category->term_id ] ?? array();
						$atmocare_subs   = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true, 'parent' => $atmocare_category->term_id, 'orderby' => 'menu_order' ) );
						$atmocare_subs   = is_wp_error( $atmocare_subs ) ? array() : $atmocare_subs;
						$atmocare_thumb  = atmocare_image( atmocare_category_thumbnail( $atmocare_category->term_id ), 'thumbnail', array( 'class' => 'filter-acc__thumb', 'alt' => '', 'loading' => 'lazy' ) );
						$atmocare_here   = is_product_category( $atmocare_category->term_id );
						$atmocare_link = get_term_link( $atmocare_category );
						if ( is_wp_error( $atmocare_link ) ) {
							continue;
						}
						// Best Sellers, Sale and New stay selected when a category is opened; categories without such products are left out.
						if ( ! $atmocare_current && $atmocare_state['show'] ) {
							if ( ! atmocare_shop_has_products( array_merge( $atmocare_state, array_fill_keys( array_keys( $atmocare_groups ), array() ) ), $atmocare_category->term_id ) ) {
								$atmocare_rendered = array_merge( $atmocare_rendered, array_keys( $atmocare_branch ) );
								continue;
							}
							$atmocare_link = add_query_arg( 'show', implode( ',', $atmocare_state['show'] ), $atmocare_link );
						}
						$atmocare_open = (bool) $atmocare_current;
						foreach ( $atmocare_branch as $atmocare_name => $atmocare_group ) {
							// A shared attribute opens only the category it was designed for.
							$atmocare_open = $atmocare_open || ( ! empty( $atmocare_state[ $atmocare_name ] ) && in_array( $atmocare_group['branch'], array( '', $atmocare_category->slug ), true ) );
						}
						?>
						<?php if ( $atmocare_branch || $atmocare_subs ) : ?>
							<details class="filter-acc" data-branch="<?php echo esc_attr( $atmocare_category->slug ); ?>" <?php echo $atmocare_open ? 'open' : ''; ?>>
								<summary class="filter-acc__head<?php echo $atmocare_here ? ' is-current' : ''; ?>"><span class="filter-acc__name"><?php echo $atmocare_thumb; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core image helper. ?><?php echo esc_html( $atmocare_category->name ); ?></span><?php echo atmocare_icon( 'i-chevron', 'filter-acc__chev' ); ?></summary>
								<div class="filter-acc__body">
									<?php if ( ! $atmocare_here ) : ?>
										<a class="shop-category-link" href="<?php echo esc_url( $atmocare_link ); ?>"><?php echo esc_html( sprintf( __( 'View all %s', 'atmocare' ), $atmocare_category->name ) ); ?></a>
									<?php endif; ?>
									<?php if ( $atmocare_subs ) : ?>
										<ul class="filter-subcats" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: category */ __( '%s subcategories', 'atmocare' ), $atmocare_category->name ) ); ?>">
											<?php foreach ( $atmocare_subs as $atmocare_sub ) : ?>
												<?php $atmocare_sub_url = get_term_link( $atmocare_sub ); ?>
												<?php if ( ! is_wp_error( $atmocare_sub_url ) ) : ?>
													<li><a href="<?php echo esc_url( $atmocare_sub_url ); ?>"<?php echo is_product_category( $atmocare_sub->term_id ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $atmocare_sub->name ); ?></a></li>
												<?php endif; ?>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>
									<?php foreach ( $atmocare_branch as $atmocare_name => $atmocare_group ) : ?>
										<?php $atmocare_designed = $atmocare_group['branch'] === $atmocare_category->slug; ?>
										<?php get_template_part( 'template-parts/shop/filter-group', null, array( 'name' => $atmocare_name, 'group' => $atmocare_group, 'terms' => $atmocare_designed ? array() : array_values( $atmocare_used[ $atmocare_group['taxonomy'] ] ?? array() ), 'open' => array_key_first( $atmocare_branch ) === $atmocare_name ) ); ?>
										<?php $atmocare_rendered[] = $atmocare_name; ?>
									<?php endforeach; ?>
								</div>
							</details>
						<?php else : ?>
							<a class="filter-acc__head" href="<?php echo esc_url( $atmocare_link ); ?>" <?php echo $atmocare_here ? 'aria-current="page"' : ''; ?>><span class="filter-acc__name"><?php echo $atmocare_thumb; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core image helper. ?><?php echo esc_html( $atmocare_category->name ); ?></span></a>
						<?php endif; ?>
					<?php endforeach; ?>
				<?php endif; ?>
				<?php // Never lose an attribute group when its category is empty, renamed or removed. ?>
				<?php foreach ( $atmocare_current ? array() : array_diff( array_keys( atmocare_shop_designed_groups() ), $atmocare_rendered ) as $atmocare_name ) : ?>
					<?php get_template_part( 'template-parts/shop/filter-group', null, array( 'name' => $atmocare_name, 'group' => $atmocare_groups[ $atmocare_name ] ) ); ?>
				<?php endforeach; ?>
			</div>
		</details>
		<details class="filter-section" <?php echo null !== $atmocare_state['min_price'] || null !== $atmocare_state['max_price'] ? 'open' : ''; ?>>
			<summary class="filter-section__head"><?php esc_html_e( 'Price Range', 'atmocare' ); ?><?php echo atmocare_icon( 'i-chevron', 'filter-acc__chev' ); ?></summary>
			<fieldset class="filter-section__body">
				<legend class="visually-hidden"><?php esc_html_e( 'Price Range', 'atmocare' ); ?></legend>
				<div class="price-range" data-price-range style="--lo: <?php echo esc_attr( $atmocare_min / $atmocare_ceiling * 100 ); ?>%; --hi: <?php echo esc_attr( $atmocare_max / $atmocare_ceiling * 100 ); ?>%">
					<div class="price-range__track" aria-hidden="true"></div>
					<input id="shop-min-price" type="range" name="min_price" min="0" max="<?php echo esc_attr( $atmocare_ceiling ); ?>" step="<?php echo esc_attr( pow( 10, -wc_get_price_decimals() ) ); ?>" value="<?php echo esc_attr( $atmocare_min ); ?>" aria-label="<?php esc_attr_e( 'Minimum price (AED)', 'atmocare' ); ?>">
					<input id="shop-max-price" type="range" name="max_price" min="0" max="<?php echo esc_attr( $atmocare_ceiling ); ?>" step="<?php echo esc_attr( pow( 10, -wc_get_price_decimals() ) ); ?>" value="<?php echo esc_attr( $atmocare_max ); ?>" aria-label="<?php esc_attr_e( 'Maximum price (AED)', 'atmocare' ); ?>">
				</div>
				<p class="price-range__values"><output for="shop-min-price" data-price-min><?php echo wp_kses_post( wc_price( $atmocare_min ) ); ?></output><span aria-hidden="true">–</span><output for="shop-max-price" data-price-max><?php echo wp_kses_post( wc_price( $atmocare_max ) ); ?></output></p>
			</fieldset>
		</details>
		<details class="filter-section" <?php echo $atmocare_state['show'] ? 'open' : ''; ?>>
			<summary class="filter-section__head"><?php esc_html_e( 'Sort By', 'atmocare' ); ?><?php echo atmocare_icon( 'i-chevron', 'filter-acc__chev' ); ?></summary>
			<fieldset class="filter-section__body">
				<legend class="visually-hidden"><?php esc_html_e( 'Show products', 'atmocare' ); ?></legend>
				<ul class="filter-group__list">
					<?php foreach ( atmocare_shop_show_labels() as $atmocare_value => $atmocare_label ) : ?>
						<?php $atmocare_checked = in_array( $atmocare_value, $atmocare_state['show'], true ); ?>
						<?php $atmocare_disabled = ! $atmocare_checked && ! atmocare_shop_option_available( 'show', $atmocare_value ); ?>
						<li><label class="filter-check<?php echo $atmocare_disabled ? ' is-empty' : ''; ?>">
							<input type="checkbox" name="show[]" value="<?php echo esc_attr( $atmocare_value ); ?>" <?php checked( $atmocare_checked ); ?> <?php disabled( $atmocare_disabled ); ?>>
							<span class="filter-check__box" aria-hidden="true"></span>
							<?php get_template_part( 'template-parts/shop/show-icon', null, array( 'value' => $atmocare_value ) ); ?>
							<span class="filter-check__label"><?php echo esc_html( $atmocare_label ); ?></span>
						</label></li>
					<?php endforeach; ?>
				</ul>
			</fieldset>
		</details>
		<div class="shop-filters__foot">
			<a class="btn btn--ghost shop-filters__clear" href="<?php echo esc_url( atmocare_shop_base_url() ); ?>" data-filter-clear><?php esc_html_e( 'Clear All', 'atmocare' ); ?></a>
			<button class="btn btn--primary shop-filters__apply" type="submit" data-filter-apply><?php esc_html_e( 'Show Products', 'atmocare' ); ?></button>
		</div>
	</form>
</aside>
