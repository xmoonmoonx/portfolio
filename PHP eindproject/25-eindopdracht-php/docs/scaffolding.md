# Project Scaffolding — Design, Governance & AI Workflow

_Last updated: 2026-03-05_

> The assignment goal was to build a PHP blog. The personal goal was to design a
> repository structure — agent and programming language agnostic — that allows humans
> and AI assistants to collaborate safely without losing architectural intent.

This document describes the non-application infrastructure built around the PHP blog
project: the documentation, tooling, governance rules, and AI collaboration workflow
that support the codebase. It explains why each piece exists, how they reinforce each
other, and what was learned about working with AI assistants during development.

---

## Why scaffolding exists

This project was built by a developer with no prior PHP experience, using AI assistants
(Claude and ChatGPT) as primary collaborators. The developer was permitted to skip the
PHP exercises and begin directly with the final assignment, which increased the risk of implementation speed outpacing understanding.


That combination — unfamiliar language, fast-moving AI, and a structured assignment —
creates specific risks:

- AI suggests changes that conflict with earlier decisions.
- The developer moves faster than their understanding supports.
- Documentation drifts from reality without anyone noticing.
- Scope creeps through well-intentioned "improvements."

The scaffolding exists to manage those risks. It is not purely an AI constraint system —
it applies to every collaborator, including the project owner. This was proven during
development when the governance rules caught the owner proposing changes that contradicted
the assignment spec (see `docs/conversation-moderation-permissions.md`).

### Timeline

The project had a six-week timeline. Roughly four weeks were spent reading about PHP,
designing the scaffolding, writing planning documents, and establishing governance rules.
The actual implementation of all mandatory assignment features was completed within a
single day using AI-assisted vertical slice development. Each slice was manually reviewed,
tested in the browser, and approved by the developer before committing. The developer
remained responsible for all architectural decisions and verification throughout. The
scaffolding investment paid off by making implementation fast, structured, and largely
free of rework.

### Origins: friction from a previous project

Many of the governance tools in this repository were created in response to friction
encountered during an earlier JavaScript project (a Pokédex application).

In that project:

- Full files were frequently pasted into AI conversations, causing context overload.
- Architectural constraints were sometimes forgotten in long discussions.
- Design decisions existed mainly in chat history rather than in the repository.
- Code changes often involved rewriting entire files rather than minimal diffs.
- There was no machine-readable architecture summary — AI assistants had to read
  large amounts of raw code to understand the system.
- Conventions were good intentions with no enforcement mechanism.

The current repository addresses those issues through:

- Structured decision documents (decisions.md, architecture.md, rejected-decisions.md).
- Machine-extractable file headers and a compressed architecture map (HEADERS.md).
- Authority rules distinguishing planning documents from conventions and descriptive documentation.
- Git hooks that automatically regenerate architectural summaries on every commit.

These mechanisms move architectural memory from AI conversation history into
version-controlled project documentation.

---

## Authority hierarchy

Documents in this project have a strict authority ordering. When there is a conflict,
the higher-authority document wins:

1. **assignment-spec.md** — External authority. What must be built.
2. **decisions.md** — Locked invariants. How it is built.
3. **architecture.md** — Intended structure. What the system is evolving toward.
4. **Code** — Current state. Must conform to the above.

```mermaid
flowchart TB
    Spec["assignment-spec.md — External authority"]
    Decisions["decisions.md — Locked invariants"]
    Architecture["architecture.md — Intended structure"]
    Code["Code — Current state"]

    Spec ==>|overrides| Decisions
    Decisions ==>|overrides| Architecture
    Architecture ==>|overrides| Code

    Code -.->|"drift detected? fix code, not docs"| Architecture

    style Spec fill:#2d5a1a,stroke:#66bb44,color:#ccffcc
    style Decisions fill:#1a3a5c,stroke:#4488ff,color:#99ccff
    style Architecture fill:#1a3a5c,stroke:#4488ff,color:#99ccff
    style Code fill:#3a3a3a,stroke:#888888,color:#cccccc
```

Planning documents (1–3) are normative. Code follows them, not the reverse. If code
and documentation disagree, the default assumption is that the code has drifted — unless
a deliberate decision to change the documentation has been made.

This hierarchy is enforced through authority headers at the top of `decisions.md`,
`architecture.md`, and `ai-context.md`. These headers explicitly state that assistants
must propose changes and wait for approval before modifying planning documents.

---

## Planning documents

### assignment-spec.md

A structured English extraction of the original Dutch assignment brief, generated by
ChatGPT to condense context for AI assistants. It distinguishes mandatory, advanced
mandatory, and bonus requirements. The original Dutch text remains the ultimate authority
when interpretation is ambiguous (as happened with the "ingelogde auteurs" moderation
discussion).

### decisions.md

Locked architectural and policy decisions. Each section represents a conscious choice
that should not be revisited without explicit justification. Covers technology choices,
project structure, content model, deletion model, validation policy, and i18n approach.

Hardened with an authority header that states: "This file does not follow the code.
The code follows this file."

Decisions have been revised during development when implementation revealed better
approaches (e.g., sanitization moved from output to save), but revisions are documented
inline with their reasoning.

### architecture.md

The intended system structure. Forward-looking and prescriptive — it may describe
components that do not yet exist (e.g., PostService, CommentService, PermissionService).
This is intentional: architecture represents the target, not the current state.

Hardened with an authority header that states: "This document represents the architectural
target. It should not be silently rewritten to match temporary implementation details."

### rejected-decisions.md

Records design ideas that were actively considered and intentionally rejected. Prevents
repeated discussions and scope drift. Each entry includes the temptation, the reasoning
for rejection, and when it was discussed.

Examples include: restricting comment moderation beyond what the spec requires, adding
user roles the spec doesn't mention, and refactoring late in the timeline.

---

## Descriptive documents

Unlike planning documents, descriptive documents follow the code. They are updated
immediately when implementation changes.

### Header convention (header-convention.md)

Defines the `@HEADER_START` / `@HEADER_END` block format used in all PHP application
files. Headers describe a file's role, responsibilities, inputs, outputs, side effects,
dependencies, and failure modes in a consistent schema.

A header block looks like this:

```mermaid
flowchart TB
    subgraph HeaderBlock["@HEADER_START / @HEADER_END"]
        direction TB
        Module["Module: src/Service/BlacklistService.php"]
        Role["Role: Blacklist enforcement service"]
        Purpose["Purpose: what the file achieves"]
        Responsibilities["Primary responsibilities: key methods"]
        IO["Inputs / Outputs"]
        SideEffects["Side effects: db, session, filesystem"]
        Deps["Dependencies: internal + external"]
        Invariants["Key invariants / Failure modes"]

        Module --- Role
        Role --- Purpose
        Purpose --- Responsibilities
        Responsibilities --- IO
        IO --- SideEffects
        SideEffects --- Deps
        Deps --- Invariants
    end

    style HeaderBlock fill:#1a3a5c,stroke:#4488ff,color:#99ccff
```

This allows both humans and AI assistants to understand the role of a file
without reading the full implementation.

Headers serve multiple purposes:

- **For developers:** Quick understanding of a file without reading all the code.
- **For AI assistants:** Structured metadata that survives context compaction. When
  earlier conversation is summarized, headers become the re-entry point into files.
- **For RAG systems:** Pre-written, machine-extractable metadata with consistent schema.
  A retrieval system can index headers and route queries to relevant files without
  embedding raw PHP.

### HEADERS.md / HEADERS_BROKEN.md

Auto-generated by `extract-headers.sh`. HEADERS.md contains all valid extracted headers
in one file — a compressed architectural map of the entire codebase. HEADERS_BROKEN.md
tracks files with missing or malformed headers.

These files are especially valuable for AI assistants without filesystem access (e.g.,
ChatGPT). Pasting HEADERS.md gives an assistant full architectural context in one block.

### project-structure.txt

Auto-generated by `generate-structure.sh`. A directory tree snapshot of the project,
committed on every commit via the pre-commit hook.

### Document map

```mermaid
flowchart LR
    subgraph Normative["Normative (planning authority)"]
        Spec[assignment-spec.md]
        Dec[decisions.md]
        Arch[architecture.md]
        Rej[rejected-decisions.md]
    end

    subgraph Contracts["Collaboration contracts"]
        AI[ai-context.md]
        SOP[DEV_SOP.md]
    end

    subgraph Convention["Convention (normative)"]
        HeaderConv[header-convention.md]
    end

    subgraph AutoGenerated["Auto-generated by git hooks"]
        Headers[HEADERS.md]
        Broken[HEADERS_BROKEN.md]
        Structure[project-structure.txt]
    end

    Hook[pre-commit hook] -->|generates| Headers
    Hook -->|generates| Broken
    Hook -->|generates| Structure

    style Normative fill:#1a3a5c,stroke:#4488ff,color:#99ccff
    style Convention fill:#1a3a5c,stroke:#4488ff,color:#99ccff
    style Contracts fill:#5c4a1a,stroke:#ccaa44,color:#ffeeaa
    style AutoGenerated fill:#2d1a3a,stroke:#9944cc,color:#ddaaff
```

---

## Tooling

### tools/extract-headers.sh

Scans PHP files for `@HEADER_START` / `@HEADER_END` blocks. Produces HEADERS.md
(valid headers) and HEADERS_BROKEN.md (missing or malformed). Reports coverage
percentage.

### tools/generate-structure.sh

Generates a directory tree of the project, excluding vendor and other non-essential
paths. Output goes to `docs/project-structure.txt`.

### tools/setup-hooks.sh

Configures Git to use the custom hooks directory at `tools/githooks/`.

### tools/githooks/pre-commit

Runs on every commit. Automatically:

1. Regenerates `project-structure.txt` and stages it.
2. Extracts headers into `HEADERS.md` and `HEADERS_BROKEN.md` and stages them.

This ensures documentation never goes stale relative to committed code.

---

## Collaboration contracts

### ai-context.md

The primary contract for AI assistants. Defines:

- The authority hierarchy.
- Non-negotiable constraints (strict types, service layer, no frameworks).
- Collaboration rules (propose minimal diffs, don't invent paths, ask before assuming).
- Header protocol (create headers on new files, update on changes, never defer).
- Assignment constraints (which opdrachts are mandatory, which are skipped).

This file is loaded at the start of every AI conversation to establish behavioral
boundaries.

### DEV_SOP (Development Standard Operating Procedure)

The operating principles for the repository. Applies to all collaborators — human and AI.
Key rules:

- Good-faith judgment overrides all other rules, provided assumptions are surfaced.
- Ambiguity is always surfaced and never silently assumed.
- Assumptions are tiered by impact: low (acknowledge inline), medium (confirm briefly),
  high (stop and decide).
- Reliability matches stakes.

The DEV_SOP proved its value when it caught the project owner proposing a design change
that contradicted the assignment spec. The rule "ambiguity is always surfaced" applied
equally to the human as to the AI, demonstrating that the SOP is a genuine engineering
process rather than just AI guardrails.

---

## Diagrams

### Original PlantUML (docs/diagrams/*.puml)

Created during the planning phase before implementation. Represent the original
architectural vision. Now partially outdated — the domain model diagram is still
accurate, but the services diagram describes planned components that don't all exist yet.

Kept as historical reference of the original design intent.

### Mermaid overview (docs/diagrams/system-diagrams.md)

Created during the audit phase after implementation. Contains six diagrams covering
system overview, component architecture, request flows, data model, development workflow,
and header extraction tooling. Descriptive, not prescriptive.

### Mermaid services current state (docs/diagrams/services-current.md)

Created during the audit phase. Maps all implemented and planned service/repository
classes with actual method signatures. Uses color coding:

- Grey: implemented and originally planned.
- Blue: implemented but emerged during development (not in original plan).
- Red: planned in architecture.md but not yet implemented.

This diagram is the most honest representation of where the architecture stands relative
to its target.

---

## AI workflow and model selection

### Multi-AI collaboration

This project used two AI assistants with different roles across project phases:

**Planning phase (weeks 1–4):**

- **ChatGPT** — Primary partner. Helped design the scaffolding, write planning
  documents, establish governance rules, generate the assignment spec extraction,
  and think through architectural decisions.
- **Claude** — Not yet involved.

**Implementation phase (week 5):**

- **Claude (Opus)** — Primary implementation partner. Wrote code, created files,
  managed headers, and maintained architectural awareness across long sessions.
- **ChatGPT** — Shifted to secondary advisor. Reviewed Claude's output, identified
  potential pitfalls, stress-tested design decisions, and provided alternative
  perspectives.

**Audit phase (week 6):**

- **Claude (Opus)** — Spec compliance audit, drift detection, documentation
  generation, diagram creation.
- **ChatGPT** — Continued review role. Cross-checked Claude's assessments,
  suggested improvements, caught remaining inconsistencies.

Using two assistants created a natural review loop during implementation and audit:
Claude implemented, ChatGPT audited, and the developer made final decisions. This
caught issues that a single assistant might not flag — for example, ChatGPT identified
the substring blacklist matching bug and the 403/404 template inconsistency.

```mermaid
flowchart TB
    subgraph Planning["Planning phase (ChatGPT primary)"]
        direction LR
        Dev1["Developer"] -->|"discuss architecture"| GPT1["ChatGPT"]
        GPT1 -->|"scaffolding design"| Dev1
        Dev1 -->|"write docs"| Repo1[("Repository")]
    end

    subgraph Implementation["Implementation phase (Claude primary)"]
        direction LR
        Dev2["Developer"] -->|"task + context"| Claude2["Claude Opus"]
        Claude2 -->|"code + docs"| Repo2[("Repository")]
        Claude2 -->|"output"| Dev2
        Dev2 -->|"review request"| GPT2["ChatGPT"]
        GPT2 -->|"feedback"| Dev2
        Dev2 -->|"corrections"| Claude2
    end

    subgraph Audit["Audit phase (both active)"]
        direction LR
        Dev3["Developer"] -->|"audit tasks"| Claude3["Claude Opus"]
        Claude3 -->|"analysis + diagrams"| Dev3
        Dev3 -->|"cross-check"| GPT3["ChatGPT"]
        GPT3 -->|"validation"| Dev3
        Repo3[("Repository")] -->|"HEADERS.md"| GPT3
    end

    Planning --> Implementation
    Implementation --> Audit

    style Planning fill:#5c4a1a,stroke:#ccaa44,color:#ffeeaa
    style Implementation fill:#1a3a5c,stroke:#4488ff,color:#99ccff
    style Audit fill:#2d5a1a,stroke:#66bb44,color:#ccffcc
```

### Model selection: Opus vs Sonnet

The project used Claude Opus throughout implementation. In retrospect, a mixed approach
would have been more efficient:

- **Sonnet** is well-suited for implementation grunt work: writing repository methods,
  adding translation keys, wiring routes, creating templates. It follows patterns
  reliably and generates correct code from clear specs.
- **Opus** earns its cost on architectural judgment, spec interpretation, governance
  enforcement, and nuanced reasoning. The Dutch language analysis of "modereren,"
  the doc-rewrite boundary violation catch, and the spec contradiction detection all
  required Opus-level reasoning.

A more efficient workflow for future projects:

1. Use Sonnet for building from clear specs (vertical slice implementation).
2. Use Opus for auditing end state, checking alignment, and resolving ambiguity.
3. Investigate whether Codex fits the implementation role — potentially replacing
   Sonnet for code generation tasks where autonomous execution is appropriate.

### Implementation process: vertical slices

Development followed a slice-based pattern. Each slice was a complete feature
implemented end-to-end:

1. **Foundation** — Composer, PDO, Twig, PicoCSS, front controller, routing.
2. **i18n** — Translation infrastructure, language switching, three locale files.
3. **Post listing** — PostRepository, pagination, sorting, index template.
4. **Authentication** — AuthService, login/logout, session management.
5. **Post CRUD** — Create, edit, delete with slug generation and ownership checks.
6. **Comments + moderation + blacklist** — CommentRepository, BlacklistService,
   soft-delete with deletion reasons, blacklist enforcement on posts and comments.
7. **Search** — Search route, repository methods, integrated into index template.
8. **Last visited cookie** — Cookie logic, footer display, translation keys.
9. **WYSIWYG + sanitization** — TinyMCE (self-hosted via Composer), HTMLPurifier,
   sanitization on save for both posts and comments.

Each slice was tested manually before committing and moving to the next. This kept
the application functional at every commit and avoided large, risky integration steps.

This vertical slice workflow proved effective enough during the project that it was
formalized into the DEV_SOP as a standing implementation process rule
(see `DEV_SOP.md`, Implementation Process section).

---

## What the scaffolding prevented

Concrete examples of drift or errors caught by the governance system:

1. **Doc rewrite incident** — Claude silently modified decisions.md and architecture.md
   to match current code. The ai-context.md rule ("docs are authoritative; assistants
   must propose changes and not overwrite without explicit request") was added as a
   direct result. The content of the changes was correct, but the process violated
   the project's governance model.

2. **Spec contradiction catch** — The project owner proposed restricting comment
   moderation to MODERATOR/ADMIN roles. Claude flagged this as contradicting the
   assignment spec, which grants moderation to all logged-in authors. The DEV_SOP
   rule "ambiguity is always surfaced" applied to the human collaborator, not just
   the AI. (See `docs/conversation-moderation-permissions.md`.)

3. **Decisions.md drift detection** — The sanitization policy was documented as
   "on output" but implemented as "on save." This was caught during audit and the
   documentation was updated with an explicit revision note explaining the change.

4. **Blacklist false positives** — ChatGPT identified that substring matching would
   cause "class" to trigger on "ass." Fixed with Unicode word-boundary regex before
   it surfaced during demonstration.

5. **403/404 inconsistency** — ChatGPT flagged that the code returned HTTP 403 status
   codes but rendered a 404 template. Fixed with a dedicated 403 template and
   translation keys across all three locales.
