<?php
/**
 * Policy page fields (page template "Legal"). The policy text is stored as the page content, so search, SEO and
 * revisions see it: each Heading 2 starts a numbered section and becomes an entry in "On this page". The "Policy
 * sections" field is filled from that content and writes it back when the page is saved.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$g = 'legal';
atmocare_page_fields(
	array( 'key' => 'group_atmo_legal', 'title' => __( 'Policy page', 'atmocare' ), 'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'page-templates/legal.php' ) ) ) ),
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
				'instructions'  => __( 'The site cannot pass the launch check while any policy page is provisional.', 'atmocare' ),
			)
		),
		atmocare_f( $g, 'textarea', 'legal_lead', __( 'Introduction under the title', 'atmocare' ), array( 'rows' => 3, 'new_lines' => '' ) ),
		atmocare_f(
			$g,
			'repeater',
			'legal_sections',
			__( 'Policy sections', 'atmocare' ),
			array(
				'layout'       => 'block',
				'min'          => 1,
				'button_label' => __( 'Add section', 'atmocare' ),
				'instructions' => __( 'Numbers, the "On this page" list and the "Last updated" date (the day this page was last saved) are added automatically.', 'atmocare' ),
				'sub_fields'   => array(
					atmocare_f( 'legal_sec', 'text', 'title', __( 'Heading', 'atmocare' ), array( 'instructions' => __( 'Only the first section may go without a heading.', 'atmocare' ) ) ),
					atmocare_f( 'legal_sec', 'wysiwyg', 'text', __( 'Text', 'atmocare' ), array( 'media_upload' => 0, 'toolbar' => 'full' ) ),
				),
			)
		),
		atmocare_f( $g, 'text', 'legal_more_title', __( 'Heading above the other policies', 'atmocare' ), array( 'default_value' => __( 'Other Policies', 'atmocare' ), 'instructions' => __( 'Lists every other page that uses this template. Empty hides the list.', 'atmocare' ) ) ),
	)
);

/**
 * Splits policy content into sections at each Heading 2.
 *
 * @param string $content Page content.
 * @return array<int, array{title: string, text: string}>
 */
function atmocare_legal_split( string $content ): array {
	$content = trim( preg_replace( '/<!--\s*\/?wp:.*?-->\s*/s', '', $content ) );
	$rows    = array();
	foreach ( preg_split( '/(?=<h2[\s>])/i', $content, -1, PREG_SPLIT_NO_EMPTY ) as $part ) {
		$heading = preg_match( '/^<h2[^>]*>(.*?)<\/h2>/is', $part, $m ) ? $m[0] : '';
		$rows[]  = array(
			'title' => $heading ? trim( html_entity_decode( wp_strip_all_tags( $m[1] ), ENT_QUOTES, 'UTF-8' ) ) : '',
			'text'  => trim( substr( $part, strlen( $heading ) ) ),
		);
	}
	return $rows;
}

add_filter(
	'acf/load_value/key=field_atmo_legal_legal_sections',
	static function ( $value, $post_id ) {
		if ( ! is_numeric( $post_id ) ) {
			return $value;
		}
		return array_map(
			static fn( $r ) => array( 'field_atmo_legal_sec_title' => $r['title'], 'field_atmo_legal_sec_text' => $r['text'] ),
			atmocare_legal_split( (string) get_post_field( 'post_content', (int) $post_id ) )
		);
	},
	20,
	2
);

add_action(
	'acf/save_post',
	static function ( $post_id ) {
		$rows = $_POST['acf']['field_atmo_legal_legal_sections'] ?? null; // phpcs:ignore WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput -- checked by SCF; wp_update_post() filters the HTML by the user's rights.
		if ( ! is_numeric( $post_id ) || ! is_array( $rows ) || 'page-templates/legal.php' !== get_page_template_slug( (int) $post_id ) ) {
			return;
		}
		$content = '';
		foreach ( $rows as $key => $row ) {
			if ( 'acfcloneindex' === $key || ! is_array( $row ) ) {
				continue;
			}
			$title = sanitize_text_field( wp_unslash( $row['field_atmo_legal_sec_title'] ?? '' ) );
			$text  = trim( (string) wp_unslash( $row['field_atmo_legal_sec_text'] ?? '' ) );
			if ( '' !== $title || '' !== $text ) {
				$content .= ( '' !== $title ? '<h2>' . esc_html( $title ) . "</h2>\n" : '' ) . $text . "\n\n";
			}
		}
		if ( '' !== trim( $content ) ) { // Never wipe a policy because of an empty form.
			wp_update_post( array( 'ID' => (int) $post_id, 'post_content' => wp_slash( trim( $content ) ) ) );
		}
	},
	20
);
