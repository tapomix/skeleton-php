---
name: commit-message
description: Use when writing or reviewing git commit messages for this project. Provides available scopes, format rules, and examples.
disable-model-invocation: true
---

# Git Commit Messages

## Format

```
[scope] imperative description
```

- No trailing period
- Lowercase, **except** for file names (`README`, `Dockerfile`, ...) and PHP class/entity names
- Imperative verb: `add`, `fix`, `update`, `remove`, `rename`, `rewrite`, `refactor`, `edit`, `change`, ... (non-exhaustive)
- **If unsure about the right scope, ask before committing**

## Multiple scopes

Two topics max, joined with `+`:

```
[scope-a+scope-b] description of both changes
[code+db] fix sql query + create migrations to fix existing records
[libs+conf] require symfony/mailer + add mailer.yaml config
```

## Available scopes

| Scope | Use for |
| --- | --- |
| `[castor]` | `.castor/` directory, castor bootstrap files |
| `[chore]` | tooling, config files (`.editorconfig`, `.gitignore`, `.devcontainer/`, CI, ...) |
| `[claude]` | `.claude/` directory, skills, plans |
| `[cmd]` | Symfony/Laravel commands |
| `[code]` | PHP code — features, fixes, refactoring |
| `[conf]` | configuration files (`.env.dist`, `*.ini`, framework config files) |
| `[cs]` | coding style / QA fixes — add `#tool` suffix (see below) |
| `[db]` | database migrations, seeds |
| `[doc]` | `README.md`, `LICENSE`, `CHANGELOG`, project documentation |
| `[docker]` | compose files, `Dockerfile`, `.dockerignore`, `.docker/` |
| `[front]` | frontend, CSS, design |
| `[libs]` | composer/npm dependencies (`require`, `update`, `remove`) |
| `[test]` | PHPUnit, testing tools and test files |
| `[trans]` | translations |

## `[cs]` suffix convention

Append `#tool` to indicate which QA tool triggered the fix:

```
[cs] fix return type declarations #phpstan
[cs] apply rector rules #rector
[cs] fix trailing spaces and imports #cs-fixer
[cs] fix blade indentation #twig-cs-fixer
```

## Examples

```
[docker] add pgsql service with security hardening
[docker] compose.override.dist.yaml - add mysql and node optional services
[conf] rename ini files to 10/20/30 priority convention
[conf] .env.dist - add optional variables section
[chore] add .editorconfig
[chore] rewrite .gitignore
[castor] add bootstrap files
[claude] add git-commit and infra-docker skills
[doc] rewrite README with workflow and frozen/override table
[code] add Sample entity
[code] fix invoice total calculation
[libs] require symfony/mailer
[db] add user migration + seed
[cs] fix nullable types #phpstan
[cmd] add import:csv command
[trans] add fr/en labels for user module
[front] add responsive layout for dashboard
[test] add unit tests for invoice calculation
```
