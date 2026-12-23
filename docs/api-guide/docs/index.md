---
description: Write programs that keep track of a household pantry with the Larder API.
---

# Larder API guide

The Larder API lets a program read and change what's in a household pantry: a kitchen display that shows what to eat first, a script that builds the shopping list, or a phone shortcut that records what you just used. This guide is for the person writing that program.

It explains how the API thinks and gives worked recipes. For every endpoint, field and status code, see the *Larder API reference*, published beside this guide.

## Start here

- **New to the API?** [Locations, items and units](./concepts.md): the three ideas everything else builds on.
- **Writing your first request?** [Requests and errors](./requests-and-errors.md): the headers every request needs, and how to read an error.
- **Reading long lists?** [Paging and filtering](./paging-and-filtering.md).

## Recipes

- [Do a stocktake](./recipes/stocktake.md): set every quantity from a count you made.
- [Plan the weekly shop](./recipes/weekly-shop.md): combine what's run out with what's about to.

## The API at a glance

| What | Where |
|---|---|
| Address | `http://<larder-host>:8000/api/`, on the household's own network |
| Format | JSON in, JSON out |
| Sign-in | None. Anyone on the network can call it |
| Versions | One. Changes are listed in the [changelog](./changelog.md) |
