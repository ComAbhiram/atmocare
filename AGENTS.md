# AGENTS.md — Atmocare (HTML → WordPress + WooCommerce)

Instructions for any coding agent working in this repository (Codex / GPT-6 Astra, Claude Code).
Claude Code is the technical lead and integrator; Astra works on delegated work packages.

## Project
- Converting the approved static HTML site (`source/Atmocare-main/`, live preview https://uidesigns.intersmarthosting.in/) into a custom WordPress theme with native WooCommerce.
- WordPress runs locally with Local by Flywheel: the site root is `app/public/`. The project theme is `app/public/wp-content/themes/atmocare/`.
- The approved HTML is the design source of truth. Do not redesign, rewrite copy or change behaviour unless the task says so.
- Current architecture, decisions and status: `docs/PROJECT_STATUS.md`, `docs/IMPLEMENTATION_PLAN.md`, `.collaboration/TASK_BOARD.md`.

## Engineering standards (authoritative, read-only)
Library: `D:\Claude-Engineering\Website-Engineering-System\` (index: `README.md`). Never edit it.
Before implementing, read the files your work package lists. The usual set for this project:
- `standards/CLAUDE_MASTER_STANDARD_HTML_TO_WORDPRESS.md` (Doc 01): Sections 8, 11, 13
- `standards/WORDPRESS_DEVELOPMENT_STANDARD.md` (Doc 02): Sections 5, 6, 7, 8
- `standards/UNIVERSAL_CONTENT_MANAGEMENT_HTML_TO_WORDPRESS_CONVERSION_STANDARD.md` (Doc 16)
- `standards/UNIVERSAL_WORDPRESS_CPT_TAXONOMY_ACF_DYNAMIC_TEMPLATE_ARCHITECTURE_STANDARD.md` (Doc 22)
- `standards/WORDPRESS_WEBSITE_ENGINEERING_STANDARDS_DOCUMENTS_23_TO_30_COMPLETE.md`: Doc 23 (theme), 24 (PHP/AJAX), 25 (WooCommerce)
- Frontend work also: `standards/UNIVERSAL_UI_UX_DESIGN_ENGINEERING_STANDARD.md` Sections 15 and 21; `standards/UNIVERSAL_FRONTEND_ANIMATION_MOTION_ENGINEERING_STANDARD.md` Sections 3 and 8.

Non-negotiables drawn from those files:
- Custom fields use **Secure Custom Fields (SCF)**, never ACF Pro. Guard every field call (`function_exists( 'get_field' )`).
- Every page and section has a visibility toggle (`page_visible`, `{section}_visible`; missing value = visible; hidden = not rendered at all; hiding never deletes data).
- All HTML content and images are prefilled. Image fields return attachment IDs and carry layout-specific size guidance in their instructions.
- Home hero: separate desktop and mobile images rendered with `<picture>`.
- Editor-generated content is styled only through parent-container descendant selectors. No classes on editor output.
- Sliders use Swiper.js only (one registered handle, enqueued once). Card sets stay a static grid until measured capacity is exceeded.
- Smooth scrolling uses only the approved `assets/smoothscroll.js` from the library, copied unchanged.
- Escape on output (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`), sanitize and validate input, nonces plus capability checks, `$wpdb->prepare` for any SQL.
- WooCommerce: native products, attributes, variations and hooks. Minimal template overrides, each one documented. Sandbox payments only.
- No WordPress core or plugin source edits. No new dependencies without approval.

## Working rules for delegated tasks
- Work only on files listed as yours in the task's `Allowed paths`. If another file must change, stop and say so in your result.
- You work in a Git worktree on your own branch. Do not merge, rebase, push or touch other branches.
- Do not run database writes, WP-CLI writes, deployments or anything destructive. No network installs unless the task allows them.
- Never print or store secrets. `wp-config.php` and `.env` files are off-limits.
- End with a short result: files changed, what was verified (commands and outcomes), what was not verified, and open questions. Do not claim a check passed unless you ran it.
- Keep it simple: smallest complete solution, reuse existing helpers in the theme before adding new ones.
