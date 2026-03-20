---
name: php-coding
description: Use when writing, reviewing, or refactoring PHP code. Provides concrete examples for strict types, PHP 8+ features, guard clauses, DTOs, immutability, dependency injection, and security patterns.
user-invocable: false
---

# PHP Coding Patterns

Reference patterns for PHP best practices. Apply these when writing PHP code.

For concrete code examples, see [examples/php-patterns.md](examples/php-patterns.md).

---

## Strict Types & Type Hints

Always add `declare(strict_types=1)`. Type-hint all parameters, return types, and properties. Use PHPDoc only for complex generics (`@param array<int, string>`).

---

## PHP 8+ Features

Prefer: constructor property promotion, `readonly` properties, named arguments, enums over constants, `?->` nullsafe operator, spread `[...$a, ...$b]` over `array_merge()`, `static fn` for closures that don't use `$this`.

---

## Guard Clauses

Handle errors and edge cases first with early returns/throws. Keep the happy path at the base indentation level. Never nest more than 3 levels deep.

---

## Return vs Exception

- Normal early exit (nothing to do) → `return` with optional warning
- Bad input from caller → `throw new \InvalidArgumentException`
- Invalid object state → `throw new \LogicException`
- External failure → `throw new \RuntimeException`

Never silently swallow failures with `return` when the caller expects success.

---

## DTOs

Use `readonly` constructor-promoted properties and static factory methods (`fromEntity`, `fromArray`).

Use for: API responses, event payloads, form input, service-to-service.
Do NOT use for: internal service calls, simple CRUD with no transformation.

---

## Immutability & Value Objects

Prefer `readonly` properties. Mutating methods return a new instance.

---

## Dependency Injection

Always depend on interfaces, never concrete classes. Inject via constructor only. Never use service locators.

---

## Security

- SQL: always use parameterized queries or ORM query builders
- Passwords: `password_hash()` with `PASSWORD_ARGON2ID`
- Files: validate MIME type + size, generate random filename, store outside web root
- Logging: never log passwords, tokens, or personal data; DO log security events with IP + user agent
