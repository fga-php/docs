---
title: "FGA in 10 minutes"
description: "The mental model behind fine-grained authorization, without the vendor tour."
navigation:
  group: "FGA Concepts"
  priority: 50
  label: "FGA in 10 minutes"
---
# FGA in 10 minutes

Fine-grained authorization (FGA) asks a narrow question:

> Can **this subject** perform **this action** on **this resource**?

Everything else is about how that question is answered, how relationships are stored, and how the answer is audited.

## The four nouns

| Noun | Example | Meaning |
| --- | --- | --- |
| **Subject** | `user:alice`, `team:eng#member` | Who is asking |
| **Action** | `can_read`, `can_write` | What they want to do |
| **Resource** | `document:123`, `folder:eng` | What they want to do it to |
| **Relationship** | `document:123#owner@user:alice` | Why the answer should be yes |

A decision is the result: allow or deny, sometimes with context explaining why.

## From roles to relationships

A role-based system usually answers:

> Does Alice have the `editor` role?

An FGA system answers:

> Is Alice related to this document in a way that grants `can_read`?

That shift matters because roles are global and relationships are specific. “Editor” can mean editor of one document, one folder, one organization, or the whole system. FGA makes that scope explicit in the tuple or the model.

The full translation is in [From roles and permissions to FGA](/guides/roles-to-fga).

## A tuple is a sentence

```text
document:123#viewer@user:alice
```

Read it as:

> Alice is a viewer of document 123.

The general shape is:

```text
object#relation@subject
```

A userset subject adds a relation:

```text
document:123#viewer@team:eng#member
```

Read it as:

> Every member of team eng is a viewer of document 123.

A wildcard grants everyone:

```text
document:123#viewer@user:*
```

Read it as:

> Any user is a viewer of document 123.

Wildcards are powerful and easy to misuse. Use them for genuinely public resources, not as a shortcut around a missing relationship.

## A model is a set of rules

Tuples are data. A model defines which relations exist and how permissions are computed:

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

This model says:

- An owner or viewer can read.
- Owners and viewers are assigned by tuples.
- A wildcard viewer can grant public read access.

The model is the policy. The tuples are the facts.

## Evaluation is a graph walk

A check starts with the requested tuple and walks the relationships:

```text
Can user:alice read document:123?
  → is Alice an owner?        no
  → is Alice a viewer?        yes, via document:123#viewer@user:alice
  → allow
```

Real models add groups, parent folders, usersets, intersections, exclusions, and conditions. The principle is the same: the engine finds a path from the subject to the permission.

## FGA is a category, not a product

| Thing | What it is |
| --- | --- |
| **OpenFGA** | An authorization service with a relationship model |
| **Melange** | A compiler that turns an OpenFGA model into PostgreSQL functions |
| **AuthZEN** | An API standard between an enforcement point and a decision point |
| **SpiceDB** | A Zanzibar-inspired authorization database |

They overlap in vocabulary, not in implementation. This project gives them a shared PHP request/response vocabulary through `Fga\Evaluator`.

## When RBAC is enough

Do not adopt FGA because it is fashionable. RBAC is a good fit when:

- Roles are few and stable.
- Permissions are global, not per-resource.
- A single application owns the data.
- You do not need sharing, inheritance, or per-tenant scopes.

FGA earns its complexity when:

- Permissions depend on relationships between resources.
- Roles are scoped to tenants, projects, folders, or individual resources.
- Users share resources with other users or groups.
- Multiple services need a consistent answer.
- You need to explain why access was granted.

## What these docs add

The PHP packages give you:

- A shared request/response vocabulary (`fga`)
- A PostgreSQL-native backend (`melange`)
- Laravel ergonomics (`laravel`, `melange-laravel`)
- A test fake and a path to more clients

They do not replace the canonical explanations. Read [OpenFGA: Fine-grained authorization](https://openfga.dev/docs/fga) for the deeper treatment, [Melange](https://melange.sh/docs) for the PostgreSQL compiler, and the [AuthZEN specification](https://openid.github.io/authzen/) for the API standard.
