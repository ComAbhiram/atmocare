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
 * Tab field (editor grouping only).
 *
 * @param string $group Group slug.
 * @param string $name  Unique tab slug.
 * @param string $label Tab label.
 */
function atmocare_f_tab( string $group, string $name, string $label ): array {
	return atmocare_f( $group, 'tab', "tab_{$name}", $label, array( 'placement' => 'top' ) );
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
		}

		if ( function_exists( 'acf_add_local_field_group' ) ) {
			foreach ( glob( get_theme_file_path( 'inc/fields/*.php' ) ) as $file ) {
				require $file;
			}
		}
	}
);
