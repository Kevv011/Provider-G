<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeliverPurchasePlanController;
use App\Http\Controllers\OrganizationalUnitController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchasePlanController;
use App\Http\Controllers\PurchasePlanItemController;
use App\Http\Controllers\PurchasePlanReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\SubmitPurchasePlanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// App cerrada: la raíz lleva al login (o al dashboard si ya hay sesión).
Route::redirect('/', '/login')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    // Permisos definidos en cada controlador (HasMiddleware).
    Route::resource('organizational-units', OrganizationalUnitController::class)->except('show');
    Route::resource('products', ProductController::class)->except('show');

    // Acceso a planes controlado por PurchasePlanPolicy.
    Route::resource('purchase-plans', PurchasePlanController::class)->except(['edit', 'update']);
    Route::post('purchase-plans/{purchase_plan}/submit', SubmitPurchasePlanController::class)->name('purchase-plans.submit');
    Route::post('purchase-plans/{purchase_plan}/deliver', DeliverPurchasePlanController::class)->name('purchase-plans.deliver');
    Route::resource('purchase-plans.items', PurchasePlanItemController::class)
        ->only(['store', 'update', 'destroy'])
        ->scoped();

    // Reportes: formulario, vista previa y PDF.
    Route::get('reports', [PurchasePlanReportController::class, 'create'])->name('reports.index');
    Route::get('reports/preview', [PurchasePlanReportController::class, 'show'])->name('reports.preview');
    Route::get('reports/pdf', [PurchasePlanReportController::class, 'pdf'])->name('reports.pdf');

    // Administración de accesos.
    Route::resource('users', UserController::class)->except('show');
    Route::resource('roles', RoleController::class)->except('show');
    Route::get('roles/{role}/permissions', [RolePermissionController::class, 'edit'])->name('roles.permissions.edit');
    Route::put('roles/{role}/permissions', [RolePermissionController::class, 'update'])->name('roles.permissions.update');
    Route::resource('permissions', PermissionController::class)->except('show');
});

require __DIR__.'/settings.php';
