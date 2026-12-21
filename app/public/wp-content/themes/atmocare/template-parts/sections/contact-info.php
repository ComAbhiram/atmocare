<?php
/**
 * Contact page: contact cards beside the map.
 *
 * Args: post_id (field source).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$atmocare_pid = $args['post_id'] ?? get_queried_object_id();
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
