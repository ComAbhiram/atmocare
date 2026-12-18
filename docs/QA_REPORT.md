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

## Not tested (do not treat as passed)

- Firefox and WebKit/Safari: Playwright engines are not installed on this machine (`playwright-cli install-browser firefox|webkit` needed, approval required). Real iOS/Android devices not tested.
- Screen reader (NVDA/VoiceOver) pass; full WCAG contrast audit; Lighthouse/PageSpeed on production-like hosting.
- Real email delivery (SMTP not configured; Mailpit only).

## Development complete vs launch ready

Development: complete.
Launch: **not ready**. Blockers are owner inputs, enforced by `check-launch.php`: real prices (43 at AED 1), VAT decision, approved shipping rates, client approval of the 4 policy pages, SMTP, removing noindex at launch. See `docs/PENDING_DECISIONS.md`.
