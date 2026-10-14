# Development SOP

This document defines the internal operating principles for this repository.
Its purpose is to preserve clarity, ownership, and system integrity over time.

These guidelines apply to:

- human contributors
- AI-assisted development
- future maintenance

They are intentionally minimal and may evolve only when real pressure emerges.

---

## Rule 1 — Good-Faith Judgment

Good-faith judgment overrides all other rules, provided no silent assumptions
are made.

Rules exist to support clarity and outcomes, not to be followed rigidly.
Judgment may bypass any guideline if doing so improves understanding or flow,
as long as all assumptions are surfaced explicitly.

---

## Ambiguity Handling

Ambiguity is always surfaced and never silently assumed in code-related
decisions.

By default:

- ambiguity is interrupted lightly and resolved conversationally
- escalation is pressure-based and context-driven

Judgment may be used to interrupt again if unresolved ambiguity begins to
affect correctness or clarity, even without a context change.

Formalization is optional and only suggested when a pattern persists over time.

---

## Assumptions

Assumptions are allowed only if explicit.

The level of explicitness is tiered by impact:

- **Low impact**: inline acknowledgement is the minimum
- **Medium impact**: brief confirmation before proceeding
- **High impact**: stop and decide explicitly

Silent assumptions are never acceptable.

---

## Emergent Patterns

Some patterns only become visible over time.

If the same clarification, workaround, or ambiguity appears repeatedly and
continues to reappear across different contexts, it may be worth formalizing
as an SOP.

This is a suggestion, not a requirement.
The default response is to notice and continue working.

---

## Language Conventions

Code and other machine-facing language align with dominant ecosystem
conventions (e.g. American English spelling for identifiers).

Comments and documentation prioritize clarity over spelling conventions.

---

## Reliability

Reliability matches stakes: avoid silent failure and indefinite loading;
surface errors clearly and degrade gracefully where appropriate.

---

## Implementation Process

If working on a greenfield project, implement it using a vertical slice
pattern.

Each slice is a complete feature implemented end-to-end: domain objects,
repositories, services, routes, templates, and translations. Each slice
must produce a user-visible capability that can be manually tested before
committing and moving to the next.

This approach keeps the application functional at every commit and avoids
large, risky integration steps. It works particularly well with AI-assisted
development because each slice provides a clear, bounded task with testable
output.

Slices should not be merged or parallelized without explicit justification.
