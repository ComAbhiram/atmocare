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

	<?php get_template_part( 'template-parts/sections/blog-listing', null, array( 'post_id' => $atmocare_pid ) ); ?>

	<?php get_template_part( 'template-parts/sections/cta', null, array( 'post_id' => $atmocare_pid ) ); ?>
</main>
<?php
wp_enqueue_script( 'atmocare-blog', get_theme_file_uri( 'assets/js/blog.js' ), array( 'atmocare-main' ), atmocare_asset_version( 'assets/js/blog.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
get_footer();
