# Project status — Atmocare

## Project
HTML → WordPress + WooCommerce conversion of the approved Atmocare site. Local site root `D:\wp sites\atmocare` (Local by Flywheel, `http://atmocare.local`), repo `ComAbhiram/atmocare` (local commits only, nothing pushed).

## Current phase
Development by Claude in Economy mode. Development complete. Launch is blocked by owner inputs: prices, VAT, shipping, policy approval (see PENDING_DECISIONS). The wp-a / wp-b worktrees were removed after verification.

## Completed
- 2026-12-17 Collaboration setup: repo, `CLAUDE.md`, `AGENTS.md`, `.collaboration/`, `scripts/astra.sh` runner (self-test 14/14).
- 2026-12-17 Phase 0: backups (`scripts/db-backup.sh`, files in `backups/`, git-ignored), WooCommerce 11.3.2 + SCF 6.9.12 active, AED/UAE, COD only, guest checkout, My Account registration, taxes off, temporary UAE test shipping zone, permalinks `/%postname%/`, noindex on dev.
- 2026-12-17 Theme foundation: header, footer, menus (5 locations), Theme Settings options page prefilled from the HTML, helpers (visibility, image, link, icon), page-level hide (404 + menu/search/sitemap exclusion), Swiper 14.5.0 and SmoothScroll registered, `main.js` ported (live product search via the Store API, WooCommerce cart fragments).
- 2026-12-17 Store data model: SCF product fields (product line, badge, fragrance notes, specifications), colour swatch / category / fragrance-family term fields, six global attributes with HTML filter values.
- 2026-12-17 Product reconciliation and import: 55 products (8 published with sheet prices, 47 drafts), Aura imported as a variable product. Report: `docs/PRODUCT_RECONCILIATION.md`.
- 2026-12-17 Card rail component + capacity-based Swiper initializer (`template-parts/components/card-rail.php`, `assets/js/rails.js`).

- 2026-12-17 WP-A / WP-B integrated (d7837c3); AED 1 placeholder prices with launch gate `scripts/check-launch.php` and report `docs/CATALOGUE_GAPS.md`.
- 2026-12-17 Economy mode, budget and fallback scheduler (`scripts/fallback.sh`, limit-only trigger, loop running for this project).
- 2026-12-17 Pages: Home, Shop, Product, Blog, About (803eb8e), Clients (0822447), Contact with enquiry form handler (835593b), server CAPTCHA and stored enquiries for shop managers/admins only (16cbed3), policy pages with TOC, marked provisional (f736fa0), Scent Contracting + project page (c1ae8d6).
- 2026-12-17 WP-C: side cart on the Store API (f07fc6e); cart page (240953e); COD checkout, order confirmation, failed-order view, branded order emails (1609c98); My Account styled (8ab6ff7). Verified: guest and logged-in COD orders, ship-to-different-address, required-field and terms validation, customer + admin emails in Mailpit, register / address edit / password reset / logout, no horizontal overflow at 375 px. Test orders were cancelled and the test customer deleted.

- 2026-12-18 Approved order-confirmation email (customer processing order) from the source emailer, real order data (336f84d).
- 2026-12-18 Launch gate covers shipping/VAT/test orders; `scripts/tests/commerce-security.sh` 23/23 pass: forged prices ignored, negative and over-stock quantities refused, nonce required, coupons validated (unknown, expired, minimum spend), disabled gateway refused, server totals, stock 5→3 on order and back to 5 on cancel, order access (wrong key, other session after 10-min grace, logged out, Store API wrong email, REST v3 unauthenticated), classic checkout without nonce refused. All QA orders deleted; analytics rows 0 (c0c4742).
- 2026-12-18 404 page (b2b9c56). Mega menu mock-up presented (not implemented).
- 2026-12-18 Swiper: product tracks (75cd205), hero and clients coverflow as Swiper slide controllers (182efe4); reviews rail already Swiper. SmoothScroll = approved master, SHA-256 identical, loaded once before main.js.
- 2026-12-18 Banner subline for Scent Contracting and category pages (73c6920). Legal pages and project page match the HTML word for word.
- 2026-12-18 Isolated restore test (`scripts/test-restore.sh`): backup loaded into a temporary database, 52/52 tables, row counts identical (except 2 options rows written to live after the backup), temporary database dropped.
- 2026-12-18 Graphify (theme code, AST only): `graphify-out/` (git-ignored).

- 2026-12-18 Mega menu (approved Q10) built: data from product_cat, cached and cleared on product/category changes, disclosure button with Esc/outside-click/focus return, category panes on hover/focus, mobile accordion. Order email footer uses support@atmocare.com (Theme Settings).

## In progress
- Nothing. Launch waits on owner inputs (PENDING_DECISIONS).

## Pending
- Final QA record: `docs/QA_REPORT.md`.
- Open owner decisions and launch gates: `docs/PENDING_DECISIONS.md`.

## Next session — exact starting point
When the owner supplies prices, VAT, shipping and policy approval: configure them, then re-run `scripts/tests/commerce-security.sh` and `scripts/check-launch.php`.

## Memory / graph
Repo docs are the durable memory. Graphify to be initialised now that the theme foundation exists (`graphify-out/`, git-ignored).
