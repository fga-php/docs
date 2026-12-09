---
title: "FGA clients"
description: "Understand the PHP client layer, what is available, and what \u201cwanted\u201d means."
navigation:
  priority: 40
  label: "Clients overview"
---

# FGA clients

An **FGA client** is a PHP package that implements the core `Fga\Evaluator` contract for one backend or protocol. A **framework integration** wires a client into a framework. The two layers are independent.

## Available

- **[Melange](/docs/clients/melange/index.html)** — PDO client for Melange's generated PostgreSQL functions. Evaluation, batch, search, explain, expand, and SQL access filters.

## Wanted

- **[OpenFGA](/docs/clients/openfga.html)** — A client for the OpenFGA HTTP or gRPC API. Stores, model IDs, consistency, and conditions.
- **[AuthZEN](/docs/clients/authzen.html)** — An adapter for any policy decision point that implements the AuthZEN Authorization API 1.0.
- **[SpiceDB](/docs/clients/spicedb.html)** — A client for SpiceDB's Zanzibar-style schema, relationships, and consistency tokens.

> **Wanted is not a release**
>
> There is no installation command for a wanted client. The pages explain the backend, the mapping to the core contracts, and what a package would need. See [Add a client](/docs/extending/adding-a-client.html) if you want to build one.

## Engines, protocols, and clients

| Term | Meaning | Example |
| --- | --- | --- |
| **FGA engine** | A system that stores relationships or policies and answers authorization questions. | OpenFGA, SpiceDB, Melange |
| **Protocol** | A standard API between an enforcement point and a decision point. | AuthZEN |
| **Client** | A PHP package that implements `Fga\Evaluator` for an engine or protocol. | `fga-php/melange` |
| **Integration** | A framework package that exposes the client idiomatically. | `fga-php/melange-laravel` |

Melange is an engine implemented as a PostgreSQL compiler. AuthZEN is a protocol, not an engine. A client can wrap a service, a database, or an HTTP API.

## What every client must implement

- `Fga\Evaluator::evaluate()`
- `Fga\Evaluator::evaluateAll()`

Then, only if the backend supports them:

- `Fga\SubjectSearcher`
- `Fga\ResourceSearcher`
- `Fga\ActionSearcher`
- `Fga\Explainer`
- `Fga\Expander`
- `Fga\AccessFilter`

See the [compatibility matrix](/docs/start/compatibility.html) for the current capability coverage.

## Choosing an engine

The short version:

- **Melange** when you want authorization inside PostgreSQL with no extra service.
- **OpenFGA** when you want a centralized authorization service with a mature multi-language API.
- **AuthZEN** when you already have a PDP and want a standard decision boundary.
- **SpiceDB** when you want a Zanzibar-inspired authorization database with its own consistency model.

The detailed decision guide is [Choosing an engine](/docs/clients/choosing-an-engine.html).
