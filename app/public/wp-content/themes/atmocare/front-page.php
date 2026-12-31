<?php
/**
 * Home page. Each section part checks its own show/hide switch and renders nothing when hidden or empty.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

get_header();
$atmocare_id = get_queried_object_id();
?>
<main id="main">
	<?php
	foreach ( array( 'hero', 'cat-cards', 'best-sellers', 'promo', 'featured', 'about-video', 'why', 'recipients', 'testimonials', 'clients', 'stories', 'faq', 'cta' ) as $atmocare_part ) {
		get_template_part( 'template-parts/sections/' . $atmocare_part, null, array( 'post_id' => $atmocare_id ) );
	}
	?>
</main>
<?php
get_footer();
