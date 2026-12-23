<?php
/**
 * Enquiry products: "How is it sold?" on a product (Product details). An enquiry product cannot be bought anywhere; an
 * Enquire button takes the place of Add to Cart and Buy Now and opens the enquiry form with the product already chosen.
 * The form, its checks, the emails and the Enquiries list are the ones of the Contact page (inc/contact-form.php).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether a product (or the parent of a variation) is sold by enquiry only.
 */
function atmocare_is_enquiry( WC_Product $product ): bool {
	return 'enquiry' === get_post_meta( $product->get_parent_id() ?: $product->get_id(), 'sales_model', true );
}

// WooCommerce checks this for every way into the cart: links, AJAX, the Store API, saved carts and "Order again".
foreach ( array( 'woocommerce_is_purchasable', 'woocommerce_variation_is_purchasable' ) as $atmocare_hook ) {
	add_filter( $atmocare_hook, static fn( $can, $product ) => $can && ! atmocare_is_enquiry( $product ), 20, 2 );
}

/**
 * Published enquiry products for the form's dropdown: ID => name.
 */
function atmocare_enquiry_products(): array {
	static $list = null;
	if ( null === $list ) {
		$posts = get_posts( array( 'post_type' => 'product', 'post_status' => 'publish', 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC', 'meta_key' => 'sales_model', 'meta_value' => 'enquiry' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		$list  = array_combine( wp_list_pluck( $posts, 'ID' ), wp_list_pluck( $posts, 'post_title' ) );
	}
	return $list;
}

/**
 * The Enquire button.
 *
 * @param WC_Product $product Product.
 * @param string     $class   Button classes.
 */
function atmocare_enquire_button( WC_Product $product, string $class ): string {
	return sprintf(
		'<button class="%s" type="button" aria-haspopup="dialog" data-enquire="%d">%s%s<span class="visually-hidden"> %s</span></button>',
		esc_attr( $class ),
		$product->get_id(),
		atmocare_icon( 'i-mail', 'icon icon--sm' ),
		esc_html__( 'Enquire Now', 'atmocare' ),
		/* translators: %s: product name */
		esc_html( sprintf( __( 'about %s', 'atmocare' ), $product->get_name() ) )
	);
}

/**
 * ID of the Contact page, which holds the form texts and the recipient.
 */
function atmocare_contact_page_id(): int {
	$pages = get_pages( array( 'meta_key' => '_wp_page_template', 'meta_value' => 'page-templates/contact.php', 'number' => 1, 'hierarchical' => false ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	return (int) ( $pages[0]->ID ?? 0 );
}

// The popup, on every page that can show product cards (the shop also loads cards later). Not on the Contact page,
// which has the same form, nor in the cart and checkout.
add_action(
	'wp_footer',
	static function () {
		if ( is_cart() || is_checkout() || is_page_template( 'page-templates/contact.php' ) || ! atmocare_enquiry_products() ) {
			return;
		}
		wp_enqueue_script( 'atmocare-contact' );
		?>
		<dialog class="enq-pop" data-enquiry-dialog aria-labelledby="enq-title">
			<button class="pay-pop__close" type="button" aria-label="<?php esc_attr_e( 'Close', 'atmocare' ); ?>" data-enquiry-close><?php echo atmocare_icon( 'i-close', 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
			<h2 class="enq-pop__title" id="enq-title" tabindex="-1"><?php esc_html_e( 'Product enquiry', 'atmocare' ); ?></h2>
			<p class="enq-pop__text"><?php esc_html_e( 'Tell us what you need and our team will get back to you.', 'atmocare' ); ?></p>
			<?php get_template_part( 'template-parts/components/enquiry-form', null, array( 'post_id' => atmocare_contact_page_id(), 'products' => atmocare_enquiry_products() ) ); ?>
		</dialog>
		<?php
	},
	5
);
