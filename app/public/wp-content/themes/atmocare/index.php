<?php
/**
 * Fallback template.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main">
	<section class="section">
		<div class="container">
			<?php if ( have_posts() ) : ?>
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article <?php post_class(); ?>>
						<h1><?php the_title(); ?></h1>
						<div class="entry-content"><?php the_content(); ?></div>
					</article>
				<?php endwhile; ?>
				<?php the_posts_pagination(); ?>
			<?php else : ?>
				<p><?php esc_html_e( 'Nothing found.', 'atmocare' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
