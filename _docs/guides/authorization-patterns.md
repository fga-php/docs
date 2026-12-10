---
title: "Authorization patterns"
description: "Multi-tenancy, hierarchies, groups, sharing, separation of duties, and public access in FGA models."
navigation:
  group: "FGA Concepts"
  priority: 80
  label: "Authorization patterns"
---
# Authorization patterns

These patterns show how common product requirements translate into relationships. They are starting points, not universal schemas.

## Multi-tenancy

**Problem:** A user can be an admin in one organization and a member in another.

**Model:**

```fga
type organization
  relations
    define admin: [user]
    define member: [user]

type project
  relations
    define org: [organization]
    define can_read: member from org
    define can_write: admin from org
```

**Tuples:**

```text
organization:acme#admin@user:alice
organization:beta#member@user:alice
project:apollo#org@organization:acme
```

Alice can write Apollo (Acme) and only read Beta projects. The organization is the scope, not a global role.

## Folder hierarchies

**Problem:** A document inherits access from its folder, and folders can have parents.

**Model:**

```fga
type folder
  relations
    define parent: [folder]
    define owner: [user]
    define viewer: [user]
    define can_read: owner or viewer or can_read from parent

type document
  relations
    define parent: [folder]
    define owner: [user]
    define can_read: owner or can_read from parent
```

**Tuples:**

```text
folder:eng#parent@folder:company
folder:company#viewer@user:alice
document:spec#parent@folder:eng
```

Alice can read `spec` through `eng` → `company`. Keep the hierarchy acyclic; a cycle is a modeling bug.

## Groups and teams

**Problem:** Access is granted to a team, and membership changes independently.

**Model:**

```fga
type team
  relations
    define member: [user]

type document
  relations
    define editor: [user, team#member]
    define can_write: editor
```

**Tuple:**

```text
document:123#editor@team:eng#member
```

Adding a user to `team:eng` grants access to every document where the team is an editor. Removing the member revokes it everywhere.

> **Userset encoding in Melange**
>
> In a Melange tuples view, the team userset is stored as `subject_type = 'team'` and `subject_id = 'eng#member'`. The relation suffix is part of the ID. See [Schema & tuples](/melange/laravel/latest/docs/schema-and-tuples).

## Sharing links

**Problem:** A user can share a single document with another user, without a role.

**Model:**

```fga
type document
  relations
    define owner: [user]
    define viewer: [user]
    define can_read: owner or viewer
```

**Tuples:**

```text
document:123#owner@user:alice
document:123#viewer@user:bob
```

The share operation writes one tuple. The revoke operation deletes it. This is simpler and more precise than inventing a “shared-with-bob” role.

For time-limited shares, OpenFGA conditions are a good fit. Melange does not support conditions; use an expiration table and filter the tuples view, or revoke explicitly.

## Separation of duties

**Problem:** A user can write a document only if they are an editor **and** a member of the compliance team.

**Model:**

```fga
type document
  relations
    define editor: [user]
    define compliance: [user]
    define can_write: editor and compliance
```

This is an intersection. It is useful for sensitive operations, but it makes access harder to reason about. Use it deliberately.

## Explicit deny

**Problem:** A viewer should lose access when blocked.

**Model:**

```fga
type document
  relations
    define viewer: [user]
    define blocked: [user]
    define can_read: viewer but not blocked
```

This is a difference. OpenFGA supports it; Melange's current model support should be checked before relying on complex exclusions. Prefer removing the grant when possible; explicit deny is a strong tool.

## Public access

**Problem:** Some documents are public.

**Model:**

```fga
type document
  relations
    define viewer: [user, user:*]
    define can_read: viewer
```

**Tuple:**

```text
document:123#viewer@user:*
```

Use wildcards only for genuinely public resources. Audit them.

## Admin access

**Problem:** Platform administrators need access without being added to every resource.

**Option A: a platform object**

```fga
type platform
  relations
    define admin: [user]

type document
  relations
    define platform: [platform]
    define can_read: viewer or admin from platform
```

**Option B: application-level break-glass**

Keep the FGA model free of a universal admin, and implement audited break-glass access in the application. This is often safer, but it means the FGA decision is not the whole story.

> **Model the exception explicitly**
>
> A universal admin is a policy decision, not a modeling trick. If you add one, make it visible, auditable, and easy to revoke. Do not hide it in a wildcard.

## Choosing between patterns

| If you need… | Use… |
| --- | --- |
| Tenant-scoped roles | Organization object + `member from org` |
| Inherited access | Parent relation + tuple-to-userset |
| Team-based access | Userset subject (`team#member`) |
| One-off sharing | Direct relation tuple |
| Sensitive operations | Intersection |
| Revocation | Delete the grant; use difference only when necessary |
| Public resources | Wildcard, audited |

## Canonical reading

- [OpenFGA: Modeling building blocks](https://openfga.dev/docs/modeling/building-blocks)
- [OpenFGA: Modeling parent-child relationships](https://openfga.dev/docs/modeling/parent-child)
- [OpenFGA: Modeling roles and permissions](https://openfga.dev/docs/modeling/roles-and-permissions)
- [OpenFGA: Conditions](https://openfga.dev/docs/modeling/conditions)
