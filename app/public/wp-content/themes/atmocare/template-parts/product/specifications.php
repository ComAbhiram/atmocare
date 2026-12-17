<?php
/** Optional specification rows. @package Atmocare */
defined( 'ABSPATH' ) || exit;
$rows = atmocare_product_rows( 'specifications', array( 'spec_label', 'spec_value' ) );
if ( ! $rows ) {
	return;
}
?>
<dl class="pd-specs__list">
	<?php foreach ( $rows as $row ) : ?>
		<div class="pd-specs__row"><dt><?php echo esc_html( $row['spec_label'] ?? '' ); ?></dt><dd><?php echo esc_html( $row['spec_value'] ?? '' ); ?></dd></div>
	<?php endforeach; ?>
</dl>
