# Claude–Astra collaboration: finalized system (for a reusable global skill)

Concise record kept during Atmocare so the system can be packaged after the project. Details live in `README.md` (this folder) and the scripts.

## Architecture
- **Claude** (Claude Code) is the orchestrator: plans, owns foundation and integration, reviews and merges everything.
- **Astra** (Codex CLI, model `gpt-6-astra`) is a collaborator called through one runner, `scripts/astra.sh` (`run <task> <review|impl> <effort> <workdir> <prompt>`, `resume`). Reviews use a read-only sandbox; implementation uses workspace-write inside its own git worktree.
- **State** in `.collaboration/`: `state.env` (availability and reset time parsed from real errors), `mode.env` (economy, balanced or performance), `usage.tsv` (one row per run), `runs/<task>/` (prompt, events, result), `prompts/_rules.md` (context rules prepended to every prompt).
- **Fallback** `scripts/fallback.sh`: deterministic scheduler with no AI. The queue lives in `queue/{ready,running,review,failed,done}`, a file rename is the lock, and each task runs in worktree `fb-<id>` on branch `fallback/<id>`.

## Setup in a new project
1. Copy `scripts/astra.sh`, `scripts/fallback.sh`, `scripts/test-fallback.sh` and `.collaboration/{README.md,mode.env,prompts/_rules.md,queue/TEMPLATE.md}`.
2. Gitignore runtime state: `state.env`, `usage.tsv`, `runs/`, `worktrees/`, `fallback.env`, `queue/fallback.log`, `queue/running/`, `queue/loop.*`.
3. Run `bash scripts/test-fallback.sh` (simulated agents; no model calls).
4. Add the session-start step to the project `CLAUDE.md`: run `fallback.sh status` and recover `review/` and `failed/` first.
5. Fallback is disabled by default; enabling it and starting the loop need the owner's approval.

## Usage policies
- Economy mode by default: 2 Astra runs per rolling 5 hours (Claude's calls and fallback runs counted together), 1 at a time, medium effort at most. The budget is a safeguard, not a measurement.
- A real usage-limit error blocks every call until the reset time it reports. No retries in a loop, no polling to check availability, no paid API, no purchased credits, no fast mode, no automatic manual resets.
- Fallback trigger `limit` (default): runs only after `claude-limited`. `idle` (opt-in) also runs after 20 minutes without Claude activity. Owners with several projects keep `limit` so inactive projects never use the allowance.
- Astra never merges, pushes, deploys, deletes, decides business rules, touches credentials or edits the central standards. Changes outside a task's `Files:` list fail the task.
- One targeted Astra review only for high-risk code; no repeated review rounds.

## Lessons learned
- Large reads dominate cost: Astra's first two runs used about 400k characters of tool output each, mostly whole HTML pages and standards read more than once. Task prompts now name exact files and line ranges and summarise the relevant standards.
- Usage-limit text inside project files caused false "quota" detection; only structured error events and stderr are classified.
- A backgrounded process launched from a Claude tool call holds the shell's output pipe and blocks the call. Redirect its output to files; never pipe the launcher.
- Process matching on Windows must use the absolute script path; relative command lines escape the stop command.
- `grep -q` at the end of a pipe can make the writer fail with "write error"; capture output with `$(...)` instead.
- Agents' partial work needs a recorded checkpoint: Astra stopped mid-task twice at its usage limit, and Claude finished from the worktree diff.
- Field-name collisions between a section-heading helper (`{prefix}_text`) and body fields happened twice; reserve helper suffixes.
