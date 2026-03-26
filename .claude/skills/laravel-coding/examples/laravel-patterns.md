# Laravel Code Examples

## Controllers

```php
class UserController extends Controller
{
    public function __construct(
        private readonly UserService $userService,
    ) {}

    public function store(StoreUserRequest $request): JsonResponse
    {
        $user = $this->userService->create($request->validated());
        return response()->json(new UserResource($user), 201);
    }
}
```

---

## Form Request — Validation + Authorization

```php
class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', User::class);
    }

    public function rules(): array
    {
        return [
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:12',
            'name'     => 'required|string|max:255',
        ];
    }
}
```

**Partial validated data:**

```php
$validated = $request->safe()->only(['name', 'email']);
$validated = $request->safe()->except(['password']);
```

---

## Authorization — Policy

```php
// app/Policies/PostPolicy.php
class PostPolicy
{
    public function update(User $user, Post $post): bool
    {
        return $user->id === $post->user_id;
    }
}

// Controller
$this->authorize('update', $post);
```

**Gate (non-model action):**

```php
Gate::define('view-dashboard', fn (User $user) => $user->isAdmin());

// Usage
Gate::authorize('view-dashboard');
```

---

## Eloquent Scopes (Laravel 12+)

```php
class User extends Model
{
    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('active', true);
    }

    #[Scope]
    protected function recent(Builder $query): void
    {
        $query->orderBy('created_at', 'desc');
    }
}

// Usage
$users = User::active()->recent()->limit(10)->get();
```

---

## API Resources

```php
class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'    => $this->id,
            'email' => $this->email,
            'name'  => $this->name,
        ];
    }
}

// Collection
return UserResource::collection($users);
```
