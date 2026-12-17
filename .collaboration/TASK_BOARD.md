# Task board

Owners: **C** = Claude (lead), **A** = Astra. Status: planned / in-progress / review / done / blocked.
Shared, Claude-owned files: `functions.php`, `inc/setup.php`, `inc/enqueue.php`, `inc/helpers.php`, `inc/scf.php`, `assets/css/style.css`, `header.php`, `footer.php`. Astra never edits these. It requests changes in its result instead.

| WP | Title | Owner | Allowed paths (theme-relative) | Depends | Status |
|---|---|---|---|---|---|
| P0 | Environment, backup, WooCommerce + SCF install | C | — | plan approval | planned |
| P1 | Asset register, content extraction, product reconciliation | C | `tools/`, `docs/` | P0 | planned |
| P2 | Theme foundation, header/footer, options pages, helpers | C | theme root, `inc/`, `template-parts/header`, `template-parts/footer` | P0 | planned |
| P3a | Static pages + blog + project CPT + contact form | C | `page-templates/`, `template-parts/sections/`, `inc/contact-form.php` | P2 | planned |
| WP-A | Shop archive, filters, pagination, search | A | `woocommerce/archive-product.php`, `woocommerce/content-product.php`, `inc/shop-filters.php`, `assets/js/shop.js` | P2 | planned |
| WP-B | Single product, colour variations, notes/specs, reviews | A | `woocommerce/single-product.php`, `woocommerce/single-product/`, `inc/woocommerce-product.php`, `assets/js/product.js` | P2 | planned |
| P4 | Product/category import | C | `tools/import/` | P1, WP-A/B, Q1 | planned |
| WP-C | Cart, checkout, thank-you/failed, emails | A | `woocommerce/cart/`, `woocommerce/checkout/`, `woocommerce/emails/`, `assets/js/cart.js` | WP-A/B, Q3–Q5 | planned |
| P6 | Mega menu | C | `inc/mega-menu.php`, `template-parts/header/mega-menu.php`, `assets/js/mega-menu.js` | P2, Q10 | planned |
| P7 | Integration + cross-reviews | C+A | — | P3–P6 | planned |
| P8 | QA, docs, Graphify, handover | C | `docs/` | P7 | planned |

## Done
- 2026-12-17: Collaboration runner built and verified (lean flags, read-only and write sandboxes, background, result collection, usage log, quota gating, cancel). Throwaway branch tested and deleted unmerged.
