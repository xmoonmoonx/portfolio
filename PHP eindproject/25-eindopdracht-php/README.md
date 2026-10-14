# PHP Blog — Final Assignment

A blog application built in PHP with MariaDB, Twig, and a layered OOP architecture.

This repository contains both the application code and the governance, documentation, and tooling designed to support responsible human–AI collaboration.

---

## Quick Start

### 1. Install dependencies
```bash
composer install
```

### 2. Database setup
Create a MariaDB database and run in this order:

```bash
mysql -u root -p < database/schema.sql
mysql -u root -p blog < database/seed.sql
mysql -u root -p blog < database/seed-posts.sql
```

### 3. Configure database connection
Edit:

```
config/database.php
```

### 4. Run locally (XAMPP or any PHP web server)
Point your web server to:

```
public/
```

For local testing or running the project, only the application setup steps
above are required. The tooling scripts are optional and only support the
documentation/governance workflow.

---

## Optional contributor tooling setup (one time)

These scripts are only needed if you want to use the repository’s
documentation automation and Git hook workflow while developing.

They are **not required** to run or evaluate the application itself.
This project includes Git hooks and shell tooling that keep documentation
synchronized with the codebase.

The tooling scripts are Bash-based and intended for Unix-like environments
(macOS/Linux, or compatible shells such as WSL/Git Bash).

### Make scripts executable
```bash
chmod +x tools/*.sh
chmod +x tools/githooks/pre-commit
```

### Enable Git hooks
```bash
bash tools/setup-hooks.sh
```

### What the hooks do

On every commit:

- Regenerates `docs/project-structure.txt`
- Extracts file headers into:
  - `docs/HEADERS.md`
  - `docs/HEADERS_BROKEN.md`

This prevents documentation drift.

---

## Project Structure

```
public/        → Front controller + static assets  
src/           → Domain, Services, Repositories  
templates/     → Twig templates  
config/        → Configuration (PDO, etc.)  
database/      → Schema + seed data  
tools/         → Documentation tooling + git hooks  
docs/          → Governance, architecture, diagrams  
translations/  → i18n locale files  
```

---

## Documentation

For architecture, governance, and diagrams:

➡️ See **docs/documentation-index.md**

Key documents:

- `docs/assignment-spec.md` — Assignment requirements  
- `docs/decisions.md` — Locked architectural decisions  
- `docs/architecture.md` — Intended system structure  
- `docs/scaffolding.md` — Governance & AI workflow  
- `docs/diagrams/system-diagrams.md` — System diagrams  

---

## Notes

- Developed with AI assistance (Claude and ChatGPT) under explicit human review and architectural control.
- Governance and documentation were designed to prevent architectural drift.
- Focus was on structure, clarity, and collaboration safety.