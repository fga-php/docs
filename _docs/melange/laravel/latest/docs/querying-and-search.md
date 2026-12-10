---
title: "Querying & search"
description: "List accessible resources, find subjects, explain decisions, expand relations, and filter SQL."
navigation:
  group: "Authorization"
  priority: 70
  label: "Querying & search"
---
# Querying & search

Melange supports resource search, subject search, explain, expand, and SQL access filters. It does not support action search.

## Search resources

Which documents can Alice read?

```php
use Fga;
use Fga\Laravel\Facades\Fga as FgaFacade;

$result = FgaFacade::searchResources(
    $user,
    'can_read',
    'document',
    page: Fga\Page\request(limit: 50),
);

foreach ($result->results as $resource) {
    $resource->type; // 'document'
    $resource->id;   // '123'
}

$next = $result->page?->nextCursor;
```

Pagination is cursor-based. An empty string means the end of the result set:

```php
$next = $result->page?->nextCursor;

if ($next !== null && $next !== '') {
    $page = Fga\Page\request(cursor: $next, limit: 50);
}
```

## Search subjects

Who can read document 123?

```php
$result = FgaFacade::searchSubjects(
    'user',
    'can_read',
    'document:123',
    page: Fga\Page\request(limit: 50),
);

foreach ($result->results as $subject) {
    $subject->type;
    $subject->id;
}
```

The first argument is the subject type to search for, not a specific subject. `Fga\Subject\type('user')` is the typed equivalent.

## Explain a decision

Explain why a check returned true or false:

```php
$trace = FgaFacade::explain($user, 'can_read', $document);

$trace->object;    // 'document:123'
$trace->relation;  // 'can_read'
$trace->subject;   // 'user:alice'
$trace->result;    // bool|null
$trace->root;      // Fga\Trace\TraceNode|null
$trace->truncated; // bool
```

Explain is a debugging tool, not a performance path. It returns a trace tree with resolution details from the backend.

## Expand a relation

Expand shows the users and usersets that satisfy a relation:

```php
use Fga;

$tree = FgaFacade::expand($document, 'can_read');

$users = Fga\UsersetTree\flatten_users($tree);
```

`flatten_users()` evaluates union, intersection, and difference nodes as set operations over literal subject strings. It does **not** resolve `computed` or `tuple_to_userset` leaves, and it treats wildcard/userset subjects such as `user:*` and `team:eng#member` as opaque strings.

It is not an authorization check. Use `Fga::evaluate()` for decisions.

## SQL access filters

`Melange\Client` implements `Fga\AccessFilter`:

```php
use Fga;

$set = FgaFacade::accessSet($user, 'can_read', 'document');

$pdo->query(
    "SELECT * FROM documents WHERE id::text IN ({$set->sql})",
    $set->bindings,
);
```

`$set->sql` is a subquery returning a single `object_id` text column; bindings use positional `?` placeholders.

Prefer the Eloquent scope when you are in Laravel:

```php
$documents = Document::query()
    ->accessibleBy($user, 'can_read')
    ->paginate();
```

## Generated accessible functions

By default the access filter calls the generic `accessible_objects` function. You can use the inlined per-relation functions instead:

```php
'drivers' => [
    'melange' => [
        'driver' => 'melange',
        'accessible_functions' => [
            'document.can_read' => 'accessible_document_can_read',
        ],
    ],
],
```

`php artisan melange:generate` writes this map to `config/fga-generated.php`, and the service provider merges it automatically. The generated map is usually preferable because it avoids a runtime relation lookup.

## What is not supported

| Operation | Melange | Workaround |
| --- | --- | --- |
| Action search | No | Model the actions you need or query your own catalog. |
| Contextual tuples on explain | No | Use a normal explain; contextual tuples are for decisions and search. |
| Contextual tuples on expand | No | Use a normal expand. |
| Contextual tuples on access filters | No | Use evaluation or search when temporary relationships matter. |
| ABAC context | No | Encode the relationship in tuples or evaluate in application code. |

> **Capabilities are optional**
>
> The facade throws `Fga\Exception\UnsupportedOperation` when the configured driver lacks a capability. Check the [compatibility matrix](/guides/compatibility) before designing a feature around an optional operation.

## Commands

The same operations are available from the CLI:

```bash
php artisan fga:search-resources user:alice can_read document --limit=50
php artisan fga:search-subjects document:123 can_read user
php artisan fga:explain user:alice can_read document:123
```

See [Commands](/melange/laravel/latest/docs/commands) for options and exit codes.
