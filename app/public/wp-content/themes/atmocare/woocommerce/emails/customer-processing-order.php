<?php
/**
 * Customer order confirmation email (approved emailer: source emails/order-confirmation.html), filled from the order
 * and Theme Settings. 600 px table layout with inline styles for email clients; WooCommerce's own email CSS is not
 * applied to it (see inc/woocommerce-emails.php). Overrides woocommerce/templates/emails/customer-processing-order.php.
 *
 * @package Atmocare
 * @version 10.4.0
 *
 * @var WC_Order $order
 * @var WC_Email $email
 */

defined( 'ABSPATH' ) || exit;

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

// Footer from Theme Settings (same data as the site footer).
$atmocare_social = array_filter( (array) atmocare_field( 'social_links', 'option' ), static fn( $r ) => is_array( $r ) && ! empty( $r['url'] ) );
$atmocare_names  = array( 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube', 'x' => 'X', 'tiktok' => 'TikTok' );
$atmocare_mail   = '';
$atmocare_tel    = '';
foreach ( (array) atmocare_field( 'contact_groups', 'option' ) as $atmocare_group ) {
	foreach ( (array) ( $atmocare_group['entries'] ?? array() ) as $atmocare_entry ) {
		if ( 'email' === ( $atmocare_entry['kind'] ?? '' ) && ! $atmocare_mail ) {
			$atmocare_mail = $atmocare_entry['value'];
		}
		if ( 'phone' === ( $atmocare_entry['kind'] ?? '' ) && ( ! $atmocare_tel || 'landline' === strtolower( (string) ( $atmocare_group['title'] ?? '' ) ) ) ) {
			$atmocare_tel = $atmocare_entry['value'];
		}
	}
}
$atmocare_support = atmocare_text( 'order_email_support', 'option' );
if ( $atmocare_support && is_email( $atmocare_support ) ) {
	$atmocare_mail = $atmocare_support;
}
$atmocare_company = implode( ' · ', array_filter( array( atmocare_text( 'company_name', 'option' ), trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( str_replace( array( '<br />', '<br>' ), ' ', (string) atmocare_field( 'address', 'option' ) ) ) ), ' ,' ) ) ) );
$atmocare_copy    = str_replace( '{year}', wp_date( 'Y' ), atmocare_text( 'copyright', 'option' ) );
?>
<!DOCTYPE html>
<html lang="<?php echo esc_attr( get_bloginfo( 'language' ) ); ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="x-apple-disable-message-reformatting">
<meta name="color-scheme" content="light">
<meta name="supported-color-schemes" content="light">
<title><?php echo esc_html( $email->get_subject() ); ?></title>
<style>
body { margin: 0; padding: 0; width: 100% !important; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
table { border-collapse: collapse; mso-table-lspace: 0; mso-table-rspace: 0; }
img { border: 0; outline: none; text-decoration: none; -ms-interpolation-mode: bicubic; display: block; }
a { color: #16141A; }
@media (max-width: 620px) {
  .wrap { width: 100% !important; }
  .px { padding-left: 24px !important; padding-right: 24px !important; }
  .stack, .stack td.col { display: block !important; width: 100% !important; }
  .stack td.col + td.col { padding: 24px 0 0 !important; }
  .meta td.col { display: block !important; width: 100% !important; border-left: 0 !important; border-top: 1px solid #DDDAD5; }
  .meta td.col:first-child { border-top: 0; }
  .h1 { font-size: 30px !important; line-height: 36px !important; }
  .item-img { display: none !important; }
}
</style>
</head>
<body style="margin:0; padding:0; background:#F2F1EF;">
<div style="display:none; max-height:0; overflow:hidden; mso-hide:all; font-size:1px; line-height:1px; color:#F2F1EF;"><?php echo esc_html( sprintf( /* translators: %s: order number */ __( 'Your order has been successfully received. Order Number: #%s', 'atmocare' ), $atmocare_number ) ); ?></div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#F2F1EF;">
<tr><td align="center" style="padding:32px 12px;">
<table role="presentation" class="wrap" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px; max-width:600px; font-family:'Neue Montreal', Helvetica, Arial, sans-serif; color:#16141A;">
<tr><td align="center" style="padding:8px 0 28px;">
<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" style="text-decoration:none;"><?php if ( $atmocare_logo ) : ?><img src="<?php echo esc_url( $atmocare_logo ); ?>" width="190" alt="<?php echo esc_attr( strtoupper( get_bloginfo( 'name' ) ) ); ?>" style="width:190px; height:auto; font-size:20px; letter-spacing:4px; color:#16141A;"><?php else : ?><?php echo esc_html( strtoupper( get_bloginfo( 'name' ) ) ); ?><?php endif; ?></a>
</td></tr>
<tr><td style="background:#FFFFFF; border-radius:10px;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
<tr><td class="px" align="center" style="padding:48px 48px 8px;">
<table role="presentation" cellpadding="0" cellspacing="0" border="0"><tr><td align="center" valign="middle" width="64" height="64" style="width:64px; height:64px; border-radius:32px; background:#5E2187; color:#FFFFFF; font-size:28px; line-height:64px; font-family:Arial, sans-serif;">&#10003;</td></tr></table>
<p style="margin:24px 0 0; color:#5E2187; font-size:12px; line-height:16px; font-weight:500; letter-spacing:3px; text-transform:uppercase;"><?php esc_html_e( 'Order Confirmed', 'atmocare' ); ?></p>
<h1 class="h1" style="margin:14px 0 0; font-size:36px; line-height:42px; font-weight:400; letter-spacing:-1px; color:#16141A;"><?php echo esc_html( sprintf( /* translators: %s: site name */ __( 'Thank you for shopping with %s.', 'atmocare' ), get_bloginfo( 'name' ) ) ); ?></h1>
<p style="margin:16px 0 0; color:#6E6875; font-size:16px; line-height:26px;"><?php esc_html_e( 'Your order has been successfully received.', 'atmocare' ); ?></p>
</td></tr>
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
<tr><td class="px" style="padding:40px 48px 48px;">
<table role="presentation" class="stack" width="100%" cellpadding="0" cellspacing="0" border="0"><tr>
<td class="col" width="50%" valign="top" style="padding-right:16px;"><p style="<?php echo esc_attr( $atmocare_head ); ?>"><?php esc_html_e( 'Delivery Address', 'atmocare' ); ?></p><p style="margin:10px 0 0; font-size:14px; line-height:22px; color:#3A3640;"><?php echo wp_kses_post( $atmocare_addr ); ?></p></td>
<td class="col" width="50%" valign="top" style="padding-left:16px;"><p style="<?php echo esc_attr( $atmocare_head ); ?>"><?php esc_html_e( 'Contact Details', 'atmocare' ); ?></p><p style="margin:10px 0 0; font-size:14px; line-height:22px; color:#3A3640;"><?php echo esc_html( $order->get_formatted_billing_full_name() ); ?><br><a href="mailto:<?php echo esc_attr( $order->get_billing_email() ); ?>" style="color:#3A3640;"><?php echo esc_html( $order->get_billing_email() ); ?></a><?php if ( $atmocare_phone ) : ?><br><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $atmocare_phone ) ); ?>" style="color:#3A3640; text-decoration:none;"><?php echo esc_html( $atmocare_phone ); ?></a><?php endif; ?></p></td>
</tr></table>
</td></tr>
</table>
</td></tr>
<tr><td align="center" class="px" style="padding:32px 24px 8px; color:<?php echo esc_attr( $atmocare_muted ); ?>; font-size:12px; line-height:20px;">
<?php if ( $atmocare_social ) : ?>
<p style="margin:0;"><?php echo implode( '&nbsp;&nbsp;·&nbsp;&nbsp;', array_map( static fn( $r ) => '<a href="' . esc_url( $r['url'] ) . '" target="_blank" style="color:#16141A; text-decoration:none; font-weight:500;">' . esc_html( $atmocare_names[ $r['network'] ?? '' ] ?? ucfirst( (string) ( $r['network'] ?? '' ) ) ) . '</a>', $atmocare_social ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
<?php endif; ?>
<?php $atmocare_legal = atmocare_menu_items( 'legal' ); ?>
<?php if ( $atmocare_legal ) : ?>
<p style="margin:14px 0 0;"><?php echo implode( '&nbsp;&nbsp; ', array_map( static fn( $i ) => '<a href="' . esc_url( $i['url'] ) . '" target="_blank" style="color:#6E6875;">' . esc_html( $i['title'] ) . '</a>', $atmocare_legal ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
<?php endif; ?>
<?php if ( $atmocare_company ) : ?><p style="margin:14px 0 0;"><?php echo esc_html( $atmocare_company ); ?></p><?php endif; ?>
<?php if ( $atmocare_mail || $atmocare_tel ) : ?>
<p style="margin:6px 0 0;"><?php echo implode( ' · ', array_filter( array( $atmocare_mail ? '<a href="mailto:' . esc_attr( $atmocare_mail ) . '" style="color:#6E6875;">' . esc_html( $atmocare_mail ) . '</a>' : '', $atmocare_tel ? '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $atmocare_tel ) ) . '" style="color:#6E6875; text-decoration:none;">' . esc_html( $atmocare_tel ) . '</a>' : '' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
<?php endif; ?>
<?php if ( $atmocare_copy ) : ?><p style="margin:6px 0 0;"><?php echo esc_html( $atmocare_copy ); ?></p><?php endif; ?>
</td></tr>
</table>
</td></tr>
</table>
</body>
</html>
