<?php
/**
 * Template Name: Contact
 *
 * Contact cards beside a map, then the enquiry form (handled in inc/contact-form.php), from the "Contact page" fields.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

get_header();
$atmocare_pid   = get_queried_object_id();
$atmocare_cards = array_filter( (array) atmocare_field( 'info_cards', $atmocare_pid ), static fn( $r ) => is_array( $r ) && '' !== trim( (string) ( $r['lines'] ?? '' ) ) );
$atmocare_map   = (string) atmocare_field( 'map_url', $atmocare_pid );
$atmocare_map   = str_starts_with( $atmocare_map, 'https://www.google.com/maps/embed' ) ? $atmocare_map : '';
$atmocare_icons = array(
	'address'  => 'i-pin',
	'phone'    => 'i-phone',
	'landline' => 'i-landline',
	'email'    => 'i-mail',
);
?>
<main id="main">
	<?php get_template_part( 'template-parts/sections/page-hero', null, array( 'post_id' => $atmocare_pid ) ); ?>

	<?php if ( atmocare_is_visible( 'info_visible', $atmocare_pid ) && ( $atmocare_cards || $atmocare_map ) ) : ?>
		<section class="section cu-info" aria-labelledby="info-title">
			<div class="container">
				<div class="cu-info__inner">
					<div class="cu-info__side reveal">
						<?php atmocare_section_heading( 'info', 'info-title', 'cu-info__head', $atmocare_pid ); ?>
						<?php if ( $atmocare_map ) : ?>
							<div class="cu-map">
								<iframe src="<?php echo esc_url( $atmocare_map ); ?>" title="<?php esc_attr_e( 'Atmocare office location on Google Maps', 'atmocare' ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
							</div>
						<?php endif; ?>
					</div>
					<?php if ( $atmocare_cards ) : ?>
						<ul class="cu-grid reveal">
							<?php
							foreach ( $atmocare_cards as $atmocare_card ) :
								$atmocare_kind  = isset( $atmocare_icons[ $atmocare_card['kind'] ?? '' ] ) ? $atmocare_card['kind'] : 'address';
								$atmocare_lines = array_filter( array_map( 'trim', preg_split( '/\R/', (string) $atmocare_card['lines'] ) ) );
								$atmocare_html  = array();
								foreach ( $atmocare_lines as $atmocare_line ) {
									if ( 'email' === $atmocare_kind && is_email( $atmocare_line ) ) {
										$atmocare_html[] = '<a href="' . esc_url( 'mailto:' . $atmocare_line ) . '">' . esc_html( $atmocare_line ) . '</a>';
									} elseif ( in_array( $atmocare_kind, array( 'phone', 'landline' ), true ) ) {
										$atmocare_html[] = '<a href="' . esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $atmocare_line ) ) . '">' . esc_html( $atmocare_line ) . '</a>';
									} else {
										$atmocare_html[] = esc_html( $atmocare_line );
									}
								}
								$atmocare_tag = 'address' === $atmocare_kind ? 'address' : 'p';
								?>
								<li class="cu-item">
									<span class="cu-item__icon" aria-hidden="true"><?php echo atmocare_icon( $atmocare_icons[ $atmocare_kind ], 'icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									<h3 class="cu-item__title"><?php echo esc_html( $atmocare_card['title'] ?? '' ); ?></h3>
									<<?php echo $atmocare_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed tag name. ?> class="cu-item__text"><?php echo implode( '<br>', $atmocare_html ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped per line. ?></<?php echo $atmocare_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( atmocare_is_visible( 'form_visible', $atmocare_pid ) ) : ?>
		<?php $atmocare_img = atmocare_image_id( atmocare_field( 'form_image', $atmocare_pid ) ); ?>
		<section class="section cu-form" aria-labelledby="form-title">
			<div class="container cu-form__inner">
				<?php if ( $atmocare_img ) : ?>
					<figure class="cu-form__shot reveal"><?php echo wp_get_attachment_image( $atmocare_img, 'large', false, array( 'loading' => 'lazy' ) ); ?></figure>
				<?php endif; ?>
				<div class="cu-form__body reveal">
					<?php atmocare_section_heading( 'form', 'form-title', '', $atmocare_pid ); ?>
					<form class="cu-fields" action="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>" method="post" novalidate data-contact-form
						data-msg-invalid="<?php esc_attr_e( 'Please check the highlighted fields.', 'atmocare' ); ?>"
						data-msg-sending="<?php esc_attr_e( 'Sending…', 'atmocare' ); ?>"
						data-msg-success="<?php echo esc_attr( atmocare_contact_message( 'success', $atmocare_pid ) ); ?>"
						data-msg-failure="<?php echo esc_attr( atmocare_contact_message( 'failure', $atmocare_pid ) ); ?>">
						<input type="hidden" name="action" value="atmocare_contact">
						<input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'atmocare_contact' ) ); ?>">
						<input type="hidden" name="started" value="<?php echo esc_attr( atmocare_contact_token() ); ?>">
						<input type="hidden" name="captcha_id" value="">
						<input type="hidden" name="page" value="<?php echo esc_attr( (string) $atmocare_pid ); ?>">
						<div class="visually-hidden" aria-hidden="true">
							<label for="cf-website"><?php esc_html_e( 'Leave this field empty', 'atmocare' ); ?></label>
							<input id="cf-website" name="website" type="text" tabindex="-1" autocomplete="off">
						</div>
						<div class="contact-form__grid">
							<div class="field">
								<label class="visually-hidden" for="cf-name"><?php esc_html_e( 'Contact Name (required)', 'atmocare' ); ?></label>
								<input class="field__input" id="cf-name" name="name" type="text" placeholder="<?php esc_attr_e( 'Contact Name *', 'atmocare' ); ?>" autocomplete="name" maxlength="200" required>
								<p class="field__error" id="cf-name-err" hidden><?php esc_html_e( 'Please enter your name.', 'atmocare' ); ?></p>
							</div>
							<div class="field">
								<label class="visually-hidden" for="cf-email"><?php esc_html_e( 'Email ID (required)', 'atmocare' ); ?></label>
								<input class="field__input" id="cf-email" name="email" type="email" placeholder="<?php esc_attr_e( 'Email ID *', 'atmocare' ); ?>" autocomplete="email" maxlength="200" required>
								<p class="field__error" id="cf-email-err" hidden><?php esc_html_e( 'Please enter a valid email address.', 'atmocare' ); ?></p>
							</div>
							<div class="field">
								<label class="visually-hidden" for="cf-phone"><?php esc_html_e( 'Phone (required)', 'atmocare' ); ?></label>
								<input class="field__input" id="cf-phone" name="phone" type="tel" placeholder="<?php esc_attr_e( 'Phone *', 'atmocare' ); ?>" autocomplete="tel" inputmode="tel" maxlength="15" pattern="[0-9+ ]{4,15}" required>
								<p class="field__error" id="cf-phone-err" hidden><?php esc_html_e( 'Please enter a phone number (digits only).', 'atmocare' ); ?></p>
							</div>
							<div class="field">
								<label class="visually-hidden" for="cf-location"><?php esc_html_e( 'Location (required)', 'atmocare' ); ?></label>
								<input class="field__input" id="cf-location" name="location" type="text" placeholder="<?php esc_attr_e( 'Location *', 'atmocare' ); ?>" autocomplete="address-level2" maxlength="200" required>
								<p class="field__error" id="cf-location-err" hidden><?php esc_html_e( 'Please enter your location.', 'atmocare' ); ?></p>
							</div>
							<div class="field field--full">
								<label class="visually-hidden" for="cf-comments"><?php esc_html_e( 'Message / Requirement', 'atmocare' ); ?></label>
								<textarea class="field__input field__input--area" id="cf-comments" name="comments" rows="4" maxlength="5000" placeholder="<?php esc_attr_e( 'Message / Requirement', 'atmocare' ); ?>"></textarea>
							</div>
							<div class="field field--full" data-captcha>
								<label class="visually-hidden" for="cf-code"><?php esc_html_e( 'Enter the Code (required)', 'atmocare' ); ?></label>
								<div class="cu-captcha">
									<span class="screen-reader-text"><?php esc_html_e( 'Security code:', 'atmocare' ); ?></span><span class="cu-captcha__code" data-captcha-code></span>
									<button class="cu-captcha__refresh" type="button" aria-label="<?php esc_attr_e( 'Show a new code', 'atmocare' ); ?>" data-captcha-refresh><?php echo atmocare_icon( 'i-refresh', 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
									<input class="field__input" id="cf-code" name="captcha" type="text" placeholder="<?php esc_attr_e( 'Enter the Code *', 'atmocare' ); ?>" autocomplete="off" autocapitalize="characters" spellcheck="false" maxlength="5" required>
								</div>
								<p class="field__error" id="cf-code-err" hidden><?php esc_html_e( 'The code doesn’t match. Please try again.', 'atmocare' ); ?></p>
							</div>
						</div>
						<div class="cu-fields__foot">
							<button class="btn btn--primary" type="submit"><?php esc_html_e( 'Submit', 'atmocare' ); ?><?php echo atmocare_icon( 'i-arrow', 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
						</div>
						<p class="contact-form__status" role="status" aria-live="polite" data-form-status hidden></p>
					</form>
				</div>
			</div>
		</section>
	<?php endif; ?>
</main>
<?php
get_footer();
