---
title: "Search & debugging"
description: "Search resources and subjects, explain decisions, expand relations, and build SQL filters."
navigation:
  group: "Using the client"
  priority: 40
  label: "Search & debugging"
---
# Search & debugging

## Search resources

```php
use Fga;

$result = $client->searchResources(Fga\Search\resource_request(
    Fga\Subject\of('user', 'alice'),
    Fga\Action\of('can_read'),
    Fga\Resource\type('document'),
    page: Fga\Page\request(limit: 50),
));

foreach ($result->results as $resource) {
    $resource->id;
}

$next = $result->page?->nextCursor;
```

Pagination is cursor-based:

```php
$page = Fga\Page\request(limit: 50);

do {
    $result = $client->searchResources(Fga\Search\resource_request(
        $alice,
        $read,
        Fga\Resource\type('document'),
        page: $page,
    ));

    foreach ($result->results as $resource) {
        // ...
    }

    $cursor = $result->page?->nextCursor;
    $page = $cursor !== null && $cursor !== ''
        ? Fga\Page\request(cursor: $cursor, limit: 50)
        : null;
} while ($page !== null);
```

An empty `nextCursor` means the end. `null` means the backend did not return a page object.

## Search subjects

```php
$result = $client->searchSubjects(Fga\Search\subject_request(
    Fga\Subject\type('user'),
    Fga\Action\of('can_read'),
    Fga\Resource\of('document', '123'),
    page: Fga\Page\request(limit: 50),
));

foreach ($result->results as $subject) {
    $subject->type;
    $subject->id;
}
```

Melange implements subject search. It does not implement action search.

## Explain

```php
$trace = $client->explain(
    Fga\Evaluation\request($alice, $read, $document),
    maxNodes: 100,
);

$trace->object;    // 'document:123'
$trace->relation;  // 'can_read'
$trace->result;    // bool|null
$trace->root;      // Fga\Trace\TraceNode|null
```

Explain is intended for debugging and support tooling. It generates a trace tree, which is more expensive than a check.

## Expand

```php
$tree = $client->expand(Fga\Expand\request(
    Fga\Resource\of('document', '123'),
    Fga\Action\of('can_read'),
    subjectType: 'user',
    maxLeaf: 100,
));

$users = Fga\UsersetTree\flatten_users($tree);
```

`flatten_users()` is a convenience, not a decision engine:

- It evaluates union, intersection, and difference nodes over literal subject strings.
- It does not resolve `computed` or `tuple_to_userset` leaves.
- It treats wildcards and usersets as opaque strings.
- Truncated leaf lists remain truncated.

Use `evaluate()` when you need an authorization decision.

## SQL access filters

```php
$set = $client->accessSet(
    $alice,
    $read,
    Fga\Resource\type('document'),
);

$pdo->query(
    "SELECT * FROM documents WHERE id::text IN ({$set->sql})",
    $set->bindings,
);
```

`AccessSet::$sql` is a subquery returning a single `object_id` text column. Bindings are positional `?` values.

For a safer construction, use the core factory:

```php
$set = Fga\Access\set(
    'SELECT object_id FROM accessible_objects(?, ?, ?, ?)',
    ['user', 'alice', 'can_read', 'document'],
);
```

The constructor documents that the SQL is a non-empty subquery; `Fga\Access\set()` validates untrusted input.

### Generated accessible functions

Configure inlined function names to avoid the generic dispatcher:

```php
$client = new Melange\Client($pdo, Melange\Config\of(
    accessibleFunctions: [
        'document.can_read' => 'accessible_document_can_read',
    ],
));
```

The mapping is keyed by `type.relation` and falls back to `accessible_objects` when missing.

> **Contextual tuples and SQL filters**
>
> Contextual tuples work for resource search and subject search, but Melange rejects them for access filters. If temporary relationships matter, evaluate or search explicitly instead of using `accessSet()`.

## Performance notes

- Prefer `accessSet()` or search over loading and checking rows one by one.
- Use `--limit` and cursors; do not request an unbounded list.
- Explain traces are diagnostic; do not run them on every request.
- Index the source tables behind `melange_tuples`; the view itself cannot be indexed.
