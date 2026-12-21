<?php
/**
 * Template Name: Clients
 *
 * Logo wall, written testimonials (shared quotes) and the closing banner, from the "Clients page" fields.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

get_header();
$atmocare_pid = get_queried_object_id();
?>
<main id="main">
	<?php get_template_part( 'template-parts/sections/page-hero', null, array( 'post_id' => $atmocare_pid ) ); ?>

	<?php get_template_part( 'template-parts/sections/client-wall', null, array( 'post_id' => $atmocare_pid ) ); ?>
	<?php get_template_part( 'template-parts/sections/testimonials', null, array( 'post_id' => $atmocare_pid, 'quotes_only' => true ) ); ?>
	<?php get_template_part( 'template-parts/sections/cta', null, array( 'post_id' => $atmocare_pid ) ); ?>
</main>
<?php
get_footer();
