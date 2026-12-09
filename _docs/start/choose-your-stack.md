---
title: "Choose your stack"
description: "Pick the framework and FGA backend combination that fits your application today."
navigation:
  priority: 11
  label: "Choose your stack"
---

# Choose your stack

There are two independent choices: the **framework** that should feel native, and the **FGA backend** that makes the decisions. The project is designed so either axis can grow without changing the other.

> **Before you choose**
>
> Only **Laravel + Melange** is a complete, packaged integration today. The other combinations are either possible with the base packages or explicitly wanted. This page marks the difference instead of pretending every cell is finished.

## The short decision tree

### “I have a Laravel app and PostgreSQL”

Install `fga-php/melange-laravel` and follow the [Laravel + Melange guide](/docs/integrations/laravel-melange/index.html). This is the shortest path: one package pulls in the core contracts, the Laravel layer, and the Melange driver.

### “I have a Laravel app, but I want a different engine”

Use `fga-php/laravel` for the framework layer and register a driver with `Fga::extend()`. There is no packaged OpenFGA, AuthZEN, or SpiceDB driver yet; see [Laravel (driver-agnostic)](/docs/integrations/laravel.html).

### “I have a Symfony or Tempest app”

Use `fga-php/fga` plus the client package directly. Framework integration is a wanted contribution; the [build an integration guide](/docs/integrations/building-an-integration.html) describes the shape it should take.

### “I have any PHP app and PostgreSQL”

Use `fga-php/melange`. You get the PDO client, search, explain, expand, and SQL access filters without a framework layer. Start with the [Melange client guide](/docs/clients/melange/index.html).

### “I want a centralized authorization service”

OpenFGA is the reference service in this space, but there is no `fga-php/openfga` package yet. Read [OpenFGA](/docs/clients/openfga.html) to understand the model and the client that needs building.

### “I already have a PDP that speaks AuthZEN”

An AuthZEN adapter would fit the core contracts unusually well. There is no package yet; see [AuthZEN](/docs/clients/authzen.html) and the [client contribution guide](/docs/extending/adding-a-client.html).

## Availability at a glance

| Framework | Melange | OpenFGA | AuthZEN | SpiceDB |
| --- | --- | --- | --- | --- |
| Laravel | **`melange-laravel`** | Wanted | Wanted | Wanted |
| Symfony | Base packages only | Wanted | Wanted | Wanted |
| Tempest | Base packages only | Wanted | Wanted | Wanted |
| Framework-agnostic PHP | **`melange`** | Wanted | Wanted | Wanted |

The full package and capability matrix lives in [Compatibility](/docs/start/compatibility.html).

## Choose by what you value

- **[No extra service](/docs/clients/melange/index.html)** — Melange compiles the model into PostgreSQL functions. Your database is the authorization engine.
- **[Framework-native ergonomics](/docs/integrations/laravel.html)** — Laravel gets a manager, facade, Eloquent identity, policies, gates, commands, and a fake.
- **[A standard decision API](/docs/clients/authzen.html)** — AuthZEN standardizes the boundary between a policy enforcement point and a policy decision point.

> **You can migrate later**
>
> The core contracts are backend-neutral. A Laravel application talks to `Fga\Evaluator`, not to Melange directly, so a future driver can replace the backend without rewriting policies or controllers. Keep framework code on the facade and core objects, not on `Melange\Client`.
