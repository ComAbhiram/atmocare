<?php
/**
 * Default page: the approved light page head (breadcrumb, title) and the page content. WooCommerce's cart,
 * checkout and account pages use it too; their templates (woocommerce/cart, checkout, myaccount) print their own
 * sections, so their content is not wrapped. The checkout head adds the approved three-step progress list.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

get_header();
$atmocare_pid = get_queried_object_id();
$atmocare_wc  = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );
$atmocare_co  = $atmocare_wc && is_checkout();
$atmocare_got = $atmocare_co && is_order_received_page();
$atmocare_crumbs = array( array( home_url( '/' ), __( 'Home', 'atmocare' ) ) );
if ( $atmocare_wc && is_cart() ) {
	$atmocare_crumbs[] = array( wc_get_page_permalink( 'shop' ), __( 'Shop', 'atmocare' ) );
} elseif ( $atmocare_co && ! $atmocare_got ) {
	$atmocare_crumbs[] = array( wc_get_cart_url(), __( 'Cart', 'atmocare' ) );
}
foreach ( array_reverse( get_post_ancestors( $atmocare_pid ) ) as $atmocare_up ) {
	$atmocare_crumbs[] = array( get_permalink( $atmocare_up ), get_the_title( $atmocare_up ) );
}
$atmocare_title = get_the_title( $atmocare_pid );
?>
<main id="main">
	<?php if ( ! $atmocare_got ) : // The order-received view (woocommerce/checkout/thankyou.php) prints its own head. ?>
	<section class="ct-hero<?php echo $atmocare_co ? ' co-hero' : ''; ?>" aria-labelledby="page-title">
		<div class="container">
			<nav class="breadcrumb breadcrumb--dark" aria-label="<?php esc_attr_e( 'Breadcrumb', 'atmocare' ); ?>">
				<ol>
					<?php foreach ( $atmocare_crumbs as $atmocare_c ) : ?>
						<li><a href="<?php echo esc_url( $atmocare_c[0] ); ?>"><?php echo esc_html( $atmocare_c[1] ); ?></a></li>
					<?php endforeach; ?>
					<li aria-current="page"><?php echo esc_html( $atmocare_title ); ?></li>
				</ol>
			</nav>
			<?php if ( $atmocare_co ) : ?>
				<div class="co-hero__row">
					<h1 class="ct-hero__title" id="page-title"><?php echo esc_html( $atmocare_title ); ?></h1>
					<ol class="co-steps" aria-label="<?php esc_attr_e( 'Checkout progress', 'atmocare' ); ?>">
						<li class="co-step is-done"><a href="<?php echo esc_url( wc_get_cart_url() ); ?>"><span class="co-step__dot" aria-hidden="true"><?php echo atmocare_icon( 'i-check', 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><span class="co-step__label"><?php esc_html_e( 'Cart', 'atmocare' ); ?><span class="visually-hidden"> <?php esc_html_e( '(completed)', 'atmocare' ); ?></span></span></a></li>
						<li class="co-step is-current" aria-current="step"><span class="co-step__dot" aria-hidden="true">2</span><span class="co-step__label"><?php esc_html_e( 'Details & Payment', 'atmocare' ); ?></span></li>
						<li class="co-step"><span class="co-step__dot" aria-hidden="true">3</span><span class="co-step__label"><?php esc_html_e( 'Confirmation', 'atmocare' ); ?></span></li>
					</ol>
				</div>
			<?php else : ?>
				<h1 class="ct-hero__title<?php echo $atmocare_wc && is_cart() ? ' ct-hero__title--cart' : ''; ?>" id="page-title"><?php echo esc_html( $atmocare_title ); ?></h1>
			<?php endif; ?>
		</div>
	</section>
	<?php endif; ?>
	<?php
	while ( have_posts() ) :
		the_post();
		if ( is_account_page() ) {
			echo '<section class="account"><div class="container">';
			the_content();
			echo '</div></section>';
		} elseif ( $atmocare_wc ) {
			the_content();
		} else {
			echo '<section class="section"><div class="container entry-content">';
			the_content();
			echo '</div></section>';
		}
	endwhile;
	?>
</main>
<?php
get_footer();
