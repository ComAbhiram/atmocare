<?php
/**
 * Shared Sections (options sub-page): content shown on several pages, edited once.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$g = 'shared';

acf_add_local_field_group(
	array(
		'key'      => 'group_atmo_shared',
		'title'    => __( 'Shared Sections', 'atmocare' ),
		'location' => array( array( array( 'param' => 'options_page', 'operator' => '==', 'value' => 'atmocare-shared' ) ) ),
		'fields'   => array_merge(
			array( atmocare_f_tab( $g, 'testimonials', __( 'Testimonials', 'atmocare' ) ) ),
			atmocare_f_heading( $g, 'testimonials', true ),
			array(
				atmocare_f(
					$g,
					'repeater',
					'testimonials_tiles',
					__( 'Testimonial reel', 'atmocare' ),
					array(
						'layout'       => 'block',
						'max'          => 30,
						'button_label' => __( 'Add tile', 'atmocare' ),
						'instructions' => __( 'Tiles scroll in this order. The usual rhythm is photo, video, quote. Photos alternate low and high automatically. The Clients page shows only the quotes.', 'atmocare' ),
						'sub_fields'   => array(
							atmocare_f(
								'shared_t',
								'button_group',
								'type',
								__( 'Tile', 'atmocare' ),
								array(
									'choices'       => array(
										'quote' => __( 'Quote', 'atmocare' ),
										'video' => __( 'Video', 'atmocare' ),
										'photo' => __( 'Photo', 'atmocare' ),
									),
									'default_value' => 'quote',
								)
							),
							atmocare_f( 'shared_t', 'textarea', 'quote', __( 'Quote', 'atmocare' ), array( 'rows' => 4, 'new_lines' => '', 'conditional_logic' => array( array( array( 'field' => 'field_atmo_shared_t_type', 'operator' => '==', 'value' => 'quote' ) ) ) ) ),
							atmocare_f(
								'shared_t',
								'file',
								'video',
								__( 'Video', 'atmocare' ),
								array(
									'return_format'     => 'id',
									'mime_types'        => 'mp4,webm',
									'instructions'      => __( 'MP4 (H.264), portrait 3:4, under 15 MB. Plays muted in the tile and with sound when opened. Empty = the photo below is shown without a play button.', 'atmocare' ),
									'conditional_logic' => array( array( array( 'field' => 'field_atmo_shared_t_type', 'operator' => '==', 'value' => 'video' ) ) ),
								)
							),
							atmocare_f_image( 'shared_t', 'image', __( 'Photo', 'atmocare' ), __( 'Photo tiles: 1600 × 1067 px (3:2). Video tiles without a video: 1200 × 1600 px (3:4). JPEG or WebP under 250 KB. Decorative; it does not show the person quoted.', 'atmocare' ), array( 'conditional_logic' => array( array( array( 'field' => 'field_atmo_shared_t_type', 'operator' => '!=', 'value' => 'quote' ) ) ) ) ),
							atmocare_f( 'shared_t', 'text', 'focus', __( 'Focal point', 'atmocare' ), array( 'placeholder' => '50% 50%', 'conditional_logic' => array( array( array( 'field' => 'field_atmo_shared_t_type', 'operator' => '!=', 'value' => 'quote' ) ) ) ) ),
							atmocare_f( 'shared_t', 'text', 'name', __( 'Name', 'atmocare' ), array( 'instructions' => __( 'Real name of the person quoted or filmed. Empty hides the name line.', 'atmocare' ), 'conditional_logic' => array( array( array( 'field' => 'field_atmo_shared_t_type', 'operator' => '!=', 'value' => 'photo' ) ) ) ) ),
							atmocare_f( 'shared_t', 'text', 'role', __( 'Role and company', 'atmocare' ), array( 'conditional_logic' => array( array( array( 'field' => 'field_atmo_shared_t_type', 'operator' => '!=', 'value' => 'photo' ) ) ) ) ),
							atmocare_f_image( 'shared_t', 'avatar', __( 'Portrait', 'atmocare' ), __( 'Square, 240 × 240 px, JPEG or WebP under 30 KB. Shown as a small circle.', 'atmocare' ), array( 'conditional_logic' => array( array( array( 'field' => 'field_atmo_shared_t_type', 'operator' => '!=', 'value' => 'photo' ) ) ) ) ),
						),
					)
				),
				atmocare_f_tab( $g, 'clients', __( 'Client logos', 'atmocare' ) ),
			),
			atmocare_f_heading( $g, 'clients', true ),
			array(
				atmocare_f(
					$g,
					'gallery',
					'clients_logos',
					__( 'Logos', 'atmocare' ),
					array(
						'return_format' => 'id',
						'mime_types'    => 'png,jpg,jpeg,webp',
						'instructions'  => __( 'Square-ish logos on white or transparent, about 400 × 400 px, under 40 KB each. Set each logo\'s alt text to the client name in the Media Library. Drag to reorder.', 'atmocare' ),
					)
				),
			)
		),
	)
);
