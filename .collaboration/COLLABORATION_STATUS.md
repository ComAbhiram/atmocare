# Collaboration status

Live state is in `state.env` (written by `scripts/astra.sh`). This file records history and decisions.

## Astra availability
| Date (UTC) | State | Reset time | Note |
|---|---|---|---|
| 2026-12-17 | AVAILABLE | — | Verified with test calls; model `gpt-6-astra`, Codex CLI 0.153.4, ChatGPT login |

## Interruptions and recovery
None yet.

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
