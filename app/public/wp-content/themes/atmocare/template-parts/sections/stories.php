<?php
/**
 * Article cards (photo with title and Read More laid over it): chosen posts, or the newest three.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$atmocare_pid = $args['post_id'] ?? false;
if ( ! atmocare_is_visible( 'blog_visible', $atmocare_pid ) ) {
	return;
}
$atmocare_ids   = array_filter( array_map( 'intval', (array) atmocare_field( 'blog_posts', $atmocare_pid ) ) );
$atmocare_query = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $atmocare_ids ? count( $atmocare_ids ) : 3,
		'post__in'            => $atmocare_ids,
		'orderby'             => $atmocare_ids ? 'post__in' : 'date',
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
if ( ! $atmocare_query->have_posts() ) {
	return;
}
?>
<section class="section" id="blog" aria-labelledby="blog-title">
	<div class="container">
		<div class="split-heading split-heading--plain reveal">
			<?php
			atmocare_section_heading( 'blog', 'blog-title', '', $atmocare_pid );
			atmocare_button( atmocare_field( 'blog_button', $atmocare_pid ), 'btn btn--ghost' );
			?>
		</div>
		<div class="stories" role="region" tabindex="0" aria-label="<?php esc_attr_e( 'Articles, scroll horizontally', 'atmocare' ); ?>">
			<?php
			while ( $atmocare_query->have_posts() ) :
				$atmocare_query->the_post();
				get_template_part( 'template-parts/components/story-card' );
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
