<?php
/**
 * Home page and Shared Sections prefill from index.html. Fields are written only when never saved (editor changes survive).
 * Content flagged as mock in the HTML is NOT imported: invented names on the video testimonials, stock
 * headshots presented as the real reviewers (see docs/PENDING_DECISIONS.md).
 * Run: bash scripts/wp.sh eval-file scripts/import/04-home.php
 */

defined( 'WP_CLI' ) || exit;
require __DIR__ . '/lib.php';

$x    = atmo_xpath( 'index.html' );
$home = (int) get_option( 'page_on_front' );
$c    = 'atmo_cls';

// Hero.
$hero   = atmo_node( $x, '//section[' . $c( 'hero' ) . ']' );
$slides = array();
foreach ( $x->query( './/img[' . $c( 'hero__banner' ) . ']', $hero ) as $img ) {
	preg_match( '/object-position:\s*([\d%]+ [\d%]+)/', $img->getAttribute( 'style' ), $m );
	$slides[] = array(
		'image'        => atmo_media( $img->getAttribute( 'src' ) ),
		'image_mobile' => '',
		'label'        => html_entity_decode( $img->getAttribute( 'data-label' ) ),
		'focus'        => $m[1] ?? '',
	);
}
atmo_field( 'hero_slides', $slides, $home );
atmo_field( 'hero_eyebrow', atmo_text( $x, './/*[' . $c( 'hero__eyebrow' ) . ']', $hero ), $home );
atmo_field( 'hero_title', atmo_text( $x, './/h1', $hero ), $home );
atmo_field( 'hero_text', atmo_text( $x, './/*[' . $c( 'hero__text' ) . ']', $hero ), $home );
$btns = $x->query( './/a[' . $c( 'btn' ) . ']', $hero );
atmo_field( 'hero_button_primary', atmo_link( $btns->item( 0 ) ), $home );
atmo_field( 'hero_button_secondary', atmo_link( $btns->item( 1 ) ), $home );

// Heading helper for a section element.
$heading = function ( string $prefix, ?DOMElement $s ) use ( $x, $c, $home ) {
	atmo_field( "{$prefix}_eyebrow", atmo_text( $x, './/*[' . $c( 'section-heading__eyebrow' ) . ']', $s ), $home );
	atmo_field( "{$prefix}_title", atmo_text( $x, './/h2', $s ), $home );
	$text = atmo_text( $x, './/*[' . $c( 'section-heading__text' ) . ' or ' . $c( 'split-heading__text' ) . ']', $s );
	if ( '' !== $text ) {
		atmo_field( "{$prefix}_text", $text, $home );
	}
};

// Our products.
$s = atmo_node( $x, '//section[@id="products"]' );
$heading( 'products', $s );
$cards = array();
foreach ( $x->query( './/a[' . $c( 'cat-card' ) . ']', $s ) as $a ) {
	$cards[] = array(
		'image' => atmo_media( atmo_node( $x, './/img', $a )->getAttribute( 'src' ) ),
		'title' => atmo_text( $x, './/h3', $a ),
		'text'  => atmo_text( $x, './/*[' . $c( 'cat-card__label' ) . ']', $a ),
		'link'  => array( 'url' => atmo_url( $a->getAttribute( 'href' ) ), 'title' => atmo_text( $x, './/*[' . $c( 'cat-card__btn' ) . ']', $a ), 'target' => '' ),
	);
}
atmo_field( 'products_cards', $cards, $home );

// Best sellers: the HTML's products, in order (drafts stay hidden until published).
$s = atmo_node( $x, '//section[@id="best-sellers"]' );
$heading( 'best', $s );
$ids = array();
foreach ( $x->query( './/h3[' . $c( 'shop-card__title' ) . ']/a', $s ) as $a ) {
	$ids[] = atmo_product_id( $a->getAttribute( 'href' ) );
}
atmo_field( 'best_products', array_values( array_filter( $ids ) ), $home );

// Promo.
$s = atmo_node( $x, '//section[' . $c( 'promo-wrap' ) . ']' );
$img = atmo_node( $x, './/img', $s );
atmo_field( 'promo_image', atmo_media( $img->getAttribute( 'src' ), $img->getAttribute( 'alt' ) ), $home );
atmo_field( 'promo_title', atmo_text( $x, './/h2', $s ), $home );
atmo_field( 'promo_text', atmo_text( $x, './/*[' . $c( 'promo__text' ) . ']', $s ), $home );
$btns = $x->query( './/a[' . $c( 'btn' ) . ']', $s );
atmo_field( 'promo_button_primary', atmo_link( $btns->item( 0 ) ), $home );
atmo_field( 'promo_button_secondary', atmo_link( $btns->item( 1 ) ), $home );

// Featured.
$s = atmo_node( $x, '//section[@id="featured"]' );
$heading( 'featured', $s );
atmo_field( 'featured_button', atmo_link( atmo_node( $x, './/a[' . $c( 'btn' ) . ']', $s ) ), $home );
$rows = array();
foreach ( $x->query( './/article[' . $c( 'shop-card' ) . ']', $s ) as $card ) {
	$img    = atmo_node( $x, './/img', $card );
	$rows[] = array(
		'product' => atmo_product_id( atmo_node( $x, './/h3/a', $card )->getAttribute( 'href' ) ),
		'image'   => atmo_media( $img->getAttribute( 'src' ), $img->getAttribute( 'alt' ) ),
	);
}
atmo_field( 'featured_items', array_values( array_filter( $rows, fn( $r ) => $r['product'] ) ), $home );

// About.
$s = atmo_node( $x, '//section[@id="about"]' );
$heading( 'about', $s );
atmo_field( 'about_body', atmo_text( $x, './/*[' . $c( 'about__text' ) . ']', $s ), $home );
atmo_field( 'about_button', atmo_link( atmo_node( $x, './/a[' . $c( 'btn' ) . ']', $s ) ), $home );
$video = atmo_node( $x, './/video', $s );
atmo_field( 'about_video', atmo_media( $video->getAttribute( 'src' ) ), $home );
atmo_field( 'about_poster', atmo_media( $video->getAttribute( 'poster' ) ), $home );
atmo_field( 'about_media_label', $video->getAttribute( 'aria-label' ), $home );
atmo_field( 'about_stat_number', trim( atmo_node( $x, './/*[' . $c( 'about__stat-num' ) . ']', $s )->firstChild->textContent ), $home );
atmo_field( 'about_stat_suffix', atmo_text( $x, './/*[' . $c( 'about__stat-plus' ) . ']', $s ), $home );
atmo_field( 'about_stat_unit', atmo_text( $x, './/*[' . $c( 'about__stat-unit' ) . ']', $s ), $home );
atmo_field( 'about_stat_ring', atmo_text( $x, './/*[local-name()="textpath" or local-name()="textPath"]', $s ), $home );
atmo_field( 'about_stat_label', atmo_text( $x, './/*[' . $c( 'about__stat' ) . ']/*[' . $c( 'visually-hidden' ) . ']', $s ), $home );

// Why choose (the visible panel row).
$s = atmo_node( $x, '//section[@id="why"]' );
$heading( 'why', $s );
$rows = array();
foreach ( $x->query( './/li[' . $c( 'why-panel' ) . ']', $s ) as $li ) {
	preg_match( '#icons/(why-[a-z]+)\.svg#', atmo_node( $x, './/*[' . $c( 'why-panel__icon' ) . ']/img', $li )->getAttribute( 'src' ), $m );
	$rows[] = array(
		'image' => atmo_media( atmo_node( $x, './/img[' . $c( 'why-panel__img' ) . ']', $li )->getAttribute( 'src' ) ),
		'icon'  => $m[1] ?? '',
		'title' => atmo_text( $x, './/h3', $li ),
		'text'  => atmo_text( $x, './/p', $li ),
	);
}
atmo_field( 'why_items', $rows, $home );

// Recipients.
$s = atmo_node( $x, '//section[' . $c( 'recipients' ) . ']' );
$h2 = atmo_node( $x, './/h2', $s );
atmo_field( 'recipients_highlight', atmo_text( $x, './/span', $h2 ), $home );
atmo_field( 'recipients_title', trim( $h2->firstChild->textContent ), $home );
atmo_field( 'recipients_text', atmo_text( $x, './/p', $s ), $home );
$rows = array();
foreach ( $x->query( './/ul[' . $c( 'marquee__group' ) . '][1]/li', $s ) as $li ) {
	$rows[] = array( 'icon' => ltrim( atmo_node( $x, './/*[local-name()="use"]', $li )->getAttribute( 'href' ), '#' ), 'label' => trim( $li->textContent ) );
}
atmo_field( 'recipients_items', $rows, $home );

// Shared Sections: testimonials.
$s = atmo_node( $x, '//section[@id="testimonials"]' );
atmo_field( 'testimonials_eyebrow', atmo_text( $x, './/*[' . $c( 'section-heading__eyebrow' ) . ']', $s ), 'option' );
atmo_field( 'testimonials_title', atmo_text( $x, './/h2', $s ), 'option' );
atmo_field( 'testimonials_text', atmo_text( $x, './/*[' . $c( 'testi-head__text' ) . ']', $s ), 'option' );
$tiles = array();
foreach ( $x->query( './/*[@data-testi-track]/*', $s ) as $el ) {
	$img   = atmo_node( $x, './img', $el );
	$focus = $img && preg_match( '/object-position:\s*([\d%]+ [\d%]+)/', $img->getAttribute( 'style' ), $m ) ? $m[1] : '';
	if ( str_contains( $el->getAttribute( 'class' ), 'testi-quote' ) ) {
		$by      = atmo_node( $x, './/figcaption', $el );
		$avatar  = atmo_node( $x, './/img', $by );
		$tiles[] = array( 'type' => 'quote', 'quote' => atmo_text( $x, './/blockquote', $el ), 'name' => atmo_text( $x, './/strong', $by ), 'role' => atmo_text( $x, './/strong/following-sibling::span', $by ), 'avatar' => $avatar ? atmo_media( $avatar->getAttribute( 'src' ) ) : '' );
	} elseif ( str_contains( $el->getAttribute( 'class' ), 'testi-tile--video' ) ) {
		$video   = atmo_node( $x, './video', $el );
		$by      = atmo_node( $x, './/*[' . $c( 'testi-tile__by' ) . ']', $el );
		$avatar  = $by ? atmo_node( $x, './/img', $by ) : null;
		// Names, roles and photos as written in the approved HTML (owner approved, 2026-12-17).
		$tiles[] = array(
			'type'   => 'video',
			'video'  => $video ? atmo_media( $video->getAttribute( 'src' ) ) : '',
			'image'  => $img ? atmo_media( $img->getAttribute( 'src' ) ) : '',
			'focus'  => $focus,
			'name'   => $by ? atmo_text( $x, './/strong', $by ) : '',
			'role'   => $by ? atmo_text( $x, './/strong/following-sibling::span', $by ) : '',
			'avatar' => $avatar ? atmo_media( $avatar->getAttribute( 'src' ) ) : '',
		);
	} else {
		$tiles[] = array( 'type' => 'photo', 'image' => $img ? atmo_media( $img->getAttribute( 'src' ) ) : '', 'focus' => $focus );
	}
}
atmo_field( 'testimonials_tiles', $tiles, 'option' );

// Shared Sections: client logos.
$s = atmo_node( $x, '//section[@id="clients"]' );
atmo_field( 'clients_eyebrow', atmo_text( $x, './/*[' . $c( 'section-heading__eyebrow' ) . ']', $s ), 'option' );
atmo_field( 'clients_title', atmo_text( $x, './/h2', $s ), 'option' );
$logos = array();
foreach ( $x->query( './/li[' . $c( 'coverflow__item' ) . ']/img', $s ) as $img ) {
	$logos[] = atmo_media( $img->getAttribute( 'src' ) );
}
atmo_field( 'clients_logos', array_values( array_filter( $logos ) ), 'option' );

// Articles (posts come from the blog importer; the section shows the newest three by default).
$s = atmo_node( $x, '//section[@id="blog"]' );
$heading( 'blog', $s );
atmo_field( 'blog_button', atmo_link( atmo_node( $x, './/a[' . $c( 'btn' ) . ']', $s ) ), $home );
$ids = array();
foreach ( $x->query( './/h3[' . $c( 'story__title' ) . ']/a', $s ) as $a ) {
	$post = get_page_by_path( sanitize_title( wp_parse_args( wp_parse_url( $a->getAttribute( 'href' ), PHP_URL_QUERY ) )['slug'] ?? '' ), OBJECT, 'post' );
	if ( $post ) {
		$ids[] = $post->ID;
	}
}
atmo_field( 'blog_posts', $ids, $home );

atmo_cta( $x, $home );

WP_CLI::success( 'Home page and shared sections prefilled.' );
