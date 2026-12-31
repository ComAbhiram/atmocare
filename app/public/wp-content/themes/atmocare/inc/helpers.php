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
 * Photo of a banner or introduction, or a stand-in while none is set, so the layout never shows an empty box (QA #79).
 * Banners borrow the Shop page banner; other photos use the store's placeholder picture.
 *
 * @param mixed  $value  Image field value.
 * @param string $size   Image size.
 * @param array  $attr   Image attributes.
 * @param bool   $banner Whether this is a page banner.
 */
function atmocare_image_or_default( $value, string $size, array $attr, bool $banner = false ): string {
	$image = atmocare_image( $value, $size, $attr );
	if ( $image || ! function_exists( 'wc_get_page_id' ) ) {
		return $image;
	}
	return $banner
		? atmocare_image( atmocare_field( 'banner_image', wc_get_page_id( 'shop' ) ), $size, $attr )
		: atmocare_image( (int) get_option( 'woocommerce_placeholder_image', 0 ), $size, array( 'alt' => '' ) + $attr );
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

/**
 * Print a button link from an SCF link value; prints nothing when the link is empty.
 *
 * @param mixed  $value SCF link array.
 * @param string $class Button classes, e.g. 'btn btn--brand'.
 * @param bool   $arrow Append the arrow icon.
 */
function atmocare_button( $value, string $class = 'btn btn--primary', bool $arrow = true ): void {
	$link = atmocare_link( $value );
	if ( ! $link || '' === $link['title'] ) {
		return;
	}
	printf(
		'<a class="%s" %s>%s%s</a>',
		esc_attr( $class ),
		atmocare_link_attrs( $link ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper.
		esc_html( $link['title'] ),
		$arrow ? ' ' . atmocare_icon( 'i-arrow', 'icon icon--sm' ) : '' // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	);
}

/**
 * Print the standard section heading (eyebrow, title, text) when it has a title.
 *
 * @param string $prefix  Field prefix, e.g. 'best' reads best_eyebrow, best_title, best_text.
 * @param string $id      ID for the heading element (referenced by aria-labelledby).
 * @param string $class   Extra classes on .section-heading.
 * @param mixed  $post_id Field source (post ID or 'option').
 * @param string $title_class Extra classes on the h2.
 * @param string $hl_class    Class on the optional {prefix}_highlight span appended to the title.
 */
function atmocare_section_heading( string $prefix, string $id, string $class = '', $post_id = false, string $title_class = '', string $hl_class = '' ): void {
	$title = atmocare_text( "{$prefix}_title", $post_id );
	if ( '' === $title ) {
		return;
	}
	$eyebrow = atmocare_text( "{$prefix}_eyebrow", $post_id );
	$text    = atmocare_text( "{$prefix}_text", $post_id );
	?>
	<div class="section-heading <?php echo esc_attr( $class ); ?>">
		<?php if ( $eyebrow ) : ?>
			<span class="section-heading__eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
		<?php endif; ?>
		<?php $highlight = atmocare_text( "{$prefix}_highlight", $post_id ); ?>
		<h2 class="section-heading__title <?php echo esc_attr( $title_class ); ?>" id="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $title ); ?><?php if ( $highlight ) : ?> <span<?php echo $hl_class ? ' class="' . esc_attr( $hl_class ) . '"' : ''; ?>><?php echo esc_html( $highlight ); ?></span><?php endif; ?></h2>
		<?php if ( $text ) : ?>
			<p class="section-heading__text"><?php echo esc_html( $text ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Descriptive product card title for diffusers and oils: name + size or collection + type, built from the "Product line"
 * field. "Mistral" with "Scent Diffuser · Lobby" gives "Mistral Lobby Scent Diffuser". Other products keep their name.
 *
 * @param string $name Product name.
 * @param string $line Product line, "type · size".
 */
function atmocare_card_title( string $name, string $line ): string {
	$parts = array_map( 'trim', explode( '·', $line, 2 ) );
	$type  = preg_replace( array( '/^Aromatic Oils?$/i', '/Diffusers$/i' ), array( 'Aroma Oil', 'Diffuser' ), $parts[0] );
	if ( ! preg_match( '/(Diffuser|Aroma Oil)$/i', $type ) || false !== stripos( $name, $type ) ) {
		return $name;
	}
	$size = str_ireplace( array( ' Collection', ' and ' ), array( '', ' & ' ), $parts[1] ?? '' );
	return implode( ' ', array_filter( array( $name, $size, $type ) ) );
}

/**
 * Render product cards (the shared WooCommerce card) for a list of product IDs, skipping anything not published.
 *
 * @param int[] $ids Product IDs in display order.
 * @return string[] Card HTML, one per visible product.
 */
function atmocare_product_cards( array $ids ): array {
	if ( ! function_exists( 'wc_get_product' ) ) {
		return array();
	}
	$cards = array();
	foreach ( $ids as $id ) {
		$product = wc_get_product( $id );
		if ( ! $product || 'publish' !== $product->get_status() || ! $product->is_visible() ) {
			continue;
		}
		$GLOBALS['post']    = get_post( $product->get_id() ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		$GLOBALS['product'] = $product; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		setup_postdata( $GLOBALS['post'] );
		ob_start();
		wc_get_template( 'content-product.php' );
		$cards[] = ob_get_clean();
	}
	wp_reset_postdata();
	return $cards;
}
