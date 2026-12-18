# QA report — Atmocare (local development site)

Recorded 2026-12-18 on `http://atmocare.local` (Local by Flywheel, WooCommerce 11.3.2). Only what was actually run is listed as passed. Re-run commands are given for each check.

## Automated checks

| Check | Command | Result |
|---|---|---|
| Commerce and security (23 checks: forged prices, quantity and stock limits, nonces, coupons, disabled gateway, server totals, stock reduce/restore, order access, classic checkout nonce) | `bash scripts/tests/commerce-security.sh` | 23/23 pass; fixtures and test orders deleted, analytics rows 0 |
| Page sweep, Chromium, 15 pages × 375 px and 1440 px: status, horizontal overflow, one h1, images without alt, unlabelled fields, console errors | `bash scripts/tests/page-sweep.sh` (with a `playwright-cli` session open) | 30/30 clean. The only console error is the 404 page's own 404 response (expected) |
| Field keys unique | `bash scripts/wp.sh eval-file scripts/check-field-keys.php` | 328 keys, all unique |
| Launch gate | `bash scripts/wp.sh eval-file scripts/check-launch.php` | FAILS as intended: 43 placeholder prices, 4 provisional policy pages, temporary shipping zone, VAT not confirmed |
| Isolated restore | `bash scripts/test-restore.sh` | 52/52 tables; row counts identical except 2 options rows added to live after the backup; temporary DB dropped |
| SmoothScroll integrity | `sha256sum` against the handbook master | Identical (3cf463bf…), loaded once, before main.js |

## Manual / scripted browser checks (Chromium)

- Side cart, cart page, checkout (guest, registered, ship-to-different, validation), confirmation, My Account (register, orders, addresses, details, logout, lost password): passed 2026-12-17 (see PROJECT_STATUS).
- Order emails in Mailpit: customer email in the approved design, subject "Your Atmocare Order Has Been Confirmed – Order #…"; admin email WooCommerce layout in brand colours.
- 404: status 404, matches the HTML; Search Products opens the search panel with focus in the input; 375 px no overflow.
- Swiper: product tracks step one card and stop at the ends; hero dots/next and swipe; clients coverflow next/prev, rewind both ways, drag. Visuals match the HTML screenshots.
- Policy pages and the project page: text identical to the HTML (word-level diff). Scent Contracting identical after the banner subline was added.
- Home page (warm cache, local): CLS 0.000, DOMContentLoaded 1.1 s, 14 scripts. Local TTFB (~0.9 s) is not representative of production hosting.
- Mega menu: Enter opens, Tab reaches categories (pane follows focus), Escape closes and returns focus to the button, outside click closes; mobile accordion 6 links, 375 px no overflow. Page sweep re-run after it: 30/30 clean.
- `noindex, nofollow, noarchive` present (development).

## SEO (2026-12-18, see docs/SEO.md)

- Old URLs: all 198 URLs in the old site's sitemap plus 4 earlier new-site URLs reach a 200 page (50 at the same URL, 152 after one 301), checked on local and staging.
- Yoast SEO scores read from Yoast's own editor analysis for all 86 indexable items (`docs/reference/yoast-scores-2026-12-18.txt`, re-run with `scripts/tests/yoast-score.sh`). SEO: 28 green, 53 orange, 5 red. By type: blog posts 14/18 green, pages 7/12, categories 2/5, products 5/51. Readability: 67 green, 8 orange, 11 red.
- After the product description drafts (docs/PRODUCT_COPY_DRAFTS.md): products 42/51 green, 7 orange, 2 red (`docs/reference/yoast-product-scores-2026-12-18.txt`). Not green: the 6 products with no stored information (Car Mist, Fabric Spray, Mistral Pro, Perfumes, Spark, Spark Pro), plus Corporate Gifts, Aromatic Candles and Fragrance Mist (little source text).
- Before the drafts, what kept products from green was content, not meta: most products have 40–130 words (Yoast wants 300) with no internal link; some posts have long sentences. Needs client-approved copy.
- Lighthouse SEO on staging: 63 on home, a product and a post; the only failing audit is `is-crawlable` (staging is noindex on purpose). All other SEO audits pass, so 100 is expected once indexing is enabled at launch.

## Not tested (do not treat as passed)

- Firefox and WebKit/Safari: Playwright engines are not installed on this machine (`playwright-cli install-browser firefox|webkit` needed, approval required). Real iOS/Android devices not tested.
- Screen reader (NVDA/VoiceOver) pass; full WCAG contrast audit; Lighthouse/PageSpeed on production-like hosting.
- Real email delivery (SMTP not configured; Mailpit only).

## Development complete vs launch ready

Development: complete.
Launch: **not ready**. Blockers are owner inputs, enforced by `check-launch.php`: real prices (43 at AED 1), VAT decision, approved shipping rates, client approval of the 4 policy pages, SMTP, removing noindex at launch. See `docs/PENDING_DECISIONS.md`.
