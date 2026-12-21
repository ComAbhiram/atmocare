<?php
/**
 * Template Name: About
 *
 * Profile, Aroma Solutions, Vision / Mission / Values and the closing banner, all from the "About page" fields.
 * Each section renders nothing when switched off or left without a heading.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

get_header();
$atmocare_pid = get_queried_object_id();
?>
<main id="main">
	<?php get_template_part( 'template-parts/sections/page-hero', null, array( 'post_id' => $atmocare_pid ) ); ?>

	<?php get_template_part( 'template-parts/sections/about-profile', null, array( 'post_id' => $atmocare_pid ) ); ?>
	<?php get_template_part( 'template-parts/sections/about-aroma', null, array( 'post_id' => $atmocare_pid ) ); ?>
	<?php get_template_part( 'template-parts/sections/about-values', null, array( 'post_id' => $atmocare_pid ) ); ?>
	<?php get_template_part( 'template-parts/sections/cta', null, array( 'post_id' => $atmocare_pid ) ); ?>
</main>
<?php
get_footer();
