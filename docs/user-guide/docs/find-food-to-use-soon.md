# Find food to use soon

Ask Larder for the items to use within a number of days, soonest first. Items already past their date are included, at the top.

## List what to use this week

```bash
curl -s "$LARDER/api/items?expiring_within=7" -H "Accept: application/json"
```

Larder answers with the items, and a summary of the list in `meta`:

```json
{"data":[
  {"id":3,"name":"Milk","quantity":1.5,"unit":"l","best_before":"2026-12-26","notes":null,"location":{"id":2,"name":"Fridge"},"updated_at":"2026-12-23T22:14:14+00:00"},
  {"id":6,"name":"Greek yoghurt","quantity":500,"unit":"g","best_before":"2026-12-28","notes":null,"location":{"id":2,"name":"Fridge"},"updated_at":"2026-12-23T22:14:18+00:00"}
 ],
 "meta":{"current_page":1,"last_page":1,"per_page":25,"total":2}}
```

The answer has more fields than this. The example leaves out the ones this page doesn't use.

Use `0` for food whose date is today or has already passed. Items with no best-before date never appear in this list.

## Look in one location only

Add the location's ID. This lists what to use from the fridge, location 2, in the next three days:

```bash
curl -s "$LARDER/api/items?expiring_within=3&location=2" -H "Accept: application/json"
```

## When the list is long

Larder sends 25 items at a time. `meta.last_page` tells you how many pages there are. Ask for the next page with `page`:

```bash
curl -s "$LARDER/api/items?expiring_within=30&page=2" -H "Accept: application/json"
```

To get more items at once, add `per_page`, up to 100.

## Next steps

- [Use, move and remove food](use-and-move-food.md): record what you cooked.
- [Keep a shopping list](shopping-list.md): see what to replace.
