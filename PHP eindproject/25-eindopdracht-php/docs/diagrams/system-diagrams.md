# System Diagrams – PHP Blog Project

These diagrams describe the architecture, runtime behavior, data model, and development workflow of the PHP blog project.

They are written in **Mermaid**, so they render directly in Markdown on platforms like GitHub or documentation tools.

> ⚠️ Documentation note  
> Last edited: 2026-03-09
>
> The diagrams in this file describe the **current state of the implementation**.  
> They were generated **after the code was written** as part of a documentation  
> and ownership audit of the project.
>
> These diagrams are **descriptive, not prescriptive**:
>
> - They reflect how the system currently works.
> - They are not architectural requirements the code must satisfy.
> - Future refactors may intentionally diverge from these diagrams.
>
> When using AI assistants, this note exists to prevent the model from  
> modifying code simply to match these diagrams.

---

# 0. Project Overview (Quick Map)

This diagram provides a high-level overview of the system and its main moving parts.  
It shows how user requests flow through the application before reaching the database and returning rendered HTML.

```mermaid
%%{init: {"theme":"neutral","flowchart":{"curve":"basis","nodeSpacing":40,"rankSpacing":60},"sequence":{"diagramMarginX":50,"diagramMarginY":20}}}%%

flowchart LR

User["User / Visitor"] --> Browser["Browser"]

Browser --> App["PHP Blog Application"]

App --> Services["Application Services"]

Services --> Repositories["Repositories"]

Repositories --> DB[(MariaDB)]

App --> Templates["Twig Templates"]
```

---

# 1. Container / Component Architecture

This diagram shows the internal structure of the application and the main modules that compose it.  
It illustrates how the presentation layer, services, repositories, and domain objects depend on each other.

```mermaid
%%{init: {"theme":"neutral","flowchart":{"curve":"basis","nodeSpacing":40,"rankSpacing":60},"sequence":{"diagramMarginX":50,"diagramMarginY":20}}}%%

flowchart TB
  subgraph Public["public/"]
    Index[public/index.php\nFront Controller]
  end

  subgraph Services["src/Service"]
    Auth[AuthService]
    Slugger[Slugger]
    BlacklistSvc[BlacklistService]
    Sanit[SanitizationService]
    I18n[Translator]
  end

  subgraph Infrastructure["src/Infrastructure"]
    PostRepo[PostRepository]
    UserRepo[UserRepository]
    CommentRepo[CommentRepository]
    BlacklistRepo[BlacklistRepository]
  end

  subgraph Domain["src/Domain"]
    Post[Post]
    Comment[Comment]
    User[User]
    PostStatus[PostStatus enum]
    UserRole[UserRole enum]
  end

  DB[(MariaDB)]
  Twig[Twig]
  Translations[translations/*.php]

  Index --> Auth
  Index --> Slugger
  Index --> BlacklistSvc
  Index --> Sanit
  Index --> I18n
  Index --> Twig

  Auth --> UserRepo
  Slugger --> PostRepo
  BlacklistSvc --> BlacklistRepo

  PostRepo --> DB
  UserRepo --> DB
  CommentRepo --> DB
  BlacklistRepo --> DB

  PostRepo --> Post
  PostRepo --> PostStatus
  UserRepo --> User
  UserRepo --> UserRole
  CommentRepo --> Comment

  I18n --> Translations
```

---

# 2. Request Flow (View Post)

This sequence diagram traces a typical read request when a visitor opens a blog post.  
It shows how the request moves from the browser through the application logic, repository layer, and database before returning rendered HTML.

```mermaid
%%{init: {"theme":"neutral","flowchart":{"curve":"basis","nodeSpacing":40,"rankSpacing":60},"sequence":{"diagramMarginX":50,"diagramMarginY":20}}}%%

sequenceDiagram
  actor User
  participant Browser
  participant Index as index.php
  participant PostRepository
  participant MariaDB
  participant Twig

  User->>Browser: open /{slug}
  Browser->>Index: HTTP request
  Index->>PostRepository: findBySlug(slug)
  PostRepository->>MariaDB: SELECT post
  MariaDB-->>PostRepository: row
  PostRepository-->>Index: Post object
  Index->>Twig: render(post.html.twig)
  Twig-->>Browser: HTML page
  Browser-->>User: display page
```

---

# 3. Request Flow (Create Post)

This sequence diagram shows the processing steps involved when an author creates a new post.  
It highlights validation, sanitization, slug generation, and persistence before the user is redirected to the new post.

```mermaid
%%{init: {"theme":"neutral","flowchart":{"curve":"basis","nodeSpacing":40,"rankSpacing":60},"sequence":{"diagramMarginX":50,"diagramMarginY":20}}}%%

sequenceDiagram
  actor Author
  participant Browser
  participant Index as index.php
  participant AuthService
  participant BlacklistService
  participant SanitizationService
  participant Slugger
  participant PostRepository
  participant MariaDB

  Author->>Browser: submit post form
  Browser->>Index: HTTP POST /new

  Index->>AuthService: currentUser()
  AuthService-->>Index: User

  Index->>BlacklistService: check(title/content)
  BlacklistService-->>Index: results

  Index->>SanitizationService: sanitize(content)
  SanitizationService-->>Index: cleaned HTML

  Index->>Slugger: generateSlug(title)
  Slugger->>PostRepository: slugExists(slug)
  PostRepository->>MariaDB: SELECT COUNT(*)
  MariaDB-->>PostRepository: count
  PostRepository-->>Slugger: exists?

  Slugger-->>Index: unique slug

  Index->>PostRepository: save(Post)
  PostRepository->>MariaDB: INSERT post
  MariaDB-->>PostRepository: id
  PostRepository-->>Index: id

  Index-->>Browser: redirect to post
```

---

# 4. Data Model (Database)

This ER diagram shows the structure of the database tables that store users, posts, comments, and blacklist entries.  
It illustrates how entities relate to each other through primary and foreign keys.

```mermaid
%%{init: {"theme":"neutral","flowchart":{"curve":"basis","nodeSpacing":40,"rankSpacing":60},"sequence":{"diagramMarginX":50,"diagramMarginY":20}}}%%

erDiagram
  USERS {
    int id PK
    varchar username
    varchar display_name
    varchar password_hash
    varchar email
    enum role
    datetime created_at
    datetime deleted_at
  }

  POSTS {
    int id PK
    int author_id FK
    varchar title
    varchar slug
    text content
    enum status
    datetime published_at
    datetime updated_at
  }

  COMMENTS {
    int id PK
    int post_id FK
    int parent_comment_id
    int created_by_user_id
    varchar visitor_name
    text content
    varchar ip_address
    datetime created_at
    datetime deleted_at
  }

  BLACKLIST_WORDS {
    int id PK
    varchar word
  }

  USERS ||--o{ POSTS : writes
  POSTS ||--o{ COMMENTS : has
  USERS ||--o{ COMMENTS : writes
```

---

# 5. Development Workflow (AI + Tooling)

This diagram illustrates the workflow used during development, combining AI assistance with structured documentation.  
Architectural decisions are recorded in documentation files to anchor constraints and prevent AI tools from drifting away from the intended design.

```mermaid
%%{init: {"theme":"neutral","flowchart":{"curve":"basis","nodeSpacing":40,"rankSpacing":60},"sequence":{"diagramMarginX":50,"diagramMarginY":20}}}%%

flowchart LR
  Idea[Feature / Requirement] --> AI[Discuss with AI]
  AI --> Decision[Record architectural decisions]

  Decision --> Docs[docs/decisions.md\narchitecture.md\nheader-convention.md]

  Docs --> Code[Implement code changes]

  Code --> Commit[git commit]

  Commit --> Hook[pre-commit hook]

  Hook --> Structure[generate-structure.sh\n→ project-structure.txt]

  Hook --> Headers[extract-headers.sh\n→ HEADERS.md]

  Structure --> Review[Developer review]
  Headers --> Review

  Review --> AI
```

---

# 6. Header Extraction Tooling (Architecture Index)

This diagram shows how structured header blocks embedded in source files are extracted into machine-readable documentation.  
The resulting files create a condensed architecture index that helps both developers and AI tools understand the project structure.

```mermaid
%%{init: {"theme":"neutral","flowchart":{"curve":"basis","nodeSpacing":40,"rankSpacing":60},"sequence":{"diagramMarginX":50,"diagramMarginY":20}}}%%

flowchart LR

  SourceFiles["Source files<br/>src/*.php<br/>public/*.php<br/>optional: *.js / *.mjs"] --> HeaderBlocks["Header blocks<br/>@HEADER_START … @HEADER_END"]

  HeaderBlocks --> Extract["tools/extract-headers.sh"]

  Extract --> Valid["docs/HEADERS.md<br/>Extracted module descriptions"]
  Extract --> Broken["docs/HEADERS_BROKEN.md<br/>Missing or malformed headers"]

  SourceFiles --> Tree["tools/generate-structure.sh"]
  Tree --> Structure["docs/project-structure.txt"]

  Commit["git commit"] --> Hook["pre-commit hook"]
  Hook --> Extract
  Hook --> Tree

  Valid --> Review["Developer / AI review"]
  Structure --> Review

  Review --> Understanding["Architecture overview<br/>without reading entire repo"]
```

Purpose of this tooling:

- Creates a **condensed architecture map of the repository**
- Allows **quick navigation of modules and responsibilities**
- Helps both **humans and AI assistants understand the codebase**
- Prevents large context windows by providing **structured summaries**

This system was inspired by the concept of **Retrieval Augmented Generation (RAG)**:  
instead of relying on a model to remember an entire codebase, relevant structured information is **retrieved and provided as context**.

---

# Notes

These diagrams serve as documentation of:

- System architecture
- Request flows
- Database structure
- Development workflow
- Tooling created during the project
