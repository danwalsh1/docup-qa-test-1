<?php

use App\Http\Controllers\Api\ItemController;
use App\Http\Controllers\Api\LocationController;
use Illuminate\Support\Facades\Route;

Route::get('/locations', [LocationController::class, 'index']);
Route::post('/locations', [LocationController::class, 'store']);
Route::delete('/locations/{location}', [LocationController::class, 'destroy']);

Route::get('/items', [ItemController::class, 'index']);
Route::post('/items', [ItemController::class, 'store']);
Route::get('/items/{item}', [ItemController::class, 'show']);
Route::patch('/items/{item}', [ItemController::class, 'update']);
Route::delete('/items/{item}', [ItemController::class, 'destroy']);
Route::post('/items/{item}/consume', [ItemController::class, 'consume']);

Route::get('/shopping-list', [ItemController::class, 'shoppingList']);
