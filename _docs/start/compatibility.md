---
title: "Compatibility"
description: "Available packages, supported runtime versions, and capability coverage for each FGA client."
navigation:
  priority: 13
  label: "Compatibility"
---

# Compatibility

This page records what exists today and what each package supports. It is intentionally explicit about gaps.

**Last verified:** December 2026. Versions and capabilities can change; the package changelogs are authoritative.

## Package versions

| Package | Version | Runtime requirements |
| --- | --- | --- |
| `fga-php/fga` | 0.3.1 | PHP 8.5 or 8.6 |
| `fga-php/laravel` | 0.2.1 | PHP 8.5 or 8.6, Laravel 12 or 13 |
| `fga-php/melange` | 0.4.0 | PHP 8.5 or 8.6, `pdo_pgsql`, PostgreSQL 14+ |
| `fga-php/melange-laravel` | 0.6.0 | PHP 8.5 or 8.6, Laravel 12 or 13, PostgreSQL 14+, Melange CLI 0.11.0 |

All packages are pre-1.0. A minor release may contain a breaking change. Pin constraints and read the changelog before upgrading.

## Framework integrations

| Framework | Melange | OpenFGA | AuthZEN | SpiceDB |
| --- | --- | --- | --- | --- |
| Laravel | Available | Wanted | Wanted | Wanted |
| Symfony | Base only | Wanted | Wanted | Wanted |
| Tempest | Base only | Wanted | Wanted | Wanted |

**Available** means there is a package with a documented integration path. **Base only** means the core packages work, but no framework-specific adapter exists. **Wanted** means there is no package; the concept page and contribution guide explain the target.

## Melange client capabilities

| Capability | Status | Notes |
| --- | --- | --- |
| Single evaluation | Yes | `evaluate()` |
| Batch evaluation | Yes | `execute_all`, deny-first, permit-first |
| Resource search | Yes | Cursor pagination |
| Subject search | Yes | Cursor pagination |
| Action search | No | Melange does not expose the generated API |
| Explain | Yes | Optional `maxNodes` |
| Expand | Yes | Optional subject type and leaf limit |
| SQL access filter | Yes | `AccessFilter` and `accessSet()` |
| Contextual tuples | Partial | Evaluation, batch, and search only |
| ABAC context | No | Rejected with `UnsupportedOperation` |
| Entity/action properties | No | Rejected with `UnsupportedOperation` |
| Request extensions | No | Rejected with `UnsupportedOperation` |

The core `Fga\Testing\FakeEvaluator` implements every capability, including action search and access sets, so application tests can exercise contracts the real backend does not support.

## Capability contracts

| Contract | Purpose |
| --- | --- |
| `Fga\Evaluator` | Required: single and batch decisions |
| `Fga\SubjectSearcher` | Find subjects that have access |
| `Fga\ResourceSearcher` | Find resources a subject can access |
| `Fga\ActionSearcher` | Find actions a subject can perform |
| `Fga\Explainer` | Explain why a decision was made |
| `Fga\Expander` | Expand a relation into a userset tree |
| `Fga\AccessFilter` | Express accessible object IDs as SQL |

> **Optional means optional**
>
> A driver only implements the capabilities its backend can honor. Callers should check `instanceof` before using an optional capability. The Laravel manager does this for you and throws `Fga\Exception\UnsupportedOperation` with a useful message.

## PHP and database support

- PHP **8.5** and **8.6** are supported by all packages.
- Laravel **12** and **13** are supported by the Laravel packages.
- Melange requires PostgreSQL **14+** and `pdo_pgsql`.
- The Melange CLI is required only for the `melange:*` Artisan commands and for generating SQL outside Laravel.
- The integration test suite for `melange` runs against a real PostgreSQL database; a fake is available for application tests.

## What “wanted” means

A wanted package has no installation instructions, no version, and no release date. It has a documented target and a contribution path:

- [Add an FGA client](/docs/extending/adding-a-client.html)
- [Add a framework integration](/docs/extending/adding-a-framework.html)
- [Roadmap](/docs/extending/roadmap.html)
