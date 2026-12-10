---
title: "From roles and permissions to FGA"
description: "A practical translation of RBAC concepts into relationships, relations, and tuples."
navigation:
  group: "FGA Concepts"
  priority: 60
  label: "From roles to FGA"
---
# From roles and permissions to FGA

If you already understand roles and permissions, you are not starting from zero. Most FGA models are a more precise version of the same ideas.

The difference is scope. RBAC usually asks “does this user have this role?” FGA asks “is this user related to this resource in a way that grants this permission?”

## The translation table

| RBAC concept | FGA concept | Example |
| --- | --- | --- |
| User | Subject | `user:alice` |
| Role | Relation, group object, or userset | `role:editor`, `team:eng#member` |
| Permission | Relation on an object type | `document#can_read` |
| Resource type | Object type | `document` |
| Resource instance | Object | `document:123` |
| User-role assignment | Tuple | `role:editor#member@user:alice` |
| Role-permission grant | Model rewrite or scoped tuple | `define can_read: editor` |
| “All documents” | Wildcard or parent relation | `user:*` or `viewer from org` |
| “Owner can edit” | Relation rewrite | `define can_write: owner` |
| “Editors can read” | Relation rewrite | `define can_read: editor or owner` |
| Role hierarchy | Relation hierarchy | `define can_read: viewer or editor or owner` |
| Scoped role | Tuple scoped to an object | `org:acme#admin@user:alice` |
| Conditional role | Condition or contextual tuple | time/IP/department condition |
| Deny rule | Difference | `define can_read: viewer but not blocked` |

The important move is the third column: stop thinking of a role as a global label and start thinking of a relationship with a scope.

## Three common migrations

### 1. Direct role grants on a resource

A simple RBAC system has `document_roles(document_id, user_id, role)`.

Model:

```fga
type user

type document
  relations
    define owner: [user]
    define editor: [user]
    define viewer: [user]
    define can_read: owner or editor or viewer
    define can_write: owner or editor
```

Tuples from `document_roles`:

```sql
SELECT 'user', user_id::text, role, 'document', document_id::text
FROM document_roles;
```

Here the role name (`owner`, `editor`, `viewer`) is the relation on the document. This is the smallest useful migration.

### 2. Roles as groups of users

If roles are global, model the role as an object and grant it to resources through a userset.

```fga
type user

type role
  relations
    define member: [user]

type document
  relations
    define reader: [user, role#member]
    define writer: [user, role#member]
    define can_read: reader
    define can_write: writer
```

The membership tuple:

```text
role:editor#member@user:alice
```

The grant to a document:

```text
document:123#reader@role:editor#member
```

In a Melange tuples view, the userset is encoded in `subject_id`:

```sql
-- user:alice is a member of role:editor
SELECT 'user', 'alice', 'member', 'role', 'editor'

UNION ALL
-- every member of role:editor can read document:123
SELECT 'role', 'editor#member', 'reader', 'document', '123'
```

This lets one role assignment grant access to many documents without duplicating membership rows.

### 3. Scoped roles

A user can be an admin of organization A but only a member of organization B.

Model:

```fga
type user

type organization
  relations
    define owner: [user]
    define admin: [user]
    define member: [user]
    define can_manage: owner or admin

type repository
  relations
    define org: [organization]
    define can_read: member from org
    define can_write: admin from org
```

Tuples:

```text
organization:acme#admin@user:alice
organization:beta#member@user:alice
repository:42#org@organization:acme
```

Alice can manage repositories in Acme and only read repositories in Beta. No global “admin” role is needed.

## Mapping an existing Laravel schema

Suppose the application has:

```text
roles(id, slug)
permissions(id, name)
role_user(user_id, role_id)
permission_role(permission_id, role_id)
document_role(document_id, role_id)
```

A starting tuples view:

```sql
CREATE OR REPLACE VIEW melange_tuples AS
-- Role membership
SELECT 'user', ru.user_id::text, 'member', 'role', r.slug
FROM role_user ru
JOIN roles r ON r.id = ru.role_id

UNION ALL
-- Role grants on documents
SELECT 'role', r.slug || '#member', p.name, 'document', dr.document_id::text
FROM document_role dr
JOIN roles r ON r.id = dr.role_id
JOIN permission_role pr ON pr.role_id = r.id
JOIN permissions p ON p.id = pr.permission_id

UNION ALL
-- Document ownership
SELECT 'user', d.owner_id::text, 'owner', 'document', d.id::text
FROM documents d;
```

This is a starting point, not a universal translation. Review the model against the questions the application actually asks. A permissions table may encode relationships that are better modeled as separate object types.

## The migration plan

1. **Inventory the questions.** List every `can`/`authorize`/policy check in the application and the data it depends on.

2. **Choose object types.** Usually one per resource that has permissions, plus `user`, `group`, `role`, `organization`, or `folder` as needed.

3. **Define relations and permissions.** Relations are assigned by tuples; permissions are computed. Do not name every controller method.

4. **Build the tuples view.** Map existing tables. Keep the view readable and test it with `SELECT * FROM melange_tuples LIMIT 20`.

5. **Apply the model.** Validate it, run the built-in migration (or generate SQL for review), and apply it in staging.

6. **Shadow mode.** Call FGA alongside the existing authorization code and log disagreements. Do not enforce yet.

7. **Cut over one permission at a time.** Start with reads, then writes, then administration.

8. **Remove the old path.** Keep the tuples view as the source of truth, and add tests for the critical paths.

## Anti-patterns

### Role explosion

If every new resource needs a new role (`editor_document_123`), the model is fighting you. Use a relation on the resource or a scoped tuple.

### Global admins

A global `admin` role is easy to add and hard to remove. Prefer `organization:acme#admin@user:alice` over `user:alice#admin@global`.

### Encoding UI labels

`can_see_the_blue_button` is a UI concern, not an authorization relation. Model the underlying permission and derive UI state in the application.

### Treating groups as roles

A group is a set of subjects. A role is a set of permissions. They can be modeled with the same userset mechanics, but conflating them makes the model hard to reason about.

### Unmanaged tuples

If tuples are only written by a background job with no tests, the authorization layer becomes a second, undocumented database. Treat the view and its source tables as production code.

### Wildcards everywhere

`user:*` is appropriate for public resources. It is not a substitute for a missing relationship. Audit wildcard grants.

## When to keep RBAC

If you have a single application, a handful of global roles, and no per-resource sharing, RBAC is simpler and cheaper. FGA is a tool for relationship-heavy authorization, not a maturity badge.

## Canonical reading

- [OpenFGA: Authorization concepts](https://openfga.dev/docs/authorization-concepts)
- [OpenFGA: Modeling getting started](https://openfga.dev/docs/modeling/getting-started)
- [OpenFGA: Building blocks](https://openfga.dev/docs/modeling/building-blocks)
- [Melange: Tuples view](https://melange.sh/docs/getting-started/tuples-view/)
