<?php
/**
 * Home page fields (front page). Every section has its own show/hide switch; all content is prefilled from the approved HTML.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$g = 'home';

atmocare_page_fields(
	array( 'key' => 'group_atmo_home', 'title' => __( 'Home page sections', 'atmocare' ), 'location' => array( array( array( 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ) ) ) ),
	array_merge(
		// Hero.
		array(
			atmocare_f_tab( $g, 'hero', __( 'Hero banner slides', 'atmocare' ) ),
			atmocare_f_visible( $g, 'hero', __( 'hero', 'atmocare' ) ),
			atmocare_f(
				$g,
				'repeater',
				'hero_slides',
				__( 'Slides', 'atmocare' ),
				array(
					'layout'       => 'block',
					'min'          => 1,
					'max'          => 10,
					'button_label' => __( 'Add slide', 'atmocare' ),
					'instructions' => __( 'Every slide has its own photo, heading, text and buttons. Drag to change the order. One slide shows still; two or more change automatically.', 'atmocare' ),
					'sub_fields'   => array(
						atmocare_f( 'home_hero', 'text', 'title', __( 'Heading', 'atmocare' ), array( 'required' => 1, 'wrapper' => array( 'width' => 50 ) ) ),
						atmocare_f( 'home_hero', 'text', 'eyebrow', __( 'Small label above the heading', 'atmocare' ), array( 'wrapper' => array( 'width' => 50 ), 'instructions' => __( 'Optional. Empty hides it.', 'atmocare' ) ) ),
						atmocare_f( 'home_hero', 'textarea', 'text', __( 'Subtitle', 'atmocare' ), array( 'rows' => 2, 'new_lines' => '', 'instructions' => __( 'Optional. One or two short sentences.', 'atmocare' ) ) ),
						array( 'wrapper' => array( 'width' => 50 ) ) + atmocare_f_link( 'home_hero', 'button_primary', __( 'Main button', 'atmocare' ) ),
						array( 'wrapper' => array( 'width' => 50 ) ) + atmocare_f_link( 'home_hero', 'button_secondary', __( 'Second button', 'atmocare' ) ),
						atmocare_f_image( 'home_hero', 'image', __( 'Desktop photo', 'atmocare' ), __( 'Recommended 2560 × 1176 px (about 2.2:1), minimum 1920 px wide. JPEG or WebP under 400 KB. The heading sits over the left 45%, darkened; keep the subject on the right.', 'atmocare' ), array( 'required' => 1, 'wrapper' => array( 'width' => 50 ) ) ),
						atmocare_f_image( 'home_hero', 'image_mobile', __( 'Mobile photo (optional)', 'atmocare' ), __( 'Recommended 828 × 1104 px (3:4 portrait). JPEG or WebP under 200 KB. Shown on screens up to 768 px wide; the text sits over the lower half. Empty = the desktop photo is cropped instead.', 'atmocare' ), array( 'wrapper' => array( 'width' => 50 ) ) ),
						atmocare_f( 'home_hero', 'text', 'label', __( 'Short slide name', 'atmocare' ), array( 'wrapper' => array( 'width' => 50 ), 'instructions' => __( 'Shown in the "Up next" button and read by screen readers, e.g. "Scent Diffusers". Empty = the heading.', 'atmocare' ) ) ),
						atmocare_f( 'home_hero', 'text', 'focus', __( 'Focal point', 'atmocare' ), array( 'wrapper' => array( 'width' => 50 ), 'placeholder' => '70% 60%', 'instructions' => __( 'Optional. Horizontal and vertical position kept in view when the photo is cropped, e.g. 70% 60%.', 'atmocare' ) ) ),
					),
				)
			),
		),
		// Our products (category cards).
		array(
			atmocare_f_tab( $g, 'products', __( 'Our Products', 'atmocare' ) ),
			atmocare_f_visible( $g, 'products', __( 'Our Products', 'atmocare' ) ),
		),
		atmocare_f_heading( $g, 'products', true ),
		array(
			atmocare_f(
				$g,
				'repeater',
				'products_cards',
				__( 'Cards', 'atmocare' ),
				array(
					'layout'       => 'block',
					'max'          => 6,
					'button_label' => __( 'Add card', 'atmocare' ),
					'instructions' => __( 'Three cards fill one row on desktop; phones swipe through them. The photo, title and text are written for this page only: they do not change when the category is edited under Products > Categories.', 'atmocare' ),
					'sub_fields'   => array(
						atmocare_f_image( 'home_cards', 'image', __( 'Photo', 'atmocare' ), __( 'Recommended 1600 × 1200 px (4:3), minimum 1000 px wide. JPEG or WebP under 250 KB. The card is tall and crops the sides; keep the subject in the middle. The title sits on the lower left.', 'atmocare' ), array( 'required' => 1 ) ),
						atmocare_f( 'home_cards', 'text', 'title', __( 'Title', 'atmocare' ), array( 'required' => 1 ) ),
						atmocare_f( 'home_cards', 'text', 'text', __( 'Short description', 'atmocare' ) ),
						atmocare_f( 'home_cards', 'link', 'link', __( 'Link', 'atmocare' ), array( 'return_format' => 'array', 'required' => 1 ) ),
					),
				)
			),
		),
		// Best sellers.
		array(
			atmocare_f_tab( $g, 'best', __( 'Best Sellers', 'atmocare' ) ),
			atmocare_f_visible( $g, 'best', __( 'Best Sellers', 'atmocare' ) ),
		),
		atmocare_f_heading( $g, 'best', true ),
		array(
			atmocare_f(
				$g,
				'relationship',
				'best_products',
				__( 'Products', 'atmocare' ),
				array(
					'post_type'     => array( 'product' ),
					'filters'       => array( 'search', 'taxonomy' ),
					'max'           => 12,
					'return_format' => 'id',
					'instructions'  => __( 'Optional. Choose and order the products to show. Empty = products marked "Bestseller" (badge field), newest first. Unpublished products are never shown. The section hides when no product is available.', 'atmocare' ),
				)
			),
		),
		// Promotional banner.
		array(
			atmocare_f_tab( $g, 'promo', __( 'Offer banner', 'atmocare' ) ),
			atmocare_f_visible( $g, 'promo', __( 'offer banner', 'atmocare' ) ),
			atmocare_f_image( $g, 'promo_image', __( 'Photo', 'atmocare' ), __( 'Recommended 2560 × 936 px (about 2.7:1), minimum 1600 px wide. JPEG or WebP under 350 KB. The text sits over the left half on a dark fade; keep the subject on the right.', 'atmocare' ) ),
			atmocare_f( $g, 'text', 'promo_title', __( 'Heading', 'atmocare' ) ),
			atmocare_f( $g, 'textarea', 'promo_text', __( 'Text', 'atmocare' ), array( 'rows' => 3, 'new_lines' => '' ) ),
			atmocare_f_link( $g, 'promo_button_primary', __( 'Main button', 'atmocare' ) ),
			atmocare_f_link( $g, 'promo_button_secondary', __( 'Second button', 'atmocare' ) ),
		),
		// Featured products.
		array(
			atmocare_f_tab( $g, 'featured', __( 'Featured', 'atmocare' ) ),
			atmocare_f_visible( $g, 'featured', __( 'Featured', 'atmocare' ) ),
		),
		atmocare_f_heading( $g, 'featured', true ),
		array(
			atmocare_f_link( $g, 'featured_button', __( 'Button beside the heading', 'atmocare' ) ),
			atmocare_f(
				$g,
				'repeater',
				'featured_items',
				__( 'Products', 'atmocare' ),
				array(
					'layout'       => 'table',
					'max'          => 12,
					'button_label' => __( 'Add product', 'atmocare' ),
					'instructions' => __( 'Name, price and photo come from the product in WooCommerce. Unpublished products are skipped; the section hides when none is left.', 'atmocare' ),
					'sub_fields'   => array(
						atmocare_f( 'home_feat', 'post_object', 'product', __( 'Product', 'atmocare' ), array( 'post_type' => array( 'product' ), 'return_format' => 'id', 'required' => 1 ) ),
					),
				)
			),
		),
		// About.
		array(
			atmocare_f_tab( $g, 'about', __( 'About', 'atmocare' ) ),
			atmocare_f_visible( $g, 'about', __( 'About', 'atmocare' ) ),
		),
		atmocare_f_heading( $g, 'about' ),
		array(
			atmocare_f( $g, 'textarea', 'about_body', __( 'Text', 'atmocare' ), array( 'rows' => 5, 'new_lines' => '' ) ),
			atmocare_f( $g, 'textarea', 'about_more', __( 'More text behind "Read more"', 'atmocare' ), array( 'rows' => 5, 'new_lines' => '', 'instructions' => __( 'Optional. Opens under the text when a visitor presses "Read more". Empty hides the link.', 'atmocare' ) ) ),
			atmocare_f_link( $g, 'about_button', __( 'Button', 'atmocare' ) ),
			atmocare_f( $g, 'file', 'about_video', __( 'Video', 'atmocare' ), array( 'return_format' => 'id', 'mime_types' => 'mp4,webm', 'instructions' => __( 'Optional. Silent looping MP4 (H.264), portrait 4:5, about 1080 × 1350 px, under 6 MB. Plays muted. Empty = the poster photo is shown.', 'atmocare' ) ) ),
			atmocare_f_image( $g, 'about_poster', __( 'Poster photo', 'atmocare' ), __( 'Recommended 1080 × 1350 px (4:5 portrait). JPEG or WebP under 200 KB. Shown before the video loads, or instead of it.', 'atmocare' ) ),
			atmocare_f( $g, 'text', 'about_media_label', __( 'Video description (for screen readers)', 'atmocare' ) ),
			atmocare_f( $g, 'text', 'about_stat_number', __( 'Badge number', 'atmocare' ), array( 'instructions' => __( 'e.g. 10. Empty hides the round badge.', 'atmocare' ), 'wrapper' => array( 'width' => 25 ) ) ),
			atmocare_f( $g, 'text', 'about_stat_suffix', __( 'Badge suffix', 'atmocare' ), array( 'wrapper' => array( 'width' => 25 ) ) ),
			atmocare_f( $g, 'text', 'about_stat_unit', __( 'Badge unit', 'atmocare' ), array( 'wrapper' => array( 'width' => 50 ) ) ),
			atmocare_f( $g, 'text', 'about_stat_ring', __( 'Text around the badge', 'atmocare' ), array( 'maxlength' => 110, 'instructions' => __( 'Best at 50–70 characters, up to 110 (longer texts get smaller letters). End with " ·" so the circle joins up.', 'atmocare' ) ) ),
			atmocare_f( $g, 'text', 'about_stat_label', __( 'Badge description (for screen readers)', 'atmocare' ) ),
		),
		// Why choose.
		array(
			atmocare_f_tab( $g, 'why', __( 'Why Choose', 'atmocare' ) ),
			atmocare_f_visible( $g, 'why', __( 'Why Choose', 'atmocare' ) ),
		),
		atmocare_f_heading( $g, 'why', true ),
		array(
			atmocare_f(
				$g,
				'repeater',
				'why_items',
				__( 'Panels', 'atmocare' ),
				array(
					'layout'       => 'block',
					'max'          => 6,
					'button_label' => __( 'Add panel', 'atmocare' ),
					'instructions' => __( 'Five panels fill the row; the hovered panel widens and shows its text.', 'atmocare' ),
					'sub_fields'   => array(
						atmocare_f_image( 'home_whyi', 'image', __( 'Photo', 'atmocare' ), __( 'Recommended 900 × 1350 px (2:3 portrait). JPEG or WebP under 200 KB. Panels are tall and narrow; keep the subject in the centre.', 'atmocare' ), array( 'required' => 1 ) ),
						atmocare_f(
							'home_whyi',
							'select',
							'icon',
							__( 'Icon', 'atmocare' ),
							array(
								'allow_null' => 1,
								'choices'    => array(
									'why-fragrance' => __( 'Fragrance', 'atmocare' ),
									'why-expertise' => __( 'Expertise', 'atmocare' ),
									'why-spaces'    => __( 'Spaces', 'atmocare' ),
									'why-selection' => __( 'Selection', 'atmocare' ),
									'why-support'   => __( 'Support', 'atmocare' ),
								),
								'instructions' => __( 'Icons are part of the theme design. Empty hides the icon.', 'atmocare' ),
							)
						),
						atmocare_f( 'home_whyi', 'text', 'title', __( 'Title', 'atmocare' ), array( 'required' => 1 ) ),
						atmocare_f( 'home_whyi', 'textarea', 'text', __( 'Text', 'atmocare' ), array( 'rows' => 2, 'new_lines' => '' ) ),
					),
				)
			),
		),
		// Recipients (sector marquee).
		array(
			atmocare_f_tab( $g, 'recipients', __( 'Recipients', 'atmocare' ) ),
			atmocare_f_visible( $g, 'recipients', __( 'Recipients', 'atmocare' ) ),
			atmocare_f( $g, 'text', 'recipients_title', __( 'Heading', 'atmocare' ), array( 'wrapper' => array( 'width' => 60 ) ) ),
			atmocare_f( $g, 'text', 'recipients_highlight', __( 'Highlighted word at the end of the heading', 'atmocare' ), array( 'wrapper' => array( 'width' => 40 ) ) ),
			atmocare_f( $g, 'text', 'recipients_text', __( 'Text', 'atmocare' ) ),
			atmocare_f(
				$g,
				'repeater',
				'recipients_items',
				__( 'Sectors', 'atmocare' ),
				array(
					'layout'       => 'table',
					'max'          => 20,
					'button_label' => __( 'Add sector', 'atmocare' ),
					'instructions' => __( 'The list scrolls continuously.', 'atmocare' ),
					'sub_fields'   => array(
						atmocare_f(
							'home_rec',
							'select',
							'icon',
							__( 'Icon', 'atmocare' ),
							array(
								'choices' => array(
									's-apartments' => __( 'Apartments', 'atmocare' ),
									's-malls'      => __( 'Malls', 'atmocare' ),
									's-hotels'     => __( 'Hotels', 'atmocare' ),
									's-offices'    => __( 'Offices', 'atmocare' ),
									's-restaurant' => __( 'Restaurant', 'atmocare' ),
									's-airports'   => __( 'Airports', 'atmocare' ),
									's-events'     => __( 'Events', 'atmocare' ),
									's-bar'        => __( 'Bar', 'atmocare' ),
									's-fitness'    => __( 'Fitness', 'atmocare' ),
									's-spa'        => __( 'Spa', 'atmocare' ),
								),
							)
						),
						atmocare_f( 'home_rec', 'text', 'label', __( 'Sector', 'atmocare' ), array( 'required' => 1 ) ),
					),
				)
			),
		),
		// Testimonials and clients: the page only switches them on or off; their content is shared.
		array(
			atmocare_f_tab( $g, 'testimonials', __( 'Testimonials', 'atmocare' ) ),
			atmocare_f_visible( $g, 'testimonials', __( 'Testimonials', 'atmocare' ) ),
			atmocare_f_shared_help( $g, 'testimonials' ),
			atmocare_f_tab( $g, 'clients', __( 'Clients', 'atmocare' ) ),
			atmocare_f_visible( $g, 'clients', __( 'Clients', 'atmocare' ) ),
			atmocare_f_shared_help( $g, 'clients' ),
		),
		// Blog.
		array(
			atmocare_f_tab( $g, 'blog', __( 'Articles', 'atmocare' ) ),
			atmocare_f_visible( $g, 'blog', __( 'Articles', 'atmocare' ) ),
		),
		atmocare_f_heading( $g, 'blog' ),
		array(
			atmocare_f_link( $g, 'blog_button', __( 'Button beside the heading', 'atmocare' ) ),
			atmocare_f(
				$g,
				'relationship',
				'blog_posts',
				__( 'Articles', 'atmocare' ),
				array(
					'post_type'     => array( 'post' ),
					'filters'       => array( 'search' ),
					'max'           => 6,
					'return_format' => 'id',
					'instructions'  => __( 'Optional. Empty = the three newest articles.', 'atmocare' ),
				)
			),
		),
		// FAQ.
		array(
			atmocare_f_tab( $g, 'faq', __( 'FAQ', 'atmocare' ) ),
			atmocare_f_visible( $g, 'faq', __( 'FAQ', 'atmocare' ) ),
		),
		atmocare_f_heading( $g, 'faq', true ),
		array(
			atmocare_f(
				$g,
				'repeater',
				'faq_items',
				__( 'Questions', 'atmocare' ),
				array(
					'layout'       => 'block',
					'max'          => 20,
					'button_label' => __( 'Add question', 'atmocare' ),
					'instructions' => __( 'Each question opens to show its answer. With no questions the section is hidden.', 'atmocare' ),
					'sub_fields'   => array(
						atmocare_f( 'home_faq', 'text', 'question', __( 'Question', 'atmocare' ), array( 'required' => 1 ) ),
						atmocare_f( 'home_faq', 'textarea', 'answer', __( 'Answer', 'atmocare' ), array( 'rows' => 3, 'new_lines' => '', 'required' => 1 ) ),
					),
				)
			),
		),
		atmocare_f_cta( $g )
	)
);
