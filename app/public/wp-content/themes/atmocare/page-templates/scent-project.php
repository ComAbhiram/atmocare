<?php
/**
 * Template Name: Scent Contracting project
 *
 * One scent contracting service or project: introduction, feature tiles with photos, enquiry and call buttons.
 * Create it as a child page of Scent Contracting so the breadcrumb leads back there.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

get_header();
$atmocare_pid = get_queried_object_id();
?>
<main id="main">
	<?php get_template_part( 'template-parts/sections/page-hero', null, array( 'post_id' => $atmocare_pid ) ); ?>

	<?php get_template_part( 'template-parts/sections/project-intro', null, array( 'post_id' => $atmocare_pid ) ); ?>
	<?php get_template_part( 'template-parts/sections/project-features', null, array( 'post_id' => $atmocare_pid ) ); ?>
	<?php get_template_part( 'template-parts/sections/project-buttons', null, array( 'post_id' => $atmocare_pid ) ); ?>
</main>
<?php
get_footer();
