<?php
/**
 * Clients page fields (page template "Clients"): logo wall, testimonial heading, closing banner.
 * The testimonial quotes themselves are edited once under Theme Settings > Shared Sections.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$g = 'clients';
acf_add_local_field_group(
	array(
		'key'            => 'group_atmo_clients',
		'title'          => __( 'Clients page', 'atmocare' ),
		'location'       => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'page-templates/clients.php' ) ) ),
		'hide_on_screen' => array( 'the_content' ),
		'fields'         => array_merge(
			array(
				atmocare_f_tab( $g, 'wall', __( 'Client logos', 'atmocare' ) ),
				atmocare_f_visible( $g, 'wall', __( 'client logos', 'atmocare' ) ),
			),
			atmocare_f_heading( $g, 'wall', true ),
			array(
				atmocare_f(
					$g,
					'repeater',
					'wall_logos',
					__( 'Logos', 'atmocare' ),
					array(
						'layout'       => 'table',
						'button_label' => __( 'Add logo', 'atmocare' ),
						'instructions' => __( 'Shown in a grid, six per row on desktop. Logos turn white on hover. Drag rows to reorder.', 'atmocare' ),
						'sub_fields'   => array(
							atmocare_f_image( "{$g}_logo", 'logo', __( 'Logo', 'atmocare' ), __( 'PNG with transparent background, 480 px on the longest side, under 40 KB. Alt text: set it to the client name in the Media Library.', 'atmocare' ), array( 'required' => 1 ) ),
							atmocare_f(
								"{$g}_logo",
								'select',
								'size',
								__( 'Display', 'atmocare' ),
								array(
									'choices'       => array(
										''        => __( 'Standard', 'atmocare' ),
										'lg'      => __( 'Large (very wide logos)', 'atmocare' ),
										'lg-mark' => __( 'Large mark (uses the hover logo)', 'atmocare' ),
										'solid'   => __( 'Solid square (keeps its colours)', 'atmocare' ),
									),
									'default_value' => '',
								)
							),
							atmocare_f_image( "{$g}_logo", 'hover_logo', __( 'Hover logo', 'atmocare' ), __( 'Optional white version shown on hover, same size as the logo.', 'atmocare' ) ),
						),
					)
				),
				atmocare_f_tab( $g, 'testi', __( 'Testimonials', 'atmocare' ) ),
				atmocare_f_visible( $g, 'testimonials', __( 'testimonials', 'atmocare' ) ),
				atmocare_f( $g, 'message', 'testi_help', '', array( 'message' => __( 'Only the written quotes are shown here. Edit them under Theme Settings > Shared Sections > Testimonials.', 'atmocare' ) ) ),
			),
			atmocare_f_heading( $g, 'testi' ),
			atmocare_f_cta( $g )
		),
	)
);
