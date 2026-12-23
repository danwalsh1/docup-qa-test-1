---
title: How the documentation is published
description: The four documentation sets in this repository, the API reference, and who builds them.
---

This repository holds Larder's documentation as plain text. Nothing in the repository turns it into a website: DocUp does that, when it publishes the documentation.

## The four documentation sets

Each folder under `docs/` is one set, written for one reader, in the format of one documentation tool:

| Folder | Set | Reader | Tool |
|---|---|---|---|
| `docs/user-guide/` | Larder user guide | People who track food with Larder | MkDocs |
| `docs/developer-guide/` | This guide | People who change Larder's code | Astro Starlight |
| `docs/handbook/` | Larder handbook | People who install and run Larder | mdBook |
| `docs/api-guide/` | Larder API guide | People who write programs that use Larder | VitePress |

Each folder has a `.docup.yaml` file, which tells DocUp which tool builds it.

## The API reference

`openapi/larder.yaml` is the only file in the repository that a program writes, and the program is `composer openapi`. See [Document an endpoint](../openapi-comments/).

The user guide's `.docup.yaml` asks DocUp to copy the file into the published site, where DocUp draws it as an API reference. For Larder, the project uses Swagger UI to draw it. That choice is made in DocUp, not in this repository.

## What is never committed

Each set's build output is ignored by git, in the set's own `.gitignore`: `site/` for MkDocs, `dist/` for Starlight, `book/` for mdBook and `.vitepress/dist/` for VitePress. None of them is ever built here.
