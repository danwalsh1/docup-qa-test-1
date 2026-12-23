<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A place food is kept: a cupboard, a fridge or a freezer.
 *
 * @property int $id
 * @property string $name
 * @property string $kind
 */
class Location extends Model
{
    /** The kinds of location Larder knows about. */
    public const KINDS = ['cupboard', 'fridge', 'freezer'];

    protected $fillable = ['name', 'kind'];

    /** @return HasMany<Item, $this> */
    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }
}
