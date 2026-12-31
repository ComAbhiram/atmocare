<?php
/**
 * Home: frequently asked questions. Closed answers stay in the page HTML (native details element).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$atmocare_pid   = $args['post_id'] ?? false;
$atmocare_items = array_filter( (array) atmocare_field( 'faq_items', $atmocare_pid ), fn( $i ) => ! empty( $i['question'] ) && ! empty( $i['answer'] ) );
if ( ! atmocare_is_visible( 'faq_visible', $atmocare_pid ) || ! $atmocare_items ) {
	return;
}
?>
<section class="section section--flush-top" id="faq" aria-label="<?php echo esc_attr( atmocare_text( 'faq_title', $atmocare_pid ) ?: __( 'Frequently Asked Questions', 'atmocare' ) ); ?>">
	<div class="container">
		<?php atmocare_section_heading( 'faq', 'faq-title', 'section-heading--center reveal', $atmocare_pid ); ?>
		<div class="faq reveal">
			<?php foreach ( $atmocare_items as $atmocare_item ) : ?>
				<details class="faq__item">
					<summary class="faq__question"><h3><?php echo esc_html( $atmocare_item['question'] ); ?></h3></summary>
					<p class="faq__answer"><?php echo esc_html( $atmocare_item['answer'] ); ?></p>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
