---
title: "The OpenFGA model"
description: "Object types, relations, tuples, usersets, wildcards, and conditions in the model shared by OpenFGA and Melange."
navigation:
  group: "FGA Concepts"
  priority: 70
  label: "The OpenFGA model"
---
# The OpenFGA model

OpenFGA's model is the vocabulary this project standardizes on. Melange compiles the same model language into PostgreSQL functions, so learning it pays off across both engines.

This page is a bridge. The authoritative treatment is in the [OpenFGA documentation](https://openfga.dev/docs/fga).

## Types and objects

A **type** defines a class of thing:

```fga
type user
type document
type folder
type organization
```

An **object** is an instance of a type:

```text
user:alice
document:123
folder:eng
organization:acme
```

The `type:id` shape appears throughout the core value objects and the wire format.

## Relations

A relation describes how one object relates to a subject:

```fga
type document
  relations
    define owner: [user]
    define viewer: [user]
```

The bracket list is a **type restriction**: only users can be direct owners or viewers.

Relations can also be computed:

```fga
type document
  relations
    define owner: [user]
    define viewer: [user]
    define can_read: owner or viewer
```

`can_read` is a permission: it is not assigned directly; it is computed from other relations.

## Tuples

A tuple is a fact:

```text
document:123#owner@user:alice
```

The shape is:

```text
object#relation@subject
```

A tuple can point at a userset:

```text
document:123#viewer@team:eng#member
```

Read: every member of team eng is a viewer.

A tuple can contain a wildcard:

```text
document:123#viewer@user:*
```

Read: any user is a viewer. The model must allow it with `[user:*]`.

## The model in one example

```fga
model
  schema 1.1

type user

type organization
  relations
    define owner: [user]
    define member: [user]
    define can_manage: owner

type folder
  relations
    define org: [organization]
    define owner: [user]
    define viewer: [user, team#member]
    define can_read: owner or viewer or member from org

type document
  relations
    define parent: [folder]
    define owner: [user]
    define editor: [user, team#member]
    define viewer: [user, user:*]
    define can_read: owner or editor or viewer or can_read from parent
    define can_write: owner or editor

type team
  relations
    define member: [user]
```

This model supports:

- Organization members reading folders
- Folder readers inheriting read access on documents
- Team-based editing
- Direct ownership
- Public documents
- A separation between read and write

## How evaluation works

A check is a graph walk. For `can_read` on a document:

```text
can_read
├── owner?             direct tuple
├── editor?            direct tuple or team membership
├── viewer?            direct tuple or wildcard
└── can_read from parent
    └── folder can_read
        ├── owner?
        ├── viewer?
        └── member from org
```

The engine stops when it finds a path that grants the permission. A deny is the absence of a granting path (unless the model uses exclusion).

## Model, tuples, and store

| Thing | What it is | Changes how often |
| --- | --- | --- |
| **Authorization model** | Types, relations, and rewrite rules | On deploy / schema change |
| **Tuples** | Relationship facts | Constantly, with domain data |
| **Store** | Isolation boundary in OpenFGA | Per environment or tenant |

In Melange, the model lives in `melange/schema.fga` and the tuples live in the `melange_tuples` view. There is no store; the database and schema provide isolation.

## Conditions and contextual tuples

OpenFGA supports **conditions**: tuples can carry a condition that is evaluated with request context. It also supports **contextual tuples**: relationships supplied for a single request.

Melange supports contextual tuples on evaluation, batch, and search, but does not support ABAC context or conditions. A model that relies on conditions is not portable to Melange without changing the approach.

> **Model features are not universally supported**
>
> The core contracts are backend-neutral, but the model language is not a guarantee that every backend supports every feature. Check the [compatibility matrix](/guides/compatibility) and the client's limits page before designing around conditions, wildcards, or deep recursion.

## Naming advice

- Use **nouns** for types: `document`, `folder`, `organization`.
- Use **relationships** for relations: `owner`, `editor`, `viewer`, `member`, `parent`.
- Use **permissions** for computed relations: `can_read`, `can_write`, `can_manage`.
- Avoid UI labels and controller names.
- Keep the number of relations per type small enough to explain.

## Canonical reading

- [OpenFGA: Fine-grained authorization](https://openfga.dev/docs/fga)
- [OpenFGA: Concepts](https://openfga.dev/docs/concepts)
- [OpenFGA: Configuration language](https://openfga.dev/docs/configuration-language)
- [OpenFGA: Modeling building blocks](https://openfga.dev/docs/modeling/building-blocks)
- [OpenFGA: Conditions](https://openfga.dev/docs/modeling/conditions)
