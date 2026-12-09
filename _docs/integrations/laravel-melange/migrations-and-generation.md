---
title: "Migrations & generation"
description: "Apply the OpenFGA schema with the built-in migration or commit generated SQL, then generate PHP constants."
navigation:
  priority: 34
  label: "Migrations & generation"
---

# Migrations & generation

Melange compiles the authorization model into PostgreSQL functions. The package offers two ways to install those functions:

- **Built-in (default):** `php artisan melange:migrate` connects to the database and applies the SQL directly.
- **External (advanced):** `php artisan melange:migration` writes a Laravel migration you review and commit.

Most applications should use the built-in path. There is no generated SQL to commit, and Melange tracks the applied schema in `melange_migrations`.

## The default workflow

```text
melange/schema.fga
      │
      ├── melange:validate     check the model
      ├── melange:migrate      apply the compiled functions
      └── melange:generate     emit PHP constants and accessible-function names
```

Run your Laravel migrations too. They create the `melange_tuples` view and your application tables.

## Built-in migrations (default)

```bash
php artisan melange:validate
php artisan migrate
php artisan melange:migrate
```

`melange:migrate`:

1. Resolves the Laravel connection from `fga.drivers.melange.connection`, or from `--database=`.
2. Builds a PostgreSQL connection string from that connection.
3. Calls `melange migrate` with the configured schema and database schema.
4. Records the applied schema in `melange_migrations`.
5. Skips the migration when the schema is unchanged.
6. Drops functions for removed relations, refusing when dependent views, policies, or functions would be affected.

`php artisan migrate` still owns the `melange_tuples` view and application tables. Built-in migrations only install the compiled functions.

### Options

| Option | Purpose |
| --- | --- |
| `--database=` | Laravel connection to use. Defaults to `fga.drivers.melange.connection`, then `database.default`. |
| `--dry-run` | Print the SQL without applying it. |
| `--reapply` | Re-apply even if unchanged and drop removed functions with `CASCADE`. |
| `--if-deployed-checksum=` | Apply only if the deployed schema checksum matches. |
| `--force` | Laravel's production confirmation flag. It does not change Melange behavior. |

> **`--reapply` is not `--force`**
>
> `--reapply` maps to Melange's `--force`. It can drop dependent views, policies, and functions with `CASCADE`. Run `melange:migrate --dry-run` and review the output first.

### What Laravel tracks

`melange:migrate` is not a Laravel migration. It does not appear in the `migrations` table, and `php artisan migrate:status` or `migrate:rollback` do not manage it. State lives in `melange_migrations`.

Use Melange's own commands with the same database to inspect it:

```bash
melange status --db "$DATABASE_URL"
melange history --db "$DATABASE_URL"
melange doctor --db "$DATABASE_URL"
```

### Deploying

```bash
php artisan melange:validate
php artisan migrate --force
php artisan melange:migrate --force
```

`--force` confirms the production run. Use the same `--database=` for both commands when the FGA connection is not the application default.

Preview the SQL in staging:

```bash
php artisan melange:migrate --dry-run > melange.sql
```

The command passes the database password to the Melange process through `PGPASSWORD`, not through the command line.

If the database needs a connection string that cannot be derived from Laravel's PostgreSQL configuration, run the Melange CLI directly with `melange migrate --db ...` or `MELANGE_DATABASE_URL`. The Artisan wrapper deliberately has no separate database-URL setting.

### Rolling back

Built-in migrations are forward-only. To roll back a schema change, check out the previous `melange/schema.fga`, run `php artisan melange:migrate`, and deploy the matching application code. There is no generated `down()` migration to run.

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

## Advanced: external migrations

Use this path only when you need the generated SQL in version control, another migration tool must own the ordering, CI must not have database access, or you need a Laravel `down()` migration.

```bash
php artisan melange:migration --git-ref=origin/main
# review database/migrations/*_melange_*.php
php artisan migrate
```

`melange:migration`:

1. Calls `melange generate migration --format single --up`.
2. Calls the same command with `--down`.
3. Writes a timestamped Laravel migration containing both directions.

| Option | Purpose |
| --- | --- |
| `--name=melange` | Suffix for the generated migration filename. |
| `--git-ref=` | Compare against a Git ref and generate only the changes since that ref. |

If there are no schema changes, the command reports “No schema changes to migrate” and writes nothing.

> **Review the SQL like application code**
>
> The generated migration is ordinary SQL wrapped in a Laravel migration. Read the function bodies and the grants before committing it. A schema change can alter multiple generated functions, and a review catches accidental exposure.

> **Do not mix strategies**
>
> Pick built-in or external per database. Running `melange:migrate` on a database whose functions are managed by committed `melange:migration` files can cause state-tracking conflicts.

## Multiple schemas

If Melange lives in a custom PostgreSQL schema, pass it through configuration:

```dotenv
FGA_DATABASE_SCHEMA=authz
```

Both `melange:migrate` and `melange:migration` add `--db-schema` to the CLI invocation. The connection's `search_path` must include the schema as well; see [Configuration](/docs/integrations/laravel-melange/configuration.html).

## Canonical reading

- [Melange: Your first migration](https://melange.sh/docs/getting-started/first-migration/)
- [Melange: Running migrations](https://melange.sh/docs/guides/migrations/)
- [Melange: CLI reference](https://melange.sh/docs/reference/cli/)
- [OpenFGA: Configuration language](https://openfga.dev/docs/configuration-language)
