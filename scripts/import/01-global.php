<?php
/**
 * Global prefill: pages, product categories, menus and Theme Settings, from the approved HTML and the owner's decisions.
 * Idempotent: re-running never duplicates and never overwrites editor changes.
 */

defined( 'WP_CLI' ) || exit;
require __DIR__ . '/lib.php';

// Pages (slugs follow the approved HTML file names).
$home = atmo_page( 'home', 'Home' );
atmo_page( 'about', 'About Us', 'page-templates/about.php' );
atmo_page( 'clients', 'Clients', 'page-templates/clients.php' );
atmo_page( 'contact', 'Contact', 'page-templates/contact.php' );
atmo_page( 'scent-contracting', 'Scent Contracting', 'page-templates/scent-contracting.php' );
$blog = atmo_page( 'blog', 'Blog' );
foreach ( array(
	'privacy-policy'               => 'Privacy Policy',
	'terms-and-conditions'         => 'Terms and Conditions',
	'shipping-and-delivery-policy' => 'Shipping and Delivery Policy',
	'refund-and-returns-policy'    => 'Refund and Returns Policy',
) as $slug => $title ) {
	atmo_page( $slug, $title, 'page-templates/legal.php' );
}
// WooCommerce created a draft-content refund page with another slug; retire it in favour of the HTML one.
$wc_refund = get_page_by_path( 'refund_returns' );
if ( $wc_refund ) {
	wp_trash_post( $wc_refund->ID );
}
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home );
update_option( 'page_for_posts', $blog );
update_option( 'wp_page_for_privacy_policy', get_page_by_path( 'privacy-policy' )->ID );

// Six product categories named by the owner (2026-12-17). Managed in WooCommerce afterwards.
foreach ( array( 'Scent Solutions', 'Aromatic Oils', 'Home Fragrance', 'Car Fragrance', 'Other Aromatic Products', 'Perfumes' ) as $i => $name ) {
	$slug = sanitize_title( $name );
	$term = get_term_by( 'slug', $slug, 'product_cat' );
	$id   = $term ? $term->term_id : wp_insert_term( $name, 'product_cat', array( 'slug' => $slug ) )['term_id'];
	update_term_meta( $id, 'order', $i + 1 );
}

$shop = wc_get_page_permalink( 'shop' );
atmo_menu( 'utility', 'Header — company links', array( array( 'About Us', 'page:about' ), array( 'Clients', 'page:clients' ), array( 'Blog', 'page:blog' ), array( 'Contact', 'page:contact' ) ) );
atmo_menu(
	'primary',
	'Header — main navigation',
	array(
		array( 'Home', home_url( '/' ) ),
		array( 'Scent Solutions', 'cat:scent-solutions' ),
		array( 'Aromatic Oils', 'cat:aromatic-oils' ),
		array( 'Scent Contracting', 'page:scent-contracting' ),
		array( 'Bestseller', add_query_arg( 'show', 'best', $shop ) ),
		array( 'Sale', add_query_arg( 'show', 'sale', $shop ) ),
		array( 'Shop All', $shop ),
	)
);
atmo_menu( 'footer_quick', 'Footer — Quick Links', array( array( 'Home', home_url( '/' ) ), array( 'About Us', 'page:about' ), array( 'Clients', 'page:clients' ), array( 'Shop', $shop ), array( 'Blog', 'page:blog' ), array( 'Contact', 'page:contact' ) ) );
atmo_menu( 'footer_products', 'Footer — Products', array( array( 'Scent Solutions', 'cat:scent-solutions' ), array( 'Aromatic Oils', 'cat:aromatic-oils' ), array( 'Scent Contracting', 'page:scent-contracting' ) ) );
atmo_menu( 'legal', 'Footer — legal links', array( array( 'Privacy Policy', 'page:privacy-policy' ), array( 'Shipping and Delivery Policy', 'page:shipping-and-delivery-policy' ), array( 'Refund and Returns Policy', 'page:refund-and-returns-policy' ), array( 'Terms and Conditions', 'page:terms-and-conditions' ) ) );

// Theme Settings, prefilled from the approved HTML header and footer.
$o = 'option';
atmo_field( 'header_logo', atmo_media( 'assets/img/brand/logo-header.png', 'Atmocare' ), $o );
atmo_field( 'header_phone', '+971 4 256 52 44', $o );
atmo_field( 'search_placeholder', 'Search diffusers, aromatic oils…', $o );
atmo_field( 'footer_logo', atmo_media( 'assets/img/brand/foot_logo.png', 'Atmocare' ), $o );
atmo_field( 'footer_text', 'Scent, hygiene and industrial product solutions for homes, businesses and commercial spaces across the UAE.', $o );
atmo_field( 'follow_title', 'Follow Us', $o );
atmo_field(
	'social_links',
	array(
		array( 'network' => 'instagram', 'url' => 'https://www.instagram.com/atmocare/' ),
		array( 'network' => 'facebook', 'url' => 'https://www.facebook.com/AtmoCare-103329941428713' ),
		array( 'network' => 'linkedin', 'url' => 'https://www.linkedin.com/company/54312766/' ),
		array( 'network' => 'youtube', 'url' => '' ), // HTML placeholder: channel URL not supplied, so the icon stays hidden.
	),
	$o
);
atmo_field( 'footer_quick_title', 'Quick Links', $o );
atmo_field( 'footer_products_title', 'Products', $o );
atmo_field( 'address_title', 'Address', $o );
atmo_field( 'address', "Office 105,\nAl Kazan Building,\nUmm Ramool, Dubai,\nUnited Arab Emirates", $o );
atmo_field( 'contact_title', 'Contact', $o );
atmo_field(
	'contact_groups',
	array(
		array( 'title' => 'Phone', 'entries' => array( array( 'kind' => 'phone', 'value' => '+971 50 230 2023' ), array( 'kind' => 'phone', 'value' => '+971 52 392 5321' ) ) ),
		array( 'title' => 'Landline', 'entries' => array( array( 'kind' => 'phone', 'value' => '+971 4 256 52 44' ) ) ),
		array( 'title' => 'Email', 'entries' => array( array( 'kind' => 'email', 'value' => 'info@atmocare.com' ) ) ),
	),
	$o
);
atmo_field( 'copyright', '© {year} Atmocare International LLC. All Rights Reserved.', $o );
atmo_field( 'credit_image', atmo_media( 'assets/img/brand/credit-intersmart.png', 'Designed and developed by Intersmart' ), $o );
atmo_field( 'credit_link', array( 'url' => 'https://www.intersmart.in', 'title' => 'Intersmart', 'target' => '_blank' ), $o );
atmo_field( 'float_visible', 1, $o );
atmo_field( 'whatsapp_number', '+971 50 230 2023', $o );
atmo_field( 'contact_email', 'info@atmocare.com', $o );

$icon = atmo_media( 'assets/img/brand/favicon.png', '' );
if ( $icon && ! get_option( 'site_icon' ) ) {
	update_option( 'site_icon', $icon );
}
update_option( 'blogname', 'Atmocare' );
update_option( 'blogdescription', 'Sensible Scent Solutions in Dubai, UAE' );

WP_CLI::success( 'Global content imported.' );
