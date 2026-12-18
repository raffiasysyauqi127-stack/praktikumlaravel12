
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\CategoryApiController;

// 1. Endpoint untuk memastikan REST API berjalan
Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'REST API Laravel 12 PWI2 berhasil berjalan!',
    ], 200);
});

// 2. CRUD REST API Products
Route::apiResource('products', ProductApiController::class);

// 3. CRUD REST API Categories
Route::apiResource('categories', CategoryApiController::class);
