---
title: "Authorization"
description: "Use the facade, Eloquent identity, policies, gates, batch evaluations, and contextual tuples."
navigation:
  priority: 35
  label: "Authorization"
---

# Authorization

Application code should talk to the Laravel manager, the facade, or the `Fga\Evaluator` contract. It should not construct `Melange\Client` directly.

## The facade

```php
use Fga\Laravel\Facades\Fga;

Fga::allows($user, 'can_read', $document);
Fga::allows($user, 'can_read', 'document:123');
Fga::allows('user:alice', 'can_read', $document);

$decision = Fga::evaluate($user, 'can_read', $document);
$decision->decision; // bool
$decision->context;  // array
```

A denied permission returns `false`, not an exception. Backend failures throw typed exceptions from `Fga\Exception\FgaException`.

A `null` resource is treated as a denial:

```php
Fga::allows($user, 'can_read', $document ?? null); // false
```

That behavior is useful in policies where a missing model should not leak access.

## Eloquent identity

Add `HasFgaIdentity` to models that participate in authorization:

```php
use Fga\Laravel\Concerns\HasFgaIdentity;
use Illuminate\Database\Eloquent\Model;

final class Document extends Model
{
    use HasFgaIdentity;
}
```

The trait maps `Document` to the `document` type and the primary key to the resource ID. It provides:

```php
$document->fgaType();      // 'document'
$document->fgaSubject();   // Fga\Subject\Subject
$document->fgaResource();  // Fga\Resource\Resource
```

Override `fgaType()` when the type name differs:

```php
public function fgaType(): string
{
    return 'doc';
}
```

## Policies

`FgaPolicy` keeps policy methods explicit and Laravel-idiomatic:

```php
use Fga\Laravel\Policies\FgaPolicy;
use Illuminate\Contracts\Auth\Authenticatable;

final class DocumentPolicy extends FgaPolicy
{
    public function view(Authenticatable $user, Document $document): bool
    {
        return $this->allows($user, 'can_read', $document);
    }

    public function update(Authenticatable $user, Document $document): bool
    {
        return $this->allows($user, 'can_write', $document);
    }
}
```

Laravel discovers the policy as usual. The FGA model stays the source of truth; the policy is the framework boundary.

## Gates

Configure gate abilities in `config/fga.php`:

```php
'gates' => [
    'can_read' => 'can_read',
    'can_write' => 'can_write',
],
```

Then use Laravel's normal gate API:

```php
use Illuminate\Support\Facades\Gate;

Gate::forUser($user)->allows('can_read', $document);
```

Or in Blade:

```blade
@can('can_read', $document)
    <a href="{{ route('documents.show', $document) }}">Open</a>
@endcan
```

## Batch evaluations

Batch checks are useful for lists and forms:

```php
use Fga\Evaluation\EvaluationsSemantic;

$result = Fga::evaluateAll(
    [
        Fga::evaluation($user, 'can_read', $document),
        Fga::evaluation($user, 'can_write', $document),
    ],
    semantic: EvaluationsSemantic::ExecuteAll,
);

foreach ($result->evaluations as $decision) {
    $decision->decision;
}
```

Semantics:

| Semantic | Behavior |
| --- | --- |
| `ExecuteAll` | Return every decision in request order. |
| `DenyOnFirstDeny` | Stop at the first denial and return the truncated list. |
| `PermitOnFirstPermit` | Stop at the first permit and return the truncated list. |

These match the AuthZEN evaluations semantics, which keeps a future adapter honest.

## Contextual tuples

Contextual tuples add temporary relationships to a single request. They are not stored in `melange_tuples`.

```php
use Fga\Options;

$decision = Fga::evaluate(
    $user,
    'can_read',
    $document,
    options: Fga\Options\of(
        contextualTuples: [
            Fga\Options\contextual_tuple($user, 'editor', $document),
        ],
    ),
);
```

Melange supports contextual tuples for single evaluation, batch evaluation, and both search operations. It rejects them for explain, expand, and access filters.

> **Nested contextual tuples are not supported**
>
> The Melange client implements contextual tuples with a temporary `melange_tuples` view on the same connection. Two nested contextual-tuple calls on one connection throw `UnsupportedOperation`. Do not call another FGA operation from inside a callback that is already using contextual tuples.

## Query-level filtering

`accessibleBy()` adds an authorization filter to an Eloquent query:

```php
$documents = Document::query()
    ->accessibleBy($user, 'can_read')
    ->latest()
    ->paginate();
```

With an `AccessFilter` driver, the scope uses SQL pushdown:

```sql
WHERE documents.id::text IN (SELECT object_id FROM accessible_objects(?, ?, ?, ?))
```

Without `AccessFilter`, it falls back to `ResourceSearcher` and a `whereIn` query over the accessible IDs. `Melange\Client` implements `AccessFilter`, so Laravel + Melange uses the efficient path.

## The manager and container

The facade resolves `Fga\Laravel\FgaManager`. The container also binds:

- `Fga\Evaluator` to the default driver
- Each optional capability contract to the same driver, throwing `UnsupportedOperation` when the driver does not implement it

Inject the contract when you want to stay framework-light:

```php
use Fga\Evaluator;

final class DocumentAccess
{
    public function __construct(private readonly Evaluator $fga) {}
}
```

## Error handling

```php
use Fga\Exception\FgaException;

try {
    $allowed = Fga::allows($user, 'can_read', $document);
} catch (FgaException $exception) {
    report($exception);
    // Fail closed or surface an application-specific error.
}
```

Do not catch a denial as an exception; deny is a normal result. Catch only when the authorization system itself failed.

## Next

- [Querying & search](/docs/integrations/laravel-melange/querying-and-search.html)
- [Commands](/docs/integrations/laravel-melange/commands.html)
- [Testing](/docs/integrations/laravel-melange/testing.html)
