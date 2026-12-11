---
title: "Laravel + Melange"
description: "The complete Laravel integration for PostgreSQL-native fine-grained authorization."
navigation:
  group: "Getting Started"
  priority: 10
  label: "Overview"
---
# Laravel + Melange

`fga-php/melange-laravel` is the batteries-included path: a Laravel application, a PostgreSQL database, and Melange compiling your authorization model into SQL functions.

It is the only complete framework integration today, and it is the reference implementation for future integrations.

## What you get

The package gives your Laravel application a complete authorization layer backed by PostgreSQL. In practice, that means:

- **Permission checks in your application code.** Use the `Fga` facade or the manager to check one permission, evaluate several at once, or retrieve a full decision.
- **Eloquent models as identities.** Add `HasFgaIdentity` to a model and use it as a subject or resource without constructing identifiers by hand.
- **Policies and gates in Laravel style.** Extend `FgaPolicy` for explicit policy classes, or define gates from configuration when you want less ceremony.
- **Query-level filtering.** Use `accessibleBy()` to return only the records a user is allowed to see, instead of checking permissions row by row.
- **Tools for understanding decisions.** Search relationships, explain why a decision was made, and expand a subject or resource tree.
- **Artisan workflows.** Manage the Melange schema with `melange:*` commands, and run checks, explanations, and searches with `fga:*`.
- **Fast tests.** Swap in `Fga::fake()` to test authorization without a PostgreSQL connection.

## Requirements

- PHP 8.5 or 8.6
- Laravel 12 or 13
- PostgreSQL 14+ with `pdo_pgsql`
- The Melange CLI 0.11.0 for the `melange:*` commands

## How it fits together

```text
Application
  │
  ├── Fga\Laravel\Facades\Fga
  │      └── FgaManager
  │             └── Melange\Client (PDO)
  │                    └── PostgreSQL functions + melange_tuples view
  │
  └── Melange CLI
         └── compiles melange/schema.fga into SQL
```

The application talks to the facade or the `Fga\Evaluator` contract. `Melange\Client` is an implementation detail. That boundary is what keeps policies portable if another driver is added later.

## When this is a good fit

- You are already on Laravel and PostgreSQL.
- You want authorization checks to see uncommitted changes in the current transaction.
- You do not want to run and operate a separate authorization service.
- You want the authorization model, migrations, and generated code to live with the rest of the application.

## When to choose something else

- You need a centralized authorization service shared by many languages and services: look at [OpenFGA](/openfga).
- You already have a policy decision point that speaks AuthZEN: see [AuthZEN](/authzen).
- You are not on Laravel: use the core packages directly and read [Choose your stack](/guides/choose-your-stack).

## Read next

- **[Installation](/melange/laravel/latest/docs/installation)** — Install the package, publish the stubs, and run a first check.
- **[Configuration](/melange/laravel/latest/docs/configuration)** — Every driver, CLI, and generation setting.
- **[Schema & tuples](/melange/laravel/latest/docs/schema-and-tuples)** — Model the domain and map existing tables into melange_tuples.

> **Pre-1.0**
>
> The package is at 0.6.0. Pin the version in `composer.json`, review the changelog before upgrading, and treat the public API as stabilizing rather than stable.
