---
title: "fga-php/laravel"
description: "The driver-agnostic Laravel layer: manager, facade, Eloquent identity, policies, gates, commands, and testing."
navigation:
  group: "Packages"
  priority: 30
  label: "fga-php/laravel"
---
# fga-php/laravel

`fga-php/laravel` is the framework adapter. It knows Laravel, not a backend.

**For application developers:** install it when you have a driver package, or use it with `Fga::fake()` while you build one.

**For package authors:** use it as the base for a driver package.

## Install

```bash
composer require fga-php/laravel
```

## What it registers

`Fga\Laravel\FgaServiceProvider`:

- Merges `config/fga.php`
- Registers `FgaManager` as a singleton
- Aliases `Fga\Evaluator` to the default driver
- Binds each optional capability contract to the driver, throwing `UnsupportedOperation` when missing
- Registers gates from `fga.gates`
- Registers the generic `fga:*` commands

## The manager

`Fga\Laravel\FgaManager` extends Laravel's `Manager`. It resolves named driver configurations:

```php
'drivers' => [
    'main' => [
        'driver' => 'melange',
        'connection' => 'pgsql',
    ],
],
```

```php
Fga::driver('main'); // Fga\Evaluator
Fga::driver();       // default driver
```

A driver package registers a factory:

```php
$manager->extend('melange', static function ($app, array $config): Fga\Evaluator {
    return new Melange\Client(/* ... */);
});
```

The manager validates that the factory returns `Fga\Evaluator`.

## Facade surface

```php
Fga::allows($user, 'can_read', $document);
Fga::evaluate($user, 'can_read', $document);
Fga::evaluateAll([Fga::evaluation($user, 'can_read', $document)]);
Fga::searchResources($user, 'can_read', 'document');
Fga::searchSubjects('user', 'can_read', 'document:123');
Fga::explain($user, 'can_read', $document);
Fga::expand($document, 'can_read');
Fga::accessSet($user, 'can_read', 'document');
Fga::fake();
```

It also exposes entity resolution helpers: `subject()`, `resource()`, `action()`, `subjectType()`, `resourceType()`.

## Entity resolution

`Fga\Laravel\EntityResolver` converts:

- `Fga\Subject\Subject` and `Fga\Resource\Resource` unchanged
- `"type:id"` strings through the core parsers
- Eloquent models through `fgaSubject()` / `fgaResource()` when available
- Models without the trait through `fgaType()` or the snake_case class basename
- Authenticated users through `fga.subject_type`

This is why the facade accepts models, core objects, and strings interchangeably.

## Eloquent identity

```php
use Fga\Laravel\Concerns\HasFgaIdentity;

final class Document extends Model
{
    use HasFgaIdentity;
}
```

Provides `fgaType()`, `fgaSubject()`, `fgaResource()`, and the `accessibleBy()` scope. The scope uses `AccessFilter` when available, then falls back to `ResourceSearcher`, then throws `UnsupportedOperation`.

## Policies and gates

`Fga\Laravel\Policies\FgaPolicy` is a tiny base class:

```php
abstract class FgaPolicy
{
    protected function allows(Authenticatable $user, string $action, Model|Resource $resource): bool
    {
        return app(FgaManager::class)->allows($user, $action, $resource);
    }
}
```

It does not discover policies or define abilities. Laravel does that. Gates are registered from configuration.

## Commands

- `fga:check`
- `fga:explain`
- `fga:search-resources`
- `fga:search-subjects`

They work with any driver that implements the relevant capability.

## Testing

`Fga::fake()` replaces the default driver with `Fga\Testing\FakeEvaluator`. It works without a registered backend.

## Package-author notes

- Do not add backend-specific configuration to this package.
- Register drivers through `extend()`, not by editing the manager.
- Bind capabilities in the service provider only if the driver implements them.
- Keep the fake path backend-free.
- Add a driver package for each backend; see [Build an integration](/contribute/building-an-integration).

> **Default driver name**
>
> The default driver is `melange`, but this package does not register it. If the driver package is absent, resolving the default throws a `ConfigurationException` with installation guidance.
