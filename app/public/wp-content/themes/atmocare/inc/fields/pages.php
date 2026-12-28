<?php
/**
 * Inner-page banner (About, Clients, Contact, Scent Contracting, Blog) and the Blog page settings (listing, article pages).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

// Used on its own by the Shop page, and as the first section of every page group with 'banner' => true.
$atmocare_shop = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'shop' ) : 0;
atmocare_page_fields(
	array( 'key' => 'group_atmo_page_banner', 'title' => __( 'Shop page sections', 'atmocare' ), 'location' => array( array( array( 'param' => 'page', 'operator' => '==', 'value' => (string) $atmocare_shop ) ) ) ),
	array(
		atmocare_f_tab( 'banner', 'banner', __( 'Page banner', 'atmocare' ) ),
		atmocare_f_visible( 'banner', 'banner', __( 'page banner', 'atmocare' ) ),
		atmocare_f_image( 'banner', 'banner_image', __( 'Banner photo', 'atmocare' ), __( 'Recommended 2560 × 646 px (about 4:1), minimum 1920 px wide. JPEG or WebP under 300 KB. The title sits on the left over a dark fade; phones crop the sides, so keep the subject in the centre-right.', 'atmocare' ) ),
		atmocare_f( 'banner', 'text', 'banner_title', __( 'Banner heading', 'atmocare' ), array( 'instructions' => __( 'Empty = the page title.', 'atmocare' ) ) ),
		atmocare_f( 'banner', 'text', 'banner_text', __( 'Banner text', 'atmocare' ), array( 'instructions' => __( 'One short line under the heading. Leave empty to hide it.', 'atmocare' ) ) ),
		atmocare_f( 'banner', 'text', 'banner_title_best', __( 'Banner heading: Bestseller list', 'atmocare' ), array( 'instructions' => __( 'Empty = "Best Sellers". Category pages have their own banner heading under Products > Categories.', 'atmocare' ) ) ),
		atmocare_f( 'banner', 'text', 'banner_title_sale', __( 'Banner heading: Sale list', 'atmocare' ), array( 'instructions' => __( 'Empty = "Sale".', 'atmocare' ) ) ),
		atmocare_f( 'banner', 'text', 'banner_title_new', __( 'Banner heading: New products list', 'atmocare' ), array( 'instructions' => __( 'Empty = "New / Latest".', 'atmocare' ) ) ),
	)
);

$g = 'blogpage';
atmocare_page_fields(
	array( 'key' => 'group_atmo_blog_page', 'banner' => true, 'title' => __( 'Blog page sections', 'atmocare' ), 'location' => array( array( array( 'param' => 'page_type', 'operator' => '==', 'value' => 'posts_page' ) ) ) ),
	array_merge(
		array( atmocare_f_tab( $g, 'list', __( 'Listing', 'atmocare' ) ), atmocare_f_visible( $g, 'articles', __( 'article list', 'atmocare' ) ) ),
		atmocare_f_heading( $g, 'articles' ),
		array(
			atmocare_f( $g, 'text', 'more_label', __( 'Load more button text', 'atmocare' ) ),
			atmocare_f_tab( $g, 'single', __( 'Article pages', 'atmocare' ) ),
			atmocare_f_link( $g, 'post_shop_button', __( 'Button beside each article', 'atmocare' ) ),
			atmocare_f( $g, 'text', 'post_author_label', __( '"Written by" value', 'atmocare' ) ),
			atmocare_f_visible( $g, 'related', __( 'Related Articles', 'atmocare' ) ),
		),
		atmocare_f_heading( $g, 'related' ),
		array( atmocare_f_link( $g, 'related_button', __( 'Button beside the Related Articles heading', 'atmocare' ) ) ),
		atmocare_f_cta( $g )
	)
);
