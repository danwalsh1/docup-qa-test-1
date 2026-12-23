# Use, move and remove food

Keep Larder up to date as you cook, tidy and throw things away. Each task below needs the item's ID: find it in the list from `curl -s "$LARDER/api/items" -H "Accept: application/json"`.

## Use some of an item

Tell Larder how much you used, in the item's own unit. This takes half a litre off item 3, the milk:

```bash
curl -s -X POST "$LARDER/api/items/3/consume" \
  -H "Accept: application/json" -H "Content-Type: application/json" \
  -d '{"amount": 0.5}'
```

Larder answers with what's left:

```json
{"data":{"id":3,"name":"Milk","quantity":1,"unit":"l","best_before":"2026-12-26","notes":null,"location":{"id":2,"name":"Fridge"},"updated_at":"2026-12-23T22:14:18+00:00"}}
```

When an item reaches 0, Larder keeps it and puts it on the [shopping list](shopping-list.md). You can't use more than is left: Larder refuses, and changes nothing.

## Change how much there is

To set the quantity to an exact amount, for example after a stocktake, send the new quantity:

```bash
curl -s -X PATCH "$LARDER/api/items/3" \
  -H "Accept: application/json" -H "Content-Type: application/json" \
  -d '{"quantity": 2}'
```

You can change any field this way. Send only the fields to change, and the rest stay as they are.

## Move an item to another location

Send the new location's ID. This moves item 5, the peas, to location 1:

```bash
curl -s -X PATCH "$LARDER/api/items/5" \
  -H "Accept: application/json" -H "Content-Type: application/json" \
  -d '{"location_id": 1}'
```

The answer shows the item in its new place:

```json
{"data":{"id":5,"name":"Peas","quantity":900,"unit":"g","best_before":"2027-09-23","notes":null,"location":{"id":1,"name":"Kitchen cupboard"},"updated_at":"2026-12-23T22:14:18+00:00"}}
```

## Remove an item

!!! warning "Removing an item can't be undone"

    Larder deletes the item straight away, and it doesn't go on the shopping list. To keep it on the list, set its quantity to 0 instead.

```bash
curl -s -X DELETE "$LARDER/api/items/4" -H "Accept: application/json"
```

Larder sends back nothing, which means it worked.

## Remove a location

Larder removes only an empty location. Move or remove its items first, including any that have run out. Then:

```bash
curl -s -X DELETE "$LARDER/api/locations/4" -H "Accept: application/json"
```

## Next steps

- [Keep a shopping list](shopping-list.md): see what has run out.
- [Troubleshooting](troubleshoot.md): what each refusal means.
