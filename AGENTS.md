# Working in this repository

Larder is a Laravel 13 API used to test DocUp. Read README.md first.

## The rule that matters most

This repository holds documentation as **source only**. Never build a documentation site here, never commit build output (`site/`, `dist/`, `book/`, `.vitepress/dist/`, `node_modules/`), and never add a CI job or script that builds one. DocUp builds every set when it publishes.

The one generated file is `openapi/larder.yaml`. Change the `@OA` doc comments in `app/` and run `docker compose run --rm openapi`; never edit the YAML by hand.

## Commands

- Tests: `docker compose run --rm app php artisan test`
- API description: `docker compose run --rm openapi`
- Run the API: `docker compose run --rm app composer setup`, then `docker compose up app`

## Documentation sets

| Folder | Tool | Reader |
|---|---|---|
| `docs/user-guide/` | MkDocs | People who track food with Larder |
| `docs/developer-guide/` | Astro Starlight | People who change the code |
| `docs/handbook/` | mdBook | People who install and run Larder |
| `docs/api-guide/` | VitePress | People who write programs against the API |

When a change alters what a user, operator or programmer does or sees, update the matching set in the same commit.
