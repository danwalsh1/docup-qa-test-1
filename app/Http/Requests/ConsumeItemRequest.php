<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="Consumption",
 *     title="Consumption",
 *     required={"amount"},
 *     @OA\Property(property="amount", type="number", exclusiveMinimum=0, description="How much was used, in the item's own unit. It cannot be more than the item's quantity.", example=0.5)
 * )
 */
class ConsumeItemRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'amount' => ['required', 'numeric', 'gt:0'],
        ];
    }
}
