---
title: "Add an FGA client"
description: "Build and publish a PHP client for OpenFGA, AuthZEN, SpiceDB, or another authorization backend."
navigation:
  priority: 80
  label: "Add a client"
---

# Add an FGA client

This guide is for package authors. It describes the shape of a new client package; it is not a generator.

## Naming

| Package | Purpose |
| --- | --- |
| `fga-php/{engine}` | The client for the backend |
| `fga-php/{engine}-laravel` | Optional driver package for Laravel |

Examples: `fga-php/openfga`, `fga-php/authzen`, `fga-php/spicedb`, then `fga-php/openfga-laravel`.

An AuthZEN adapter may be named after the protocol if it targets the standard rather than one PDP. Document which PDPs it has been tested against.

## Start with the contract

A client must implement `Fga\Evaluator`:

```php
use Fga\Evaluation\Decision;
use Fga\Evaluation\EvaluationRequest;
use Fga\Evaluation\EvaluationsRequest;
use Fga\Evaluation\EvaluationsResult;

final readonly class Client implements Fga\Evaluator
{
    public function evaluate(EvaluationRequest $request): Decision
    {
        // Translate the request to the backend.
        // Return a Decision. Denials are not exceptions.
    }

    public function evaluateAll(EvaluationsRequest $request): EvaluationsResult
    {
        // Preserve request order.
        // Honor ExecuteAll, DenyOnFirstDeny, and PermitOnFirstPermit.
    }
}
```

Then add only the optional capabilities the backend can honor. Do not implement an interface and throw for every method to “reserve” it; callers use `instanceof`.

## Map the backend

| Core | Backend question |
| --- | --- |
| `Subject` | User, principal, or userset |
| `Action` | Relation, permission, or action name |
| `Resource` | Object |
| `Evaluation::$context` | ABAC attributes, if supported |
| `RequestOptions::$contextualTuples` | Ephemeral relationships, if supported |
| `RequestOptions::$extensions` | Vendor-specific store/model/consistency options |
| `EvaluationsSemantic` | Batch semantics |
| `PageRequest` / `PageInfo` | Opaque cursor pagination |
| `Trace` | Explain / expansion trace |
| `UsersetTree` | Expand output |
| `AccessSet` | SQL pushdown, if the backend can produce it |

Vendor-specific options belong in a class implementing `Fga\Options\RequestExtension`, keyed by the driver name:

```php
$options = Fga\Options\of(extensions: [
    'openfga' => new OpenFga\Options(
        store: 'store-id',
        model: 'model-id',
        consistency: OpenFga\Consistency::HigherConsistency,
    ),
]);
```

The common contract must not grow a field for every vendor.

## Error policy

- A denied permission is a `Decision(false)`, not an exception.
- A backend failure is an exception implementing `Fga\Exception\FgaException`.
- An unsupported feature is `Fga\Exception\UnsupportedOperation::create($operation, $reason)`.
- Do not silently ignore contextual tuples, context, or extensions. A dropped security input is a vulnerability.

Use specific exception types when they help callers act differently. Otherwise wrap in `QueryFailed` or a client-specific exception that implements `FgaException`.

## Testing

1. **Contract tests.** The same suite should run against the fake and the real client.

2. **Capability tests.** Assert that unsupported operations throw with a useful message.

3. **Semantic tests.** Batch truncation, empty batches, and request order.

4. **Pagination tests.** Empty string means end; `null` means no page object.

5. **Contextual tuple tests.** Applied within the request and absent afterward.

6. **Error tests.** Simulate backend errors and assert the mapped exception.

7. **Integration tests.** Run against a real backend in CI. Do not fake the only test of the wire protocol.

## Package skeleton

```text
fga-php/openfga/
├── src/
│   ├── Client.php
│   ├── Options.php
│   ├── Consistency.php
│   └── bootstrap.php
├── tests/
├── composer.json
├── README.md
└── CHANGELOG.md
```

`composer.json` should require `fga-php/fga`, PHP 8.5/8.6, and the transport you need. Follow the sibling packages for formatting, static analysis, and test scripts.

## Documentation checklist

- A card in [FGA clients](/docs/clients/index.html).
- A status row in [Compatibility](/docs/start/compatibility.html).
- A getting-started page with a working install and check.
- A configuration reference.
- A capability table with unsupported features called out.
- A production and troubleshooting page.
- A note on the backend version the client was tested against.

## Laravel driver package

If the backend has a Laravel driver, create `fga-php/{engine}-laravel`:

- Require `fga-php/laravel` and `fga-php/{engine}`.
- Register a driver with `Fga::extend()`.
- Add backend configuration and commands.
- Reuse the base facade, trait, policies, gates, and fake.

See [Build an integration](/docs/integrations/building-an-integration.html).

> **Start read-only**
>
> Most clients can deliver value with just evaluation and search. Add write APIs (tuple management, model deployment) only when the package can own the consistency and migration story. A read-only client is easier to trust and document.

## Related

- [Compatibility](/docs/start/compatibility.html)
- [fga-php/fga](/docs/packages/fga.html)
- [Roadmap](/docs/extending/roadmap.html)
