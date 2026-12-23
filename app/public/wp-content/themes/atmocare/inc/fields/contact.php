<?php
/**
 * Contact page fields (page template "Contact"): contact cards with map, enquiry form.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$g      = 'contact';
$labels = array(
	'name'         => __( 'Name field', 'atmocare' ),
	'name_err'     => __( 'Name: error message', 'atmocare' ),
	'email'        => __( 'Email field', 'atmocare' ),
	'email_err'    => __( 'Email: error message', 'atmocare' ),
	'phone'        => __( 'Phone field', 'atmocare' ),
	'phone_err'    => __( 'Phone: error message', 'atmocare' ),
	'location'     => __( 'Location field', 'atmocare' ),
	'location_err' => __( 'Location: error message', 'atmocare' ),
	'comments'     => __( 'Message field', 'atmocare' ),
	'code'         => __( 'Security code field', 'atmocare' ),
	'code_err'     => __( 'Security code: error message', 'atmocare' ),
	'submit'       => __( 'Send button', 'atmocare' ),
	'invalid'      => __( 'Message under the form when a field is wrong', 'atmocare' ),
);
$texts  = array();
foreach ( atmocare_contact_texts() as $key => $default ) {
	$texts[] = atmocare_f( $g, 'text', "form_text_{$key}", $labels[ $key ], array( 'placeholder' => $default ) );
}
atmocare_page_fields(
	array( 'key' => 'group_atmo_contact', 'banner' => true, 'title' => __( 'Contact page sections', 'atmocare' ), 'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'page-templates/contact.php' ) ) ) ),
	array_merge(
		array(
			atmocare_f_tab( $g, 'info', __( 'Contact details', 'atmocare' ) ),
			atmocare_f_visible( $g, 'info', __( 'contact details', 'atmocare' ) ),
		),
		atmocare_f_heading( $g, 'info' ),
		array(
			atmocare_f( $g, 'url', 'map_url', __( 'Google Maps embed address', 'atmocare' ), array( 'instructions' => __( 'In Google Maps: Share > Embed a map > copy only the address inside src="…" (starts with https://www.google.com/maps/embed). Empty hides the map.', 'atmocare' ) ) ),
			atmocare_f(
				$g,
				'repeater',
				'info_cards',
				__( 'Contact cards', 'atmocare' ),
				array(
					'layout'       => 'block',
					'max'          => 6,
					'button_label' => __( 'Add card', 'atmocare' ),
					'sub_fields'   => array(
						atmocare_f(
							"{$g}_card",
							'select',
							'kind',
							__( 'Type', 'atmocare' ),
							array(
								'choices' => array(
									'address'  => __( 'Address', 'atmocare' ),
									'phone'    => __( 'Mobile phone', 'atmocare' ),
									'landline' => __( 'Landline', 'atmocare' ),
									'email'    => __( 'Email', 'atmocare' ),
								),
								'wrapper' => array( 'width' => 30 ),
							)
						),
						atmocare_f( "{$g}_card", 'text', 'title', __( 'Heading', 'atmocare' ), array( 'required' => 1, 'wrapper' => array( 'width' => 70 ) ) ),
						atmocare_f( "{$g}_card", 'textarea', 'lines', __( 'Lines', 'atmocare' ), array( 'rows' => 3, 'new_lines' => '', 'instructions' => __( 'One per line. Phone numbers and email addresses become links.', 'atmocare' ) ) ),
					),
				)
			),
			atmocare_f_tab( $g, 'form', __( 'Enquiry form', 'atmocare' ) ),
			atmocare_f_visible( $g, 'form', __( 'enquiry form', 'atmocare' ) ),
			atmocare_f_image( $g, 'form_image', __( 'Photo beside the form', 'atmocare' ), __( 'Recommended 863 × 823 px (about 1:1). JPEG or WebP under 150 KB. Hidden on phones.', 'atmocare' ) ),
		),
		atmocare_f_heading( $g, 'form', true ),
		array(
			atmocare_f( $g, 'email', 'form_recipient', __( 'Send enquiries to', 'atmocare' ), array( 'instructions' => __( 'Enquiries are also saved under Enquiries in the admin menu. Empty = the Notification emails in Theme Settings > Email sending (SMTP), else the account used there, else the site administration email.', 'atmocare' ) ) ),
			atmocare_f( $g, 'text', 'form_success', __( 'Message after sending', 'atmocare' ), array( 'default_value' => __( 'Thank you. Your enquiry has been received and our team will be in touch shortly.', 'atmocare' ) ) ),
			atmocare_f( $g, 'message', 'form_texts_help', __( 'Field texts', 'atmocare' ), array( 'message' => __( 'Empty = the grey text. Which fields exist, their order and which are required are fixed, because the server checks the same fields.', 'atmocare' ) ) ),
			...$texts,
			atmocare_f( $g, 'text', 'form_failure', __( 'Message when sending fails', 'atmocare' ), array( 'default_value' => __( 'Sorry, your enquiry couldn’t be sent. Please try again, or email us directly.', 'atmocare' ) ) ),
		)
	)
);
