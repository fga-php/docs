---
title: "Commands"
description: "Every fga:* and melange:* Artisan command, with options and exit codes."
navigation:
  group: "Operations"
  priority: 80
  label: "Commands"
---
# Commands

The integration registers two command families:

- `fga:*` commands live in `fga-php/laravel` and work with any driver.
- `melange:*` commands live in `fga-php/melange-laravel` and require the Melange CLI.

## Checking permissions

```bash
php artisan fga:check user:alice can_read document:123
```

Output:

```text
✓ user:alice can_read document:123
```

Exit codes:

| Code | Meaning |
| --- | --- |
| `0` | Allowed |
| `1` | Denied, or invalid input |

This makes the command usable in scripts and smoke tests.

## Explaining a decision

```bash
php artisan fga:explain user:alice can_read document:123
```

Options:

| Option | Purpose |
| --- | --- |
| `--max-nodes=` | Cap the number of trace nodes. |
| `--json` | Print the raw wire-format trace instead of a rendered tree. |

## Searching resources

```bash
php artisan fga:search-resources user:alice can_read document --limit=50
```

Options:

| Option | Purpose |
| --- | --- |
| `--limit=` | Page size. |
| `--cursor=` | Continue from a previous page. |

The command prints one resource ID per line, followed by `next_cursor: ...` when another page exists.

## Searching subjects

```bash
php artisan fga:search-subjects document:123 can_read user
```

Options:

| Option | Purpose |
| --- | --- |
| `--limit=` | Page size. |
| `--cursor=` | Continue from a previous page. |

## Melange workflow commands

| Command | Purpose |
| --- | --- |
| `php artisan melange:install` | Publish `config/fga.php`, `melange/schema.fga`, `melange.yaml`, and the tuples-view migration. |
| `php artisan melange:validate` | Validate the OpenFGA schema with the Melange CLI. |
| `php artisan melange:migrate` | Apply the schema with the built-in Melange migration (default). |
| `php artisan melange:migration` | Compile the schema into a reviewable Laravel migration (advanced). |
| `php artisan melange:generate` | Generate relation constants and accessible-function names. |

### `melange:install`

```bash
php artisan melange:install
php artisan melange:install --force
```

`--force` overwrites existing files. Without it, existing files are skipped with a warning.

### `melange:migrate`

```bash
php artisan melange:migrate
php artisan melange:migrate --database=pgsql
php artisan melange:migrate --dry-run
php artisan melange:migrate --reapply
php artisan melange:migrate --if-deployed-checksum=abc123
```

This is the default migration path. The command resolves the configured Laravel connection, passes its PostgreSQL connection string to `melange migrate`, and records the applied schema in `melange_migrations`. It is not a Laravel migration: `migrate:status` and `migrate:rollback` do not manage it.

| Option | Purpose |
| --- | --- |
| `--database=` | Laravel connection to use. Defaults to `fga.drivers.melange.connection`, then `database.default`. |
| `--dry-run` | Print the SQL without applying it. |
| `--reapply` | Re-apply even if unchanged and drop removed functions with `CASCADE`. Maps to Melange's `--force`. |
| `--if-deployed-checksum=` | Apply only if the deployed schema checksum matches. |
| `--force` | Laravel's production confirmation flag. |

### `melange:migration` (advanced)

```bash
php artisan melange:migration
php artisan melange:migration --name=documents
php artisan melange:migration --git-ref=origin/main
```

Use this command only when you need to commit the generated SQL. It writes a Laravel migration instead of applying the schema directly. `--git-ref` asks Melange to compare against a Git ref and generate only the changes since that point. This is useful in CI or when the schema is reviewed in a branch.

### `melange:generate`

```bash
php artisan melange:generate
```

Writes:

- `app/FGA/Generated/Relations.php`
- `config/fga-generated.php`

The output paths and namespace are configurable; see [Configuration](/melange/laravel/latest/docs/configuration).

## Command availability

`fga:*` commands require a configured driver. If the default driver cannot be resolved, the commands fail with a `ConfigurationException` that names the missing driver.

`melange:*` commands require the Melange binary:

```bash
melange version
```

You can set the binary path explicitly:

```dotenv
FGA_MELANGE_BINARY=/usr/local/bin/melange
```

> **Use commands in CI**
>
> `melange:validate` is a fast schema check. `fga:check` is a fast end-to-end smoke test. Both belong in a deployment pipeline, but they test different layers: the model and the runtime connection.
