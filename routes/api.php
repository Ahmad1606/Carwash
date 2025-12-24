<?php

use App\Http\Controllers\Api\OrderStatusApiController;
use App\Http\Controllers\Api\ServiceApiController;
use App\Http\Controllers\Api\StaffOrderApiController;
use Illuminate\Support\Facades\Route;

Route::get('/services', [ServiceApiController::class, 'index']);

Route::middleware(['auth:sanctum','role:staff'])->group(function () {
    Route::get('/staff/orders', [StaffOrderApiController::class, 'index']);
    Route::patch('/orders/{order}/status', [OrderStatusApiController::class, 'update']);
});
