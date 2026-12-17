# Project status — Atmocare

## Project
HTML → WordPress + WooCommerce conversion of the approved Atmocare site. Local site root `D:\wp sites\atmocare` (Local by Flywheel), repo `ComAbhiram/atmocare` (nothing pushed).

## Current phase
Discovery complete; implementation plan awaiting owner approval (`docs/IMPLEMENTATION_PLAN.md`).

## Completed
- 2026-12-17 Readiness review of the standards library and Codex/Astra configuration.
- 2026-12-17 Git repo initialised at the Local site root with a whitelist `.gitignore`; `CLAUDE.md`, `AGENTS.md`, `.collaboration/` set up.
- 2026-12-17 `scripts/astra.sh` runner built and verified live (sandbox read-only and write boundary, background run, cancel, usage parsing); offline self-test `scripts/test-astra.sh` passes.
- 2026-12-17 Owner inputs unpacked to `source/` (git-ignored): HTML, spreadsheets, product photos.
- 2026-12-17 HTML master QA checklist recovered from the owner's `HTML DESIGN CHECK LIST.docx` → `docs/reference/HTML_MASTER_QA_CHECKLIST.md`. Field validation checklist proposed (not recovered).

## Pending
- Owner answers to the open questions (Q1–Q7, Q9–Q11, Q14–Q16). Collaboration setup and the decisions in `docs/DECISIONS.md` are approved.
- Then Phase 0 (backup, WooCommerce + SCF install).

## Blockers / open decisions
Product source of truth (Q1), payment gateway (Q3), VAT/shipping (Q4).

## Next session — exact starting point
Read the owner's answers, update the plan, run Phase 0 per `docs/IMPLEMENTATION_PLAN.md` Section 9.

## Memory / graph
Graphify not initialised yet (no theme code). Initialise after Phase 2.
