<?php
/**
 * "Shop by Category" mega menu (owner-approved mock-up, Q10, 2026-12-18).
 *
 * A Main-menu item with the CSS class `mega-categories` (Appearance > Menus > Screen Options > CSS Classes) is drawn
 * as the mega menu instead of a plain link: its label opens a panel listing every top-level product category that has
 * products, with its product count, up to four products, the category's banner line and its menu image (or banner
 * image). In the mobile drawer it becomes an accordion. New categories appear automatically; nothing is hardcoded.
 *
 * @package Atmocare
 */

defined( 'ABSPATH' ) || exit;

/**
 * Categories for the menu: [term, product ids]. Cached; the cache is cleared when products or categories change.
 *
 * @return array<int, array{term: WP_Term, products: int[]}>
 */
function atmocare_mega_categories(): array {
	$cached = get_transient( 'atmocare_mega_menu' );
	if ( ! is_array( $cached ) ) {
		$cached = array();
		$terms  = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'parent'     => 0,
				'hide_empty' => true,
				'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
				'orderby'    => 'term_order',
			)
		);
		foreach ( is_array( $terms ) ? $terms : array() as $term ) {
			if ( ! atmocare_is_visible( 'menu_visible', 'term_' . $term->term_id ) ) {
				continue;
			}
			$cached[] = array(
				'id'       => $term->term_id,
				'products' => wc_get_products(
					array(
						'status'     => 'publish',
						'visibility' => 'catalog',
						'category'   => array( $term->slug ),
						'limit'      => 4,
						'orderby'    => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
						'return'     => 'ids',
					)
				),
			);
		}
		set_transient( 'atmocare_mega_menu', $cached, DAY_IN_SECONDS );
	}
	$out = array();
	foreach ( $cached as $row ) {
		$term = get_term( (int) $row['id'], 'product_cat' );
		if ( $term instanceof WP_Term ) {
			$out[] = array( 'term' => $term, 'products' => array_map( 'intval', (array) $row['products'] ) );
		}
	}
	return $out;
}

foreach ( array( 'save_post_product', 'deleted_post', 'created_product_cat', 'edited_product_cat', 'delete_product_cat', 'woocommerce_update_product' ) as $atmocare_hook ) {
	add_action(
		$atmocare_hook,
		static function () {
			delete_transient( 'atmocare_mega_menu' );
			delete_transient( 'atmocare_shop_attributes' );
		}
	);
}
unset( $atmocare_hook );

/**
 * Image set as "Thumbnail" on Products > Categories (QA #69); 0 when there is none.
 *
 * @param int $term_id Category.
 */
function atmocare_category_thumbnail( int $term_id ): int {
	return atmocare_image_id( get_term_meta( $term_id, 'thumbnail_id', true ) );
}

/**
 * Whether a menu item (from atmocare_menu_items()) is the mega menu trigger.
 *
 * @param array $item Menu item.
 */
function atmocare_is_mega_item( array $item ): bool {
	return in_array( 'mega-categories', $item['classes'], true );
}

/**
 * Desktop: the trigger button and the panel, inside the category-nav list.
 *
 * @param array $item Menu item (its title is the button label).
 */
function atmocare_mega_menu_desktop( array $item ): void {
	$cats = atmocare_mega_categories();
	if ( ! $cats ) {
		return;
	}
	$arrow = atmocare_icon( 'i-arrow', 'icon icon--sm' );
	?>
	<li class="category-nav__mega" data-mega>
		<button class="category-nav__trigger" type="button" aria-expanded="false" aria-controls="mega-menu" data-mega-toggle><?php echo esc_html( $item['title'] ); ?><?php echo atmocare_icon( 'i-chevron', 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
		<div class="mega" id="mega-menu" hidden>
			<div class="container mega__inner">
				<div class="mega__side">
					<p class="mega__label"><?php esc_html_e( 'Categories', 'atmocare' ); ?></p>
					<ul class="mega__cats">
						<?php foreach ( $cats as $i => $cat ) : ?>
							<li><a class="mega__cat<?php echo 0 === $i ? ' is-active' : ''; ?>" href="<?php echo esc_url( get_term_link( $cat['term'] ) ); ?>" data-mega-cat="<?php echo (int) $i; ?>"><span><?php echo esc_html( $cat['term']->name ); ?></span><span class="mega__count"><?php echo (int) $cat['term']->count; ?></span><?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></li>
						<?php endforeach; ?>
					</ul>
					<a class="mega__all link-arrow" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Shop All Products', 'atmocare' ); ?><?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				</div>
				<?php foreach ( $cats as $i => $cat ) : ?>
					<?php
					$term  = $cat['term'];
					$ctx   = 'term_' . $term->term_id;
					$image = atmocare_image_id( atmocare_field( 'menu_image', $ctx ) ) ?: atmocare_category_thumbnail( $term->term_id ) ?: atmocare_image_id( atmocare_field( 'banner_image', $ctx ) );
					$line  = atmocare_text( 'banner_text', $ctx );
					$url   = get_term_link( $term );
					?>
					<div class="mega__pane<?php echo $image ? '' : ' mega__pane--no-image'; ?>" data-mega-pane="<?php echo (int) $i; ?>"<?php echo 0 === $i ? '' : ' hidden'; ?>>
						<div class="mega__main">
							<div class="mega__head">
								<div>
									<p class="mega__title"><?php echo esc_html( $term->name ); ?></p>
									<?php if ( $line ) : ?><p class="mega__text"><?php echo esc_html( $line ); ?></p><?php endif; ?>
								</div>
								<a class="link-arrow" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( sprintf( /* translators: %d: number of products */ _n( 'View %d product', 'View all %d products', (int) $term->count, 'atmocare' ), (int) $term->count ) ); ?><?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
							</div>
							<?php if ( $cat['products'] ) : ?>
								<ul class="mega__prods">
									<?php foreach ( $cat['products'] as $pid ) : ?>
										<?php $p = wc_get_product( $pid ); ?>
										<?php if ( ! $p ) { continue; } ?>
										<li><a class="mega__prod" href="<?php echo esc_url( $p->get_permalink() ); ?>"><span class="mega__prod-img"><?php echo $p->get_image( 'woocommerce_thumbnail', array( 'alt' => '', 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><span class="mega__prod-name"><?php echo esc_html( $p->get_name() ); ?></span><span class="mega__prod-price"><?php echo wp_kses_post( $p->get_price_html() ); ?></span></a></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</div>
						<?php if ( $image ) : ?>
							<a class="mega__feature" href="<?php echo esc_url( $url ); ?>" tabindex="-1" aria-hidden="true"><?php echo wp_get_attachment_image( $image, 'large', false, array( 'alt' => '', 'loading' => 'lazy' ) ); ?><span class="mega__feature-name"><?php echo esc_html( $term->name ); ?></span><span class="err__card-go"><?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></a>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</li>
	<?php
}

/**
 * Mobile drawer: an accordion listing the categories.
 *
 * @param array $item Menu item (its title is the toggle label).
 */
function atmocare_mega_menu_mobile( array $item ): void {
	$cats = atmocare_mega_categories();
	if ( ! $cats ) {
		return;
	}
	?>
	<li class="mobile-nav__group">
		<button class="mobile-nav__toggle" type="button" aria-expanded="false" aria-controls="mobile-cats" data-mobile-group><?php echo esc_html( $item['title'] ); ?><?php echo atmocare_icon( 'i-chevron', 'icon icon--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
		<ul class="mobile-nav__sub" id="mobile-cats" hidden>
			<?php foreach ( $cats as $cat ) : ?>
				<li><a href="<?php echo esc_url( get_term_link( $cat['term'] ) ); ?>"><?php echo esc_html( $cat['term']->name ); ?><span class="mega__count"><?php echo (int) $cat['term']->count; ?></span></a></li>
			<?php endforeach; ?>
			<li><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Shop All Products', 'atmocare' ); ?></a></li>
		</ul>
	</li>
	<?php
}
