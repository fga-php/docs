---
title: "Testing"
description: "Use the in-memory fake for fast tests and a real PostgreSQL database for integration coverage."
navigation:
  group: "Operations"
  priority: 90
  label: "Testing"
---
# Testing

Laravel + Melange gives you two testing levels:

1. **The fake** for application tests that should not touch PostgreSQL.
2. **Real Melange** for integration tests that prove the schema, tuples view, and generated functions work together.

## The fake

```php
use Fga\Laravel\Facades\Fga;

$fake = Fga::fake()
    ->allow(
        Fga\Subject\of('user', 'alice'),
        Fga\Action\of('can_read'),
        Fga\Resource\of('document', '123'),
    );

$this->assertTrue(Fga::allows(
    Fga\Subject\of('user', 'alice'),
    'can_read',
    Fga\Resource\of('document', '123'),
));
```

`Fga::fake()` replaces the default driver with `Fga\Testing\FakeEvaluator` and returns it. Decisions default to deny, and every evaluation is recorded.

### Configuring decisions

```php
$fake->allow($alice, $read, $document);
$fake->deny($alice, $read, $document);
$fake->allowAll();
$fake->denyAll();
```

### Configuring searches, traces, trees, and access sets

```php
use Fga\Access\AccessSet;
use Fga\Page\PageInfo;
use Fga\Search\ResourceSearchResult;

$fake->willReturnResources(
    $alice,
    $read,
    Fga\Resource\type('document'),
    [
        Fga\Resource\of('document', '123'),
        Fga\Resource\of('document', '456'),
    ],
    new PageInfo(''),
);

$fake->willReturnAccessSet(
    $alice,
    $read,
    Fga\Resource\type('document'),
    new AccessSet('SELECT object_id FROM accessible_objects(?, ?, ?, ?)', ['user', 'alice', 'can_read', 'document']),
);
```

The fake implements every capability contract, so tests can exercise search, explain, expand, and access filters without a backend.

### Assertions

```php
$fake->assertEvaluated($alice, $read, $document);
$fake->assertNotEvaluated($alice, $read, $otherDocument);
$fake->assertEvaluationCount(1);
```

These assertions are useful for proving that a controller, policy, or query actually consulted authorization.

### Reset between tests

If a fake instance is reused across tests, call `$fake->reset()`. A fresh Laravel application per test gets a fresh manager and fake; the explicit reset matters when you inject the fake yourself.

## Using Eloquent models

If the model uses `HasFgaIdentity`, build the fake entries from the model:

```php
$fake = Fga::fake()->allow(
    $user->fgaSubject(),
    Fga\Action\of('can_read'),
    $document->fgaResource(),
);

$this->assertTrue($user->can('can_read', $document));
```

If the user model does not use the trait, resolve it through the manager:

```php
Fga::fake()->allow(
    Fga::subject($user),
    Fga::action('can_read'),
    Fga::resource($document),
);
```

## Real integration tests

Keep a smaller suite that runs against PostgreSQL and the generated Melange functions. It catches mistakes the fake cannot:

- Invalid schema or missing migration
- Wrong relation names in the tuples view
- Missing generated functions
- `search_path` or custom schema problems
- Transaction visibility

A typical Laravel test:

```php
use Illuminate\Foundation\Testing\RefreshDatabase;

final class MelangeAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_owner_can_read_the_document(): void
    {
        $user = User::factory()->create();
        $document = Document::factory()->for($user, 'owner')->create();

        $this->assertTrue(
            Fga::allows($user, 'can_read', $document),
        );
    }
}
```

The test database must have the tuples view and the generated functions applied.

- **External migrations:** `RefreshDatabase` handles both because the generated SQL lives in `database/migrations`.
- **Built-in migrations:** `RefreshDatabase` only handles the tuples view. Add a hook that runs the Melange migration after the database is refreshed:

```php
use Illuminate\Foundation\Testing\RefreshDatabase;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected function afterRefreshingDatabase(): void
    {
        $this->artisan('melange:migrate')->assertSuccessful();
    }
}
```

The test environment needs the Melange CLI for that hook.

## CI recipe

```yaml
services:
  postgres:
    image: postgres:17
    env:
      POSTGRES_PASSWORD: postgres
      POSTGRES_DB: testing
    ports:
      - 5432:5432

steps:
  - run: composer install --no-interaction --prefer-dist
  - run: php artisan melange:validate
  - run: php artisan test
```

Install the Melange CLI in the job before `melange:validate`. With built-in migrations, the test suite also needs the CLI for the `afterRefreshingDatabase()` hook. With committed external migrations, the test job only needs to apply Laravel migrations.

> **Do not use the fake to test the model**
>
> The fake tests application behavior. It cannot tell you whether `melange/schema.fga` and the tuples view agree. Keep at least one real-database test for each critical permission path.

## Canonical reading

- [Melange: Testing](https://melange.sh/docs/guides/testing-authorization/)
- [OpenFGA: Model testing](https://openfga.dev/docs/modeling/testing)
