---
title: "Choosing an engine"
description: "A practical comparison of Melange, OpenFGA, AuthZEN, and SpiceDB for PHP applications."
navigation:
  group: "Engines & Protocols"
  priority: 90
  label: "Choosing an engine"
---
# Choosing an engine

There is no single best FGA engine. The right choice depends on where authorization data lives, who operates it, and how many services need to ask the question.

## The short comparison

| | Melange | OpenFGA | AuthZEN | SpiceDB |
| --- | --- | --- | --- | --- |
| **What it is** | OpenFGA-to-PostgreSQL compiler | Authorization service | PEP/PDP API standard | Authorization database |
| **Where data lives** | Your PostgreSQL tables | OpenFGA datastore | Your PDP | SpiceDB datastore |
| **Extra service** | No | Yes | Depends on the PDP | Yes |
| **Model language** | OpenFGA DSL | OpenFGA DSL | Not defined | SpiceDB schema |
| **Transactional checks** | Yes, same connection | No | Depends on PDP | No |
| **Multi-language** | Via SQL | Yes | Yes, if PDP supports it | Yes |
| **PHP client today** | **Available** | Wanted | Wanted | Wanted |
| **Laravel integration** | **Available** | Wanted | Wanted | Wanted |

## Choose Melange when…

- You are on PostgreSQL and want no separate authorization service.
- Authorization must see uncommitted rows in the current transaction.
- You want the model and its migrations to live with the application.
- You are on Laravel and want the batteries-included path.

Melange is not a general-purpose distributed authorization service. It compiles a model into SQL functions and reads relationships from a view. That is a strength when the database is already the source of truth, and a constraint when many services need a shared decision point.

## Choose OpenFGA when…

- Multiple services and languages need one authorization source of truth.
- You want a dedicated service with stores, model IDs, and consistency controls.
- You need conditional tuples or a mature multi-language API.
- You are willing to operate another service and datastore.

The PHP client does not exist yet. If you need it now, budget for building it or call the HTTP API directly behind a small application adapter.

## Choose AuthZEN when…

- You already have a PDP and want a standard decision API.
- You want to separate the enforcement point from the policy engine.
- You need standardized search endpoints and batch semantics.
- You can accept that AuthZEN does not define the policy model or storage.

AuthZEN is not an alternative to OpenFGA or SpiceDB in the same category. It is the contract between your application and whichever PDP you use. Some PDPs may expose AuthZEN; others expose their own API.

## Choose SpiceDB when…

- You want a Zanzibar-inspired authorization database.
- You need its consistency model and gRPC API.
- You are already in the AuthZed ecosystem.
- You are comfortable operating a dedicated authorization service.

## A decision checklist

1. **Where is the source of truth for relationships?**
   Existing PostgreSQL tables → Melange. A separate authorization store → OpenFGA or SpiceDB.
2. **How many services ask the question?**
   One Laravel app → Melange. Many services → a centralized service.
3. **Do checks need to see uncommitted data?**
   Yes → Melange on the same connection. No → a service is fine.
4. **Do you need a standard PEP/PDP boundary?**
   Yes → AuthZEN in front of a PDP.
5. **What PHP support exists today?**
   Only Melange. Everything else needs a client or direct API integration.
6. **Who operates it?**
   A database team may prefer Melange; a platform team may prefer OpenFGA or SpiceDB.

> **You can start small and keep the boundary**
>
> Use `Fga\Evaluator` in application code, not a backend client. A Laravel policy that calls `Fga::allows()` does not care whether the driver is Melange, OpenFGA, or an AuthZEN adapter. That boundary is the whole point of the core package.

## What this project supports today

| Path | Status |
| --- | --- |
| Laravel + Melange | Available |
| Plain PHP + Melange | Available |
| Laravel + custom driver | Available via `Fga::extend()` |
| OpenFGA | Client wanted |
| AuthZEN | Adapter wanted |
| SpiceDB | Client wanted |
| Symfony/Tempest + Melange | Base packages only |

See [Compatibility](/guides/compatibility) for the full matrix.

## Canonical reading

- [OpenFGA: FGA introduction](https://openfga.dev/docs/fga)
- [OpenFGA: Learn authorization](https://openfga.dev/docs/learn)
- [Melange documentation](https://melange.sh/docs)
- [AuthZEN Authorization API 1.0](https://openid.github.io/authzen/)
- [SpiceDB documentation](https://authzed.com/docs)
