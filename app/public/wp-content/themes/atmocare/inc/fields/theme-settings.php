<?php
/**
 * Theme Settings (options page): header, footer, contact details and quick-contact buttons.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$g = 'ts';

acf_add_local_field_group(
	array(
		'key'      => 'group_atmo_theme_settings',
		'title'    => __( 'Theme Settings', 'atmocare' ),
		'location' => array( array( array( 'param' => 'options_page', 'operator' => '==', 'value' => 'atmocare-settings' ) ) ),
		'fields'   => array(
			atmocare_f_tab( $g, 'header', __( 'Header', 'atmocare' ) ),
			atmocare_f_image( $g, 'header_logo', __( 'Header logo', 'atmocare' ), __( 'Recommended 600 × 59 px (about 10:1), minimum 368 px wide. Transparent PNG, under 30 KB. Shown up to 184 px wide in the header and the mobile menu; keep no empty margin around the wordmark.', 'atmocare' ), array( 'mime_types' => 'png,webp' ) ),
			atmocare_f( $g, 'text', 'header_phone', __( 'Header phone number', 'atmocare' ), array( 'instructions' => __( 'Shown next to the search icon and in the mobile menu. Write it as it should appear, e.g. +971 4 256 52 44.', 'atmocare' ) ) ),
			atmocare_f( $g, 'text', 'search_placeholder', __( 'Search box placeholder', 'atmocare' ) ),

			atmocare_f_tab( $g, 'footer', __( 'Footer', 'atmocare' ) ),
			atmocare_f_image( $g, 'footer_logo', __( 'Footer logo', 'atmocare' ), __( 'Recommended 608 × 56 px (about 11:1), minimum 304 px wide. Transparent PNG, under 30 KB. Shown up to 304 px wide.', 'atmocare' ), array( 'mime_types' => 'png,webp' ) ),
			atmocare_f( $g, 'textarea', 'footer_text', __( 'Footer description', 'atmocare' ), array( 'rows' => 3, 'new_lines' => '', 'instructions' => __( 'One or two short sentences (about 120 characters).', 'atmocare' ) ) ),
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
			atmocare_f( $g, 'text', 'footer_quick_title', __( 'Quick links column heading', 'atmocare' ), array( 'instructions' => __( 'Links are managed in Appearance → Menus (Footer — Quick Links).', 'atmocare' ) ) ),
			atmocare_f( $g, 'text', 'footer_products_title', __( 'Products column heading', 'atmocare' ), array( 'instructions' => __( 'Links are managed in Appearance → Menus (Footer — Products).', 'atmocare' ) ) ),
			atmocare_f( $g, 'text', 'address_title', __( 'Address heading', 'atmocare' ) ),
			atmocare_f( $g, 'textarea', 'address', __( 'Address', 'atmocare' ), array( 'rows' => 4, 'new_lines' => 'br' ) ),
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
			atmocare_f( $g, 'text', 'copyright', __( 'Copyright line', 'atmocare' ), array( 'instructions' => __( 'Use {year} for the current year.', 'atmocare' ) ) ),
			atmocare_f( $g, 'text', 'company_name', __( 'Legal company name', 'atmocare' ), array( 'instructions' => __( 'Shown before the address in the order email footer.', 'atmocare' ) ) ),
			atmocare_f( $g, 'email', 'order_email_support', __( 'Order email support address', 'atmocare' ), array( 'instructions' => __( 'Shown in the footer of the order confirmation email. Empty = the first email under Contact details.', 'atmocare' ) ) ),
			atmocare_f_image( $g, 'credit_image', __( 'Credit logo', 'atmocare' ), __( 'Recommended 349 × 44 px, transparent PNG. Shown 36 px tall.', 'atmocare' ), array( 'mime_types' => 'png,webp' ) ),
			atmocare_f( $g, 'link', 'credit_link', __( 'Credit link', 'atmocare' ) ),

			atmocare_f_tab( $g, 'quick', __( 'Quick contact buttons', 'atmocare' ) ),
			atmocare_f( $g, 'true_false', 'float_visible', __( 'Show the floating WhatsApp, email and cart buttons', 'atmocare' ), array( 'ui' => 1, 'default_value' => 1 ) ),
			atmocare_f( $g, 'text', 'whatsapp_number', __( 'WhatsApp number', 'atmocare' ), array( 'instructions' => __( 'International format with country code, e.g. +971 50 230 2023. Leave empty to hide the WhatsApp button.', 'atmocare' ) ) ),
			atmocare_f( $g, 'email', 'contact_email', __( 'Contact email', 'atmocare' ), array( 'instructions' => __( 'Used by the floating email button and the mobile menu. Leave empty to hide them.', 'atmocare' ) ) ),
		),
	)
);
