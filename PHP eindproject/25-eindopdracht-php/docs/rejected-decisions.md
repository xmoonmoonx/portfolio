# Rejected Decisions

_Last updated intentionally on: 2026-03-09_

---

## Authority

This document is **normative** (scope boundary).

- It records design ideas that were actively considered and intentionally rejected.
- These rejections are conscious decisions, not oversights.
- If a collaborator (human or AI) proposes something listed here, they should read the reasoning before re-raising it.
- Re-opening a rejected decision requires explicit justification for why the original reasoning no longer applies.
- Assistants must not implement anything listed here without the project owner's explicit approval.

This document exists to prevent scope drift and repeated discussions.

---

## 1. Restricting comment moderation to MODERATOR/ADMIN roles

**Temptation:**
Limit comment deletion to ADMIN, MODERATOR, and the post author — excluding regular authors from moderating other people's comments.

**Why it was rejected:**
The original Dutch assignment states:

> "Zorg ervoor dat ingelogde auteurs in staat zijn om geplaatst commentaar te modereren."

"Ingelogde auteurs" means all logged-in authors. The word "modereren" confirms this is about controlling other people's content, not just your own. Additionally, the system has no public registration — all users are hand-seeded and therefore trusted.

Tightening permissions would exceed the spec and contradict the assignment's intent.

**Decision:** Follow spec. Any logged-in user can moderate any comment.

**Discussed:** 2026-03-04 (Claude conversation, saved in `docs/conversation-moderation-permissions.md`)

---

## 2. Adding a VIEWER / COMMENTER user role

**Temptation:**
Create a role for users who can log in and comment but cannot publish posts. Add UI markers distinguishing guest comments from logged-in user comments.

**Why it was rejected:**
The assignment only defines one type of logged-in user: authors ("ingelogde auteurs"). It does not mention roles at all. Our three-role system (AUTHOR, MODERATOR, ADMIN) is already a deliberate architectural extension beyond spec — future schema preparation to support role-based permissions if needed. Adding a fourth role would extend even further from the assignment's intent.

A VIEWER/COMMENTER role would also require registration flow, new permission logic, and seed data — none of which the assignment asks for.

The existing MODERATOR and ADMIN roles remain in the schema as forward-looking design, similar to the purge columns (see #4). They cost nothing to keep and allow future expansion without migration.

**Decision:** No additional roles beyond AUTHOR, MODERATOR, ADMIN. The three-role schema is intentional future preparation, not current feature scope.

**Discussed:** 2026-03-04 (Claude conversation)

---

## 3. Refactoring index.php into PostService / CommentService / PermissionService

**Temptation:**
Extract orchestration logic (validate → blacklist → sanitize → permission check → save) from `index.php` into dedicated service classes, as described in `architecture.md`.

**Why it was postponed:**
Architecturally correct, but not required by the assignment specification.
The refactor would increase structural purity without improving required functionality, and would introduce integration risk near submission. The refactor would introduce new dependency wiring, constructor injections, and routing changes — all potential sources of bugs near submission.

The current architecture is documented, the drift is acknowledged, and the intended target is captured in `architecture.md` and `docs/diagrams/services-current.md`.

**Decision:** Keep working implementation stable. Document the planned architecture. Refactor is a quality improvement task, not a requirement task.

**Discussed:** 2026-03-02 through 2026-03-05 (multiple sessions)

---

## 4. Implementing full purge logic

**Temptation:**
Implement the ADMIN-only purge feature: scrub comment content, null IP address, preserve audit metadata. The database schema already includes `purged_at` and `purged_by_user_id` columns.

**Why it was rejected:**
Not required by the assignment spec. The spec requires soft-delete with replacement messages, which is implemented. Purge is a P2 feature defined in `decisions.md` for future expansion.

Keeping the columns in the schema costs nothing and allows future implementation without migration.

**Decision:** Schema-ready, not feature-ready. Implement only if time permits.

**Discussed:** 2026-03-01 (architecture planning phase)

---

