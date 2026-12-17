<?php
/**
 * Cart count badge. Also returned as a WooCommerce cart fragment (inc/woocommerce.php) so it updates after AJAX add-to-cart.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$atmocare_count = isset( $args['count'] ) ? (int) $args['count'] : 0;
?>
<span class="count-badge" data-cart-count<?php echo $atmocare_count ? '' : ' hidden'; ?>><?php echo esc_html( (string) $atmocare_count ); ?></span>
