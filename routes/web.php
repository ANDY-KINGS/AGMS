<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ServiceChecklistController;
use App\Http\Controllers\RepairController;
use App\Http\Controllers\PartController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Payment\PaymentController as NewPaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public Routes
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Authentication Routes (Laravel Breeze)
require __DIR__.'/auth.php';

// M-Pesa Diagnostic Route
Route::get('/mpesa/test-oauth', function() {
    $service = new \App\Services\MpesaService();
    return $service->getAccessToken() ?: 'Failed. Check logs.';
});

// M-Pesa Callback Route — CSRF exempt (Safaricom cannot send a CSRF token)
Route::post('/api/mpesa/callback', [App\Http\Controllers\Payment\MpesaCallbackController::class, 'callback'])
     ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class])
     ->name('mpesa.callback');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Customer Routes
    Route::prefix('customers')->name('customers.')->group(function () {
        Route::get('/', [CustomerController::class, 'index'])->name('index');
        Route::get('/create', [CustomerController::class, 'create'])->name('create');
        Route::post('/', [CustomerController::class, 'store'])->name('store');
        Route::get('/search', [CustomerController::class, 'search'])->name('search');
        Route::get('/{customer}/vehicles', [CustomerController::class, 'getCustomerWithVehicles'])->name('vehicles');
        Route::get('/{customer}', [CustomerController::class, 'show'])->name('show');
        Route::get('/{customer}/edit', [CustomerController::class, 'edit'])->name('edit');
        Route::put('/{customer}', [CustomerController::class, 'update'])->name('update');
        Route::delete('/{customer}', [CustomerController::class, 'destroy'])->name('destroy');
    });
    
    // Vehicle Routes
    Route::prefix('vehicles')->name('vehicles.')->group(function () {
        Route::get('/', [VehicleController::class, 'index'])->name('index');
        Route::get('/create', [VehicleController::class, 'create'])->name('create');
        Route::post('/', [VehicleController::class, 'store'])->name('store');
        Route::get('/search', [VehicleController::class, 'search'])->name('search');
        Route::get('/{vehicle}', [VehicleController::class, 'show'])->name('show');
        Route::get('/{vehicle}/edit', [VehicleController::class, 'edit'])->name('edit');
        Route::put('/{vehicle}', [VehicleController::class, 'update'])->name('update');
        Route::delete('/{vehicle}', [VehicleController::class, 'destroy'])->name('destroy');
        Route::get('/{vehicle}/service-history', [VehicleController::class, 'serviceHistory'])->name('service-history');
    });
    
    // Service Routes
    Route::prefix('services')->name('services.')->group(function () {
        Route::get('/', [ServiceController::class, 'index'])->name('index');
        Route::get('/create', [ServiceController::class, 'create'])->name('create');
        Route::post('/', [ServiceController::class, 'store'])->name('store');
        Route::get('/returning-customer', [ServiceController::class, 'returningCustomer'])->name('returning-customer');
        Route::get('/{service}', [ServiceController::class, 'show'])->name('show');
        Route::get('/{service}/edit', [ServiceController::class, 'edit'])->name('edit');
        Route::put('/{service}', [ServiceController::class, 'update'])->name('update');
        Route::delete('/{service}', [ServiceController::class, 'destroy'])->name('destroy');
        Route::patch('/{service}/close', [ServiceController::class, 'close'])->name('close');
        Route::get('/{service}/print-checklist', [ServiceController::class, 'printChecklist'])->name('print-checklist');
        Route::get('/{service}/print-report', [ServiceController::class, 'printReport'])->name('print-report');
    });
    
    // Service Checklist Routes
    Route::prefix('services/{service}/checklist')->name('checklists.')->group(function () {
        Route::get('/', [ServiceChecklistController::class, 'show'])->name('show');
        Route::get('/edit', [ServiceChecklistController::class, 'edit'])->name('edit');
        Route::put('/', [ServiceChecklistController::class, 'update'])->name('update');
        Route::get('/print', [ServiceChecklistController::class, 'print'])->name('print');
        Route::get('/status', [ServiceChecklistController::class, 'getStatus'])->name('status');
    });
    
    // Repair Routes
    Route::prefix('services/{service}/repairs')->name('repairs.')->group(function () {
        Route::get('/', [RepairController::class, 'index'])->name('index');
        Route::get('/create', [RepairController::class, 'create'])->name('create');
        Route::post('/', [RepairController::class, 'store'])->name('store');
        Route::get('/{repair}', [RepairController::class, 'show'])->name('show');
        Route::get('/{repair}/edit', [RepairController::class, 'edit'])->name('edit');
        Route::put('/{repair}', [RepairController::class, 'update'])->name('update');
        Route::delete('/{repair}', [RepairController::class, 'destroy'])->name('destroy');
    });
    
    // Part Routes
    Route::prefix('services/{service}/parts')->name('parts.')->group(function () {
        Route::get('/', [PartController::class, 'index'])->name('index');
        Route::get('/create', [PartController::class, 'create'])->name('create');
        Route::post('/', [PartController::class, 'store'])->name('store');
        Route::get('/{part}', [PartController::class, 'show'])->name('show');
        Route::get('/{part}/edit', [PartController::class, 'edit'])->name('edit');
        Route::put('/{part}', [PartController::class, 'update'])->name('update');
        Route::delete('/{part}', [PartController::class, 'destroy'])->name('destroy');
        Route::get('/summary', [PartController::class, 'summary'])->name('summary');
    });
    
    // Payment Routes
    Route::prefix('services/{service}/payments')->name('payments.')->group(function () {
        Route::get('/', [PaymentController::class, 'index'])->name('index');
        Route::post('/', [PaymentController::class, 'store'])->name('store');
        Route::get('/{payment}', [PaymentController::class, 'show'])->name('show');
        Route::get('/{payment}/edit', [PaymentController::class, 'edit'])->name('edit');
        Route::put('/{payment}', [PaymentController::class, 'update'])->name('update');
        Route::delete('/{payment}', [PaymentController::class, 'destroy'])->name('destroy');
        Route::get('/history', [PaymentController::class, 'history'])->name('history');
    });
    
    // All Payments Route
    Route::get('/payments', [PaymentController::class, 'allPayments'])->name('payments.all');

    // ── New Payment Flow Routes ────────────────────────────────────────────────
    // Payment screen for a service
    Route::get('/services/{service}/pay',              [NewPaymentController::class, 'show'])->name('payments.show');
    // Cash payment
    Route::post('/services/{service}/pay/cash',        [NewPaymentController::class, 'payCash'])->name('payments.pay.cash');
    // M-Pesa STK push
    Route::post('/services/{service}/pay/mpesa',       [NewPaymentController::class, 'initiateMpesa'])->name('payments.pay.mpesa');
    // M-Pesa pending/polling screen
    Route::get('/payments/{payment}/mpesa-pending',    [NewPaymentController::class, 'mpesaPending'])->name('payments.mpesa.pending');
    // AJAX poll endpoint
    Route::get('/payments/{payment}/mpesa-status',     [NewPaymentController::class, 'pollMpesaStatus'])->name('payments.mpesa.status');
    // Manual M-Pesa reference confirmation
    Route::post('/payments/{payment}/mpesa-confirm',   [NewPaymentController::class, 'confirmMpesa'])->name('payments.mpesa.confirm');
    // Receipt page
    Route::get('/payments/{payment}/receipt',          [NewPaymentController::class, 'receipt'])->name('payments.receipt');
    // Admin payment history
    Route::get('/payments/history',                    [NewPaymentController::class, 'index'])->name('payments.index');
    
    // Report Routes
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/services', [ReportController::class, 'services'])->name('services');
        Route::get('/revenue', [ReportController::class, 'revenue'])->name('revenue');
        Route::get('/vehicles', [ReportController::class, 'vehicles'])->name('vehicles');
        Route::get('/summary', [ReportController::class, 'summary'])->name('summary');
    });
    
});

// Admin-only Routes
Route::middleware(['auth', 'admin'])->group(function () {
    // User management routes can be added here
});
