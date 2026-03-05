<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware(['auth'])->group(function (): void {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('products', ProductController::class)->only(['index', 'create', 'store']);
    Route::resource('customers', CustomerController::class)->only(['index', 'create', 'store']);
    Route::resource('orders', OrderController::class)->only(['index', 'create', 'store', 'show']);

    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('/orders/{order}/payments/create', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/daily-sales/pdf', [ReportController::class, 'exportDailySalesPdf'])->name('reports.daily-sales.pdf');
});
