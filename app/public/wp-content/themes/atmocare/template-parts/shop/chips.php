<?php
/** Real removal links work without JS, reset pagination, and retain the category. @package Atmocare */
defined( 'ABSPATH' ) || exit;
$atmocare_state = atmocare_shop_state();
$atmocare_chips = array();
if ( '' !== atmocare_shop_search() ) {
	/* translators: %s: search words */
	$atmocare_chips[] = array( 'label' => sprintf( __( 'Search: %s', 'atmocare' ), atmocare_shop_search() ), 'url' => atmocare_shop_url( null, false ) );
}
foreach ( array_merge( atmocare_shop_groups(), array( 'show' => array() ) ) as $atmocare_name => $atmocare_group ) {
	foreach ( $atmocare_state[ $atmocare_name ] as $atmocare_value ) {
		if ( 'show' === $atmocare_name ) {
			$atmocare_label = atmocare_shop_show_labels()[ $atmocare_value ];
		} else {
			$atmocare_term = get_term_by( 'slug', $atmocare_value, $atmocare_group['taxonomy'] );
			if ( ! $atmocare_term ) {
				continue;
			}
			$atmocare_label = $atmocare_term->name;
		}
		$atmocare_next = $atmocare_state;
		$atmocare_next[ $atmocare_name ] = array_values( array_diff( $atmocare_next[ $atmocare_name ], array( $atmocare_value ) ) );
		$atmocare_chips[] = array( 'label' => $atmocare_label, 'url' => atmocare_shop_url( $atmocare_next ) );
	}
}
if ( null !== $atmocare_state['min_price'] || null !== $atmocare_state['max_price'] ) {
	$atmocare_next = $atmocare_state;
	$atmocare_next['min_price'] = null;
	$atmocare_next['max_price'] = null;
	$atmocare_chips[] = array( 'label' => __( 'Price Range', 'atmocare' ), 'url' => atmocare_shop_url( $atmocare_next ) );
}
if ( ! $atmocare_chips ) {
	return;
}
?>
<ul class="shop-chips" aria-label="<?php esc_attr_e( 'Active filters', 'atmocare' ); ?>">
	<?php foreach ( $atmocare_chips as $atmocare_chip ) : ?>
		<li><a class="shop-chip" href="<?php echo esc_url( $atmocare_chip['url'] ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Remove filter: %s', 'atmocare' ), $atmocare_chip['label'] ) ); ?>"><?php echo esc_html( $atmocare_chip['label'] ); ?><?php echo atmocare_icon( 'i-close', 'icon icon--sm' ); ?></a></li>
	<?php endforeach; ?>
</ul>
