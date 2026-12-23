---
title: Run the tests
description: Run Larder's tests in Docker before you commit.
---

Larder's tests send real requests to the API, against an empty database made for each test. Run them all:

```bash
docker compose run --rm app php artisan test
```

A passing run ends like this:

```text
  Tests:    4 passed (15 assertions)
```

## Run one test file

```bash
docker compose run --rm app php artisan test tests/Feature/LarderApiTest.php
```

## Add a test

Add a method to `tests/Feature/LarderApiTest.php`, or a new file beside it. A test that sends a request looks like this:

```php
public function test_a_missing_item_answers_the_documented_404(): void
{
    $this->getJson('/api/items/999')
        ->assertNotFound()
        ->assertExactJson(['message' => 'Nothing exists at this address. Check the ID.']);
}
```

When you change what an endpoint answers, change its OpenAPI comment in the same commit, so the reference and the tests agree. See [Document an endpoint](../openapi-comments/).
