<?php
/**
 * Email layout, part 1: document head, logo and the start of the white card (approved emailer design,
 * source emails/order-confirmation.html). Args: subject, preheader. Close with template-parts/email/end.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;
$atmocare_email_logo = wp_get_attachment_image_url( (int) atmocare_field( 'header_logo', 'option' ), 'full' );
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
<title><?php echo esc_html( $args['subject'] ?? '' ); ?></title>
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
<div style="display:none; max-height:0; overflow:hidden; mso-hide:all; font-size:1px; line-height:1px; color:#F2F1EF;"><?php echo esc_html( $args['preheader'] ?? '' ); ?></div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#F2F1EF;">
<tr><td align="center" style="padding:32px 12px;">
<table role="presentation" class="wrap" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px; max-width:600px; font-family:'Neue Montreal', Helvetica, Arial, sans-serif; color:#16141A;">
<tr><td align="center" style="padding:8px 0 28px;">
<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" style="text-decoration:none;"><?php if ( $atmocare_email_logo ) : ?><img src="<?php echo esc_url( $atmocare_email_logo ); ?>" width="190" alt="<?php echo esc_attr( strtoupper( get_bloginfo( 'name' ) ) ); ?>" style="width:190px; height:auto; font-size:20px; letter-spacing:4px; color:#16141A;"><?php else : ?><?php echo esc_html( strtoupper( get_bloginfo( 'name' ) ) ); ?><?php endif; ?></a>
</td></tr>
<tr><td style="background:#FFFFFF; border-radius:10px;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
