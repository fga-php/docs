---
title: "Framework integrations"
description: "Choose a framework integration, or learn what an integration contains and how to add one."
navigation:
  priority: 20
  label: "Integrations overview"
---

# Framework integrations

A framework integration makes FGA feel native in a framework: configuration, dependency injection, model identity, policies or gates, commands, and testing helpers.

## Available integrations

- **[Laravel + Melange](/docs/integrations/laravel-melange/index.html)** — The primary integration. PostgreSQL-native checks with a complete Laravel workflow.
- **[Laravel (driver-agnostic)](/docs/integrations/laravel.html)** — The Laravel layer without a backend. Use it with a custom driver or a future client package.

## Wanted integrations

| Framework | Status | What is missing |
| --- | --- | --- |
| Symfony | Wanted | Bundle, service definitions, entity identity, voter/policy bridge, commands, testing helpers |
| Tempest | Wanted | Container wiring, model identity, authorization bridge, commands, testing helpers |

The core packages already work in these frameworks. What is missing is the framework-specific adapter that makes the API idiomatic.

> **No placeholder packages**
>
> A wanted integration has no package and no installation command. If you want to build one, start with [Build an integration](/docs/integrations/building-an-integration.html) and use the Laravel layer as the reference design.

## What an integration should include

A complete integration usually has:

1. **A framework base package** — for example `fga-php/laravel`. It depends on `fga-php/fga` and knows the framework, but not a backend.
2. **One driver package per backend** — for example `fga-php/melange-laravel`. It depends on the base package and the client package, registers the driver, and adds backend-specific configuration and commands.
3. **Model or entity identity** — a convention for turning an application object into `Fga\Subject` and `Fga\Resource`.
4. **An authorization surface** — facade, DI service, policy base class, gates, middleware, or whatever is idiomatic in the framework.
5. **Commands** — at least a permission check and an explanation; search commands are valuable.
6. **A test fake** — so application tests do not need a real backend.
7. **Documentation** — a getting-started page, a configuration reference, a capability table, and a production checklist.

## The current reference

The Laravel integration is deliberately split this way:

```text
fga-php/fga
├── fga-php/laravel          framework layer
│   └── fga-php/melange-laravel   driver + workflow
└── fga-php/melange          backend client
    └── fga-php/melange-laravel
```

That structure is the template for `symfony`, `symfony-melange`, `tempest`, `tempest-melange`, and future combinations.

Read [Build an integration](/docs/integrations/building-an-integration.html) for the implementation path.
