<?php
/**
 * Email call-to-action button. Args: label, url.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;
if ( empty( $args['url'] ) ) {
	return;
}
?>
<tr><td class="px" align="center" style="padding:32px 48px 0;">
<table role="presentation" cellpadding="0" cellspacing="0" border="0"><tr><td align="center" style="border-radius:999px; background:#16141A;"><a href="<?php echo esc_url( $args['url'] ); ?>" target="_blank" style="display:inline-block; padding:15px 34px; color:#FFFFFF; font-size:15px; line-height:20px; font-weight:500; text-decoration:none; border-radius:999px;"><?php echo esc_html( $args['label'] ?? '' ); ?></a></td></tr></table>
</td></tr>
