# Symfony Code Examples

## Routing

```php
#[Route('/api/users', name: 'api.users.')]
class UserController extends AbstractController
{
    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(int $id): JsonResponse { /* ... */ }

    #[Route('', name: 'create', methods: ['POST'])]
    public function create(): JsonResponse { /* ... */ }
}
```

---

## Input Mapping

**Map JSON body to a DTO:**

```php
#[Route('/api/orders', methods: ['POST'])]
public function create(#[MapRequestPayload] CreateOrderInput $input): JsonResponse
{
    $order = $this->orderService->create($input);
    return $this->json(OrderDTO::fromEntity($order));
}
```

**Map query parameters:**

```php
#[Route('/api/products', methods: ['GET'])]
public function list(
    #[MapQueryParameter] int $page = 1,
    #[MapQueryParameter] int $limit = 20,
): JsonResponse { /* ... */ }
```

---

## Authorization

**Role check with custom message and status code:**

```php
#[IsGranted('ROLE_ADMIN', message: 'Access denied.', statusCode: 403)]
class AdminController extends AbstractController { /* ... */ }
```

**Object-level check with Voter:**

```php
#[Route('/posts/{id}/edit', name: 'post_edit')]
#[IsGranted('edit', 'post')]
public function edit(Post $post): Response { /* ... */ }
```

---

## API Responses

```php
return $this->json(UserDTO::fromEntity($user));
return $this->json(array_map(static fn (User $u) => UserDTO::fromEntity($u), $users));
```

---

## Package Config (PHP format)

```php
// config/packages/security.php
use Symfony\Config\SecurityConfig;

return static function (SecurityConfig $security): void {
    $security->accessControl()
        ->path('^/admin')
        ->roles(['ROLE_ADMIN']);
};
```
