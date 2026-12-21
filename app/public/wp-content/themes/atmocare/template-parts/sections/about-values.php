<?php
/**
 * About page: vision, mission and values.
 *
 * Args: post_id (field source).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$atmocare_pid = $args['post_id'] ?? get_queried_object_id();
?>
<?php if ( atmocare_is_visible( 'values_visible', $atmocare_pid ) && '' !== atmocare_text( 'values_title', $atmocare_pid ) ) : ?>
	<?php
	$atmocare_cards  = array(
		'vision'  => array( 'i-eye', ' purpose__card--dark' ),
		'mission' => array( 'i-target', '' ),
	);
	$atmocare_values = array_filter( (array) atmocare_field( 'values_items', $atmocare_pid ), static fn( $r ) => is_array( $r ) && '' !== trim( (string) ( $r['title'] ?? '' ) ) );
	?>
	<section class="section" id="values" aria-labelledby="values-title">
		<div class="container">
			<?php atmocare_section_heading( 'values', 'values-title', 'section-heading--center section-heading--wide reveal', $atmocare_pid, 'values__title' ); ?>
			<div class="purpose">
				<?php foreach ( $atmocare_cards as $atmocare_key => list( $atmocare_icon, $atmocare_mod ) ) : ?>
					<?php
					$atmocare_items = array_filter( array_map( static fn( $r ) => trim( (string) ( $r['text'] ?? '' ) ), (array) atmocare_field( "{$atmocare_key}_items", $atmocare_pid ) ) );
					if ( ! $atmocare_items ) {
						continue;
					}
					?>
					<article class="purpose__card<?php echo esc_attr( $atmocare_mod ); ?> reveal" aria-labelledby="<?php echo esc_attr( $atmocare_key ); ?>-title">
						<div class="purpose__head">
							<span class="purpose__icon" aria-hidden="true"><?php echo atmocare_icon( $atmocare_icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<h3 class="purpose__title" id="<?php echo esc_attr( $atmocare_key ); ?>-title"><?php echo esc_html( atmocare_text( "{$atmocare_key}_title", $atmocare_pid ) ); ?></h3>
						</div>
						<ol class="purpose__list">
							<?php foreach ( $atmocare_items as $atmocare_item ) : ?><li><?php echo esc_html( $atmocare_item ); ?></li><?php endforeach; ?>
						</ol>
					</article>
				<?php endforeach; ?>
			</div>
			<?php if ( $atmocare_values ) : ?>
				<h3 class="purpose__label reveal" id="values-list-title"><?php echo esc_html( atmocare_text( 'values_label', $atmocare_pid ) ); ?></h3>
				<ul class="values reveal" aria-labelledby="values-list-title">
					<?php foreach ( $atmocare_values as $atmocare_value ) : ?>
						<li class="value">
							<div class="value__top"><span class="value__icon" aria-hidden="true"><?php echo atmocare_icon( (string) ( $atmocare_value['icon'] ?? 'i-leaf' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></div>
							<h4 class="value__title"><?php echo esc_html( $atmocare_value['title'] ); ?></h4>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>
