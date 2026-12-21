<?php
/**
 * One-time: removes the empty "acf/…" section blocks that pages saved on 21 December 2026 still carry in their content.
 * Only those markers go; field values live in the page's fields, and any other content is kept.
 * Run: wp eval-file scripts/content/remove-section-blocks.php [write]
 */
foreach ( get_pages() as $p ) {
	$new = trim( (string) preg_replace( '~<!-- wp:acf/(?:page-banner|home|about|clients|contact|legal|blog-page|scent-contracting|project)-[a-z-]+ .*?/-->\s*~s', '', $p->post_content ) );
	if ( $new === trim( $p->post_content ) ) {
		continue;
	}
	if ( 'write' === ( $args[0] ?? '' ) ) {
		wp_update_post( wp_slash( array( 'ID' => $p->ID, 'post_content' => $new ) ) );
	}
	echo "#{$p->ID} {$p->post_name}: ", strlen( $p->post_content ), ' to ', strlen( $new ), " characters\n";
}
