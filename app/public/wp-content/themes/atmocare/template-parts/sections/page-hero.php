<?php
/**
 * Inner-page banner: photo, breadcrumb and the page heading (h1). When hidden, the h1 stays for screen readers only.
 *
 * Args: post_id (field source), title (fallback heading).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$atmocare_pid   = $args['post_id'] ?? get_queried_object_id();
$atmocare_page  = $args['page_id'] ?? $atmocare_pid; // Page behind the breadcrumb, when post_id is an editor block.
$atmocare_title = atmocare_text( 'banner_title', $atmocare_pid ) ?: ( $args['title'] ?? get_the_title( $atmocare_page ) );

if ( ! atmocare_is_visible( 'banner_visible', $atmocare_pid ) ) {
	echo '<h1 class="visually-hidden" id="page-title">' . esc_html( $atmocare_title ) . '</h1>';
	return;
}
?>
<section class="page-hero" aria-labelledby="page-title">
	<div class="page-hero__frame">
		<?php echo atmocare_image_or_default( atmocare_field( 'banner_image', $atmocare_pid ), 'full', array( 'class' => 'page-hero__img', 'alt' => '', 'fetchpriority' => 'high', 'loading' => 'eager', 'sizes' => '100vw' ), true ); ?>
		<div class="container page-hero__inner">
			<div class="page-hero__content">
				<nav class="breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'atmocare' ); ?>">
					<ol>
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'atmocare' ); ?></a></li>
						<?php foreach ( array_reverse( $atmocare_page ? get_post_ancestors( $atmocare_page ) : array() ) as $atmocare_up ) : ?>
							<li><a href="<?php echo esc_url( get_permalink( $atmocare_up ) ); ?>"><?php echo esc_html( get_the_title( $atmocare_up ) ); ?></a></li>
						<?php endforeach; ?>
						<li aria-current="page"><?php echo esc_html( get_the_title( $atmocare_page ) ); ?></li>
					</ol>
				</nav>
				<h1 class="page-hero__title" id="page-title"><?php echo esc_html( $atmocare_title ); ?></h1>
				<?php $atmocare_sub = atmocare_text( 'banner_text', $atmocare_pid ); ?>
				<?php if ( $atmocare_sub ) : ?>
					<p class="page-hero__sub"><?php echo esc_html( $atmocare_sub ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
