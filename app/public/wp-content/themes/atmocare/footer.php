<?php
/**
 * Site footer, floating quick-contact buttons and toast region (markup from the approved HTML).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$atmocare_social_icons = array(
	'instagram' => array( 'i-instagram', 'Instagram' ),
	'facebook'  => array( 'i-facebook', 'Facebook' ),
	'linkedin'  => array( 'i-linkedin', 'LinkedIn' ),
	'youtube'   => array( 'i-youtube', 'YouTube' ),
);
$atmocare_social = ! atmocare_is_visible( 'footer_social_visible', 'option' ) ? array() : array_filter(
	(array) atmocare_field( 'social_links', 'option' ),
	fn( $row ) => is_array( $row ) && ! empty( $row['url'] ) && isset( $atmocare_social_icons[ $row['network'] ?? '' ] )
);
$atmocare_footer_logo = atmocare_image( atmocare_field( 'footer_logo', 'option' ), 'full', array( 'alt' => get_bloginfo( 'name' ), 'loading' => 'lazy' ) );
$atmocare_footer_text = atmocare_text( 'footer_text', 'option' );
$atmocare_follow      = atmocare_text( 'follow_title', 'option' );
$atmocare_address     = atmocare_is_visible( 'footer_address_visible', 'option' ) ? atmocare_field( 'address', 'option' ) : '';
$atmocare_groups      = ! atmocare_is_visible( 'footer_contact_visible', 'option' ) ? array() : array_filter( (array) atmocare_field( 'contact_groups', 'option' ), fn( $g ) => is_array( $g ) && ! empty( $g['entries'] ) );
$atmocare_copyright   = str_replace( '{year}', wp_date( 'Y' ), atmocare_text( 'copyright', 'option' ) );
$atmocare_credit_img  = atmocare_image( atmocare_field( 'credit_image', 'option' ), 'full', array( 'loading' => 'lazy', 'srcset' => false, 'sizes' => false ) ); // One 2x image: srcset picked a resized copy with a slightly different ratio.
$atmocare_credit_link = atmocare_link( atmocare_field( 'credit_link', 'option' ) );
$atmocare_legal       = atmocare_is_visible( 'footer_legal_visible', 'option' ) ? atmocare_menu_items( 'legal' ) : array();
?>

<footer class="site-footer">
	<div class="container">
		<div class="site-footer__top">
			<div class="footer-brand">
				<?php if ( $atmocare_footer_logo ) : ?>
					<a class="footer-brand__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo $atmocare_footer_logo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				<?php endif; ?>
				<?php if ( $atmocare_footer_text ) : ?>
					<p class="footer-brand__text"><?php echo esc_html( $atmocare_footer_text ); ?></p>
				<?php endif; ?>
				<?php if ( $atmocare_social ) : ?>
					<div class="footer-follow">
						<?php if ( $atmocare_follow ) : ?>
							<h2 class="footer-follow__title"><?php echo esc_html( $atmocare_follow ); ?></h2>
						<?php endif; ?>
						<ul class="footer-follow__list" aria-label="<?php esc_attr_e( 'Social media', 'atmocare' ); ?>">
							<?php foreach ( $atmocare_social as $atmocare_row ) : ?>
								<?php [ $atmocare_icon_id, $atmocare_label ] = $atmocare_social_icons[ $atmocare_row['network'] ]; ?>
								<li><a href="<?php echo esc_url( $atmocare_row['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $atmocare_label ); ?>"><svg aria-hidden="true"><use href="#<?php echo esc_attr( $atmocare_icon_id ); ?>"/></svg></a></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>
			</div>

			<?php
			foreach ( array(
				'footer_quick'    => array( 'f-quick', atmocare_text( 'footer_quick_title', 'option' ) ),
				'footer_products' => array( 'f-products', atmocare_text( 'footer_products_title', 'option' ) ),
			) as $atmocare_location => [ $atmocare_id, $atmocare_title ] ) :
				if ( ! atmocare_is_visible( "{$atmocare_location}_visible", 'option' ) || ! atmocare_menu_items( $atmocare_location ) ) {
					continue;
				}
				?>
				<nav class="footer-col"<?php echo $atmocare_title ? ' aria-labelledby="' . esc_attr( $atmocare_id ) . '"' : ' aria-label="' . esc_attr__( 'Footer links', 'atmocare' ) . '"'; ?>>
					<?php if ( $atmocare_title ) : ?>
						<h2 class="footer-col__title" id="<?php echo esc_attr( $atmocare_id ); ?>"><?php echo esc_html( $atmocare_title ); ?></h2>
					<?php endif; ?>
					<ul><?php atmocare_menu_list( $atmocare_location ); ?></ul>
				</nav>
			<?php endforeach; ?>

			<?php if ( is_string( $atmocare_address ) && '' !== trim( $atmocare_address ) ) : ?>
				<div class="footer-col">
					<?php if ( atmocare_text( 'address_title', 'option' ) ) : ?>
						<h2 class="footer-col__title"><?php echo esc_html( atmocare_text( 'address_title', 'option' ) ); ?></h2>
					<?php endif; ?>
					<address><?php echo wp_kses( $atmocare_address, array( 'br' => array() ) ); ?></address>
				</div>
			<?php endif; ?>

			<?php if ( $atmocare_groups ) : ?>
				<div class="footer-col">
					<?php if ( atmocare_text( 'contact_title', 'option' ) ) : ?>
						<h2 class="footer-col__title"><?php echo esc_html( atmocare_text( 'contact_title', 'option' ) ); ?></h2>
					<?php endif; ?>
					<?php foreach ( $atmocare_groups as $atmocare_group ) : ?>
						<div class="footer-col__group">
							<?php if ( ! empty( $atmocare_group['title'] ) ) : ?>
								<h3 class="footer-col__sub"><?php echo esc_html( $atmocare_group['title'] ); ?></h3>
							<?php endif; ?>
							<ul>
								<?php
								foreach ( (array) $atmocare_group['entries'] as $atmocare_entry ) :
									$atmocare_value = trim( (string) ( $atmocare_entry['value'] ?? '' ) );
									if ( '' === $atmocare_value ) {
										continue;
									}
									$atmocare_href = 'email' === ( $atmocare_entry['kind'] ?? '' )
										? ( is_email( $atmocare_value ) ? esc_url( 'mailto:' . $atmocare_value, array( 'mailto' ) ) : '' )
										: esc_url( atmocare_tel_url( $atmocare_value ), array( 'tel' ) );
									?>
									<li><?php if ( $atmocare_href ) : ?><a href="<?php echo $atmocare_href; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>"><?php echo esc_html( $atmocare_value ); ?></a><?php else : ?><?php echo esc_html( $atmocare_value ); ?><?php endif; ?></li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="site-footer__bottom">
			<div class="site-footer__sign">
				<?php if ( $atmocare_copyright ) : ?>
					<p><?php echo esc_html( $atmocare_copyright ); ?></p>
				<?php endif; ?>
			</div>
			<?php if ( $atmocare_legal ) : ?>
				<ul class="legal-links"><?php atmocare_menu_list( 'legal' ); ?></ul>
			<?php endif; ?>
			<?php if ( $atmocare_credit_img && $atmocare_credit_link ) : ?>
				<a class="site-footer__credit" <?php echo atmocare_link_attrs( $atmocare_credit_link ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo $atmocare_credit_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<?php endif; ?>
		</div>
	</div>
</footer>

<?php
if ( atmocare_is_visible( 'float_visible', 'option' ) ) :
	$atmocare_wa    = preg_replace( '/[^0-9]/', '', atmocare_text( 'whatsapp_number', 'option' ) );
	$atmocare_mail  = atmocare_text( 'contact_email', 'option' );
	$atmocare_count = ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
	?>
	<div class="float-actions" role="group" data-float aria-label="<?php esc_attr_e( 'Quick contact', 'atmocare' ); ?>">
		<button class="float-actions__btn float-actions__toggle" type="button" aria-expanded="false" aria-label="<?php esc_attr_e( 'Quick contact', 'atmocare' ); ?>" data-float-toggle><?php echo atmocare_icon( 'i-plus' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
		<?php if ( $atmocare_wa ) : ?>
			<a class="float-actions__btn float-actions__btn--wa" href="<?php echo esc_url( 'https://api.whatsapp.com/send?phone=' . $atmocare_wa ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Chat on WhatsApp', 'atmocare' ); ?>"><?php echo atmocare_icon( 'i-whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		<?php endif; ?>
		<?php if ( $atmocare_mail && is_email( $atmocare_mail ) ) : ?>
			<a class="float-actions__btn" href="<?php echo esc_url( 'mailto:' . $atmocare_mail, array( 'mailto' ) ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: email */ __( 'Email %s', 'atmocare' ), $atmocare_mail ) ); ?>"><?php echo atmocare_icon( 'i-mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		<?php endif; ?>
		<?php if ( function_exists( 'wc_get_cart_url' ) ) : ?>
			<a class="float-actions__btn icon-btn--count" href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: items */ _n( 'Cart, %d item', 'Cart, %d items', $atmocare_count, 'atmocare' ), $atmocare_count ) ); ?>" data-cart-link><?php echo atmocare_icon( 'i-bag' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php get_template_part( 'template-parts/header/cart-count', null, array( 'count' => $atmocare_count ) ); ?></a>
		<?php endif; ?>
	</div>
<?php endif; ?>

<div class="toast" role="status" aria-live="polite" data-toast></div>

<?php wp_footer(); ?>
</body>
</html>
