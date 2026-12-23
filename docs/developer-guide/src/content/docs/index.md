---
title: Larder developer guide
description: Run, change and test Larder, and keep its API reference true.
---

Larder is a small Laravel application that keeps track of the food in a home. This guide is for people who change its code. If you use Larder to track food, read the *Larder user guide* instead.

## Start here

- **New to the code?** [Run Larder on your computer](./local-setup/): start it in Docker and send it a request, in about ten minutes.
- **Adding an endpoint?** [Document an endpoint](./openapi-comments/): write the comments the API reference is made from.
- **About to commit?** [Run the tests](./testing/): check nothing broke.

## Look something up

- [Where things are](./project-layout/): what each folder holds.
- [How the documentation is published](./documentation/): the four guides, the API reference, and who builds them.

## What you need

Docker Desktop, and nothing else. PHP, Composer and the OpenAPI generator all run inside one Docker image, so every contributor gets the same versions.
