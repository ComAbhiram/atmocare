<?php
/**
 * Email order block: number and date, items, totals, delivery address and contact details. Args: order (WC_Order).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;
$order = $args['order']; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- template-local.
$atmocare_muted  = '#6E6875';
$atmocare_label  = 'margin:0; color:#6E6875; font-size:11px; line-height:14px; font-weight:500; letter-spacing:1.5px; text-transform:uppercase;';
$atmocare_head   = 'margin:0; color:#6E6875; font-size:12px; line-height:16px; font-weight:500; letter-spacing:2px; text-transform:uppercase;';
$atmocare_th     = 'padding:0 0 10px; border-bottom:1px solid #16141A; color:#6E6875; font-size:11px; line-height:14px; font-weight:500; letter-spacing:1.5px; text-transform:uppercase;';
$atmocare_cell   = 'padding:16px 0; border-bottom:1px solid #E7E2EA;';
$atmocare_logo   = wp_get_attachment_image_url( (int) atmocare_field( 'header_logo', 'option' ), 'full' );
$atmocare_number = $order->get_order_number();
$atmocare_totals = $order->get_order_item_totals();
$atmocare_total  = $atmocare_totals['order_total']['value'] ?? wc_price( $order->get_total() );
unset( $atmocare_totals['cart_subtotal'], $atmocare_totals['payment_method'], $atmocare_totals['order_total'] );
$atmocare_addr   = $order->has_shipping_address() ? $order->get_formatted_shipping_address() : $order->get_formatted_billing_address();
$atmocare_phone  = $order->get_billing_phone();

?>
<tr><td class="px" style="padding:32px 48px 0;">
<table role="presentation" class="meta" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#F7F5F1; border-radius:8px;"><tr>
<td class="col" width="50%" style="padding:18px 20px;"><p style="<?php echo esc_attr( $atmocare_label ); ?>"><?php esc_html_e( 'Order Number', 'atmocare' ); ?></p><p style="margin:6px 0 0; font-size:16px; line-height:22px; font-weight:500;">#<?php echo esc_html( $atmocare_number ); ?></p></td>
<td class="col" width="50%" style="padding:18px 20px; border-left:1px solid #DDDAD5;"><p style="<?php echo esc_attr( $atmocare_label ); ?>"><?php esc_html_e( 'Order Date', 'atmocare' ); ?></p><p style="margin:6px 0 0; font-size:16px; line-height:22px; font-weight:500;"><?php echo esc_html( wc_format_datetime( $order->get_date_created(), 'j F Y' ) ); ?></p></td>
</tr></table>
</td></tr>
<tr><td class="px" style="padding:40px 48px 0;">
<p style="margin:0 0 14px; color:#6E6875; font-size:12px; line-height:16px; font-weight:500; letter-spacing:2px; text-transform:uppercase;"><?php esc_html_e( 'Order Details', 'atmocare' ); ?></p>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
<tr>
<td colspan="2" style="<?php echo esc_attr( $atmocare_th ); ?>"><?php esc_html_e( 'Product', 'atmocare' ); ?></td>
<td align="center" width="70" style="<?php echo esc_attr( $atmocare_th ); ?>"><?php esc_html_e( 'Quantity', 'atmocare' ); ?></td>
<td align="right" width="100" style="<?php echo esc_attr( $atmocare_th ); ?>"><?php esc_html_e( 'Price', 'atmocare' ); ?></td>
</tr>
<?php
foreach ( $order->get_items() as $atmocare_item ) :
	$atmocare_p = $atmocare_item->get_product();
	list( $atmocare_name, $atmocare_type ) = $atmocare_p ? atmocare_item_label( $atmocare_p ) : array( $atmocare_item->get_name(), '' );
	$atmocare_img = $atmocare_p ? wp_get_attachment_image_url( (int) $atmocare_p->get_image_id(), 'woocommerce_thumbnail' ) : '';
	?>
<tr>
<td class="item-img" width="72" valign="middle" style="padding:16px 14px 16px 0; border-bottom:1px solid #E7E2EA;"><?php if ( $atmocare_img ) : ?><img src="<?php echo esc_url( $atmocare_img ); ?>" width="58" height="58" alt="" style="width:58px; height:58px; border-radius:8px; background:#F2F1EF; object-fit:contain;"><?php endif; ?></td>
<td valign="middle" style="<?php echo esc_attr( $atmocare_cell ); ?>"><p style="margin:0; font-size:15px; line-height:21px; font-weight:500;"><?php echo esc_html( $atmocare_name ); ?></p><?php if ( $atmocare_type ) : ?><p style="margin:3px 0 0; color:#6E6875; font-size:13px; line-height:18px;"><?php echo esc_html( $atmocare_type ); ?></p><?php endif; ?></td>
<td align="center" valign="middle" style="<?php echo esc_attr( $atmocare_cell ); ?> font-size:15px; line-height:21px;"><?php echo esc_html( (string) $atmocare_item->get_quantity() ); ?></td>
<td align="right" valign="middle" style="<?php echo esc_attr( $atmocare_cell ); ?> font-size:15px; line-height:21px; font-weight:500; white-space:nowrap;"><?php echo wp_kses_post( $order->get_formatted_line_subtotal( $atmocare_item ) ); ?></td>
</tr>
<?php endforeach; ?>
<?php foreach ( $atmocare_totals as $atmocare_row ) : ?>
<tr>
<td colspan="3" style="padding:16px 0 6px; color:#6E6875; font-size:14px; line-height:20px;"><?php echo esc_html( rtrim( wp_strip_all_tags( $atmocare_row['label'] ), ': ' ) ); ?></td>
<td align="right" style="padding:16px 0 6px; font-size:14px; line-height:20px;"><?php echo wp_kses_post( $atmocare_row['value'] ); ?></td>
</tr>
<?php endforeach; ?>
<tr>
<td colspan="3" style="padding:14px 0 0; border-top:1px solid #E7E2EA; font-size:17px; line-height:24px; font-weight:500;"><?php esc_html_e( 'Total', 'atmocare' ); ?></td>
<td align="right" style="padding:14px 0 0; border-top:1px solid #E7E2EA; font-size:20px; line-height:24px; font-weight:500; white-space:nowrap;"><?php echo wp_kses_post( $atmocare_total ); ?></td>
</tr>
</table>
</td></tr>
<tr><td class="px" style="padding:40px 48px 0;">
<table role="presentation" class="stack" width="100%" cellpadding="0" cellspacing="0" border="0"><tr>
<td class="col" width="50%" valign="top" style="padding-right:16px;"><p style="<?php echo esc_attr( $atmocare_head ); ?>"><?php esc_html_e( 'Delivery Address', 'atmocare' ); ?></p><p style="margin:10px 0 0; font-size:14px; line-height:22px; color:#3A3640;"><?php echo wp_kses_post( $atmocare_addr ); ?></p></td>
<td class="col" width="50%" valign="top" style="padding-left:16px;"><p style="<?php echo esc_attr( $atmocare_head ); ?>"><?php esc_html_e( 'Contact Details', 'atmocare' ); ?></p><p style="margin:10px 0 0; font-size:14px; line-height:22px; color:#3A3640;"><?php echo esc_html( $order->get_formatted_billing_full_name() ); ?><br><a href="mailto:<?php echo esc_attr( $order->get_billing_email() ); ?>" style="color:#3A3640;"><?php echo esc_html( $order->get_billing_email() ); ?></a><?php if ( $atmocare_phone ) : ?><br><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $atmocare_phone ) ); ?>" style="color:#3A3640; text-decoration:none;"><?php echo esc_html( $atmocare_phone ); ?></a><?php endif; ?></p></td>
</tr></table>
</td></tr>
