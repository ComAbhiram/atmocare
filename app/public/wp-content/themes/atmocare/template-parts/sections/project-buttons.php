<?php
/**
 * Scent Contracting project: enquiry and call buttons.
 *
 * Args: post_id (field source).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$atmocare_pid = $args['post_id'] ?? get_queried_object_id();
if ( ! atmocare_is_visible( 'proj_buttons_visible', $atmocare_pid ) ) {
	return;
}
$atmocare_btns = array_filter( array( 'i-whatsapp' => atmocare_link( atmocare_field( 'proj_enquiry', $atmocare_pid ) ), 'i-phone' => atmocare_link( atmocare_field( 'proj_call', $atmocare_pid ) ) ) );
?>
<?php if ( $atmocare_btns ) : ?>
	<section class="sd-cta" aria-label="<?php esc_attr_e( 'Contact us', 'atmocare' ); ?>">
		<div class="container">
			<div class="btn-group sd-cta__actions reveal">
				<?php foreach ( $atmocare_btns as $atmocare_icon => $atmocare_btn ) : ?>
					<a class="btn <?php echo 'i-whatsapp' === $atmocare_icon ? 'btn--primary' : 'btn--ghost'; ?>" <?php echo atmocare_link_attrs( $atmocare_btn ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo atmocare_icon( $atmocare_icon, 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $atmocare_btn['title'] ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>
