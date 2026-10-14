# AI Collaboration Contract

_Last updated intentionally on: 2026-03-01_

---

## Authority Hierarchy

This repository is intentionally layered and decision-locked.

Planning documents are authoritative:

1. assignment-spec.md (external authority)
2. docs/decisions.md (locked invariants)
3. docs/architecture.md (intended structure)

If a suggestion conflicts with documented architecture or decisions:

- Default assumption: the code has drifted.
- Propose a code change first.
- Only propose document changes if a deliberate architectural decision is being reconsidered.
- Never silently rewrite planning documents.
- Assistants must propose changes and wait for approval before modifying this file.

---

## Non-Negotiable Constraints

- `declare(strict_types=1);` in all controlled PHP files.
- Business logic lives in the Service layer (thin handlers allowed).
- Repositories handle persistence only (SQL + hydration), no business rules.
- No database access inside Twig templates.
- Twig, Composer, PDO, MariaDB, PicoCSS are committed choices.
- Do not introduce additional frameworks unless explicitly requested.

---

## Collaboration Rules

- Suggest minimal viable diffs.
- Do not invent file paths, schema, or services.
- Ask instead of assuming when structural impact is medium or high.
- Assumptions follow DEV_SOP tiering:
  - Low impact → acknowledge inline.
  - Medium impact → confirm briefly.
  - High impact → stop and ask.
- Planning docs are normative.
- Descriptive docs (headers) follow the code and should be updated immediately when behavior changes.

---

## Header Protocol

Application files may contain `@HEADER_START` / `@HEADER_END` blocks.

Headers are **descriptive, not normative**.

### Mandatory Behavior for Assistants

- When creating a new file within header scope, a compliant header must be included immediately.
- When modifying a file in a way that changes:
  - responsibilities
  - inputs/outputs
  - side effects
  - dependencies
  - invariants
  - failure modes
  the header must be updated in the same change.
- Headers must never be deferred, skipped, or marked as TODO.
- If unsure whether a change affects the header, assume it does and update it.

### Scope

Headers are required in:

- `src/**/*.php`
- `public/**/*.php` (except minimal trivial front controller)
- Application-specific JavaScript files

Headers are not required in:

- Twig templates
- Vendor code
- Tools
- Configuration-only files
- Generated files
- Documentation files

### Enforcement Philosophy

Headers follow the code.

- If code changes, headers must reflect reality immediately.
- Stale headers are considered structural debt.
- Assistants must treat header maintenance as part of the implementation task.

Refer to `docs/header-convention.md` for full schema and formatting rules.

---

## Assignment Constraints

- Opdracht 7 (WYSIWYG) is mandatory.
- Opdracht 4.2 (Symfony Mailer) may be omitted.
- Advanced Mandatory (comments + moderation) must be implemented.

---

## Operating Principle

Architecture is stable.
Code evolves toward architecture.
Assistants must not erode planning authority through silent adjustments.