<?php

use App\Http\Controllers\Web\AdminUserController;
use App\Http\Controllers\Web\AuthWebController;
use App\Http\Controllers\Web\CalculatorWebController;
use App\Http\Controllers\Web\DashboardWebController;
use App\Http\Controllers\Web\DemoArtifactWebController;
use App\Http\Controllers\Web\DocumentWebController;
use App\Http\Controllers\Web\LocaleController;
use App\Http\Controllers\Web\NewsWebController;
use App\Http\Controllers\Web\OperatorOrderController;
use App\Http\Controllers\Web\OperatorProductController;
use App\Http\Controllers\Web\OrderWebController;
use App\Http\Controllers\Web\ProductWebController;
use App\Http\Controllers\Web\CartWebController;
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
Route::get('/register', [AuthWebController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthWebController::class, 'register'])->middleware('throttle:5,1');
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

// Public Landing Page & Export Product Catalog Preview
Route::get('/', [\App\Http\Controllers\Web\LandingWebController::class, 'index'])->name('home');
Route::get('/landing', [\App\Http\Controllers\Web\LandingWebController::class, 'index'])->name('landing');
Route::get('/products', [ProductWebController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductWebController::class, 'show'])->name('products.show');

// Authenticated Application Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardWebController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/shipments-data', [DashboardWebController::class, 'shipmentsData'])->name('dashboard.shipments-data');
    Route::get('/reports', [\App\Http\Controllers\Web\ReportWebController::class, 'index'])->name('reports.index');
    Route::get('/notifications', [\App\Http\Controllers\Web\NotificationWebController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [\App\Http\Controllers\Web\NotificationWebController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [\App\Http\Controllers\Web\NotificationWebController::class, 'markAllRead'])->name('notifications.read-all');

    // Shipments
    Route::get('/shipments', [ShipmentWebController::class, 'index'])->name('shipments.index');
    Route::get('/shipments/create', [ShipmentWebController::class, 'create'])->name('shipments.create');
    Route::post('/shipments', [ShipmentWebController::class, 'store'])->name('shipments.store');
    Route::get('/shipments/{shipment}', [ShipmentWebController::class, 'show'])->name('shipments.show');
    Route::post('/shipments/{shipment}/tracking', [ShipmentWebController::class, 'recordTracking'])->name('shipments.tracking');
    Route::post('/shipments/{shipment}/share', [ShipmentWebController::class, 'shareToken'])->name('shipments.share');
    Route::post('/shipments/{shipment}/revoke', [ShipmentWebController::class, 'revokeToken'])->name('shipments.revoke');

    // Export Documents & Customs Clearance (Simulated)
    Route::get('/shipments/{shipment}/documents/invoice', [DocumentWebController::class, 'invoice'])->name('documents.invoice');
    Route::get('/shipments/{shipment}/documents/packing-list', [DocumentWebController::class, 'packingList'])->name('documents.packing-list');
    Route::get('/shipments/{shipment}/documents/bill-of-lading', [DocumentWebController::class, 'billOfLading'])->name('documents.bill-of-lading');
    Route::get('/shipments/{shipment}/documents/customs-checklist', [DocumentWebController::class, 'customsChecklist'])->name('documents.customs-checklist');

    // News & Viral Intelligence (Login required before accessing)
    Route::get('/news', [NewsWebController::class, 'index'])->name('news.index');
    Route::get('/news/trending', [NewsWebController::class, 'trending'])->name('news.trending');
    Route::get('/news/read/{newsItem}', [NewsWebController::class, 'show'])->name('news.show');
    Route::get('/news/poll', [NewsWebController::class, 'pollLatest'])->name('news.poll');
    Route::post('/news/refresh', [NewsWebController::class, 'refresh'])->middleware('throttle:10,1')->name('news.refresh');

    // Global Freight & Incoterms Calculator
    Route::get('/calculator', [CalculatorWebController::class, 'index'])->name('calculator.index');

    Route::get('/cart', [CartWebController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartWebController::class, 'add'])->name('cart.add');
    Route::patch('/cart/items/{cartItem}', [CartWebController::class, 'update'])->name('cart.update');
    Route::delete('/cart/items/{cartItem}', [CartWebController::class, 'remove'])->name('cart.remove');

    Route::get('/orders', [OrderWebController::class, 'index'])->name('orders.index');
    Route::post('/checkout', [OrderWebController::class, 'checkout'])->name('checkout.store');
    Route::post('/orders/quote', [OrderWebController::class, 'requestQuote'])->name('orders.quote');
    Route::get('/orders/{order}', [OrderWebController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/print', [OrderWebController::class, 'printOrder'])->name('orders.print');
    Route::get('/orders/{order}/payment-receipt', [OrderWebController::class, 'printPayment'])->name('orders.payment-receipt');
    Route::post('/orders/{order}/respond-quote', [OrderWebController::class, 'respondQuote'])->name('orders.respond-quote');
    Route::post('/orders/{order}/confirm-payment', [OrderWebController::class, 'confirmPayment'])->name('orders.confirm-payment');

    // Operator Commerce Management
    Route::prefix('operator')->name('operator.')->group(function () {
        Route::get('/products', [OperatorProductController::class, 'index'])->name('products.index');
        Route::post('/products', [OperatorProductController::class, 'store'])->name('products.store');
        Route::put('/products/{product}', [OperatorProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [OperatorProductController::class, 'destroy'])->name('products.destroy');

        Route::get('/orders', [OperatorOrderController::class, 'index'])->name('orders.index');
        Route::post('/orders/{order}/send-quote', [OperatorOrderController::class, 'sendQuote'])->name('orders.send-quote');
        Route::post('/orders/{order}/verify-payment', [OperatorOrderController::class, 'verifyPayment'])->name('orders.verify-payment');
        Route::patch('/orders/{order}/status', [OperatorOrderController::class, 'updateStatus'])->name('orders.status');
        Route::post('/orders/{order}/create-shipment', [OperatorOrderController::class, 'createShipment'])->name('orders.create-shipment');
    });

    // Admin User, Master Data & Audit Log Management
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
        Route::patch('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.role');
        Route::get('/audit-logs', [\App\Http\Controllers\Web\AdminMasterDataController::class, 'auditLogs'])->name('audit-logs');
        Route::get('/master-data', [\App\Http\Controllers\Web\AdminMasterDataController::class, 'masterData'])->name('master-data');
        Route::post('/carriers', [\App\Http\Controllers\Web\AdminMasterDataController::class, 'storeCarrier'])->name('carriers.store');
        Route::post('/locations', [\App\Http\Controllers\Web\AdminMasterDataController::class, 'storeLocation'])->name('locations.store');
    });
});
