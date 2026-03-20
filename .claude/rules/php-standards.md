# PHP Standards

## Strict Types

Always add `declare(strict_types=1);` after the opening `<?php` tag in every PHP file.

## Type Hints

Always type hint parameters, return types, and class properties. Use `mixed` only as a last resort.
Use PHPDoc only for complex generics that PHP cannot express natively (`@param array<int, string>`).

## PHP 8+ Features

- Constructor property promotion instead of separate property declarations
- `readonly` properties for immutable data (prefer by default)
- Named arguments for clarity on multi-parameter calls
- Enums instead of class constants for fixed value sets
- Nullsafe operator `?->` instead of nested null checks
- Spread operator `[...$a, ...$b]` instead of `array_merge()`
- `static fn` / `static function` for closures that don't use `$this`
