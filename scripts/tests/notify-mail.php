<?php
/**
 * Shop notifications go to the SMTP account and stock emails use the branded layout. Sends and saves nothing: every
 * mail is caught before it leaves. Needs one existing order. Run: wp eval-file scripts/tests/notify-mail.php
 */
$sent = array();
add_filter( 'pre_wp_mail', static function ( $x, $mail ) use ( &$sent ) { $sent[] = $mail; return true; }, 1, 2 );
if ( ! atmocare_smtp() ) { // No SMTP on this site (local): pretend there is.
	foreach ( array( 'smtp_host' => 'smtp.example.test', 'smtp_user' => 'shop@example.test' ) as $name => $value ) {
		add_filter( "acf/load_value/name=$name", static fn() => $value, 99 );
		acf_get_store( 'values' )->remove( "options:$name" );
	}
}
$smtp  = atmocare_smtp()['user'] ?? '';
$fail  = 0;
$check = static function ( string $what, bool $ok ) use ( &$fail ) { echo $ok ? 'PASS ' : 'FAIL ', $what, "\n"; $fail += $ok ? 0 : 1; };

$check( 'notification address follows the SMTP account', '' !== $smtp && $smtp === atmocare_notify_email() );
$emails = WC()->mailer();
$admin  = get_option( 'admin_email' );
foreach ( array( 'new_order', 'cancelled_order', 'failed_order', 'backorder', 'low_stock', 'no_stock' ) as $id ) {
	$check( "$id: default recipient replaced", $smtp === apply_filters( "woocommerce_email_recipient_$id", $admin, null, null ) );
	$check( "$id: chosen recipient kept", 'other@example.test' === apply_filters( "woocommerce_email_recipient_$id", 'other@example.test', null, null ) );
}
$order = wc_get_orders( array( 'limit' => 1, 'type' => 'shop_order' ) )[0] ?? null;
if ( ! $order ) {
	WP_CLI::error( 'No order to test with.' );
}
$product = wc_get_products( array( 'limit' => 1, 'status' => 'publish' ) )[0];
$emails->backorder( array( 'product' => $product, 'quantity' => 2, 'order_id' => $order->get_id() ) );
$emails->low_stock( $product );
$emails->no_stock( $product );
$check( 'three stock emails built', 3 === count( $sent ) );
foreach ( $sent as $mail ) {
	$check( "branded HTML: {$mail['subject']} to " . implode( ',', (array) $mail['to'] ), str_contains( $mail['message'], '</html>' ) && str_contains( $mail['message'], esc_html( $product->get_name() ) ) && str_contains( implode( '', (array) $mail['headers'] ), 'text/html' ) );
}
if ( getenv( 'OUT' ) ) {
	file_put_contents( getenv( 'OUT' ), $sent[0]['message'] );
}
$fail ? WP_CLI::error( "$fail failed" ) : WP_CLI::success( 'All passed.' );
