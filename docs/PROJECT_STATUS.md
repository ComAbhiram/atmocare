# Project status — Atmocare

## Project
HTML → WordPress + WooCommerce conversion of the approved Atmocare site. Local site root `D:\wp sites\atmocare` (Local by Flywheel, `http://atmocare.local`), repo `ComAbhiram/atmocare` (branch `main`, pushed to GitHub). Staging: `https://wp.intersmarthosting.in/sites/atmocare/` (deploy: `deploy/README.md`).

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

- 2026-12-18 GitHub: repo pushed (owner request). Staging set up on the cPanel host (`deploy/`, database, WordPress 7.2, WooCommerce, SCF, theme from GitHub, content and media copied).
- 2026-12-18 SEO: old-site URL structure (`/product-details/<old slug>`, `/products/<category>`, `/blog-details/<post>`, `/about-us`, no trailing slash), 301s for every old sitemap URL (198/198 reach a 200 page), Yoast SEO with old-site titles/descriptions (`docs/SEO.md`). Owner: old blog not imported, old tracking not needed.
- 2026-12-18 Product description drafts for 45 products from stored facts, folded into "More details" (`docs/PRODUCT_COPY_DRAFTS.md`, awaiting client approval; originals kept in `_atmocare_desc_original`). Yoast product SEO 42/51 green.
- 2026-12-18 Footer layout fixed on laptops/tablets.
- 2026-12-18 Security headers (X-Frame-Options, X-Content-Type-Options, X-XSS-Protection, HSTS, Referrer-Policy, Permissions-Policy) in `inc/security.php`; robots.txt "Disallow: /" while not public; W3C validator: 0 errors on 11 staging pages (duplicate add-to-cart ids, aria-label on divs/span fixed).
- 2026-12-18 Email: SMTP settings in Theme Settings > Email sending (SMTP) (`inc/mail.php`); staging uses Gmail SMTP (test sent OK). Branded emails for every order status (processing, on-hold, delivered = completed, cancelled, refunded, failed, note, invoice), admin new/cancelled/failed order, new account, password reset, and enquiry (admin + customer confirmation): layout `template-parts/email/`, texts `inc/woocommerce-emails.php`. All 16 + enquiry tested in Mailpit.
- 2026-12-18 reCAPTCHA v3 (`inc/recaptcha.php`, `assets/js/recaptcha.js`): enquiry, login, register, lost password, checkout, reviews. Off until keys are entered in Theme Settings > reCAPTCHA (keys come at launch).
- 2026-12-18 Performance/accessibility: Lighthouse baseline on staging (mobile perf 36-64, desktop 56-88, accessibility 96-100). Fixed: hero and shop-filter layout shifts, Swiper slide roles, pager label, contrast, touch targets, credit image ratio; gzip + browser caching on staging; Cache Enabler page cache on staging.

- 2026-12-18 Performance (970b399, deployed): WOFF2 fonts, all front-end scripts in the footer (no render-blocking scripts), jQuery Migrate dropped, resized images generated as WebP (local and staging regenerated), slider list roles, credit image ratio, variable "Add to Cart" accessible name, 24 px hero dots. Google Maps iframe on Contact left as is (owner decision for a click-to-load placeholder).
- 2026-12-18 Hardening: visitors get the 404 page for the REST API (only the Store API cart and the theme search route stay public; staff who can edit posts keep the full API), `?author=N` and author archives, and (via `deploy/htaccess-security.conf` on Apache) readme.html, license.txt, wp-config-sample.php, xmlrpc.php, wp-links-opml.php, wp-admin/install.php. REST/oEmbed/RSD discovery links removed, XML-RPC off. Check: `BASE=<staging url> bash scripts/tests/hardening.sh` (the file checks fail on Local, which runs nginx). Application Passwords cannot reach the API (allow them in `inc/security.php` if an integration needs it).
- 2026-12-18 Live search suggestions use the theme route `/wp-json/atmocare/v1/search?q=` (same WordPress search as the results page: name, description; ranked name > slug/category > description). The Store API only matched titles, so "oil" and "diffuser" gave no suggestions.

## In progress
- Re-run Lighthouse on staging after 970b399 + the hardening commit (WebP sizes regenerated on staging 320/321, cache cleared). Previous staging run: mobile perf 74-94, desktop 71-97, accessibility 95-100.

## Pending
- Performance 100 on mobile depends on the host: WordPress needs 2-4 s to start there; only the page cache avoids it. Production hosting choice matters (say so to the owner).
- reCAPTCHA keys (at launch). Rotate the Gmail app password after the owner confirms email (it was shared in chat).
- Product copy: client approval; 6 products have no information (Car Mist, Fabric Spray, Mistral Pro, Perfumes, Spark, Spark Pro).
- Open owner decisions and launch gates: `docs/PENDING_DECISIONS.md`. Final QA record: `docs/QA_REPORT.md`.

## Next session — exact starting point
1. Re-run Lighthouse on staging (mobile + desktop: /, /shop, a product, a category, /contact, /about-us) and fix what remains. 2. Then wait for owner inputs (prices, VAT, shipping, policy approval, reCAPTCHA keys).

## Memory / graph
Repo docs are the durable memory. Graphify to be initialised now that the theme foundation exists (`graphify-out/`, git-ignored).
