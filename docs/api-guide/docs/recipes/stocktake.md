# Do a stocktake

In this recipe, your program sets every item's quantity from a count someone made by hand, and reports anything Larder didn't know about.

## What you need

A count, as a list of names and quantities, for one location:

```js
const counted = { 'Rolled oats': 500, 'Tinned tomatoes': 3, 'Chickpeas': 2 };
```

## The recipe

1. Read the location's items, with the `allItems` function from [Paging and filtering](../paging-and-filtering.md#read-every-page):

    ```js
    const items = await allItems(larder, '&location=1');
    ```

2. Set each counted item's quantity with `PATCH`. Send only `quantity`, so nothing else changes:

    ```js
    for (const item of items) {
      if (item.name in counted) {
        await fetch(`${larder}/items/${item.id}`, {
          method: 'PATCH',
          headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
          body: JSON.stringify({ quantity: counted[item.name] }),
        });
      }
    }
    ```

3. Report what was counted but isn't in Larder, so a person can add it with its unit:

    ```js
    const known = new Set(items.map((item) => item.name));
    const missing = Object.keys(counted).filter((name) => !known.has(name));
    console.log('Not in Larder:', missing);
    ```

    For the example count, this prints `Not in Larder: [ 'Chickpeas' ]`.

## Why not add the missing items automatically?

A count says how many, but not in which unit. Two chickpeas could be two tins or two kilograms, and Larder never converts between units. A person knows which.
