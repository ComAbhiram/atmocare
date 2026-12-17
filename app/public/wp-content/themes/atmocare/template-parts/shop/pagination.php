<?php
/** Native pagination, with only validated filter values carried forward. @package Atmocare */
defined( 'ABSPATH' ) || exit;
global $wp_query;
if ( $wp_query->max_num_pages < 2 ) {
	return;
}
// Use the native page URL for pretty/plain permalinks, then rebuild its query string.
$atmocare_page_url = get_pagenum_link( 999999999, false );
$atmocare_base_query = array();
wp_parse_str( (string) wp_parse_url( atmocare_shop_base_url(), PHP_URL_QUERY ), $atmocare_base_query );
$atmocare_base = strtok( $atmocare_page_url, '?' );
if ( ! get_option( 'permalink_structure' ) ) {
	$atmocare_base_query['paged'] = 999999999;
}
$atmocare_base = str_replace( '999999999', '%#%', add_query_arg( $atmocare_base_query, $atmocare_base ) );
$atmocare_args = array();
wp_parse_str( (string) wp_parse_url( atmocare_shop_url(), PHP_URL_QUERY ), $atmocare_args );
// paginate_links normally merges the current raw query string. Supply the clean URL during generation.
$atmocare_clean_link = static fn( $url ) => atmocare_shop_url();
add_filter( 'get_pagenum_link', $atmocare_clean_link );
$atmocare_links = paginate_links( array(
	'base' => $atmocare_base, 'format' => '', 'current' => max( 1, absint( get_query_var( 'paged' ) ) ),
	'total' => (int) $wp_query->max_num_pages, 'type' => 'array', 'add_args' => $atmocare_args,
	'mid_size' => 1, 'end_size' => 1,
	'prev_text' => atmocare_icon( 'i-chevron', 'icon icon--sm' ) . '<span class="visually-hidden">' . esc_html__( 'Previous page', 'atmocare' ) . '</span>',
	'next_text' => atmocare_icon( 'i-chevron', 'icon icon--sm' ) . '<span class="visually-hidden">' . esc_html__( 'Next page', 'atmocare' ) . '</span>',
) );
remove_filter( 'get_pagenum_link', $atmocare_clean_link );
?>
<nav class="shop-pager" aria-label="<?php esc_attr_e( 'Product pages', 'atmocare' ); ?>" data-shop-pager>
	<?php foreach ( (array) $atmocare_links as $atmocare_link ) : ?>
		<?php
		$atmocare_tag = new WP_HTML_Tag_Processor( $atmocare_link );
		if ( $atmocare_tag->next_tag() ) {
			if ( $atmocare_tag->has_class( 'dots' ) ) {
				$atmocare_tag->add_class( 'shop-pager__gap' );
			} else {
				$atmocare_tag->add_class( 'round-btn' );
				$atmocare_tag->add_class( 'round-btn--sm' );
			}
			if ( $atmocare_tag->has_class( 'prev' ) ) {
				$atmocare_tag->add_class( 'shop-pager__prev' );
			} elseif ( $atmocare_tag->has_class( 'next' ) ) {
				$atmocare_tag->add_class( 'shop-pager__next' );
			}
		}
		echo $atmocare_tag->get_updated_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- native paginate_links escapes URLs; all labels/icons are escaped above.
		?>
	<?php endforeach; ?>
</nav>
