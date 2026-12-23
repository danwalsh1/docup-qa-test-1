---
title: Document an endpoint
description: Write the doc comments Larder's API reference is made from, and regenerate it.
---

Larder's API reference is written in the code. Each endpoint has an `@OA` doc comment above its controller method, and `composer openapi` reads every comment under `app/` and writes `openapi/larder.yaml`. DocUp then draws the reference from that file.

So to change the reference, change the comment, never the YAML file. The file is overwritten every time it's written.

## Add an endpoint's comment

Put an `@OA` block in the method's doc comment. This is the comment for **Get an item**:

```php
/**
 * @OA\Get(
 *     path="/api/items/{item}",
 *     operationId="getItem",
 *     tags={"Items"},
 *     summary="Get an item",
 *     @OA\Parameter(name="item", in="path", required=true, description="The item's ID.", @OA\Schema(type="integer"), example=3),
 *     @OA\Response(
 *         response=200,
 *         description="The item.",
 *         @OA\JsonContent(required={"data"}, @OA\Property(property="data", ref="#/components/schemas/Item"))
 *     ),
 *     @OA\Response(response=404, ref="#/components/responses/NotFound")
 * )
 */
public function show(Item $item): ItemResource
```

Each file that holds a comment needs `use OpenApi\Annotations as OA;` at the top.

Follow three rules, so the reference reads as one document:

- **`operationId` never changes.** Links to the operation use it, in DocUp and elsewhere.
- **`summary` is a verb and a noun**, such as "List items" or "Use some of an item".
- **Reuse the shared errors.** Point a `404` at `#/components/responses/NotFound` and a `422` at `#/components/responses/Invalid`, both in `app/OpenApi/LarderApi.php`.

## Write the reference file

Run the generator. It runs in Docker, so nothing needs installing:

```bash
docker compose run --rm openapi
```

It prints nothing when it works. `openapi/larder.yaml` now includes your change. Commit it with the code it describes.

## Let git do it for you

The repository has a git hook that runs the generator whenever a commit changes a PHP file under `app/`, and adds the new `openapi/larder.yaml` to the same commit. Turn it on once in each clone:

```bash
git config core.hooksPath .githooks
```

The hook needs Docker running. If Docker isn't running, the commit stops, and nothing is committed.

## What the generator doesn't do

It writes one YAML file, and nothing else. It builds no web page and no documentation site: DocUp draws the reference from the file when it publishes the documentation.
