---
title: "fga-php/fga"
description: "The core contracts and value objects shared by every FGA client and framework."
navigation:
  group: "Packages"
  priority: 20
  label: "fga-php/fga"
---
# fga-php/fga

`fga-php/fga` is the vocabulary package. It has no framework or backend dependencies beyond PHP and a small PSL type package.

**For application developers:** use the value objects and factories when you need to build requests without a framework.

**For package developers:** implement `Fga\Evaluator` and any optional capability your backend supports.

## Install

```bash
composer require fga-php/fga
```

## The required contract

```php
interface Evaluator
{
    public function evaluate(EvaluationRequest $request): Decision;

    public function evaluateAll(EvaluationsRequest $request): EvaluationsResult;
}
```

`evaluate()` returns a `Decision` with a boolean and optional context. A denial is a normal result; exceptions describe failures of the authorization system.

`evaluateAll()` returns `EvaluationsResult`, a list of decisions in request order. Short-circuit semantics can truncate the list.

## Optional capabilities

| Interface | Method | Purpose |
| --- | --- | --- |
| `SubjectSearcher` | `searchSubjects()` | Find subjects with access |
| `ResourceSearcher` | `searchResources()` | Find resources a subject can access |
| `ActionSearcher` | `searchActions()` | Find actions a subject can perform |
| `Explainer` | `explain()` | Return a trace for a decision |
| `Expander` | `expand()` | Return a userset tree |
| `AccessFilter` | `accessSet()` | Return a SQL subquery of accessible IDs |

A driver implements only what it can honor. Callers check `instanceof` or let the framework adapter throw `UnsupportedOperation`.

## Value objects and factories

```php
use Fga;

$alice = Fga\Subject\of('user', 'alice');
$document = Fga\Resource\of('document', '123');
$read = Fga\Action\of('can_read');

$request = Fga\Evaluation\request($alice, $read, $document);
```

### Subjects

```php
Fga\Subject\of('user', 'alice');
Fga\Subject\parse('user:alice');
Fga\Subject\userset('team', 'eng', 'member'); // team:eng#member
Fga\Subject\wildcard('user');                  // user:*
Fga\Subject\type('user');                      // subject search filter

Fga\Subject\is_wildcard($alice);
Fga\Subject\is_userset($alice);
Fga\Subject\userset_relation($alice);
```

### Resources and actions

```php
Fga\Resource\of('document', '123');
Fga\Resource\parse('document:123');
Fga\Resource\type('document');

Fga\Action\of('can_read');
```

The factories validate non-empty types, IDs, and relation names. Userset identifiers are validated as `type:id#relation`.

## Evaluation objects

```php
$evaluation = Fga\Evaluation\of($alice, $read, $document);
$request = Fga\Evaluation\request($alice, $read, $document);
$batch = Fga\Evaluation\batch([$evaluation], semantic: Fga\Evaluation\EvaluationsSemantic::ExecuteAll);
```

`Evaluation` carries the subject, action, resource, and optional context. `EvaluationRequest` adds `RequestOptions`.

## Options

```php
$options = Fga\Options\of(
    contextualTuples: [
        Fga\Options\contextual_tuple($alice, 'editor', $document),
    ],
    extensions: [
        'openfga' => new OpenFga\Options(store: '...', model: '...'),
    ],
);

$request = Fga\Evaluation\request($alice, $read, $document, options: $options);
```

`RequestOptions::$extensions` is a string-keyed map of `Fga\Options\RequestExtension` objects. A driver reads and validates its own key. Vendor-specific settings do not belong in the common contract.

## Pagination

```php
$page = Fga\Page\request(limit: 50);
$next = $result->page?->nextCursor;

$result->page !== null && Fga\Page\has_more($result->page); // false for ''
```

An empty `nextCursor` means the end of the result set. `null` means the backend did not return page metadata.

## Explain and expand

```php
if ($evaluator instanceof Fga\Explainer) {
    $trace = $evaluator->explain($request, maxNodes: 100);
}

if ($evaluator instanceof Fga\Expander) {
    $tree = $evaluator->expand(Fga\Expand\request($document, $read));
    $users = Fga\UsersetTree\flatten_users($tree);
}
```

`flatten_users()` is a convenience over literal subjects; it is not an authorization decision. See [Search & debugging](/melange/vanilla/latest/docs/search-and-debug).

## The fake

```php
$fake = Fga\Testing\fake()
    ->allow($alice, $read, $document);

$fake->evaluate(Fga\Evaluation\request($alice, $read, $document))->decision; // true
$fake->assertEvaluated($alice, $read, $document);
```

`FakeEvaluator` implements every capability and records evaluations. It defaults to deny.

## Exceptions

All exceptions implement `Fga\Exception\FgaException`:

- `UnsupportedOperation`
- `MissingTuplesView`
- `MissingFunction`
- `QueryFailed`
- `ResolutionTooComplex`
- `RelationNotExposed`
- `InvalidContextualTuple`

## Package-author notes

- Keep the package free of framework and backend dependencies.
- Add new optional capabilities as separate interfaces; do not widen `Evaluator`.
- Validate request data at the factory boundary.
- Document which capabilities are optional and how unsupported requests fail.
- Add contract tests for every driver.

> **Pre-1.0**
>
> The core API changed substantially in 0.3.0: `Checker` became `Evaluator`, `ObjectRef` split into `Subject` and `Resource`, and the optional capability contracts were added. Pin the version and read the changelog.
