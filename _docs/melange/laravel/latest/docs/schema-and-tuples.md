---
title: "Schema & tuples"
description: "Model your domain in OpenFGA DSL and expose existing tables through the melange_tuples view."
navigation:
  group: "Modeling"
  priority: 40
  label: "Schema & tuples"
---
# Schema & tuples

Melange has two inputs:

1. **The authorization model** in `melange/schema.fga`, written in the OpenFGA DSL.
2. **The relationship data** in a `melange_tuples` view over your existing tables.

There is no tuple synchronization service. The view is live: a change to the underlying table changes the relationship immediately, and a check inside a transaction sees uncommitted rows.

## A model that matches a real domain

The install stub is deliberately small:

```fga
model
  schema 1.1

type user

type document
  relations
    define owner: [user]
    define can_read: owner
    define can_write: owner
```

A more realistic document domain adds viewers, editors, and a parent folder:

```fga
model
  schema 1.1

type user

type folder
  relations
    define owner: [user]
    define viewer: [user, user:*]

type document
  relations
    define parent: [folder]
    define owner: [user]
    define viewer: [user, user:*]
    define editor: [user]
    define can_read: owner or viewer or editor or viewer from parent
    define can_write: owner or editor
```

The important parts:

- `owner`, `viewer`, and `editor` are relations you can assign with tuples.
- `can_read` and `can_write` are permissions computed from those relations.
- `viewer from parent` is a tuple-to-userset rewrite: a viewer of the parent folder can read the document.
- `[user:*]` allows a public grant.

You do not need to model every controller method. Model the relationships that actually justify access.

## The tuples view contract

The view must return exactly five `text` columns:

| Column | Example | Meaning |
| --- | --- | --- |
| `subject_type` | `user` | Type of the entity receiving the relationship |
| `subject_id` | `alice` | Identifier within that type |
| `relation` | `owner` | Relation name from the model |
| `object_type` | `document` | Type of the resource |
| `object_id` | `123` | Identifier within that type |

A direct ownership view:

```sql
CREATE VIEW melange_tuples AS
SELECT
    'user' AS subject_type,
    owner_id::text AS subject_id,
    'owner' AS relation,
    'document' AS object_type,
    id::text AS object_id
FROM documents;
```

Keep every section typed as `text`; cast integer and UUID columns explicitly. Use `UNION ALL`, not `UNION`.

## Mapping existing tables

Suppose the application already has:

- `documents(id, owner_id, folder_id)`
- `document_viewers(document_id, user_id)`
- `folders(id, owner_id)`
- `folder_viewers(folder_id, user_id)`

The view becomes:

```sql
CREATE OR REPLACE VIEW melange_tuples AS
-- Document owners
SELECT 'user', owner_id::text, 'owner', 'document', id::text
FROM documents

UNION ALL
-- Document viewers
SELECT 'user', user_id::text, 'viewer', 'document', document_id::text
FROM document_viewers

UNION ALL
-- Documents belong to folders
SELECT 'folder', folder_id::text, 'parent', 'document', id::text
FROM documents

UNION ALL
-- Folder owners
SELECT 'user', owner_id::text, 'owner', 'folder', id::text
FROM folders

UNION ALL
-- Folder viewers
SELECT 'user', user_id::text, 'viewer', 'folder', folder_id::text
FROM folder_viewers;
```

The relation names in the view must match the model exactly.

## Roles as usersets

If the application has roles, a role grant to a document is represented as a **userset subject**:

```fga
type role
  relations
    define member: [user]

type document
  relations
    define reader: [user, role#member]
    define can_read: reader
```

The role membership row uses the normal direct form:

```sql
-- user:alice is a member of role:editor
SELECT 'user', 'alice', 'member', 'role', 'editor'
```

The grant to the document uses `subject_id` with the relation suffix:

```sql
-- role:editor#member can read document:123
SELECT 'role', 'editor#member', 'reader', 'document', '123'
```

This encodes the OpenFGA userset `role:editor#member` in the `subject_id` column. See [From roles to FGA](/guides/roles-to-fga) for the full translation model.

## Wildcards and public access

Use `*` as the subject ID:

```sql
SELECT 'user', '*', 'viewer', 'document', id::text
FROM documents
WHERE is_public;
```

The model must allow a wildcard for that relation:

```fga
define viewer: [user, user:*]
```

## Changing the schema

1. Edit `melange/schema.fga`.
2. Run `php artisan melange:validate`.
3. Run `php artisan melange:migrate` to apply the compiled functions.
4. Run `php artisan migrate` if you also changed the `melange_tuples` view or application tables.
5. Run `php artisan melange:generate` if you want updated relation constants and accessible-function names.

If you use external migrations, replace step 3 with `php artisan melange:migration --git-ref=origin/main`, review the generated migration, and run `php artisan migrate`.

> **The view and model are a pair**
>
> A relation in the model with no rows in the view is a valid model with no grants. A view row whose relation the model does not define is ignored by the generated lookups. Change both together, and keep the schema change, tuples-view migration, and any committed external migration in the same pull request.

## Performance belongs to the source tables

`melange_tuples` is a view, so you cannot index it directly. Index the underlying tables for the lookups the generated functions make:

```sql
CREATE INDEX documents_owner_idx ON documents (owner_id);
CREATE INDEX document_viewers_user_idx ON document_viewers (user_id, document_id);
CREATE INDEX folders_owner_idx ON folders (owner_id);
CREATE INDEX folder_viewers_user_idx ON folder_viewers (user_id, folder_id);
```

Melange's [tuples view guide](https://melange.sh/docs/getting-started/tuples-view/) covers expression indexes and larger schemas in depth.

## Canonical reading

- [Melange: Creating your tuples view](https://melange.sh/docs/getting-started/tuples-view/)
- [OpenFGA: Modeling getting started](https://openfga.dev/docs/modeling/getting-started)
- [OpenFGA: Configuration language](https://openfga.dev/docs/configuration-language)
