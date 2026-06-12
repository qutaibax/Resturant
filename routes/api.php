<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RestaurantController;
use App\Http\Controllers\TypeController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Create restaurant
Route::post('/create', [RestaurantController::class, 'store']);

// Read restaurants (index & show)
Route::get('/', [RestaurantController::class, 'index']);
Route::get('/restaurants/{id}', [RestaurantController::class, 'show']);

// Update restaurant (PUT/PATCH)
Route::match(['put', 'patch'], '/restaurants/{id}', [RestaurantController::class, 'update']);

// Delete restaurant
Route::delete('/restaurants/{id}', [RestaurantController::class, 'destroy']);


Route::get('/types', [TypeController::class, 'index']);