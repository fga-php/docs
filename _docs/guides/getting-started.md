---
title: "Getting started"
description: "Pick a framework and an FGA backend, then follow the shortest path to your first permission check."
navigation:
  group: "Start Here"
  priority: 10
  label: "Getting started"
---
# Getting started

FGA PHP is a set of PHP packages for fine-grained authorization. It gives application code one vocabulary for authorization decisions, and gives package authors a shared contract to build on.

There are two choices to make:

1. **Your framework.** Laravel has a first-class integration today. Other frameworks can use the core packages directly.
2. **Your FGA backend.** Melange is available today. OpenFGA, AuthZEN, and SpiceDB are supported directions, not finished packages.

- **[Laravel + Melange](/melange/laravel/latest/docs/)** — The fastest path. Install one package and let PostgreSQL answer authorization questions.
- **[Choose your stack](/guides/choose-your-stack)** — A decision guide for frameworks, engines, and the combinations that exist.

## The short version

```bash
composer require fga-php/melange-laravel
php artisan melange:install
```

Edit `melange/schema.fga` and the generated tuples-view migration, then:

```bash
php artisan melange:validate
php artisan migrate
php artisan melange:migrate
```

Check a permission:

```bash
php artisan fga:check user:alice can_read document:123
```

The full walkthrough, including the schema and tuples view, is in the [Laravel + Melange guide](/melange/laravel/latest/docs/).

## Not using Laravel?

Install the core package and the client for your engine:

```bash
composer require fga-php/fga fga-php/melange
```

Then construct the client with a PDO connection that can see your Melange functions and tuples view:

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

See the [Melange client guide](/melange/vanilla/latest/docs/) for the database prerequisites and the full API.

## Not sure what FGA means?

Start with [FGA in 10 minutes](/guides/fine-grained-authorization), then read [From roles and permissions to FGA](/guides/roles-to-fga). The second page is written for people who already understand RBAC and want a practical translation.

## A note on versions

All four packages are pre-1.0. Minor releases may include breaking changes, and the changelog is the source of truth. Pin Composer constraints in production and read the package changelog before upgrading.
