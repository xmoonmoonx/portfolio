# Header Convention (v1)

This project uses structured header blocks to document PHP and JavaScript
application files in a machine-extractable and human-readable way.

The goal is:

- Fast navigation
- Deterministic AI collaboration
- Lightweight architectural documentation at file level
- No hidden responsibilities

---

# Scope

Headers are required in:

- `src/**/*.php`
- `public/**/*.php` (except minimal front controller if trivial)
- Application-specific JavaScript files

Headers are NOT required in:

- HTML templates (Twig)
- Vendor code
- Tools
- Generated files
- Configuration-only files
- Diagrams or documentation files

Keep the scope narrow and intentional.

---

# Hard Rules

1. The header must be the first meaningful block in the file.
   - Shebang, `<?php`, or `declare(strict_types=1);` may precede it.
   - No imports, executable logic, or application code may appear before the header.
   
2. The header must contain:

   - `@HEADER_START`
   - `@HEADER_END`

   Each on its own line.

3. The header must appear within the first 10 lines of the file
   (including comment wrapper lines).

4. Only one header block per file.

5. Header body (between start and end markers) should not exceed 120 lines.

6. The header must be wrapped in a valid comment block for the file type.

   - PHP / JS:
     ```php
     /*
     ...
     */
     ```

---

# Interpretation (v1)

Headers are **descriptive**, not normative.

- A header describes the file’s current intent and behavior.
- If the header and the code disagree, treat it as a **maintenance smell**:
  - the code may have drifted from the documented intent, **or**
  - the header may be stale or incomplete.
- Resolve disagreements **case by case** by inspecting both, then updating whichever is wrong.
- In practice, headers are often written or refreshed **after** implementation so they reflect reality; when investigating a disagreement, assume either side could be outdated until verified.

---

# Header Schema

Sections listed below are optional but must follow the exact spelling and capitalization shown if used.

Section keys are case-sensitive and must match exactly as written below.
If a section does not apply, it may be omitted entirely or written as `None`.
Order is recommended but not enforced.

Use the following structure:

```text
@HEADER_START
Module: src/Whatever.php
Role: One-line what this file *is*

Purpose:
- Outcome-focused bullet
- Optional: why (1 bullet max)

Primary responsibilities:
- Bullet list (2–5), refer to real symbols if possible

Inputs:
- <input> — <source> — <notes>

Outputs:
- <output> — <consumer> — <notes>

Side effects:
- External interactions outside the file’s inputs/outputs
- Examples: database writes, session state, cookies, filesystem, network
- <db | network | filesystem | session | cookies | DOM> (or “None”)

Dependencies:
- Internal: <modules> (or “None”)
- External: <libs/services> (or “None”)

Key invariants:
- <must remain true>

Failure modes:
- <what commonly breaks / subtle bugs>

If it breaks, check:
- <1–3 pointers: function/class names, routes, templates, queries>

@HEADER_END
```