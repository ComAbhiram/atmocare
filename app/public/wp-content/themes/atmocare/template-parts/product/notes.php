<?php
/** Optional, independent fragrance tiers. @package Atmocare */
defined( 'ABSPATH' ) || exit;
if ( ! atmocare_is_visible( 'fragrance_notes_visible' ) ) {
	return;
}
$tiers = array();
foreach ( array( 'top' => __( 'Top Notes', 'atmocare' ), 'heart' => __( 'Heart Notes', 'atmocare' ), 'base' => __( 'Base Notes', 'atmocare' ) ) as $key => $label ) {
	$rows = atmocare_product_rows( 'fragrance_' . $key, array( 'note_name', 'note_image' ) );
	if ( $rows ) {
		$tiers[] = array( 'label' => $label, 'rows' => $rows );
	}
}
if ( ! $tiers ) {
	return;
}
?>
<div class="pd-notes" aria-labelledby="notes-title">
	<h2 class="pd-notes__title" id="notes-title"><?php esc_html_e( 'Fragrance Notes', 'atmocare' ); ?></h2>
	<?php foreach ( $tiers as $index => $tier ) : ?>
		<details class="pd-notes__acc" name="pd-notes"<?php echo 0 === $index ? ' open' : ''; ?>>
			<summary class="pd-notes__head"><?php echo esc_html( $tier['label'] ); ?><span class="pd-notes__toggle" aria-hidden="true"></span></summary>
			<ul class="pd-notes__list">
				<?php foreach ( $tier['rows'] as $row ) : $image = atmocare_image( $row['note_image'] ?? 0, 'thumbnail', array( 'alt' => '', 'loading' => 'lazy' ) ); ?>
					<li class="pd-note<?php echo $image ? ' pd-note--photo' : ''; ?>">
						<span class="pd-note__img"><?php echo $image ?: atmocare_icon( 'i-leaf', 'icon pd-note__placeholder' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme helpers. ?></span>
						<?php if ( ! empty( $row['note_name'] ) ) : ?><span class="pd-note__name"><?php echo esc_html( $row['note_name'] ); ?></span><?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</details>
	<?php endforeach; ?>
</div>
