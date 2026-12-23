<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Location;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * A small pantry to try the API against: three locations and a few items.
     */
    public function run(): void
    {
        $cupboard = Location::create(['name' => 'Kitchen cupboard', 'kind' => 'cupboard']);
        $fridge = Location::create(['name' => 'Fridge', 'kind' => 'fridge']);
        $freezer = Location::create(['name' => 'Garage freezer', 'kind' => 'freezer']);

        Item::create(['location_id' => $cupboard->id, 'name' => 'Rolled oats', 'quantity' => 750, 'unit' => 'g', 'best_before' => now()->addMonths(6)]);
        Item::create(['location_id' => $cupboard->id, 'name' => 'Tinned tomatoes', 'quantity' => 4, 'unit' => 'each', 'best_before' => now()->addYear()]);
        Item::create(['location_id' => $fridge->id, 'name' => 'Milk', 'quantity' => 1.5, 'unit' => 'l', 'best_before' => now()->addDays(3)]);
        Item::create(['location_id' => $fridge->id, 'name' => 'Cheddar', 'quantity' => 0, 'unit' => 'g', 'notes' => 'Finished. Buy the mature one.']);
        Item::create(['location_id' => $freezer->id, 'name' => 'Peas', 'quantity' => 900, 'unit' => 'g', 'best_before' => now()->addMonths(9)]);
    }
}
