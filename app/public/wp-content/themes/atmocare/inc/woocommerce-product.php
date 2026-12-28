<?php
/**
 * Single-product presentation. Native WooCommerce owns cart/review processing.
 * Template overrides are limited to the layout, purchase controls, tabs and rails.
 *
 * @package Atmocare
 */
defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', function () {
	if ( ! is_product() ) {
		return;
	}
	wp_enqueue_style( 'atmocare-product', get_theme_file_uri( 'assets/css/product.css' ), array( 'atmocare' ), atmocare_asset_version( 'assets/css/product.css' ) );
	wp_enqueue_script( 'atmocare-product', get_theme_file_uri( 'assets/js/product.js' ), array( 'atmocare-main', 'jquery', 'wc-add-to-cart-variation' ), atmocare_asset_version( 'assets/js/product.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	// Register rail CSS before the head is printed (templates enqueue too late for CSS).
	atmocare_enqueue_rails();
} );

// Variation Swatches for WooCommerce: product.css styles its swatches in the approved design instead of its own
// stylesheet, and its script loads on product pages only.
add_action( 'wp_enqueue_scripts', function () {
	wp_dequeue_style( 'woo-variation-swatches' );
	if ( ! is_product() ) {
		wp_dequeue_script( 'woo-variation-swatches' );
	}
}, 99 );

add_action( 'wp', function () {
	if ( ! is_product() ) {
		return;
	}
	remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
	remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10 );
	remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20 );
	add_action( 'woocommerce_before_single_product_summary', function () { get_template_part( 'template-parts/product/gallery' ); }, 20 );
	foreach ( array( 'title' => 5, 'rating' => 10, 'price' => 10, 'excerpt' => 20, 'meta' => 40, 'sharing' => 50 ) as $part => $priority ) {
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_' . $part, $priority );
	}
	add_action( 'woocommerce_single_product_summary', function () { get_template_part( 'template-parts/product/summary' ); }, 5 );
} );

/** Keep the native price HTML (tax suffixes, ranges and extension filters included). */
function atmocare_product_price( WC_Product $product ): string {
	$html = $product->get_price_html();
	if ( '' === $html ) {
		return '';
	}
	// CSS orders the current price before the struck-through regular price.
	$tags = new WP_HTML_Tag_Processor( $html );
	$has_sale = false;
	while ( $tags->next_tag() ) {
		if ( 'DEL' === $tags->get_tag() ) {
			$tags->add_class( 'shop-card__was' );
		} elseif ( 'INS' === $tags->get_tag() ) {
			$tags->add_class( 'shop-card__now' );
			$has_sale = true;
		}
	}
	$html = $tags->get_updated_html();
	if ( ! $has_sale ) {
		$html = '<span class="shop-card__now">' . $html . '</span>';
	}
	$save = $has_sale ? atmocare_product_saving( $product ) : 0; // Same figure as the product cards.
	if ( $save ) {
		$html .= ' <span class="shop-card__save">' . esc_html( sprintf( /* translators: %d: discount percentage */ __( 'Save %d%%', 'atmocare' ), $save ) ) . '</span>';
	}
	return wp_kses_post( $html );
}

// Always supply a price, even when WooCommerce suppresses identical variation prices.
add_filter( 'woocommerce_available_variation', function ( $data, $parent, $variation ) {
	$data['atmocare_price_html'] = atmocare_product_price( $variation );
	return $data;
}, 10, 3 );

/** True for a verified Buy Now submit of this product. */
function atmocare_is_buy_now( int $product_id ): bool {
	return isset( $_POST['buy-now'], $_POST['atmocare_buy_nonce'] ) && is_string( $_POST['buy-now'] ) && is_string( $_POST['atmocare_buy_nonce'] ) && '1' === wp_unslash( $_POST['buy-now'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['atmocare_buy_nonce'] ) ), 'atmocare_buy_' . $product_id ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- this is the nonce check.
}

// Buy Now buys the chosen quantity: a product already in the cart is not added on top (QA #18), and the
// "added to your cart" notice is skipped because the customer lands on checkout (QA #21).
add_action( 'woocommerce_add_to_cart', function ( $key, $product_id, $quantity ) {
	if ( atmocare_is_buy_now( (int) $product_id ) ) {
		WC()->cart->set_quantity( $key, (int) $quantity, false );
		add_filter( 'wc_add_to_cart_message_html', '__return_empty_string' );
	}
}, 10, 3 );

/** Successful native add-to-cart only; a failed validation never reaches this redirect. */
add_filter( 'woocommerce_add_to_cart_redirect', function ( $url, $product ) {
	if ( $product instanceof WC_Product && atmocare_is_buy_now( $product->get_id() ) ) {
		return wc_get_checkout_url();
	}
	return $url;
}, 10, 2 );

/** Usable repeater rows; a cleared/invalid row cannot leave an empty section. */
function atmocare_product_rows( string $field, array $keys ): array {
	$rows = atmocare_field( $field, get_the_ID() );
	if ( ! is_array( $rows ) ) {
		return array();
	}
	$rows = array_map( function ( $row ) use ( $keys ) {
		$result = array();
		foreach ( $keys as $key ) {
			$value = is_array( $row ) ? ( $row[ $key ] ?? '' ) : '';
			$result[ $key ] = 'note_image' === $key ? atmocare_image_id( $value ) : ( is_scalar( $value ) ? trim( (string) $value ) : '' );
		}
		return $result;
	}, $rows );
	return array_values( array_filter( $rows, function ( $row ) use ( $keys ) {
		if ( ! is_array( $row ) ) {
			return false;
		}
		foreach ( $keys as $key ) {
			if ( 'note_image' === $key ? ! empty( $row[ $key ] ) : '' !== $row[ $key ] ) {
				return true;
			}
		}
		return false;
	} ) );
}

/** True when this customer already has a review (published or awaiting approval) on the product. */
function atmocare_has_reviewed( int $product_id, int $user_id ): bool {
	return $user_id && get_comments( array( 'post_id' => $product_id, 'user_id' => $user_id, 'type' => 'review', 'parent' => 0, 'status' => array( 'approve', 'hold' ), 'count' => true ) ) > 0;
}

// One review per customer and product (QA #9). "Verified owners only" is WooCommerce's own setting
// (WooCommerce > Settings > Products > Reviews) and is checked by WooCommerce before this runs.
add_action( 'pre_comment_on_post', function ( $product_id ) {
	if ( 'product' === get_post_type( $product_id ) && ! current_user_can( 'moderate_comments' ) && atmocare_has_reviewed( (int) $product_id, get_current_user_id() ) ) {
		wp_die( esc_html__( 'You have already reviewed this product.', 'atmocare' ), '', array( 'response' => 403, 'back_link' => true ) );
	}
}, 20 );

/** The approved rating radios submit the same native rating field. */
add_filter( 'woocommerce_product_review_comment_form_args', function ( $args ) {
	$args['class_submit'] = 'submit btn btn--primary';
	$args['title_reply'] = esc_html__( 'Write a Review', 'atmocare' );
	if ( wc_review_ratings_enabled() ) {
		// An unselected rating still posts an empty value, as the native select does.
		// WooCommerce's required-rating check expects the field to be present.
		$rating = '<fieldset class="pd-review-form__group"><legend>' . esc_html__( 'Your rating', 'woocommerce' ) . ( wc_review_ratings_required() ? '&nbsp;<span class="required">*</span>' : '' ) . '</legend><input type="hidden" name="rating" value=""><div class="pd-rate">';
		for ( $value = 5; $value >= 1; --$value ) {
			$rating .= '<input class="visually-hidden" type="radio" name="rating" id="rate-' . $value . '" value="' . $value . '"' . ( wc_review_ratings_required() ? ' required' : '' ) . '><label class="pd-rate__star" for="rate-' . $value . '"><span class="visually-hidden">' . esc_html( sprintf( _n( '%d star', '%d stars', $value, 'atmocare' ), $value ) ) . '</span></label>';
		}
		$rating .= '</div><p class="field__error" id="rating-err" hidden>' . esc_html__( 'Please choose a star rating.', 'atmocare' ) . '</p></fieldset>';
		$args['comment_field'] = preg_replace( '/<div class="comment-form-rating">.*?<\/div>/s', $rating, $args['comment_field'], 1 );
	}
	// One message per field, shown by product.js (QA #10, #11).
	$error = static fn( string $id, string $text ): string => '<p class="field__error" id="' . $id . '-err" data-invalid="' . esc_attr( 'comment' === $id ? atmocare_invalid( 'message', '<b>' ) : atmocare_invalid( 'author' === $id ? 'name' : 'email', '1' ) ) . '" hidden>' . esc_html( $text ) . '</p>';
	$args['comment_field'] .= $error( 'comment', __( 'Please write your review.', 'atmocare' ) );
	foreach ( array( 'author' => __( 'Please enter your name.', 'atmocare' ), 'email' => __( 'Please enter a valid email address.', 'atmocare' ) ) as $id => $text ) {
		if ( isset( $args['fields'][ $id ] ) ) {
			$args['fields'][ $id ] .= $error( $id, $text );
		}
	}
	return $args;
} );

add_filter( 'woocommerce_product_tabs', function ( $tabs ) {
	if ( ! is_product() ) {
		return $tabs;
	}
	unset( $tabs['description'], $tabs['additional_information'] );
	// Only when text was entered in Product details > Details.
	$details = (string) atmocare_field( 'product_details', get_queried_object_id() );
	if ( '' !== trim( str_replace( '&nbsp;', '', wp_strip_all_tags( $details ) ) ) ) {
		$tabs['details'] = array(
			'title' => __( 'Details', 'atmocare' ), 'priority' => 4,
			'callback' => static function () use ( $details ) { echo '<div class="pd-info__desc pd-details">' . wp_kses_post( $details ) . '</div>'; },
		);
	}
	if ( ! atmocare_is_visible( 'reviews_visible' ) ) {
		unset( $tabs['reviews'] );
	}
	if ( atmocare_is_visible( 'specifications_visible' ) && atmocare_product_rows( 'specifications', array( 'spec_label', 'spec_value' ) ) ) {
		$tabs['specifications'] = array(
			'title' => __( 'Specifications', 'atmocare' ), 'priority' => 5,
			'callback' => function () { get_template_part( 'template-parts/product/specifications' ); },
		);
	}
	return $tabs;
}, 20 );

/** Native quantity renderer, with the approved stepper around its input. */
function atmocare_product_quantity(): void {
	global $product;
	do_action( 'woocommerce_before_add_to_cart_quantity' );
	woocommerce_quantity_input( array( 'min_value' => max( 1, $product->get_min_purchase_quantity() ), 'max_value' => $product->get_max_purchase_quantity(), 'input_value' => max( 1, $product->get_min_purchase_quantity() ) ) );
	do_action( 'woocommerce_after_add_to_cart_quantity' );
}

// Locate only the single-product quantity override; cart quantity markup stays native.
add_filter( 'woocommerce_locate_template', function ( $template, $name ) {
	if ( 'global/quantity-input.php' === $name && is_product() && doing_action( 'woocommerce_single_product_summary' ) ) {
		return get_theme_file_path( 'woocommerce/single-product/quantity-input.php' );
	}
	return $template;
}, 10, 2 );

/** Section switches live in this package; no shared field file needs modification. */
add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	$fields = array();
	foreach ( array( 'page' => __( 'page', 'atmocare' ), 'product' => __( 'product information', 'atmocare' ), 'fragrance_notes' => __( 'Fragrance Notes', 'atmocare' ), 'specifications' => __( 'Specifications', 'atmocare' ), 'reviews' => __( 'Reviews', 'atmocare' ), 'related_products' => __( 'related products', 'atmocare' ) ) as $key => $label ) {
		$fields[] = atmocare_f_visible( 'product_visibility', $key, $label );
	}
	acf_add_local_field_group( array( 'key' => 'group_atmo_product_visibility', 'title' => __( 'Product visibility', 'atmocare' ), 'fields' => $fields, 'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'product' ) ) ) ) );
} );

/** Shared card rail, preserving the current product and WordPress loop state. */
function atmocare_product_rail( array $products, string $heading, string $id ): void {
	global $post, $product;
	$saved_post = $post;
	$saved_product = $product;
	$slides = array();
	foreach ( $products as $item ) {
		if ( ! $item instanceof WC_Product || ! $item->is_visible() || ! atmocare_is_visible( 'page_visible', $item->get_id() ) ) {
			continue;
		}
		$post = get_post( $item->get_id() ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- temporary native loop context.
		setup_postdata( $post );
		$product = $item;
		ob_start();
		wc_get_template_part( 'content', 'product' );
		$slides[] = (string) ob_get_clean();
	}
	$post = $saved_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
	if ( $post instanceof WP_Post ) {
		setup_postdata( $post );
	}
	$product = $saved_product;
	if ( ! array_filter( $slides ) ) {
		return;
	}
	get_template_part( 'template-parts/product/rail', null, array( 'slides' => $slides, 'heading' => $heading, 'id' => $id ) );
}

/**
 * Product editor: the short description is shown as the tagline above the description, so its box moves from the
 * bottom of the screen to right under the product name. The field is WordPress's own "excerpt": core checks and saves it.
 */
add_action( 'add_meta_boxes_product', function () {
	remove_meta_box( 'postexcerpt', 'product', 'normal' );
}, 100 );
add_action( 'edit_form_after_title', function ( WP_Post $post ) {
	if ( 'product' !== $post->post_type ) {
		return;
	}
	?>
	<div class="postbox" style="margin: 20px 0 0;">
		<div class="inside" style="margin: 0; padding: 12px;">
			<label for="excerpt" style="font-weight: 600;"><?php esc_html_e( 'Tagline', 'atmocare' ); ?></label>
			<textarea class="widefat" rows="2" name="excerpt" id="excerpt" aria-describedby="atmocare-tagline-help" style="margin: 6px 0;"><?php echo esc_textarea( $post->post_excerpt ); ?></textarea>
			<p class="description" id="atmocare-tagline-help"><?php esc_html_e( 'Bold line above the description on the product page, e.g. “Elevate Your Surroundings with Mistral’s Fragrant Embrace”. Leave empty to hide it.', 'atmocare' ); ?></p>
		</div>
	</div>
	<?php
} );
