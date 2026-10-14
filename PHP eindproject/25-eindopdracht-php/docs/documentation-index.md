# Documentation — PHP Blog Project

> This file is the navigation index for the project's documentation system.
> It mainly covers files in `docs/`, but also points to related governance files in the project root such as `ai-context.md` and `DEV_SOP.md`.
> For project overview and local setup, see the root `README.md`.

This directory contains the project's documentation, governance rules, and
architectural diagrams.

## Where to start

| Document | Purpose |
|---|---|
| `assignment-spec.md` | What must be built (extracted from the Dutch assignment) |
| `decisions.md` | Locked architectural and policy decisions |
| `architecture.md` | Intended system structure (may describe planned components) |
| `scaffolding.md` | How the project governance and AI workflow were designed |

## Full file index

### Planning documents (normative)

- **assignment-spec.md** — Structured extraction of the assignment requirements.
- **decisions.md** — Locked invariants: technology, structure, content model, validation.
- **architecture.md** — Intended layered architecture. Forward-looking and prescriptive.
- **rejected-decisions.md** — Design ideas that were actively considered and intentionally rejected.

### Convention documents (normative)

- **header-convention.md** — Defines the `@HEADER_START` / `@HEADER_END` format. Prescribes how headers must be written.

### Descriptive documents (follow code)

- **HEADERS.md** — Auto-generated: all extracted file headers in one place.
- **HEADERS_BROKEN.md** — Auto-generated: files with missing or malformed headers.
- **project-structure.txt** — Auto-generated: directory tree snapshot.

### Reflective documents

- **scaffolding.md** — Explains the governance infrastructure, AI workflow, tooling, and lessons learned.
- **conversation-moderation-permissions.md** — Saved conversation demonstrating spec interpretation and DEV_SOP enforcement.

### Diagrams

- **diagrams/system-diagrams.md** — Mermaid diagrams of system architecture, request flows, data model, and development workflow.
- **diagrams/services-current.md** — Mermaid class diagram of all services and repositories with actual method signatures. Color-coded by implementation status.
- **diagrams/domain-model.puml** — Original PlantUML domain model (planning phase).
- **diagrams/services-architecture.puml** — Original PlantUML services diagram (planning phase).

### Other

- **vervallen-eisen.txt** — Notes on dropped requirements (Dutch).

## Collaboration contracts (outside docs/)

- **`ai-context.md`** (project root) — Collaboration contract for AI assistants. Normative.
- **`DEV_SOP.md`** (project root) — Development operating principles for all collaborators. Normative.
