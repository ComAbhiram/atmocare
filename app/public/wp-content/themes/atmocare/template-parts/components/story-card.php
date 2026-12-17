<?php
/**
 * Article card (current post in the loop): photo, title link, "Read More" cue.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;
?>
<article class="story reveal">
	<?php the_post_thumbnail( 'large', array( 'alt' => '', 'loading' => 'lazy', 'sizes' => '(max-width: 36rem) 100vw, (max-width: 64rem) 54vw, 33vw' ) ); ?>
	<div class="story__body">
		<h3 class="story__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<span class="story__more" aria-hidden="true"><?php esc_html_e( 'Read More', 'atmocare' ); ?></span>
	</div>
</article>
