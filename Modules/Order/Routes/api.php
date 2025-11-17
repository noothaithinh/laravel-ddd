<?php

use Illuminate\Support\Facades\Route;
use Modules\Order\Interface\API\Controllers\OrderController;

/*
|--------------------------------------------------------------------------
| Order API Routes
|--------------------------------------------------------------------------
*/

Route::prefix('api/v1/orders')->group(function () {
    // Get orders by customer
    Route::get('customer/{customerId}', [OrderController::class, 'index']);
    
    // Get single order
    Route::get('{id}', [OrderController::class, 'show']);
    
    // Create order
    Route::post('', [OrderController::class, 'store']);
    
    // Update order status
    Route::patch('{id}/status', [OrderController::class, 'updateStatus']);
    
    // Convenience endpoints for status changes
    Route::post('{id}/confirm', [OrderController::class, 'confirm']);
    Route::post('{id}/cancel', [OrderController::class, 'cancel']);
    Route::post('{id}/ship', [OrderController::class, 'ship']);
});
