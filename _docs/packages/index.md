---
title: "Package map"
description: "The four packages, their dependency graph, and which one to install."
navigation:
  priority: 70
  label: "Package map"
---

# Package map

This section is for package developers and curious consumers. Each page explains what a package does, how to use it, and where its extension points are.

## The graph

```text
fga-php/fga
├── fga-php/laravel
│   └── fga-php/melange-laravel
└── fga-php/melange
    └── fga-php/melange-laravel
```

`melange-laravel` is the only package that depends on all three layers. Applications normally install only that package for Laravel + Melange.

## The packages

| Package | Repository | Type | Install when |
| --- | --- | --- | --- |
| `fga-php/fga` | [fga-php/fga](https://github.com/fga-php/fga) | Core contracts | You are writing a client, integration, or backend-agnostic code. |
| `fga-php/laravel` | [fga-php/laravel](https://github.com/fga-php/laravel) | Framework layer | You want Laravel ergonomics with a driver you provide. |
| `fga-php/melange` | [fga-php/melange](https://github.com/fga-php/melange) | Backend client | You want Melange in any PHP application. |
| `fga-php/melange-laravel` | [fga-php/melange-laravel](https://github.com/fga-php/melange-laravel) | Complete integration | You want Laravel + Melange. |

## What belongs where

### Core

`fga-php/fga` must not know about Laravel, PDO, or Melange. It defines:

- `Fga\Evaluator`
- Evaluation, search, explain, expand, and option objects
- Subject, action, and resource value objects
- Optional capability interfaces
- The test fake

### Client

A client implements the core contracts for one backend. `fga-php/melange` knows about PDO and Melange's generated SQL functions. It does not know about Laravel.

### Framework layer

`fga-php/laravel` knows about Laravel's container, configuration, Eloquent, gates, policies, and Artisan. It must not know about Melange.

### Integration

`fga-php/melange-laravel` is the composition. It registers the Melange driver with the Laravel manager and adds the Melange workflow.

## Versioning

The packages are released independently and use branch aliases:

| Package | Current version | Branch alias |
| --- | --- | --- |
| `fga` | 0.3.1 | `0.3.x-dev` |
| `laravel` | 0.2.1 | `0.2.x-dev` |
| `melange` | 0.4.0 | `0.4.x-dev` |
| `melange-laravel` | 0.6.0 | `0.6.x-dev` |

They are pre-1.0. A minor release may contain a breaking change. The integration pins compatible ranges, but applications should still pin their own constraints and read the changelogs.

> **Do not mix unlisted versions**
>
> `melange-laravel` declares the compatible ranges for the other three packages. If you override one of those constraints, test the combination. The contracts changed between 0.1, 0.2, and 0.3; older examples may not compile.

## Contributing

- New backend: [Add an FGA client](/docs/extending/adding-a-client.html)
- New framework: [Add a framework integration](/docs/extending/adding-a-framework.html) → see [Build an integration](/docs/integrations/building-an-integration.html)
- Roadmap: [Wanted packages](/docs/extending/roadmap.html)
