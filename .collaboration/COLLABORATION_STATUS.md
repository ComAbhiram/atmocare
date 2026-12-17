# Collaboration status

Live state is in `state.env` (written by `scripts/astra.sh`). This file records history and decisions.

## Astra availability
| Date (UTC) | State | Reset time | Note |
|---|---|---|---|
| 2026-12-17 | AVAILABLE | — | Verified with test calls; model `gpt-6-astra`, Codex CLI 0.153.4, ChatGPT login |

## Interruptions and recovery
| Date (UTC) | What happened | Recovery |
|---|---|---|
| 2026-12-17 08:59 | WP-A and WP-B both hit the Astra usage limit after ~13 min each (exit 75), reset 15:26 | Claude reviewed both worktrees, kept the finished files, completed both packages (commit d7837c3) |

## Independent reviews
| Date | Subject | Reviewer | Rounds | Outcome |
|---|---|---|---|---|
| 2026-12-17 | `scripts/astra.sh`, `scripts/test-astra.sh` | Astra (medium, then resume low) | 2 (bounded) | 7 findings in round 1, all confirmed and fixed. 3 narrow race/cancel points in round 2, fixed with an atomic task lock, extend-only blocks and taskkill verification. Self-test 14/14 |

## Pending independent reviews
None.

## Usage summary
Per-call rows: `scripts/astra.sh usage` (reads `usage.tsv`, local only). Copy totals here at milestones.

| Milestone | Calls | Input | Cached | Uncached | Output | Reasoning |
|---|---|---|---|---|---|---|
| Setup and runner verification (2026-12-17) | 6 (1 cancelled) | 156,425 | 142,607 | 13,818 | 959 | 0 |
| Runner review, 2 rounds (2026-12-17) | 2 (1 fresh, 1 resumed) | 106,025 | 76,998 | 29,027 | 923 | 93 |

Note: an agentic call that runs tool steps re-sends its context on every step, so a simple file task measured ~25k input (≈2.3k uncached), and a 3-step task ~55k (≈4.3k uncached).

## Usage audit (2026-12-17)

Measured from `usage.tsv` and the WP-A/WP-B event logs. Token counts are not the same as subscription allowance; the two failed runs recorded no token totals because they ended on the usage-limit error.

| Measure | WP-A | WP-B |
|---|---|---|
| Shell commands | 23 (2 failed) | 29 (3 failed) |
| Tool output fed back to the model | ~388k characters | ~406k characters |
| Largest outputs | whole `shop.html` (76k), PROJECT_STATUS + TASK_BOARD (58k), UI/UX standard in full (55k) | HTML-to-WordPress standard in full, read twice (57k + 49k), broad `rg` over WooCommerce core (34k) |

Causes (measured): two high-effort package runs started in parallel; each re-read whole HTML files, project docs and full engineering standards; every later step re-sent that growing context. Earlier runner setup and self-tests: 8 calls, ~260k input tokens (mostly cached).
Causes (assumed, not measurable here): Claude's own allowance went mostly on one long session with many full-page screenshots, large tool outputs and repeated reads before the context was summarised.

Changes made:
- Collaboration modes in `mode.env`, default **economy** (see README).
- `scripts/astra.sh` enforces the mode: rolling 5-hour run budget from `usage.tsv`, parallel-run limit, effort cap; refusals exit 75 so Claude continues. Offline self-test with a fake `codex`: runs 1-2 accepted with effort capped to medium, run 3 refused, owner override accepted.
- `prompts/_rules.md` is prepended to every Astra prompt: no full reads of standards, status docs or whole HTML/CSS files; ranged reads only; short command output.
- Claude side: element screenshots instead of full pages, filtered command output, no re-reading of standards already applied, one code review per change, docs updated only on real state changes.
