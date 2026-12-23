<?php
/**
 * WP-A: server-rendered shop filters and archive assets.
 * Overrides: archive-product.php (8.6.0), content-product.php (9.4.0), and
 * loop wrappers (3.3.0) retain the approved HTML's section/div/article layout.
 * Read-only GET filters need no nonce; cart mutations remain WooCommerce-owned.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Attribute terms used by the published products of each category (its subcategories included):
 * category id => [ taxonomy => term ids ]. Cached; cleared with the category menu (inc/mega-menu.php).
 */
function atmocare_shop_category_attributes(): array {
	$map = get_transient( 'atmocare_shop_attributes' );
	if ( is_array( $map ) ) {
		return $map;
	}
	global $wpdb;
	$map        = array();
	$taxonomies = wc_get_attribute_taxonomy_names();
	if ( $taxonomies ) {
		$in   = implode( ',', array_fill( 0, count( $taxonomies ), '%s' ) );
		$rows = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$wpdb->prepare(
				"SELECT DISTINCT cat.term_id AS category, attr.taxonomy, attr.term_id FROM {$wpdb->posts} p
				INNER JOIN {$wpdb->term_relationships} cr ON cr.object_id = p.ID INNER JOIN {$wpdb->term_taxonomy} cat ON cat.term_taxonomy_id = cr.term_taxonomy_id AND cat.taxonomy = 'product_cat'
				INNER JOIN {$wpdb->term_relationships} ar ON ar.object_id = p.ID INNER JOIN {$wpdb->term_taxonomy} attr ON attr.term_taxonomy_id = ar.term_taxonomy_id AND attr.taxonomy IN ($in)
				WHERE p.post_type = 'product' AND p.post_status = 'publish'", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- placeholders only.
				$taxonomies
			)
		);
		foreach ( $rows as $row ) {
			foreach ( array_merge( array( (int) $row->category ), get_ancestors( (int) $row->category, 'product_cat', 'taxonomy' ) ) as $id ) {
				$map[ $id ][ $row->taxonomy ][ (int) $row->term_id ] = (int) $row->term_id;
			}
		}
	}
	set_transient( 'atmocare_shop_attributes', $map, DAY_IN_SECONDS );
	return $map;
}

/** Filter groups of one category: the designed ones first, then every other attribute its products use with at least two options. */
function atmocare_shop_category_groups( WP_Term $category ): array {
	$used = atmocare_shop_category_attributes()[ $category->term_id ] ?? array();
	return array_filter( atmocare_shop_groups(), static fn( $group ) => $group['branch'] === $category->slug || count( $used[ $group['taxonomy'] ] ?? array() ) > 1 );
}

/** The designed groups, then the shop's other attributes (as check lists); labels and options are read from WooCommerce. */
function atmocare_shop_groups(): array {
	static $groups;
	if ( isset( $groups ) ) {
		return $groups;
	}
	$groups = atmocare_shop_designed_groups();
	$taken  = array_column( $groups, 'taxonomy' );
	foreach ( wc_get_attribute_taxonomies() as $attribute ) {
		$taxonomy = wc_attribute_taxonomy_name( $attribute->attribute_name );
		if ( taxonomy_exists( $taxonomy ) && ! in_array( $taxonomy, $taken, true ) ) {
			// Prefixed, so an attribute called "name" or "order" cannot collide with a WordPress query variable.
			$groups[ 'attr_' . sanitize_key( $attribute->attribute_name ) ] = array( 'taxonomy' => $taxonomy, 'branch' => '', 'layout' => 'check' );
		}
	}
	return $groups;
}

/** Attribute-to-design mapping of the approved layout. */
function atmocare_shop_designed_groups(): array {
	return array(
		'coverage'   => array( 'taxonomy' => 'pa_coverage', 'branch' => 'scent-solutions', 'layout' => 'check' ),
		'usage'      => array( 'taxonomy' => 'pa_usage', 'branch' => 'scent-solutions', 'layout' => 'icon' ),
		'collection' => array( 'taxonomy' => 'pa_collection', 'branch' => 'aromatic-oils', 'layout' => 'check' ),
		'family'     => array( 'taxonomy' => 'pa_fragrance-family', 'branch' => 'aromatic-oils', 'layout' => 'photo' ),
	);
}

function atmocare_shop_show_labels(): array {
	return array( 'best' => __( 'Best Sellers', 'atmocare' ), 'sale' => __( 'Sale', 'atmocare' ), 'new' => __( 'New / Latest', 'atmocare' ) );
}

function atmocare_shop_sort_labels(): array {
	return array(
		'menu_order' => __( 'Default sorting', 'atmocare' ),
		'popularity' => __( 'Sort by popularity', 'atmocare' ),
		'price'      => __( 'Price: low to high', 'atmocare' ),
		'price-desc' => __( 'Price: high to low', 'atmocare' ),
		'date'       => __( 'Sort by latest', 'atmocare' ),
	);
}

/** Accept comma URLs and native no-JS checkbox arrays; reject nested payloads. */
function atmocare_shop_values( $raw ): array {
	$values = array();
	foreach ( is_array( $raw ) ? $raw : array( $raw ) as $value ) {
		if ( ! is_string( $value ) ) {
			continue;
		}
		foreach ( explode( ',', wp_unslash( $value ) ) as $slug ) {
			$slug = sanitize_title( $slug );
			if ( '' !== $slug ) {
				$values[] = $slug;
			}
		}
	}
	return array_values( array_unique( $values ) );
}

/** All request state is allowlisted before use in queries or links. */
function atmocare_shop_state(): array {
	static $state;
	if ( isset( $state ) ) {
		return $state;
	}
	$state = array();
	foreach ( atmocare_shop_groups() as $name => $group ) {
		$values = atmocare_shop_values( $_GET[ $name ] ?? array() ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$terms  = $values && taxonomy_exists( $group['taxonomy'] ) ? get_terms( array( 'taxonomy' => $group['taxonomy'], 'slug' => $values, 'hide_empty' => false, 'fields' => 'slugs' ) ) : array();
		$state[ $name ] = is_wp_error( $terms ) ? array() : array_values( array_intersect( $values, $terms ) );
	}
	$state['show'] = array_values( array_intersect( atmocare_shop_values( $_GET['show'] ?? array() ), array_keys( atmocare_shop_show_labels() ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$sort = $_GET['orderby'] ?? ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$sort = is_string( $sort ) ? sanitize_key( wp_unslash( $sort ) ) : '';
	$default = get_option( 'woocommerce_default_catalog_orderby', 'menu_order' );
	$state['orderby'] = isset( atmocare_shop_sort_labels()[ $sort ] ) ? $sort : ( isset( atmocare_shop_sort_labels()[ $default ] ) ? $default : 'menu_order' );
	foreach ( array( 'min_price' => 'price-min', 'max_price' => 'price-max' ) as $key => $alias ) {
		$value = $_GET[ $key ] ?? $_GET[ $alias ] ?? null; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$value = is_string( $value ) ? trim( wp_unslash( $value ) ) : '';
		$state[ $key ] = preg_match( '/^\d{1,10}(?:\.\d{1,6})?$/D', $value ) ? wc_format_decimal( $value, wc_get_price_decimals() ) : null;
	}
	if ( null !== $state['min_price'] && null !== $state['max_price'] && (float) $state['min_price'] > (float) $state['max_price'] ) {
		list( $state['min_price'], $state['max_price'] ) = array( $state['max_price'], $state['min_price'] );
	}
	return $state;
}

/** Normalize the native values before WC_Query reads GET at priority 10. */
add_action( 'pre_get_posts', function ( WP_Query $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! ( $query->is_post_type_archive( 'product' ) || $query->is_tax( 'product_cat' ) ) ) {
		return;
	}
	$state = atmocare_shop_state();
	$_GET['orderby'] = $state['orderby'];
	foreach ( array( 'min_price', 'max_price' ) as $key ) {
		unset( $_GET[ $key ] );
		if ( null !== $state[ $key ] ) {
			$_GET[ $key ] = $state[ $key ];
		}
	}
	$query->set( 'paged', max( 1, absint( $query->get( 'paged' ) ) ) );
}, 5 );

/** Build AND groups without replacing WooCommerce's visibility/category constraints. */
function atmocare_shop_filter_args( array $args, array $state ): array {
	$tax = array( 'relation' => 'AND' );
	if ( ! empty( $args['tax_query'] ) ) {
		$tax[] = $args['tax_query'];
	}
	foreach ( atmocare_shop_groups() as $key => $group ) {
		if ( ! empty( $state[ $key ] ) ) {
			$tax[] = array( 'taxonomy' => $group['taxonomy'], 'field' => 'slug', 'terms' => $state[ $key ], 'operator' => 'IN' );
		}
	}
	$args['tax_query'] = $tax;
	$show = $state['show'] ?? array();
	$badges = array_values( array_intersect( $show, array( 'best', 'new' ) ) );
	$badges = array_map( static fn( $badge ) => 'best' === $badge ? 'bestseller' : $badge, $badges );
	$badge_query = array( 'key' => 'product_badge', 'value' => $badges, 'compare' => 'IN' );
	if ( in_array( 'sale', $show, true ) ) {
		$ids = array_map( 'absint', wc_get_product_ids_on_sale() );
		if ( $badges ) {
			// Only mixed Sale/Badge selections need an ID union. Fetch IDs, never product objects.
			static $badge_ids = array();
			$key = implode( ',', $badges );
			if ( ! isset( $badge_ids[ $key ] ) ) {
				$badge_ids[ $key ] = get_posts( array( 'post_type' => 'product', 'post_status' => 'publish', 'fields' => 'ids', 'posts_per_page' => -1, 'no_found_rows' => true, 'meta_query' => array( $badge_query ) ) );
			}
			$ids = array_merge( $ids, $badge_ids[ $key ] );
		}
		$ids = array_unique( $ids );
		$args['post__in'] = ! empty( $args['post__in'] ) ? array_values( array_intersect( $args['post__in'], $ids ) ) : array_values( $ids );
		$args['post__in'] = $args['post__in'] ?: array( 0 ); // An empty IN array means all products in WP_Query.
	} elseif ( $badges ) {
		$meta = array( 'relation' => 'AND', $badge_query );
		if ( ! empty( $args['meta_query'] ) ) {
			$meta[] = $args['meta_query'];
		}
		$args['meta_query'] = $meta;
	}
	return $args;
}

add_action( 'woocommerce_product_query', function ( WP_Query $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! ( $query->is_post_type_archive( 'product' ) || $query->is_tax( 'product_cat' ) ) ) {
		return;
	}
	$base = array();
	foreach ( array( 'tax_query', 'meta_query', 'post__in', 'post__not_in', 'product_cat', 'taxonomy', 'term', 's' ) as $key ) {
		$base[ $key ] = $query->get( $key );
	}
	$query->set( 'atmocare_shop_base', $base );
	foreach ( atmocare_shop_filter_args( $base, atmocare_shop_state() ) as $key => $value ) {
		$query->set( $key, $value );
	}
	$query->set( 'posts_per_page', 12 );
} );

/** Bounded existence query: options narrow against other groups, never their own group. */
function atmocare_shop_option_available( string $group, string $value ): bool {
	static $known = array(); // An attribute can be listed under more than one category.
	$state = atmocare_shop_state();
	$state[ $group ] = array( $value );
	return $known[ $group . '|' . $value ] ??= atmocare_shop_has_products( $state );
}

/** Whether the current list would show anything with this filter state, optionally inside one category. */
function atmocare_shop_has_products( array $state, int $category = 0 ): bool {
	global $wp_query;
	$args = atmocare_shop_filter_args( (array) $wp_query->get( 'atmocare_shop_base' ), $state );
	if ( $category ) {
		$args['tax_query'][] = array( 'taxonomy' => 'product_cat', 'terms' => $category ); // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	$args = array_merge( $args, array( 'post_type' => 'product', 'post_status' => 'publish', 'fields' => 'ids', 'posts_per_page' => 1, 'no_found_rows' => true, 'orderby' => 'none', 'update_post_meta_cache' => false, 'update_post_term_cache' => false, 'atmocare_shop_facet' => true ) );
	return (bool) ( new WP_Query( $args ) )->posts;
}

// Reuse native price/tax handling for the bounded facet queries after the main loop query has finished.
add_filter( 'woocommerce_enable_post_clause_filtering', function ( $enabled, WP_Query $query ) {
	return $query->get( 'atmocare_shop_facet' ) ? true : $enabled;
}, 10, 2 );
add_filter( 'posts_clauses', function ( array $clauses, WP_Query $query ): array {
	if ( $query->get( 'atmocare_shop_facet' ) && false === has_filter( 'posts_clauses', array( WC()->query, 'product_query_post_clauses' ) ) ) {
		return WC()->query->price_filter_post_clauses( $clauses, $query );
	}
	return $clauses;
}, 20, 2 );

// Retain the approved bag icon while WooCommerce owns the link and its attributes.
add_filter( 'woocommerce_loop_add_to_cart_link', function ( string $html, WC_Product $product, array $args ): string {
	if ( str_contains( $args['class'] ?? '', 'shop-card__cart' ) ) {
		return preg_replace( '/(<a\b[^>]*>)/', '$1' . atmocare_icon( 'i-bag', 'icon icon--sm' ), $html, 1 );
	}
	return $html;
}, 10, 3 );

/** Search words of a product search; '' on the normal shop and category pages. */
function atmocare_shop_search(): string {
	return is_search() ? trim( (string) get_search_query( false ) ) : '';
}

/** Canonical archive URL also preserves plain-permalink routing. A product search stays part of it unless $search is false. */
function atmocare_shop_base_url( bool $search = true ): string {
	if ( $search && '' !== atmocare_shop_search() ) {
		return add_query_arg( array( 's' => rawurlencode( atmocare_shop_search() ), 'post_type' => 'product' ), wc_get_page_permalink( 'shop' ) );
	}
	$term = get_queried_object();
	if ( is_product_category() && $term instanceof WP_Term ) {
		$url = get_term_link( $term );
		if ( ! is_wp_error( $url ) ) {
			return $url;
		}
	}
	return wc_get_page_permalink( 'shop' );
}

function atmocare_shop_url( ?array $state = null, bool $search = true ): string {
	$state = $state ?? atmocare_shop_state();
	$args = array();
	foreach ( $state as $key => $value ) {
		if ( is_array( $value ) ) {
			$value = implode( ',', $value );
		}
		if ( null !== $value && '' !== $value ) {
			$args[ $key ] = $value;
		}
	}
	return add_query_arg( $args, atmocare_shop_base_url( $search ) );
}

/** Dynamic range ceiling; no catalog IDs or prices are embedded in the UI. */
function atmocare_shop_price_ceiling(): float {
	global $wpdb;
	$max = (float) $wpdb->get_var( $wpdb->prepare( "SELECT MAX(prices.max_price) FROM {$wpdb->wc_product_meta_lookup} prices INNER JOIN {$wpdb->posts} p ON p.ID = prices.product_id WHERE p.post_type = %s AND p.post_status = %s", 'product', 'publish' ) );
	if ( wc_tax_enabled() && 'incl' === get_option( 'woocommerce_tax_display_shop' ) && ! wc_prices_include_tax() ) {
		$max += WC_Tax::get_tax_total( WC_Tax::calc_exclusive_tax( $max, WC_Tax::get_rates( apply_filters( 'woocommerce_price_filter_widget_tax_class', '' ) ) ) );
	}
	$state = atmocare_shop_state();
	return max( 50, ceil( max( $max, (float) $state['min_price'], (float) $state['max_price'] ) / 50 ) * 50 );
}

add_action( 'wp_enqueue_scripts', function () {
	// The card is shared with home and related loops, so its small WP adjustments and native cart handler are shared too.
	wp_enqueue_style( 'atmocare-shop', get_theme_file_uri( 'assets/css/shop.css' ), array( 'atmocare' ), atmocare_asset_version( 'assets/css/shop.css' ) );
	wp_enqueue_script( 'wc-add-to-cart' );
	if ( is_shop() || is_product_category() ) {
		wp_enqueue_script( 'atmocare-shop', get_theme_file_uri( 'assets/js/shop.js' ), array( 'atmocare-main' ), atmocare_asset_version( 'assets/js/shop.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	}
} );

/** Page/section visibility uses the existing helper; unsaved toggles remain visible. */
add_action( 'template_redirect', function () {
	if ( ! ( is_shop() || is_product_category() ) ) {
		return;
	}
	$context = is_product_category() ? 'term_' . get_queried_object_id() : wc_get_page_id( 'shop' );
	if ( ! atmocare_is_visible( 'page_visible', $context ) ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
} );
