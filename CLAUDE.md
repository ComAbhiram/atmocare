# Atmocare — Claude Code project instructions

Open this project from `D:\wp sites\atmocare` (Local by Flywheel site root). Git remote: `https://github.com/ComAbhiram/atmocare.git` (branch `main`). Staging and deploy: `deploy/README.md` (SSH and server details in `deploy/config.sh`, local only, git-ignored; key in `~/.ssh`). Do not push, deploy or change production without explicit owner approval; on the staging host touch only `sites/atmocare`, `~/atmocare-repo` and `~/atmocare-backups` (other folders are other client sites).

## Session start
1. Confirm the Caveman and Ponytail banners (global `~/.claude/CLAUDE.md`, Section 0).
2. Read `docs/PROJECT_STATUS.md` (current state and exact next step), then `.collaboration/TASK_BOARD.md` and `.collaboration/COLLABORATION_STATUS.md`.
3. Run `bash scripts/fallback.sh status`. If anything is in `review/` or `failed/`, recover it first (procedure in `.collaboration/README.md`, "Fallback"). Collaboration mode is in `.collaboration/mode.env` (default economy). Before stopping work, keep at least one approved task in `.collaboration/queue/ready/`.
4. Query Graphify (`graphify-out/`) before broad exploration once the graph exists.
5. Standards library: `D:\Claude-Engineering\Website-Engineering-System\` — load only the standards for the current phase (selection is in `docs/IMPLEMENTATION_PLAN.md`, "Standards by phase"). The same rule summary Astra uses is in `AGENTS.md`.

## Layout
- `app/public/` — WordPress (Local). Theme: `app/public/wp-content/themes/atmocare/`. Core, uploads and `wp-config.php` are not in Git.
- `source/` — owner-supplied inputs (approved HTML in `source/Atmocare-main/`, spreadsheets, product photos). Reference only; not in Git.
- `docs/` — project documentation (plan, status, conversion map, field groups, QA).
- `.collaboration/` — Claude–Astra task board, handoffs, status. Runner: `scripts/astra.sh` (see `.collaboration/README.md`).

## Decisions in force
Full log: `docs/DECISIONS.md` (authoritative; read it each session). Key points:
- SCF only (not ACF Pro). Native WooCommerce variable products for colours, keeping the HTML swatch design.
- Approved HTML is the design source of truth. Custom sliders become Swiper with the same look. The approved `smoothscroll.js` is added.
- Never invent product data, prices, stock or business rules. The mega menu is built from product categories, never hardcoded.
- Astra (GPT-6 Astra via Codex CLI) gets large work packages only. Reviews are limited to 2 rounds. If Astra is unavailable, Claude continues alone. Never use the manual usage-limit reset, fast mode or paid API billing.

## Never store
- Passwords, app passwords, API keys or reCAPTCHA secrets in files, Git, docs or memory. SMTP and reCAPTCHA credentials live only in each site's database (Theme Settings).

## Memory and knowledge
- Durable project memory is in this repo: `docs/PROJECT_STATUS.md`, `docs/DECISIONS.md`, `docs/IMPLEMENTATION_PLAN.md`, `.collaboration/`. Do not rely on Claude memory stored for other folders.
- Graphify output goes in `graphify-out/` at this root (git-ignored, local). It is created after the theme foundation exists (Phase 2).
