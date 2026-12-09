---
title: "Project map"
description: "The four repositories, their responsibilities, and how they compose."
navigation:
  priority: 12
  label: "Project map"
---

# Project map

FGA PHP is not one package. It is a small family of packages with deliberately narrow responsibilities.

## The pieces

| Repository | Package | Responsibility |
| --- | --- | --- |
| [`fga-php/fga`](https://github.com/fga-php/fga) | `fga-php/fga` | Framework- and backend-neutral contracts, requests, decisions, exceptions, and a test fake. |
| [`fga-php/melange`](https://github.com/fga-php/melange) | `fga-php/melange` | A PDO client that implements those contracts for Melange's generated PostgreSQL functions. |
| [`fga-php/laravel`](https://github.com/fga-php/laravel) | `fga-php/laravel` | The driver-agnostic Laravel layer: manager, facade, Eloquent identity, policies, gates, commands. |
| [`fga-php/melange-laravel`](https://github.com/fga-php/melange-laravel) | `fga-php/melange-laravel` | The Melange driver for Laravel plus the schema, migration, and generation workflow. |

## How they depend on each other

```text
fga-php/fga
├── fga-php/laravel
│   └── fga-php/melange-laravel
└── fga-php/melange
    └── fga-php/melange-laravel
```

`melange-laravel` is the only package that knows about all three layers. Applications normally install only that package for Laravel + Melange.

## What each layer is for

### `fga`

This is the vocabulary. It defines `Fga\Evaluator`, the value objects (`Subject`, `Action`, `Resource`), the request/response objects, the optional capability interfaces, and the `FakeEvaluator`.

Use it directly if you are writing a driver, a framework integration, or a backend-agnostic library.

### `melange`

This is the backend adapter. It turns core requests into SQL calls against Melange's generated functions and maps the results back into core decisions.

Use it directly in any PHP application with a PDO PostgreSQL connection.

### `laravel`

This is the framework adapter. It knows about Laravel's container, configuration, Eloquent models, gates, policies, and Artisan. It does **not** know about Melange.

Use it when you want Laravel ergonomics with a driver that is not Melange, or when you are writing a driver package.

### `melange-laravel`

This is the productized combination. It registers the `melange` driver in the Laravel manager and adds the Melange-specific workflow: install stubs, validate the schema, apply the built-in migration (or generate committed SQL), and generate relation constants.

Use it when you want the batteries-included Laravel experience.

## Which package do I install?

- **[Laravel app](/docs/integrations/laravel-melange/installation.html)** — Install melange-laravel. It brings the other three packages with it.
- **[Plain PHP app](/docs/clients/melange/index.html)** — Install fga and melange, then construct Melange\Client with PDO.
- **[Package author](/docs/packages/index.html)** — Start with fga, then follow the client or framework integration guide.

> **Names are intentional**
>
> `fga` is the core, not the whole project. `melange` is a client, not a framework integration. `laravel` is a framework layer, not a backend. `melange-laravel` is the combination. Keeping those names separate is what makes the next client or framework possible.
