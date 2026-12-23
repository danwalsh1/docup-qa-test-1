<?php

namespace App\OpenApi;

use OpenApi\Annotations as OA;

/**
 * The parts of the OpenAPI description that belong to no single endpoint.
 *
 * Nothing here runs. `composer openapi` reads these doc comments, and the ones
 * on the controllers and resources, and writes openapi/larder.yaml from them.
 * Change the comments, not the YAML file: the file is overwritten every time.
 *
 * @OA\Info(
 *     title="Larder API",
 *     version="1.0.0",
 *     description="Larder keeps track of the food in your home: what you have, where it is kept, and when to use it by. Every request and response body is JSON: send `Accept: application/json` with every request, so that errors come back as JSON too. Larder runs on your own network and has no sign-in, so anyone who can reach it can change it. Do not expose it to the internet.",
 *     @OA\License(name="MIT", identifier="MIT")
 * )
 *
 * @OA\Server(url="http://localhost:8000", description="Larder running on your own computer")
 *
 * No sign-in, stated rather than left out: one empty requirement means "anyone may call this".
 * @OA\OpenApi(security={{}})
 *
 * @OA\Tag(name="Locations", description="Where food is kept: a cupboard, a fridge or a freezer.")
 * @OA\Tag(name="Items", description="The food itself: how much there is, where it is, and when to use it by.")
 * @OA\Tag(name="Shopping list", description="What has run out.")
 *
 * @OA\Schema(
 *     schema="Error",
 *     title="Error",
 *     description="What went wrong, in a sentence you can show to a person.",
 *     required={"message"},
 *     @OA\Property(property="message", type="string", example="This location still holds 3 items. Move or delete them first.")
 * )
 *
 * @OA\Schema(
 *     schema="ValidationError",
 *     title="Validation error",
 *     description="The request was understood, but one or more fields were wrong. `errors` lists each field with what is wrong with it.",
 *     required={"message", "errors"},
 *     @OA\Property(property="message", type="string", example="The selected unit is invalid."),
 *     @OA\Property(
 *         property="errors",
 *         type="object",
 *         description="Each field that was wrong, with one or more messages.",
 *         additionalProperties=@OA\AdditionalProperties(type="array", @OA\Items(type="string")),
 *         example={"unit": {"The selected unit is invalid."}}
 *     )
 * )
 *
 * @OA\Response(
 *     response="NotFound",
 *     description="Nothing exists at this address. The item or location was deleted, or the ID is wrong.",
 *     @OA\JsonContent(ref="#/components/schemas/Error")
 * )
 *
 * @OA\Response(
 *     response="Invalid",
 *     description="A field is missing or wrong. Nothing was changed. Correct the fields listed in `errors` and send the request again.",
 *     @OA\JsonContent(ref="#/components/schemas/ValidationError")
 * )
 */
final class LarderApi
{
}
