<?php
/**
 * Shared template helpers: guarded field access, visibility, images, links and phone numbers.
 * Every template reads SCF data through these so a missing field plugin never causes a fatal error.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Read an SCF field (or options-page field with $post_id = 'option'). Returns null when SCF is unavailable.
 *
 * @param string          $name    Field name.
 * @param int|string|bool $post_id Post ID, 'option', term string, or false for the current post.
 * @return mixed
 */
function atmocare_field( string $name, $post_id = false ) {
	if ( ! function_exists( 'get_field' ) ) {
		return null;
	}
	return get_field( $name, $post_id );
}

/**
 * Read a text field as a trimmed string ('' when empty or not a scalar).
 *
 * @param string          $name    Field name.
 * @param int|string|bool $post_id See atmocare_field().
 */
function atmocare_text( string $name, $post_id = false ): string {
	$value = atmocare_field( $name, $post_id );
	return is_scalar( $value ) ? trim( (string) $value ) : '';
}

/**
 * Section or page visibility toggle. A missing or never-saved value means visible (Document 02).
 *
 * @param string          $toggle  Toggle field name, e.g. 'hero_visible' or 'page_visible'.
 * @param int|string|bool $post_id See atmocare_field().
 */
function atmocare_is_visible( string $toggle, $post_id = false ): bool {
	$value = atmocare_field( $toggle, $post_id );
	if ( null === $value || '' === $value ) {
		return true;
	}
	return rest_sanitize_boolean( $value );
}

/**
 * Valid image attachment ID or 0.
 *
 * @param mixed $value Field value (ID, array from an older return format, or empty).
 */
function atmocare_image_id( $value ): int {
	if ( is_array( $value ) ) {
		$value = $value['ID'] ?? $value['id'] ?? 0;
	}
	$id = absint( $value );
	return ( $id && wp_attachment_is_image( $id ) ) ? $id : 0;
}

/**
 * Render an image field. Returns '' for an empty or deleted attachment, so callers can skip the wrapper.
 *
 * @param mixed  $value Field value.
 * @param string $size  Registered image size.
 * @param array  $attr  Extra attributes (class, loading, sizes, alt …).
 */
function atmocare_image( $value, string $size = 'large', array $attr = array() ): string {
	$id = atmocare_image_id( $value );
	return $id ? wp_get_attachment_image( $id, $size, false, $attr ) : '';
}

/**
 * Normalise an SCF Link field. Returns null when there is no URL; the label may be ''.
 *
 * @param mixed $link Link field value.
 * @return array{url:string,title:string,target:string}|null
 */
function atmocare_link( $link ): ?array {
	if ( ! is_array( $link ) || empty( $link['url'] ) ) {
		return null;
	}
	return array(
		'url'    => (string) $link['url'],
		'title'  => trim( (string) ( $link['title'] ?? '' ) ),
		'target' => '_blank' === ( $link['target'] ?? '' ) ? '_blank' : '',
	);
}

/**
 * Attributes for an <a> built from atmocare_link(): href, and target/rel for new tabs. Already escaped.
 *
 * @param array $link Normalised link.
 */
function atmocare_link_attrs( array $link ): string {
	$attrs = sprintf( 'href="%s"', esc_url( $link['url'] ) );
	if ( '_blank' === $link['target'] ) {
		$attrs .= ' target="_blank" rel="noopener"';
	}
	return $attrs;
}

/**
 * tel: URL from a displayed phone number ("+971 4 256 52 44" → "tel:+97142565244").
 *
 * @param string $number Display number.
 */
function atmocare_tel_url( string $number ): string {
	$digits = preg_replace( '/[^0-9+]/', '', $number );
	return $digits ? 'tel:' . $digits : '';
}

/**
 * Inline SVG icon from the theme sprite (template-parts/header/sprite.php).
 *
 * @param string $id    Symbol id without '#', e.g. 'i-search'.
 * @param string $class Extra class on the svg.
 */
function atmocare_icon( string $id, string $class = 'icon' ): string {
	return sprintf( '<svg class="%s" aria-hidden="true" focusable="false"><use href="#%s"/></svg>', esc_attr( $class ), esc_attr( $id ) );
}

/**
 * Page-level visibility: a hidden page returns the normal 404 to visitors; editors can still preview it.
 */
add_action(
	'template_redirect',
	function () {
		if ( ! is_singular() || is_preview() ) {
			return;
		}
		$post_id = get_queried_object_id();
		if ( $post_id && ! atmocare_is_visible( 'page_visible', $post_id ) && ! current_user_can( 'edit_post', $post_id ) ) {
			global $wp_query;
			$wp_query->set_404();
			status_header( 404 );
			nocache_headers();
		}
	}
);

/**
 * Hidden pages are left out of theme menus, search and the core sitemap.
 */
function atmocare_hidden_page_ids(): array {
	static $ids = null;
	if ( null === $ids ) {
		$ids = get_posts(
			array(
				'post_type'      => 'any',
				'post_status'    => 'publish',
				'fields'         => 'ids',
				'posts_per_page' => 200, // ponytail: bounded; hidden pages are a handful. Raise if that changes.
				'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					array(
						'key'   => 'page_visible',
						'value' => '0',
					),
				),
			)
		);
	}
	return $ids;
}

add_filter(
	'wp_nav_menu_objects',
	function ( array $items ): array {
		$hidden = atmocare_hidden_page_ids();
		return $hidden ? array_values( array_filter( $items, fn( $item ) => ! ( 'post_type' === $item->type && in_array( (int) $item->object_id, $hidden, true ) ) ) ) : $items;
	}
);

add_action(
	'pre_get_posts',
	function ( WP_Query $query ) {
		if ( ! is_admin() && $query->is_main_query() && $query->is_search() ) {
			$hidden = atmocare_hidden_page_ids();
			if ( $hidden ) {
				$query->set( 'post__not_in', array_merge( (array) $query->get( 'post__not_in' ), $hidden ) );
			}
		}
	}
);

add_filter(
	'wp_sitemaps_posts_query_args',
	function ( array $args ): array {
		$hidden = atmocare_hidden_page_ids();
		if ( $hidden ) {
			$args['post__not_in'] = array_merge( $args['post__not_in'] ?? array(), $hidden );
		}
		return $args;
	}
);
