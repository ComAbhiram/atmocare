<?php
/**
 * Secure Custom Fields: options pages, field-definition helpers and field-group loading.
 * Field groups are registered in PHP (inc/fields/*.php) so they are version-controlled and deploy with the theme.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Build a field definition with a stable key derived from the group and name.
 *
 * @param string $group Group slug used in the key.
 * @param string $type  SCF field type.
 * @param string $name  Field name.
 * @param string $label Label.
 * @param array  $args  Extra settings.
 */
function atmocare_f( string $group, string $type, string $name, string $label, array $args = array() ): array {
	return array_merge(
		array(
			'key'   => "field_atmo_{$group}_{$name}",
			'name'  => $name,
			'label' => $label,
			'type'  => $type,
		),
		$args
	);
}

/**
 * Section visibility toggle (first field of every section). Default on; missing value = visible.
 *
 * @param string $group   Group slug.
 * @param string $section Section slug, e.g. 'hero'.
 * @param string $label   Section label for editors.
 */
function atmocare_f_visible( string $group, string $section, string $label ): array {
	return atmocare_f(
		$group,
		'true_false',
		"{$section}_visible",
		sprintf( /* translators: %s: section name */ __( 'Show the %s section', 'atmocare' ), $label ),
		array(
			'default_value' => 1,
			'ui'            => 1,
			'instructions'  => __( 'Switch off to hide this section from visitors. Hiding keeps all of its content; switch on again to restore it.', 'atmocare' ),
		)
	);
}

/**
 * Image field returning the attachment ID, with layout-specific editor guidance.
 *
 * @param string $group    Group slug.
 * @param string $name     Field name.
 * @param string $label    Label.
 * @param string $guidance Dimensions, ratio, safe area, formats and viewport for this layout.
 * @param array  $args     Extra settings.
 */
function atmocare_f_image( string $group, string $name, string $label, string $guidance, array $args = array() ): array {
	$replace = __( 'To replace, click the image and choose a new one of the same shape, then set its alt text in the Media Library. Removing the image hides this image area. The old file stays in the Media Library.', 'atmocare' );
	return atmocare_f(
		$group,
		'image',
		$name,
		$label,
		array_merge(
			array(
				'return_format' => 'id',
				'preview_size'  => 'medium',
				'library'       => 'all',
				'mime_types'    => 'jpg,jpeg,png,webp,avif',
				'instructions'  => trim( $guidance . ' ' . $replace ),
			),
			$args
		)
	);
}

/**
 * Tab field. On options pages and products it is a normal tab; in atmocare_page_blocks() it starts a new section block.
 *
 * @param string $group Group slug.
 * @param string $name  Unique tab slug.
 * @param string $label Tab label (block title in the editor).
 * @param string $part  Page sections only: template part that prints the section.
 * @param array  $args  Page sections only: extra arguments for the template part.
 */
function atmocare_f_tab( string $group, string $name, string $label, string $part = '', array $args = array() ): array {
	return atmocare_f( $group, 'tab', "tab_{$name}", $label, array( 'placement' => 'top', 'atmocare_part' => $part, 'atmocare_args' => $args ) );
}

/**
 * Section heading fields: eyebrow, title and optional intro text.
 *
 * @param string $group   Group slug.
 * @param string $section Section slug (field prefix).
 * @param bool   $text    Include the intro text field.
 */
function atmocare_f_heading( string $group, string $section, bool $text = false ): array {
	$fields = array(
		atmocare_f( $group, 'text', "{$section}_eyebrow", __( 'Small label above the heading', 'atmocare' ), array( 'instructions' => __( 'Optional. Empty hides it.', 'atmocare' ) ) ),
		atmocare_f( $group, 'text', "{$section}_title", __( 'Heading', 'atmocare' ) ),
	);
	if ( $text ) {
		$fields[] = atmocare_f( $group, 'textarea', "{$section}_text", __( 'Intro text', 'atmocare' ), array( 'rows' => 3, 'new_lines' => '', 'instructions' => __( 'Optional. One or two sentences.', 'atmocare' ) ) );
	}
	return $fields;
}

/**
 * Link field (URL, text, new tab) returned as an array; empty hides the button.
 *
 * @param string $group Group slug.
 * @param string $name  Field name.
 * @param string $label Label.
 */
function atmocare_f_link( string $group, string $name, string $label ): array {
	return atmocare_f( $group, 'link', $name, $label, array( 'return_format' => 'array', 'instructions' => __( 'Leave empty to hide the button.', 'atmocare' ) ) );
}

/**
 * Note with a link to Shared Sections, for sections whose content is the same on every page.
 *
 * @param string $group   Group slug.
 * @param string $section Section slug.
 */
function atmocare_f_shared_help( string $group, string $section ): array {
	return atmocare_f(
		$group,
		'message',
		"{$section}_help",
		__( 'Where to edit the content', 'atmocare' ),
		array(
			'message' => sprintf(
				/* translators: %s: link to the Shared Sections screen */
				__( 'This content is shared by several pages and edited once: %s', 'atmocare' ),
				'<a href="' . esc_url( admin_url( 'admin.php?page=atmocare-shared' ) ) . '" target="_blank" rel="noopener">' . esc_html__( 'Theme Settings > Shared Sections', 'atmocare' ) . '</a>'
			),
		)
	);
}

/**
 * Closing call-to-action band (background photo, heading, up to two buttons), used at the end of several pages.
 *
 * @param string $group Group slug.
 */
function atmocare_f_cta( string $group ): array {
	return array_merge(
		array(
			atmocare_f_tab( $group, 'cta', __( 'Closing banner', 'atmocare' ), 'template-parts/sections/cta' ),
			atmocare_f_visible( $group, 'cta', __( 'closing banner', 'atmocare' ) ),
			atmocare_f_image( $group, 'cta_image', __( 'Background photo', 'atmocare' ), __( 'Recommended 2560 × 680 px (about 4:1), minimum 1600 px wide. JPEG or WebP under 300 KB. A dark overlay sits on the left; keep the subject on the right. Phones crop the sides.', 'atmocare' ) ),
		),
		atmocare_f_heading( $group, 'cta', true ),
		array(
			atmocare_f_link( $group, 'cta_button_primary', __( 'Main button', 'atmocare' ) ),
			atmocare_f_link( $group, 'cta_button_secondary', __( 'Second button', 'atmocare' ) ),
		)
	);
}

add_action(
	'acf/init',
	function () {
		if ( function_exists( 'acf_add_options_page' ) ) {
			acf_add_options_page(
				array(
					'page_title' => __( 'Theme Settings', 'atmocare' ),
					'menu_title' => __( 'Theme Settings', 'atmocare' ),
					'menu_slug'  => 'atmocare-settings',
					'capability' => 'edit_theme_options',
					'icon_url'   => 'dashicons-admin-customizer',
					'position'   => 59,
					'redirect'   => false,
				)
			);
			acf_add_options_sub_page(
				array(
					'page_title'  => __( 'Shared Sections', 'atmocare' ),
					'menu_title'  => __( 'Shared Sections', 'atmocare' ),
					'menu_slug'   => 'atmocare-shared',
					'parent_slug' => 'atmocare-settings',
					'capability'  => 'edit_theme_options',
				)
			);
			acf_add_options_sub_page(
				array(
					'page_title'  => __( 'Footer', 'atmocare' ),
					'menu_title'  => __( 'Footer', 'atmocare' ),
					'menu_slug'   => 'atmocare-footer',
					'parent_slug' => 'atmocare-settings',
					'capability'  => 'edit_theme_options',
				)
			);
		}

		if ( function_exists( 'acf_add_local_field_group' ) ) {
			foreach ( glob( get_theme_file_path( 'inc/fields/*.php' ) ) as $file ) {
				require $file;
			}
		}
	}
);
