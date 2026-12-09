<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\AuxiliaryApiController;
use App\Http\Controllers\Api\PublicTrackApiController;
use App\Http\Controllers\Api\ShipmentApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CargoTrace Global REST API Routes (Laravel Sanctum)
|--------------------------------------------------------------------------
*/

// Authentication (Rate limited to 5 requests per minute)
Route::middleware('throttle:5,1')->group(function () {
    Route::post('/login', [AuthApiController::class, 'login']);
    Route::post('/register', [AuthApiController::class, 'register']);
});

// Public tracking endpoints (Rate limited to 60 requests per minute)
Route::middleware('throttle:60,1')->group(function () {
    Route::get('/track/{token}', [PublicTrackApiController::class, 'showByToken']);
    Route::get('/track-ref/{reference}', [PublicTrackApiController::class, 'showByReference']);
});

// Public news feed & interactive map telemetry
Route::get('/news', [AuxiliaryApiController::class, 'news']);
Route::get('/map/shipments', [AuxiliaryApiController::class, 'mapShipments']);
Route::get('/map/country/{code}', [AuxiliaryApiController::class, 'countryProfile']);
Route::get('/map/compare-routes', [AuxiliaryApiController::class, 'compareRoutes']);
Route::get('/map/chokepoints', [AuxiliaryApiController::class, 'chokepoints']);
Route::get('/weather', [AuxiliaryApiController::class, 'weather']);
Route::get('/geocoding', [AuxiliaryApiController::class, 'geocoding']);

// Authenticated routes (Sanctum protected)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthApiController::class, 'user']);
    Route::post('/logout', [AuthApiController::class, 'logout']);

    // Shipments CRUD & Operations
    Route::apiResource('shipments', ShipmentApiController::class);
    Route::get('/shipments/{shipment}/tracking', [ShipmentApiController::class, 'listTracking']);
    Route::post('/shipments/{shipment}/tracking', [ShipmentApiController::class, 'recordTracking']);
    Route::get('/shipments/{shipment}/exceptions', [ShipmentApiController::class, 'listExceptions']);
    Route::post('/shipments/{shipment}/exceptions', [ShipmentApiController::class, 'raiseException']);
    Route::patch('/exceptions/{exception}', [ShipmentApiController::class, 'updateException']);
    Route::put('/exceptions/{exception}/resolve', [ShipmentApiController::class, 'resolveException']);

    // Share token management (staff only via policy)
    Route::post('/shipments/{shipment}/share', [ShipmentApiController::class, 'shareToken']);
    Route::delete('/shipments/{shipment}/share', [ShipmentApiController::class, 'revokeToken']);

    // Master data & Utilities
    Route::get('/carriers', [AuxiliaryApiController::class, 'carriers']);
    Route::post('/carriers', [AuxiliaryApiController::class, 'storeCarrier']);
    Route::get('/locations', [AuxiliaryApiController::class, 'locations']);
    Route::post('/locations', [AuxiliaryApiController::class, 'storeLocation']);
    Route::get('/weather', [AuxiliaryApiController::class, 'weather']);
    Route::get('/geocoding', [AuxiliaryApiController::class, 'geocoding']);
    Route::get('/audit-logs', [AuxiliaryApiController::class, 'auditLogs']);
    Route::get('/co2-analysis/{id}', [AuxiliaryApiController::class, 'co2Analysis']);
});
