---
title: "OpenFGA"
description: "Understand OpenFGA, the reference relationship-based authorization service, and what a PHP client would need."
navigation:
  group: "Engines & Protocols"
  priority: 100
  label: "OpenFGA"
---
# OpenFGA

**Status:** Client wanted. There is no `fga-php/openfga` package yet.

[OpenFGA](https://openfga.dev) is a CNCF authorization service inspired by Google Zanzibar. It stores relationship tuples and an authorization model, and answers check, expand, list-objects, and list-users questions through HTTP and gRPC APIs.

## What makes it different

OpenFGA is a **centralized service**, not a library inside your database.

- Applications call an OpenFGA server.
- The server stores tuples and models in its own datastore (PostgreSQL, MySQL, SQLite, or memory).
- A **store** isolates environments or tenants.
- An **authorization model** has an ID; checks are evaluated against a specific model.
- The API supports consistency preferences, contextual tuples, and conditional tuples.
- SDKs exist for several languages, and the HTTP/gRPC API is documented.

That makes OpenFGA a good fit for a platform with multiple services, languages, or teams that need one authorization source of truth.

## The model in one example

```fga
model
  schema 1.1

type user

type document
  relations
    define owner: [user]
    define viewer: [user, user:*]
    define can_read: owner or viewer
```

A tuple grants access:

```text
document:123#viewer@user:alice
```

A check asks whether a subject can perform an action on an object:

```text
can user:alice read document:123?
```

The evaluation walks the relationship graph. See [The OpenFGA model](/guides/openfga-model) for the concepts, and the [OpenFGA docs](https://openfga.dev/docs/fga) for the full language.

## What a PHP client would map

The core contracts fit OpenFGA naturally:

| Core concept | OpenFGA |
| --- | --- |
| `Fga\Subject` | Subject in a check or tuple |
| `Fga\Action` | Relation name |
| `Fga\Resource` | Object |
| `Fga\Evaluation\EvaluationRequest` | Check request |
| `Fga\Evaluation\Decision` | `allowed` boolean plus context |
| `Fga\Evaluation\EvaluationsSemantic` | Client-side or API batch semantics |
| `Fga\SubjectSearcher` | List users / list subjects |
| `Fga\ResourceSearcher` | List objects |
| `Fga\Explainer` | Expand or trace, depending on the API surface |
| `Fga\Options\RequestOptions` | Contextual tuples and an OpenFGA extension |

Vendor-specific settings — store ID, model ID, consistency — belong in `RequestOptions::$extensions` or in the client configuration. They must not leak into the common contract.

## What a client package needs

- An HTTP or gRPC transport with authentication
- Store and model selection
- Mapping OpenFGA errors to `Fga\Exception\FgaException` subclasses
- Consistency and contextual-tuple support
- Search pagination
- A test fake path
- Documentation for unsupported operations

If you want to build it, start with [Add a client](/contribute/adding-a-client).

> **No PHP SDK on the official list**
>
> OpenFGA publishes SDKs for several languages. The absence of a PHP SDK is an opportunity, not a blocker: the HTTP API is documented and stable enough to wrap. Check the [OpenFGA SDK list](https://openfga.dev/docs/getting-started/setup-openfga) for the current state.

## When to choose OpenFGA

- Authorization is shared across services and languages.
- You want a dedicated authorization service with its own audit and operations story.
- You need stores, model IDs, consistency controls, or conditional tuples.
- You are willing to operate another service and datastore.

If you want authorization inside PostgreSQL with no extra service, see [Melange](/melange/vanilla/latest/docs/).

## Canonical reading

- [OpenFGA: Fine-grained authorization](https://openfga.dev/docs/fga)
- [OpenFGA: Authorization concepts](https://openfga.dev/docs/authorization-concepts)
- [OpenFGA: Product concepts](https://openfga.dev/docs/concepts)
- [OpenFGA: Modeling getting started](https://openfga.dev/docs/modeling/getting-started)
- [OpenFGA on GitHub](https://github.com/openfga/openfga)
