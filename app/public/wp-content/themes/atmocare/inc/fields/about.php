<?php
/**
 * About page fields (page template "About").
 *
 * Profile (eyebrow, title + highlighted brand, two text blocks, three photos, certificate link, figures,
 * video clip), Aroma Solutions, Vision / Mission / Values, closing banner.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$g     = 'about';
$icons = array(
	'i-eye'      => __( 'Eye', 'atmocare' ),
	'i-target'   => __( 'Target', 'atmocare' ),
	'i-idea'     => __( 'Light bulb', 'atmocare' ),
	'i-partners' => __( 'Handshake', 'atmocare' ),
	'i-parcel'   => __( 'Parcel', 'atmocare' ),
	'i-leaf'     => __( 'Leaf', 'atmocare' ),
	'i-globe'    => __( 'Globe', 'atmocare' ),
	'i-layers'   => __( 'Layers', 'atmocare' ),
	'i-clock'    => __( 'Clock', 'atmocare' ),
	'i-cert'     => __( 'Certificate', 'atmocare' ),
);
$list = function ( string $name, string $label ) use ( $g ): array {
	return atmocare_f(
		$g,
		'repeater',
		$name,
		$label,
		array(
			'layout'       => 'table',
			'max'          => 6,
			'button_label' => __( 'Add statement', 'atmocare' ),
			'sub_fields'   => array( atmocare_f( "{$g}_{$name}", 'textarea', 'text', __( 'Statement', 'atmocare' ), array( 'rows' => 2, 'required' => 1 ) ) ),
		)
	);
};

acf_add_local_field_group(
	array(
		'key'            => 'group_atmo_about',
		'title'          => __( 'About page', 'atmocare' ),
		'location'       => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'page-templates/about.php' ) ) ),
		'hide_on_screen' => array( 'the_content' ),
		'fields'         => array_merge(
			array(
				atmocare_f_tab( $g, 'profile', __( 'Who We Are', 'atmocare' ) ),
				atmocare_f_visible( $g, 'profile', __( 'Who We Are', 'atmocare' ) ),
			),
			atmocare_f_heading( $g, 'profile' ),
			array(
				atmocare_f( $g, 'text', 'profile_highlight', __( 'Highlighted words after the heading', 'atmocare' ), array( 'instructions' => __( 'Shown in brand purple after the heading, e.g. the company name.', 'atmocare' ) ) ),
				atmocare_f( $g, 'textarea', 'profile_body', __( 'Intro text', 'atmocare' ), array( 'rows' => 6, 'new_lines' => 'wpautop', 'instructions' => __( 'Separate paragraphs with an empty line.', 'atmocare' ) ) ),
				atmocare_f_image( $g, 'profile_photo_wide', __( 'Wide photo', 'atmocare' ), __( 'Recommended 1620 × 796 px (about 2:1). JPEG or WebP under 250 KB.', 'atmocare' ) ),
				atmocare_f_image( $g, 'profile_photo_tall', __( 'Narrow tall photo', 'atmocare' ), __( 'Recommended 566 × 1066 px (about 1:2). JPEG or WebP under 150 KB.', 'atmocare' ) ),
				atmocare_f_image( $g, 'profile_photo_side', __( 'Tall photo', 'atmocare' ), __( 'Recommended 858 × 1088 px (about 4:5). JPEG or WebP under 200 KB.', 'atmocare' ) ),
				atmocare_f( $g, 'textarea', 'profile_more', __( 'More text', 'atmocare' ), array( 'rows' => 5, 'new_lines' => 'wpautop' ) ),
				atmocare_f( $g, 'file', 'cert_file', __( 'Certificate (PDF)', 'atmocare' ), array( 'return_format' => 'id', 'mime_types' => 'pdf', 'instructions' => __( 'Empty hides the certificate button.', 'atmocare' ) ) ),
				atmocare_f( $g, 'text', 'cert_title', __( 'Certificate button title', 'atmocare' ), array( 'wrapper' => array( 'width' => 50 ) ) ),
				atmocare_f( $g, 'text', 'cert_sub', __( 'Certificate button subline', 'atmocare' ), array( 'wrapper' => array( 'width' => 50 ) ) ),
				atmocare_f(
					$g,
					'repeater',
					'profile_figures',
					__( 'Figures', 'atmocare' ),
					array(
						'layout'       => 'table',
						'max'          => 3,
						'button_label' => __( 'Add figure', 'atmocare' ),
						'sub_fields'   => array(
							atmocare_f( "{$g}_fig", 'number', 'number', __( 'Number', 'atmocare' ), array( 'required' => 1, 'min' => 0 ) ),
							atmocare_f( "{$g}_fig", 'true_false', 'plus', __( 'Show "+"', 'atmocare' ), array( 'ui' => 1 ) ),
							atmocare_f( "{$g}_fig", 'text', 'label', __( 'Label', 'atmocare' ), array( 'required' => 1 ) ),
							atmocare_f( "{$g}_fig", 'text', 'note', __( 'Note', 'atmocare' ) ),
						),
					)
				),
				atmocare_f( $g, 'file', 'profile_video', __( 'Video clip', 'atmocare' ), array( 'return_format' => 'id', 'mime_types' => 'mp4,webm', 'instructions' => __( 'Optional. MP4 (H.264), square or 4:5, under 8 MB. Loops silently in the box; a click plays it large with sound. Empty hides the clip.', 'atmocare' ) ) ),
				atmocare_f_image( $g, 'profile_video_poster', __( 'Video poster', 'atmocare' ), __( 'Recommended 800 × 800 px. JPEG or WebP under 120 KB. Shown before the video loads.', 'atmocare' ) ),
				atmocare_f( $g, 'text', 'profile_video_label', __( 'Video description (for screen readers)', 'atmocare' ) ),
				atmocare_f_tab( $g, 'aroma', __( 'Aroma Solutions', 'atmocare' ) ),
				atmocare_f_visible( $g, 'aroma', __( 'Aroma Solutions', 'atmocare' ) ),
			),
			atmocare_f_heading( $g, 'aroma' ),
			array(
				atmocare_f( $g, 'textarea', 'aroma_body', __( 'Text', 'atmocare' ), array( 'rows' => 6, 'new_lines' => 'wpautop' ) ),
				atmocare_f_image( $g, 'aroma_image', __( 'Photo', 'atmocare' ), __( 'Recommended 1246 × 1258 px (about 1:1). JPEG or WebP under 250 KB. Set its alt text in the Media Library.', 'atmocare' ) ),
				atmocare_f_tab( $g, 'values', __( 'Vision, Mission & Values', 'atmocare' ) ),
				atmocare_f_visible( $g, 'values', __( 'Vision, Mission & Values', 'atmocare' ) ),
			),
			atmocare_f_heading( $g, 'values' ),
			array(
				atmocare_f( $g, 'text', 'values_highlight', __( 'Second heading line', 'atmocare' ), array( 'instructions' => __( 'Shown on its own line in brand purple.', 'atmocare' ) ) ),
				atmocare_f( $g, 'text', 'vision_title', __( 'Vision card title', 'atmocare' ), array( 'wrapper' => array( 'width' => 50 ) ) ),
				atmocare_f( $g, 'text', 'mission_title', __( 'Mission card title', 'atmocare' ), array( 'wrapper' => array( 'width' => 50 ) ) ),
				$list( 'vision_items', __( 'Vision statements', 'atmocare' ) ),
				$list( 'mission_items', __( 'Mission statements', 'atmocare' ) ),
				atmocare_f( $g, 'text', 'values_label', __( 'Values heading', 'atmocare' ) ),
				atmocare_f(
					$g,
					'repeater',
					'values_items',
					__( 'Values', 'atmocare' ),
					array(
						'layout'       => 'table',
						'max'          => 6,
						'button_label' => __( 'Add value', 'atmocare' ),
						'sub_fields'   => array(
							atmocare_f( "{$g}_val", 'select', 'icon', __( 'Icon', 'atmocare' ), array( 'choices' => $icons, 'required' => 1 ) ),
							atmocare_f( "{$g}_val", 'text', 'title', __( 'Value', 'atmocare' ), array( 'required' => 1 ) ),
						),
					)
				),
			),
			atmocare_f_cta( $g )
		),
	)
);
