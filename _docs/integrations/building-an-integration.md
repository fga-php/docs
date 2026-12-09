---
title: "Build a framework integration"
description: "The architecture, naming, and checklist for adding Symfony, Tempest, or another framework."
navigation:
  priority: 22
  label: "Build an integration"
---

# Build a framework integration

This page is for package authors. It describes the reference architecture already used by Laravel, not a finished package for another framework.

## Two packages, not one

Keep the framework layer and the backend driver separate:

| Package | Depends on | Knows about |
| --- | --- | --- |
| `fga-php/{framework}` | `fga-php/fga` | The framework |
| `fga-php/{framework}-{engine}` | `fga-php/{framework}`, `fga-php/{engine}` | The framework and one backend |

Examples:

```text
fga-php/symfony
fga-php/symfony-melange
fga-php/tempest
fga-php/tempest-melange
```

The base package must not depend on Melange, OpenFGA, or any other backend. The driver package must not fork the core contracts.

## What the base package should provide

1. **A manager or service** that resolves named drivers from configuration.
2. **A registration hook** equivalent to `Fga::extend()`.
3. **A public entry point** equivalent to the facade or an injectable service.
4. **Entity identity** for the framework's model/entity system.
5. **An authorization bridge** — policies, voters, guards, or middleware.
6. **Commands** for check, explain, and search.
7. **A testing fake integration** that does not require a backend.
8. **A configuration file** with sensible defaults and no backend credentials.

## What the driver package should provide

1. A factory that constructs the client and returns `Fga\Evaluator`.
2. Configuration merge for the backend.
3. Backend-specific commands and stubs.
4. A capability declaration that matches what the client actually implements.
5. Documentation for the backend's limits, not only its happy path.

## Implementation order

1. Read the [four core contracts](/docs/packages/fga.html) and decide which optional capabilities the backend can honor.

2. Implement the client package first. It should be usable without the framework. Test it against a real backend.

3. Build the framework base package against `Fga\Evaluator` and the fake. Do not let backend details leak into the public API.

4. Build the driver package. Register the client factory and add backend configuration.

5. Port the command surface. At minimum: check, explain, search resources, search subjects.

6. Add a test fake path. Application tests should not need the backend.

7. Write the docs: getting started, configuration, capability table, production notes.

8. Add the package to the [compatibility matrix](/docs/start/compatibility.html) and the [roadmap](/docs/extending/roadmap.html).

## Design rules that matter

- **Denied is not exceptional.** Return a false decision. Throw only when the authorization system fails.
- **Unsupported features must throw.** Do not silently ignore contextual tuples, ABAC context, extensions, or an unsupported search. Throw `Fga\Exception\UnsupportedOperation` with the operation name.
- **Use the core value objects.** Do not invent a parallel subject/action/resource vocabulary.
- **Keep contextual tuples request-scoped.** A backend may implement them with a transaction, a temporary object, or a request parameter.
- **Respect batch semantics.** `ExecuteAll`, `DenyOnFirstDeny`, and `PermitOnFirstPermit` have observable truncation behavior.
- **Do not hide pagination.** Return `PageInfo` and preserve the empty-string end-of-results convention.
- **Make framework code portable.** Policies should call the framework adapter, not a backend client.

## Testing

At minimum:

- Contract tests that run the same evaluator suite against the fake and the real client.
- Capability tests that assert unsupported operations throw.
- Framework tests that boot the framework, register the driver, and resolve the facade/service.
- One real backend integration test per capability.
- A documentation test: run the getting-started commands exactly as written.

## Documentation checklist

- A card in [Framework integrations](/docs/integrations/index.html).
- A status row in [Compatibility](/docs/start/compatibility.html).
- A getting-started page with a working quickstart.
- A configuration reference.
- A production and troubleshooting page.
- A note on which capabilities are unsupported.

> **Use Laravel as the reference, not as a template to copy blindly**
>
> Laravel's manager, facade, Eloquent trait, policies, gates, and Artisan commands are one idiomatic answer. Symfony will want a bundle, service definitions, voters, and console commands. Tempest will want its own container and command conventions. Keep the boundaries, change the idioms.

## Related

- [Add an FGA client](/docs/extending/adding-a-client.html)
- [Package map](/docs/packages/index.html)
- [Laravel base package](/docs/packages/laravel.html)
