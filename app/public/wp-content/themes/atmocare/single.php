<?php
/**
 * Single article: hero (breadcrumb, date, title, cover photo), article body, pager, facts aside, related articles, closing banner.
 * Labels, buttons and the closing banner come from the Blog page's fields.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

get_header();
$atmocare_blog = (int) get_option( 'page_for_posts' );
while ( have_posts() ) :
	the_post();
	$atmocare_cat = get_the_category();
	$atmocare_cat = $atmocare_cat ? $atmocare_cat[0] : null;
	?>
	<main id="main">
		<section class="post-hero section--tint" aria-labelledby="post-title">
			<div class="container post-hero__grid">
				<div class="post-hero__intro">
					<nav class="breadcrumb breadcrumb--dark" aria-label="<?php esc_attr_e( 'Breadcrumb', 'atmocare' ); ?>">
						<ol>
							<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'atmocare' ); ?></a></li>
							<?php if ( $atmocare_blog ) : ?>
								<li><a href="<?php echo esc_url( get_permalink( $atmocare_blog ) ); ?>"><?php echo esc_html( get_the_title( $atmocare_blog ) ); ?></a></li>
							<?php endif; ?>
							<li aria-current="page"><?php the_title(); ?></li>
						</ol>
					</nav>
					<div class="post-hero__meta">
						<time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time>
					</div>
					<h1 class="post-hero__title" id="post-title"><?php the_title(); ?></h1>
				</div>
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="post-hero__media">
						<?php the_post_thumbnail( 'large', array( 'alt' => '', 'fetchpriority' => 'high', 'loading' => 'eager', 'sizes' => '(max-width: 64rem) 100vw, 34rem' ) ); ?>
					</figure>
				<?php endif; ?>
			</div>
		</section>

		<section class="section post">
			<div class="container post__grid">
				<div class="post__main">
					<article class="prose" aria-labelledby="post-title">
						<?php the_content(); ?>
					</article>
					<?php
					$atmocare_newer = get_next_post();
					$atmocare_older = get_previous_post();
					if ( $atmocare_newer || $atmocare_older ) :
						?>
						<nav class="post-pager" aria-label="<?php esc_attr_e( 'More articles', 'atmocare' ); ?>">
							<?php if ( $atmocare_newer ) : ?>
								<a class="post-pager__link" href="<?php echo esc_url( get_permalink( $atmocare_newer ) ); ?>"><span class="post-pager__label"><?php echo atmocare_icon( 'i-arrow', 'icon icon--sm flip' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Newer article', 'atmocare' ); ?></span><span class="post-pager__title"><?php echo esc_html( get_the_title( $atmocare_newer ) ); ?></span></a>
							<?php endif; ?>
							<?php if ( $atmocare_older ) : ?>
								<a class="post-pager__link post-pager__link--next" href="<?php echo esc_url( get_permalink( $atmocare_older ) ); ?>"><span class="post-pager__label"><?php esc_html_e( 'Older article', 'atmocare' ); ?> <?php echo atmocare_icon( 'i-arrow', 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><span class="post-pager__title"><?php echo esc_html( get_the_title( $atmocare_older ) ); ?></span></a>
							<?php endif; ?>
						</nav>
					<?php endif; ?>
				</div>
				<aside class="post__aside" aria-label="<?php esc_attr_e( 'About this article', 'atmocare' ); ?>">
					<dl class="post__facts">
						<div><dt><?php esc_html_e( 'Published', 'atmocare' ); ?></dt><dd><time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time></dd></div>
						<?php if ( $atmocare_cat ) : ?>
							<div><dt><?php esc_html_e( 'Topic', 'atmocare' ); ?></dt><dd><?php echo esc_html( $atmocare_cat->name ); ?></dd></div>
						<?php endif; ?>
						<?php $atmocare_author = atmocare_text( 'post_author_label', $atmocare_blog ); ?>
						<?php if ( $atmocare_author ) : ?>
							<div><dt><?php esc_html_e( 'Written by', 'atmocare' ); ?></dt><dd><?php echo esc_html( $atmocare_author ); ?></dd></div>
						<?php endif; ?>
					</dl>
					<?php atmocare_button( atmocare_field( 'post_shop_button', $atmocare_blog ), 'btn btn--primary' ); ?>
					<?php if ( $atmocare_blog ) : ?>
						<a class="link-arrow" href="<?php echo esc_url( get_permalink( $atmocare_blog ) ); ?>"><?php echo atmocare_icon( 'i-arrow', 'icon icon--sm flip' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'All articles', 'atmocare' ); ?></a>
					<?php endif; ?>
				</aside>
			</div>
		</section>

		<?php
		// Related: same topic first, then the newest others.
		if ( atmocare_is_visible( 'related_visible', $atmocare_blog ) ) :
			$atmocare_related = array();
			if ( $atmocare_cat ) {
				$atmocare_related = get_posts( array( 'category__in' => array( $atmocare_cat->term_id ), 'post__not_in' => array( get_the_ID() ), 'numberposts' => 3, 'fields' => 'ids' ) );
			}
			if ( count( $atmocare_related ) < 3 ) {
				$atmocare_related = array_merge( $atmocare_related, get_posts( array( 'post__not_in' => array_merge( array( get_the_ID() ), $atmocare_related ), 'numberposts' => 3 - count( $atmocare_related ), 'fields' => 'ids' ) ) );
			}
			if ( $atmocare_related ) :
				$atmocare_rq = new WP_Query( array( 'post__in' => $atmocare_related, 'orderby' => 'post__in', 'posts_per_page' => 3, 'no_found_rows' => true, 'ignore_sticky_posts' => true ) );
				?>
				<section class="section section--tint" id="related" aria-labelledby="related-title">
					<div class="container">
						<div class="split-heading split-heading--plain reveal">
							<?php
							atmocare_section_heading( 'related', 'related-title', '', $atmocare_blog );
							atmocare_button( atmocare_field( 'related_button', $atmocare_blog ), 'btn btn--ghost' );
							?>
						</div>
						<div class="stories" role="region" tabindex="0" aria-label="<?php esc_attr_e( 'Related articles, scroll horizontally', 'atmocare' ); ?>">
							<?php
							while ( $atmocare_rq->have_posts() ) :
								$atmocare_rq->the_post();
								get_template_part( 'template-parts/components/story-card' );
							endwhile;
							wp_reset_postdata();
							?>
						</div>
					</div>
				</section>
				<?php
			endif;
		endif;

		get_template_part( 'template-parts/sections/cta', null, array( 'post_id' => $atmocare_blog ) );
		?>
	</main>
	<?php
endwhile;
get_footer();
