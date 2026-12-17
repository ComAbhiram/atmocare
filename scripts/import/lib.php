<?php
/**
 * Shared helpers for the idempotent content importers. Run only through WP-CLI:
 *   bash scripts/wp.sh eval-file scripts/import/<file>.php
 * Every helper matches existing content first (slug, source path, menu name) so re-running updates instead of duplicating.
 */

defined( 'WP_CLI' ) || exit;

const ATMO_SRC = __DIR__ . '/../../source/Atmocare-main/';

require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

/**
 * Import a file from the approved HTML into the Media Library once; returns the attachment ID (0 on failure).
 *
 * @param string $relative Path relative to source/Atmocare-main/ (e.g. assets/img/brand/logo-header.png).
 * @param string $alt      Alt text ('' for decorative).
 */
function atmo_media( string $relative, string $alt = '' ): int {
	$relative = ltrim( str_replace( '\\', '/', $relative ), '/' );
	$existing = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'fields'      => 'ids',
			'numberposts' => 1,
			'meta_key'    => '_atmocare_source', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => $relative, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	if ( $existing ) {
		return (int) $existing[0];
	}
	$file = realpath( ATMO_SRC . $relative );
	if ( ! $file || ! is_readable( $file ) ) {
		WP_CLI::warning( "Missing source file: {$relative}" );
		return 0;
	}
	$tmp = wp_tempnam( basename( $file ) );
	copy( $file, $tmp );
	$id = media_handle_sideload( array( 'name' => basename( $file ), 'tmp_name' => $tmp ), 0 );
	if ( is_wp_error( $id ) ) {
		WP_CLI::warning( "{$relative}: " . $id->get_error_message() );
		return 0;
	}
	update_post_meta( $id, '_atmocare_source', $relative );
	if ( '' !== $alt ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	}
	return (int) $id;
}

/**
 * Create or update a page by slug. Content is only written when the page is created, so editor changes survive re-runs.
 *
 * @param string $slug     Page slug.
 * @param string $title    Title.
 * @param string $template Page template file ('' for default).
 * @param string $content  Initial content.
 */
function atmo_page( string $slug, string $title, string $template = '', string $content = '' ): int {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		$id = $page->ID;
	} else {
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_name'    => $slug,
				'post_title'   => $title,
				'post_content' => $content,
			)
		);
	}
	if ( $template ) {
		update_post_meta( $id, '_wp_page_template', $template );
	}
	return (int) $id;
}

/**
 * Create or replace a menu and assign it to a location. Items: [title, url] or [title, 'page:slug'] or [title, 'cat:slug'].
 *
 * @param string $location Theme location.
 * @param string $name     Menu name.
 * @param array  $items    Menu items.
 * @param bool   $replace  Rebuild items even when the menu exists (default: keep editor changes).
 */
function atmo_menu( string $location, string $name, array $items, bool $replace = false ): int {
	$menu = wp_get_nav_menu_object( $name );
	$id   = $menu ? (int) $menu->term_id : (int) wp_create_nav_menu( $name );
	if ( ! $menu || $replace ) {
		foreach ( (array) wp_get_nav_menu_items( $id ) as $old ) {
			wp_delete_post( $old->ID, true );
		}
		foreach ( $items as $i => [ $title, $target ] ) {
			$args = array( 'menu-item-title' => $title, 'menu-item-status' => 'publish', 'menu-item-position' => $i + 1 );
			if ( str_starts_with( $target, 'page:' ) ) {
				$page = get_page_by_path( substr( $target, 5 ) );
				$args += $page ? array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $page->ID ) : array( 'menu-item-type' => 'custom', 'menu-item-url' => home_url( '/' ) );
			} elseif ( str_starts_with( $target, 'cat:' ) ) {
				$term  = get_term_by( 'slug', substr( $target, 4 ), 'product_cat' );
				$args += $term ? array( 'menu-item-type' => 'taxonomy', 'menu-item-object' => 'product_cat', 'menu-item-object-id' => $term->term_id ) : array( 'menu-item-type' => 'custom', 'menu-item-url' => home_url( '/' ) );
			} else {
				$args += array( 'menu-item-type' => 'custom', 'menu-item-url' => $target );
			}
			wp_update_nav_menu_item( $id, 0, $args );
		}
	}
	$locations              = get_theme_mod( 'nav_menu_locations', array() );
	$locations[ $location ] = $id;
	set_theme_mod( 'nav_menu_locations', $locations );
	return $id;
}

/**
 * Set an SCF field only when it has never been saved, so editor changes survive re-runs.
 *
 * @param string     $name    Field name.
 * @param mixed      $value   Value.
 * @param int|string $post_id Post ID or 'option'.
 */
function atmo_field( string $name, $value, $post_id ): void {
	$current = 'option' === $post_id ? get_option( "options_{$name}", null ) : get_post_meta( (int) $post_id, $name, true );
	if ( null === $current || '' === $current || false === $current ) {
		update_field( $name, $value, $post_id );
	}
}

/**
 * Map an HTML href from the approved site to its WordPress URL. Unknown hrefs are returned unchanged.
 *
 * @param string $href Href as written in the HTML.
 */
function atmo_url( string $href ): string {
	if ( '' === $href || '#' === $href[0] || preg_match( '#^(https?:|mailto:|tel:)#', $href ) ) {
		return $href;
	}
	$parts = wp_parse_url( $href );
	$file  = basename( $parts['path'] ?? '' );
	parse_str( $parts['query'] ?? '', $q );
	$cats = array( 'diffusers' => 'scent-solutions', 'oils' => 'aromatic-oils' );
	if ( 'shop.html' === $file ) {
		if ( isset( $q['category'], $cats[ $q['category'] ] ) ) {
			return (string) get_term_link( $cats[ $q['category'] ], 'product_cat' );
		}
		return add_query_arg( array_intersect_key( $q, array_flip( array( 'show' ) ) ), wc_get_page_permalink( 'shop' ) );
	}
	if ( 'index.html' === $file ) {
		return home_url( '/' );
	}
	if ( 'blog.html' === $file ) {
		return (string) get_permalink( (int) get_option( 'page_for_posts' ) );
	}
	if ( 'blog-detail.html' === $file && ! empty( $q['slug'] ) ) {
		return home_url( '/' . sanitize_title( $q['slug'] ) . '/' );
	}
	if ( str_starts_with( $file, 'product-' ) ) {
		return home_url( '/product/' . substr( $file, 8, -5 ) . '/' );
	}
	$page = get_page_by_path( basename( $file, '.html' ) );
	return $page ? (string) get_permalink( $page ) : $href;
}

/** SCF link value from an <a> element. */
function atmo_link( ?DOMElement $a ): array {
	return $a ? array( 'url' => atmo_url( $a->getAttribute( 'href' ) ), 'title' => trim( preg_replace( '/\s+/', ' ', $a->textContent ) ), 'target' => '' ) : array();
}

/** Load an HTML file of the approved site into an XPath helper. */
function atmo_xpath( string $file ): DOMXPath {
	$doc = new DOMDocument();
	libxml_use_internal_errors( true );
	$doc->loadHTML( '<?xml encoding="utf-8"?>' . file_get_contents( ATMO_SRC . $file ) );
	libxml_clear_errors();
	return new DOMXPath( $doc );
}

/** Trimmed, whitespace-collapsed text of the first node matching $query (relative to $context). */
function atmo_text( DOMXPath $x, string $query, ?DOMNode $context = null ): string {
	$n = $x->query( $query, $context )->item( 0 );
	return $n ? trim( preg_replace( '/\s+/u', ' ', $n->textContent ) ) : '';
}

/** First node matching $query. */
function atmo_node( DOMXPath $x, string $query, ?DOMNode $context = null ): ?DOMElement {
	$n = $x->query( $query, $context )->item( 0 );
	return $n instanceof DOMElement ? $n : null;
}

/** XPath class test. */
function atmo_cls( string $class ): string {
	return "contains(concat(' ', normalize-space(@class), ' '), ' {$class} ')";
}

/** Product ID for an approved-HTML product URL (product-<slug>.html), any status. */
function atmo_product_id( string $href ): int {
	$p = get_posts( array( 'post_type' => 'product', 'post_status' => 'any', 'fields' => 'ids', 'numberposts' => 1, 'meta_key' => '_atmocare_source', 'meta_value' => 'html:' . basename( $href ) ) ); // phpcs:ignore
	return $p ? (int) $p[0] : 0;
}

/** Prefill the closing banner fields from a page's .final-cta. */
function atmo_cta( DOMXPath $x, $post_id ): void {
	$cta = atmo_node( $x, '//section[' . atmo_cls( 'final-cta' ) . ']' );
	if ( ! $cta ) {
		return;
	}
	$img = atmo_node( $x, './/img', $cta );
	atmo_field( 'cta_image', $img ? atmo_media( $img->getAttribute( 'src' ) ) : 0, $post_id );
	atmo_field( 'cta_eyebrow', atmo_text( $x, './/*[' . atmo_cls( 'section-heading__eyebrow' ) . ']', $cta ), $post_id );
	atmo_field( 'cta_title', atmo_text( $x, './/h2', $cta ), $post_id );
	atmo_field( 'cta_text', atmo_text( $x, './/*[' . atmo_cls( 'section-heading__text' ) . ']', $cta ), $post_id );
	$links = $x->query( './/a[' . atmo_cls( 'btn' ) . ']', $cta );
	if ( 1 === $links->length ) {
		atmo_field( 'cta_button_primary', atmo_link( $links->item( 0 ) ), $post_id );
	} else {
		atmo_field( 'cta_button_primary', atmo_link( $links->item( 0 ) ), $post_id );
		atmo_field( 'cta_button_secondary', atmo_link( $links->item( 1 ) ), $post_id );
	}
}
