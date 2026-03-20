---
name: php-coding
description: Use when writing, reviewing, or refactoring PHP code. Provides concrete examples for strict types, PHP 8+ features, guard clauses, DTOs, immutability, dependency injection, and security patterns.
---

# Skill: PHP Coding Examples

Reference examples for PHP best practices. Apply these patterns when writing PHP code.

---

## Strict Types & Type Hints

```php
<?php

declare(strict_types=1);

namespace App\Service;

class OrderService
{
    public function __construct(
        private readonly OrderRepository $repository,
        private readonly LoggerInterface $logger,
    ) {}

    public function createOrder(array $data): Order { /* ... */ }

    /** @param array<int, string> $items */
    public function processItems(array $items): array { /* ... */ }

    public function find(int|string $id): ?User { /* ... */ }
}
```

---

## PHP 8+ Features

**Constructor property promotion + readonly:**
```php
class User
{
    public function __construct(
        public readonly int $id,
        public readonly string $email,
        public readonly DateTimeImmutable $createdAt,
    ) {}
}
```

**Enums instead of constants:**
```php
enum Status: string
{
    case PENDING = 'pending';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
}

if ($order->status === Status::APPROVED) { /* ... */ }
```

**Nullsafe operator:**
```php
// ❌ OLD
$country = null;
if ($user !== null && $user->getAddress() !== null) {
    $country = $user->getAddress()->getCountry();
}

// ✅ MODERN
$country = $user?->getAddress()?->getCountry();
```

**Spread instead of array_merge():**
```php
$result = [...$defaults, ...$options];
$updated = [...$original, 'key' => 'new value'];
```

**Static closures:**
```php
// ✅ Doesn't use $this → static
$filtered = array_filter($items, static fn ($item) => $item->isActive());

// ✅ Uses $this → no static
$callback = fn (int $id) => $this->repository->find($id);
```

---

## Guard Clauses

```php
// ❌ BAD: nested complexity
public function processOrder($order)
{
    if ($order->isValid()) {
        if ($order->isPaid()) {
            if ($order->hasStock()) {
                // deep nesting...
            }
        }
    }
}

// ✅ GOOD: early returns
public function processOrder(Order $order): void
{
    if (!$order->isValid()) {
        throw new InvalidOrderException();
    }

    if (!$order->isPaid()) {
        throw new UnpaidOrderException();
    }

    if (!$order->hasStock()) {
        throw new OutOfStockException();
    }

    // process order
}
```

---

## Return vs Exception

```php
public function generateKeys(string $zone, int $algorithm): void
{
    // Bad input from caller → InvalidArgumentException
    if (!isValidZoneName($zone)) {
        throw new \InvalidArgumentException('Invalid zone name: ' . $zone);
    }

    // Normal early exit (not an error) → return
    if ($this->keysExist($zone, $algorithm)) {
        io()->warning('Keys already exist for this zone');
        return;
    }

    // External failure → RuntimeException
    $result = $this->runKeyGeneration($zone, $algorithm);
    if (!$result->isSuccessful()) {
        throw new \RuntimeException('Key generation failed: ' . $result->getErrorOutput());
    }
}
```

Decision tree:
```
Is this an error?
├── NO  → return (optionally log a warning)
└── YES → throw
    ├── Bad input from caller?    → InvalidArgumentException
    ├── Invalid object state?     → LogicException
    └── External/runtime failure? → RuntimeException (or custom)
```

---

## DTOs

```php
class UserDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $email,
        public readonly string $name,
        public readonly ?string $avatar,
    ) {}

    public static function fromEntity(User $user): self
    {
        return new self(
            id: $user->getId(),
            email: $user->getEmail(),
            name: $user->getName(),
            avatar: $user->getAvatar(),
        );
    }
}
```

**Nested DTOs:**
```php
class OrderDTO
{
    public function __construct(
        public readonly int $id,
        public readonly UserDTO $customer,
        /** @var OrderItemDTO[] */
        public readonly array $items,
    ) {}

    public static function fromEntity(Order $order): self
    {
        return new self(
            id: $order->getId(),
            customer: UserDTO::fromEntity($order->getCustomer()),
            items: array_map(
                static fn (OrderItem $i) => OrderItemDTO::fromEntity($i),
                $order->getItems()->toArray(),
            ),
        );
    }
}
```

Use DTOs for: API responses, event payloads, form input, service-to-service communication.
Do NOT use DTOs for: internal service method calls, simple CRUD with no transformation.

---

## Immutability & Value Objects

```php
class Money
{
    public function __construct(
        public readonly int $amount,
        public readonly string $currency,
    ) {}

    public function add(Money $other): self
    {
        if ($this->currency !== $other->currency) {
            throw new CurrencyMismatchException();
        }

        return new self(
            amount: $this->amount + $other->amount,
            currency: $this->currency,
        );
    }
}
```

---

## Dependency Injection

```php
// ✅ GOOD: depends on interface, injected via constructor
class OrderProcessor
{
    public function __construct(
        private readonly LoggerInterface $logger,
        private readonly MailerInterface $mailer,
        private readonly PaymentGateway $gateway, // interface, not StripeGateway
    ) {}
}
```

---

## Security

**Parameterized queries (Doctrine):**
```php
// ❌ DANGEROUS
$sql = "SELECT * FROM users WHERE email = '" . $email . "'";

// ✅ GOOD
$this->createQueryBuilder('u')
    ->where('u.email = :email')
    ->setParameter('email', $email);
```

**Password hashing:**
```php
$hashedPassword = password_hash($password, PASSWORD_ARGON2ID);
if (password_verify($inputPassword, $hashedPassword)) { /* ... */ }
```

**File uploads:**
```php
private const ALLOWED_MIME_TYPES = ['image/jpeg', 'image/png', 'application/pdf'];
private const MAX_FILE_SIZE = 5 * 1024 * 1024;

public function upload(UploadedFile $file): string
{
    if (!in_array($file->getMimeType(), self::ALLOWED_MIME_TYPES, true)) {
        throw new InvalidFileTypeException();
    }

    if ($file->getSize() > self::MAX_FILE_SIZE) {
        throw new FileTooLargeException();
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $file->guessExtension();
    $file->move($this->uploadDirectory, $filename);

    return $filename;
}
```

**Logging:**
```php
// ✅ GOOD
$this->logger->warning('Failed login attempt', [
    'email' => $email,
    'ip' => $request->getClientIp(),
]);

// ❌ BAD — never log sensitive data
$this->logger->info('User registered', ['password' => $password]);
```
