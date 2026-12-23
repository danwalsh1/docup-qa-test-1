<?php

namespace App\Http\Requests;

use App\Models\Item;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="NewItem",
 *     title="New item",
 *     required={"location_id", "name", "quantity", "unit"},
 *     @OA\Property(property="location_id", type="integer", description="The ID of the location the item is kept in.", example=2),
 *     @OA\Property(property="name", type="string", maxLength=120, example="Milk"),
 *     @OA\Property(property="quantity", type="number", minimum=0, maximum=99999, example=2),
 *     @OA\Property(property="unit", type="string", enum={"each", "g", "kg", "ml", "l"}, example="l"),
 *     @OA\Property(property="best_before", type={"string", "null"}, format="date", description="Leave it out, or send null, for food that keeps.", example="2026-12-30"),
 *     @OA\Property(property="notes", type={"string", "null"}, maxLength=500, example="Semi-skimmed")
 * )
 */
class StoreItemRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'location_id' => ['required', 'integer', Rule::exists('locations', 'id')],
            'name' => ['required', 'string', 'max:120'],
            'quantity' => ['required', 'numeric', 'min:0', 'max:99999'],
            'unit' => ['required', Rule::in(Item::UNITS)],
            'best_before' => ['nullable', 'date_format:Y-m-d'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }
}
