# Larder

Larder is a small Laravel API that keeps track of the food in a home: what you have, where it's kept, and when to use it by.

It exists to test [DocUp](https://docup.co.uk), so it holds documentation in four formats and an API description written from code comments. The repository holds that documentation as plain text. **Nothing in it builds a documentation site**: DocUp does that when it publishes.

## What's here

| Path | What it is |
|---|---|
| `app/`, `routes/`, `database/` | The Laravel application |
| `openapi/larder.yaml` | The API description, written by `composer openapi` from the `@OA` doc comments in `app/` |
| `docs/user-guide/` | User guide, for MkDocs |
| `docs/developer-guide/` | Developer guide, for Astro Starlight |
| `docs/handbook/` | Operations handbook, for mdBook |
| `docs/api-guide/` | API guide, for VitePress |
| `compose.yaml` | Two Docker services: `app` runs the API, `openapi` writes the API description |
| `.githooks/pre-commit` | Rewrites the API description when a commit changes `app/` |

Each `docs/` folder has a `.docup.yaml` that names its tool for DocUp.

## The one automated step

The API description is the only file a program writes:

```bash
docker compose run --rm openapi
```

This reads the doc comments in `app/` and writes `openapi/larder.yaml`. It builds nothing else. To run it on every commit that changes `app/`, turn on the hook once:

```bash
git config core.hooksPath .githooks
```

## Run the API

```bash
docker compose run --rm app composer setup   # first time only
docker compose up app                        # http://localhost:8000
```

## Publishing with DocUp

- Each folder under `docs/` is one DocUp component. Point a component at the folder, and DocUp finds its `.docup.yaml` there.
- The user guide's `.docup.yaml` copies `openapi/larder.yaml` into the published site, where DocUp draws it at `openapi/larder/`.
- **Swagger UI** draws Larder's reference. DocUp uses ReDoc unless told otherwise, so a project administrator chooses Swagger UI on the project's **API references** page in DocUp.
- DocUp must have building turned on, because these folders hold sources, not built sites.

## Licence

MIT.
