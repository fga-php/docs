---
title: "fga-php/melange-laravel"
description: "The Melange driver and Artisan workflow for the Laravel integration."
navigation:
  group: "Packages"
  priority: 50
  label: "fga-php/melange-laravel"
---
# fga-php/melange-laravel

`fga-php/melange-laravel` is the composition package. It connects Melange to `fga-php/laravel` and adds the schema-to-database workflow.

**For application developers:** install this package and follow the [Laravel + Melange guide](/melange/laravel/latest/docs/). You rarely need the internals.

**For package authors:** use it as the reference for a productized integration.

## Install

```bash
composer require fga-php/melange-laravel
```

It requires `fga-php/fga`, `fga-php/laravel`, and `fga-php/melange` and registers `Melange\Laravel\MelangeServiceProvider`.

## What the provider does

- Merges `config/fga.php` defaults for the `melange` driver
- Loads `config/fga-generated.php` when present
- Registers the `melange` driver with `FgaManager`
- Registers the `melange:*` commands in the console

The driver factory:

1. Resolves the configured database connection.
2. Gets its PDO handle.
3. Reads `database_schema` and `accessible_functions`.
4. Merges generated accessible functions.
5. Constructs `Melange\Client`.

## Stubs

`melange:install` copies:

| Source | Destination |
| --- | --- |
| `config/fga.php` | `config/fga.php` |
| `stubs/schema.fga.stub` | `melange/schema.fga` |
| `stubs/melange.yaml.stub` | `melange.yaml` |
| `stubs/create_melange_tuples_view.php.stub` | `database/migrations/*_create_melange_tuples_view.php` |

The package also publishes the schema and CLI config under the `melange-stubs` tag.

## Commands

- `melange:install`
- `melange:validate`
- `melange:migrate` (default)
- `melange:migration` (advanced: committed SQL)
- `melange:generate`

The commands shell out to the Melange CLI configured under `fga.drivers.melange.cli`. `melange:migrate` resolves the configured Laravel connection and passes a PostgreSQL connection string to the CLI.

## Generated files

`melange:generate` writes:

- `app/FGA/Generated/Relations.php`
- `config/fga-generated.php`

The service provider merges the generated accessible functions automatically. The generated files are ordinary PHP; commit them or generate them in CI.

## Coupling

The package pins compatible ranges for the other three packages. The Melange CLI version is a deployment dependency for the commands, not for runtime checks.

## Package-author notes

- Keep the driver factory boring: resolve, configure, construct.
- Do not put schema logic in the service provider; use commands.
- Keep generated file paths configurable.
- Fail loudly when the CLI is missing or returns invalid JSON.
- Add a real PostgreSQL test that runs the install → validate → migrate → check path.

> **0.5.0 rename**
>
> The package now constructs `Melange\Client`. `Melange\Evaluator` was renamed in 0.4.0 and has no compatibility alias. Applications that instantiated the backend directly must update.
