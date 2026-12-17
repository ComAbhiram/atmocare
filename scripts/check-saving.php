<?php
/**
 * Self-check for atmocare_product_saving() (the "Save N%" figure). Uses unsaved products; writes nothing.
 * Run: bash scripts/wp.sh eval-file scripts/check-saving.php
 */
$cases = array(
	array( '349', '249', 28 ), // 28.65% rounds down: never overstate a discount.
	array( '1050', '890', 15 ),
	array( '399', '', 0 ),     // Not on sale.
	array( '100', '100', 0 ),  // Sale equal to regular.
	array( '', '50', 0 ),      // No regular price.
);
foreach ( $cases as list( $regular, $sale, $want ) ) {
	$p = new WC_Product_Simple();
	$p->set_regular_price( $regular );
	$p->set_sale_price( $sale );
	$p->set_price( '' !== $sale ? $sale : $regular );
	$got = atmocare_product_saving( $p );
	if ( $got !== $want ) {
		WP_CLI::error( "regular {$regular} / sale {$sale}: expected {$want}, got {$got}" );
	}
}
WP_CLI::success( count( $cases ) . ' saving cases pass.' );
