---
title: "Roadmap"
description: "The two growth axes, what exists today, and how to propose a package."
navigation:
  priority: 82
  label: "Roadmap"
---

# Roadmap

The project grows in two independent directions:

1. **New FGA clients** for engines and protocols.
2. **New framework integrations** for existing clients.

Keeping those axes separate is what lets a Symfony integration reuse Melange, and a new engine reuse Laravel.

## Current

| Direction | Available |
| --- | --- |
| Clients | Melange (`fga-php/melange`) |
| Framework integrations | Laravel + Melange (`fga-php/melange-laravel`) |
| Framework base | Laravel (`fga-php/laravel`) |
| Core | `fga-php/fga` |

## Wanted clients

| Backend | Type | Why it matters |
| --- | --- | --- |
| OpenFGA | Service | Centralized, multi-language authorization with stores and model IDs |
| AuthZEN | Protocol adapter | Standard PEP/PDP boundary; works with any compliant PDP |
| SpiceDB | Database | Zanzibar-inspired consistency model and gRPC ecosystem |

Each has a concept page: [OpenFGA](/docs/clients/openfga.html), [AuthZEN](/docs/clients/authzen.html), [SpiceDB](/docs/clients/spicedb.html).

## Wanted integrations

| Framework | With Melange | With other clients |
| --- | --- | --- |
| Symfony | Wanted | Wanted after the base |
| Tempest | Wanted | Wanted after the base |

The framework base package should land before the driver packages. See [Add a framework integration](/docs/extending/adding-a-framework.html).

## How to propose a package

1. Open a discussion or issue in the [fga-php organization](https://github.com/fga-php) describing the backend or framework.
2. Map the backend to the core contracts and list unsupported features.
3. Start with a client, even if the goal is a framework integration.
4. Add tests against a real backend.
5. Add documentation using the existing page structure.
6. Add the package to [Compatibility](/docs/start/compatibility.html) and this roadmap.

## What “done” means

A package is ready for the “available” label when:

- It has a tagged release and a changelog.
- The public API is documented.
- Unsupported operations throw with useful messages.
- There is a real integration test suite.
- The getting-started path works from a clean project.
- The docs matrix and cards are updated.

## What this roadmap is not

- It is not a promise of dates.
- It is not a list of half-built packages.
- It is not a claim that every backend should be supported.

If a package is wanted, the docs say so. If it is available, it has a version and an installation command.

> **Start with the contract**
>
> The fastest way to evaluate a new backend is to implement `Fga\Evaluator` and run the fake-based contract tests. If the mapping is awkward, the backend may not fit the common vocabulary without a new optional capability.
