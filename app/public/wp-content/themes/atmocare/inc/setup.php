<?php
/**
 * Theme supports, menus and image sizes.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'atmocare', get_theme_file_path( 'languages' ) );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'woocommerce' );

		register_nav_menus(
			array(
				'utility'         => __( 'Header — company links (top row)', 'atmocare' ),
				'primary'         => __( 'Header — main navigation', 'atmocare' ),
				'footer_quick'    => __( 'Footer — Quick Links', 'atmocare' ),
				'footer_products' => __( 'Footer — Products', 'atmocare' ),
				'legal'           => __( 'Footer — legal links', 'atmocare' ),
			)
		);

		// Sizes derived from the approved layout (largest rendered width × ~2 for high-density screens).
		add_image_size( 'atmocare_hero_desktop', 2560, 1176, true ); // 1920×882 source ratio.
		add_image_size( 'atmocare_hero_mobile', 828, 1104, true );   // 3:4 portrait crop for phones.
	}
);

// Development and staging stay out of search engines (Document 02, Section 10). The live flag is blog_public.
add_filter(
	'wp_robots',
	function ( array $robots ): array {
		if ( 'production' !== wp_get_environment_type() || ! get_option( 'blog_public' ) ) {
			$robots['noindex']   = true;
			$robots['nofollow']  = true;
			$robots['noarchive'] = true;
		}
		return $robots;
	}
);

// Resized copies (every size WordPress generates) are saved as WebP; the uploaded original keeps its format.
// About 30% smaller than JPEG at the same quality, and WebP keeps PNG transparency.
add_filter(
	'image_editor_output_format',
	static fn( array $formats ): array => $formats + array(
		'image/jpeg' => 'image/webp',
		'image/png'  => 'image/webp',
	)
);
