<?php
/**
 * Recipients: heading and an endless sector marquee (the list is printed twice; the copy is hidden from assistive tech).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$atmocare_pid   = $args['post_id'] ?? false;
$atmocare_items = array_filter( (array) atmocare_field( 'recipients_items', $atmocare_pid ), fn( $i ) => ! empty( $i['label'] ) );
if ( ! atmocare_is_visible( 'recipients_visible', $atmocare_pid ) || ! $atmocare_items ) {
	return;
}
$atmocare_highlight = atmocare_text( 'recipients_highlight', $atmocare_pid );
$atmocare_text      = atmocare_text( 'recipients_text', $atmocare_pid );
?>
<section class="recipients" aria-labelledby="recipients-title">
	<div class="container recipients__head">
		<h2 class="recipients__title" id="recipients-title"><?php echo esc_html( atmocare_text( 'recipients_title', $atmocare_pid ) ); ?><?php echo $atmocare_highlight ? ' <span>' . esc_html( $atmocare_highlight ) . '</span>' : ''; ?></h2>
		<?php if ( $atmocare_text ) : ?>
			<p class="recipients__text"><?php echo esc_html( $atmocare_text ); ?></p>
		<?php endif; ?>
	</div>
	<div class="marquee marquee--sectors marquee--slow">
		<div class="marquee__track">
			<?php for ( $atmocare_copy = 0; $atmocare_copy < 2; $atmocare_copy++ ) : ?>
				<ul class="marquee__group"<?php echo $atmocare_copy ? ' aria-hidden="true"' : ''; ?>>
					<?php foreach ( $atmocare_items as $atmocare_item ) : ?>
						<li class="sector"><?php echo ! empty( $atmocare_item['icon'] ) ? atmocare_icon( sanitize_key( $atmocare_item['icon'] ), 'sector__icon' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $atmocare_item['label'] ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endfor; ?>
		</div>
	</div>
</section>
