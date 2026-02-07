<?php

use App\Http\Controllers\GISMapController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    
    // Get all network data
    Route::get('/gis/data', [GISMapController::class, 'getData']);
    
    // Get specific node details
    Route::get('/gis/server/{id}', [GISMapController::class, 'getServer']);
    Route::get('/gis/odp/{id}', [GISMapController::class, 'getODP']);
    Route::get('/gis/customer/{id}', [GISMapController::class, 'getCustomer']);
    
    // Update node status
    Route::patch('/gis/server/{id}/status', [GISMapController::class, 'updateServerStatus']);
    Route::patch('/gis/odp/{id}/status', [GISMapController::class, 'updateODPStatus']);
    Route::patch('/gis/customer/{id}/status', [GISMapController::class, 'updateCustomerStatus']);
    
    // Search
    Route::get('/gis/search', [GISMapController::class, 'search']);
    
    // Statistics
    Route::get('/gis/statistics', [GISMapController::class, 'getStatistics']);
    
    // Export
    Route::get('/gis/export', [GISMapController::class, 'export']);
});
