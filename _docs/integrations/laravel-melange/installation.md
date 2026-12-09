---
title: "Installation"
description: "Install fga-php/melange-laravel and run your first authorization check."
navigation:
  priority: 31
  label: "Installation"
---

# Installation

This walkthrough gets a Laravel application from zero to a working permission check. It assumes PostgreSQL 14+ and a working Laravel 12 or 13 application.

## Prerequisites

- PHP 8.5 or 8.6
- Laravel 12 or 13
- `pdo_pgsql`
- PostgreSQL 14+
- Melange CLI 0.11.0 on your `PATH`, or configured through `FGA_MELANGE_BINARY`

Verify the CLI:

```bash
melange version
```

## Install the package

1. Require the integration. It brings `fga-php/fga`, `fga-php/laravel`, and `fga-php/melange` with it.

   ```bash
   composer require fga-php/melange-laravel
   ```

2. Publish the configuration, schema, CLI config, and tuples-view migration.

   ```bash
   php artisan melange:install
   ```

   This writes:

   - `config/fga.php` if it does not exist
   - `melange/schema.fga`
   - `melange.yaml`
   - a timestamped `create_melange_tuples_view` migration

3. Edit `melange/schema.fga` to describe your domain, and edit the migration to map your tables into `melange_tuples`. The default stubs model a `document` with an `owner`.

4. Validate the schema.

   ```bash
   php artisan melange:validate
   ```

5. Run your Laravel migrations, then apply the schema with the built-in migration.

   ```bash
   php artisan migrate
   php artisan melange:migrate
   ```

   `php artisan migrate` creates the tuples view and your application tables.
   `melange:migrate` calls `melange migrate` against the same PostgreSQL
   connection and installs the compiled functions directly. Melange records
   the applied schema in `melange_migrations` and skips unchanged schemas.

6. Check a permission.

   ```bash
   php artisan fga:check user:alice can_read document:123
   ```

> **Advanced: committed migrations**
>
> If your team needs the generated SQL in version control, use
> `php artisan melange:migration` instead of `melange:migrate`, review the
> generated file in `database/migrations`, and apply it with
> `php artisan migrate`. Pick one strategy per database; do not mix them.

## A minimal working model

`melange/schema.fga`:

```fga
model
  schema 1.1

type user

type document
  relations
    define owner: [user]
    define can_read: owner
    define can_write: owner
```

The tuples view migration:

```php
DB::unprepared(<<<'SQL'
    CREATE VIEW melange_tuples AS
    SELECT
        'user' AS subject_type,
        owner_id::text AS subject_id,
        'owner' AS relation,
        'document' AS object_type,
        id::text AS object_id
    FROM documents
SQL);
```

After `php artisan migrate` and `php artisan melange:migrate`, checking `user:alice can_read document:123` returns true when `documents.owner_id` for document 123 is Alice's identifier.

## Generated code

`php artisan melange:generate` creates:

- `app/FGA/Generated/Relations.php` with relation constants
- `config/fga-generated.php` with the accessible function map

The Melange service provider loads the generated config automatically. You can commit both files or generate them in CI; see [Migrations & generation](/docs/integrations/laravel-melange/migrations-and-generation.html).

## Verify the setup

```bash
php artisan about
php artisan fga:check user:alice can_read document:123
```

`fga:check` exits with status `0` for an allow and `1` for a deny, so it is safe to use in scripts.

> **Start with the database**
>
> If the check fails, confirm three things before touching application code: the migration ran, the `melange_tuples` view returns rows, and the generated functions exist in the connection's schema. The [troubleshooting page](/docs/integrations/laravel-melange/production-and-troubleshooting.html) walks through the usual causes.

## Next

- [Configuration](/docs/integrations/laravel-melange/configuration.html)
- [Schema & tuples](/docs/integrations/laravel-melange/schema-and-tuples.html)
- [Authorization in the application](/docs/integrations/laravel-melange/authorization.html)
