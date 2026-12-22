# Owner decisions log

Durable record of owner decisions. It lives in the repo so every session and agent can read it, whatever folder or machine they start from.

| Date | Decision | Source |
|---|---|---|
| 2026-12-17 | Project root is `D:\wp sites\atmocare` (Local site). Open future sessions from here. `D:\iss\atmocareBE` is unused | owner |
| 2026-12-17 | Claude–Astra collaboration approved: lean Codex config, session reuse, large work packages, selective reviews. No more runner setup or reviews unless a real issue appears | owner |
| 2026-12-17 | Review cycles limited to 2 rounds. Extra rounds only for unresolved critical security, functional or integration issues | owner |
| 2026-12-17 | Never: manual usage-limit reset, fast mode, paid API billing, global config changes without approval | owner |
| 2026-12-17 | SCF only, never ACF Pro (Doc 16's ACF wording is read as SCF) | owner |
| 2026-12-17 | Replace the HTML's custom sliders with Swiper, keeping the same appearance and interactions (plan Q12) | owner |
| 2026-12-17 | Integrate the approved master `smoothscroll.js` (plan Q13) | owner |
| 2026-12-17 | Hero: separate desktop and mobile image fields. Mobile falls back to desktop when empty (plan Q8) | owner |
| 2026-12-17 | Colour variations = native WooCommerce variable products. The HTML swatch design is kept. The price updates per variation | owner |
| 2026-12-17 | Fragrance Notes and Specifications are optional on every product. An empty section renders nothing, including its heading | owner |
| 2026-12-17 | Product category mega menu is built dynamically from product categories. No categories hardcoded in the theme | owner |
| 2026-12-17 | Never invent product information, prices, stock quantities or business rules | owner |
| 2026-12-17 | `docs/reference/HTML_MASTER_QA_CHECKLIST.md` is the owner's original (from the HTML zip). The field validation checklist is still a proposal | Claude (recorded) |
| 2026-12-17 | Phase 0 and all non-blocked development authorised. Pending business decisions pause only the affected module (tracked in `docs/PENDING_DECISIONS.md`) | owner |
| 2026-12-17 | Q1: spreadsheet = source of truth for matched products' commercial data (names, prices); HTML = source of truth for design. Reconcile without duplicates; empty sheet cells never overwrite valid data; HTML-only products imported as **drafts** until verified; nothing invented or published unverified. Reconciliation report required | owner |
| 2026-12-17 | Q2: six WooCommerce product categories (Scent Solutions, Aromatic Oils, Home Fragrance, Car Fragrance, Other Aromatic Products, Perfumes), all managed in WooCommerce. Scent Contracting is the only service page: a dynamic SCF page, **not** a product category and **no** service CPT | owner |
| 2026-12-17 | Q3: Cash on Delivery is the only payment method (native WooCommerce COD). Mamo Pay, Tabby and Stripe are deferred future integrations: no plugins, dashboards, keys, widgets or research now. Checkout stays on native gateway hooks so they can be added later | owner |
| 2026-12-17 | Q4: currency AED, UAE operations. VAT treatment and shipping rates not confirmed: nothing invented, temporary test settings clearly labelled (see `docs/PENDING_DECISIONS.md`) | owner |
| 2026-12-17 | Q5: guest checkout approved (registered checkout also supported) | owner |
| 2026-12-17 | Q6: native WooCommerce My Account (login, registration, password reset, dashboard, orders, addresses, account details, logout), styled to the site. No account plugins | owner |
| 2026-12-17 | Q7: no wishlist. No page, plugin or data. Wishlist icons/links removed where present (the HTML only carries an unused `i-heart` sprite symbol) | owner |
| 2026-12-17 | Colour variations: Colour attribute, per-colour image, price and stock where supplied; unavailable variations handled; invalid ones cannot be added to the cart | owner |
| 2026-12-17 | Mega menu: visual mock-up for approval before the final appearance; other work continues meanwhile. Behance is not used for redesign inspiration (approved HTML); Magnific only for genuinely new assets | owner |
| 2026-12-17 | Cart and checkout use the classic shortcode pages (`[woocommerce_cart]`, `[woocommerce_checkout]`) so the approved HTML design can be reproduced with template overrides; gateway extensions support classic checkout | Claude (engineering) |
| 2026-12-17 | Testing browsers: Chrome, Edge and Safari where real environments exist; untested ones reported as untested | owner |
| 2026-12-22 | QA round 1 (GitLab atmocare-dev-test): fix all valid issues; tracker `qa/gitlab-round1/TRACKER.md`. Deploying tested fix batches to staging needs no per-deploy approval for this round (never `push-content.sh`, never production) | owner |
| 2026-12-22 | Reviews: only verified buyers can review, one review per buyer per product (#9). Customers can review from their purchased products in My Account (#45) | owner |
| 2026-12-22 | Accounts: sign-up at checkout and a header profile icon (#19); email OTP verification at sign-up; multiple saved addresses (#39), custom code, no account plugin | owner |
| 2026-12-22 | Orders (#43): customers may cancel while the order is Pending payment, On hold or Processing (order cancelled, stock restored, admin emailed). Completed orders show "Request return" for 7 days; the request emails the admin, who decides manually | owner |
| 2026-12-22 | Policies move from the block editor to fields (#1, supersedes the 2026-12-21 "policies keep the block text editor"). Category thumbnail shows in the mega menu panes, as the category banner fallback and in the shop side menu (#69) | owner |

Open decisions: `docs/PENDING_DECISIONS.md`.
