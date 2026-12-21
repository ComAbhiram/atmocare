<?php
/**
 * Template Name: Scent Contracting
 *
 * Introduction, project cards linking to the project pages, closing banner.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

get_header();
$atmocare_pid = get_queried_object_id();
?>
<main id="main">
	<?php get_template_part( 'template-parts/sections/page-hero', null, array( 'post_id' => $atmocare_pid ) ); ?>

	<?php get_template_part( 'template-parts/sections/sc-intro', null, array( 'post_id' => $atmocare_pid ) ); ?>
	<?php get_template_part( 'template-parts/sections/sc-projects', null, array( 'post_id' => $atmocare_pid ) ); ?>
	<?php get_template_part( 'template-parts/sections/cta', null, array( 'post_id' => $atmocare_pid ) ); ?>
</main>
<?php
get_footer();
