<?php
/**
 * Front-end assets. One registered handle per library; page scripts are added by the templates that need them.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Asset URL with a cache-busting version based on the file's modification time.
 */
function atmocare_asset_version( string $relative ): string {
	$path = get_theme_file_path( $relative );
	return is_readable( $path ) ? (string) filemtime( $path ) : ATMOCARE_VERSION;
}

add_action(
	'wp_enqueue_scripts',
	function () {
		$footer_defer = array(
			'strategy'  => 'defer',
			'in_footer' => true,
		);

		// Swiper 14.5.0, vendored once (Document 17, Section 3). Enqueued by templates that render a rail.
		wp_register_style( 'swiper', get_theme_file_uri( 'assets/vendor/swiper/swiper-bundle.min.css' ), array(), '14.5.0' );
		wp_register_script( 'swiper', get_theme_file_uri( 'assets/vendor/swiper/swiper-bundle.min.js' ), array(), '14.5.0', $footer_defer );

		wp_enqueue_style( 'atmocare', get_theme_file_uri( 'assets/css/style.css' ), array(), atmocare_asset_version( 'assets/css/style.css' ) );
		wp_enqueue_style( 'atmocare-wp', get_theme_file_uri( 'assets/css/wordpress.css' ), array( 'atmocare' ), atmocare_asset_version( 'assets/css/wordpress.css' ) );

		// Approved master SmoothScroll.js, unchanged, loaded once before the main script (Document 17, Section 8).
		wp_enqueue_script( 'atmocare-smoothscroll', get_theme_file_uri( 'assets/js/smoothscroll.js' ), array(), '1.0.0', $footer_defer );
		wp_enqueue_script( 'atmocare-main', get_theme_file_uri( 'assets/js/main.js' ), array( 'atmocare-smoothscroll' ), atmocare_asset_version( 'assets/js/main.js' ), $footer_defer );
		wp_localize_script(
			'atmocare-main',
			'atmocareData',
			array(
				'searchEndpoint' => esc_url_raw( rest_url( 'atmocare/v1/search' ) ),
				'shopUrl'        => function_exists( 'wc_get_page_permalink' ) ? esc_url_raw( wc_get_page_permalink( 'shop' ) ) : esc_url_raw( home_url( '/' ) ),
				'currency'       => function_exists( 'get_woocommerce_currency' ) ? get_woocommerce_currency() : 'AED',
				// Side cart: WooCommerce Store API (cart read, quantity, remove) with its nonce.
				'cartApi'        => esc_url_raw( rest_url( 'wc/store/v1/cart' ) ),
				'storeNonce'     => wp_create_nonce( 'wc_store_api' ),
				'cartUrl'        => function_exists( 'wc_get_cart_url' ) ? esc_url_raw( wc_get_cart_url() ) : '',
				'checkoutUrl'    => function_exists( 'wc_get_checkout_url' ) ? esc_url_raw( wc_get_checkout_url() ) : '',
				'onCart'         => function_exists( 'is_cart' ) && ( is_cart() || is_checkout() ),
				'i18n'           => array(
					'yourCart'  => __( 'Your Cart', 'atmocare' ),
					'close'     => __( 'Close cart', 'atmocare' ),
					'cancelOrder'   => __( 'Cancel this order?', 'atmocare' ),
					'deleteAddress' => __( 'Delete this address?', 'atmocare' ),
					'loading'   => __( 'Loading your cart…', 'atmocare' ),
					'empty'     => __( 'Your cart is empty.', 'atmocare' ),
					'continue'  => __( 'Continue Shopping', 'atmocare' ),
					'subtotal'  => __( 'Subtotal', 'atmocare' ),
					'note'      => __( 'Shipping and VAT are calculated at checkout.', 'atmocare' ),
					'viewCart'  => __( 'View Cart', 'atmocare' ),
					'checkout'  => __( 'Checkout', 'atmocare' ),
					'decrease'  => __( 'Decrease quantity of %s', 'atmocare' ),
					'increase'  => __( 'Increase quantity of %s', 'atmocare' ),
					'remove'    => __( 'Remove %s', 'atmocare' ),
					'loadError' => __( 'The cart could not be loaded. Please open the cart page.', 'atmocare' ),
				),
			)
		);

		// Card-rail initializer: depends on Swiper, enqueued on demand via atmocare_enqueue_rails().
		wp_register_script( 'atmocare-rails', get_theme_file_uri( 'assets/js/rails.js' ), array( 'swiper', 'atmocare-main' ), atmocare_asset_version( 'assets/js/rails.js' ), $footer_defer );
	}
);

// Every front-end script prints in the footer, so jQuery and the WooCommerce scripts do not block the first paint
// (theme scripts already run deferred from the footer; nothing here needs to run in the head).
// jQuery Migrate is dropped: nothing on this site needs it.
add_action(
	'wp_enqueue_scripts',
	function () {
		$scripts = wp_scripts();
		foreach ( array_keys( $scripts->registered ) as $handle ) {
			$scripts->add_data( $handle, 'group', 1 );
		}
		if ( isset( $scripts->registered['jquery'] ) ) {
			$scripts->registered['jquery']->deps = array_diff( $scripts->registered['jquery']->deps, array( 'jquery-migrate' ) );
		}
	},
	100
);

// The HTML preloads its two body weights; keep that.
add_action(
	'wp_head',
	function () {
		foreach ( array( 'Regular', 'Light' ) as $weight ) {
			printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( get_theme_file_uri( "assets/fonts/NeueMontreal-{$weight}.woff2" ) ) );
		}
		echo "<script>document.documentElement.classList.add('js');</script>\n";
	},
	2
);

/**
 * Load Swiper and the shared rail initializer. Call from a template that renders a rail with 2+ items.
 */
function atmocare_enqueue_rails(): void {
	wp_enqueue_style( 'swiper' );
	wp_enqueue_script( 'atmocare-rails' );
}

// Policy pages: highlights the section being read in "On this page".
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( is_page_template( 'page-templates/legal.php' ) ) {
			wp_enqueue_script( 'atmocare-legal', get_theme_file_uri( 'assets/js/legal.js' ), array(), atmocare_asset_version( 'assets/js/legal.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
		}
	}
);

// Staging and live load the minified copy of each theme stylesheet and script (made by scripts/build-assets.sh).
// Local development loads the source files.
if ( 'local' !== wp_get_environment_type() && ! ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ) {
	foreach ( array( 'style_loader_src', 'script_loader_src' ) as $atmocare_hook ) {
		add_filter(
			$atmocare_hook,
			static function ( $src ) {
				$base = get_theme_file_uri( 'assets/' );
				if ( is_string( $src ) && str_starts_with( $src, $base ) && preg_match( '#^((?:css|js)/[a-z-]+)\.(css|js)(?=\?|$)#', substr( $src, strlen( $base ) ), $m ) && is_readable( get_theme_file_path( "assets/{$m[1]}.min.{$m[2]}" ) ) ) {
					return str_replace( "{$m[1]}.{$m[2]}", "{$m[1]}.min.{$m[2]}", $src );
				}
				return $src;
			}
		);
	}
	unset( $atmocare_hook );
}
