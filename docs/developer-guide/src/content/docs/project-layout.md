---
title: Where things are
description: What each folder in the Larder repository holds.
---

Larder follows Laravel's standard layout. These are the folders you change most:

| Folder | What it holds |
|---|---|
| `app/Http/Controllers/Api/` | One controller for locations and one for items. Each public method is one endpoint, with its OpenAPI comment above it. |
| `app/Http/Requests/` | The validation rules for each request body, with the OpenAPI schema of that body. |
| `app/Http/Resources/` | How a location or an item looks in an answer, with its OpenAPI schema. |
| `app/OpenApi/LarderApi.php` | The parts of the API description that belong to no single endpoint: its title, server, tags and shared errors. |
| `app/Models/` | `Location` and `Item`, and the units and kinds each accepts. |
| `database/migrations/` | The tables. |
| `routes/api.php` | Every endpoint's address. |
| `tests/Feature/` | Tests that send real requests to the API. |

## Folders you don't edit by hand

- **`openapi/`** holds `larder.yaml`, the API description. `composer openapi` writes it from the comments in `app/`, and overwrites it each time. See [Document an endpoint](../openapi-comments/).
- **`docs/`** holds the four documentation sets. Each one is plain text: Markdown and configuration, with nothing built. See [How the documentation is published](../documentation/).

## One rule for errors

Every error is JSON with a `message` a person can read. Validation errors add `errors`, listing each field. A missing item or location answers `404` with `Nothing exists at this address. Check the ID.`, set in `bootstrap/app.php`, so no error names a class inside the code.
