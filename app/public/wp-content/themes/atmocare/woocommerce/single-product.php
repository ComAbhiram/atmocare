<?php
/**
 * Single product shell: approved main wrapper, native lifecycle hooks.
 * @package Atmocare
 * @version 1.6.4
 */
defined( 'ABSPATH' ) || exit;
get_header( 'shop' );
?>
<main id="main" class="atmocare-product">
	<?php
	do_action( 'woocommerce_before_main_content' );
	while ( have_posts() ) {
		the_post();
		wc_get_template_part( 'content', 'single-product' );
	}
	do_action( 'woocommerce_after_main_content' );
	?>
</main>
<?php get_footer( 'shop' ); ?>
