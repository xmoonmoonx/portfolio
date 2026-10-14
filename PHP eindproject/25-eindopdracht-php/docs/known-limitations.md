# Known Limitations & Minor Issues

This file documents small inconsistencies, tradeoffs, and known limitations
that do not affect assignment compliance but are noted for transparency and
future improvement.

---

## 1. Editor heading level mismatch

**Issue**  
The WYSIWYG editor (TinyMCE) allows selecting Heading 1, but the backend
sanitization policy disallows `<h1>` tags.

**Impact**  
If a user selects H1, it is silently downgraded/removed during sanitization.
This creates a minor UI–policy mismatch.

**Reason**  
Architectural decision: page-level H1 is reserved for layout structure.
Post content starts at H2 for semantic consistency.

**Future improvement**  
Align TinyMCE configuration with sanitization policy by removing H1 from
available heading options.

---

## 2. Service layer extraction postponed

**Issue**  
Business orchestration logic currently lives in `public/index.php`
instead of dedicated Service classes.

**Impact**  
Slight architectural drift from the intended layered structure.

**Reason**  
Refactor postponed to avoid integration risk close to submission deadline.

**Future improvement**  
Introduce PostService, CommentService, and PermissionService and migrate
orchestration logic out of request handlers.

---

## 3. Purge feature not implemented

**Issue**  
Database schema supports ADMIN purge actions, but application logic does not.

**Impact**  
No user-facing purge capability.

**Reason**  
Feature marked as P2 and not required by assignment specification.

**Future improvement**  
Implement ADMIN purge workflow and audit UI.

---

## Philosophy

Not every improvement belongs in the submission window.

Where tradeoffs were made:
- Functionality required by the assignment was prioritized
- Architectural intent was documented
- Deviations were made explicit

This file supports honest engineering and future maintainability.