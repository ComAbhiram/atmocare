<?php
/**
 * Enquiry form of the Contact page and of the product enquiry popup (handled in inc/contact-form.php, assets/js/contact.js).
 *
 * Args: post_id (Contact page or editor block with the texts), products (ID => name; adds the product dropdown).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$atmocare_pid      = $args['post_id'] ?? get_queried_object_id();
$atmocare_products = (array) ( $args['products'] ?? array() );
$atmocare_page = (int) $atmocare_pid;
$atmocare_t    = array();
foreach ( atmocare_contact_texts() as $atmocare_key => $atmocare_default ) {
	$atmocare_t[ $atmocare_key ] = atmocare_text( "form_text_{$atmocare_key}", $atmocare_pid ) ?: $atmocare_default;
}
/* translators: %s: field label */
$atmocare_required = __( '%s (required)', 'atmocare' );
?>
<form class="cu-fields" action="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>" method="post" novalidate data-contact-form
	data-msg-invalid="<?php echo esc_attr( $atmocare_t['invalid'] ); ?>"
	data-msg-sending="<?php esc_attr_e( 'Sending…', 'atmocare' ); ?>"
	data-msg-success="<?php echo esc_attr( atmocare_contact_message( 'success', $atmocare_page ) ); ?>"
	data-msg-failure="<?php echo esc_attr( atmocare_contact_message( 'failure', $atmocare_page ) ); ?>">
	<input type="hidden" name="action" value="atmocare_contact">
	<input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'atmocare_contact' ) ); ?>">
	<input type="hidden" name="started" value="<?php echo esc_attr( atmocare_contact_token() ); ?>">
	<input type="hidden" name="captcha_id" value="">
	<input type="hidden" name="page" value="<?php echo esc_attr( (string) $atmocare_page ); ?>">
	<div class="visually-hidden" aria-hidden="true">
		<label for="cf-website"><?php esc_html_e( 'Leave this field empty', 'atmocare' ); ?></label>
		<input id="cf-website" name="website" type="text" tabindex="-1" autocomplete="off">
	</div>
	<div class="contact-form__grid">
		<?php if ( $atmocare_products ) : ?>
			<div class="field field--full">
				<label class="visually-hidden" for="cf-product"><?php echo esc_html( sprintf( $atmocare_required, __( 'Product', 'atmocare' ) ) ); ?></label>
				<select class="field__input" id="cf-product" name="product" required>
					<option value=""><?php esc_html_e( 'Choose a product *', 'atmocare' ); ?></option>
					<?php foreach ( $atmocare_products as $atmocare_id => $atmocare_name ) : ?>
						<option value="<?php echo esc_attr( (string) $atmocare_id ); ?>"><?php echo esc_html( $atmocare_name ); ?></option>
					<?php endforeach; ?>
				</select>
				<p class="field__error" id="cf-product-err" hidden><?php esc_html_e( 'Please choose a product.', 'atmocare' ); ?></p>
				<input type="hidden" name="options" value="">
				<p class="enq-pop__options" data-enquiry-options hidden></p>
			</div>
		<?php endif; ?>
		<div class="field">
			<label class="visually-hidden" for="cf-name"><?php echo esc_html( sprintf( $atmocare_required, $atmocare_t['name'] ) ); ?></label>
			<input class="field__input" id="cf-name" name="name" type="text" placeholder="<?php echo esc_attr( $atmocare_t['name'] . ' *' ); ?>" autocomplete="name" maxlength="200" required>
			<p class="field__error" id="cf-name-err" data-invalid="<?php echo esc_attr( atmocare_invalid( 'name', '1' ) ); ?>" hidden><?php echo esc_html( $atmocare_t['name_err'] ); ?></p>
		</div>
		<div class="field">
			<label class="visually-hidden" for="cf-email"><?php echo esc_html( sprintf( $atmocare_required, $atmocare_t['email'] ) ); ?></label>
			<input class="field__input" id="cf-email" name="email" type="email" placeholder="<?php echo esc_attr( $atmocare_t['email'] . ' *' ); ?>" autocomplete="email" maxlength="200" required>
			<p class="field__error" id="cf-email-err" data-invalid="<?php echo esc_attr( atmocare_invalid( 'email', '1' ) ); ?>" hidden><?php echo esc_html( $atmocare_t['email_err'] ); ?></p>
		</div>
		<div class="field">
			<label class="visually-hidden" for="cf-phone"><?php echo esc_html( sprintf( $atmocare_required, $atmocare_t['phone'] ) ); ?></label>
			<input class="field__input" id="cf-phone" name="phone" type="tel" placeholder="<?php echo esc_attr( $atmocare_t['phone'] . ' *' ); ?>" autocomplete="tel" inputmode="tel" maxlength="20" required>
			<p class="field__error" id="cf-phone-err" data-invalid="<?php echo esc_attr( atmocare_invalid( 'phone', '1' ) ); ?>" hidden><?php echo esc_html( $atmocare_t['phone_err'] ); ?></p>
		</div>
		<div class="field">
			<label class="visually-hidden" for="cf-location"><?php echo esc_html( sprintf( $atmocare_required, $atmocare_t['location'] ) ); ?></label>
			<input class="field__input" id="cf-location" name="location" type="text" placeholder="<?php echo esc_attr( $atmocare_t['location'] . ' *' ); ?>" autocomplete="address-level2" maxlength="200" required>
			<p class="field__error" id="cf-location-err" data-invalid="<?php echo esc_attr( atmocare_invalid( 'place', '<' ) ); ?>" hidden><?php echo esc_html( $atmocare_t['location_err'] ); ?></p>
		</div>
		<div class="field field--full">
			<label class="visually-hidden" for="cf-comments"><?php echo esc_html( $atmocare_t['comments'] ); ?></label>
			<textarea class="field__input field__input--area" id="cf-comments" name="comments" rows="4" maxlength="5000" placeholder="<?php echo esc_attr( $atmocare_t['comments'] ); ?>"></textarea>
			<p class="field__error" id="cf-comments-err" data-invalid="<?php echo esc_attr( atmocare_invalid( 'message', '<b>' ) ); ?>" hidden></p>
		</div>
		<div class="field field--full" data-captcha>
			<label class="visually-hidden" for="cf-code"><?php echo esc_html( sprintf( $atmocare_required, $atmocare_t['code'] ) ); ?></label>
			<div class="cu-captcha">
				<span class="screen-reader-text"><?php esc_html_e( 'Security code:', 'atmocare' ); ?></span><span class="cu-captcha__code" data-captcha-code></span>
				<button class="cu-captcha__refresh" type="button" aria-label="<?php esc_attr_e( 'Show a new code', 'atmocare' ); ?>" data-captcha-refresh><?php echo atmocare_icon( 'i-refresh', 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
				<input class="field__input" id="cf-code" name="captcha" type="text" placeholder="<?php echo esc_attr( $atmocare_t['code'] . ' *' ); ?>" autocomplete="off" autocapitalize="characters" spellcheck="false" maxlength="5" required>
			</div>
			<p class="field__error" id="cf-code-err" data-required="<?php esc_attr_e( 'Please enter the code shown.', 'atmocare' ); ?>" data-invalid="<?php echo esc_attr( $atmocare_t['code_err'] ); ?>" hidden><?php echo esc_html( $atmocare_t['code_err'] ); ?></p>
		</div>
	</div>
	<div class="cu-fields__foot">
		<button class="btn btn--primary" type="submit"><?php echo esc_html( $atmocare_t['submit'] ); ?><?php echo atmocare_icon( 'i-arrow', 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
	</div>
	<p class="contact-form__status" role="status" aria-live="polite" data-form-status hidden></p>
</form>
