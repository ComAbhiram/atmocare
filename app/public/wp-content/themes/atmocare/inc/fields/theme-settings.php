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

			atmocare_f_tab( $g, 'smtp', __( 'Email sending (SMTP)', 'atmocare' ) ),
			atmocare_f( $g, 'message', 'smtp_note', '', array( 'message' => __( 'All site emails (orders, enquiries, password resets) are sent through this mail server. Leave Host empty to use the server’s default mail. For Gmail / Google Workspace: host smtp.gmail.com, port 587, TLS, the full email address as username and a Google app password.', 'atmocare' ) ) ),
			atmocare_f( $g, 'text', 'smtp_host', __( 'SMTP host', 'atmocare' ) ),
			atmocare_f( $g, 'number', 'smtp_port', __( 'Port', 'atmocare' ), array( 'default_value' => 587 ) ),
			atmocare_f( $g, 'select', 'smtp_secure', __( 'Encryption', 'atmocare' ), array( 'choices' => array( 'tls' => 'TLS (port 587)', 'ssl' => 'SSL (port 465)', '' => __( 'None', 'atmocare' ) ), 'default_value' => 'tls' ) ),
			atmocare_f( $g, 'text', 'smtp_user', __( 'Username', 'atmocare' ) ),
			atmocare_f( $g, 'password', 'smtp_pass', __( 'Password / app password', 'atmocare' ), array( 'instructions' => __( 'Stored in the database, never in the theme files.', 'atmocare' ) ) ),
			atmocare_f( $g, 'email', 'mail_from_email', __( 'From email', 'atmocare' ), array( 'instructions' => __( 'Must be an address the mail server may send as (for Gmail: the username or one of its aliases). Empty = the username.', 'atmocare' ) ) ),
			atmocare_f( $g, 'text', 'mail_from_name', __( 'From name', 'atmocare' ), array( 'default_value' => 'Atmocare' ) ),

			atmocare_f_tab( $g, 'recaptcha', __( 'reCAPTCHA', 'atmocare' ) ),
			atmocare_f( $g, 'message', 'recaptcha_note', '', array( 'message' => __( 'Google reCAPTCHA v3 (invisible) protects the enquiry, login, registration, password reset, checkout and review forms. It is switched on only when both keys are filled in; get them at google.com/recaptcha/admin for the live domain.', 'atmocare' ) ) ),
			atmocare_f( $g, 'text', 'recaptcha_site_key', __( 'Site key', 'atmocare' ) ),
			atmocare_f( $g, 'password', 'recaptcha_secret_key', __( 'Secret key', 'atmocare' ) ),
			atmocare_f( $g, 'number', 'recaptcha_threshold', __( 'Minimum score', 'atmocare' ), array( 'instructions' => __( '0.0 (allow all) to 1.0 (strictest). Google recommends 0.5.', 'atmocare' ), 'default_value' => 0.5, 'min' => 0, 'max' => 1, 'step' => 0.1 ) ),
		),
	)
);
