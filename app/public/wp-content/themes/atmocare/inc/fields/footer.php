<?php
/**
 * Footer (options page under Theme Settings): every item of the site footer, one tab per part. Values are stored with the
 * other theme options, so the names and keys are the ones the footer always used.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$g     = 'ts';
$left  = array( 'placement' => 'left' );
$links = static fn( string $name ): array => atmocare_f(
	$g,
	'repeater',
	$name,
	__( 'Links', 'atmocare' ),
	array(
		'layout'       => 'table',
		'button_label' => __( 'Add link', 'atmocare' ),
		'max'          => 12,
		'instructions' => __( 'Drag to change the order.', 'atmocare' ),
		'sub_fields'   => array(
			atmocare_f( "{$g}_{$name}", 'link', 'link', __( 'Link', 'atmocare' ), array( 'return_format' => 'array', 'required' => 1 ) ),
		),
	)
);

acf_add_local_field_group(
	array(
		'key'      => 'group_atmo_footer',
		'title'    => __( 'Footer', 'atmocare' ),
		'location' => array( array( array( 'param' => 'options_page', 'operator' => '==', 'value' => 'atmocare-footer' ) ) ),
		'fields'   => array(
			$left + atmocare_f_tab( $g, 'footer_brand', __( 'Logo & text', 'atmocare' ) ),
			atmocare_f_image( $g, 'footer_logo', __( 'Footer logo', 'atmocare' ), __( 'Recommended 608 × 56 px (about 11:1), minimum 304 px wide. Transparent PNG, under 30 KB. Shown up to 304 px wide.', 'atmocare' ), array( 'mime_types' => 'png,webp' ) ),
			atmocare_f( $g, 'textarea', 'footer_text', __( 'Footer description', 'atmocare' ), array( 'rows' => 3, 'new_lines' => '', 'instructions' => __( 'One or two short sentences (about 120 characters).', 'atmocare' ) ) ),

			$left + atmocare_f_tab( $g, 'footer_social', __( 'Social links', 'atmocare' ) ),
			atmocare_f_visible( $g, 'footer_social', __( 'social links', 'atmocare' ) ),
			atmocare_f( $g, 'text', 'follow_title', __( 'Social links heading', 'atmocare' ) ),
			atmocare_f(
				$g,
				'repeater',
				'social_links',
				__( 'Social links', 'atmocare' ),
				array(
					'layout'       => 'table',
					'button_label' => __( 'Add social link', 'atmocare' ),
					'max'          => 8,
					'instructions' => __( 'Rows without a URL are not shown.', 'atmocare' ),
					'sub_fields'   => array(
						atmocare_f(
							$g,
							'select',
							'network',
							__( 'Network', 'atmocare' ),
							array(
								'choices' => array(
									'instagram' => 'Instagram',
									'facebook'  => 'Facebook',
									'linkedin'  => 'LinkedIn',
									'youtube'   => 'YouTube',
								),
							)
						),
						atmocare_f( $g, 'url', 'url', __( 'URL', 'atmocare' ) ),
					),
				)
			),

			$left + atmocare_f_tab( $g, 'footer_quick', __( 'Quick links', 'atmocare' ) ),
			atmocare_f_visible( $g, 'footer_quick', __( 'quick links', 'atmocare' ) ),
			atmocare_f( $g, 'text', 'footer_quick_title', __( 'Quick links column heading', 'atmocare' ) ),
			$links( 'footer_quick_links' ),

			$left + atmocare_f_tab( $g, 'footer_products', __( 'Products', 'atmocare' ) ),
			atmocare_f_visible( $g, 'footer_products', __( 'products', 'atmocare' ) ),
			atmocare_f( $g, 'text', 'footer_products_title', __( 'Products column heading', 'atmocare' ) ),
			$links( 'footer_products_links' ),

			$left + atmocare_f_tab( $g, 'footer_address', __( 'Address', 'atmocare' ) ),
			atmocare_f_visible( $g, 'footer_address', __( 'address', 'atmocare' ) ),
			atmocare_f( $g, 'text', 'address_title', __( 'Address heading', 'atmocare' ) ),
			atmocare_f( $g, 'textarea', 'address', __( 'Address', 'atmocare' ), array( 'rows' => 4, 'new_lines' => 'br' ) ),

			$left + atmocare_f_tab( $g, 'footer_contact', __( 'Contact', 'atmocare' ) ),
			atmocare_f_visible( $g, 'footer_contact', __( 'contact', 'atmocare' ) ),
			atmocare_f( $g, 'text', 'contact_title', __( 'Contact heading', 'atmocare' ) ),
			atmocare_f(
				$g,
				'repeater',
				'contact_groups',
				__( 'Contact groups', 'atmocare' ),
				array(
					'layout'       => 'block',
					'button_label' => __( 'Add contact group', 'atmocare' ),
					'max'          => 6,
					'sub_fields'   => array(
						atmocare_f( $g, 'text', 'title', __( 'Group heading (e.g. Phone, Email)', 'atmocare' ) ),
						atmocare_f(
							$g,
							'repeater',
							'entries',
							__( 'Entries', 'atmocare' ),
							array(
								'layout'       => 'table',
								'button_label' => __( 'Add entry', 'atmocare' ),
								'max'          => 6,
								'sub_fields'   => array(
									atmocare_f( $g, 'select', 'kind', __( 'Type', 'atmocare' ), array( 'choices' => array( 'phone' => __( 'Phone', 'atmocare' ), 'email' => __( 'Email', 'atmocare' ) ) ) ),
									atmocare_f( $g, 'text', 'value', __( 'Number or email', 'atmocare' ) ),
								),
							)
						),
					),
				)
			),

			$left + atmocare_f_tab( $g, 'footer_bottom', __( 'Bottom bar', 'atmocare' ) ),
			atmocare_f( $g, 'text', 'copyright', __( 'Copyright line', 'atmocare' ), array( 'instructions' => __( 'Use {year} for the current year.', 'atmocare' ) ) ),
			atmocare_f_visible( $g, 'footer_legal', __( 'policy links', 'atmocare' ) ),
			$links( 'footer_legal_links' ),
			atmocare_f_image( $g, 'credit_image', __( 'Credit logo', 'atmocare' ), __( 'Recommended 349 × 44 px, transparent PNG. Shown 36 px tall.', 'atmocare' ), array( 'mime_types' => 'png,webp' ) ),
			atmocare_f( $g, 'link', 'credit_link', __( 'Credit link', 'atmocare' ) ),
		),
	)
);
