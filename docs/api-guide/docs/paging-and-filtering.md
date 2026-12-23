# Paging and filtering

`GET /api/items` sends items a page at a time, and can narrow the list first. Other lists, such as locations and the shopping list, come whole.

## Read every page

Each page carries `meta`, which says where it sits in the whole list:

```json
"meta": {"current_page": 1, "last_page": 3, "per_page": 2, "total": 5}
```

Ask for pages until `current_page` equals `last_page`:

::: code-group

```js [JavaScript]
async function allItems(larder, query = '') {
  const items = [];
  for (let page = 1; ; page++) {
    const response = await fetch(`${larder}/items?per_page=100&page=${page}${query}`, {
      headers: { Accept: 'application/json' },
    });
    const { data, meta } = await response.json();
    items.push(...data);
    if (meta.current_page >= meta.last_page) return items;
  }
}
```

```python [Python]
def all_items(larder, params=None):
    items, page = [], 1
    while True:
        answer = requests.get(
            f"{larder}/items",
            headers={"Accept": "application/json"},
            params={**(params or {}), "per_page": 100, "page": page},
        ).json()
        items += answer["data"]
        if answer["meta"]["current_page"] >= answer["meta"]["last_page"]:
            return items
        page += 1
```

:::

`per_page` accepts 1 to 100. Asking for 100 keeps the number of requests down.

## Filter the list

Two filters narrow the list before it's paged, and they combine:

| Filter | Example | Lists |
|---|---|---|
| `location` | `location=2` | Only the items in location 2 |
| `expiring_within` | `expiring_within=7` | Only items to use within 7 days, soonest first, including any already past their date |

Items with no best-before date never match `expiring_within`.

::: tip Sort order
Without `expiring_within`, items come in name order. With it, they come in best-before order, and in name order when two dates are the same.
:::

## Next steps

- [Plan the weekly shop](./recipes/weekly-shop.md): a recipe that uses `expiring_within`.
