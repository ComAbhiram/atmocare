<?php
/**
 * Email layout, part 2: end of the white card and the footer (social links, policies, company, contact, copyright,
 * all from Theme Settings and the legal menu).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;
$atmocare_muted = '#6E6875';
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
<tr><td style="height:48px; line-height:48px; font-size:1px;">&nbsp;</td></tr>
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
