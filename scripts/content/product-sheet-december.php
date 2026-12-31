<?php
/**
 * Owner request, 2026-12-31: hide 12 products (draft, nothing deleted), set the prices from "Atmocare Product Sheet
 * updated", show one landline (+971 4 256 5244) everywhere and move the test page "v cvbcf" to the Trash.
 * Home copy that named hidden products follows. Running it again changes nothing.
 * Usage: bash scripts/wp.sh eval-file scripts/content/product-sheet-december.php
 */
$by_name = array();
foreach ( wc_get_products( array( 'limit' => -1, 'status' => array( 'publish', 'draft', 'private', 'pending' ) ) ) as $p ) {
	$by_name[ $p->get_name() ] = $p;
}
$find = static fn( string $name ) => $by_name[ $name ] ?? WP_CLI::error( "Product not found: $name" );

// Regular and sale price in AED. The same figure twice in the sheet means no sale.
$prices = array(
	'Spark Pro' => array( 1099, 899 ), 'Spark' => array( 599, 449 ), 'Glimmer' => array( 349, 249 ), 'Aura' => array( 399, 299 ),
	'Mistral Pro' => array( 1499, 1199 ), 'Luxury Air' => array( 249, 199 ), 'Crystal' => array( 239, 189 ), 'Armani' => array( 249, 209 ),
	'Passion' => array( 239, 189 ), 'Splendor' => array( 249, 199 ), 'Reed Diffusers' => array( 75, 50 ), 'Bloom' => array( 229, 179 ),
	'Aroma Pro' => array( 1699, 1299 ), 'Mist' => array( 549, 449 ), 'Regal' => array( 999, 749 ), 'Ambri Fierce' => array( 249, 199 ), // "Amber Fierce" in the sheet.
	'Diamond' => array( 259, 209 ), 'East Wood' => array( 239, 189 ), 'Eucalyptus' => array( 239, 189 ), 'Exotica' => array( 249, 199 ),
	'Fresh Leaf' => array( 199, 199 ), 'Green Tea' => array( 209, 209 ), 'Harmony' => array( 199, 199 ), 'Isseymiyake' => array( 249, 189 ),
	'Jasmine' => array( 199, 199 ), 'Kalemat Oudh' => array( 199, 199 ), 'Lavender' => array( 189, 185 ), 'Leather Touch' => array( 209, 209 ),
	'Lemon Grass' => array( 199, 159 ), 'Mandarin' => array( 199, 189 ), 'Musk' => array( 199, 199 ), 'Paradise' => array( 229, 209 ),
	'Sensense' => array( 249, 229 ), 'Stormy Desert' => array( 239, 209 ), 'Touch Me' => array( 209, 209 ), 'Toxic Killi' => array( 239, 219 ),
	'Trendy Breeze' => array( 219, 219 ),
);
foreach ( $prices as $name => list( $regular, $sale ) ) {
	$product = $find( $name );
	$sale    = $sale < $regular ? (string) $sale : '';
	$items   = $product->is_type( 'variable' ) ? array_map( 'wc_get_product', $product->get_children() ) : array( $product );
	foreach ( $items as $item ) {
		if ( (string) $regular !== $item->get_regular_price() || $sale !== $item->get_sale_price() ) {
			WP_CLI::log( "$name: {$item->get_regular_price()}/{$item->get_sale_price()} -> $regular/$sale" );
			$item->set_regular_price( (string) $regular );
			$item->set_sale_price( $sale );
			$item->save();
		}
	}
	if ( $product->get_meta( '_atmocare_placeholder_price' ) ) {
		$product->delete_meta_data( '_atmocare_placeholder_price' );
		$product->save();
	}
	if ( $product->is_type( 'variable' ) ) {
		WC_Product_Variable::sync( $product->get_id() );
	}
}

foreach ( array( 'Aromax', 'Breeze', 'Corporate or White Label Gifts', 'Dew', 'Grace', 'Mellow', 'Mistral', 'Coco Lush', 'Coffee Bean', 'Sandal', 'Taj Sunset', 'Vanilla' ) as $name ) {
	$product = $find( $name );
	if ( 'draft' !== $product->get_status() ) {
		$product->set_status( 'draft' );
		$product->save();
		WP_CLI::log( "Hidden: $name" );
	}
}

// Home: replace the hidden diffusers in the carousel and the FAQ, and keep the oil count true (26 are published).
$home = (int) get_option( 'page_on_front' );
$row  = array_map( static fn( $n ) => $find( $n )->get_id(), array( 'Regal', 'Aroma Pro', 'Mistral Pro', 'Spark Pro', 'Spark' ) );
if ( array_map( 'intval', wp_list_pluck( (array) get_field( 'featured_items', $home ), 'product' ) ) !== $row ) {
	update_field( 'field_atmo_home_featured_items', array_map( static fn( $id ) => array( 'product' => $id ), $row ), $home );
	WP_CLI::log( 'Home: diffuser carousel' );
}
global $wpdb;
foreach ( array(
	'Grace suits small areas, Dew medium areas, Regal homes and offices, Mistral lobbies, and Aroma Pro large commercial spaces.' => 'Spark suits small areas, Spark Pro medium areas, Regal homes and offices, and Mistral Pro and Aroma Pro large commercial spaces.',
	'30+ Aroma Oils to Choose From' => '25+ Aroma Oils to Choose From',
) as $old => $new ) {
	foreach ( $wpdb->get_col( $wpdb->prepare( "SELECT meta_key FROM $wpdb->postmeta WHERE post_id=%d AND meta_value=%s", $home, $old ) ) as $key ) {
		update_post_meta( $home, $key, $new );
		WP_CLI::log( "Home: $key" );
	}
}

// Landline: one number, one spelling. Revisions are left as they were.
$phone = static fn( $v ) => map_deep( $v, static fn( $s ) => is_string( $s ) ? str_replace( array( '+971 4 591 7113', '+97145917113', '+971 4 256 52 44' ), array( '+971 4 256 5244', '+97142565244', '+971 4 256 5244' ), $s ) : $s );
foreach ( $wpdb->get_results( "SELECT m.post_id, m.meta_key FROM $wpdb->postmeta m JOIN $wpdb->posts p ON p.ID=m.post_id AND p.post_type<>'revision' WHERE m.meta_value REGEXP '591 ?7113|256 52 44'" ) as $r ) {
	update_post_meta( $r->post_id, $r->meta_key, wp_slash( $phone( get_post_meta( $r->post_id, $r->meta_key, true ) ) ) );
	WP_CLI::log( "Phone: $r->post_id $r->meta_key" );
}
foreach ( $wpdb->get_col( "SELECT option_name FROM $wpdb->options WHERE option_name LIKE 'options\\_%' AND option_value REGEXP '591 ?7113|256 52 44'" ) as $name ) {
	update_option( $name, $phone( get_option( $name ) ) );
	WP_CLI::log( "Phone: $name" );
}
kses_remove_filters(); // Command line has no user; keep the policy markup as it is.
foreach ( $wpdb->get_results( "SELECT ID, post_content FROM $wpdb->posts WHERE post_type IN ('page','post','product') AND post_content REGEXP '591 ?7113|256 52 44'" ) as $r ) {
	wp_update_post( wp_slash( array( 'ID' => $r->ID, 'post_content' => $phone( $r->post_content ) ) ) );
	WP_CLI::log( "Phone: page $r->ID" );
}

$test = get_page_by_path( 'v-cvbcf' );
if ( $test && 'v cvbcf' === $test->post_title ) {
	wp_trash_post( $test->ID );
	WP_CLI::log( 'Test page moved to the Trash' );
}

delete_transient( 'atmocare_mega_menu' );
delete_transient( 'atmocare_shop_attributes' );
do_action( 'cache_enabler_clear_complete_cache' );
foreach ( wc_get_products( array( 'limit' => -1, 'status' => 'publish' ) ) as $p ) {
	if ( (float) $p->get_price() <= 1 ) {
		WP_CLI::warning( "Published without a real price: {$p->get_name()} (AED {$p->get_price()})" );
	}
}
WP_CLI::success( 'Done.' );
