# Keep a shopping list

Larder's shopping list is every item whose quantity is 0. Nothing needs adding by hand: when you use the last of something, it's on the list.

## See the list

```bash
curl -s "$LARDER/api/shopping-list" -H "Accept: application/json"
```

```json
{"data":[{"id":4,"name":"Cheddar","quantity":0,"unit":"g","best_before":null,"notes":"Finished. Buy the mature one.","location":{"id":2,"name":"Fridge"},"updated_at":"2026-12-23T22:14:14+00:00"}]}
```

Each item keeps its notes, so a note is a good place to say which brand to buy.

## Put something on the list

Set its quantity to 0:

```bash
curl -s -X PATCH "$LARDER/api/items/4" \
  -H "Accept: application/json" -H "Content-Type: application/json" \
  -d '{"quantity": 0}'
```

To add something Larder has never had, [add it](add-food.md) with a quantity of 0.

## Take something off the list

When you've bought it, set the new quantity and best-before date:

```bash
curl -s -X PATCH "$LARDER/api/items/4" \
  -H "Accept: application/json" -H "Content-Type: application/json" \
  -d '{"quantity": 400, "best_before": "2027-01-20"}'
```

The item leaves the list as soon as its quantity is above 0. To drop it from the list without buying it, [remove the item](use-and-move-food.md#remove-an-item).

## Next steps

- [Add food](add-food.md): record the rest of the shopping.
