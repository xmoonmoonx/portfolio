# Assignment Specification — PHP Blog

Extracted from the official PHP final assignment ("Eindopdracht PHP").
This document is a structured working reference, not a verbatim copy.

Architectural decisions responding to these requirements are defined in:
- docs/decisions.md
- docs/architecture.md

This specification distinguishes between:

- Mandatory (required to pass)
- Advanced Mandatory (required after the core works)
- Bonus (not required)

Opdracht 4.2 (Symfony Mailer) is intentionally skipped.
Opdracht 8 is a bonus assignment and not required.

---

# 1. Foundation

## Data Storage (Mandatory) — Opdracht 2.1

The system must support persistent storage of:

- Users (authors)
- Blog posts
- Comments

The chosen storage mechanism must allow the system to be structured in such a way
that the data source could theoretically be swapped later without breaking the
rest of the application (repository abstraction principle).

(Concrete implementation choice is defined in decisions.md.)

---

## Project Structure (Mandatory) — Opdracht 2.2

The project must:

- Have a root directory for the application.
- Contain subdirectories for assets (images, styles, etc.).
- Separate logic and presentation.
- Follow clean structural organization.

(Project structure is defined in architecture.md.)

---

# 2. Core Blog Functionality (Mandatory)

## Posts Overview (Mandatory) — Opdracht 3.1

Each blog post must contain:

- Title
- Author
- Publication date
- Full content

The index page must:

- Display posts in reverse chronological order (newest first).
- Truncate post content to a sensible character limit.
- Link each truncated post to its full post page.

Clicking a post must:

- Navigate to a dedicated post page.
- Show the full content.
- Show associated comments.

---

## Authentication & Authorization (Mandatory) — Opdracht 3.2

The system must include:

- A login system with at least three authors.
- Each author must have:
  - Username
  - Password
  - Linked email address

Only logged-in authors may:

- Create posts
- Edit posts
- Delete posts

Authors may only edit or delete their own posts.

All SQL operations must use prepared statements.

---

## Routing (Mandatory) — Opdracht 3.3

Each post must have a clean URL.

Example:
- /wat-een-feest

Not:
- /page.php?post=wat-een-feest

Requirements:

- No `.php` extensions in URLs.
- No query strings in post URLs.
- Each post must have its own dedicated page.

---

## Last Visited Cookie (Mandatory) — Opdracht 3.4

The system must:

- Store the visitor's last visit timestamp using cookies.
- Display this timestamp in the header or footer on return visits.
- Apply this behavior to all visitors (logged-in or not).

---

# 3. Comments & Moderation (Advanced Mandatory)

## Comments (Advanced Mandatory) — Opdracht 4.1

All visitors (including anonymous users) must be able to:

- Post comments under blog posts.

When a comment is created:

- The commenter's IP address must be stored.
- The IP address must not be publicly displayed.

Logged-in authors must be able to:

- Moderate (delete) comments.

When a comment is deleted:

- A replacement message must appear (no visual "gaps").
- The moderator must be able to provide a deletion reason.
- The replacement message must reflect that reason
  (e.g., "Dit bericht is verwijderd wegens ongepaste inhoud.").

Comment threading (comment-on-comment depth) is a bonus in the original brief.
Architectural depth limitations are defined in decisions.md.

---

## Email Notifications (Omitted) — Opdracht 4.2

The requirement to send email notifications upon new comments
(Symfony Mailer integration) is intentionally skipped.

---

# 4. Index Controls (Mandatory)

## Limiting Results (Mandatory) — Opdracht 5.1

The index page must:

- Limit the number of visible posts.
- Still allow access to older posts.

Acceptable implementations include:

- Pagination
- Adjustable limit parameters

---

## Sorting (Mandatory) — Opdracht 5.2

The user must be able to choose the sort order of posts.

Required options:

1. Reverse chronological (default)
2. Chronological
3. Author alphabetical (A–Z)
4. Author reverse alphabetical (Z–A)

Sorting must respect the active post limit.

---

# 5. Search & Validation (Mandatory)

## Search Functionality (Mandatory) — Opdracht 6.1

The system must allow searching by:

- Title
- Author
- Content
- Any combination of the above

Search results must:

- Display in an overview format.
- Link to the full post page.

---

## Blacklist (Mandatory) — Opdracht 6.2

The system must:

- Define a blacklist of at least 10 prohibited words.
- Prevent usage of these words in:
  - Posts
  - Comments

If a prohibited word is detected:

- Show an error message.
- Prevent submission.

---

# 6. WYSIWYG Editor (Mandatory) — Opdracht 7

A WYSIWYG editor (TinyMCE or CKEditor) must be integrated.

It must replace:

- Post creation fields
- Post editing fields
- Comment text fields

Since HTML will be stored:

- Output must be properly sanitized.
- The system must be protected against misuse and XSS.

---

# 7. Bonus Features (Not Required)

## Like/Dislike System — Opdracht 8.1 (Bonus)

Optional implementation:

- Like/dislike buttons for comments.
- Display net score (can be negative).
- One vote per unique IP address per comment.

## Open Extension — Opdracht 8.2 (Bonus)

Optional additional features at the developer's discretion.

---

# Non-Functional Requirements

The final system must:

- Be built from scratch (no CMS, no full frameworks).
- Use OOP principles.
- Avoid code duplication.
- Separate logic and presentation.
- Use prepared statements for database interaction.
- Handle all user input properly.
- Display no PHP notices, warnings, or errors.
- Be visually presentable (layout, typography, color).
- Be responsive and functional on mobile devices.
- Ideally be deployable to a publicly accessible web server.
