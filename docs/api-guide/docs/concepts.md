# Locations, items and units

Larder models a pantry with two things: **locations**, the places food is kept, and **items**, the food itself. Every item is in exactly one location.

```text
Fridge (location 2)
├── Milk         1.5 l      best before 2026-12-26
└── Cheddar      0 g        on the shopping list
Kitchen cupboard (location 1)
├── Rolled oats  750 g      best before 2027-06-23
└── Tinned tomatoes 4 each  best before 2027-12-23
```

## Locations

A location has a unique `name` and a `kind`: `cupboard`, `fridge` or `freezer`. The kind is a label for people and for your program. Larder applies no rule to it, so nothing stops you putting ice cream in a cupboard.

A location that holds any item, even one that has run out, can't be deleted. Your program must move or delete its items first.

## Items

An item is one kind of food in one location, with a quantity, a unit, and an optional best-before date. Larder never merges items: two packs of mince with different dates are two items, which is what lets the API list them in date order.

## Quantities and units

`quantity` is a number with up to two decimal places, counted in the item's `unit`:

| `unit` | Counts |
|---|---|
| `each` | Whole things |
| `g`, `kg` | Weight |
| `ml`, `l` | Volume |

Larder never converts between units, so `kg` and `g` items aren't comparable without your program doing the arithmetic. Keep each item in the unit it's used in.

## Running out

An item whose `quantity` is 0 has **run out**. It stays in Larder and appears on the shopping list, at `GET /api/shopping-list`, until its quantity goes above 0 or the item is deleted. Deleting an item is the only way to forget it.

## Next steps

- [Requests and errors](./requests-and-errors.md): send your first request.
