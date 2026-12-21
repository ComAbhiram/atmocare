<?php
/**
 * Template Name: Contact
 *
 * Contact cards beside a map, then the enquiry form (handled in inc/contact-form.php), from the "Contact page" fields.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

get_header();
$atmocare_pid = get_queried_object_id();
?>
<main id="main">
	<?php get_template_part( 'template-parts/sections/page-hero', null, array( 'post_id' => $atmocare_pid ) ); ?>

	<?php get_template_part( 'template-parts/sections/contact-info', null, array( 'post_id' => $atmocare_pid ) ); ?>
	<?php get_template_part( 'template-parts/sections/contact-form', null, array( 'post_id' => $atmocare_pid ) ); ?>
</main>
<?php
get_footer();
