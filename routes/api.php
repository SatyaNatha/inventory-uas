<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ItemApiController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\TransactionController;

Route::get('/items', [ItemApiController::class, 'index']);
Route::post('/items', [ItemApiController::class, 'store']);
Route::delete('/items/{id}', [ItemApiController::class, 'destroy']);
Route::get('/reports', [ReportController::class, 'index']);
Route::post('/transaction', [TransactionController::class, 'store']);
