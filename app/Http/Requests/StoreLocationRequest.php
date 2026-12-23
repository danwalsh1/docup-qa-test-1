<?php

namespace App\Http\Requests;

use App\Models\Location;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="NewLocation",
 *     title="New location",
 *     required={"name", "kind"},
 *     @OA\Property(property="name", type="string", maxLength=60, description="What you call this place. No two locations can share a name.", example="Garage freezer"),
 *     @OA\Property(property="kind", type="string", enum={"cupboard", "fridge", "freezer"}, example="freezer")
 * )
 */
class StoreLocationRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:60', Rule::unique('locations', 'name')],
            'kind' => ['required', Rule::in(Location::KINDS)],
        ];
    }
}
