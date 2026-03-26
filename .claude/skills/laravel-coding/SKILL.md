---
name: laravel-coding
description: Use when writing, reviewing, or refactoring Laravel code. Enforces project conventions for controllers, Form Requests, authorization, Eloquent scopes, API resources, and services.
user-invocable: false
---

# Laravel Conventions

Project-specific conventions for Laravel 12/13. Apply these when writing Laravel code.

For code examples, see [examples/laravel-patterns.md](examples/laravel-patterns.md).

---

## Controllers

Controllers orchestrate only — no business logic, no queries. Use constructor injection.
Delegate validation to Form Request classes. Delegate logic to services.

---

## Validation

Always use `FormRequest` classes. Never validate inline in controllers.
Use `$request->validated()` for all data, or `$request->safe()->only()`/`->except()` for partials.

---

## Authorization

Use the `authorize()` method in `FormRequest` for combined validation + authorization.
Use **Policies** for model-specific authorization.
Use **Gates** for actions not tied to a specific model (e.g., admin dashboard access).
Never put authorization logic in controllers or services.

---

## Services

Put all business logic in dedicated service classes. Never in controllers, never in models.

---

## Eloquent

Use `#[Scope]` attribute for local scopes (Laravel 12+). Never write raw query logic in controllers.
Encapsulate complex queries in repository classes.

---

## API Resources

Always use `JsonResource` classes for API responses. Never serialize Eloquent models directly.

