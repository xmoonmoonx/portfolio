# System Architecture Overview

_Last updated intentionally on: 2026-03-01_

---

## Authority

This document is **normative and forward-looking**.

- It defines the intended system structure and layering.
- It may describe planned components not yet implemented.
- Code should evolve toward this structure.
- If implementation diverges, treat it as architectural drift unless a deliberate plan change is made.
- Assistants must propose changes and wait for approval before modifying this file.

This document represents the architectural target.  
It should not be silently rewritten to match temporary implementation details.

---

This project follows a layered architecture.

The goal is clarity, ownership, and separation of concerns.

---

## High-Level Structure

public/  
→ Entry point (index.php)  
→ Routing + thin request handlers  
→ Calls Services  

src/  

- Domain/
- Service/
- Infrastructure/
- (Controller optional if needed)

templates/ (presentation layer)

# Layer Responsibilities

## 1. Domain Layer

Represents core concepts of the system.

Examples:
- User
- Post
- Comment
- Enums (UserRole, PostStatus)

Domain objects:
- Hold state
- Enforce invariants where appropriate
- Avoid database awareness
- Avoid framework awareness
- Avoid side effects

Domain models should be boring and predictable.

---

## 2. Service Layer

Coordinates business logic.

Examples:
- AuthService
- PostService
- CommentService
- PermissionService
- BlacklistService
- Slugger

Service layer:
- Validates rules
- Enforces permissions
- Orchestrates repositories
- Applies moderation logic
- Applies soft-delete logic

Services may throw exceptions.

---

## 3. Infrastructure Layer

Responsible for:

- Database access (PDO)
- Repositories
- External system interaction

Repositories:
- Translate DB rows into domain objects
- Contain SQL
- Contain no business rules

Infrastructure should not decide policy.

---

# Data Flow Example

Request → public/index.php  
→ Service layer  
→ Repository  
→ Database  
→ Repository  
→ Service  
→ Twig rendering  
→ Response  

---

# Deletion Model

Soft delete:
- Replace content
- Preserve metadata

Purge:
- Scrub content
- Null IP
- Maintain audit history

---

# Threading Model

Comments support:
- parentCommentId
- Maximum depth = 1

Enforced in Service layer.

---

# Separation Principles

- No DB calls inside templates.
- No echo inside domain logic.
- No business logic inside repositories.
- No global state where avoidable.

---

# Philosophy

This architecture favors:

- Explicitness over magic
- Strict typing over coercion
- Service orchestration over fat controllers
- Simplicity over feature creep

The goal is not to build a framework.

The goal is to demonstrate:
- OOP understanding
- System boundaries
- Responsibility separation
- Moderation awareness
- Future extensibility