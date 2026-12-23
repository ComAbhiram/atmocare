<?php
/** One attribute group; options and labels come from native taxonomies. @package Atmocare */
defined( 'ABSPATH' ) || exit;
$atmocare_name = $args['name'];
$atmocare_group = $args['group'];
$atmocare_label = wc_attribute_label( $atmocare_group['taxonomy'] );
$atmocare_terms = taxonomy_exists( $atmocare_group['taxonomy'] ) ? get_terms( array( 'taxonomy' => $atmocare_group['taxonomy'], 'hide_empty' => false, 'orderby' => 'menu_order' ) ) : array();
if ( ! empty( $args['terms'] ) && ! is_wp_error( $atmocare_terms ) ) { // Only the options this category uses.
	$atmocare_terms = array_filter( $atmocare_terms, static fn( $term ) => in_array( $term->term_id, $args['terms'], true ) );
}
$atmocare_selected = atmocare_shop_state()[ $atmocare_name ];
$atmocare_tile = 'check' !== $atmocare_group['layout'];
$atmocare_icons = array( 'home', 'office', 'hotel', 'retail', 'commercial', 'car' );
?>
<details class="filter-subacc" <?php echo $atmocare_selected || in_array( $atmocare_name, array( 'coverage', 'collection' ), true ) || ! empty( $args['open'] ) ? 'open' : ''; ?>>
	<summary class="filter-sub filter-subacc__head"><?php echo esc_html( $atmocare_label ); ?><?php echo atmocare_icon( 'i-chevron', 'filter-acc__chev' ); ?></summary>
	<fieldset>
		<legend class="visually-hidden"><?php echo esc_html( $atmocare_label ); ?></legend>
		<ul class="<?php echo $atmocare_tile ? 'filter-tiles' : 'filter-group__list'; ?><?php echo 'photo' === $atmocare_group['layout'] ? ' filter-tiles--photo' : ''; ?>">
			<?php if ( ! is_wp_error( $atmocare_terms ) ) : ?>
				<?php foreach ( $atmocare_terms as $atmocare_term ) : ?>
					<?php
					$atmocare_checked = in_array( $atmocare_term->slug, $atmocare_selected, true );
					$atmocare_disabled = ! $atmocare_checked && ( ! $atmocare_term->count || ! atmocare_shop_option_available( $atmocare_name, $atmocare_term->slug ) );
					?>
					<li><label class="<?php echo $atmocare_tile ? 'filter-tile' : 'filter-check'; ?><?php echo $atmocare_disabled ? ' is-empty' : ''; ?>">
						<input type="checkbox" name="<?php echo esc_attr( $atmocare_name ); ?>[]" value="<?php echo esc_attr( $atmocare_term->slug ); ?>" <?php checked( $atmocare_checked ); ?> <?php disabled( $atmocare_disabled ); ?>>
						<?php if ( ! $atmocare_tile ) : ?>
							<span class="filter-check__box" aria-hidden="true"></span>
						<?php elseif ( 'photo' === $atmocare_group['layout'] ) : ?>
							<?php echo atmocare_image( atmocare_field( 'tile_image', 'term_' . $atmocare_term->term_id ), 'thumbnail', array( 'class' => 'filter-tile__img', 'alt' => '', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
						<?php elseif ( in_array( $atmocare_term->slug, $atmocare_icons, true ) ) : ?>
							<?php echo atmocare_icon( 'i-u-' . $atmocare_term->slug, 'filter-tile__icon' ); ?>
						<?php endif; ?>
						<span class="<?php echo $atmocare_tile ? 'filter-tile__label' : 'filter-check__label'; ?>"><?php echo esc_html( $atmocare_term->name ); ?></span>
					</label></li>
				<?php endforeach; ?>
			<?php endif; ?>
		</ul>
		<?php if ( is_wp_error( $atmocare_terms ) || ! $atmocare_terms ) : ?><p><?php esc_html_e( 'No options available.', 'atmocare' ); ?></p><?php endif; ?>
	</fieldset>
</details>
