---
title: "Melange client"
description: "Use the PDO client for Melange's PostgreSQL-native authorization engine."
navigation:
  priority: 50
  label: "Melange overview"
---

# Melange client

`fga-php/melange` is a PDO client for [Melange](https://melange.sh), the PostgreSQL-native authorization engine that compiles OpenFGA schemas into SQL functions.

It is the backend behind the [Laravel + Melange integration](/docs/integrations/laravel-melange/index.html), and it works in any PHP application with a PostgreSQL connection.

## What you get

- Single and batch evaluations
- Contextual tuples on evaluation, batch, and search
- Resource and subject search with cursor pagination
- Explain traces and expand trees
- SQL access filters for query-level authorization
- Typed exceptions for common PostgreSQL and Melange failures
- No HTTP service and no tuple synchronization

## Requirements

- PHP 8.5 or 8.6
- `ext-pdo` and `ext-pdo_pgsql`
- PostgreSQL 14+
- A database with Melange's generated functions and a `melange_tuples` view

## Install

```bash
composer require fga-php/fga fga-php/melange
```

The `fga` package is required by `melange`, but listing it explicitly makes the shared vocabulary visible in your dependency file.

## Prepare the database

The client does not create the schema or the view. Use the Melange CLI:

```bash
melange version
melange migrate
```

**Advanced:** generate SQL and apply it with your own migration tool when the
generated migrations must be committed:

```bash
melange generate migration --schema melange/schema.fga --up
```

For Laravel, `fga-php/melange-laravel` provides `php artisan melange:migrate`
for the built-in path.

The database must provide:

- The generated `check_permission`, `check_permission_bulk`, search, explain, expand, and accessible functions
- A `melange_tuples` view with the five text columns described in [Schema & tuples](/docs/integrations/laravel-melange/schema-and-tuples.html)

See the [Melange quick start](https://melange.sh/docs/getting-started/quick-start/) for the full database setup.

## Connect

```php
use Melange;

$pdo = new PDO('pgsql:host=localhost;dbname=app', 'app', 'secret');
$client = new Melange\Client($pdo);
```

Use the same PDO handle as the application's current transaction when you want checks to see uncommitted rows:

```php
$pdo->beginTransaction();

$document = createDocument($pdo);
$allowed = $client->evaluate(/* ... */)->decision; // sees the new row

$pdo->commit();
```

## A first check

```php
use Fga;
use Melange;

$client = new Melange\Client($pdo);

$decision = $client->evaluate(Fga\Evaluation\request(
    Fga\Subject\of('user', 'alice'),
    Fga\Action\of('can_read'),
    Fga\Resource\of('document', '123'),
));

$decision->decision; // true or false
```

A denial is a normal result. Backend failures throw exceptions that implement `Fga\Exception\FgaException`.

## What the client implements

`Melange\Client` implements:

- `Fga\Evaluator`
- `Fga\SubjectSearcher`
- `Fga\ResourceSearcher`
- `Fga\Explainer`
- `Fga\Expander`
- `Fga\AccessFilter`

It does **not** implement `Fga\ActionSearcher`.

## Read next

- [Configuration](/docs/clients/melange/configuration.html)
- [Evaluation](/docs/clients/melange/evaluation.html)
- [Search & debugging](/docs/clients/melange/search-and-debug.html)
- [Limits & errors](/docs/clients/melange/limits-and-errors.html)

> **Pre-1.0**
>
> `fga-php/melange` is at 0.4.0. Pin the version and read the changelog. The public class is `Melange\Client`; `Melange\Evaluator` was renamed and has no compatibility alias.
