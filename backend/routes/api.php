<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\QrCodeController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:login');
Route::get('/q/{token}', [QrCodeController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/q/{token}/claim', [QrCodeController::class, 'claim']);
    Route::post('/qr-batches', [QrCodeController::class, 'createBatch']);
    Route::get('/qr-batches', [QrCodeController::class, 'batches']);
    Route::get('/qr-batches/{batch_code}', [QrCodeController::class, 'batch']);
    Route::post('/qr-codes/{qrCode}/revoke', [QrCodeController::class, 'revoke']);

    Route::apiResource('items', ItemController::class)
        ->only(['index', 'store', 'show', 'update', 'destroy']);
    Route::patch('/items/{item}/status', [ItemController::class, 'updateStatus']);
    Route::patch('/items/{item}/visibility', [ItemController::class, 'updateVisibility']);
});
