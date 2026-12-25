<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\DiningTableController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SellerDashboardController;
use App\Http\Controllers\SellerOrderController;
use App\Http\Controllers\ToppingController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

// POV PEMBELI (SCAN QR CODE DINE-IN & TAKE-AWAY — TANPA LOGIN)
Route::get('/', [CustomerOrderController::class, 'landingQr'])->name('qr.hub');
Route::get('/order/{table:slug}', [CustomerOrderController::class, 'menu'])->name('order.menu');
Route::post('/order/{table:slug}/cart', [CustomerOrderController::class, 'addToCart'])->name('order.cart.add');
Route::delete('/order/{table:slug}/cart/{index}', [CustomerOrderController::class, 'removeFromCart'])->name('order.cart.remove');
Route::post('/order/{table:slug}/checkout', [CustomerOrderController::class, 'checkout'])->name('order.checkout');
Route::get('/order-status/{order:order_code}', [CustomerOrderController::class, 'status'])->name('order.status');

// AUTENTIKASI PENJUAL (OWNER & STAFF)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// POV PENJUAL (WAJIB LOGIN)
Route::middleware(['auth'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('/dashboard', [SellerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/orders', [SellerOrderController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{order}/status', [SellerOrderController::class, 'updateStatus'])->name('orders.status');

    Route::middleware([RoleMiddleware::class . ':owner'])->group(function () {
        Route::resource('products', ProductController::class)->except(['create', 'show', 'edit']);
        Route::resource('toppings', ToppingController::class)->except(['create', 'show', 'edit']);
        Route::get('/tables', [DiningTableController::class, 'index'])->name('tables.index');
        Route::post('/tables', [DiningTableController::class, 'store'])->name('tables.store');
        Route::patch('/tables/{table}/toggle', [DiningTableController::class, 'toggle'])->name('tables.toggle');
        Route::delete('/tables/{table}', [DiningTableController::class, 'destroy'])->name('tables.destroy');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export-csv', [ReportController::class, 'exportCsv'])->name('reports.csv');
    });
});
