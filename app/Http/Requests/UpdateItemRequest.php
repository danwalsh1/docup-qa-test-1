<?php

namespace App\Http\Requests;

use App\Models\Item;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="ItemChanges",
 *     title="Item changes",
 *     description="Send only the fields to change. A field you leave out keeps its value.",
 *     @OA\Property(property="location_id", type="integer", description="Move the item to another location.", example=3),
 *     @OA\Property(property="name", type="string", maxLength=120),
 *     @OA\Property(property="quantity", type="number", minimum=0, maximum=99999, example=1),
 *     @OA\Property(property="unit", type="string", enum={"each", "g", "kg", "ml", "l"}),
 *     @OA\Property(property="best_before", type={"string", "null"}, format="date"),
 *     @OA\Property(property="notes", type={"string", "null"}, maxLength=500)
 * )
 */
class UpdateItemRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'location_id' => ['sometimes', 'integer', Rule::exists('locations', 'id')],
            'name' => ['sometimes', 'string', 'max:120'],
            'quantity' => ['sometimes', 'numeric', 'min:0', 'max:99999'],
            'unit' => ['sometimes', Rule::in(Item::UNITS)],
            'best_before' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
            'notes' => ['sometimes', 'nullable', 'string', 'max:500'],
        ];
    }
}
