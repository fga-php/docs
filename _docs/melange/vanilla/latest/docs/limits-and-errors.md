---
title: "Limits & errors"
description: "What the Melange client does not support and how backend failures are mapped to PHP exceptions."
navigation:
  group: "Using the client"
  priority: 50
  label: "Limits & errors"
---
# Limits & errors

## Unsupported features

| Feature | Status | Behavior |
| --- | --- | --- |
| ABAC evaluation context | Unsupported | Throws `UnsupportedOperation` |
| Subject/action/resource properties | Unsupported | Throws `UnsupportedOperation` |
| Request extensions | Unsupported | Throws `UnsupportedOperation` |
| Action search | Unsupported | `Melange\Client` does not implement `ActionSearcher` |
| Contextual tuples on explain | Unsupported | Throws `UnsupportedOperation` |
| Contextual tuples on expand | Unsupported | Throws `UnsupportedOperation` |
| Contextual tuples on access filters | Unsupported | Throws `UnsupportedOperation` |
| Nested contextual tuples | Unsupported | Throws `UnsupportedOperation` |

The client rejects these features rather than ignoring them. A security input that is silently dropped is worse than a failed request.

## Exceptions

All package exceptions implement `Fga\Exception\FgaException`.

| Exception | Typical cause |
| --- | --- |
| `Fga\Exception\UnsupportedOperation` | The backend does not support the request feature or capability. |
| `Fga\Exception\MissingTuplesView` | `melange_tuples` was not found on the search path. |
| `Fga\Exception\MissingFunction` | A generated SQL function is missing (SQLSTATE `42883`). |
| `Fga\Exception\ResolutionTooComplex` | The model exceeded the generated resolver's limits (SQLSTATE `M2002`). |
| `Fga\Exception\RelationNotExposed` | The relation is not exposed by the generated API (SQLSTATE `M2003`). |
| `Fga\Exception\InvalidContextualTuple` | A contextual tuple is malformed. |
| `Fga\Exception\QueryFailed` | A SQL call failed for another reason. |

## SQLSTATE mapping

| SQLSTATE | Exception |
| --- | --- |
| `M2002` | `ResolutionTooComplex` |
| `M2003` | `RelationNotExposed` |
| `42883` | `MissingFunction` |

Other query failures are wrapped in `QueryFailed` with the original SQLSTATE and message available for logging.

## Configuration failures are different

A missing tuples view or missing function is usually a deployment or configuration problem, not a denial. Do not catch it and return `false` silently. Fail closed, report the exception, and fix the deployment.

```php
use Fga\Exception\FgaException;

try {
    $decision = $client->evaluate($request);
} catch (FgaException $exception) {
    report($exception);
    throw new AuthorizationUnavailable(previous: $exception);
}
```

## Debugging checklist

1. Can the same PDO connection run `SELECT * FROM melange_tuples LIMIT 1`?
2. Does `SELECT check_permission('user', 'alice', 'can_read', 'document', '123')` exist?
3. Is the generated schema on the connection's `search_path`?
4. Did the latest Melange migration run?
5. Does the relation exist in the model and generated API?
6. Are contextual tuples being used on an operation that rejects them?
7. Is the request passing ABAC context, properties, or extensions?

## Limits are backend limits

The core contracts are intentionally broad; each driver declares what it can honor. A future OpenFGA client may support conditions and consistency options. A future AuthZEN adapter may support only the standard search endpoints. Melange's limits are not the limits of FGA PHP.

See [Compatibility](/guides/compatibility) for the cross-client capability matrix.

## Canonical reading

- [Melange: SQL API reference](https://melange.sh/docs/reference/sql-api/)
- [Melange: contextual tuples](https://melange.sh/docs/guides/contextual-tuples/)
- [OpenFGA: Error codes](https://openfga.dev/docs/api/service#section/Errors)
