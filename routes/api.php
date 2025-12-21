<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ItemApiController;

Route::get('/items', [ItemApiController::class, 'index']);
Route::post('/items', [ItemApiController::class, 'store']);
Route::delete('/items/{id}', [ItemApiController::class, 'destroy']);
