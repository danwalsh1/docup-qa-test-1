<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="Item",
 *     title="Item",
 *     description="Something in the pantry.",
 *     required={"id", "name", "quantity", "unit", "best_before", "notes", "location", "updated_at"},
 *     @OA\Property(property="id", type="integer", description="The item's ID. It never changes.", example=3),
 *     @OA\Property(property="name", type="string", maxLength=120, example="Milk"),
 *     @OA\Property(property="quantity", type="number", minimum=0, description="How much is left, in `unit`. 0 means it has run out, and the item is on the shopping list.", example=1.5),
 *     @OA\Property(property="unit", type="string", enum={"each", "g", "kg", "ml", "l"}, description="What `quantity` counts.", example="l"),
 *     @OA\Property(property="best_before", type={"string", "null"}, format="date", description="The date to use it by, or null if it keeps.", example="2026-12-26"),
 *     @OA\Property(property="notes", type={"string", "null"}, maxLength=500, example=null),
 *     @OA\Property(
 *         property="location",
 *         type="object",
 *         description="Where the item is kept.",
 *         required={"id", "name"},
 *         @OA\Property(property="id", type="integer", example=2),
 *         @OA\Property(property="name", type="string", example="Fridge")
 *     ),
 *     @OA\Property(property="updated_at", type="string", format="date-time", description="When the item last changed.", example="2026-12-23T18:04:11+00:00")
 * )
 *
 * @OA\Schema(
 *     schema="ItemPage",
 *     title="A page of items",
 *     description="One page of a list of items, and where it sits in the whole list.",
 *     required={"data", "meta"},
 *     @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Item")),
 *     @OA\Property(
 *         property="meta",
 *         type="object",
 *         required={"current_page", "last_page", "per_page", "total"},
 *         @OA\Property(property="current_page", type="integer", example=1),
 *         @OA\Property(property="last_page", type="integer", example=1),
 *         @OA\Property(property="per_page", type="integer", example=25),
 *         @OA\Property(property="total", type="integer", example=5)
 *     )
 * )
 *
 * @mixin \App\Models\Item
 */
class ItemResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'quantity' => (float) $this->quantity,
            'unit' => $this->unit,
            'best_before' => $this->best_before?->toDateString(),
            'notes' => $this->notes,
            'location' => [
                'id' => $this->location->id,
                'name' => $this->location->name,
            ],
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
