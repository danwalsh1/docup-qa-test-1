<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLocationRequest;
use App\Http\Resources\LocationResource;
use App\Models\Location;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use OpenApi\Annotations as OA;

class LocationController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/locations",
     *     operationId="listLocations",
     *     tags={"Locations"},
     *     summary="List locations",
     *     description="Every location, in name order, with how many items each one holds.",
     *     @OA\Response(
     *         response=200,
     *         description="The locations.",
     *         @OA\JsonContent(
     *             required={"data"},
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Location"))
     *         )
     *     )
     * )
     */
    public function index(): AnonymousResourceCollection
    {
        return LocationResource::collection(Location::withCount('items')->orderBy('name')->get());
    }

    /**
     * @OA\Post(
     *     path="/api/locations",
     *     operationId="createLocation",
     *     tags={"Locations"},
     *     summary="Create a location",
     *     description="Adds a place to keep food. Its name must not already be in use.",
     *     @OA\RequestBody(required=true, @OA\JsonContent(ref="#/components/schemas/NewLocation")),
     *     @OA\Response(
     *         response=201,
     *         description="The location was created.",
     *         @OA\JsonContent(required={"data"}, @OA\Property(property="data", ref="#/components/schemas/Location"))
     *     ),
     *     @OA\Response(response=422, ref="#/components/responses/Invalid")
     * )
     */
    public function store(StoreLocationRequest $request): JsonResponse
    {
        $location = Location::create($request->validated());

        return (new LocationResource($location))->response()->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * @OA\Delete(
     *     path="/api/locations/{location}",
     *     operationId="deleteLocation",
     *     tags={"Locations"},
     *     summary="Delete a location",
     *     description="Removes an empty location. A location that still holds items, even ones that have run out, cannot be deleted: move or delete its items first.",
     *     @OA\Parameter(name="location", in="path", required=true, description="The location's ID.", @OA\Schema(type="integer"), example=3),
     *     @OA\Response(response=204, description="The location was deleted."),
     *     @OA\Response(response=404, ref="#/components/responses/NotFound"),
     *     @OA\Response(
     *         response=409,
     *         description="The location still holds items. Nothing was deleted.",
     *         @OA\JsonContent(ref="#/components/schemas/Error")
     *     )
     * )
     */
    public function destroy(Location $location): Response
    {
        $count = $location->items()->count();

        $items = $count === 1 ? 'item' : 'items';

        abort_if($count > 0, Response::HTTP_CONFLICT, "This location still holds {$count} {$items}. Move or delete them first.");

        $location->delete();

        return response()->noContent();
    }
}
