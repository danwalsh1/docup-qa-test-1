# Add food

Add an item for each kind of food you put away, in the location you put it. This page assumes you've saved Larder's address as `LARDER`, as in [Get started](get-started.md).

## Find the location's ID

Each item belongs to one location, and you name it by its ID. List your locations to find it:

```bash
curl -s "$LARDER/api/locations" -H "Accept: application/json"
```

```json
{"data":[{"id":2,"name":"Fridge","kind":"fridge","item_count":2},{"id":3,"name":"Garage freezer","kind":"freezer","item_count":1},{"id":1,"name":"Kitchen cupboard","kind":"cupboard","item_count":2}]}
```

If the place you need isn't there, add it first:

```bash
curl -s -X POST "$LARDER/api/locations" \
  -H "Accept: application/json" -H "Content-Type: application/json" \
  -d '{"name": "Spice rack", "kind": "cupboard"}'
```

Each location needs a name no other location has, and a kind: `cupboard`, `fridge` or `freezer`.

## Add an item

Send the item's name, how much there is, its unit and its location:

```bash
curl -s -X POST "$LARDER/api/items" \
  -H "Accept: application/json" -H "Content-Type: application/json" \
  -d '{"location_id": 2, "name": "Greek yoghurt", "quantity": 500, "unit": "g", "best_before": "2026-12-28"}'
```

Larder answers with the new item:

```json
{"data":{"id":6,"name":"Greek yoghurt","quantity":500,"unit":"g","best_before":"2026-12-28","notes":null,"location":{"id":2,"name":"Fridge"},"updated_at":"2026-12-23T22:14:18+00:00"}}
```

## Choose the unit

Count each item in the unit you use it in. Larder accepts five units:

| Unit | Use it for | Example |
|---|---|---|
| `each` | Things you count | 4 tins, 6 eggs |
| `g` and `kg` | Things you weigh | 750 g of oats |
| `ml` and `l` | Things you pour | 1.5 l of milk |

Larder never converts between units. If you add rice in `kg`, use it in `kg` too.

## Leave out what you don't know

Two fields are optional:

- **`best_before`**: leave it out for food that keeps, such as salt or honey. Write dates as year-month-day: `2026-12-28`.
- **`notes`**: anything else worth remembering, such as "Semi-skimmed" or "Open, use within 3 days".

## Adding the same food twice

Larder doesn't merge items. If you buy more milk while you still have some, you have two choices:

- **Add a second item**, with its own best-before date. Use this when the dates differ.
- **Change the quantity** of the item you have. See [Use, move and remove food](use-and-move-food.md#change-how-much-there-is).

## Next steps

- [Find food to use soon](find-food-to-use-soon.md): see what to eat first.
- [Items, locations and units](item-fields.md): the limits on every field.
