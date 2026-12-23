<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConsumeItemRequest;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Http\Resources\ItemResource;
use App\Models\Item;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use OpenApi\Annotations as OA;

class ItemController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/items",
     *     operationId="listItems",
     *     tags={"Items"},
     *     summary="List items",
     *     description="Items in name order, a page at a time. With `expiring_within`, only items with a best-before date in that many days or fewer, soonest first, including any already past their date.",
     *     @OA\Parameter(name="location", in="query", required=false, description="Only items kept in the location with this ID.", @OA\Schema(type="integer"), example=2),
     *     @OA\Parameter(name="expiring_within", in="query", required=false, description="Only items to use within this many days.", @OA\Schema(type="integer", minimum=0, maximum=365), example=7),
     *     @OA\Parameter(name="per_page", in="query", required=false, description="How many items in a page.", @OA\Schema(type="integer", minimum=1, maximum=100, default=25)),
     *     @OA\Parameter(name="page", in="query", required=false, description="Which page.", @OA\Schema(type="integer", minimum=1, default=1)),
     *     @OA\Response(response=200, description="A page of items.", @OA\JsonContent(ref="#/components/schemas/ItemPage")),
     *     @OA\Response(response=422, ref="#/components/responses/Invalid")
     * )
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'location' => ['sometimes', 'integer'],
            'expiring_within' => ['sometimes', 'integer', 'min:0', 'max:365'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        $items = Item::with('location')
            ->when(isset($filters['location']), fn ($query) => $query->where('location_id', $filters['location']))
            ->when(isset($filters['expiring_within']), fn ($query) => $query
                ->whereNotNull('best_before')
                ->whereDate('best_before', '<=', now()->addDays((int) $filters['expiring_within']))
                ->orderBy('best_before'))
            ->orderBy('name')
            ->paginate($filters['per_page'] ?? 25)
            ->withQueryString();

        return ItemResource::collection($items);
    }

    /**
     * @OA\Post(
     *     path="/api/items",
     *     operationId="createItem",
     *     tags={"Items"},
     *     summary="Create an item",
     *     description="Adds food to a location. Adding the same food twice makes two items: Larder does not merge them.",
     *     @OA\RequestBody(required=true, @OA\JsonContent(ref="#/components/schemas/NewItem")),
     *     @OA\Response(
     *         response=201,
     *         description="The item was created.",
     *         @OA\JsonContent(required={"data"}, @OA\Property(property="data", ref="#/components/schemas/Item"))
     *     ),
     *     @OA\Response(response=422, ref="#/components/responses/Invalid")
     * )
     */
    public function store(StoreItemRequest $request): JsonResponse
    {
        $item = Item::create($request->validated())->load('location');

        return (new ItemResource($item))->response()->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * @OA\Get(
     *     path="/api/items/{item}",
     *     operationId="getItem",
     *     tags={"Items"},
     *     summary="Get an item",
     *     @OA\Parameter(name="item", in="path", required=true, description="The item's ID.", @OA\Schema(type="integer"), example=3),
     *     @OA\Response(
     *         response=200,
     *         description="The item.",
     *         @OA\JsonContent(required={"data"}, @OA\Property(property="data", ref="#/components/schemas/Item"))
     *     ),
     *     @OA\Response(response=404, ref="#/components/responses/NotFound")
     * )
     */
    public function show(Item $item): ItemResource
    {
        return new ItemResource($item->load('location'));
    }

    /**
     * @OA\Patch(
     *     path="/api/items/{item}",
     *     operationId="updateItem",
     *     tags={"Items"},
     *     summary="Update an item",
     *     description="Changes the fields you send and leaves the rest alone. To move an item, send a new `location_id`.",
     *     @OA\Parameter(name="item", in="path", required=true, description="The item's ID.", @OA\Schema(type="integer"), example=3),
     *     @OA\RequestBody(required=true, @OA\JsonContent(ref="#/components/schemas/ItemChanges")),
     *     @OA\Response(
     *         response=200,
     *         description="The item, as it is now.",
     *         @OA\JsonContent(required={"data"}, @OA\Property(property="data", ref="#/components/schemas/Item"))
     *     ),
     *     @OA\Response(response=404, ref="#/components/responses/NotFound"),
     *     @OA\Response(response=422, ref="#/components/responses/Invalid")
     * )
     */
    public function update(UpdateItemRequest $request, Item $item): ItemResource
    {
        $item->update($request->validated());

        return new ItemResource($item->load('location'));
    }

    /**
     * @OA\Delete(
     *     path="/api/items/{item}",
     *     operationId="deleteItem",
     *     tags={"Items"},
     *     summary="Delete an item",
     *     description="Removes the item for good. To record that it has run out but keep it on the shopping list, set its quantity to 0 instead.",
     *     @OA\Parameter(name="item", in="path", required=true, description="The item's ID.", @OA\Schema(type="integer"), example=3),
     *     @OA\Response(response=204, description="The item was deleted."),
     *     @OA\Response(response=404, ref="#/components/responses/NotFound")
     * )
     */
    public function destroy(Item $item): Response
    {
        $item->delete();

        return response()->noContent();
    }

    /**
     * @OA\Post(
     *     path="/api/items/{item}/consume",
     *     operationId="consumeItem",
     *     tags={"Items"},
     *     summary="Use some of an item",
     *     description="Takes `amount` off the item's quantity. An item that reaches 0 stays, and appears on the shopping list.",
     *     @OA\Parameter(name="item", in="path", required=true, description="The item's ID.", @OA\Schema(type="integer"), example=3),
     *     @OA\RequestBody(required=true, @OA\JsonContent(ref="#/components/schemas/Consumption")),
     *     @OA\Response(
     *         response=200,
     *         description="The item, with what is left.",
     *         @OA\JsonContent(required={"data"}, @OA\Property(property="data", ref="#/components/schemas/Item"))
     *     ),
     *     @OA\Response(response=404, ref="#/components/responses/NotFound"),
     *     @OA\Response(response=422, ref="#/components/responses/Invalid")
     * )
     */
    public function consume(ConsumeItemRequest $request, Item $item): ItemResource
    {
        $amount = (float) $request->validated('amount');
        $left = (float) $item->quantity;

        if ($amount > $left) {
            throw ValidationException::withMessages([
                'amount' => "Only {$left} {$item->unit} is left, so {$amount} {$item->unit} cannot be used.",
            ]);
        }

        $item->update(['quantity' => $left - $amount]);

        return new ItemResource($item->load('location'));
    }

    /**
     * @OA\Get(
     *     path="/api/shopping-list",
     *     operationId="getShoppingList",
     *     tags={"Shopping list"},
     *     summary="Get the shopping list",
     *     description="Every item whose quantity is 0, in name order. An item leaves the list when its quantity goes above 0 or it is deleted.",
     *     @OA\Response(
     *         response=200,
     *         description="The items that have run out.",
     *         @OA\JsonContent(
     *             required={"data"},
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Item"))
     *         )
     *     )
     * )
     */
    public function shoppingList(): AnonymousResourceCollection
    {
        return ItemResource::collection(Item::with('location')->where('quantity', 0)->orderBy('name')->get());
    }
}
