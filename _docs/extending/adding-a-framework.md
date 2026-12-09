---
title: "Add a framework integration"
description: "Build Symfony, Tempest, or another framework layer while keeping the core contracts backend-neutral."
navigation:
  priority: 81
  label: "Add a framework integration"
---

# Add a framework integration

This is the package-author companion to [Build an integration](/docs/integrations/building-an-integration.html). That page describes the architecture; this one focuses on contribution and review.

## Scope

A framework integration has two levels:

1. A **base package** (`fga-php/symfony`, `fga-php/tempest`) that depends only on `fga-php/fga`.
2. **Driver packages** (`fga-php/symfony-melange`, `fga-php/tempest-melange`) that depend on the base and a client.

If you only need one framework + one backend, you can start with a single package, but expect to split it when a second backend arrives. The Laravel packages split early for a reason: the base layer stays useful without Melange.

## The reference implementation

```text
fga-php/fga
├── fga-php/laravel
│   └── fga-php/melange-laravel
└── fga-php/melange
    └── fga-php/melange-laravel
```

Study:

- `FgaManager` for named driver resolution and capability checks
- `FgaServiceProvider` for container bindings and gates
- `EntityResolver` for model/string/core object conversion
- `HasFgaIdentity` for model identity and query scopes
- `FgaPolicy` for an explicit policy boundary
- `FakeEvaluator` integration for tests

The framework idioms will differ. The boundaries should not.

## Framework equivalents

| Laravel | Symfony | Tempest |
| --- | --- | --- |
| Service provider | Bundle + service definitions | Container initializer |
| Facade | Injected service / autowiring | Injected service |
| Eloquent trait | Entity/interface mapping | Model trait or mapper |
| Policy / gate | Voter | Authorization policy/guard |
| Artisan command | Console command | Console command |
| `Fga::fake()` | Test container override | Test container override |

Do not copy Laravel's facade into Symfony. Copy the contract boundary and use the framework's native ergonomics.

## Minimum public surface

- Resolve the default evaluator from configuration.
- Resolve a named evaluator.
- Register a driver factory.
- Convert the framework's user/model into `Fga\Subject` and `Fga\Resource`.
- Provide a policy/voter bridge.
- Register commands.
- Provide a fake path.
- Document optional capabilities.

## Review checklist

- [ ] The base package does not depend on a backend.
- [ ] The driver package does not fork core contracts.
- [ ] Denials are decisions; failures are exceptions.
- [ ] Unsupported capabilities throw `UnsupportedOperation`.
- [ ] Batch semantics are preserved.
- [ ] Pagination uses `PageInfo` and the empty-string convention.
- [ ] The fake works without the backend.
- [ ] Commands are registered only in console contexts.
- [ ] Configuration is publishable and documented.
- [ ] There is a real integration test for each supported capability.
- [ ] The docs matrix and cards are updated.

## Documentation deliverables

- A card in [Framework integrations](/docs/integrations/index.html).
- A status row in [Compatibility](/docs/start/compatibility.html).
- A getting-started page.
- A configuration reference.
- A capabilities and limits page.
- A production/troubleshooting page.

Use [Laravel + Melange](/docs/integrations/laravel-melange/index.html) as the depth reference, not as the literal structure.

## Naming

Follow the existing convention:

```text
fga-php/symfony
fga-php/symfony-melange
fga-php/tempest
fga-php/tempest-melange
fga-php/symfony-openfga
```

Framework first, engine second. The package name should make the combination obvious.

> **No official roadmap dates**
>
> A wanted integration has no release date. If you start one, open a discussion in the organization and document the status honestly. A half-built package with installation instructions is worse than a clear “wanted” card.

## Related

- [Build an integration](/docs/integrations/building-an-integration.html)
- [Add a client](/docs/extending/adding-a-client.html)
- [Compatibility](/docs/start/compatibility.html)
