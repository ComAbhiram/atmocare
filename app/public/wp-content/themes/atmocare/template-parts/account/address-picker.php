<?php
/**
 * "Use a saved address" on checkout; assets/js/checkout.js fills the fields. Args: type (billing|shipping), addresses.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;
$atmocare_id = 'saved_address_' . $args['type'];
?>
<p class="field co-saved">
	<label class="contact-form__label" for="<?php echo esc_attr( $atmocare_id ); ?>"><?php esc_html_e( 'Use a saved address', 'atmocare' ); ?></label>
	<span class="field__select">
		<select class="field__input" id="<?php echo esc_attr( $atmocare_id ); ?>" data-saved-address="<?php echo esc_attr( $args['type'] ); ?>">
			<option value=""><?php esc_html_e( 'Choose an address', 'atmocare' ); ?></option>
			<?php foreach ( $args['addresses'] as $atmocare_address ) : ?>
				<option value="<?php echo esc_attr( wp_json_encode( $atmocare_address ) ); ?>"><?php echo esc_html( atmocare_address_line( $atmocare_address ) ); ?></option>
			<?php endforeach; ?>
			<option value="new"><?php esc_html_e( 'Enter a new address', 'atmocare' ); ?></option>
		</select>
		<?php echo atmocare_icon( 'i-chevron', 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</span>
</p>
