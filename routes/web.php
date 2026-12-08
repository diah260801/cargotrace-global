<?php

use App\Http\Controllers\Web\AuthWebController;
use App\Http\Controllers\Web\CalculatorWebController;
use App\Http\Controllers\Web\DashboardWebController;
use App\Http\Controllers\Web\DemoArtifactWebController;
use App\Http\Controllers\Web\DocumentWebController;
use App\Http\Controllers\Web\LocaleController;
use App\Http\Controllers\Web\NewsWebController;
use App\Http\Controllers\Web\PublicTrackWebController;
use App\Http\Controllers\Web\ShipmentWebController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - CargoTrace Global Platform
|--------------------------------------------------------------------------
*/

// Authentication Routes
Route::get('/login', [AuthWebController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthWebController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [AuthWebController::class, 'logout'])->name('logout');

// Locale Switcher
Route::get('/locale/{lang}', [LocaleController::class, 'switch'])->name('locale.switch');

// Interactive 3D Globe & Sea Corridors Map
Route::get('/map', [\App\Http\Controllers\Web\MapWebController::class, 'index'])->name('map.index');
Route::get('/peta-dunia', function () {
    return response()->file(public_path('peta-dunia.html'), ['Content-Type' => 'text/html']);
})->name('map.leaflet');
Route::get('/peta', function () {
    return response()->file(public_path('peta-dunia.html'), ['Content-Type' => 'text/html']);
});

// Standalone Web Demo Artifact
Route::get('/demo', [DemoArtifactWebController::class, 'index'])->name('demo.index');
Route::get('/demo-artifact', [DemoArtifactWebController::class, 'index'])->name('demo.artifact');

// Public Shipment Tracking (Throttled 60/min)
Route::middleware('throttle:60,1')->group(function () {
    Route::get('/track/{token}', [PublicTrackWebController::class, 'show'])->name('public.track');
    Route::get('/track', [PublicTrackWebController::class, 'search'])->name('public.search');
});

// Public Landing Page
Route::get('/', [\App\Http\Controllers\Web\LandingWebController::class, 'index'])->name('home');
Route::get('/landing', [\App\Http\Controllers\Web\LandingWebController::class, 'index'])->name('landing');

// Authenticated Application Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardWebController::class, 'index'])->name('dashboard');

    // Shipments
    Route::get('/shipments', [ShipmentWebController::class, 'index'])->name('shipments.index');
    Route::get('/shipments/create', [ShipmentWebController::class, 'create'])->name('shipments.create');
    Route::post('/shipments', [ShipmentWebController::class, 'store'])->name('shipments.store');
    Route::get('/shipments/{shipment}', [ShipmentWebController::class, 'show'])->name('shipments.show');
    Route::post('/shipments/{shipment}/share', [ShipmentWebController::class, 'shareToken'])->name('shipments.share');
    Route::post('/shipments/{shipment}/revoke', [ShipmentWebController::class, 'revokeToken'])->name('shipments.revoke');

    // Export Documents & Customs Clearance (Simulated)
    Route::get('/shipments/{shipment}/documents/invoice', [DocumentWebController::class, 'invoice'])->name('documents.invoice');
    Route::get('/shipments/{shipment}/documents/packing-list', [DocumentWebController::class, 'packingList'])->name('documents.packing-list');
    Route::get('/shipments/{shipment}/documents/bill-of-lading', [DocumentWebController::class, 'billOfLading'])->name('documents.bill-of-lading');
    Route::get('/shipments/{shipment}/documents/customs-checklist', [DocumentWebController::class, 'customsChecklist'])->name('documents.customs-checklist');

    // Maritime & Trade News
    Route::get('/news', [NewsWebController::class, 'index'])->name('news.index');
    Route::get('/news/trending', [NewsWebController::class, 'trending'])->name('news.trending');
    Route::post('/news/refresh', [NewsWebController::class, 'refresh'])->name('news.refresh');
    Route::get('/news/poll', [NewsWebController::class, 'pollLatest'])->name('news.poll');

    // Global Freight & Incoterms Calculator
    Route::get('/calculator', [CalculatorWebController::class, 'index'])->name('calculator.index');
});
