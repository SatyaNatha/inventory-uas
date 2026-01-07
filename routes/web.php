<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\DashboardController;

// 🔹 Landing Page
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('landing', ['title' => 'Sistem Inventori Barang']);
})->name('landing');

// 🔹 Auth routes (dari Breeze)
require __DIR__.'/auth.php';

// 🔹 Dashboard (HANYA INI!)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

// 🔹 Protected routes (user biasa)
Route::middleware(['auth'])->group(function () {
    Route::resource('items', ItemController::class);
    Route::get('/stock/create', [StockTransactionController::class, 'create'])
        ->name('stock.create');

    Route::post('/stock', [StockTransactionController::class, 'store'])
        ->name('stock.store');

    Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
});

// 🔹 Admin-only area
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth','role:admin'])
    ->group(function () {
        Route::resource('users', AdminUserController::class)->except(['show']);
    });
