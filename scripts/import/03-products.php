<?php
/**
 * Product import from scripts/import/data/products.json (built by reconcile.py; rules in docs/PRODUCT_RECONCILIATION.md).
 *   - Sheet = commercial truth for matched products; empty sheet cells never overwrite HTML data.
 *   - HTML-only products: drafts, no price (HTML prices are mock values).
 *   - Colour swatches become a variable product on the global Colour attribute; each variation gets the product's
 *     price (no per-colour prices were supplied) and the first photo tagged with its colour.
 *   - Nothing invented: no SKUs, no stock quantities.
 * Idempotent: products are matched by their source key; existing products are updated, never duplicated.
 * Run: bash scripts/wp.sh eval-file scripts/import/03-products.php
 */

defined( 'WP_CLI' ) || exit;
require __DIR__ . '/lib.php';

$data     = json_decode( file_get_contents( __DIR__ . '/data/products.json' ), true );
$probable = array( 'Armani' => 'Armani Opulenza', 'Reed Diffusers' => 'Reed Diffuser' ); // keep in step with reconcile.py.
$zip_dir  = realpath( __DIR__ . '/../../source/product-images/Scent Solutions' );

/** Attribute term ID by name, created from source data when missing. */
function atmo_attr_term( string $tax, string $name ): int {
	$term = get_term_by( 'name', $name, $tax ) ?: get_term_by( 'slug', sanitize_title( $name ), $tax );
	if ( ! $term ) {
		$new = wp_insert_term( $name, $tax );
		return is_wp_error( $new ) ? 0 : (int) $new['term_id'];
	}
	return (int) $term->term_id;
}

/** WC_Product_Attribute for a global taxonomy. */
function atmo_attr( string $tax, array $term_ids, bool $variation = false, int $position = 0 ): WC_Product_Attribute {
	$a = new WC_Product_Attribute();
	$a->set_id( wc_attribute_taxonomy_id_by_name( $tax ) );
	$a->set_name( $tax );
	$a->set_options( array_values( array_filter( $term_ids ) ) );
	$a->set_visible( ! $variation );
	$a->set_variation( $variation );
	$a->set_position( $position );
	return $a;
}

/** Import a zip photo once (outside source/Atmocare-main). */
function atmo_zip_media( string $file, string $alt ): int {
	$key      = 'zip:' . basename( dirname( $file ) ) . '/' . basename( $file );
	$existing = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'fields' => 'ids', 'numberposts' => 1, 'meta_key' => '_atmocare_source', 'meta_value' => $key ) ); // phpcs:ignore
	if ( $existing ) {
		return (int) $existing[0];
	}
	$tmp = wp_tempnam( basename( $file ) );
	copy( $file, $tmp );
	$id = media_handle_sideload( array( 'name' => sanitize_file_name( basename( $file ) ), 'tmp_name' => $tmp ), 0 );
	if ( is_wp_error( $id ) ) {
		WP_CLI::warning( $key . ': ' . $id->get_error_message() );
		return 0;
	}
	update_post_meta( $id, '_atmocare_source', $key );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	return (int) $id;
}

$html_by_name = array();
foreach ( $data['html'] as $h ) {
	$html_by_name[ strtolower( $h['name'] ) ] = $h;
}

// Build the union: one record per product.
$records = array();
foreach ( $data['sheet'] as $s ) {
	$name = $s['Product Name'];
	$h    = $html_by_name[ strtolower( $name ) ] ?? ( isset( $probable[ $name ] ) ? ( $html_by_name[ strtolower( $probable[ $name ] ) ] ?? null ) : null );
	$records[] = array( 'sheet' => $s, 'html' => $h, 'probable' => $h && strtolower( $h['name'] ) !== strtolower( $name ) );
	if ( $h ) {
		unset( $html_by_name[ strtolower( $h['name'] ) ] );
	}
}
foreach ( $html_by_name as $h ) {
	$records[] = array( 'sheet' => null, 'html' => $h, 'probable' => false );
}

$cat_slug = array( 'diffusers' => 'scent-solutions', 'oils' => 'aromatic-oils' );
$counts   = array( 'publish' => 0, 'draft' => 0 );

foreach ( $records as $r ) {
	$s = $r['sheet'];
	$h = $r['html'];

	$source  = $h ? 'html:' . $h['file'] : 'sheet:' . $s['Product Name'];
	$name    = $s ? $s['Product Name'] : $h['name'];
	$regular = $s['Regular Price (AED)'] ?? '';
	$sale    = $s['Sale Price (AED)'] ?? '';
	$in_zip  = $s && $zip_dir && is_dir( "{$zip_dir}/{$s['Product Name']}" );
	$images  = $h ? array_filter( $h['gallery'], fn( $g ) => ! empty( $g['src'] ) ) : array();

	// Publish rule (owner decision 2026-12-17).
	$publish = $s && '' !== $regular && ! $r['probable'] && ( $h || $in_zip );
	$status  = $publish ? 'publish' : 'draft';

	$existing = get_posts( array( 'post_type' => 'product', 'post_status' => 'any', 'fields' => 'ids', 'numberposts' => 1, 'meta_key' => '_atmocare_source', 'meta_value' => $source ) ); // phpcs:ignore
	$colours  = $h['colours'] ?? array();
	$product  = $colours ? new WC_Product_Variable( $existing[0] ?? 0 ) : new WC_Product_Simple( $existing[0] ?? 0 );

	$product->set_name( $name );
	if ( ! $existing ) {
		$product->set_status( $status ); // Status set on first import only: an editor's later publish/unpublish stands.
		$product->set_slug( $h ? $h['slug'] : sanitize_title( $name ) );
	}
	// Copy fields fill only when empty, so editor changes survive a re-run.
	if ( $h && '' === trim( $product->get_description() ) ) {
		$product->set_description( implode( "\n\n", array_map( 'esc_html', $h['description'] ) ) );
	}
	if ( $h && '' === trim( $product->get_short_description() ) ) {
		$product->set_short_description( esc_html( $h['tagline'] ) );
	}
	if ( ! $colours ) {
		$product->set_regular_price( (string) $regular );
		$product->set_sale_price( (string) $sale );
	}
	$product->set_manage_stock( false );
	$product->set_stock_status( 'instock' );

	$cat = $s['Category'] ?? '';
	$cat = $cat ? sanitize_title( $cat ) : ( $cat_slug[ $h['shop']['category'] ?? '' ] ?? '' );
	$term = $cat ? get_term_by( 'slug', $cat, 'product_cat' ) : null;
	if ( $term ) {
		$product->set_category_ids( array( $term->term_id ) );
	}

	// Images: HTML gallery (colour-tagged); sheet-only products use the zip photos (technical sheets excluded).
	$ids      = array();
	$by_color = array();
	foreach ( $images as $g ) {
		$id = atmo_media( $g['src'], $g['alt'] );
		if ( $id ) {
			$ids[] = $id;
			if ( $g['colour'] && ! isset( $by_color[ $g['colour'] ] ) ) {
				$by_color[ $g['colour'] ] = $id;
			}
		}
	}
	if ( ! $h && $in_zip ) {
		foreach ( glob( "{$zip_dir}/{$s['Product Name']}/*.{jpg,jpeg,png,JPG,JPEG,PNG}", GLOB_BRACE ) as $file ) {
			if ( preg_match( '/TDS|TECH SPECS/i', basename( $file ) ) ) {
				continue;
			}
			$ids[] = atmo_zip_media( $file, $name );
		}
	}
	$ids = array_values( array_unique( array_filter( $ids ) ) );
	if ( $ids ) {
		$product->set_image_id( $ids[0] );
		$product->set_gallery_image_ids( array_slice( $ids, 1 ) );
	}

	// Attributes from the shop filters (HTML) — used by the shop facets.
	$attrs = array();
	$shop  = $h['shop'] ?? array();
	$map   = array( 'pa_coverage' => 'coverage', 'pa_collection' => 'collection', 'pa_fragrance-family' => 'family', 'pa_usage' => 'usage' );
	foreach ( $map as $tax => $key ) {
		if ( ! empty( $shop[ $key ] ) ) {
			$ids_for = array();
			foreach ( explode( ' ', $shop[ $key ] ) as $slug ) {
				$t = get_term_by( 'slug', $slug, $tax );
				if ( $t ) {
					$ids_for[] = $t->term_id;
				}
			}
			if ( $ids_for ) {
				$attrs[] = atmo_attr( $tax, $ids_for, false, count( $attrs ) );
			}
		}
	}
	$type = $h ? trim( explode( '·', $h['type_line'] )[0] ) : ( $s['Product Type'] ?? '' );
	if ( $type ) {
		$attrs[] = atmo_attr( 'pa_product-type', array( atmo_attr_term( 'pa_product-type', html_entity_decode( $type ) ) ), false, count( $attrs ) );
	}
	if ( $colours ) {
		$colour_ids = array_map( fn( $c ) => atmo_attr_term( 'pa_colour', $c['name'] ), $colours );
		$attrs[]    = atmo_attr( 'pa_colour', $colour_ids, true, count( $attrs ) );
		$product->set_default_attributes( array( 'pa_colour' => sanitize_title( $colours[0]['name'] ) ) );
	}
	$product->set_attributes( $attrs );
	$id = $product->save();
	update_post_meta( $id, '_atmocare_source', $source );

	// Variations: one per colour, product price, colour photo. Matched by attribute so re-runs update.
	if ( $colours ) {
		$existing_vars = array();
		foreach ( $product->get_children() as $vid ) {
			$existing_vars[ get_post_meta( $vid, 'attribute_pa_colour', true ) ] = $vid;
		}
		foreach ( $colours as $c ) {
			$slug = sanitize_title( $c['name'] );
			$v    = new WC_Product_Variation( $existing_vars[ $slug ] ?? 0 );
			$v->set_parent_id( $id );
			$v->set_attributes( array( 'pa_colour' => $slug ) );
			$v->set_regular_price( (string) $regular );
			$v->set_sale_price( (string) $sale );
			$v->set_status( 'publish' );
			$v->set_manage_stock( false );
			$v->set_stock_status( 'instock' );
			if ( isset( $by_color[ $c['key'] ] ) ) {
				$v->set_image_id( $by_color[ $c['key'] ] );
			}
			$v->save();
		}
		WC_Product_Variable::sync( $id );
	}

	// SCF product fields (only when empty, so editor changes survive re-runs).
	atmo_field( 'product_subtitle', $h ? html_entity_decode( $h['type_line'] ) : trim( ( $s['Product Type'] ?? '' ) . ( ! empty( $s['Coverage'] ) ? ' · ' . $s['Coverage'] : '' ), ' ·' ), $id );
	$badge = strtolower( $s['Badge'] ?? '' );
	if ( ! $badge && $h ) {
		$badge = 'true' === ( $shop['best'] ?? '' ) ? 'bestseller' : ( 'true' === ( $shop['new'] ?? '' ) ? 'new' : '' );
	}
	if ( in_array( $badge, array( 'new', 'bestseller' ), true ) ) {
		atmo_field( 'product_badge', $badge, $id );
	}
	foreach ( array( 'top', 'heart', 'base' ) as $tier ) {
		$notes = $h['notes'][ $tier ] ?? array();
		if ( $notes ) {
			atmo_field( "fragrance_{$tier}", array_map( fn( $n ) => array( 'note_name' => $n['name'], 'note_image' => $n['image'] ? atmo_media( $n['image'], '' ) : '' ), $notes ), $id );
		}
	}
	if ( ! empty( $h['shop']['card_image'] ) ) {
		atmo_field( 'card_image', atmo_media( $h['shop']['card_image'], $name ), $id );
	}
	if ( ! empty( $h['features'] ) ) {
		atmo_field( 'product_features', array_map( fn( $f ) => array( 'feature_text' => $f ), $h['features'] ), $id );
	}
	if ( ! empty( $h['specs'] ) ) {
		atmo_field( 'specifications', array_map( fn( $sp ) => array( 'spec_label' => $sp['label'], 'spec_value' => $sp['value'] ), $h['specs'] ), $id );
	}

	++$counts[ get_post_status( $id ) === 'publish' ? 'publish' : 'draft' ];
	WP_CLI::log( sprintf( '%-8s %-32s %s', get_post_status( $id ), $name, $source ) );
}

WP_CLI::success( sprintf( '%d published, %d drafts.', $counts['publish'], $counts['draft'] ) );
