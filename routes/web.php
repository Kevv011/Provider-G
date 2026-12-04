<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrganizationalUnitController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchasePlanController;
use App\Http\Controllers\PurchasePlanItemController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    // Permisos definidos en cada controlador (HasMiddleware).
    Route::resource('organizational-units', OrganizationalUnitController::class)->except('show');
    Route::resource('products', ProductController::class)->except('show');

    // Acceso a planes controlado por PurchasePlanPolicy.
    Route::resource('purchase-plans', PurchasePlanController::class)->except(['edit', 'update']);
    Route::resource('purchase-plans.items', PurchasePlanItemController::class)
        ->only(['store', 'update', 'destroy'])
        ->scoped();
});

require __DIR__.'/settings.php';
