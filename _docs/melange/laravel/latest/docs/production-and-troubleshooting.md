---
title: "Production & troubleshooting"
description: "Deploy, operate, and debug a Laravel + Melange authorization layer."
navigation:
  group: "Operations"
  priority: 100
  label: "Production & troubleshooting"
---
# Production & troubleshooting

## Production checklist

- [ ] Pin `fga-php/*` versions in `composer.json`.
- [ ] Run `php artisan melange:validate` in CI.
- [ ] Run `php artisan migrate --force` during release.
- [ ] Run `php artisan melange:migrate --force` after the Laravel migrations, or commit and apply an external Melange migration instead.
- [ ] Review `php artisan melange:migrate --dry-run` in staging before a production schema change.
- [ ] Keep the Melange CLI out of web runtime; it is a deploy-time dependency for built-in migrations.
- [ ] Set `FGA_DB_CONNECTION` to the intended PostgreSQL connection.
- [ ] Run the Laravel migrations and the Melange migration against the same connection.
- [ ] Set `FGA_DATABASE_SCHEMA` and the connection `search_path` together when using a custom schema.
- [ ] Index the source tables behind `melange_tuples`.
- [ ] Cache configuration after deploy.
- [ ] Run an `fga:check` smoke test.
- [ ] Monitor authorization exceptions separately from denials.

## Transactions and consistency

`Melange\Client` uses the PDO handle from the Laravel connection. If the application is inside a transaction, checks see uncommitted rows on that connection. That is a feature: a newly created document can be authorized before commit.

The reverse is also true. A check on a different connection cannot see uncommitted data. Keep the FGA connection aligned with the connection that writes the domain rows when transactional consistency matters.

## Concurrency and Octane

The Laravel manager caches the resolved driver per application instance, and the driver holds a PDO handle. Under long-running workers, do not hold a stale connection across worker resets. Laravel's database manager and Octane integration handle normal connection lifecycle; if you customize connection handling, test authorization after a worker restart.

Contextual tuples are request-scoped: the client creates a temporary view, runs the operation, and drops it. Nested contextual-tuple calls on the same connection are rejected.

## Performance

- Filter with `accessibleBy()` or `accessSet()` instead of loading a table and checking row by row.
- Use `melange:generate` and the inlined `accessible_*` functions for common type/relation pairs.
- Index foreign keys used in the tuples view.
- Keep the tuples view simple; avoid expensive expressions that run on every check.
- Measure explain traces before optimizing a permission.

`melange_tuples` is a view. Index the underlying tables, not the view.

## Security

- Treat the database role used by the application as the authorization boundary.
- Do not expose `melange_tuples` directly to end users.
- Review the SQL that will run, using `melange:migrate --dry-run` or the committed external migration; a schema change can widen access.
- Fail closed when the authorization system throws an exception.
- Do not log full tuples or trace payloads if they contain sensitive identifiers.
- Keep the Melange CLI credentials and database access out of build artifacts.

## Troubleshooting

### `ConfigurationException: The FGA driver [melange] is not configured`

The `melange` driver is not registered or the config cache is stale.

```bash
php artisan config:clear
php artisan config:cache
```

Confirm `fga-php/melange-laravel` is installed and its service provider is discovered.

### `MissingTuplesView`

The client cannot find `melange_tuples` on the connection's search path.

- Confirm the tuples-view migration ran.
- Confirm the view is in the schema named by `FGA_DATABASE_SCHEMA`.
- Confirm the connection's `search_path` includes that schema.
- Check with `SELECT * FROM melange_tuples LIMIT 1;` on the same connection.

### `MissingFunction` or SQLSTATE `42883`

The generated Melange functions are missing.

- Run `php artisan melange:migrate` (built-in) or `php artisan melange:migration` plus `php artisan migrate` (external).
- Confirm the migration ran on the same database and schema the client uses.
- Check that the schema is on the search path.

### `ResolutionTooComplex` or SQLSTATE `M2002`

The model produced a resolution path Melange considers too complex. Simplify the relation, reduce deep recursion, or check the Melange documentation for the current limits. The trace or generated SQL is the place to start.

### `RelationNotExposed` or SQLSTATE `M2003`

The application calls a relation that the generated API does not expose. Confirm the relation exists in the model and that the model was regenerated after the change.

### `UnsupportedOperation`

The driver does not support the requested feature. Common causes:

- Passing ABAC `$context` to Melange
- Setting subject/action/resource properties
- Passing request extensions
- Using contextual tuples on explain, expand, or access filters
- Calling action search

The exception message names the operation. See [Limits & errors](/melange/vanilla/latest/docs/limits-and-errors).

### Checks return false unexpectedly

1. Query `melange_tuples` for the expected rows.
2. Confirm the relation names match the model.
3. Confirm the subject and object IDs are strings in the view.
4. Run `php artisan fga:explain ... --json` and inspect the trace.
5. Check that the check runs on the connection that holds the data.

### Checks return true unexpectedly

1. Look for broad grants, wildcards, or parent relations.
2. Inspect the tuples view for a join that produces more rows than intended.
3. Run `fga:explain` and inspect the evidence.
4. Review the applied SQL with `melange:migrate --dry-run`, or review the committed external migration, for an accidental relation change.

### Stale behavior after deploy

```bash
php artisan config:clear
php artisan cache:clear
php artisan queue:restart
```

Then rerun the smoke check. Long-running workers may still hold an old application instance.

## Rollback strategy

- Deploy application code and schema changes together.
- **Built-in migrations:** there is no Laravel `down()` migration. Check out the previous `melange/schema.fga`, run `php artisan melange:migrate`, and deploy the matching application code.
- **External migrations:** keep the previous generated migration available and test `migrate:rollback` on staging before relying on it.
- If a rollback removes a relation still referenced by code, roll back the application first or deploy a compatibility release.

## Canonical reading

- [Melange: Scaling guide](https://melange.sh/docs/guides/scaling/)
- [Melange: Error reference](https://melange.sh/docs/reference/errors/)
- [Melange: performance](https://melange.sh/docs/reference/performance/)
- [OpenFGA: production best practices](https://openfga.dev/docs/best-practices)
