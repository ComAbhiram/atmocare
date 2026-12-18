<?php
/**
 * Applies the drafted product descriptions (product-copy.json from product_copy.py). The first run saves each
 * product's original description in _atmocare_desc_original; "revert" restores it.
 * Run: bash scripts/wp.sh eval-file scripts/content/apply-product-copy.php <product-copy.json> [revert]
 *
 * @package Atmocare
 */

$revert = in_array( 'revert', $args, true );
$copy   = json_decode( (string) file_get_contents( $args[0] ), true );
$n      = 0;
foreach ( (array) $copy as $id => $html ) {
	$p = wc_get_product( (int) $id );
	if ( ! $p ) {
		continue;
	}
	$orig = get_post_meta( $p->get_id(), '_atmocare_desc_original', true );
	if ( $revert ) {
		if ( '' !== $orig ) {
			$p->set_description( $orig );
			$p->save();
			delete_post_meta( $p->get_id(), '_atmocare_desc_original' );
			delete_post_meta( $p->get_id(), '_atmocare_copy_status' );
			++$n;
		}
		continue;
	}
	if ( '' === $orig ) {
		update_post_meta( $p->get_id(), '_atmocare_desc_original', $p->get_description() );
	}
	$p->set_description( wp_kses_post( $html ) );
	$p->save();
	update_post_meta( $p->get_id(), '_atmocare_copy_status', 'draft-awaiting-client-approval' );
	++$n;
}
WP_CLI::success( ( $revert ? 'Reverted ' : 'Applied ' ) . $n . ' product descriptions.' );
