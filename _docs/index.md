---
title: Documentation
description: Guides, integrations, clients, and concepts for FGA PHP.
---

# Documentation

FGA PHP is a set of PHP packages for fine-grained authorization. These docs are organized around two independent choices: the framework you use, and the FGA backend that answers the authorization question.

## Start here

- [Getting started](/docs/getting-started.html) — pick a framework and an FGA backend.
- [Choose your stack](/docs/start/choose-your-stack.html) — a decision guide for the available combinations.
- [Project map](/docs/start/project-map.html) — the four repositories and how they compose.
- [Compatibility](/docs/start/compatibility.html) — versions, capabilities, and what is still wanted.

## Framework integrations

- [Laravel + Melange](/docs/integrations/laravel-melange/index.html) — the complete, batteries-included path.
- [Laravel (driver-agnostic)](/docs/integrations/laravel.html) — the framework layer without a backend.
- [Build an integration](/docs/integrations/building-an-integration.html) — the architecture for Symfony, Tempest, and others.

## FGA clients

- [Melange](/docs/clients/melange/index.html) — the PDO client for PostgreSQL-native authorization.
- [OpenFGA](/docs/clients/openfga.html) — the reference authorization service.
- [AuthZEN](/docs/clients/authzen.html) — the standard PEP/PDP decision API.
- [SpiceDB](/docs/clients/spicedb.html) — the Zanzibar-inspired authorization database.
- [Choosing an engine](/docs/clients/choosing-an-engine.html) — a practical comparison.

## Concepts

- [FGA in 10 minutes](/docs/concepts/fine-grained-authorization.html) — the mental model.
- [From roles to FGA](/docs/concepts/roles-to-fga.html) — translate RBAC into relationships.
- [The OpenFGA model](/docs/concepts/openfga-model.html) — types, tuples, usersets, and conditions.
- [Authorization patterns](/docs/concepts/patterns.html) — multi-tenancy, hierarchies, sharing, and deny rules.

## Packages

- [Package map](/docs/packages/index.html)
- [`fga-php/fga`](/docs/packages/fga.html)
- [`fga-php/laravel`](/docs/packages/laravel.html)
- [`fga-php/melange`](/docs/packages/melange.html)
- [`fga-php/melange-laravel`](/docs/packages/melange-laravel.html)

## Project

- [Documentation & deployment](/docs/project/documentation.html)
- [Roadmap](/docs/extending/roadmap.html)

> **Canonical reading**
>
> These docs bridge the project and the sources that explain FGA in depth:
> [OpenFGA](https://openfga.dev/docs/fga),
> [Melange](https://melange.sh/docs), and
> [AuthZEN](https://openid.github.io/authzen/).
