---
title: "Configuration"
description: "Configure the Melange client, database schema, and generated accessible functions."
navigation:
  group: "Getting Started"
  priority: 20
  label: "Configuration"
---
# Configuration

`Melange\Client` takes a PDO connection and an optional `Melange\Config\Config` object.

```php
use Melange;

$client = new Melange\Client(
    $pdo,
    Melange\Config\of(
        databaseSchema: '',
        accessibleFunctions: [],
    ),
);
```

## The config object

```php
final readonly class Config
{
    public function __construct(
        public string $databaseSchema = '',
        public array $accessibleFunctions = [],
    ) {}
}
```

| Option | Default | Purpose |
| --- | --- | --- |
| `databaseSchema` | `''` | Schema holding the Melange functions and `melange_tuples`. Empty uses the connection's `search_path`. |
| `accessibleFunctions` | `[]` | Map of `type.relation` to an inlined generated accessible function. |

## Custom schema

If Melange lives in a dedicated schema:

```php
$client = new Melange\Client(
    $pdo,
    Melange\Config\of(databaseSchema: 'authz'),
);
```

The schema must also be on the connection's `search_path`, because the generated function bodies resolve `melange_tuples` through the search path:

```php
$pdo->exec("SET search_path TO authz, public");
```

In Laravel, set it in `config/database.php`:

```php
'search_path' => 'authz,public',
```

The client can qualify the generated functions with the schema. It cannot change the search path used inside those functions; the database session has to provide it.

## Inlined accessible functions

The generic access filter calls `accessible_objects(subject_type, subject_id, action, resource_type)`. Melange can also generate specialized functions per relation. Map them explicitly:

```php
$client = new Melange\Client($pdo, Melange\Config\of(
    accessibleFunctions: [
        'document.can_read' => 'accessible_document_can_read',
        'document.can_write' => 'accessible_document_can_write',
    ],
));
```

When a mapping exists, `accessSet()` uses:

```sql
SELECT object_id FROM accessible_document_can_read(?, ?)
```

Otherwise it falls back to the generic function.

`php artisan melange:generate` creates this map for the Laravel integration. In plain PHP, generate the SQL with the Melange CLI and copy the function names into your configuration.

## PDO requirements

- `pdo_pgsql`
- PostgreSQL 14+
- A role that can execute the generated functions and read `melange_tuples`
- The same connection as the application when transactional visibility matters

```php
$pdo = new PDO(
    'pgsql:host=localhost;port=5432;dbname=app',
    'app',
    'secret',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION],
);
```

Errors are reported as exceptions. The client maps common SQLSTATE values to typed FGA exceptions; see [Limits & errors](/melange/vanilla/latest/docs/limits-and-errors).

## Using a container

The client is cheap to construct, but it holds a PDO handle. Register it as a singleton per connection:

```php
$container->set(Melange\Client::class, static function () use ($pdo): Melange\Client {
    return new Melange\Client($pdo);
});
```

If your application manages multiple databases or tenants, resolve a client per connection instead of sharing one across connections.

## No request extensions

Melange has no vendor extension namespace. Passing `RequestOptions::$extensions` throws `Fga\Exception\UnsupportedOperation`. Keep backend-specific settings in the client configuration, not in request options.

> **Configuration is explicit**
>
> There are no environment variables in the plain client. The Laravel integration adds environment-backed configuration; the standalone client is intentionally a small constructor.
