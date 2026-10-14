# Architectural Decisions

_Last updated intentionally on: 2026-03-09_

---

## Authority

This document is **normative** (planning authority).

- It defines locked architectural and policy decisions.
- Code must conform to this document.
- If code and this document disagree, assume the code has drifted.
- Changes to this document require explicit, conscious decision.
- Assistants must propose changes and wait for approval before modifying this file.

This file does not follow the code.  
The code follows this file.

---

This document captures all locked architectural decisions for the PHP blog assignment.
It exists to prevent re-deciding the same things repeatedly and to make AI-assisted
development deterministic and reproducible.

---

## Language & Runtime

- PHP 8.2.x (XAMPP default for macOS)
- `declare(strict_types=1);` used in all files we control
- MariaDB as database
- PDO (PHP Data Objects) used for all database access

---

## Dependency Management

- Composer is used for:
  - Autoloading (PSR-4)
  - Twig templating
  - PHPStan (static analysis)
  - PHPUnit (optional testing)

Composer is required and not optional.

---

## Templating

- Twig is used as the templating engine.
- No database calls inside templates.
- Templates contain presentation logic only.
- Domain and Service layers must remain Twig-agnostic.

---

## Frontend (UI Layer)

- CSS: PicoCSS (classless) — committed.
- Rendering: Server-rendered pages (not an SPA).
- JavaScript: Optional and minimal; no JS frameworks planned.

---

## Project Structure

- `public/` is the web root (only publicly accessible directory).
- `src/` contains all application code.
- `templates/` contains Twig templates.
- `docs/` contains diagrams and architectural documentation.
- `tools/` contains development scripts only.
- `public/` contains bootstrap, routing, and thin request handlers.
- Domain logic, validation, and persistence live in `src/`.

---

## Roles & Permissions

Single `User.role` field using enum-like values:

- AUTHOR
- MODERATOR
- ADMIN (site owner, super-role)

ADMIN:

- Full system control
- Can purge content
- Can deactivate users

MODERATOR:

- Can moderate and soft-delete content
- Cannot purge system-level data

AUTHOR:

- Can create/edit/delete own content

> **Specification alignment note:**  
> The assignment specification grants comment moderation rights to all logged-in authors
> (“ingelogde auteurs”). While the original architectural model distinguished moderation
> privileges by role (AUTHOR / MODERATOR / ADMIN), the implementation follows the
> specification’s broader permission model.
>
> This is an intentional spec-alignment decision, not an incomplete implementation.
> See rejected-decisions.md for discussion and rationale.

---

## Content Model

### Posts

- Each Post has exactly one Author (User).
- Slugs are immutable after creation.
- Slug uniqueness enforced via numeric suffixing (`-2`, `-3`, etc.).
- Post content may contain HTML.
- Sanitization occurs on save (via HTMLPurifier), not on output.

  This decision was revised after implementation. The original design plan
  was to sanitize on output, but the implementation sanitizes user HTML
  before it is stored in the database.

  Sanitizing on save ensures unsafe markup never reaches persistent storage
  and simplifies template rendering. Templates therefore render post content
  using Twig's `|raw` filter, relying on the stored HTML already being safe.

### Comments

- One-level threading maximum.
- `parentCommentId` included structurally.
- Depth enforcement (max depth = 1) handled in Service layer.
- No Reddit-style nested trees.

> **Implementation status note:**  
> One-level threading is architecturally planned.  
> The current implementation creates only top-level comments; reply depth
> enforcement will be introduced when CommentService is implemented.
>
> This is an implementation staging choice, not a design change.

---

## Deletion & Moderation Model

Soft-delete system with purge option.
Applies to comments (mandatory) and users (deactivation). Posts use hard delete.

Soft delete:

- Replace content with:
  - `[deleted by user]`
  - `[deleted by moderator]`
  - `[deleted by admin]`
- Metadata remains intact.
- Audit fields preserved.

> **Implementation alignment note:**  
> The architectural model describes role-labelled replacement messages
> (e.g., “[deleted by moderator]”).  
> The current implementation instead shows a moderator-provided deletion reason
> via a generic replacement message template.
>
> This preserves the assignment requirement (“replacement message, no gaps”)
> while allowing more informative moderation feedback.
> The role-labelled pattern remains a valid future refinement.

Purge (ADMIN only, P2):

- Scrub content
- Null IP address
- Preserve audit metadata
- Maintain referential integrity

> **Implementation alignment note:**  
> Purge is structurally supported in the database schema but not implemented
> in the current application logic. It remains a planned P2 feature.
> See rejected-decisions.md for rationale and scope control.

Deleted users:

- Deactivated, not hard-deleted.
- Content remains attributable.
- Optional bulk comment redaction available.

Moderator actions must be traceable.

---

## Data & Privacy

- IP addresses may be stored temporarily for moderation purposes.
- IP addresses can be nulled during purge.
- No unnecessary PII stored.
- GDPR awareness acknowledged.

---

## Search & Pagination

- Search implemented using SQL `LIKE`.
- Pagination implemented using `LIMIT` / `OFFSET`.
- No external search engines (e.g., Elasticsearch) used.

---

## Validation & Business Logic

- Validation lives in Service layer for business rules (blacklist, permissions, domain constraints).
- Basic presence checks (e.g. required fields) may occur in request handlers.
- Repositories handle SQL and persistence only.
- No business logic inside repositories.
- No business logic inside templates.

---

## Internationalization (i18n)

- UI chrome (navigation, buttons, labels, error messages) is translatable.
- Supported languages: Dutch, English, Spanish.
- All user-facing strings go through a translation layer from day one.
- Translation approach: PHP array files per locale + custom Twig `t()` function.
- Language preference stored via session or cookie.
- Blog content (posts, comments) is NOT translated — only UI chrome.
- This is a personal goal, not an assignment requirement.

---

## Static Analysis & Testing

- PHPStan used for static analysis (committed).
- PHPUnit considered for lightweight tests near the end (time permitting).

---

## Explicitly Out of Scope

- Deep nested comment threading
- Real-time systems
- Redis or caching layers
- Complex search indexing
- Full forum pivot
- Frameworks like Laravel or Symfony

---

## Design Philosophy

- Explicit over implicit
- Strict typing over weak coercion
- Service orchestration over fat controllers
- Clear responsibility boundaries
- Minimal magic
