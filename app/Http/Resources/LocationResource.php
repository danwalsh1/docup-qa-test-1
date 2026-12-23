<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="Location",
 *     title="Location",
 *     description="A place food is kept.",
 *     required={"id", "name", "kind", "item_count"},
 *     @OA\Property(property="id", type="integer", description="The location's ID. It never changes.", example=2),
 *     @OA\Property(property="name", type="string", description="What you call this place. Unique.", example="Fridge"),
 *     @OA\Property(property="kind", type="string", enum={"cupboard", "fridge", "freezer"}, description="What sort of place it is.", example="fridge"),
 *     @OA\Property(property="item_count", type="integer", description="How many items are kept here, including any that have run out.", example=2)
 * )
 *
 * @mixin \App\Models\Location
 */
class LocationResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'kind' => $this->kind,
            'item_count' => (int) ($this->items_count ?? $this->items()->count()),
        ];
    }
}
