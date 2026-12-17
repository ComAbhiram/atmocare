<?php
/**
 * 404 page copy (Shared Sections options page, "404 Page" group).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$g = 'err';

acf_add_local_field_group(
	array(
		'key'        => 'group_atmo_error_page',
		'title'      => __( '404 Page', 'atmocare' ),
		'menu_order' => 20,
		'location'   => array( array( array( 'param' => 'options_page', 'operator' => '==', 'value' => 'atmocare-shared' ) ) ),
		'fields'     => array(
			atmocare_f( $g, 'text', 'error_title', __( 'Heading', 'atmocare' ) ),
			atmocare_f( $g, 'textarea', 'error_text', __( 'Message', 'atmocare' ), array( 'rows' => 3, 'new_lines' => '' ) ),
			atmocare_f_link( $g, 'error_home', __( 'Primary button (home)', 'atmocare' ) ),
			atmocare_f_link( $g, 'error_shop', __( 'Second button (shop)', 'atmocare' ) ),
			atmocare_f( $g, 'text', 'error_search_label', __( 'Search button label', 'atmocare' ), array( 'instructions' => __( 'Opens the site search. Leave empty to hide the button.', 'atmocare' ) ) ),
			atmocare_f( $g, 'text', 'error_more_title', __( 'Cards heading', 'atmocare' ) ),
			atmocare_f_link( $g, 'error_contact', __( 'Contact link', 'atmocare' ) ),
			atmocare_f(
				$g,
				'repeater',
				'error_cards',
				__( 'Cards', 'atmocare' ),
				array(
					'layout'       => 'block',
					'max'          => 3,
					'button_label' => __( 'Add card', 'atmocare' ),
					'instructions' => __( 'Up to three photo cards linking back into the store. Leave empty to hide the row.', 'atmocare' ),
					'sub_fields'   => array(
						atmocare_f_image( 'err_c', 'image', __( 'Image', 'atmocare' ), __( 'Recommended 800 × 1000 px (4:5), JPG or WebP, under 250 KB.', 'atmocare' ) ),
						atmocare_f( 'err_c', 'text', 'title', __( 'Name', 'atmocare' ) ),
						atmocare_f( 'err_c', 'url', 'url', __( 'Link', 'atmocare' ) ),
					),
				)
			),
		),
	)
);
