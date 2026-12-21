<?php
/**
 * Service page fields and sub-service fields (inc/services.php). Sub services are child pages of a service using the
 * "Sub service" template (no custom post type, owner decision).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$g = 'sc';
atmocare_page_fields(
	array( 'key' => 'group_atmo_scent_contracting', 'banner' => true, 'title' => __( 'Service page sections', 'atmocare' ), 'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'page-templates/scent-contracting.php' ) ) ) ),
	array_merge(
		array(
			atmocare_f_tab( $g, 'intro', __( 'Introduction', 'atmocare' ) ),
			atmocare_f_visible( $g, 'intro', __( 'introduction', 'atmocare' ) ),
			atmocare_f_image( $g, 'intro_image', __( 'Photo', 'atmocare' ), __( 'Recommended 752 × 575 px (about 4:3). JPEG or WebP under 150 KB.', 'atmocare' ) ),
		),
		atmocare_f_heading( $g, 'intro', true ),
		array(
			atmocare_f_tab( $g, 'projects', __( 'Sub services', 'atmocare' ) ),
			atmocare_f_visible( $g, 'projects', __( 'sub services', 'atmocare' ) ),
		),
		atmocare_f_heading( $g, 'projects', true ),
		array(
			atmocare_f(
				$g,
				'repeater',
				'projects_cards',
				__( 'Sub-service cards', 'atmocare' ),
				array(
					'layout'       => 'block',
					'button_label' => __( 'Add sub-service card', 'atmocare' ),
					'instructions' => __( 'Each card opens a sub service. Add its page first under Services > Add Sub Service, then add a card for it here.', 'atmocare' ),
					'sub_fields'   => array(
						atmocare_f_image( "{$g}_card", 'image', __( 'Photo', 'atmocare' ), __( 'Recommended 749 × 462 px (about 8:5). JPEG or WebP under 150 KB.', 'atmocare' ), array( 'required' => 1 ) ),
						atmocare_f( "{$g}_card", 'text', 'title', __( 'Title', 'atmocare' ), array( 'required' => 1 ) ),
						atmocare_f( "{$g}_card", 'page_link', 'page', __( 'Sub-service page', 'atmocare' ), array( 'post_type' => array( 'page' ), 'allow_null' => 1, 'instructions' => __( 'Empty hides the View More button.', 'atmocare' ) ) ),
					),
				)
			),
		),
		atmocare_f_cta( $g )
	)
);

$g     = 'proj';
$icons = array(
	'i-sf-profile'  => __( 'Profile', 'atmocare' ),
	'i-sf-rotate'   => __( 'Rotation', 'atmocare' ),
	'i-sf-diffuser' => __( 'Diffuser', 'atmocare' ),
	'i-sf-adjust'   => __( 'Adjustments', 'atmocare' ),
	'i-sf-brand'    => __( 'Brand', 'atmocare' ),
	'i-sf-quality'  => __( 'Quality', 'atmocare' ),
	'i-sf-cost'     => __( 'Cost', 'atmocare' ),
);
atmocare_page_fields(
	array( 'key' => 'group_atmo_project', 'banner' => true, 'title' => __( 'Sub-service page sections', 'atmocare' ), 'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'page-templates/scent-project.php' ) ) ) ),
	array(
		atmocare_f_tab( $g, 'intro', __( 'Introduction', 'atmocare' ) ),
		atmocare_f_visible( $g, 'proj_intro', __( 'introduction', 'atmocare' ) ),
		atmocare_f_image( $g, 'proj_image', __( 'Photo', 'atmocare' ), __( 'Recommended 780 × 525 px (about 3:2). JPEG or WebP under 150 KB.', 'atmocare' ) ),
		atmocare_f( $g, 'text', 'proj_title', __( 'Heading', 'atmocare' ) ),
		atmocare_f( $g, 'textarea', 'proj_text', __( 'Text', 'atmocare' ), array( 'rows' => 4, 'new_lines' => '' ) ),
		atmocare_f_tab( $g, 'features', __( 'Service features', 'atmocare' ) ),
		atmocare_f_visible( $g, 'proj_features', __( 'features', 'atmocare' ) ),
		atmocare_f( $g, 'text', 'features_title', __( 'Heading', 'atmocare' ) ),
		atmocare_f(
			$g,
			'repeater',
			'features_items',
			__( 'Tiles', 'atmocare' ),
			array(
				'layout'       => 'block',
				'button_label' => __( 'Add tile', 'atmocare' ),
				'instructions' => __( 'Feature cards and photos, in order, in a 4-column grid. Wide cards take two columns.', 'atmocare' ),
				'sub_fields'   => array(
					atmocare_f( "{$g}_tile", 'select', 'kind', __( 'Tile', 'atmocare' ), array( 'choices' => array( 'card' => __( 'Feature card', 'atmocare' ), 'wide' => __( 'Wide feature card', 'atmocare' ), 'photo' => __( 'Photo', 'atmocare' ) ), 'wrapper' => array( 'width' => 30 ) ) ),
					atmocare_f( "{$g}_tile", 'select', 'icon', __( 'Icon', 'atmocare' ), array( 'choices' => $icons, 'wrapper' => array( 'width' => 30 ), 'conditional_logic' => array( array( array( 'field' => 'field_atmo_proj_tile_kind', 'operator' => '!=', 'value' => 'photo' ) ) ) ) ),
					atmocare_f( "{$g}_tile", 'text', 'title', __( 'Title', 'atmocare' ), array( 'conditional_logic' => array( array( array( 'field' => 'field_atmo_proj_tile_kind', 'operator' => '!=', 'value' => 'photo' ) ) ) ) ),
					atmocare_f( "{$g}_tile", 'textarea', 'text', __( 'Text', 'atmocare' ), array( 'rows' => 3, 'new_lines' => '', 'conditional_logic' => array( array( array( 'field' => 'field_atmo_proj_tile_kind', 'operator' => '!=', 'value' => 'photo' ) ) ) ) ),
					atmocare_f_image( "{$g}_tile", 'image', __( 'Photo', 'atmocare' ), __( 'Portrait, about 360 × 420 px. JPEG or WebP under 80 KB.', 'atmocare' ), array( 'conditional_logic' => array( array( array( 'field' => 'field_atmo_proj_tile_kind', 'operator' => '==', 'value' => 'photo' ) ) ) ) ),
				),
			)
		),
		atmocare_f_tab( $g, 'cta', __( 'Buttons', 'atmocare' ) ),
		atmocare_f_visible( $g, 'proj_buttons', __( 'buttons', 'atmocare' ) ),
		atmocare_f_link( $g, 'proj_enquiry', __( 'Enquiry button (WhatsApp icon)', 'atmocare' ) ),
		atmocare_f_link( $g, 'proj_call', __( 'Call button (phone icon)', 'atmocare' ) ),
	)
);
