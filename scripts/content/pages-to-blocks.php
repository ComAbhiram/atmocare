<?php
/**
 * Turn plain-HTML page content (policies: headings, paragraphs, lists) into native blocks, so the block editor does not
 * show it as one "Classic" block. Existing blocks are kept as they are; a page with any other tag at the top level is left alone.
 * Run: bash scripts/wp.sh eval-file scripts/content/pages-to-blocks.php        (dry run)
 *      bash scripts/wp.sh eval-file scripts/content/pages-to-blocks.php write
 */

defined( 'WP_CLI' ) || exit;

$convert = static function ( string $html ): ?string {
	$doc = new DOMDocument();
	libxml_use_internal_errors( true );
	$doc->loadHTML( '<?xml encoding="utf-8"?><body>' . $html . '</body>', LIBXML_HTML_NODEFDTD );
	libxml_clear_errors();
	$inner = static fn( DOMNode $n ): string => trim( implode( '', array_map( static fn( $c ) => $doc->saveHTML( $c ), iterator_to_array( $n->childNodes ) ) ) );
	$out   = array();
	foreach ( $doc->getElementsByTagName( 'body' )->item( 0 )->childNodes as $node ) {
		if ( XML_TEXT_NODE === $node->nodeType && '' === trim( $node->textContent ) ) {
			continue;
		}
		$tag = $node->nodeName;
		if ( $node instanceof DOMElement && $node->attributes->length ) {
			return null;
		}
		if ( 'p' === $tag ) {
			$out[] = "<!-- wp:paragraph -->\n<p>" . $inner( $node ) . "</p>\n<!-- /wp:paragraph -->";
		} elseif ( preg_match( '/^h([2-6])$/', $tag, $m ) ) {
			$out[] = '<!-- wp:heading' . ( '2' === $m[1] ? '' : ' {"level":' . $m[1] . '}' ) . " -->\n<{$tag} class=\"wp-block-heading\">" . $inner( $node ) . "</{$tag}>\n<!-- /wp:heading -->";
		} elseif ( 'ul' === $tag || 'ol' === $tag ) {
			$items = array();
			foreach ( $node->childNodes as $li ) {
				if ( $li instanceof DOMElement ) {
					if ( 'li' !== $li->nodeName || $li->getElementsByTagName( 'ul' )->length || $li->getElementsByTagName( 'ol' )->length ) {
						return null;
					}
					$items[] = "<!-- wp:list-item -->\n<li>" . $inner( $li ) . "</li>\n<!-- /wp:list-item -->";
				}
			}
			$out[] = '<!-- wp:list' . ( 'ol' === $tag ? ' {"ordered":true}' : '' ) . " -->\n<{$tag} class=\"wp-block-list\">" . implode( "\n\n", $items ) . "</{$tag}>\n<!-- /wp:list -->";
		} elseif ( 'dl' === $tag ) { // The contact details list has no native block.
			$out[] = "<!-- wp:html -->\n" . $doc->saveHTML( $node ) . "\n<!-- /wp:html -->";
		} else {
			return null;
		}
	}
	return implode( "\n\n", $out );
};
$words = static fn( string $html ): string => preg_replace( '/\s+/u', '', html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES, 'UTF-8' ) );

foreach ( get_posts( array( 'post_type' => 'page', 'post_status' => 'any', 'numberposts' => -1 ) ) as $p ) {
	$parts = array_filter( parse_blocks( $p->post_content ), static fn( $b ) => $b['blockName'] || '' !== trim( $b['innerHTML'] ) );
	if ( ! array_filter( $parts, static fn( $b ) => ! $b['blockName'] ) ) {
		continue; // Empty, or blocks only.
	}
	$parts = array_map( static fn( $b ) => $b['blockName'] ? serialize_block( $b ) : $convert( $b['innerHTML'] ), $parts );
	$new   = in_array( null, $parts, true ) ? null : implode( "\n\n", $parts );
	if ( null === $new || $words( $new ) !== $words( $p->post_content ) ) {
		WP_CLI::warning( "#{$p->ID} {$p->post_name}: left as it is (other markup)." );
		continue;
	}
	if ( 'write' === ( $args[0] ?? '' ) ) {
		wp_update_post( wp_slash( array( 'ID' => $p->ID, 'post_content' => $new ) ) );
	}
	WP_CLI::log( "#{$p->ID} {$p->post_name}: " . substr_count( $new, '<!-- wp:' ) . ' blocks' );
}
