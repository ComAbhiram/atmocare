# Store interface contract (frozen for WP-A, WP-B, WP-C)

Owner: Claude. Changes only through Claude. Theme root: `app/public/wp-content/themes/atmocare/`.

## Data (already in the database, imported from the approved HTML and the product sheet)
- Products: native WooCommerce. Simple products, or **variable** products with the global attribute `pa_colour` used for variations (Aura is published and variable: Black, White).
- Categories `product_cat`: scent-solutions, aromatic-oils, home-fragrance, car-fragrance, other-aromatic-products, perfumes. Term meta `order` holds the menu order.
- Global attributes (taxonomies), used for the shop filters:
  | Taxonomy | Shop filter name in shop.html | Term slugs = HTML filter values |
  |---|---|---|
  | `pa_coverage` | `coverage` | small, medium, large, lobby (+ small-to-medium, car-and-table-top, home-and-office, eco-friendly, white-label) |
  | `pa_usage` | `usage` | home, office, hotel, retail, commercial, car |
  | `pa_collection` | `collection` | luxurious, signature, aquatic, arabic |
  | `pa_fragrance-family` | `family` | fresh-sweet, citrus, floral, fruity, woody, foody |
  | `pa_product-type` | — (shown in the product line only) | scent-diffuser, aromatic-oil, … |
  | `pa_colour` | — (variation attribute) | black, white, silver |
- "show" filter of shop.html: `best` = SCF `product_badge` = `bestseller`; `sale` = `$product->is_on_sale()` (use `wc_get_product_ids_on_sale()`); `new` = `product_badge` = `new`.
- Shop URLs keep the HTML query names: `?coverage=small,medium&family=citrus&show=sale&orderby=price` etc. The primary menu already links `shop/?show=best` and `shop/?show=sale`.

## SCF fields (registered in `inc/fields/product.php`; read with `atmocare_field()`)
- `product_subtitle` (text): the line above the title and on cards ("Scent Diffuser · Medium Area"). Empty = hidden.
- `product_badge`: '' | 'new' | 'bestseller'. Sale badge comes from the sale price, never from this field.
- `fragrance_top`, `fragrance_heart`, `fragrance_base`: repeaters of `note_name` (text) + `note_image` (attachment ID or empty).
- `specifications`: repeater of `spec_label` + `spec_value`.
- Term `pa_colour`: `swatch_hex` (e.g. `#16141A`) via `atmocare_field( 'swatch_hex', 'term_' . $term_id )`.
- Term `product_cat`: `banner_image` (ID), `intro` (text, wpautop), `menu_image` (ID).
- Term `pa_fragrance-family`: `tile_image` (ID) for the filter tiles.

## Theme helpers (Claude-owned `inc/helpers.php`, `inc/menus.php`; call, never redefine)
`atmocare_field( $name, $post_id = null )`, `atmocare_is_visible( $toggle, $post_id = null )`, `atmocare_image_id( $value )`,
`atmocare_image( $value, $size, $attr = [] )` (returns `<img>` HTML or ''), `atmocare_link( $value )`, `atmocare_link_attrs( $link )`,
`atmocare_icon( $symbol_id, $class = 'icon' )` (returns `<svg><use href="#id"></svg>`; symbols are in `template-parts/header/sprite.php`),
`atmocare_enqueue_rails()` + `get_template_part( 'template-parts/components/card-rail', null, [ 'slides' => [...html], 'class' => '', 'label' => '' ] )` for any horizontal card set (related products, etc.),
`atmocare_asset_version( $relative_path )` for enqueue versions. JS: `window.atmocareToast( message )` shows the site toast; `atmocareData` = `{ searchEndpoint, shopUrl, currency }`.

## Shared markup
- Product card: `woocommerce/content-product.php` (WP-A owns it) renders the `article.shop-card` markup of shop.html, for every product loop (shop, category, related, home). Its add-to-cart uses native WooCommerce AJAX add-to-cart for simple products (`add_to_cart_button ajax_add_to_cart` classes + `data-product_id`) and links to the product for variable products.
- Cart count: the header and floating cart buttons are refreshed by the WooCommerce fragment `span[data-cart-count]` (`inc/woocommerce.php`). `main.js` repaints cart labels on `added_to_cart`. Do not duplicate this.
- Prices: `$product->get_price_html()`; the theme already displays "AED 1,050" (currency symbol filter, trimmed zeros). Map WooCommerce `<del>/<ins>` to the HTML's `.shop-card__now` / `.shop-card__was` classes in your template or with a `woocommerce_get_price_html`/`woocommerce_format_sale_price` filter inside your own inc file.

## Style and scripts
- `assets/css/style.css` is the unchanged HTML stylesheet and already contains every shop/product class. Reproduce the HTML markup and classes exactly. WordPress-only adjustments go in your own CSS file (`assets/css/shop.css`, `assets/css/product.css`, `assets/css/cart.css`) enqueued from your own inc file with dependency `atmocare`.
- Your JS: your own file, `defer`, enqueued only on the pages that need it, dependency `atmocare-main` (and `jquery` only if you use WooCommerce jQuery events). Port only the parts of the HTML JS that still apply; the HTML's localStorage cart and hardcoded product data are replaced by WooCommerce.
- WooCommerce's own stylesheets are disabled (`woocommerce_enqueue_styles` returns []).

## Loading
`functions.php` already requires `inc/shop-filters.php` (WP-A), `inc/woocommerce-product.php` (WP-B), `inc/woocommerce-checkout.php` (WP-C) when the file exists. Put all PHP hooks for your package in that file.
