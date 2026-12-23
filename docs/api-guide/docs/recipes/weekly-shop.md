# Plan the weekly shop

In this recipe, your program builds one list for the week's shopping: everything that has run out, then everything that will be past its date before the next shop.

## The recipe

1. Read the shopping list. It comes whole, with no paging:

    ```python
    out = requests.get(f"{larder}/shopping-list", headers={"Accept": "application/json"}).json()["data"]
    ```

2. Read what needs using within seven days, with `all_items` from [Paging and filtering](../paging-and-filtering.md#read-every-page):

    ```python
    soon = all_items(larder, {"expiring_within": 7})
    ```

3. Print one list, run-out items first:

    ```python
    for item in out:
        print(f"Buy:       {item['name']} ({item['notes'] or 'no notes'})")
    for item in soon:
        print(f"Use first: {item['name']}, {item['quantity']} {item['unit']} by {item['best_before']}")
    ```

With the example pantry, the output looks like this:

```text
Buy:       Cheddar (Finished. Buy the mature one.)
Use first: Milk, 1.5 l by 2026-12-26
```

## Variations

- **One shop per location.** Add `location` to the second request to plan the freezer separately.
- **A longer gap between shops.** Raise `expiring_within` to the number of days until the next one.
