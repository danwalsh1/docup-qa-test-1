# Get started with Larder

In this guide, you check that Larder is running, add a place to keep food, and add your first item to it. It takes about five minutes.

## Before you start

You need:

- **Larder's address.** Ask whoever set Larder up. This guide uses `http://localhost:8000`, which is the address when Larder runs on your own computer.
- **A terminal with `curl`.** macOS and Linux have both. On Windows, use Git Bash or PowerShell 7.

## Step 1: Save Larder's address

Save the address once, so you don't type it in every command:

```bash
export LARDER=http://localhost:8000
```

If you close the terminal, run this again in the new one.

## Step 2: Check Larder is running

Ask Larder for its locations:

```bash
curl -s "$LARDER/api/locations" -H "Accept: application/json"
```

A new Larder has no locations yet, so it answers with an empty list:

```json
{"data":[]}
```

If you see `Connection refused` instead, Larder isn't running. See [Troubleshooting](troubleshoot.md#connection-refused).

## Step 3: Add a location

Tell Larder about your fridge:

```bash
curl -s -X POST "$LARDER/api/locations" \
  -H "Accept: application/json" -H "Content-Type: application/json" \
  -d '{"name": "Fridge", "kind": "fridge"}'
```

Larder answers with the new location. Note its `id`: you need it in the next step.

```json
{"data":{"id":1,"name":"Fridge","kind":"fridge","item_count":0}}
```

## Step 4: Add an item

Put some milk in the fridge. Use the `id` from step 3 as `location_id`:

```bash
curl -s -X POST "$LARDER/api/items" \
  -H "Accept: application/json" -H "Content-Type: application/json" \
  -d '{"location_id": 1, "name": "Milk", "quantity": 2, "unit": "l", "best_before": "2026-12-30"}'
```

Larder answers with the item, and where it is:

```json
{"data":{"id":1,"name":"Milk","quantity":2,"unit":"l","best_before":"2026-12-30","notes":null,"location":{"id":1,"name":"Fridge"},"updated_at":"2026-12-23T18:04:11+00:00"}}
```

## Step 5: See what you have

List everything in Larder:

```bash
curl -s "$LARDER/api/items" -H "Accept: application/json"
```

The milk is in the list. Larder is ready to use.

## Next steps

- [Add food](add-food.md): add the rest of your shopping, with the right units.
- [Use, move and remove food](use-and-move-food.md): keep Larder up to date as you cook.
- [Items, locations and units](item-fields.md): every field and the values it accepts.
