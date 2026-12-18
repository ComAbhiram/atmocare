# SEO and URL migration from www.atmocare.com

Done 2026-12-18. Scripts in `scripts/seo/`, old-site data in `scripts/seo/old-site-meta.json` (190 pages, read from the
old site's public HTML), per-page values in `scripts/seo/seo-meta.json`.

## URL structure (same as the old site)

| Old site | New site |
|---|---|
| `/product-details/<slug>` | same: WooCommerce product base `product-details`, products renamed to the old slugs (`slug-map.php`) |
| `/products/<category>` | same: product category base `products` (scent-solutions, aromatic-oils) |
| `/blog-details/<slug>` | same structure for posts (permalink `/blog-details/%postname%`) |
| `/about-us`, `/clients`, `/blog`, `/contact`, `/` | same |
| No trailing slash | same (a trailing slash redirects to the URL without it) |

301 redirects (`inc/legacy-redirects.php`, only when the URL would otherwise 404): `/products/scent-contracting` →
`/scent-contracting`; `/products/hygiene-solutions` → `/shop`; `/product-details/corporate-scent-contracting` → the project
page; discontinued products (aromella, bliss, combo offers) → Scent Solutions or Shop; the 137 old blog posts that are not on
the new site → `/blog`; earlier new-site URLs `/product/…`, `/product-category/…`, `/about` → current URLs.
Result: all 198 sitemap URLs of the old site (and 4 earlier new-site URLs) reach a 200 page, 50 directly, 152 after one 301.

Re-run on a fresh database: `scripts/seo/01-url-structure.php`, `wp rewrite flush`, `02-rewrite-links.php`, `03-yoast-meta.php`.

## Yoast SEO

Yoast SEO (free) + ACF Content Analysis for Yoast SEO (lets Yoast read the page-builder fields). Settings: separator `|`,
organisation Atmocare International LLC with logo and social profiles, default share image, attachment/author/date
archives off, Google Search Console verification tag copied from the old site.

Per page: SEO title and meta description from the old site where it had them (49 pages; descriptions over 156 characters
trimmed at a word boundary; product titles reordered to start with the product name: "MISTRAL - Lobby Scent Diffuser |
Buy at Atmocare"). Pages the old site did not have: description from the page's own text, or a factual one-liner for
products/categories with no text. Focus keyphrases: old keywords for pages, product name for products, a phrase found
in the title, slug and text for blog posts.

Scores: see `docs/QA_REPORT.md`. Green on every page needs content the client must supply or approve:
product descriptions of ~300 words (most have 40–130), an internal link in each, and shorter sentences in some posts.

## Not carried over (decide before launch)
- Old blog: 137 posts redirect to /blog. They can be imported (text, images, original URLs) if the client wants them.
- Google Tag Manager `GTM-MR75WXZ` and the Facebook Pixel from the old site: add at launch on production only (with a
  cookie notice), not on staging.
- Staging is `noindex`; canonical tags and the XML sitemap (`/sitemap_index.xml`) become active when indexing is enabled at launch.
