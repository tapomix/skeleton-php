# PHP Design

## SOLID

- **S — Single Responsibility**: one class = one reason to change. Controllers orchestrate only; business logic goes in services.
- **O — Open/Closed**: extend behavior via interfaces and composition, not by modifying existing classes.
- **L — Liskov Substitution**: subclasses must be fully substitutable for their parent without altering correctness.
- **I — Interface Segregation**: prefer small, focused interfaces over fat ones. Clients must not depend on methods they don't use.
- **D — Dependency Inversion**: depend on interfaces (abstractions), never on concrete classes. Always inject via constructor.

Never use service locators.

## KISS

Prefer simplicity over cleverness. Break large functions into small, focused ones.
Maximum nesting depth: 3 levels. Methods should stay under ~25 lines.

## DRY

Extract duplicated logic into private methods or dedicated services. Never copy-paste code blocks.

## Guard Clauses

Handle errors and edge cases first. Keep the happy path at the base indentation level.

## Return vs Exception

- Normal early exit (nothing to do) → `return` with optional warning message
- Bad input from caller → `throw new \InvalidArgumentException`
- Invalid object state → `throw new \LogicException`
- External operation failed → `throw new \RuntimeException` (or custom exception)

Never silently swallow failures with `return` when the caller expects success.

## DTOs

Use DTOs for inter-layer data transfer: API responses, event payloads, form input, service-to-service.
DTOs use `readonly` constructor-promoted properties and static factory methods (`fromEntity`, `fromArray`).
Do not use DTOs for internal service calls or simple CRUD with no transformation.

## Immutability & Composition

Prefer `readonly` properties. Mutating methods return a new instance.
Prefer composition with interfaces over inheritance hierarchies.
