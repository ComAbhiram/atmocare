<?php
/**
 * Policy page fields (page template "Legal"). The policy text itself is the page content: each Heading 2
 * starts a numbered section and becomes an entry in "On this page".
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$g = 'legal';
atmocare_page_blocks(
	array( 'key' => 'group_atmo_legal', 'section' => atmocare_f_tab( $g, 'intro', __( 'Policy heading', 'atmocare' ), 'template-parts/sections/legal-hero' ), 'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'page-templates/legal.php' ) ) ) ),
	array(
		atmocare_f_visible( $g, 'legal_intro', __( 'policy heading', 'atmocare' ) ),
		atmocare_f(
			$g,
			'select',
			'legal_status',
			__( 'Review status', 'atmocare' ),
			array(
				'choices'       => array(
					'provisional' => __( 'Provisional: text not yet approved by the client', 'atmocare' ),
					'approved'    => __( 'Approved by the client for publication', 'atmocare' ),
				),
				'default_value' => 'provisional',
				'instructions'  => __( 'The site cannot pass the launch check while any policy page is provisional. Write each section under a Heading 2; the contents list and numbers are made from them.', 'atmocare' ),
			)
		),
		atmocare_f( $g, 'textarea', 'legal_lead', __( 'Introduction under the title', 'atmocare' ), array( 'rows' => 3, 'new_lines' => '' ) ),
		atmocare_f( $g, 'date_picker', 'legal_updated', __( 'Last updated', 'atmocare' ), array( 'return_format' => 'Y-m-d', 'display_format' => 'j F Y', 'instructions' => __( 'Empty hides the date.', 'atmocare' ) ) ),
		atmocare_f( $g, 'text', 'legal_more_title', __( 'Heading above the other policies', 'atmocare' ), array( 'default_value' => __( 'Other Policies', 'atmocare' ), 'instructions' => __( 'Lists every other page that uses this template. Empty hides the list.', 'atmocare' ) ) ),
	)
);
