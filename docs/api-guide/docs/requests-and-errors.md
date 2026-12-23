# Requests and errors

Every request sends and receives JSON. This page shows the headers to send, the shape of an answer, and how to handle each kind of error.

## Send a request

Send two headers with every request: `Accept: application/json`, so that errors come back as JSON, and `Content-Type: application/json` with a body.

::: code-group

```js [JavaScript]
const larder = 'http://localhost:8000/api';

const response = await fetch(`${larder}/items`, {
  method: 'POST',
  headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
  body: JSON.stringify({ location_id: 2, name: 'Greek yoghurt', quantity: 500, unit: 'g', best_before: '2026-12-28' }),
});
const { data: item } = await response.json();
```

```python [Python]
import requests

larder = "http://localhost:8000/api"

response = requests.post(
    f"{larder}/items",
    headers={"Accept": "application/json"},
    json={"location_id": 2, "name": "Greek yoghurt", "quantity": 500, "unit": "g", "best_before": "2026-12-28"},
)
item = response.json()["data"]
```

:::

::: warning Forgetting Accept
Without `Accept: application/json`, a failed request answers with an HTML page instead of a JSON error, and your program can't read it.
:::

## Read an answer

A successful answer puts the result under `data`:

```json
{"data":{"id":6,"name":"Greek yoghurt","quantity":500,"unit":"g","best_before":"2026-12-28","notes":null,"location":{"id":2,"name":"Fridge"},"updated_at":"2026-12-23T22:14:18+00:00"}}
```

A delete answers `204` with no body at all, so don't parse it.

## Handle errors

Every error has a `message`, written to be shown to a person. Decide what to do from the status code, never from the message's wording, which can change.

| Status | Meaning | What your program should do |
|---|---|---|
| `404` | Nothing has that ID | Refresh its copy of the list; the thing was deleted |
| `409` | Larder refuses on principle | Show `message`; for example, a location still holds food |
| `422` | A field is wrong | Show the messages in `errors`, next to each field |

A `422` lists each field that was wrong:

```json
{"message":"The selected unit is invalid.","errors":{"unit":["The selected unit is invalid."]}}
```

Every error leaves the pantry unchanged, so it's safe to correct the request and send it again.

## Next steps

- [Paging and filtering](./paging-and-filtering.md): read lists longer than 25 items.
