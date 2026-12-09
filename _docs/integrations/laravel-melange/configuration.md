---
title: "Configuration"
description: "Reference for the fga.php configuration file, environment variables, and Melange CLI settings."
navigation:
  priority: 32
  label: "Configuration"
---

# Configuration

`melange:install` publishes `config/fga.php` and merges the Melange driver defaults. You only need to set the values you want to override.

## The full configuration

```php
return [
    'default' => env('FGA_DRIVER', 'melange'),

    'drivers' => [
        'melange' => [
            'driver' => 'melange',
            'connection' => env('FGA_DB_CONNECTION'),
            'database_schema' => env('FGA_DATABASE_SCHEMA', ''),
            'accessible_functions' => [],
            'cli' => [
                'binary' => env('FGA_MELANGE_BINARY', 'melange'),
                'config' => env('FGA_MELANGE_CONFIG', base_path('melange.yaml')),
                'schema' => env('FGA_MELANGE_SCHEMA', base_path('melange/schema.fga')),
            ],
            'generate' => [
                'path' => env('FGA_GENERATE_PATH', app_path('FGA/Generated')),
                'namespace' => env('FGA_GENERATE_NAMESPACE', 'App\\FGA\\Generated'),
                'config_path' => env('FGA_GENERATE_CONFIG', config_path('fga-generated.php')),
            ],
        ],
    ],

    'gates' => [
        'can_read' => 'can_read',
        'can_write' => 'can_write',
    ],

    'subject_type' => 'user',
];
```

## Top-level keys

| Key | Default | Purpose |
| --- | --- | --- |
| `default` | `melange` | The driver entry used by `Fga::driver()` and the facade. |
| `drivers` | `[]` | Named driver configurations. Driver packages merge their defaults here. |
| `gates` | `[]` | Maps Laravel gate abilities to FGA actions. |
| `subject_type` | `user` | Subject type used for authenticated users that do not use `HasFgaIdentity`. |

A driver entry selects a driver and passes the remaining values to that driver's factory:

```php
'drivers' => [
    'main' => [
        'driver' => 'melange',
        'connection' => 'pgsql',
    ],
],
```

`Fga::driver('main')` resolves that entry. `Fga::driver()` resolves the default.

## Melange driver keys

| Key | Env var | Default | Purpose |
| --- | --- | --- | --- |
| `connection` | `FGA_DB_CONNECTION` | `null` (default connection) | Laravel database connection used by the client and `melange:migrate`. |
| `database_schema` | `FGA_DATABASE_SCHEMA` | `''` (search path) | Schema holding Melange functions and `melange_tuples`. |
| `accessible_functions` | — | `[]` | Map of `type.relation` to generated accessible function names. |
| `cli.binary` | `FGA_MELANGE_BINARY` | `melange` | Melange executable. |
| `cli.config` | `FGA_MELANGE_CONFIG` | `base_path('melange.yaml')` | CLI configuration file. |
| `cli.schema` | `FGA_MELANGE_SCHEMA` | `base_path('melange/schema.fga')` | Authorization model. |
| `generate.path` | `FGA_GENERATE_PATH` | `app/FGA/Generated` | Directory for generated relation constants. |
| `generate.namespace` | `FGA_GENERATE_NAMESPACE` | `App\FGA\Generated` | Namespace for generated constants. |
| `generate.config_path` | `FGA_GENERATE_CONFIG` | `config/fga-generated.php` | Generated accessible-function map. |

`accessible_functions` is usually left empty in `config/fga.php`. The generated map from `config/fga-generated.php` is merged over it by the service provider.

`connection` is used by both the runtime client and `melange:migrate`. The command reads that connection's configuration and passes a PostgreSQL connection string to the Melange CLI, so keep database credentials out of `melange.yaml`. Use `--database=` on the command to target another Laravel connection for one run.

## Custom database schema

If Melange lives in a dedicated schema:

```php
'database_schema' => 'authz',
```

The schema must also be on the connection's `search_path`, because the generated function bodies resolve `melange_tuples` through it:

```php
// config/database.php
'pgsql' => [
    // ...
    'search_path' => 'authz,public',
],
```

The client can receive the schema explicitly, but the database session still needs the search path for the generated SQL.

## Gates

Every entry in `fga.gates` registers a Laravel gate that delegates to the configured driver:

```php
'gates' => [
    'can_read' => 'can_read',
    'can_write' => 'can_write',
],
```

```php
Gate::forUser($user)->allows('can_read', $document);
```

The gate ability and the FGA action do not have to match, but matching them keeps the mapping obvious. See [Authorization](/docs/integrations/laravel-melange/authorization.html) for policies, the trait, and the facade.

## Environment variables

A typical production `.env`:

```dotenv
FGA_DRIVER=melange
FGA_DB_CONNECTION=pgsql
FGA_DATABASE_SCHEMA=
FGA_MELANGE_BINARY=/usr/local/bin/melange
```

Keep the Melange CLI out of the web runtime. The application does not need the binary to evaluate permissions; it only needs the generated SQL functions. The CLI is a deploy-time dependency for `melange:migrate`, or a CI dependency when you generate external migrations.

> **Config cache**
>
> After changing `config/fga.php`, run `php artisan config:clear` in development or redeploy with a rebuilt config cache. Laravel caches the entire file, including driver defaults.

## Next

- [Schema & tuples](/docs/integrations/laravel-melange/schema-and-tuples.html)
- [Migrations & generation](/docs/integrations/laravel-melange/migrations-and-generation.html)
- [Authorization](/docs/integrations/laravel-melange/authorization.html)
