---
title: "fga-php/melange"
description: "The PDO client for Melange's generated PostgreSQL functions."
navigation:
  group: "Packages"
  priority: 40
  label: "fga-php/melange"
---
# fga-php/melange

`fga-php/melange` implements the core contracts for Melange. It is a thin, explicit layer over PDO and the SQL functions Melange generates.

**For application developers:** use `Melange\Client` directly in any PHP application, or let `melange-laravel` construct it.

**For package authors:** use it as the reference for an in-database client.

## Install

```bash
composer require fga-php/melange
```

Requirements: PHP 8.5/8.6, `pdo_pgsql`, PostgreSQL 14+, and a database with the generated functions and `melange_tuples` view.

## Public surface

```php
use Melange;

$client = new Melange\Client($pdo, Melange\Config\of());

$client->evaluate($request);
$client->evaluateAll($batch);
$client->searchResources($request);
$client->searchSubjects($request);
$client->explain($request, maxNodes: 100);
$client->expand($expandRequest);
$client->accessSet($subject, $action, $resourceType);
```

The client implements `Fga\Evaluator`, `Fga\SubjectSearcher`, `Fga\ResourceSearcher`, `Fga\Explainer`, `Fga\Expander`, and `Fga\AccessFilter`.

## Configuration

```php
$client = new Melange\Client(
    $pdo,
    Melange\Config\of(
        databaseSchema: 'authz',
        accessibleFunctions: [
            'document.can_read' => 'accessible_document_can_read',
        ],
    ),
);
```

`databaseSchema` qualifies generated function names. The connection's `search_path` must still include the schema for the function bodies to resolve `melange_tuples`.

`accessibleFunctions` selects inlined per-relation functions. Without a mapping, `accessSet()` uses `accessible_objects`.

## Transactions

The client uses the PDO handle you give it. If the application is in a transaction, checks see uncommitted rows on that connection. Do not construct a separate connection if transactional visibility is required.

## Contextual tuples

The client creates a temporary `melange_tuples` view that unions the contextual rows over the real view, runs the operation, and drops it. Nested contextual-tuple calls on the same connection are rejected.

Supported on evaluation, batch, and search. Rejected on explain, expand, and access filters.

## What the client rejects

- ABAC evaluation context
- Subject/action/resource properties
- Request extensions
- Action search
- Contextual tuples on explain, expand, or access filters

These are deliberate `UnsupportedOperation` errors, not silent no-ops.

## Error mapping

| SQLSTATE | Exception |
| --- | --- |
| `M2002` | `ResolutionTooComplex` |
| `M2003` | `RelationNotExposed` |
| `42883` | `MissingFunction` |

A missing `melange_tuples` view is `MissingTuplesView`. Other query failures are wrapped in `QueryFailed`.

## Internals are not API

`Melange\Internal\*` classes are implementation details. They are not covered by the public API and may change without notice. Depend on `Melange\Client`, `Melange\Config\Config`, and the core contracts.

## Testing

The package's integration suite runs against a real PostgreSQL database and installs the generated functions with the Melange CLI. For application tests, use `Fga\Testing\FakeEvaluator` instead of a database.

## Package-author notes

- Keep PDO and SQL out of the core package.
- Translate backend errors into `FgaException` subclasses.
- Test batch truncation semantics.
- Test contextual-tuple cleanup on success and failure.
- Document unsupported features.

> **Melange version alignment**
>
> The package requires Melange CLI 0.11.0 for its generated API. A different CLI major/minor may generate functions with a different signature. Validate the pair in staging before upgrading either side.
