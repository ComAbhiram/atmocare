<?php
$o = array();
foreach ( wc_get_products( array( 'status' => 'publish', 'limit' => -1, 'orderby' => 'title', 'order' => 'ASC' ) ) as $p ) {
	$id    = $p->get_id();
	$terms = get_the_terms( $id, 'product_cat' ) ?: array();
	$f     = array_filter( (array) get_fields( $id ), static fn( $v ) => ( is_scalar( $v ) && '' !== $v ) || ( is_array( $v ) && $v ) );
	$attrs = array();
	foreach ( $p->get_attributes() as $a ) {
		$attrs[ wc_attribute_label( $a->get_name() ) ] = $a->is_taxonomy() ? implode( ', ', wc_get_product_terms( $id, $a->get_name(), array( 'fields' => 'names' ) ) ) : implode( ', ', $a->get_options() );
	}
	$o[] = array( 'id' => $id, 'url' => get_permalink( $id ), 'cat_slug' => $terms ? $terms[0]->slug : '', 'name' => $p->get_name(), 'cat' => wp_list_pluck( $terms, 'name' ), 'cat_url' => $terms ? get_term_link( $terms[0] ) : '', 'fields' => $f, 'attrs' => $attrs, 'desc' => trim( wp_strip_all_tags( $p->get_description() ) ), 'short' => trim( wp_strip_all_tags( $p->get_short_description() ) ), 'type' => $p->get_type() );
}
file_put_contents( $args[0], wp_json_encode( $o, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) );
echo count( $o );
