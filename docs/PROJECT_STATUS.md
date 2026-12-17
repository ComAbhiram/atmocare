# Project status — Atmocare

## Project
HTML → WordPress + WooCommerce conversion of the approved Atmocare site. Local site root `D:\wp sites\atmocare` (Local by Flywheel, `http://atmocare.local`), repo `ComAbhiram/atmocare` (local commits only, nothing pushed).

## Current phase
Development (owner authorisation 2026-12-17). Phase 3a (pages) by Claude; WP-A (shop) and WP-B (single product) delegated to Astra in worktrees `.collaboration/worktrees/wp-a`, `wp-b`.

## Completed
- 2026-12-17 Collaboration setup: repo, `CLAUDE.md`, `AGENTS.md`, `.collaboration/`, `scripts/astra.sh` runner (self-test 14/14).
- 2026-12-17 Phase 0: backups (`scripts/db-backup.sh`, files in `backups/`, git-ignored), WooCommerce 11.3.2 + SCF 6.9.12 active, AED/UAE, COD only, guest checkout, My Account registration, taxes off, temporary UAE test shipping zone, permalinks `/%postname%/`, noindex on dev.
- 2026-12-17 Theme foundation: header, footer, menus (5 locations), Theme Settings options page prefilled from the HTML, helpers (visibility, image, link, icon), page-level hide (404 + menu/search/sitemap exclusion), Swiper 14.5.0 and SmoothScroll registered, `main.js` ported (live product search via the Store API, WooCommerce cart fragments).
- 2026-12-17 Store data model: SCF product fields (product line, badge, fragrance notes, specifications), colour swatch / category / fragrance-family term fields, six global attributes with HTML filter values.
- 2026-12-17 Product reconciliation and import: 55 products (8 published with sheet prices, 47 drafts), Aura imported as a variable product. Report: `docs/PRODUCT_RECONCILIATION.md`.
- 2026-12-17 Card rail component + capacity-based Swiper initializer (`template-parts/components/card-rail.php`, `assets/js/rails.js`).

## In progress
- Phase 3a (Claude): home page sections, About, Clients, Contact form, legal, 404, blog, Scent Contracting.
- WP-A / WP-B (Astra), contract `.collaboration/contracts/STORE_INTERFACE.md`.

## Pending
- WP-C (cart, drawer, COD checkout, emails, My Account) after WP-A/B are integrated.
- Mega menu data layer + mock-up for approval.
- Backup restore test; Graphify initialisation; QA (Playwright, browsers, COD journeys); code review.
- Open owner decisions and launch gates: `docs/PENDING_DECISIONS.md`.

## Next session — exact starting point
`bash scripts/astra.sh status` for the delegated packages, then integrate their worktrees (review diff, copy into the main theme, test live), then continue Phase 3a per `.collaboration/TASK_BOARD.md`.

## Memory / graph
Repo docs are the durable memory. Graphify to be initialised now that the theme foundation exists (`graphify-out/`, git-ignored).
