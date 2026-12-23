<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Something in the pantry, how much of it there is, and when to use it by.
 *
 * @property int $id
 * @property int $location_id
 * @property string $name
 * @property string $quantity
 * @property string $unit
 * @property \Illuminate\Support\Carbon|null $best_before
 * @property string|null $notes
 */
class Item extends Model
{
    /** The units a quantity can be counted in. */
    public const UNITS = ['each', 'g', 'kg', 'ml', 'l'];

    protected $fillable = ['location_id', 'name', 'quantity', 'unit', 'best_before', 'notes'];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'best_before' => 'date',
        ];
    }

    /** @return BelongsTo<Location, $this> */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }
}
