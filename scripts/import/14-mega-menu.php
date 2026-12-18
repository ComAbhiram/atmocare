<?php
/**
 * Main menu: replace the Scent Solutions / Aromatic Oils links with one "Shop by Category" item (CSS class
 * mega-categories), which the theme draws as the mega menu (approved Q10). Idempotent.
 * Run: bash scripts/wp.sh eval-file scripts/import/14-mega-menu.php
 *
 * @package Atmocare
 */

require __DIR__ . '/lib.php';

// Menu images: the approved HTML's own category photos (index.html category cards). Fills only empty fields.
foreach ( array( 'scent-solutions' => 'assets/img/stock/cat-scent-solutions-aura.jpg', 'aromatic-oils' => 'assets/img/stock/cat-aromatic-oils.jpg' ) as $slug => $src ) {
	$term = get_term_by( 'slug', $slug, 'product_cat' );
	if ( $term ) {
		atmo_field( 'menu_image', atmo_media( $src ), 'term_' . $term->term_id );
	}
}

$locations = get_nav_menu_locations();
$menu_id   = (int) ( $locations['primary'] ?? 0 );
if ( ! $menu_id ) {
	WP_CLI::error( 'No menu assigned to the primary location.' );
}
$items = wp_get_nav_menu_items( $menu_id );
foreach ( $items as $item ) {
	if ( in_array( 'mega-categories', (array) $item->classes, true ) ) {
		WP_CLI::success( 'Mega menu item already present.' );
		return;
	}
}
$position = 0;
foreach ( $items as $item ) {
	if ( 'taxonomy' === $item->type && 'product_cat' === $item->object && ! $item->menu_item_parent ) {
		$position = $position ?: (int) $item->menu_order;
		wp_delete_post( $item->ID, true );
	}
}
wp_update_nav_menu_item(
	$menu_id,
	0,
	array(
		'menu-item-title'    => 'Shop by Category',
		'menu-item-url'      => wc_get_page_permalink( 'shop' ),
		'menu-item-type'     => 'custom',
		'menu-item-classes'  => 'mega-categories',
		'menu-item-status'   => 'publish',
		'menu-item-position' => $position ?: 2,
	)
);
WP_CLI::success( 'Shop by Category item added at position ' . ( $position ?: 2 ) . '.' );
