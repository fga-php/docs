---
title: "Migrations & generation"
description: "Turn the OpenFGA schema into reviewed Laravel migrations and generated PHP constants."
navigation:
  priority: 34
  label: "Migrations & generation"
---

# Migrations & generation

Melange compiles the authorization model into PostgreSQL functions. The Laravel package wraps that compiler so the generated SQL stays in a normal Laravel migration.

## The workflow

```text
melange/schema.fga
      │
      ├── melange:validate     check the model
      ├── melange:migration    compile to a Laravel migration
      └── melange:generate     emit PHP constants and accessible-function names
                    │
                    └── php artisan migrate
```

## Validate before generating

```bash
php artisan melange:validate
```

The command calls `melange validate --format json` and prints the types in the model when it succeeds. It exits non-zero on an invalid schema, so it belongs in CI and in pre-deploy checks.

## Generate a migration

```bash
php artisan melange:migration
```

The command:

1. Calls `melange generate migration --format single --up`.
2. Calls the same command with `--down`.
3. Writes a timestamped Laravel migration containing both directions.

Options:

| Option | Purpose |
| --- | --- |
| `--name=melange` | Suffix for the generated migration filename. |
| `--git-ref=` | Compare against a Git ref and generate only the changes since that ref. |

If there are no schema changes, the command reports “No schema changes to migrate” and writes nothing.

> **Review the SQL like application code**
>
> The generated migration is ordinary SQL wrapped in a Laravel migration. Read the function bodies and the grants before committing it. A schema change can alter multiple generated functions, and a review catches accidental exposure.

## Generate PHP constants

```bash
php artisan melange:generate
```

This calls `melange functions --format json` and writes:

- `app/FGA/Generated/Relations.php` — constants for relation names
- `config/fga-generated.php` — accessible function names keyed by `type.relation`

Example generated constants:

```php
final class Relations
{
    public const string DocumentCanRead = 'can_read';
    public const string DocumentCanWrite = 'can_write';

    public const array ACCESSIBLE_FUNCTIONS = [
        'document' => [
            'can_read' => 'accessible_document_can_read',
        ],
    ];
}
```

Use the constants in policies and queries to avoid stringly-typed relation names:

```php
use App\FGA\Generated\Relations;

$user->can(Relations::DocumentCanRead, $document);
```

The service provider merges `config/fga-generated.php` into `fga.drivers.melange.accessible_functions`, so the client uses the inlined accessible functions automatically.

## Commit or generate in CI?

Both work. The practical rule:

- **Commit the generated files** if application code imports the constants. Review changes with the schema.
- **Generate in CI** if you treat generated files as build output. Add `php artisan melange:generate` before `php artisan test` and fail if the working tree changes unexpectedly.

Do not edit generated files by hand. They are overwritten.

## A safe deployment sequence

1. Run `php artisan melange:validate` in CI.

2. Run `php artisan melange:migration` and commit the reviewed migration with the schema change.

3. Deploy the application code and run `php artisan migrate --force` as part of the release.

4. Run `php artisan melange:generate` if it is not committed.

5. Warm the application and run a smoke check:

   ```bash
   php artisan fga:check user:smoke can_read document:smoke
   ```

## Rolling back

The generated migration includes a `down()` that removes or restores the generated functions. Test the rollback against a staging database before relying on it. A destructive model change can leave application code calling a relation that no longer exists; deploy the application and schema changes together.

## Multiple schemas

If Melange lives in a custom PostgreSQL schema, pass it through configuration:

```dotenv
FGA_DATABASE_SCHEMA=authz
```

`melange:migration` adds `--db-schema` to the CLI invocation. The connection's `search_path` must include the schema as well; see [Configuration](/docs/integrations/laravel-melange/configuration.html).

## Canonical reading

- [Melange: Your first migration](https://melange.sh/docs/getting-started/first-migration/)
- [Melange: CLI reference](https://melange.sh/docs/reference/cli/)
- [OpenFGA: Configuration language](https://openfga.dev/docs/configuration-language)
