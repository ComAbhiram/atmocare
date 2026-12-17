<?php
/**
 * Blog listing (posts page): banner, article cards with server-side pagination ("Load More" enhances it), closing banner.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

get_header();
$atmocare_pid = (int) get_option( 'page_for_posts' );
?>
<main id="main">
	<?php get_template_part( 'template-parts/sections/page-hero', null, array( 'post_id' => $atmocare_pid, 'title' => __( 'Blog', 'atmocare' ) ) ); ?>

	<section class="section" id="articles" aria-labelledby="articles-title">
		<div class="container">
			<div class="split-heading split-heading--plain reveal">
				<?php atmocare_section_heading( 'articles', 'articles-title', '', $atmocare_pid ); ?>
				<?php if ( have_posts() ) : ?>
					<p class="split-heading__text" data-blog-status aria-live="polite">
						<?php
						$atmocare_total = (int) $GLOBALS['wp_query']->found_posts;
						$atmocare_shown = min( $atmocare_total, (int) get_query_var( 'posts_per_page' ) * max( 1, (int) get_query_var( 'paged' ) ) );
						/* translators: 1: articles shown so far, 2: total articles */
						echo esc_html( sprintf( __( 'Showing %1$d of %2$d articles', 'atmocare' ), $atmocare_shown, $atmocare_total ) );
						?>
					</p>
				<?php endif; ?>
			</div>

			<?php if ( have_posts() ) : ?>
				<div class="stories stories--grid" data-blog-list>
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/components/story-card' );
					endwhile;
					?>
				</div>
				<?php $atmocare_next = get_next_posts_page_link(); ?>
				<?php if ( $atmocare_next && $GLOBALS['wp_query']->max_num_pages > max( 1, get_query_var( 'paged' ) ) ) : ?>
					<div class="section-cta">
						<a class="btn btn--ghost" href="<?php echo esc_url( $atmocare_next ); ?>" data-blog-more><?php echo esc_html( atmocare_text( 'more_label', $atmocare_pid ) ?: __( 'Load More Articles', 'atmocare' ) ); ?></a>
					</div>
				<?php endif; ?>
			<?php else : ?>
				<p class="blog-empty"><?php esc_html_e( 'No articles yet.', 'atmocare' ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<?php get_template_part( 'template-parts/sections/cta', null, array( 'post_id' => $atmocare_pid ) ); ?>
</main>
<?php
wp_enqueue_script( 'atmocare-blog', get_theme_file_uri( 'assets/js/blog.js' ), array( 'atmocare-main' ), atmocare_asset_version( 'assets/js/blog.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
get_footer();
