<?php
/**
 * Outgoing mail through the SMTP server set in Theme Settings > Email sending (SMTP). Nothing changes while the host
 * is empty (the server's default mail, or Mailpit on the local site).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

/**
 * SMTP settings from Theme Settings; empty array when SMTP is not configured.
 */
function atmocare_smtp(): array {
	$host = trim( (string) atmocare_field( 'smtp_host', 'option' ) );
	if ( '' === $host ) {
		return array();
	}
	$user = trim( (string) atmocare_field( 'smtp_user', 'option' ) );
	$pass = (string) atmocare_field( 'smtp_pass', 'option' );
	if ( preg_match( '/gmail|google/i', $host ) ) {
		$pass = preg_replace( '/\s+/', '', $pass ); // Google shows app passwords in groups of four.
	}
	$from = trim( (string) atmocare_field( 'mail_from_email', 'option' ) );
	return array(
		'host'   => $host,
		'port'   => (int) ( atmocare_field( 'smtp_port', 'option' ) ?: 587 ),
		'secure' => (string) atmocare_field( 'smtp_secure', 'option' ),
		'user'   => $user,
		'pass'   => $pass,
		'from'   => is_email( $from ) ? $from : ( is_email( $user ) ? $user : '' ),
		'name'   => trim( (string) atmocare_field( 'mail_from_name', 'option' ) ) ?: get_bloginfo( 'name' ),
	);
}

/**
 * Address for shop and enquiry notifications when no other recipient is chosen: the SMTP account, or the site
 * administration email while SMTP is not set. Changing the SMTP account therefore moves these emails too.
 */
function atmocare_notify_email(): string {
	$user = atmocare_smtp()['user'] ?? '';
	return is_email( $user ) ? $user : (string) get_option( 'admin_email' );
}

// WooCommerce falls back to the site administration email; any other recipient set in WooCommerce > Settings is kept.
foreach ( array( 'new_order', 'cancelled_order', 'failed_order', 'admin_payment_gateway_enabled', 'backorder', 'low_stock', 'no_stock' ) as $atmocare_id ) {
	add_filter(
		"woocommerce_email_recipient_{$atmocare_id}",
		static fn( $to ) => '' === trim( (string) $to ) || 0 === strcasecmp( trim( (string) $to ), (string) get_option( 'admin_email' ) ) ? atmocare_notify_email() : $to
	);
}

add_action(
	'phpmailer_init',
	static function ( $mailer ) {
		$smtp = atmocare_smtp();
		if ( ! $smtp ) {
			return;
		}
		$mailer->isSMTP();
		$mailer->Host       = $smtp['host'];
		$mailer->Port       = $smtp['port'];
		$mailer->SMTPSecure = in_array( $smtp['secure'], array( 'tls', 'ssl' ), true ) ? $smtp['secure'] : '';
		$mailer->SMTPAutoTLS = '' !== $mailer->SMTPSecure;
		$mailer->SMTPAuth   = '' !== $smtp['user'];
		$mailer->Username   = $smtp['user'];
		$mailer->Password   = $smtp['pass'];
		$mailer->Timeout    = 20;
		if ( $smtp['from'] ) {
			$mailer->setFrom( $smtp['from'], $smtp['name'], false );
		}
	}
);

// WooCommerce sets its own From address; keep it on the SMTP account so the server accepts the mail.
foreach ( array( 'wp_mail_from' => 'from', 'woocommerce_email_from_address' => 'from', 'wp_mail_from_name' => 'name', 'woocommerce_email_from_name' => 'name' ) as $atmocare_hook => $atmocare_key ) {
	add_filter(
		$atmocare_hook,
		static function ( $value ) use ( $atmocare_key ) {
			$smtp = atmocare_smtp();
			return $smtp && $smtp[ $atmocare_key ] ? $smtp[ $atmocare_key ] : $value;
		},
		99
	);
}

// Failed sends are recorded (no message content), so a wrong password shows up in the PHP error log.
add_action(
	'wp_mail_failed',
	static function ( WP_Error $error ) {
		error_log( 'Atmocare mail failed: ' . $error->get_error_message() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
	}
);

/**
 * Renders a full email. $blocks: list of [ part, args ] with part one of hero, order, button, text.
 *
 * @param string $subject   Email subject (document title).
 * @param string $preheader Inbox preview line.
 * @param array  $blocks    Content blocks in order.
 */
function atmocare_email( string $subject, string $preheader, array $blocks ): string {
	ob_start();
	get_template_part( 'template-parts/email/start', null, array( 'subject' => $subject, 'preheader' => $preheader ) );
	foreach ( $blocks as $block ) {
		if ( 'text' === $block[0] ) {
			if ( '' !== trim( wp_strip_all_tags( (string) $block[1] ) ) ) {
				echo '<tr><td class="px" style="padding:28px 48px 0; color:#3A3640; font-size:15px; line-height:24px;">' . wp_kses_post( wpautop( wptexturize( (string) $block[1] ) ) ) . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			continue;
		}
		get_template_part( 'template-parts/email/' . $block[0], null, $block[1] );
	}
	get_template_part( 'template-parts/email/end' );
	return (string) ob_get_clean();
}

/**
 * Label and value rows for the "text" block of an email.
 *
 * @param array $rows Label => plain text value.
 */
function atmocare_email_rows( array $rows ): string {
	$html = '';
	foreach ( $rows as $label => $value ) {
		$html .= '<tr><td valign="top" style="padding:12px 16px 12px 0; border-bottom:1px solid #E7E2EA; color:#6E6875; font-size:12px; letter-spacing:1.5px; text-transform:uppercase; white-space:nowrap;">' . esc_html( $label ) . '</td><td style="padding:12px 0; border-bottom:1px solid #E7E2EA; font-size:15px; line-height:22px;">' . nl2br( esc_html( $value ) ) . '</td></tr>';
	}
	return '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">' . $html . '</table>';
}
