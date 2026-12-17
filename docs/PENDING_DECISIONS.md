# Pending decisions register

A pending decision pauses only the module that depends on it. Everything else continues.

## Open owner decisions

| # | Decision needed | Blocks | Current safe default in place |
|---|---|---|---|
| Q9 | Review photo uploads (the HTML review form has 2 photo slots) | Review form photo slots only | Text + star-rating reviews (native WooCommerce); photo slots not rendered |
| Q10 | Mega menu final visual design (mock-up to be approved) | Final mega menu styling only | Dynamic data layer and accessible behaviour built; mock-up presented for approval |
| Q11 | SEO plugin (Rank Math or Yoast) | SEO plugin install only | Theme outputs no conflicting meta; site is noindex (development) |
| Q14 | Contact form spam protection and recipient | Production delivery of the contact form only | Nonce + honeypot + time trap + server validation; recipient = site admin email until confirmed |
| Q15 | Approve `docs/reference/FIELD_VALIDATION_CHECKLIST_PROPOSED.md` | Final form QA sign-off only | Used as the working checklist, marked proposed |
| Q16 | Where the (former) project CPT lives | Nothing now: Q2 removed the need for any CPT | Closed by Q2 (no service CPT); kept here for the record |

## Business configuration pending (not invented)

| Area | Status | Temporary configuration (development only) |
|---|---|---|
| VAT | Not confirmed (inclusive/exclusive, rate, registration) | WooCommerce taxes **disabled**. No VAT line shown. To configure when confirmed |
| Shipping rates and destinations | Not confirmed | Zone "UAE — TEMPORARY TEST (rates not approved)", flat rate "Shipping — to be confirmed (TEST, AED 0)", UAE only. **Must be replaced before launch** |
| Free shipping | Not confirmed | None |
| Stock quantities | Not supplied | Stock managed per product only where a quantity is supplied; otherwise stock status only |
| Product commercial data for HTML-only products | Not verified | Imported as drafts |

## Content items waiting for the owner (recorded 2026-12-17)

| Item | Current handling | Owner action |
|---|---|---|
| Video testimonials show placeholder names and stock avatars in the approved HTML | Not imported; tiles render without names | Supply real names/roles and consent, or approve the placeholders |
| Home "Best Sellers" and "Featured" sections | Hidden, because their chosen products are drafts | Publish those products (with verified prices) or choose others |
| 39 HTML-only products are drafts | No sheet price, so not published | Confirm prices and stock in the sheet |
| "Save N%" figure | Calculated from real regular and sale prices, rounded down | Confirm rounding down is acceptable |

## Deferred future integrations (out of current scope)

| Integration | Status | Notes |
|---|---|---|
| Mamo Pay | Deferred | Merchant account exists. No plugin, keys or research now |
| Tabby | Deferred | Merchant account exists. No plugin, widgets, instalment messaging or research now |
| Stripe | Deferred | No plugin, keys or research now |

Credentials for these are never stored in the repo, docs, Graphify, memory or logs.

## Launch gates (must change before production)
- Replace the temporary shipping zone and enable the approved tax setup.
- Remove development `noindex` (`blog_public`) only at launch with approval.
- Configure SMTP for production email.
