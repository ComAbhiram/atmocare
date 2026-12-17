# Atmocare — Discovery Report and Implementation Plan

Status: **approved and in development** (owner authorisation 2026-12-17, "Final Project Decisions and Development Authorization"). Decisions: `docs/DECISIONS.md`; open items: `docs/PENDING_DECISIONS.md`; progress: `docs/PROJECT_STATUS.md`.
Labels: **[F]** verified fact, **[A]** assumption, **[?]** unknown or needs the owner.

---

## 1. Inputs and environment

| Item | Finding |
|---|---|
| Approved HTML | `source/Atmocare-main/` (from `Atmocare-main.zip`). Live preview: https://uidesigns.intersmarthosting.in/ **[F]** |
| HTML stack | Static HTML, one `assets/css/style.css` (198 KB, compiled CSS, no Sass sources), vanilla JS: `main.js`, `shop.js`, `product.js`, `cart.js`, `checkout.js`, `contact.js`, `blog.js`, `blog-data.js`, `legal.js`, `confirmation.js`. No Swiper, no SmoothScroll, no jQuery **[F]** |
| Fonts | Neue Montreal OTF, self-hosted (Light, LightItalic, Regular, Medium, Bold) **[F]** |
| Assets | `assets/img` 32 MB (products, notes, clients, stock, blog), `assets/video` 39 MB (8 MP4s), ISO certificate PDF **[F]** |
| Owner design brief | `ATMOCARE HOMEPAGE DESIGN SECTION.docx` (homepage brief, references wishlist, sticky WhatsApp/email/cart icons, footer structure) **[F]** |
| QA checklist | `HTML DESIGN CHECK LIST.docx` = "HTML Phase – Master Development & QA Checklist". Copied verbatim to `docs/reference/HTML_MASTER_QA_CHECKLIST.md` **[F]** |
| Field validation checklist | Not supplied. A replacement is proposed in `docs/reference/FIELD_VALIDATION_CHECKLIST_PROPOSED.md`, pending approval **[F]** |
| Inner pages sheet | 18 page types, all "Client review" (About, Clients, Shop, 3 product detail variants, Service listing/detail, Blog listing/detail, Contact, Cart, Checkout, Order confirmation, Payment failure, Emailer, 404, 4 legal pages) **[F]** |
| Product sheet | 16 products filled (rows 17–77 empty). Columns: SKU, name, category, type, coverage, regular/sale price (AED), discount, badge, short description, key features, tech specs, colour variants, stock, image file. Most columns are empty for most rows **[F]** |
| Product images zip | 5 products: Aura, Glimmer, Mistral Pro, Spark, Spark Pro, with colour photos and technical data sheets (TDS JPEG, one PDF) **[F]** |
| WordPress | Local by Flywheel site at `D:\wp sites\atmocare\app\public`. WordPress 7.2, `WP_ENVIRONMENT_TYPE=local`, `WP_DEBUG=false`, prefix `wp_`. Only default themes, Akismet and Hello Dolly. **WooCommerce and SCF are not installed yet** **[F]** |
| Tooling | PHP 8.3 CLI on PATH. Node 24. WP-CLI and MySQL are not on PATH; Local's per-site shell is expected to provide them **[A]** (to verify in Phase 0) |
| Git | Repo root `D:\wp sites\atmocare`, remote `ComAbhiram/atmocare` (empty, nothing pushed). Whitelist `.gitignore`: only the theme, an optional `atmocare-core` plugin, `docs/`, `scripts/`, `.collaboration/` and the root docs are tracked **[F]** |

---

## 2. Page inventory and HTML → WordPress template map

| # | Source HTML | Sections (in order) | WordPress destination | Template |
|---|---|---|---|---|
| 1 | `index.html` | hero (3-image auto slider), products (3 category tiles), best-sellers (product rail), promo banner, featured (coverflow), about (video), why (5 image cards), recipients (marquee), testimonials (video and quote slider), clients (logo wall), blog (3 latest), final CTA. A hidden `#why-old` is skipped | Static front page with SCF groups | `front-page.php` + `template-parts/sections/*` |
| 2 | `about.html` | page hero, profile, aroma solutions, values (vision, mission, values), final CTA | Page "About Us" | `page-templates/about.php` |
| 3 | `clients.html` | page hero, client wall, testimonials, final CTA | Page "Clients" | `page-templates/clients.php` (reuses the home testimonials and clients parts) |
| 4 | `shop.html` | page hero (changes per category), filter sidebar, toolbar, grid, pagination, category intro | WooCommerce shop and category archives | `woocommerce/archive-product.php` override |
| 5 | `product-*.html` (47 pages; `product-detail.html` is only a redirect stub) | product (gallery, info, swatches, qty, buy), specs/notes, reviews tab with form, related | WooCommerce single product | `woocommerce/single-product.php` + hooks; one template for all products |
| 6 | `scent-contracting.html` | page hero, intro, project cards (2), final CTA | Page "Scent Contracting" (SCF sections incl. project cards) | `page-templates/scent-contracting.php` |
| 7 | `project-detail.html` | page hero, intro, features (7 items), CTA | Project detail content held in the Scent Contracting page (no CPT, Q2); the detail view is rendered from that page's SCF data | `page-templates/scent-contracting.php` |
| 8 | `blog.html` | page hero, articles grid (client-side paging from `blog-data.js`), final CTA | Posts page | `home.php` |
| 9 | `blog-detail.html` | post hero, body, related articles, final CTA | Single post | `single.php` |
| 10 | `contact.html` | page hero, contact info, enquiry form (name, email, phone, location, message, captcha) | Page "Contact" | `page-templates/contact.php` + `admin-post` form handler |
| 11 | `cart.html` | cart table, coupon, totals | WooCommerce Cart page | classic cart, `woocommerce/cart/*` overrides |
| 12 | `checkout.html` | guest checkout, billing/shipping (with Emirate), payment (card, COD), coupon, VAT 5% line, terms | WooCommerce Checkout page | classic checkout, `woocommerce/checkout/*` overrides |
| 13 | `order-confirmation.html` | confirmation hero, order details | WooCommerce order-received endpoint | `woocommerce/checkout/thankyou.php` |
| 14 | `payment-failed.html` | payment status | Order-received for failed orders (`$order->has_status('failed')`) | branch inside `thankyou.php` |
| 15 | `emails/order-confirmation.html` | transactional email | WooCommerce emails | `woocommerce/emails/*` header/footer and styles |
| 16 | `404.html` | error panel | 404 | `404.php` |
| 17–20 | `privacy-policy.html`, `terms-and-conditions.html`, `shipping-and-delivery-policy.html`, `refund-and-returns-policy.html` | legal hero, side table of contents, sections | Pages with legal template | `page-templates/legal.php` (TOC from the headings in the content) |
| G | Header, footer, search panel, mobile nav, cart badge | — | Menus, Theme Settings options page | `header.php`, `footer.php`, `template-parts/header/*` |

Not in the HTML but expected by WooCommerce: My Account, Wishlist, mega menu. See Section 12.

---

## 3. Content and asset inventory (summary)

The page-by-page field mapping (Section 6) lists every editable item. Counts:

| Content | Count | Source | WordPress home |
|---|---|---|---|
| Products | 47 in HTML (14 diffusers, 33 oils) and 16 in the sheet. Names overlap only partly | HTML pages, sheet | WooCommerce products |
| Fragrance-note images | 75 | `assets/img/notes` | Media Library, attached to note rows |
| Product photos | 75 in `assets/img/products/pd`, plus trimmed cut-outs, shop images and the 5-product zip | HTML, zip | Product image and gallery, variation images |
| Blog articles | 18 (title, date, tag, banner, cover, excerpt, body) | `blog-data.js` | Posts (tag becomes a Category) |
| Testimonials | 4 on home (video, poster, avatar, quote, name, role), clients page variant | HTML | Options page repeater |
| Client logos | 20 files (19 on home, more on the clients wall) | `assets/img/clients` | Options page gallery |
| Scent-contracting projects | 2 | HTML | SCF repeater on the Scent Contracting page |
| Videos | 8 MP4 (39 MB) | `assets/video` | Media Library |
| Legal pages | 4 | HTML | Pages (body in the editor) |
| Global | logo (header and footer), phones (3), email, address, socials, credit logo, copyright | header/footer | Theme Settings options page |

A full asset register (path, role, destination, alt text, status) will be generated into `docs/ASSET_REGISTER.md` in Phase 1 by a script, not by hand.

---

## 4. Interaction inventory

| Interaction | HTML implementation | WordPress plan |
|---|---|---|
| Hero 3-image auto slider | custom JS (`main.js`) | **Swiper** (fade effect, autoplay, reduced-motion aware). Standard says migrate. Needs approval |
| Best sellers rail (`data-snap-track`) | custom scroll-snap and arrows | Swiper card rail, static until measured capacity is exceeded |
| Featured coverflow (`data-coverflow-track`) | custom | Swiper coverflow effect |
| Testimonials (`data-testi-track`), product reviews slider | custom | Swiper |
| Recipients marquee, client logo wall | CSS/JS marquee | keep CSS marquee (not a slider) **[A]** |
| Header: sticky, utility nav, category nav, search panel, mobile drawer | `main.js` | port JS unchanged. Category nav becomes **mega menu** (new, Section 8) |
| Shop: filters (category, collection, family, coverage, usage, price range, show=best/new/sale), sort tabs, pagination, hide-filters, category intro | client-side over all cards | server-side `WP_Query`/WooCommerce query with GET filters and real pagination links. Optional AJAX enhancement with progressive fallback (Doc 02 pagination rules) |
| Product: gallery thumbnails filtered by colour, colour swatches, quantity, share menu, notes accordion (one open), specs/reviews tabs, review form with photo upload | `product.js` | WooCommerce variation form behind the HTML swatch UI. Price and gallery switch on `found_variation`. Notes/specs from SCF. Reviews: native WooCommerce reviews (photo upload needs a decision) |
| Cart, checkout | `localStorage` simulation | real WooCommerce (sessions, AJAX add-to-cart fragments, coupons, checkout validation) |
| Contact form with captcha | client-side only | server-side handler (nonce, honeypot, validation, rate limit, `wp_mail`). Captcha choice open |
| Blog listing paging | client-side | server-side pagination |
| Scroll reveal animations | `main.js` (`.reveal`) | port unchanged |
| Smooth scrolling | none | approved `smoothscroll.js` (mandatory per Doc 17 §8). Adding it changes the scroll feel. Needs approval |

---

## 5. WordPress architecture

**Theme** `app/public/wp-content/themes/atmocare/` (custom classic theme, WooCommerce support):
```
style.css  functions.php  theme.json (minimal)
front-page.php  home.php  single.php  page.php  404.php  index.php
page-templates/  about.php  clients.php  contact.php  scent-contracting.php  legal.php
template-parts/  header/  footer/  sections/  components/ (card, rail, section-heading, picture, pagination)
woocommerce/     archive-product.php  single-product.php  content-product.php  cart/  checkout/  emails/  (documented overrides only)
inc/  setup.php  enqueue.php  helpers.php (visibility, image, link helpers)  scf.php (options pages, guards)
      woocommerce.php (hooks, filters, swatches)  shop-filters.php  contact-form.php  mega-menu.php
assets/ css/ (style.css from the HTML, split only where needed)  js/ (HTML scripts + smoothscroll.js + swiper)  fonts/  img/ (theme-owned icons)
inc/fields/  (SCF field groups registered in PHP: version-controlled, no Local JSON sync needed)
scripts/import/ (repo root; WP-CLI eval-file importers, idempotent)
```
**No custom plugin and no custom post type.** Scent Contracting is the only service page; its projects are SCF content inside that page (owner decision Q2), so the `atmocare-core` plugin is not needed (Q16 closed).

**Content model**
- Pages: Home, About, Clients, Scent Contracting, Contact, Blog (posts page), 4 legal pages, plus WooCommerce Shop, Cart, Checkout and My Account.
- Posts: 18 articles. The HTML `tag` becomes a post Category (used for "related").
- WooCommerce: `product_cat` (6 top-level categories), `pa_colour` (global attribute; swatch hex stored as term meta via SCF), and filter facets (Section 7).
- Options pages (SCF): **Theme Settings** (logo, contacts, address, socials, footer text, copyright, sticky WhatsApp/email, credit), **Shared Sections** (testimonials repeater, client-logo gallery, recipients list, final CTA defaults).

**Rendering rules (from Docs 02, 07, 16, 22)**: one `atmocare_section_visible()` helper; every section template part opens with the visibility check; image fields return IDs and render through `wp_get_attachment_image()` / `<picture>`; editor output is wrapped in template-owned parent classes; Swiper is registered once and enqueued only where a rail renders; `smoothscroll.js` is enqueued once with `defer` before `main.js`.

---

## 6. SCF field mapping (outline)

Every group starts with `{section}_visible` (True/False, default on, missing = visible). Pages also get `page_visible`. Image fields return IDs, and their instructions carry dimensions, aspect ratio, safe area, formats and replacement text derived from the rendered layout. Full per-field tables go into `docs/FIELD_GROUPS.md` in Phase 2. Numbers below are from the HTML intrinsic sizes and will be re-measured.

| Group (location) | Fields |
|---|---|
| Home › Hero | `hero_slides` repeater: `image_desktop` (1920×882), `image_mobile` (to define, e.g. 828×1100), `label`, `object_position`. Plus `hero_eyebrow`, `hero_title`, `hero_text`, `hero_cta_primary` (link), `hero_cta_secondary` (link) |
| Home › Categories | `categories_title`, `categories_text`, `categories_items` repeater (`image`, `title`, `text`, `link`), or picked `product_cat` terms (term image and description from WooCommerce). Decision in Section 12 |
| Home › Best Sellers | `bestsellers_title`, `bestsellers_text`, source: `product_tag=bestseller` query or a manual product relationship |
| Home › Promo | `promo_image` (desktop/mobile), `promo_title`, `promo_text`, 2 links |
| Home › Featured | `featured_title`, `featured_link`, `featured_items` repeater (`image`, `product` post object). The HTML pairs a lifestyle photo with a product |
| Home › About | `about_title`, `about_text` (WYSIWYG), `about_link`, `about_video` (file), `about_poster` |
| Home › Why | `why_title`, `why_text`, `why_items` repeater (`image`, `icon` (theme icon choice), `title`, `text`) |
| Home › Recipients | `recipients_title`, `recipients_text`, `recipients_items` repeater (`label`) |
| Home › Testimonials / Clients / Blog / Final CTA | title and text fields. Items come from Shared Sections and latest posts |
| About | hero (title, image), profile (title, WYSIWYG, image/stats as in HTML), aroma solutions, values (vision, mission, values repeater), CTA |
| Clients | hero, client wall title (logos from Shared Sections), testimonials heading |
| Scent Contracting | hero, intro (title, WYSIWYG, image), projects heading (cards from an SCF repeater on the page), CTA |
| Project (CPT) | hero image, intro WYSIWYG, `features` repeater (title, text), CTA |
| Contact | hero, info blocks (from Theme Settings plus extra text), form labels, recipient email (admin-only) |
| Legal pages | hero title, intro, updated date. Body in the editor (TOC built from H2s) |
| Product (WooCommerce) | `fragrance_notes` group: `top`, `heart`, `base` repeaters (`note_name`, `note_image`). `specifications` repeater (`label`, `value`). `tagline`, `key_features` repeater, `badge` (select: None/New/Bestseller; Sale is automatic from the sale price), `coverage`/`type` labels via attributes. Empty groups hide their heading and tab |
| Colour term (`pa_colour`) | `swatch_hex` (colour picker, or text if the picker isn't available) |
| Product category term | `banner_image` (shop hero per category), `intro_paragraphs`, `subline`, `menu_image` (for the mega menu) |
| Theme Settings | logo header/footer, phones repeater (label, number), email, address, socials repeater (network, URL), footer blurb, copyright, credit logo/link, WhatsApp number, sticky icons toggle |

---

## 7. WooCommerce functionality map

| Requirement | Implementation | Notes |
|---|---|---|
| 6 main categories | `product_cat` terms: Scent Solutions, Aromatic Oils, Home Fragrance, Car Fragrance, Other Aromatic Products, Perfumes | Scent Contracting is a dynamic SCF service page and a separate menu link, not a category (Q2) |
| Simple products (oils, candles…) | WooCommerce simple products | |
| **Colour variants with own price** | **Variable products** with the global attribute `pa_colour` (Black, White, Silver…). Each variation can carry its own price, stock and image where supplied; otherwise it inherits the product price (no per-colour data is invented) | Native WooCommerce, no plugin. New colours are added as attribute terms in admin |
| Price updates on colour change | Theme JS listens to WooCommerce `found_variation` / `reset_data`, updates `.pd-info__price`, the swatch label and the gallery filter. Swatches are the HTML radio UI bound to the hidden variation `<select>` | No custom pricing code. WooCommerce computes prices server-side |
| Fragrance Notes and Specifications on every product | SCF field group on `product` with both groups always available. Frontend renders each only when it has rows. Headings and tabs are hidden when empty | Meets the "empty sections and headings hidden" requirement |
| Filters (collection, family, coverage, usage, price, best/new/sale) | Global attributes `pa_collection`, `pa_fragrance_family`, `pa_coverage`, `pa_usage`. Price via `min_price`/`max_price`. Sale via `post__in wc_get_product_ids_on_sale()`. New = `badge` field (or date). Bestseller = product tag | Server-side query and pagination, `pre_get_posts` limited to product queries |
| Badges | New / Bestseller from the product field, Sale automatic | Sheet "Badge" column |
| Reviews | Native WooCommerce reviews and ratings. The HTML mock reviews are not imported | Photo upload in reviews is not native (Q9) |
| Related products | `woocommerce_output_related_products` in the HTML card markup | |
| Cart, mini-cart count | Classic cart, AJAX add-to-cart, cart fragments update `[data-cart-count]` | |
| Coupons | Native | |
| Checkout | Classic shortcode checkout styled to the HTML. Fields: billing, shipping, Emirate as a state select (UAE states), ship-to-different-address | Guest checkout on, account creation optional (Q5) |
| VAT | **Taxes disabled** until the owner confirms the treatment (Q4). No inclusive/exclusive assumption | Launch gate in `PENDING_DECISIONS.md` |
| Shipping | Temporary test zone "UAE — TEMPORARY TEST (rates not approved)", flat rate AED 0 labelled "to be confirmed". UAE only. No free-shipping rule | Replace before launch (Q4) |
| Payments | **Cash on Delivery only** (native). Mamo Pay, Tabby, Stripe deferred: not installed, not shown. Checkout keeps standard gateway hooks so they can be added later | Q3 |
| Order confirmation, payment failed | `thankyou.php` override with a failed-status branch | |
| Emails | WooCommerce email templates restyled from `emails/order-confirmation.html` | SMTP setup later (Doc 19) |
| Search | Header search panel → WooCommerce product search (`post_type=product`) | |
| My Account | Native WooCommerce My Account, styled with the site tokens (Q6) | |
| Wishlist | Not built; wishlist controls removed from the HTML markup (Q7) | |
| HPOS | Default on for new stores. Code uses CRUD APIs only | |

---

## 8. Mega menu (new requirement)

Requirement: a **"Categories"** item in the category nav opens a mega menu. Categories are listed in a **side (vertical) list**. More categories must fit without changing code.

Plan:
- Data comes from `product_cat` (top level ordered by term order, children shown in the panel). New categories appear automatically. An admin-ordered WordPress menu is the alternative if manual curation is wanted (Q10).
- Layout: left column lists the top-level categories. Hover, focus or click on one shows its subcategories plus a category image or teaser on the right. On mobile, the drawer shows a nested accordion.
- Accessibility: disclosure pattern (`button aria-expanded`), Esc closes, focus is managed, it works without hover.
- This is **new UI not present in the approved HTML**. Owner decision: no Behance research; the mock-up is built in the existing design language and presented for approval before the final look. Data layer and accessible behaviour can be built meanwhile.
- The current flat category links (Scent Solutions, Aromatic Oils, Scent Contracting) are replaced by the Categories trigger. Home, Bestseller, Sale and Shop All stay as they are in the HTML (Q10 confirms).

---

## 9. Database, content import and backup strategy (Doc 21)

1. Before Phase 0 changes: export the fresh DB through Local's site shell (`wp db export`) into `D:\wp sites\atmocare\backups\` (git-ignored, outside the web root) and record the file in `docs/PROJECT_STATUS.md`.
2. Checkpoint backups before each data-changing phase: plugin activation, content import, product import, WooCommerce settings. Named `YYYYMMDD-HHMM-<phase>.sql`.
3. All content prefill runs through **idempotent WP-CLI importers** in `tools/import/` (match by slug/SKU, update instead of duplicate). The database can then be rebuilt from scratch and re-run, which doubles as the migration path to staging.
4. No direct SQL. WordPress and WooCommerce CRUD APIs only. Serialized-safe search-replace for any later URL move.
5. Restore test: one restore of a checkpoint into the Local site before the product import, to prove the procedure.
6. Media: imported with `media_handle_sideload` from `source/` and de-duplicated by original filename meta.

---

## 10. Plugin requirements

| Plugin | Why | Status |
|---|---|---|
| WooCommerce (latest stable) | store | to install from wordpress.org |
| Secure Custom Fields (latest) | fields, options pages, Local JSON | to install from wordpress.org |
| Card payment gateway (TBD) | card payments, sandbox mode | Q3 |
| SMTP plugin or host SMTP (e.g. WP Mail SMTP) | reliable delivery of form and order emails | needed before staging. Local uses Mailpit |
| SEO plugin (Yoast or Rank Math) | titles, meta, sitemap, schema (Doc 26) | Q11. Optional: the theme can output basic meta, but a plugin is the usual choice |
| Akismet, Hello Dolly | not needed | deactivate and remove with approval |
Not needed: page builders, slider plugins (Swiper ships in the theme), wishlist or filter plugins (unless Q7 says otherwise), ACF Pro.

---

## 11. Claude–Astra task allocation and phased plan

Work packages are grouped to keep Astra calls few and substantial (about 11k fixed tokens per call, mostly cached). Astra builds in `astra/<wp>` worktrees and Claude merges. Shared files (`functions.php`, `inc/setup.php`, `inc/enqueue.php`, `inc/helpers.php`, `assets/css/style.css`, `header.php`, `footer.php`) are **Claude-owned**. Astra adds its own files and requests hook registrations in its result.

| Phase | Work package | Owner | Depends on | Output |
|---|---|---|---|---|
| 0 | Environment: verify Local WP-CLI/DB, backup, install and activate WooCommerce and SCF, base WooCommerce settings (AED, UAE, pages), staging noindex | Claude | approval | backup and plugin record |
| 1 | Asset register and content extraction script (HTML → JSON per page), product data reconciliation sheet (HTML vs spreadsheet vs zip) | Claude | 0 | `docs/ASSET_REGISTER.md`, `docs/PRODUCT_DATA.md` |
| 2 | Theme foundation: theme skeleton, enqueue (CSS, fonts, `main.js`, smoothscroll, Swiper handle), header/footer/menus, Theme Settings and Shared Sections, helpers (visibility, picture, link), editor-safe CSS wrappers, `FIELD_GROUPS.md` | Claude | 0 | theme boots, header/footer match the HTML |
| 3a | Static pages: Home (all sections), About, Clients, Contact (with form handler), legal, 404, Blog (posts and importer), Scent Contracting (SCF page with its project content, no CPT) | Claude | 2 | pages match the HTML, prefilled |
| 3b | **WP-A: WooCommerce catalogue**: archive template, product card part, server-side filters and pagination, sort tabs, category banners and intros, search | **Astra** (medium) | 2 (interfaces frozen) | `woocommerce/archive-product.php`, `content-product.php`, `inc/shop-filters.php`, `assets/js/shop.js` port |
| 3c | **WP-B: single product**: template, gallery, colour swatches on variations, dynamic price, notes and specs (SCF, hidden when empty), tabs, reviews, related | **Astra** (high) | 2, SCF product group from Claude | `woocommerce/single-product.php`, `inc/woocommerce.php` (product part), `assets/js/product.js` port |
| 4 | Product and category import (variable products for colours, attributes, notes/specs, images) **— done 2026-12-17**, see `docs/PRODUCT_RECONCILIATION.md` | Claude | 1, Q1 | `scripts/import/03-products.php` |
| 5 | **WP-C: cart page and cart drawer, checkout (COD only), thank-you/failed, emails, My Account styling**, Emirate states | **Astra** | 3b/3c | `woocommerce/cart`, `checkout`, `myaccount`, `emails` overrides |
| 6 | Mega menu: research, mock, approval, build | Claude | 2, Q10 | `inc/mega-menu.php`, menu JS/CSS |
| 7 | Integration, regression, cross-review: Astra reviews Claude's high-risk code (form handler, visibility helpers, importers); Claude reviews Astra's packages | both | 3–6 | review notes, fixes |
| 8 | QA (Section 13), performance, security audit, documentation, Graphify update, handover pack | Claude (Astra for targeted verification) | 7 | reports in `docs/QA_REPORTS/` |

The phases running in parallel (3a with 3b/3c, then 5) touch disjoint files. Interfaces Claude freezes before 3b/3c: product-card markup contract, helper function names, SCF field keys, hook positions, CSS class contract (the HTML classes).

Failover: if Astra is unavailable, the runner exits 75 and records the reset time. Claude recovers any partial worktree (reviews the diff, keeps finished files, discards the rest), takes over the package and resumes delegation at the next phase boundary after the reset.

---

## 12. Missing requirements and clarifications

✅ = answered by the owner on 2026-12-17 (see `docs/DECISIONS.md`): Q1–Q8, Q12, Q13. Q16 is closed by Q2 (no CPT). Still open: Q9, Q10, Q11, Q14, Q15, tracked with their defaults in `docs/PENDING_DECISIONS.md`.

| # | Question | Default if no answer |
|---|---|---|
| Q1 ✅ | **Product source of truth.** HTML has 47 products. The sheet has 16 (Spark, Spark Pro, Mistral Pro, Splendor, Bloom, Car Mist, Fabric Spray, Perfumes are not in the HTML; most HTML oils are not in the sheet). Prices differ (e.g. Glimmer HTML AED 650 vs sheet 349/249). Import the union? Which price wins? | Import the union. The sheet price wins where both exist. Missing descriptions are prefilled from the HTML |
| Q2 ✅ | **Scent Contracting**: product category (it has no products in the sheet) or the existing service page? | Keep it as the service page, linked from the menu. Create the category only if products are assigned |
| Q3 ✅ | Card payment gateway (Network International, Telr, Stripe, PayTabs…) and sandbox credentials | COD only until decided |
| Q4 ✅ | VAT 5% exclusive of prices (as the HTML computes)? Shipping rates and free-shipping threshold? Emirates only, or GCC/international? | 5% exclusive, UAE only, shipping "flat rate TBD", left disabled |
| Q5 ✅ | Guest checkout only (HTML), or also account creation? | Guest checkout on, registration optional |
| Q6 ✅ | My Account pages (orders, addresses, password reset): needed? No HTML design exists | Native WooCommerce account pages styled with the site tokens |
| Q7 ✅ | Wishlist (in the brief, not in the HTML) | Not built |
| Q8 ✅ | Hero mobile images: none supplied. Standard requires desktop and mobile fields | Fields created. Mobile falls back to desktop until images are supplied |
| Q9 | Review photo uploads (HTML form has 2 photo slots): needed? WooCommerce reviews don't support photos | Text and rating reviews only. Photo slots removed |
| Q10 | Mega menu: categories from `product_cat` automatically, or a hand-built menu? Keep Bestseller, Sale and Shop All beside "Categories"? Any design reference? | Automatic from `product_cat`. Keep the other items |
| Q11 | SEO plugin preference (Yoast or Rank Math)? | Rank Math (free) |
| Q12 ✅ | Sliders: approve migrating the HTML's custom sliders to Swiper (standard) while keeping the same look? | Yes, migrate |
| Q13 ✅ | SmoothScroll: approve adding the approved `smoothscroll.js` (standard; not in the HTML)? | Yes, add |
| Q14 | Contact form captcha: keep the simple code captcha, or use Google reCAPTCHA / Cloudflare Turnstile? Recipient email? | Honeypot plus time trap, code captcha kept, recipient `info@atmocare.com` |
| Q15 | Field validation checklist: approve `docs/reference/FIELD_VALIDATION_CHECKLIST_PROPOSED.md` or supply the original | Use the proposed one once approved |
| Q16 ✅ closed | `atmocare-core` plugin for the CPT (survives theme changes), or everything in the theme? | Small plugin |
| — | Sticky WhatsApp/email/cart icons: present in the HTML (`.float-actions`). Built, with numbers from Theme Settings | (no question) |

---

## 13. QA and testing strategy

- Baseline: Playwright screenshots of every HTML page at 1920, 1440, 1280, 1024, 768, 390 and 360 widths, served locally. They are the comparison reference.
- Visual parity: same pages from WordPress at the same widths, compared side by side, with issues logged per section.
- CMS tests per Doc 16 §23 and Doc 22 §22: normal, empty, stress, hidden (VIS-001..004), image guidance (IMG-001), hero variants (HERO-001), carousel capacity (CAR-001/002), text growth (TXT-001), editor CSS (CSS-001/002), pagination (PAG-001..003).
- WooCommerce journeys (Doc 25 §25.4): browse, filter, search, select a colour (price and gallery update), add to cart, update qty, remove, coupon valid and invalid, checkout validation, COD order, sandbox card success and failure, confirmation and failed pages, emails in Mailpit, out-of-stock variation, empty cart.
- Forms: proposed field-validation matrix, client and server side.
- Browser zoom 50–200%, scrollbar, Chrome/Edge/Firefox (Doc 18). Accessibility with keyboard and axe (Doc 14). Security audit skill (Doc 08). PageSpeed measured, not claimed (Doc 01 §12).
- Astra does targeted independent verification of WP-A/B/C and Claude's high-risk code. Claude runs the full matrix.
- Evidence goes to `docs/QA_REPORTS/`. Nothing is marked passed without being run.

---

## 14. Standards by phase (load in full before the phase)

| Phase | Standards |
|---|---|
| 0 | 21 (backup), 20 (plugins), 12 §14 |
| 1–2 | 01 §8 §11 §13, 02, 16, 22, 23, 07 §7 §11 §15 §21, 17 §3 §8 §17, 28 |
| 3 | + 19 (forms), 24 (PHP/AJAX), 14, 26 |
| 4–5 | + 25 (WooCommerce), 10, 08 |
| 6 | + 01 §6, 07 §2 (Behance research), 14 §13 |
| 7–8 | 04, 08, 14, 18, 26, 27, 29, 30, 05 (Graphify/handover) |
