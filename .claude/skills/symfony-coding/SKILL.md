---
name: symfony-coding
description: Use when writing, reviewing, or refactoring Symfony code. Enforces project conventions for routing, controllers, authorization, input mapping, repositories, and API responses.
user-invocable: false
---

# Symfony Conventions

Project-specific conventions for Symfony 7/8. Apply these when writing Symfony code.

For code examples, see [examples/symfony-patterns.md](examples/symfony-patterns.md).

---

## Routing

Always use `#[Route]` attributes. Never use YAML or XML routing files.
Group related routes with a class-level `#[Route]` prefix.

---

## Input Mapping

Use `#[MapRequestPayload]` to map a JSON body to a DTO.
Use `#[MapQueryParameter]` to map individual query parameters.
Never parse `$request` manually.

---

## Authorization

Use `#[IsGranted]` for role checks — supports `message` and `statusCode` options.
Use **Voters** for ownership and state-based rules. Never put authorization logic in services or entities.

---

## Controllers

Controllers orchestrate only — no business logic, no queries. Inject services via constructor.
Never serialize Doctrine entities directly. Always return DTOs.

---

## Repositories

Encapsulate all queries in repository methods. Never write DQL or QueryBuilder calls in controllers or services.

---

## Forms

Use `AbstractType` classes. Never build forms inline in controllers.
CSRF protection is enabled by default — do not disable it.

---

## Package Config Format

Prefer PHP config files over YAML for package configuration (Symfony 7+ convention).

---

## Rate Limiting

Use `RateLimiterFactory` for login endpoints and any sensitive action.
