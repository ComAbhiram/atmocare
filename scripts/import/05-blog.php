<?php
/**
 * Blog: the 18 articles of blog-data.js (copied from atmocare.com) as posts, their topic as the category,
 * the card photo as the featured image; Blog page fields from blog.html / blog-detail.html. Trashes WordPress's sample post.
 * Run: bash scripts/wp.sh eval-file scripts/import/05-blog.php
 */

defined( 'WP_CLI' ) || exit;
require __DIR__ . '/lib.php';

$js    = file_get_contents( ATMO_SRC . 'assets/js/blog-data.js' );
$json  = substr( $js, strpos( $js, '[' ), strrpos( $js, ']' ) - strpos( $js, '[' ) + 1 );
$posts = json_decode( $json, true );
if ( ! is_array( $posts ) ) {
	WP_CLI::error( 'Could not parse blog-data.js' );
}

$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
if ( $hello ) {
	wp_trash_post( $hello->ID );
}
update_option( 'posts_per_page', 9 );

foreach ( $posts as $p ) {
	$body = preg_replace_callback( '/href="([^"]+)"/', fn( $m ) => 'href="' . esc_url( atmo_url( $m[1] ) ) . '"', $p['body'] );
	$body = preg_replace_callback(
		'/<img[^>]+src="([^"]+)"[^>]*>/',
		function ( $m ) {
			$id = atmo_media( $m[1] );
			return $id ? wp_get_attachment_image( $id, 'large' ) : '';
		},
		$body
	);
	$cat      = term_exists( $p['tag'], 'category' ) ?: wp_insert_term( $p['tag'], 'category' );
	$existing = get_page_by_path( $p['slug'], OBJECT, 'post' );
	$data     = array(
		'post_type'     => 'post',
		'post_name'     => $p['slug'],
		'post_title'    => $p['title'],
		'post_excerpt'  => $p['excerpt'],
		'post_date'     => $p['date'] . ' 09:00:00',
		'post_status'   => 'publish',
		'post_category' => array( (int) $cat['term_id'] ),
	);
	if ( $existing ) {
		$id = $existing->ID; // Keep editor changes: only fill what is missing.
	} else {
		$data['post_content'] = $body;
		$id                   = wp_insert_post( $data );
	}
	if ( ! get_post_thumbnail_id( $id ) ) {
		set_post_thumbnail( $id, atmo_media( $p['cover'] ) );
	}
	WP_CLI::log( "{$p['slug']} #{$id}" );
}


// Blog page fields.
$blog = (int) get_option( 'page_for_posts' );
$x    = atmo_xpath( 'blog.html' );
$img  = atmo_node( $x, '//img[' . atmo_cls( 'page-hero__img' ) . ']' );
atmo_field( 'banner_image', atmo_media( $img->getAttribute( 'src' ) ), $blog );
atmo_field( 'banner_title', atmo_text( $x, '//h1' ), $blog );
atmo_field( 'articles_eyebrow', atmo_text( $x, '//section[@id="articles"]//*[' . atmo_cls( 'section-heading__eyebrow' ) . ']' ), $blog );
atmo_field( 'articles_title', atmo_text( $x, '//section[@id="articles"]//h2' ), $blog );
atmo_field( 'more_label', atmo_text( $x, '//*[@data-blog-more]' ), $blog );
atmo_cta( $x, $blog );

$d = atmo_xpath( 'blog-detail.html' );
atmo_field( 'post_shop_button', atmo_link( atmo_node( $d, '//aside//a[' . atmo_cls( 'btn' ) . ']' ) ), $blog );
atmo_field( 'post_author_label', atmo_text( $d, '//dl[' . atmo_cls( 'post__facts' ) . ']/div[3]/dd' ), $blog );
atmo_field( 'related_eyebrow', atmo_text( $d, '//section[@id="related"]//*[' . atmo_cls( 'section-heading__eyebrow' ) . ']' ), $blog );
atmo_field( 'related_title', atmo_text( $d, '//section[@id="related"]//h2' ), $blog );
atmo_field( 'related_button', atmo_link( atmo_node( $d, '//section[@id="related"]//a[' . atmo_cls( 'btn' ) . ']' ) ), $blog );

WP_CLI::success( count( $posts ) . ' articles.' );
