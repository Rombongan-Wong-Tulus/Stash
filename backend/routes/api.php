<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:login');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::apiResource('items', ItemController::class)
        ->only(['index', 'store', 'show', 'update', 'destroy']);
    Route::patch('/items/{item}/status', [ItemController::class, 'updateStatus']);
    Route::patch('/items/{item}/visibility', [ItemController::class, 'updateVisibility']);
});
