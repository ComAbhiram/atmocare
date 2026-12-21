<?php
/**
 * Blog page: article cards of the main query with pagination ("Load More" enhances it). The editor preview lists the newest articles.
 *
 * Args: post_id (field source).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$atmocare_pid = $args['post_id'] ?? get_queried_object_id();
if ( ! atmocare_is_visible( 'articles_visible', $atmocare_pid ) ) {
	return;
}
$atmocare_query = empty( $args['preview'] ) ? $GLOBALS['wp_query'] : new WP_Query( array( 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 3 ) );
?>
<section class="section" id="articles" aria-labelledby="articles-title">
	<div class="container">
		<div class="split-heading split-heading--plain reveal">
			<?php atmocare_section_heading( 'articles', 'articles-title', '', $atmocare_pid ); ?>
			<?php if ( $atmocare_query->have_posts() ) : ?>
				<p class="split-heading__text" data-blog-status aria-live="polite">
					<?php
					$atmocare_total = (int) $atmocare_query->found_posts;
					$atmocare_shown = min( $atmocare_total, (int) get_query_var( 'posts_per_page' ) * max( 1, (int) get_query_var( 'paged' ) ) );
					/* translators: 1: articles shown so far, 2: total articles */
					echo esc_html( sprintf( __( 'Showing %1$d of %2$d articles', 'atmocare' ), $atmocare_shown, $atmocare_total ) );
					?>
				</p>
			<?php endif; ?>
		</div>

		<?php if ( $atmocare_query->have_posts() ) : ?>
			<div class="stories stories--grid" data-blog-list>
				<?php
				while ( $atmocare_query->have_posts() ) :
					$atmocare_query->the_post();
					get_template_part( 'template-parts/components/story-card' );
				endwhile;
				?>
			</div>
			<?php $atmocare_next = get_next_posts_page_link(); ?>
			<?php if ( $atmocare_next && $atmocare_query->max_num_pages > max( 1, get_query_var( 'paged' ) ) ) : ?>
				<div class="section-cta">
					<a class="btn btn--ghost" href="<?php echo esc_url( $atmocare_next ); ?>" data-blog-more><?php echo esc_html( atmocare_text( 'more_label', $atmocare_pid ) ?: __( 'Load More Articles', 'atmocare' ) ); ?></a>
				</div>
			<?php endif; ?>
		<?php else : ?>
			<p class="blog-empty"><?php esc_html_e( 'No articles yet.', 'atmocare' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
wp_reset_postdata();
