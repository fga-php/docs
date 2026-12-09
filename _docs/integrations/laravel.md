---
title: "Laravel (driver-agnostic)"
description: "The Laravel layer without a backend. Use it with a custom driver or a future client package."
navigation:
  priority: 21
  label: "Laravel (driver-agnostic)"
---

# Laravel (driver-agnostic)

`fga-php/laravel` is the framework layer. It provides the manager, facade, Eloquent identity, policies, gates, commands, and testing helpers, but it does not include an authorization backend.

The only packaged backend today is Melange, through [`fga-php/melange-laravel`](/docs/integrations/laravel-melange/index.html). This page is for applications that want Laravel ergonomics with a different driver, and for package authors building one.

## Installation

```bash
composer require fga-php/laravel
```

You also need a driver package, or a custom driver registered with `Fga::extend()`.

## Configuration

Publish the base configuration:

```bash
php artisan vendor:publish --tag=fga-config
```

```php
return [
    'default' => env('FGA_DRIVER', 'melange'),

    'drivers' => [
        // Driver packages merge their defaults here.
    ],

    'gates' => [
        'can_read' => 'can_read',
    ],

    'subject_type' => 'user',
];
```

The default driver name is `melange`, but the driver still has to be registered. If it is not, resolving the default throws a `ConfigurationException` that tells you to install its package or register it with `Fga::extend()`.

## Registering a custom driver

A driver is any object that implements `Fga\Evaluator`:

```php
use Fga\Laravel\Facades\Fga;

Fga::extend('custom', static function ($app, array $config): Fga\Evaluator {
    return new App\Fga\CustomClient($config['endpoint']);
});
```

Then configure it:

```php
'drivers' => [
    'main' => [
        'driver' => 'custom',
        'endpoint' => env('FGA_ENDPOINT'),
    ],
],
```

`Fga::driver('main')` resolves that entry. `Fga::driver()` resolves the default.

> **Capabilities come from the driver**
>
> The manager checks optional capabilities at runtime. If your driver implements `Fga\ResourceSearcher`, `searchResources()` works. If it does not, the manager throws `UnsupportedOperation`. You do not need to register capabilities separately.

## What the package provides

- `Fga\Laravel\FgaManager` and the `Fga` facade
- `Fga\Laravel\Concerns\HasFgaIdentity`
- `Fga\Laravel\Policies\FgaPolicy`
- Config-driven gates
- Generic Artisan commands:
  - `fga:check`
  - `fga:explain`
  - `fga:search-resources`
  - `fga:search-subjects`
- Capability bindings for `Evaluator`, `SubjectSearcher`, `ResourceSearcher`, `ActionSearcher`, `Explainer`, `Expander`, and `AccessFilter`
- `Fga::fake()` and `Fga\Testing\FakeEvaluator`

## Eloquent identity

```php
use Fga\Laravel\Concerns\HasFgaIdentity;

final class Document extends Model
{
    use HasFgaIdentity;
}
```

The trait resolves the type from the class basename (`Document` → `document`) and the ID from the primary key. Override `fgaType()` when needed.

## Policies and gates

```php
final class DocumentPolicy extends FgaPolicy
{
    public function view($user, Document $document): bool
    {
        return $this->allows($user, 'can_read', $document);
    }
}
```

Gates are registered from `fga.gates`. See [Authorization](/docs/integrations/laravel-melange/authorization.html) for the complete examples; they apply to any driver.

## Testing

```php
$fake = Fga::fake()->allow($alice, $read, $document);

$this->assertTrue(Fga::allows($alice, 'can_read', $document));
```

`Fga::fake()` works without a registered backend. The fake implements every capability contract.

## When to use this package alone

- You are writing a driver package for OpenFGA, AuthZEN, SpiceDB, or an internal service.
- You want to use `Fga::fake()` in tests before choosing a backend.
- You are prototyping a Laravel integration for a non-Melange backend.

For a complete productized integration, pair this package with a driver package. The [Melange integration](/docs/integrations/laravel-melange/index.html) is the reference.
