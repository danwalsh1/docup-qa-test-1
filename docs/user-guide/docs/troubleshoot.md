# Troubleshooting

Find the message or behaviour you see, then follow the fix. Every refusal from Larder changes nothing, so it's safe to correct the request and send it again.

## Connection refused

`curl` can't reach Larder. Either Larder isn't running, or the address is wrong.

1. Check the address you saved with `echo $LARDER`.
2. Ask whoever runs Larder whether it's started. The *Larder handbook* explains how to start it.

## You get a web page instead of JSON

Your request has no `Accept: application/json` header. Add it to every request:

```bash
curl -s "$LARDER/api/items" -H "Accept: application/json"
```

## `The selected unit is invalid.`

The `unit` isn't one Larder knows. Use `each`, `g`, `kg`, `ml` or `l`. See [Items, locations and units](item-fields.md#item-fields).

## `The location id field is required.`

Every item needs a location. Find its ID as described in [Add food](add-food.md#find-the-locations-id). If Larder lists several fields as required, check the request has a `Content-Type: application/json` header.

## `Only 1 l is left, so 5 l cannot be used.`

You tried to use more of an item than Larder thinks you have. Larder changed nothing. If the quantity in Larder is wrong, [set the right amount](use-and-move-food.md#change-how-much-there-is) first.

## `This location still holds 3 items. Move or delete them first.`

Larder removes only empty locations. List what's there, then move or remove each item:

```bash
curl -s "$LARDER/api/items?location=2" -H "Accept: application/json"
```

## `Nothing exists at this address. Check the ID.`

No item or location has the ID you sent. It may have been removed, or the ID has a typo. List items or locations again to find the right ID.

## Get more help

If none of these match, ask whoever runs Larder. Tell them the command you ran and the whole answer Larder sent.
