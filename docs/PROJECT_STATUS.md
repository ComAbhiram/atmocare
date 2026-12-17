# Project status — Atmocare

## Project
HTML → WordPress + WooCommerce conversion of the approved Atmocare site. Local site root `D:\wp sites\atmocare` (Local by Flywheel, `http://atmocare.local`), repo `ComAbhiram/atmocare` (local commits only, nothing pushed).

## Current phase
Development by Claude in Economy mode. Pages and WP-C (cart, checkout, confirmation, emails, My Account) are built; remaining: 404, mega menu (mock-up first), Swiper/SmoothScroll completion, full QA. The wp-a / wp-b worktrees were removed after verification.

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

## In progress
- 404 page (queued for Astra as `p3a-404`; Claude builds it if Astra stays unavailable; its importer must not reuse number 09).

## Pending
- Mega menu data layer + mock-up for approval.
- Backup restore test; Graphify initialisation; QA (Playwright, browsers, COD journeys); code review.
- Open owner decisions and launch gates: `docs/PENDING_DECISIONS.md`.

## Next session — exact starting point
`bash scripts/fallback.sh status` (recover anything in review/ or failed/), then the 404 page, then the mega menu mock-up for owner approval, then Swiper/SmoothScroll completion, then full QA and the Section 24 report.

## Memory / graph
Repo docs are the durable memory. Graphify to be initialised now that the theme foundation exists (`graphify-out/`, git-ignored).
