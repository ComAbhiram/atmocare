<?php
/**
 * Page sections as SCF blocks: every section of a page is one block in the block editor, showing the section as it
 * looks on the site, with its SCF fields in the sidebar and in the full-width "Edit section" panel.
 *
 * Values are stored as normal post meta (usePostMeta), under the same field names and keys as before, so the front-end
 * templates read them with atmocare_field() and nothing had to be migrated. The blocks are the editing view only:
 * they print nothing on the front end, and the templates keep the approved section order.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the sections of one page (or page template) as blocks. Every tab field in $fields starts a new section.
 *
 * @param array $page   'key' (field-group key prefix), 'location' (SCF location rules of the page), optional 'order'
 *                      (lower = higher up the page) and 'section' (tab field used when $fields has no tabs).
 * @param array $fields Flat field list; tab fields come from atmocare_f_tab().
 */
function atmocare_page_blocks( array $page, array $fields ): void {
	$sections = array();
	if ( isset( $page['section'] ) ) {
		array_unshift( $fields, $page['section'] );
	}
	foreach ( $fields as $field ) {
		if ( 'tab' === $field['type'] ) {
			$sections[] = array( 'tab' => $field, 'fields' => array() );
		} else {
			$sections[ count( $sections ) - 1 ]['fields'][] = $field;
		}
	}

	foreach ( $sections as $section ) {
		$slug  = str_replace( '_', '-', preg_replace( '/^group_atmo_/', '', $page['key'] ) . '-' . preg_replace( '/^tab_/', '', $section['tab']['name'] ) );
		$block = acf_register_block_type(
			array(
				'name'                        => $slug,
				'title'                       => $section['tab']['label'],
				'category'                    => 'atmocare',
				'icon'                        => 'cover-image',
				'post_types'                  => array( 'page' ),
				'parent'                      => array( 'core/post-content' ),
				'use_post_meta'               => true,
				'acf_block_version'           => 3,
				'expanded_editor_button_text' => __( 'Edit section', 'atmocare' ),
				'render_callback'             => 'atmocare_render_section_block',
				'supports'                    => array(
					'align'           => false,
					'anchor'          => false,
					'customClassName' => false,
					'html'            => false,
					'mode'            => false,
					'multiple'        => false,
					'reusable'        => false,
				),
			)
		);
		if ( ! $block ) {
			continue;
		}
		acf_add_local_field_group(
			array(
				'key'      => $page['key'] . '_' . preg_replace( '/^tab_/', '', $section['tab']['name'] ),
				'title'    => $section['tab']['label'],
				'location' => array( array( array( 'param' => 'block', 'operator' => '==', 'value' => $block['name'] ) ) ),
				'fields'   => $section['fields'],
			)
		);
		atmocare_section_blocks(
			array(
				'name'     => $block['name'],
				'title'    => $section['tab']['label'],
				'location' => $page['location'],
				'order'    => $page['order'] ?? 10,
				'part'     => $section['tab']['atmocare_part'] ?? '',
				'args'     => $section['tab']['atmocare_args'] ?? array(),
			)
		);
	}
}

/**
 * Registry of section blocks, keyed by block name. Pass a definition to add it.
 *
 * @param array|null $add Definition from atmocare_page_blocks().
 */
function atmocare_section_blocks( ?array $add = null ): array {
	static $blocks = array();
	if ( $add ) {
		$blocks[ $add['name'] ] = $add;
	}
	return $blocks;
}

/**
 * Names of the section blocks that belong to a page, top to bottom.
 *
 * @param WP_Post $post Page.
 */
function atmocare_page_section_names( WP_Post $post ): array {
	if ( 'page' !== $post->post_type || ! function_exists( 'acf_get_field_group_visibility' ) ) {
		return array();
	}
	$screen = array( 'post_id' => $post->ID, 'post_type' => 'page' );
	$mine   = array_filter( atmocare_section_blocks(), static fn( $b ) => acf_get_field_group_visibility( array( 'active' => true, 'location' => $b['location'] ), $screen ) );
	uasort( $mine, static fn( $a, $b ) => $a['order'] <=> $b['order'] ); // Stable: sections keep their order within a page.
	return array_keys( $mine );
}

/**
 * Editor preview of a section, rendered by its front-end template part with the values being edited.
 *
 * @param array  $block      Block settings and data.
 * @param string $content    Unused.
 * @param bool   $is_preview True in the editor.
 * @param int    $post_id    Page being edited.
 */
function atmocare_render_section_block( array $block, $content = '', $is_preview = false, $post_id = 0 ): void {
	if ( ! $is_preview ) {
		return;
	}
	$section = atmocare_section_blocks()[ $block['name'] ] ?? null;
	if ( ! $section ) {
		return;
	}
	// SCF 6.9 loses repeater rows here: values loaded from post meta arrive as nested rows under the field name, which
	// get_field() cannot read. Hand them back in the submitted-form format (field key => rows), which SCF does unpack.
	$values = array();
	foreach ( acf_get_block_fields( $block ) as $field ) {
		if ( '' !== $field['name'] && isset( $block['data'][ $field['name'] ] ) ) {
			$values[ $field['key'] ] = $block['data'][ $field['name'] ];
		}
	}
	if ( $values ) {
		acf_setup_meta( $values, $block['id'], true );
	}

	$html = '';
	if ( $section['part'] ) {
		// The preview must not add the site's scripts to the editor or change the page the editor is working on.
		$queue = array( wp_scripts()->queue, wp_styles()->queue, $GLOBALS['post'] ?? null );
		ob_start();
		get_template_part( $section['part'], null, $section['args'] + array( 'post_id' => $block['id'], 'page_id' => (int) $post_id, 'preview' => true ) );
		// SCF drops attributes without a value from previews, so "hidden" gets one; otherwise hidden messages would show.
		$tags = new WP_HTML_Tag_Processor( trim( (string) ob_get_clean() ) );
		while ( $tags->next_tag() ) {
			if ( true === $tags->get_attribute( 'hidden' ) ) {
				$tags->set_attribute( 'hidden', 'hidden' );
			}
		}
		$html = $tags->get_updated_html();
		[ wp_scripts()->queue, wp_styles()->queue, $GLOBALS['post'] ] = $queue;
	}
	echo '<div class="atmocare-preview"><p class="atmocare-preview__bar">' . esc_html( $section['title'] ) . '</p>';
	if ( '' === $html ) {
		echo '<p class="atmocare-preview__empty">' . esc_html( $section['part'] ? __( 'Not shown on the site: this section is switched off or has no content yet. Select it to edit its fields.', 'atmocare' ) : __( 'Select this section to edit its fields.', 'atmocare' ) ) . '</p>';
	} else {
		get_template_part( 'template-parts/header/sprite' ); // Icons used by the section.
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by the template part.
	}
	echo '</div>';
}

add_filter(
	'block_categories_all',
	static fn( array $categories ): array => array_merge( array( array( 'slug' => 'atmocare', 'title' => __( 'Page sections', 'atmocare' ) ) ), $categories )
);

/**
 * Attributes of one section block as the editor receives them.
 *
 * @param string $name  Block name.
 * @param array  $found Blocks stored in the page, keyed by block name.
 */
function atmocare_section_attrs( string $name, array $found ): array {
	return ( $found[ $name ]['attrs'] ?? array() ) + array(
		'name' => $name,
		'mode' => 'preview',
		'lock' => array( 'move' => true, 'remove' => true ),
	);
}

/**
 * The editor always opens with every section of the page, in order and locked in place (sections are switched off with
 * their own "Show" field). Only what the editor receives changes; the page itself is stored when someone saves it.
 */
add_filter(
	'rest_prepare_page',
	static function ( $response, WP_Post $post, WP_REST_Request $request ) {
		if ( 'edit' !== $request['context'] || ! isset( $response->data['content']['raw'] ) ) {
			return $response;
		}
		$names = atmocare_page_section_names( $post );
		if ( ! $names ) {
			return $response;
		}
		$blocks = parse_blocks( $response->data['content']['raw'] );
		$found  = array_column( $blocks, null, 'blockName' );
		$markup = array();
		foreach ( $names as $name ) {
			$markup[] = get_comment_delimited_block_content( $name, atmocare_section_attrs( $name, $found ), '' );
		}
		$rest = trim( serialize_blocks( array_filter( $blocks, static fn( $b ) => ! in_array( $b['blockName'], $names, true ) ) ) );
		$response->data['content']['raw'] = implode( "\n\n", array_filter( array_merge( $markup, array( $rest ) ) ) );
		return $response;
	},
	10,
	3
);

/**
 * Note above the editor for pages that show WooCommerce data: what is edited elsewhere, with links to it.
 *
 * @param int $post_id Page being edited.
 * @return array{text: string, links: array}|array{} Empty for other pages.
 */
function atmocare_editor_note( int $post_id ): array {
	if ( $post_id <= 0 || ! function_exists( 'wc_get_page_id' ) ) {
		return array();
	}
	$links = array(
		'products'   => array( __( 'Products', 'atmocare' ), 'edit.php?post_type=product' ),
		'categories' => array( __( 'Product categories', 'atmocare' ), 'edit-tags.php?taxonomy=product_cat&post_type=product' ),
		'filters'    => array( __( 'Attributes (filters)', 'atmocare' ), 'edit.php?post_type=product&page=product_attributes' ),
		'orders'     => array( __( 'Orders', 'atmocare' ), 'admin.php?page=wc-orders' ),
		'shipping'   => array( __( 'Shipping', 'atmocare' ), 'admin.php?page=wc-settings&tab=shipping' ),
		'payments'   => array( __( 'Payments', 'atmocare' ), 'admin.php?page=wc-settings&tab=checkout' ),
		'accounts'   => array( __( 'Account and privacy settings', 'atmocare' ), 'admin.php?page=wc-settings&tab=account' ),
		'coupons'    => array( __( 'Coupons', 'atmocare' ), 'edit.php?post_type=shop_coupon' ),
		'view'       => array( __( 'View the page', 'atmocare' ), '' ),
	);
	$notes = array(
		(int) get_option( 'page_on_front' ) => array( __( 'Product names, prices and photos on this page come from WooCommerce. Category pages are edited under Products > Categories.', 'atmocare' ), array( 'products', 'categories' ) ),
		wc_get_page_id( 'shop' )            => array( __( 'This page stores only the banner. The product grid comes from WooCommerce, and its filters from the categories and attributes.', 'atmocare' ), array( 'products', 'categories', 'filters' ) ),
		wc_get_page_id( 'cart' )            => array( __( 'WooCommerce fills this page with the visitor’s cart, so it cannot be previewed here. Keep the shortcode block.', 'atmocare' ), array( 'view', 'coupons', 'shipping' ) ),
		wc_get_page_id( 'checkout' )        => array( __( 'WooCommerce fills this page with the checkout, so it cannot be previewed here. Keep the shortcode block.', 'atmocare' ), array( 'payments', 'shipping', 'accounts', 'orders' ) ),
		wc_get_page_id( 'myaccount' )       => array( __( 'WooCommerce fills this page with the customer’s account, so it cannot be previewed here. Keep the shortcode block.', 'atmocare' ), array( 'view', 'accounts', 'orders' ) ),
	);
	if ( ! isset( $notes[ $post_id ] ) ) {
		return array();
	}
	return array(
		'text'  => $notes[ $post_id ][0],
		'links' => array_map( static fn( $k ) => array( 'label' => $links[ $k ][0], 'url' => $links[ $k ][1] ? admin_url( $links[ $k ][1] ) : get_permalink( $post_id ) ), $notes[ $post_id ][1] ),
	);
}

add_action(
	'enqueue_block_editor_assets',
	static function () {
		wp_enqueue_script( 'atmocare-editor-blocks', get_theme_file_uri( 'assets/js/editor-blocks.js' ), array( 'acf-input', 'wp-core-data', 'wp-data', 'wp-dom-ready', 'wp-editor', 'wp-element', 'wp-hooks', 'wp-notices', 'wp-preferences' ), atmocare_asset_version( 'assets/js/editor-blocks.js' ), true );
		$note = atmocare_editor_note( (int) get_the_ID() );
		if ( $note ) {
			wp_add_inline_script( 'atmocare-editor-blocks', 'window.atmocareEditorNote = ' . wp_json_encode( $note ) . ';', 'before' );
		}
		// The settings sidebar is 280px wide by default, too narrow for photos, links and slides. The open, add and remove
		// icons of repeater rows are always visible there, not only on hover.
		wp_add_inline_style( 'wp-edit-post', '@media (min-width: 782px) { .interface-complementary-area { width: clamp(320px, 34vw, 520px); } } .interface-complementary-area .acf-repeater .acf-row-handle .acf-icon:not(.show-on-shift) { display: block; }' );
	}
);

/**
 * Speed: send the preview and fields of every section with the page itself. Without this the editor asks for each section
 * in a request of its own (12 on the home page), each of them a full WordPress start. SCF passes whatever it has
 * rendered so far to the editor, so rendering before its own hook (priority 10) is enough.
 */
add_action(
	'enqueue_block_editor_assets',
	static function () {
		$post = get_post();
		if ( ! $post || ! function_exists( 'acf_rendered_block' ) || 'post' !== ( get_current_screen()->base ?? '' ) ) {
			return;
		}
		$found   = array_column( parse_blocks( $post->post_content ), null, 'blockName' );
		$context = array( 'postId' => $post->ID, 'postType' => $post->post_type );
		foreach ( atmocare_page_section_names( $post ) as $name ) {
			acf_rendered_block( atmocare_section_attrs( $name, $found ), '', true, $post->ID, null, $context );
		}
	},
	5
);

/**
 * Inserter: pages made only of sections offer nothing else; other content never offers another page's sections.
 */
add_filter(
	'allowed_block_types_all',
	static function ( $allowed, $context ) {
		$sections = array_keys( atmocare_section_blocks() );
		$post     = $context->post ?? null;
		$own      = $post instanceof WP_Post ? atmocare_page_section_names( $post ) : array();
		// Pages whose template prints the page content (policies, plain pages) keep the normal text blocks.
		if ( $own && 'page-templates/legal.php' !== get_page_template_slug( $post ) ) {
			return $own;
		}
		$all = is_array( $allowed ) ? $allowed : ( $allowed ? array_keys( WP_Block_Type_Registry::get_instance()->get_all_registered() ) : array() );
		return array_values( array_merge( array_diff( $all, $sections ), $own ) );
	},
	10,
	2
);
