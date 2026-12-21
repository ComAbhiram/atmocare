<?php
/**
 * Menu data for templates. Menus are rendered with the approved HTML markup instead of wp_nav_menu()'s
 * default list classes, so the existing CSS applies unchanged.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Links of a footer list (Theme Settings > Footer), in the shape of atmocare_menu_items().
 *
 * @param string $name Repeater field: footer_quick_links, footer_products_links or footer_legal_links.
 */
function atmocare_footer_links( string $name ): array {
	$path = (string) strtok( (string) wp_unslash( $_SERVER['REQUEST_URI'] ?? '/' ), '?' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- only compared.
	$here = untrailingslashit( preg_replace( '~^(https?://[^/]+).*$~', '$1', home_url() ) . $path );
	$out = array();
	foreach ( (array) atmocare_field( $name, 'option' ) as $row ) {
		$link = is_array( $row ) ? atmocare_link( $row['link'] ?? '' ) : null;
		if ( ! $link || '' === $link['title'] ) {
			continue;
		}
		$out[] = array(
			'title'   => $link['title'],
			'url'     => $link['url'],
			'current' => untrailingslashit( $link['url'] ) === $here,
			'target'  => $link['target'],
			'classes' => array(),
		);
	}
	return $out;
}

/**
 * Top-level items of the menu assigned to a location, with current-page state resolved.
 *
 * @param string $location Theme menu location.
 * @return array<int, array{title:string,url:string,current:bool,target:string,classes:array}>
 */
function atmocare_menu_items( string $location ): array {
	$footer = array( 'footer_quick' => 'footer_quick_links', 'footer_products' => 'footer_products_links', 'legal' => 'footer_legal_links' );
	if ( isset( $footer[ $location ] ) && false !== get_option( 'options_' . $footer[ $location ] ) ) {
		return atmocare_footer_links( $footer[ $location ] );
	}
	// Footer links that were never saved on the Footer screen still come from the menus used before it existed.
	$locations = get_nav_menu_locations();
	if ( empty( $locations[ $location ] ) ) {
		return array();
	}
	$items = wp_get_nav_menu_items( $locations[ $location ], array( 'update_post_term_cache' => false ) );
	if ( ! $items ) {
		return array();
	}
	_wp_menu_item_classes_by_context( $items );
	$items = apply_filters( 'wp_nav_menu_objects', $items, (object) array( 'theme_location' => $location ) );

	$out = array();
	foreach ( $items as $item ) {
		if ( (int) $item->menu_item_parent ) {
			continue; // These menus are flat in the approved design.
		}
		$out[] = array(
			'title'   => (string) $item->title,
			'url'     => (string) $item->url,
			'current' => in_array( 'current-menu-item', (array) $item->classes, true ),
			'target'  => '_blank' === $item->target ? '_blank' : '',
			'classes' => array_filter( (array) $item->classes ),
			'page'    => 'page' === $item->object ? (int) $item->object_id : 0,
		);
	}
	return 'primary' === $location ? atmocare_services_menu( $out ) : $out;
}

/**
 * Print one <a> for a menu item (escaped).
 *
 * @param array $item From atmocare_menu_items().
 */
function atmocare_menu_link( array $item ): void {
	printf(
		'<a href="%s"%s%s>%s</a>',
		esc_url( $item['url'] ),
		$item['current'] ? ' aria-current="page"' : '',
		'_blank' === $item['target'] ? ' target="_blank" rel="noopener"' : '',
		esc_html( $item['title'] )
	);
}

/**
 * Print a menu as <li><a></a></li> items.
 *
 * @param string $location Theme menu location.
 */
function atmocare_menu_list( string $location, string $context = 'desktop' ): void {
	foreach ( atmocare_menu_items( $location ) as $item ) {
		if ( function_exists( 'atmocare_is_mega_item' ) && atmocare_is_mega_item( $item ) ) {
			'mobile' === $context ? atmocare_mega_menu_mobile( $item ) : atmocare_mega_menu_desktop( $item );
			continue;
		}
		if ( ! empty( $item['children'] ) ) {
			atmocare_services_menu_item( $item, $context );
			continue;
		}
		echo '<li>';
		atmocare_menu_link( $item );
		echo '</li>';
	}
}
