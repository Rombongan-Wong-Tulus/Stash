<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ChangeRequestController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\QrCodeController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:login');
Route::get('/q/{token}', [QrCodeController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::apiResource('divisions', DivisionController::class)
        ->parameters(['divisions' => 'division'])
        ->except(['create', 'edit']);
    Route::apiResource('categories', CategoryController::class)->except(['create', 'edit']);
    Route::apiResource('users', UserManagementController::class)->parameters(['users' => 'target'])->except(['create', 'edit']);
    Route::post('/users/{target}/division', [UserManagementController::class, 'moveDivision']);
    Route::get('/audit-logs', [AuditLogController::class, 'index']);
    Route::get('/change-requests', [ChangeRequestController::class, 'index']);
    Route::post('/change-requests/{changeRequest}/approve', [ChangeRequestController::class, 'approve']);
    Route::post('/change-requests/{changeRequest}/reject', [ChangeRequestController::class, 'reject']);
    Route::post('/change-requests/{changeRequest}/cancel', [ChangeRequestController::class, 'cancel']);
    Route::post('/q/{token}/claim', [QrCodeController::class, 'claim']);
    Route::post('/qr-batches', [QrCodeController::class, 'createBatch']);
    Route::get('/qr-batches', [QrCodeController::class, 'batches']);
    Route::get('/qr-batches/{batch_code}', [QrCodeController::class, 'batch']);
    Route::post('/qr-codes/{qrCode}/revoke', [QrCodeController::class, 'revoke']);

    Route::apiResource('items', ItemController::class)
        ->only(['index', 'store', 'show', 'update', 'destroy']);
    Route::patch('/items/{item}/status', [ItemController::class, 'updateStatus']);
    Route::patch('/items/{item}/visibility', [ItemController::class, 'updateVisibility']);
    Route::post('/items/{item}/change-requests', [ChangeRequestController::class, 'store']);
    Route::post('/items/{item}/move-division', [ItemController::class, 'moveDivision']);
});
