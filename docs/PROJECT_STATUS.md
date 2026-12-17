# Project status — Atmocare

## Project
HTML → WordPress + WooCommerce conversion of the approved Atmocare site. Local site root `D:\wp sites\atmocare` (Local by Flywheel, `http://atmocare.local`), repo `ComAbhiram/atmocare` (local commits only, nothing pushed).

## Current phase
Development, Phase 3a (pages) by Claude in Economy mode. WP-A (shop) and WP-B (single product) are integrated; their old worktrees are still on disk, verified safe to remove (owner has not yet approved deletion).

## Completed
- 2026-12-17 Collaboration setup: repo, `CLAUDE.md`, `AGENTS.md`, `.collaboration/`, `scripts/astra.sh` runner (self-test 14/14).
- 2026-12-17 Phase 0: backups (`scripts/db-backup.sh`, files in `backups/`, git-ignored), WooCommerce 11.3.2 + SCF 6.9.12 active, AED/UAE, COD only, guest checkout, My Account registration, taxes off, temporary UAE test shipping zone, permalinks `/%postname%/`, noindex on dev.
- 2026-12-17 Theme foundation: header, footer, menus (5 locations), Theme Settings options page prefilled from the HTML, helpers (visibility, image, link, icon), page-level hide (404 + menu/search/sitemap exclusion), Swiper 14.5.0 and SmoothScroll registered, `main.js` ported (live product search via the Store API, WooCommerce cart fragments).
- 2026-12-17 Store data model: SCF product fields (product line, badge, fragrance notes, specifications), colour swatch / category / fragrance-family term fields, six global attributes with HTML filter values.
- 2026-12-17 Product reconciliation and import: 55 products (8 published with sheet prices, 47 drafts), Aura imported as a variable product. Report: `docs/PRODUCT_RECONCILIATION.md`.
- 2026-12-17 Card rail component + capacity-based Swiper initializer (`template-parts/components/card-rail.php`, `assets/js/rails.js`).

- 2026-12-17 WP-A / WP-B integrated (d7837c3); AED 1 placeholder prices with launch gate `scripts/check-launch.php` and report `docs/CATALOGUE_GAPS.md`.
- 2026-12-17 Economy mode, budget and fallback scheduler (`scripts/fallback.sh`, limit-only trigger, loop running for this project).
- 2026-12-17 Pages: Home, Shop, Product, Blog, About (803eb8e), Clients (0822447), Contact with enquiry form handler (835593b).

## In progress
- Phase 3a: legal template with table of contents (privacy, terms, shipping, refunds), Scent Contracting page. 404 is queued for Astra (`.collaboration/queue/ready/p3a-404.md`).

## Pending
- WP-C (cart, drawer, COD checkout, emails, My Account) after WP-A/B are integrated.
- Mega menu data layer + mock-up for approval.
- Backup restore test; Graphify initialisation; QA (Playwright, browsers, COD journeys); code review.
- Open owner decisions and launch gates: `docs/PENDING_DECISIONS.md`.

## Next session — exact starting point
`bash scripts/fallback.sh status` (recover anything in review/ or failed/), then build `page-templates/legal.php` (pages 3, 20, 21, 22 already point to it), then Scent Contracting, then WP-C per `.collaboration/TASK_BOARD.md`.

## Memory / graph
Repo docs are the durable memory. Graphify to be initialised now that the theme foundation exists (`graphify-out/`, git-ignored).
