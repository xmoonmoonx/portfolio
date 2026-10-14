# Services & Infrastructure — Current State

Last Updated: 2026-03-09_

This diagram reflects the **actual implementation** as of today.
Classes styled in red are planned in `architecture.md` but **not yet implemented**.
Their method signatures are aspirational (from the original PlantUML diagram).

```mermaid
classDiagram
    direction TB

    %% ── Domain entities (reference) ─────────────────────────

    class User {
        -id: int
        -username: string
        -displayName: string
        -passwordHash: string
        -email: string
        -role: UserRole
        -createdAt: DateTimeImmutable
        -deletedAt: DateTimeImmutable?
        +isActive() bool
        +hasRole(role: UserRole) bool
    }

    class Post {
        -id: int
        -authorId: int
        -title: string
        -slug: string
        -content: string
        -publishedAt: DateTimeImmutable
        -updatedAt: DateTimeImmutable?
        -status: PostStatus
        +isPublished() bool
    }

    class Comment {
        -id: int
        -postId: int
        -parentCommentId: int?
        -createdByUserId: int?
        -visitorName: string?
        -content: string
        -ipAddress: string?
        -createdAt: DateTimeImmutable
        -deletedAt: DateTimeImmutable?
        -deletedByUserId: int?
        -deletionReason: string?
        -purgedAt: DateTimeImmutable?
        -purgedByUserId: int?
        +isDeleted() bool
        +isPurged() bool
    }

    %% ── Repositories (implemented) ──────────────────────────

    class UserRepository {
        +findById(id: int) User?
        +findByUsername(username: string) User?
    }

    class PostRepository {
        +findById(id: int) Post?
        +findBySlug(slug: string) Post?
        +listPublished(limit: int, offset: int, sort: string) array
        +countPublished() int
        +search(term: string, limit: int, offset: int, sort: string) array
        +countSearch(term: string) int
        +save(post: Post) int
        +slugExists(slug: string) bool
        +delete(id: int) void
    }

    class CommentRepository {
        +findById(id: int) Comment?
        +findByPostId(postId: int) array
        +countByPostId(postId: int) int
        +save(comment: Comment) int
        +softDelete(commentId: int, deletedByUserId: int, reason: string) void
    }

    class BlacklistRepository {
        +findAll() string[]
    }

    %% ── Services (implemented) ──────────────────────────────

    class AuthService {
        +login(username: string, password: string) User?
        +logout() void
        +currentUser() User?
    }

    class BlacklistService {
        -words: array?
        +check(text: string) string[]
    }

    class SanitizationService {
        +sanitize(html: string) string
        +sanitizeComment(html: string) string
    }

    class Slugger {
        +slugify(title: string) string
    }

    class Translator {
        -locale: string
        -fallback: string
        +t(key: string, params: array) string
        +setLocale(locale: string) void
        +getLocale() string
    }

    %% ── Services (NOT YET IMPLEMENTED) ──────────────────────

    class PostService {
        +createPost(author: User, title: string, content: string) Post
        +editPost(actor: User, postId: int, title: string, content: string) Post
        +deletePost(actor: User, postId: int) void
    }

    class CommentService {
        +addComment(postId: int, visitorName: string, content: string, ip: string) Comment
        +addReply(postId: int, parentId: int, visitorName: string, content: string, ip: string) Comment
        +deleteComment(actor: User, commentId: int, reason: string) void
    }

    class PermissionService {
        +canEditPost(actor: User, post: Post) bool
        +canDeletePost(actor: User, post: Post) bool
        +canDeleteComment(actor: User, comment: Comment) bool
        +canPurge(actor: User) bool
    }

    %% ── Styling ─────────────────────────────────────────────

    style PostService fill:#5c1a1a,stroke:#ff4444,color:#ff9999
    style CommentService fill:#5c1a1a,stroke:#ff4444,color:#ff9999
    style PermissionService fill:#5c1a1a,stroke:#ff4444,color:#ff9999

    style SanitizationService fill:#1a3a5c,stroke:#4488ff,color:#99ccff
    style Translator fill:#1a3a5c,stroke:#4488ff,color:#99ccff

    %% ── Dependencies (implemented) ──────────────────────────

    AuthService --> UserRepository
    BlacklistService --> BlacklistRepository
    Slugger --> PostRepository
    PostRepository --> Post
    UserRepository --> User
    CommentRepository --> Comment
    %% ── Dependencies (planned) ──────────────────────────────

    PostService --> PostRepository
    PostService --> Slugger
    PostService --> BlacklistService
    PostService --> SanitizationService
    PostService --> PermissionService

    CommentService --> CommentRepository
    CommentService --> BlacklistService
    CommentService --> SanitizationService
    CommentService --> PermissionService

    PermissionService --> User
    PermissionService --> Post
    PermissionService --> Comment
```

## Legend

| Color | Meaning |
|---|---|
| Default styling | Implemented and originally planned |
| Blue | Implemented but not in the original PlantUML diagram (emerged during development) |
| Red | Planned in architecture.md, not yet implemented. Logic currently lives in `public/index.php` handlers |

## Notes

- **PostService, CommentService, PermissionService** are the planned refactor targets. Their orchestration logic (validate → blacklist → sanitize → save, and ownership/role checks) currently lives inline in `index.php` request handlers.
- **Translator** and **SanitizationService** were not in the original PlantUML diagram but exist in the implementation.
- **MailerService** and **LastVisitService** from the original diagram are omitted — MailerService is intentionally skipped (Opdracht 4.2), LastVisitService is handled by a simple cookie in `index.php`.
