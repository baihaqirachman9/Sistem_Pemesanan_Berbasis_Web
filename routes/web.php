<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Cashier\DashboardController as CashierDashboardController;
use App\Http\Controllers\Cashier\HistoryController as CashierHistoryController;
use App\Http\Controllers\Cashier\OrderController as CashierOrderController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Customer\ProductController as CustomerProductController;
use App\Http\Controllers\Owner\ActivityLogController;
use App\Http\Controllers\Owner\CashierController;
use App\Http\Controllers\Owner\CategoryController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Owner\ProductController as OwnerProductController;
use App\Http\Controllers\Owner\ReportController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Cashier\ManualOrderController;

Route::get('/', [CustomerProductController::class, 'index'])->name('home');
Route::get('/menu', [CustomerProductController::class, 'index'])->name('menu.index');
Route::get('/menu/{product:slug}', [CustomerProductController::class, 'show'])->name('menu.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/{product}', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart/items/{item}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/items/{item}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/orders/{order}/payment', [CheckoutController::class, 'payment'])->name('orders.payment');
    Route::post('/orders/{order}/payment-proof', [CheckoutController::class, 'uploadProof'])->name('orders.payment-proof');
    Route::get('/orders/{order}/status', [CustomerOrderController::class, 'status'])->name('orders.status');
    Route::get('/orders', [CustomerOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [CustomerOrderController::class, 'show'])->name('orders.show');
});

Route::middleware(['auth', 'role:cashier,owner'])->prefix('cashier')->name('cashier.')->group(function () {
    Route::get('/dashboard', [CashierDashboardController::class, 'index'])->name('dashboard');
    Route::get('/orders', [CashierOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/poll', [CashierOrderController::class, 'poll'])->name('orders.poll');
    Route::get('/orders/{order}', [CashierOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/verify', [CashierOrderController::class, 'verify'])->name('orders.verify');
    Route::post('/orders/{order}/reject', [CashierOrderController::class, 'reject'])->name('orders.reject');
    Route::post('/orders/{order}/complete', [CashierOrderController::class, 'complete'])->name('orders.complete');
    Route::get('/history', [CashierHistoryController::class, 'index'])->name('history.index');
    Route::get('/logs', [CashierHistoryController::class, 'logs'])->name('logs.index');
    Route::get('/manual-orders/create', [ManualOrderController::class, 'create'])->name('manual-orders.create');
    Route::post('/manual-orders', [ManualOrderController::class, 'store'])->name('manual-orders.store');
    Route::get('/orders/{order}/receipt', [CashierOrderController::class, 'receipt'])->name('orders.receipt');
});

Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');
    Route::resource('products', OwnerProductController::class)->except('show');
    Route::patch('/products/{product}/toggle', [OwnerProductController::class, 'toggle'])->name('products.toggle');
    Route::resource('categories', CategoryController::class)->except('show');
    Route::patch('/categories/{category}/toggle', [CategoryController::class, 'toggle'])->name('categories.toggle');
    Route::resource('cashiers', CashierController::class)->except('show', 'destroy');
    Route::patch('/cashiers/{cashier}/toggle', [CashierController::class, 'toggle'])->name('cashiers.toggle');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/transaction-history', [ReportController::class, 'history'])->name('transaction-history.index');
    Route::get('/reports/export', [ReportController::class, 'exportCsv'])->name('reports.export');
    Route::get('/reports/print', [ReportController::class, 'print'])->name('reports.print');
    Route::get('/backup', [ReportController::class, 'backup'])->name('backup');
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::get('/reports/export-excel', [ReportController::class, 'exportExcel'])->name('reports.export-excel');
});
