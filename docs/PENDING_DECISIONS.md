# Pending decisions register

A pending decision pauses only the module that depends on it. Everything else continues.

## Open owner decisions

| # | Decision needed | Blocks | Current safe default in place |
|---|---|---|---|
| Q9 | Review photo uploads (the HTML review form has 2 photo slots) | Review form photo slots only | Text + star-rating reviews (native WooCommerce); photo slots not rendered |
| Q10 | Mega menu design: mock-up `qa/mockups/mega-menu.html` (local, screenshots `qa/shots/mega-mock-desktop.png`, `mega-mock-mobile.png`) presented 2026-12-18. "Shop by Category" replaces the Scent Solutions / Aromatic Oils links; side list of categories with counts, 4 products and a category photo; mobile drawer accordion | Mega menu only | Current flat category links stay until approved. Nothing implemented |
| Q11 | SEO plugin (Rank Math or Yoast) | SEO plugin install only | Theme outputs no conflicting meta; site is noindex (development) |
| Q14 | Contact form spam protection and recipient | Production delivery of the contact form only | Nonce + honeypot + time trap + server validation; recipient = site admin email until confirmed |
| Q15 | Approve `docs/reference/FIELD_VALIDATION_CHECKLIST_PROPOSED.md` | Final form QA sign-off only | Used as the working checklist, marked proposed |
| Q17 | Testimonials reel on Swiper: the approved reel drifts continuously and pauses mid-motion on hover/focus. Swiper's continuous autoplay cannot pause mid-motion, so a Swiper version changes that interaction | Testimonials reel only | Reel keeps the approved native-scroll drift (only slider not on Swiper). Owner to choose: keep as is, or Swiper with the small change |
| Q18 | Real downloadable invoice. Approved HTML: "Download Invoice" opens the print dialog with a print-only invoice (save as PDF), to be swapped for a real file once the order system provides one. A tax invoice needs the VAT/TRN decision | Invoice download only | Print-to-PDF as approved; no plugin added |
| Q16 | Where the (former) project CPT lives | Nothing now: Q2 removed the need for any CPT | Closed by Q2 (no service CPT); kept here for the record |

## Business configuration pending (not invented)

| Area | Status | Temporary configuration (development only) |
|---|---|---|
| VAT | Not confirmed (inclusive/exclusive, rate, registration) | WooCommerce taxes **disabled**. No VAT line shown. To configure when confirmed |
| Shipping rates and destinations | Not confirmed | Zone "UAE — TEMPORARY TEST (rates not approved)", flat rate "Shipping — to be confirmed (TEST, AED 0)", UAE only. **Must be replaced before launch** |
| Order email sender and new-order recipient | Not confirmed | Provisional: WooCommerce emails sent From "Atmocare <info@atmocare.com>" (same provisional address as enquiries). New-order notifications go to the WordPress admin email (developer address in this local build). Set the final sender and the shop's order-notification recipient before launch (WooCommerce > Settings > Emails) |
| Order email footer contact | The approved emailer shows support@atmocare.com; the site uses info@atmocare.com. The email footer reads Theme Settings (currently info@) | Confirm the support address |
| Checkout terms | Terms page set to "Terms and Conditions" (provisional text) | One approved checkbox links the Terms and the Privacy Policy; both pages stay provisional until the client approves them (launch check) |
| Free shipping | Not confirmed | None |
| Stock quantities | Not supplied | Stock managed per product only where a quantity is supplied; otherwise stock status only |
| Product commercial data for HTML-only products | Not verified | Imported as drafts |

## Content items waiting for the owner (recorded 2026-12-17)

| Item | Current handling | Owner action |
|---|---|---|
| Video testimonials | Names, roles and photos imported from the approved HTML (owner decision 2026-12-17) | None |
| Home "Best Sellers" and "Featured" | Show the approved HTML picks (owner decision 2026-12-17) | Change in Home page fields when wanted |
| 43 products had no spreadsheet price | Published at a placeholder price of AED 1, flagged `_atmocare_placeholder_price` (owner decision 2026-12-17). LAUNCH GATE: replace every placeholder price | Supply real prices |
| Drafts kept: Armani and Reed Diffusers (spreadsheet rows matched to the HTML pages Armani Opulenza and Reed Diffuser by similar name only), Bloom and Splendor (priced, but no product images) | Draft | Confirm the two name matches; supply images |
| Landline differs: contact page +971 4 591 7113, footer +971 4 256 52 44 (both from the approved HTML) | Each kept as in its page | Confirm the correct landline |
| Contact form recipient | Provisional: info@atmocare.com (Contact page > Enquiry form > Send enquiries to) | Client to confirm the enquiry inbox before launch |
| SMTP for site email | Not configured; locally all mail is caught by Local's Mailpit (http://localhost:10205), nothing leaves the machine | Before launch: approved SMTP provider, From address on the client domain, SPF/DKIM/DMARC check (Forms standard, Sections 10-13, 21) |
| Enquiry retention | Enquiries are saved privately in the admin (Enquiries) with their email delivery state | Client to set how long enquiries are kept (privacy policy) |
| Scent Contracting card "Hotel Reception, Downtown Dubai" | Links to the Corporate Scent Contracting page, as in the approved HTML (both cards open project-detail.html) | Supply its own project content, or remove the card |
| "Save N%" figure | Calculated from regular and sale prices, rounded down (e.g. 28.65% shows as 28%) | None; kept as default |

## Deferred future integrations (out of current scope)

| Integration | Status | Notes |
|---|---|---|
| Mamo Pay | Deferred | Merchant account exists. No plugin, keys or research now |
| Tabby | Deferred | Merchant account exists. No plugin, widgets, instalment messaging or research now |
| Stripe | Deferred | No plugin, keys or research now |

Credentials for these are never stored in the repo, docs, Graphify, memory or logs.

## Launch gates (must change before production)
- `check-launch.php` also blocks on the temporary test shipping zone, VAT not confirmed (option `atmocare_vat_confirmed`) and any QA test orders (@example.test). QA tests clean up after themselves (`scripts/tests/commerce-security.sh`).
- Replace the temporary shipping zone and enable the approved tax setup.
- Remove development `noindex` (`blog_public`) only at launch with approval.
- Configure SMTP for production email.
- Replace all AED 1 placeholder prices. `bash scripts/wp.sh eval-file scripts/check-launch.php` must pass (it fails while any remain) and refreshes `docs/CATALOGUE_GAPS.md`.
- Client approval of the four policy pages (text copied from the approved HTML, marked provisional; it mentions VAT "as indicated at checkout" and third-party payment providers, which must match the final VAT and payment decisions). Set Policy page > Review status to Approved; the launch check fails until then.
