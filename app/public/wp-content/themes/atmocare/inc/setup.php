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

		// Block editor: section previews (inc/page-blocks.php) use the site's own styles.
		add_theme_support( 'editor-styles' );
		add_editor_style( array( 'assets/css/style.css', 'assets/css/wordpress.css', 'assets/css/editor.css' ) );

		register_nav_menus(
			array(
				'utility' => __( 'Header — company links (top row)', 'atmocare' ),
				'primary' => __( 'Header — main navigation', 'atmocare' ),
			)
		);

		// Sizes derived from the approved layout (largest rendered width × ~2 for high-density screens).
		add_image_size( 'atmocare_hero_desktop', 2560, 1176, true ); // 1920×882 source ratio.
		add_image_size( 'atmocare_hero_mobile', 828, 1104, true );   // 3:4 portrait crop for phones.
	}
);

// Page cache (Cache Enabler, when installed): it empties itself when a page, article or product is saved, but not for
// Theme Settings, Footer, Shared Sections, menus and categories. Without this those edits show up hours later.
foreach ( array( 'acf/options_page/save', 'wp_update_nav_menu', 'created_term', 'edited_term', 'delete_term', 'customize_save_after' ) as $atmocare_hook ) {
	add_action( $atmocare_hook, static fn() => do_action( 'cache_enabler_clear_complete_cache' ), 99, 0 );
}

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
