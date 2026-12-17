# Claude–Astra collaboration

Claude Code orchestrates. GPT-6 Astra (Codex CLI) takes grouped work packages and targeted reviews. Shared rules for both agents are in `/AGENTS.md`.

## Files
| File | Purpose | In Git |
|---|---|---|
| `TASK_BOARD.md` | Work packages, owner, allowed paths, status | yes |
| `COLLABORATION_STATUS.md` | Astra availability, interruptions, pending reviews, usage summary | yes |
| `ASTRA_HANDOFF.md` | Template for a work-package prompt | yes |
| `runs/<task-id>/` | prompt, `events.jsonl`, `result.md`, `stderr.log`, `thread_id`, `meta` | no |
| `state.env` | Machine-readable availability state written by the runner | no |
| `usage.tsv` | One row per Astra call: input, cached, uncached, output, reasoning tokens | no |
| `worktrees/<branch>/` | Git worktrees for delegated implementation | no |

## Runner
```
scripts/astra.sh run    <task-id> review|impl low|medium|high <workdir> <prompt-file>
scripts/astra.sh resume <task-id> low|medium|high <prompt-file>
scripts/astra.sh cancel <task-id>
scripts/astra.sh status
scripts/astra.sh usage
```
- `review` = read-only sandbox, `impl` = workspace-write limited to the workdir (a worktree).
- Claude starts long runs as background Bash tasks and is notified on exit.
- Exit 75 = Astra unavailable. The runner records the state and reset time and refuses further calls until the reset time passes. Claude takes over the package.
- Each call ignores the user's global Codex config (plugins, MCP servers) and skill instructions, for that call only. Global config is untouched.

## Delegation workflow
1. Claude creates the branch and worktree: `git worktree add .collaboration/worktrees/<branch> -b astra/<branch>`.
2. Claude writes the prompt from `ASTRA_HANDOFF.md`: work package, allowed paths, the standards sections to read, acceptance criteria and required checks.
3. Claude runs it in the background, continues its own package, then reads `result.md` and `git -C <worktree> diff main...`.
4. Claude accepts the work (merges the branch), sends a follow-up with `resume`, or takes the package over.
5. Claude updates the task board and status.

## Token policy (measured 2026-12-17, trivial prompt)
| Invocation | Input | Cached | Uncached |
|---|---|---|---|
| Default global config | 21,385 | 14,080 | 7,305 |
| `--ignore-user-config` | 19,150 | 11,904 | 7,246 |
| + disabled features | 16,503 | 0 | 16,503 (first call with this prefix) |
| + `skills.include_instructions=false` (runner default) | 11,445 | 0 | 11,445 (first call) |
| Same lean prefix, fresh session, repeat call | 11,442 | 11,392 | 50 |
| Lean resume of an existing session | 11,468 | 11,445 | 23 |

Conclusions:
- The fixed overhead is about 11.4k tokens per call and is almost fully cached when calls follow closely. Uncached cost is mostly the task itself.
- Resume is the right choice for follow-ups inside one package: the files Astra already read stay in its history, so they aren't fetched and paid for again. Start a fresh session for a new package, so old history isn't re-sent.
- Delegate only grouped packages (several files or a feature), never one-line fixes. Reviews take a targeted diff, not the whole tree.

## Modes (default: economy)

Set `MODE` in `mode.env`. The runner enforces the limits; going over them needs the owner's approval (`ASTRA_OVERRIDE=1`).

| Mode | Astra used for | Runs per rolling 5 h | Parallel | Max effort | Reviews |
|---|---|---|---|---|---|
| economy | Large independent packages and hard problems only; Claude does routine work | 2 | 1 | medium | Deterministic checks (php -l, node --check, curl, Playwright, self-checks); one targeted AI review only for high-risk code |
| balanced | Selected independent packages in parallel | 4 | 2 | high | One targeted review for important changes |
| performance | Urgent deadlines, only on owner request | 8 | 2 | high | As needed |

Exact five-hour and weekly allowance percentages are not available through a supported non-interactive interface for either agent, so budgets are invocation counts. Nothing polls account pages or spends tokens to check availability; a usage-limit error is detected from the run itself (exit 75).

Prompts for Astra: task, acceptance criteria, exact file paths and the few standards excerpts that apply. Never the project history. `prompts/_rules.md` is added automatically.

## Fallback when Claude is unavailable (assessment, not implemented)

Feasible without a third model or API billing, but only for work that is already fully specified:
- A Windows Task Scheduler job (or a manual `scripts/astra.sh run`) could start the next **ready** package from `TASK_BOARD.md` in its own worktree, using an approved prompt file written by Claude in advance.
- Safe because: ownership and allowed paths are in the prompt; the worktree isolates changes; the runner's budget, gate and lock still apply; Astra never merges, pushes or touches pending decisions; Claude reviews and merges when it returns.
- Limits: nothing decides *what* to do next except the pre-written queue, so it only helps for queued packages; a scheduled job also uses the Codex allowance while nobody is watching.
- Proposed minimal form: a `queue/` folder of approved prompt files plus a 20-line script that runs the first one when Claude's state file says unavailable. Not built: needs owner approval.
