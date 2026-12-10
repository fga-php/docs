---
title: "Evaluation"
description: "Single checks, batch checks, and contextual tuples with the Melange client."
navigation:
  group: "Using the client"
  priority: 30
  label: "Evaluation"
---
# Evaluation

## Single evaluation

```php
use Fga;
use Melange;

$client = new Melange\Client($pdo);

$decision = $client->evaluate(Fga\Evaluation\request(
    Fga\Subject\of('user', 'alice'),
    Fga\Action\of('can_read'),
    Fga\Resource\of('document', '123'),
));

$decision->decision; // bool
$decision->context;  // array
```

`Decision::$context` is supplied by the driver. Melange currently returns an empty context for a check.

A denial is a normal result. A failure of the authorization system throws an exception.

## Batch evaluation

```php
use Fga;

$result = $client->evaluateAll(Fga\Evaluation\batch([
    Fga\Evaluation\of(
        Fga\Subject\of('user', 'alice'),
        Fga\Action\of('can_read'),
        Fga\Resource\of('document', '1'),
    ),
    Fga\Evaluation\of(
        Fga\Subject\of('user', 'bob'),
        Fga\Action\of('can_write'),
        Fga\Resource\of('document', '1'),
    ),
]));

foreach ($result->evaluations as $decision) {
    $decision->decision;
}
```

Melange executes batches through a generated bulk function and preserves request order.

### Semantics

```php
use Fga\Evaluation\EvaluationsSemantic;

$result = $client->evaluateAll(Fga\Evaluation\batch(
    $evaluations,
    semantic: EvaluationsSemantic::DenyOnFirstDeny,
));
```

| Semantic | Behavior |
| --- | --- |
| `ExecuteAll` | Return every decision, in request order. |
| `DenyOnFirstDeny` | Stop at the first denial; the result list is truncated there. |
| `PermitOnFirstPermit` | Stop at the first permit; the result list is truncated there. |

The short-circuit semantics are observable. A caller that expects one decision per input should use `ExecuteAll`.

An empty batch returns an empty result list.

## Contextual tuples

Contextual tuples add temporary relationships for one operation:

```php
use Fga;

$alice = Fga\Subject\of('user', 'alice');
$document = Fga\Resource\of('document', '123');

$decision = $client->evaluate(Fga\Evaluation\request(
    $alice,
    Fga\Action\of('can_read'),
    $document,
    options: Fga\Options\of(
        contextualTuples: [
            Fga\Options\contextual_tuple($alice, 'editor', $document),
        ],
    ),
));
```

Melange implements this by creating a temporary `melange_tuples` view on the same connection that unions the contextual rows over the real view. It then drops the view.

Consequences:

- The connection must be able to create temporary views.
- Nested contextual-tuple operations on the same connection are rejected.
- Contextual tuples are supported on evaluation, batch evaluation, and both search operations.
- They are rejected on explain, expand, and access filters.

> **Not a substitute for stored relationships**
>
> Contextual tuples are for request-scoped facts: a sharing link, a just-created role, a claim-derived relationship. If a fact must persist, put it in the tables behind `melange_tuples`.

## What Melange rejects

Melange is not an ABAC engine. It rejects:

- Evaluation `$context`
- Subject, action, or resource `$properties`
- `RequestOptions::$extensions`

The rejection is deliberate: silently ignoring a security-relevant input is worse than failing. The exception is `Fga\Exception\UnsupportedOperation` and the message names the feature.

```php
// Throws UnsupportedOperation.
$client->evaluate(Fga\Evaluation\request(
    $alice,
    $read,
    $document,
    context: ['ip' => '203.0.113.10'],
));
```

If you need attribute-based decisions, use a backend that supports them or evaluate the attribute in application code before calling FGA.

## Choosing an error strategy

```php
use Fga\Exception\FgaException;

try {
    $allowed = $client->evaluate($request)->decision;
} catch (FgaException $exception) {
    // The authorization system failed. Choose fail-closed unless the
    // application has a documented reason to do otherwise.
    report($exception);
    $allowed = false;
}
```

Do not use a broad `catch (Throwable)` around FGA calls without logging; configuration and SQL failures are operationally important.
