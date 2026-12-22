<?php
/**
 * Site header, mobile navigation and search panel (markup from the approved HTML).
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

$atmocare_logo   = atmocare_image( atmocare_field( 'header_logo', 'option' ), 'full', array( 'alt' => get_bloginfo( 'name' ), 'loading' => 'eager' ) );
$atmocare_phone  = atmocare_text( 'header_phone', 'option' );
$atmocare_email  = atmocare_text( 'contact_email', 'option' );
$atmocare_count  = ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
$atmocare_cart   = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/' );
$atmocare_search = atmocare_text( 'search_placeholder', 'option' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body id="top" <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php get_template_part( 'template-parts/header/sprite' ); ?>

<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'atmocare' ); ?></a>

<header class="site-header" data-header>
	<div class="container site-header__top">
		<?php $atmocare_utility = atmocare_menu_items( 'utility' ); ?>
		<?php if ( $atmocare_utility ) : ?>
			<nav class="utility-nav" aria-label="<?php esc_attr_e( 'Company', 'atmocare' ); ?>">
				<?php
				foreach ( $atmocare_utility as $atmocare_item ) {
					atmocare_menu_link( $atmocare_item );
				}
				?>
			</nav>
		<?php endif; ?>

		<button class="icon-btn site-header__menu-btn" type="button" aria-label="<?php esc_attr_e( 'Open menu', 'atmocare' ); ?>" aria-controls="mobile-nav" aria-expanded="false" data-menu-open>
			<?php echo atmocare_icon( 'i-menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
		</button>

		<a class="site-header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: site name */ __( '%s home', 'atmocare' ), get_bloginfo( 'name' ) ) ); ?>">
			<?php echo $atmocare_logo ? $atmocare_logo : esc_html( get_bloginfo( 'name' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core image markup. ?>
		</a>

		<div class="site-header__actions">
			<?php if ( $atmocare_phone ) : ?>
				<a class="site-header__phone" href="<?php echo esc_url( atmocare_tel_url( $atmocare_phone ), array( 'tel' ) ); ?>">
					<?php echo atmocare_icon( 'i-phone', 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php echo esc_html( $atmocare_phone ); ?></span>
				</a>
			<?php endif; ?>
			<button class="icon-btn" type="button" aria-label="<?php esc_attr_e( 'Search products', 'atmocare' ); ?>" aria-controls="search-panel" aria-expanded="false" data-search-open>
				<?php echo atmocare_icon( 'i-search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
			<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
				<a class="icon-btn" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" aria-label="<?php echo esc_attr( is_user_logged_in() ? __( 'My account', 'atmocare' ) : __( 'Log in or create an account', 'atmocare' ) ); ?>">
					<?php echo atmocare_icon( 'i-user' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			<?php endif; ?>
			<a class="icon-btn icon-btn--count" href="<?php echo esc_url( $atmocare_cart ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: items in cart */ _n( 'Cart, %d item', 'Cart, %d items', $atmocare_count, 'atmocare' ), $atmocare_count ) ); ?>" data-cart-link>
				<?php echo atmocare_icon( 'i-bag' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php get_template_part( 'template-parts/header/cart-count', null, array( 'count' => $atmocare_count ) ); ?>
			</a>
		</div>
	</div>

	<?php $atmocare_primary = atmocare_menu_items( 'primary' ); ?>
	<?php if ( $atmocare_primary ) : ?>
		<nav class="category-nav" aria-label="<?php esc_attr_e( 'Main', 'atmocare' ); ?>">
			<ul class="container category-nav__list">
				<?php atmocare_menu_list( 'primary' ); ?>
			</ul>
		</nav>
	<?php endif; ?>
</header>
<?php
// Pages without their own WooCommerce notice area (home, content pages) show pending notices here, so they never pile
// up for the next product or checkout page (QA #20). Cart, checkout, account, shop and product pages print their own.
if ( function_exists( 'wc_notice_count' ) && WC()->session && wc_notice_count() && ! ( is_cart() || is_checkout() || is_account_page() || is_product() || is_shop() || is_product_taxonomy() ) ) {
	echo '<div class="site-notices">';
	wc_print_notices();
	echo '</div>';
}
?>

<div class="mobile-nav" id="mobile-nav" hidden data-mobile-nav>
	<div class="mobile-nav__backdrop" data-menu-close></div>
	<div class="mobile-nav__panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu', 'atmocare' ); ?>">
		<div class="mobile-nav__head">
			<?php echo $atmocare_logo ? $atmocare_logo : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<button class="icon-btn" type="button" aria-label="<?php esc_attr_e( 'Close menu', 'atmocare' ); ?>" data-menu-close>
				<?php echo atmocare_icon( 'i-close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</div>
		<?php if ( $atmocare_primary ) : ?>
			<ul class="mobile-nav__list"><?php atmocare_menu_list( 'primary', 'mobile' ); ?></ul>
		<?php endif; ?>
		<?php if ( $atmocare_utility ) : ?>
			<ul class="mobile-nav__list mobile-nav__list--small"><?php atmocare_menu_list( 'utility' ); ?></ul>
		<?php endif; ?>
		<?php if ( $atmocare_phone || $atmocare_email ) : ?>
			<div class="mobile-nav__contact">
				<?php if ( $atmocare_phone ) : ?>
					<a href="<?php echo esc_url( atmocare_tel_url( $atmocare_phone ), array( 'tel' ) ); ?>"><?php echo esc_html( $atmocare_phone ); ?></a>
				<?php endif; ?>
				<?php if ( $atmocare_email && is_email( $atmocare_email ) ) : ?>
					<a href="<?php echo esc_url( 'mailto:' . $atmocare_email, array( 'mailto' ) ); ?>"><?php echo esc_html( $atmocare_email ); ?></a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</div>

<div class="search-panel" id="search-panel" hidden data-search-panel>
	<div class="search-panel__backdrop" data-search-close></div>
	<div class="search-panel__box container" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Search products', 'atmocare' ); ?>">
		<form class="search-panel__form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" data-search-form>
			<label class="visually-hidden" for="search-input"><?php esc_html_e( 'Search products', 'atmocare' ); ?></label>
			<?php echo atmocare_icon( 'i-search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<input id="search-input" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php echo esc_attr( $atmocare_search ); ?>" autocomplete="off" data-search-input>
			<input type="hidden" name="post_type" value="product">
			<button class="icon-btn" type="button" aria-label="<?php esc_attr_e( 'Close search', 'atmocare' ); ?>" data-search-close>
				<?php echo atmocare_icon( 'i-close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</form>
		<p class="search-panel__label" data-search-label><?php esc_html_e( 'Popular on Atmocare', 'atmocare' ); ?></p>
		<ul class="search-panel__results" data-search-results aria-live="polite"></ul>
	</div>
</div>
