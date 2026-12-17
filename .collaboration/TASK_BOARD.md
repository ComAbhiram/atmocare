# Task board

Owners: **C** = Claude (lead), **A** = Astra. Status: planned / in-progress / review / done / blocked.
Shared, Claude-owned files: `functions.php`, `inc/setup.php`, `inc/enqueue.php`, `inc/helpers.php`, `inc/scf.php`, `inc/menus.php`, `inc/woocommerce.php`, `inc/fields/*`, `assets/css/style.css`, `assets/js/main.js`, `assets/js/rails.js`, `header.php`, `footer.php`, `template-parts/header/*`, `template-parts/components/*`. Astra never edits these; it requests changes in its result instead.
Interface contract for store packages: `.collaboration/contracts/STORE_INTERFACE.md`.

| WP | Title | Owner | Allowed paths (theme-relative) | Depends | Status |
|---|---|---|---|---|---|
| P0 | Environment, backups, WooCommerce + SCF, store settings (AED, COD only, guest checkout, temp shipping zone) | C | `scripts/` | — | done |
| P1 | Product reconciliation report + importer | C | `scripts/import/`, `docs/PRODUCT_RECONCILIATION.md` | P0 | done (8 published, 47 drafts) |
| P2 | Theme foundation, header/footer, Theme Settings, helpers, card rail, store field groups | C | theme root, `inc/`, `template-parts/header`, `template-parts/components` | P0 | done |
| P3a | Home, About, Clients, Contact (form handler), legal, 404, blog, Scent Contracting (SCF page, no CPT) | C | `front-page.php`, `page-templates/`, `template-parts/sections/`, `inc/contact-form.php`, `home.php`, `single.php`, `404.php` | P2 | in-progress |
| WP-A | Shop archive, filters, sorting, pagination, product card | A | `woocommerce/archive-product.php`, `woocommerce/content-product.php`, `woocommerce/loop/`, `template-parts/shop/`, `inc/shop-filters.php`, `assets/js/shop.js`, `assets/css/shop.css` | P2 | done d7837c3 (Astra partial, finished by Claude after Astra quota hit) |
| WP-B | Single product, colour variations, notes/specs, reviews, related | A | `woocommerce/single-product.php`, `woocommerce/content-single-product.php`, `woocommerce/single-product/`, `woocommerce/single-product-reviews.php`, `template-parts/product/`, `inc/woocommerce-product.php`, `assets/js/product.js`, `assets/css/product.css` | P2 | done d7837c3 (Astra partial, finished by Claude after Astra quota hit) |
| WP-C | Cart page + cart drawer, checkout (COD only), thank-you/failed, emails, My Account styling | A | `woocommerce/cart/`, `woocommerce/checkout/`, `woocommerce/myaccount/`, `woocommerce/emails/`, `template-parts/cart/`, `inc/woocommerce-checkout.php`, `assets/js/cart.js`, `assets/css/cart.css` | WP-A/B | planned |
| P6 | Mega menu from `product_cat` (+ visual mock-up for approval) | C | `inc/mega-menu.php`, `template-parts/header/mega-menu.php`, `assets/js/mega-menu.js` | P2 | planned |
| P7 | Integration + cross-reviews (max two rounds) | C+A | — | P3–P6 | planned |
| P8 | QA, docs, Graphify, handover | C | `docs/` | P7 | planned |

## Done
- 2026-12-17: Collaboration runner built and verified (lean flags, read-only and write sandboxes, background, result collection, usage log, quota gating, cancel).
- 2026-12-17: Phase 0, theme foundation, store data model, product reconciliation and import.
