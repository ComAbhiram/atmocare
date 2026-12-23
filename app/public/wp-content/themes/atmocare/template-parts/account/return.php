<?php
/**
 * "Request a return" form on a completed order. Args: order.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;
$atmocare_order = $args['order'];
?>
<section class="account__return" id="request-return" aria-labelledby="request-return-title">
	<h2 id="request-return-title"><?php esc_html_e( 'Request a return', 'atmocare' ); ?></h2>
	<p><?php echo esc_html( sprintf( /* translators: %s: date */ __( 'You can ask to return this order until %s. We’ll review your request and contact you.', 'atmocare' ), wp_date( get_option( 'date_format' ), $atmocare_order->get_date_completed()->getTimestamp() + ATMOCARE_RETURN_DAYS * DAY_IN_SECONDS ) ) ); ?></p>
	<form method="post">
		<?php wp_nonce_field( 'atmocare_return_' . $atmocare_order->get_id(), 'atmocare_return_nonce' ); ?>
		<p class="form-row">
			<label for="return_reason"><?php esc_html_e( 'Reason for the return', 'atmocare' ); ?> <span class="required" aria-hidden="true">*</span></label>
			<textarea class="input-text" id="return_reason" name="return_reason" rows="4" maxlength="1000" required></textarea>
		</p>
		<button type="submit" class="button" name="atmocare_return" value="<?php echo esc_attr( $atmocare_order->get_id() ); ?>"><?php esc_html_e( 'Send return request', 'atmocare' ); ?></button>
	</form>
</section>
