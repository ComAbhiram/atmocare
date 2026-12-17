# Atmocare — Claude Code project instructions

Open this project from `D:\wp sites\atmocare` (Local by Flywheel site root). Git remote: `https://github.com/ComAbhiram/atmocare.git` (branch `main`). Do not push, deploy or change production without explicit owner approval.

## Session start
1. Confirm the Caveman and Ponytail banners (global `~/.claude/CLAUDE.md`, Section 0).
2. Read `docs/PROJECT_STATUS.md` (current state and exact next step), then `.collaboration/TASK_BOARD.md` and `.collaboration/COLLABORATION_STATUS.md`.
3. Query Graphify (`graphify-out/`) before broad exploration once the graph exists.
4. Standards library: `D:\Claude-Engineering\Website-Engineering-System\` — load only the standards for the current phase (selection is in `docs/IMPLEMENTATION_PLAN.md`, "Standards by phase"). The same rule summary Astra uses is in `AGENTS.md`.

## Layout
- `app/public/` — WordPress (Local). Theme: `app/public/wp-content/themes/atmocare/`. Core, uploads and `wp-config.php` are not in Git.
- `source/` — owner-supplied inputs (approved HTML in `source/Atmocare-main/`, spreadsheets, product photos). Reference only; not in Git.
- `docs/` — project documentation (plan, status, conversion map, field groups, QA).
- `.collaboration/` — Claude–Astra task board, handoffs, status. Runner: `scripts/astra.sh` (see `.collaboration/README.md`).

## Decisions in force
- SCF (not ACF Pro). Native WooCommerce products; colour variants are WooCommerce variations.
- Approved HTML is the design source of truth. No redesign without approval.
- Astra (GPT-6 Astra via Codex CLI) works on grouped work packages only. If Astra is unavailable, Claude continues alone. Never use the manual usage-limit reset, fast mode or paid API billing.
