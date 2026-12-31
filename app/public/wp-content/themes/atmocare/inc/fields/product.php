<?php
/**
 * Store field groups: product details (fragrance notes, specifications, badge),
 * product-category banners and fragrance-family tile images.
 *
 * Contract for templates (WP-B renders these; each section and its heading render only when it has rows):
 *   fragrance_top / fragrance_heart / fragrance_base : repeater of { note_name (text), note_image (image ID) }
 *   specifications                                   : repeater of { spec_label (text), spec_value (text) }
 *   product_subtitle                                 : text line shown above the title and on cards
 *   product_badge                                    : '' | 'new' | 'bestseller'  (Sale comes from the sale price)
 *   banner_image, intro (product_cat term)           : shop hero image ID, intro text
 *   tile_image (pa_fragrance-family term)            : filter tile image ID
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$g = 'product';

$atmocare_note_rows = function ( string $tier, string $label ) use ( $g ): array {
	return atmocare_f(
		$g,
		'repeater',
		"fragrance_{$tier}",
		$label,
		array(
			'layout'       => 'table',
			'button_label' => __( 'Add note', 'atmocare' ),
			'max'          => 12,
			'sub_fields'   => array(
				atmocare_f( "{$g}_{$tier}", 'text', 'note_name', __( 'Note', 'atmocare' ), array( 'required' => 1 ) ),
				atmocare_f_image( "{$g}_{$tier}", 'note_image', __( 'Image', 'atmocare' ), __( 'Recommended 320 × 320 px (1:1), minimum 160 px. JPEG or WebP under 60 KB. Shown as a small round thumbnail; keep the ingredient centred. Optional: without an image the note shows its name only.', 'atmocare' ) ),
			),
		)
	);
};

acf_add_local_field_group(
	array(
		'key'      => 'group_atmo_product',
		'title'    => __( 'Product details', 'atmocare' ),
		'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'product' ) ) ),
		'position' => 'normal',
		'fields'   => array(
			atmocare_f(
				$g,
				'button_group',
				'sales_model',
				__( 'How is it sold?', 'atmocare' ),
				array(
					'choices'       => array( 'payment' => __( 'Online payment', 'atmocare' ), 'enquiry' => __( 'Enquiry only', 'atmocare' ) ),
					'default_value' => 'payment',
					'instructions'  => __( 'Enquiry only: an "Enquire Now" button replaces Add to Cart and Buy Now everywhere, and the product cannot be bought online. A price, if you enter one, is still shown; leave it empty to show none.', 'atmocare' ),
				)
			),
			atmocare_f_image( $g, 'card_image', __( 'Product card photo', 'atmocare' ), __( 'Optional. Cut-out product on a transparent background, trimmed tight, about 600 px tall (PNG or WebP under 120 KB). Used on product cards; empty = the main product image.', 'atmocare' ), array( 'mime_types' => 'png,webp' ) ),
			atmocare_f( $g, 'text', 'product_subtitle', __( 'Product line', 'atmocare' ), array( 'instructions' => __( 'Short line above the product name and on product cards, e.g. "Scent Diffuser · Medium Area". Leave empty to hide it.', 'atmocare' ) ) ),
			atmocare_f(
				$g,
				'select',
				'product_badge',
				__( 'Badge', 'atmocare' ),
				array(
					'choices'      => array(
						''           => __( 'None', 'atmocare' ),
						'new'        => __( 'New', 'atmocare' ),
						'bestseller' => __( 'Bestseller', 'atmocare' ),
					),
					'allow_null'   => 0,
					'instructions' => __( 'Shown on product cards and the main product photo. When a sale price is set, "Save N%" appears automatically.', 'atmocare' ),
				)
			),
			atmocare_f(
				$g,
				'repeater',
				'product_features',
				__( 'Key features', 'atmocare' ),
				array(
					'instructions' => __( 'Optional short points shown as a ticked two-column list under the description. Keep each under about 40 characters. The line above the description is the Tagline box under the product name.', 'atmocare' ),
					'layout'       => 'table',
					'button_label' => __( 'Add feature', 'atmocare' ),
					'max'          => 10,
					'sub_fields'   => array( atmocare_f( "{$g}_feature", 'text', 'feature_text', __( 'Feature', 'atmocare' ), array( 'required' => 1, 'maxlength' => 80 ) ) ),
				)
			),
			atmocare_f_tab( $g, 'details', __( 'Details', 'atmocare' ) ),
			atmocare_f( $g, 'wysiwyg', 'product_details', __( 'Details', 'atmocare' ), array( 'media_upload' => 0, 'instructions' => __( 'Optional. Longer text for the Details tab on the product page. Empty = no Details tab.', 'atmocare' ) ) ),
			atmocare_f_tab( $g, 'notes', __( 'Fragrance Notes', 'atmocare' ) ),
			atmocare_f( $g, 'message', 'notes_help', '', array( 'message' => __( 'Optional. Leave all three lists empty and the Fragrance Notes section, including its heading, is not shown on the product page. An empty list (e.g. no Base Notes) hides only that list.', 'atmocare' ) ) ),
			$atmocare_note_rows( 'top', __( 'Top notes', 'atmocare' ) ),
			$atmocare_note_rows( 'heart', __( 'Heart notes', 'atmocare' ) ),
			$atmocare_note_rows( 'base', __( 'Base notes', 'atmocare' ) ),
			atmocare_f_tab( $g, 'specs', __( 'Specifications', 'atmocare' ) ),
			atmocare_f(
				$g,
				'repeater',
				'specifications',
				__( 'Specifications', 'atmocare' ),
				array(
					'layout'       => 'table',
					'button_label' => __( 'Add specification', 'atmocare' ),
					'max'          => 30,
					'instructions' => __( 'Optional. With no rows the Specifications section and its tab are not shown.', 'atmocare' ),
					'sub_fields'   => array(
						atmocare_f( "{$g}_spec", 'text', 'spec_label', __( 'Label', 'atmocare' ), array( 'required' => 1 ) ),
						atmocare_f( "{$g}_spec", 'text', 'spec_value', __( 'Value', 'atmocare' ), array( 'required' => 1 ) ),
					),
				)
			),
		),
	)
);

acf_add_local_field_group(
	array(
		'key'      => 'group_atmo_product_cat',
		'title'    => __( 'Category page', 'atmocare' ),
		'location' => array( array( array( 'param' => 'taxonomy', 'operator' => '==', 'value' => 'product_cat' ) ) ),
		'fields'   => array(
			atmocare_f_image( 'pcat', 'banner_image', __( 'Banner image', 'atmocare' ), __( 'Recommended 2560 × 800 px (16:5), minimum 1600 px wide. JPEG or WebP under 350 KB. Shown full width at the top of this category; the sides crop on phones, so keep the subject in the centre.', 'atmocare' ) ),
			atmocare_f( 'pcat', 'text', 'banner_title', __( 'Banner heading', 'atmocare' ), array( 'instructions' => __( 'Large heading on the banner of this category page. Empty = the category name.', 'atmocare' ) ) ),
			atmocare_f( 'pcat', 'text', 'banner_text', __( 'Banner text', 'atmocare' ), array( 'instructions' => __( 'One short line under the shop heading on this category. Leave empty to hide it.', 'atmocare' ) ) ),
			atmocare_f( 'pcat', 'text', 'list_title', __( 'Heading above the products', 'atmocare' ), array( 'instructions' => __( 'e.g. "Shop All Aroma Oils". Empty = the category name, shown only when the banner heading is different.', 'atmocare' ) ) ),
			atmocare_f( 'pcat', 'textarea', 'intro', __( 'Category introduction', 'atmocare' ), array( 'rows' => 6, 'new_lines' => 'wpautop', 'instructions' => __( 'Shown below the product grid, on the first page of the list only. Separate paragraphs with an empty line.', 'atmocare' ) ) ),
			atmocare_f( 'pcat', 'true_false', 'menu_visible', __( 'Show in the Shop by Category menu', 'atmocare' ), array( 'default_value' => 1, 'ui' => 1, 'instructions' => __( 'Switch off to leave this category out of the menu, e.g. until its products are ready.', 'atmocare' ) ) ),
			atmocare_f_image( 'pcat', 'menu_image', __( 'Menu image', 'atmocare' ), __( 'Recommended 800 × 940 px (portrait, about 6:7), JPG or WebP under 200 KB. Shown in the Shop by Category menu (wide screens). Empty = the banner image.', 'atmocare' ) ),
		),
	)
);

acf_add_local_field_group(
	array(
		'key'      => 'group_atmo_family_term',
		'title'    => __( 'Filter tile', 'atmocare' ),
		'location' => array( array( array( 'param' => 'taxonomy', 'operator' => '==', 'value' => 'pa_fragrance-family' ) ) ),
		'fields'   => array(
			atmocare_f_image( 'family', 'tile_image', __( 'Tile image', 'atmocare' ), __( 'Recommended 240 × 240 px (1:1), JPEG or WebP under 40 KB. Shown as the small picture tile in the shop filter.', 'atmocare' ) ),
		),
	)
);
