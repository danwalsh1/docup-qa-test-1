<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\Location;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LarderApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_item_is_added_listed_and_used_up_onto_the_shopping_list(): void
    {
        $fridge = Location::create(['name' => 'Fridge', 'kind' => 'fridge']);

        $id = $this->postJson('/api/items', [
            'location_id' => $fridge->id, 'name' => 'Milk', 'quantity' => 1, 'unit' => 'l', 'best_before' => now()->addDays(2)->toDateString(),
        ])->assertCreated()->assertJsonPath('data.location.name', 'Fridge')->json('data.id');

        $this->getJson('/api/items?expiring_within=7')->assertOk()->assertJsonPath('meta.total', 1);
        $this->postJson("/api/items/{$id}/consume", ['amount' => 1])->assertOk()->assertJsonPath('data.quantity', 0);
        $this->getJson('/api/shopping-list')->assertOk()->assertJsonPath('data.0.name', 'Milk');
    }

    public function test_using_more_than_is_left_is_refused(): void
    {
        $item = Item::create(['location_id' => Location::create(['name' => 'Cupboard', 'kind' => 'cupboard'])->id, 'name' => 'Oats', 'quantity' => 100, 'unit' => 'g']);

        $this->postJson("/api/items/{$item->id}/consume", ['amount' => 250])->assertUnprocessable()->assertJsonValidationErrors('amount');
    }

    public function test_a_location_with_items_cannot_be_deleted(): void
    {
        $location = Location::create(['name' => 'Freezer', 'kind' => 'freezer']);
        Item::create(['location_id' => $location->id, 'name' => 'Peas', 'quantity' => 900, 'unit' => 'g']);

        $this->deleteJson("/api/locations/{$location->id}")->assertConflict()->assertJsonPath('message', 'This location still holds 1 item. Move or delete them first.');
    }

    public function test_a_missing_item_answers_the_documented_404(): void
    {
        $this->getJson('/api/items/999')->assertNotFound()->assertExactJson(['message' => 'Nothing exists at this address. Check the ID.']);
    }
}
