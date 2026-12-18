<?php
/**
 * Email hero: icon, eyebrow, heading and intro. Args: eyebrow, title, text, icon (check|cross|info), tone (brand|muted).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;
$atmocare_icons = array( 'check' => '&#10003;', 'cross' => '&#10005;', 'info' => 'i', 'mail' => '&#9993;' );
$atmocare_bg    = 'muted' === ( $args['tone'] ?? 'brand' ) ? '#6E6875' : '#5E2187';
?>
<tr><td class="px" align="center" style="padding:48px 48px 8px;">
<table role="presentation" cellpadding="0" cellspacing="0" border="0"><tr><td align="center" valign="middle" width="64" height="64" style="width:64px; height:64px; border-radius:32px; background:<?php echo esc_attr( $atmocare_bg ); ?>; color:#FFFFFF; font-size:28px; line-height:64px; font-family:Arial, sans-serif;"><?php echo $atmocare_icons[ $args['icon'] ?? 'check' ] ?? $atmocare_icons['check']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed entities. ?></td></tr></table>
<p style="margin:24px 0 0; color:<?php echo esc_attr( $atmocare_bg ); ?>; font-size:12px; line-height:16px; font-weight:500; letter-spacing:3px; text-transform:uppercase;"><?php echo esc_html( $args['eyebrow'] ?? '' ); ?></p>
<h1 class="h1" style="margin:14px 0 0; font-size:36px; line-height:42px; font-weight:400; letter-spacing:-1px; color:#16141A;"><?php echo esc_html( $args['title'] ?? '' ); ?></h1>
<?php if ( ! empty( $args['text'] ) ) : ?><p style="margin:16px 0 0; color:#6E6875; font-size:16px; line-height:26px;"><?php echo wp_kses_post( $args['text'] ); ?></p><?php endif; ?>
</td></tr>
