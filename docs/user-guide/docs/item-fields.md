# Items, locations and units

Every field Larder stores, the values it accepts, and what it sends back. For each request and answer in full, see the Larder API reference in this site's menu.

## Item fields

| Field | Required when adding | Accepts | Notes |
|---|---|---|---|
| `location_id` | Yes | The ID of a location | Change it to move the item. |
| `name` | Yes | Up to 120 characters | Two items can share a name. |
| `quantity` | Yes | A number from 0 to 99999, up to two decimal places | 0 puts the item on the shopping list. |
| `unit` | Yes | `each`, `g`, `kg`, `ml` or `l` | Larder never converts between units. |
| `best_before` | No | A date written `YYYY-MM-DD`, or `null` | `null` means the food keeps. |
| `notes` | No | Up to 500 characters, or `null` | |

Larder adds three fields to every item it sends back:

- **`id`**: the item's ID. It never changes.
- **`location`**: the ID and name of the location the item is in.
- **`updated_at`**: when the item last changed, in UTC.

## Location fields

| Field | Required | Accepts | Notes |
|---|---|---|---|
| `name` | Yes | Up to 60 characters | No two locations can share a name. |
| `kind` | Yes | `cupboard`, `fridge` or `freezer` | |

Larder adds `id`, and `item_count`: how many items the location holds, including ones that have run out.

## List options

These options narrow or page the list of items, at `/api/items`:

| Option | Accepts | Default | What it does |
|---|---|---|---|
| `location` | A location ID | All locations | Lists only that location's items. |
| `expiring_within` | 0 to 365 | No limit | Lists only items to use within that many days, soonest first. |
| `per_page` | 1 to 100 | 25 | Sets how many items come in each page. |
| `page` | 1 or more | 1 | Chooses the page. |

## Answers Larder sends

| Status | Meaning |
|---|---|
| `200` | It worked, and the answer holds the result. |
| `201` | It worked, and something new was made. |
| `204` | It worked, and there's nothing to send back. |
| `404` | Nothing has that ID. |
| `409` | Larder won't do it, for example removing a location that holds food. |
| `422` | A field is missing or wrong. Nothing was changed. |

[Troubleshooting](troubleshoot.md) explains each refusal's message.
