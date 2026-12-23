<?php
/**
 * Saved addresses in My Account > Addresses, with the add / edit form.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;
$atmocare_saved  = atmocare_addresses( get_current_user_id() );
$atmocare_states = WC()->countries->get_states( 'AE' );
$atmocare_base   = wc_get_account_endpoint_url( 'edit-address' );
$atmocare_edit   = sanitize_key( $_GET['address'] ?? '' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only chooses what to show.
$atmocare_form   = 'new' === $atmocare_edit || isset( $atmocare_saved[ $atmocare_edit ] );
$atmocare_value  = WC()->session->get( 'atmocare_address_draft' ) ?: ( $atmocare_saved[ $atmocare_edit ] ?? array() );
WC()->session->set( 'atmocare_address_draft', null );
?>
<section class="account__addresses" aria-labelledby="saved-addresses">
	<div class="account__head">
		<h2 id="saved-addresses"><?php esc_html_e( 'Saved addresses', 'atmocare' ); ?></h2>
		<?php if ( ! $atmocare_form && count( $atmocare_saved ) < ATMOCARE_ADDRESS_MAX ) : ?>
			<a class="button" href="<?php echo esc_url( add_query_arg( 'address', 'new', $atmocare_base ) . '#address-form' ); ?>"><?php esc_html_e( 'Add address', 'atmocare' ); ?></a>
		<?php endif; ?>
	</div>
	<?php if ( ! $atmocare_saved ) : ?>
		<p><?php esc_html_e( 'Save more addresses here and choose between them at checkout.', 'atmocare' ); ?></p>
	<?php else : ?>
		<ul class="account__cards">
			<?php foreach ( $atmocare_saved as $atmocare_id => $atmocare_address ) : ?>
				<li>
					<address>
						<strong><?php echo esc_html( trim( $atmocare_address['first_name'] . ' ' . $atmocare_address['last_name'] ) ); ?></strong><br>
						<?php echo esc_html( $atmocare_address['address_1'] ); ?><br>
						<?php echo esc_html( implode( ', ', array_filter( array( $atmocare_address['city'], $atmocare_states[ $atmocare_address['state'] ] ?? '', $atmocare_address['postcode'] ) ) ) ); ?><br>
						<?php echo esc_html( $atmocare_address['phone'] ); ?>
					</address>
					<form class="account__links" method="post">
						<input type="hidden" name="atmocare_address_nonce" value="<?php echo esc_attr( wp_create_nonce( 'atmocare_address' ) ); ?>">
						<input type="hidden" name="address_id" value="<?php echo esc_attr( $atmocare_id ); ?>">
						<a href="<?php echo esc_url( add_query_arg( 'address', $atmocare_id, $atmocare_base ) . '#address-form' ); ?>"><?php esc_html_e( 'Edit', 'atmocare' ); ?></a>
						<button class="account__link" name="atmocare_address" value="billing"><?php esc_html_e( 'Set as billing', 'atmocare' ); ?></button>
						<button class="account__link" name="atmocare_address" value="shipping"><?php esc_html_e( 'Set as shipping', 'atmocare' ); ?></button>
						<button class="account__link" name="atmocare_address" value="delete"><?php esc_html_e( 'Delete', 'atmocare' ); ?></button>
					</form>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
	<?php if ( $atmocare_form ) : ?>
		<form class="account__address-form" id="address-form" method="post" action="<?php echo esc_url( $atmocare_base ); ?>">
			<h3><?php echo 'new' === $atmocare_edit ? esc_html__( 'Add address', 'atmocare' ) : esc_html__( 'Edit address', 'atmocare' ); ?></h3>
			<input type="hidden" name="atmocare_address_nonce" value="<?php echo esc_attr( wp_create_nonce( 'atmocare_address' ) ); ?>">
			<input type="hidden" name="address_id" value="<?php echo 'new' === $atmocare_edit ? '' : esc_attr( $atmocare_edit ); ?>">
			<?php foreach ( atmocare_address_fields() as $atmocare_key => $atmocare_field ) : ?>
				<p class="form-row<?php echo 'address_1' === $atmocare_key ? ' form-row-wide' : ''; ?>">
					<label for="address-<?php echo esc_attr( $atmocare_key ); ?>"><?php echo esc_html( $atmocare_field[0] ); ?> <?php echo $atmocare_field[1] ? '<span class="required" aria-hidden="true">*</span>' : '<span class="optional">' . esc_html__( '(optional)', 'atmocare' ) . '</span>'; ?></label>
					<?php if ( 'state' === $atmocare_key ) : ?>
						<span class="field__select">
							<select name="state" id="address-state" autocomplete="<?php echo esc_attr( $atmocare_field[2] ); ?>" required>
								<option value=""><?php esc_html_e( 'Select an emirate', 'atmocare' ); ?></option>
								<?php foreach ( $atmocare_states as $atmocare_code => $atmocare_name ) : ?>
									<option value="<?php echo esc_attr( $atmocare_code ); ?>"<?php selected( $atmocare_value['state'] ?? '', $atmocare_code ); ?>><?php echo esc_html( $atmocare_name ); ?></option>
								<?php endforeach; ?>
							</select>
							<?php echo atmocare_icon( 'i-chevron', 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
					<?php else : ?>
						<input class="input-text" type="<?php echo 'phone' === $atmocare_key ? 'tel' : 'text'; ?>" name="<?php echo esc_attr( $atmocare_key ); ?>" id="address-<?php echo esc_attr( $atmocare_key ); ?>" value="<?php echo esc_attr( $atmocare_value[ $atmocare_key ] ?? '' ); ?>" autocomplete="<?php echo esc_attr( $atmocare_field[2] ); ?>" maxlength="200"<?php echo $atmocare_field[1] ? ' required' : ''; ?>>
					<?php endif; ?>
				</p>
			<?php endforeach; ?>
			<div class="account__links">
				<button type="submit" class="button" name="atmocare_address" value="save"><?php esc_html_e( 'Save address', 'atmocare' ); ?></button>
				<a href="<?php echo esc_url( $atmocare_base ); ?>"><?php esc_html_e( 'Cancel', 'atmocare' ); ?></a>
			</div>
		</form>
	<?php endif; ?>
</section>
