---
title: "SpiceDB"
description: "Understand SpiceDB's Zanzibar-inspired model and what a PHP client would need."
navigation:
  group: "Engines & Protocols"
  priority: 120
  label: "SpiceDB"
---
# SpiceDB

**Status:** Client wanted. There is no `fga-php/spicedb` package yet.

[SpiceDB](https://authzed.com/docs) is an open-source, Zanzibar-inspired authorization database from AuthZed. It stores relationships and a schema, and answers permission checks through a gRPC API.

## What makes it different

- A dedicated authorization database, not a library inside your application database
- Its own schema language and relationship model
- Strong consistency controls, including ZedTokens and consistency modes
- gRPC-first API with client libraries in several languages
- A permission system designed for low-latency checks at scale

SpiceDB and OpenFGA share Zanzibar ancestry but differ in schema language, API, consistency model, and operations. A model is not portable by copy-paste.

## The shape of a schema

SpiceDB schemas define definitions, relations, and permissions:

```zed
definition user {}

definition document {
    relation owner: user
    relation viewer: user

    permission read = owner + viewer
}
```

Relationships are written as relationship tuples:

```text
document:123#viewer@user:alice
```

A check asks:

```text
document:123#read@user:alice
```

See the [SpiceDB documentation](https://authzed.com/docs) for the schema language and consistency model.

## What a PHP client would map

| Core concept | SpiceDB |
| --- | --- |
| `Fga\Subject` | Subject in a relationship or check |
| `Fga\Action` | Permission name |
| `Fga\Resource` | Resource object |
| `Fga\Evaluation\Decision` | `PERMISSIONSHIP_HAS_PERMISSION` |
| `Fga\ResourceSearcher` | LookupResources |
| `Fga\SubjectSearcher` | LookupSubjects |
| `Fga\Expander` | ExpandPermissionTree |
| Consistency options | A `RequestOptions` extension, not a core field |

Consistency tokens and consistency modes are backend-specific. They belong in an extension object, the same way OpenFGA store and model IDs do.

## What a client package needs

- A gRPC or HTTP transport
- Token/credential handling
- Schema/relationship write support, or a documented decision to keep the client read-only
- Mapping SpiceDB error codes to `Fga\Exception\FgaException`
- Consistency options
- Pagination and caveats/conditions if the API surface supports them
- Documentation of what is not supported

If you want to build it, start with [Add a client](/contribute/adding-a-client).

## When to choose SpiceDB

- You want a Zanzibar-inspired authorization database with its own consistency model.
- You are comfortable operating a dedicated service.
- Your platform already uses AuthZed or the SpiceDB ecosystem.
- You need consistency controls that a compile-to-SQL approach does not provide.

For an in-database approach, see [Melange](/melange/vanilla/latest/docs/). For a centralized service with a different API and model, see [OpenFGA](/openfga).

> **Zanzibar is a family, not a wire format**
>
> OpenFGA and SpiceDB both trace back to Google's Zanzibar paper. Their schemas and APIs are different. The FGA PHP core can abstract the request/response shape, not the modeling language or consistency semantics.

## Canonical reading

- [SpiceDB documentation](https://authzed.com/docs)
- [SpiceDB on GitHub](https://github.com/authzed/spicedb)
- [AuthZed: Consistency](https://authzed.com/docs/spicedb/concepts/consistency)
