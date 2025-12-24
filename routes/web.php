<?php

use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Staff\StaffOrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    $role = auth()->user()->role ?? null;

    if ($role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('staff.orders.index');
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth'])->group(function () {

    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('services', ServiceController::class);
        Route::resource('customers', CustomerController::class);
        Route::resource('vehicles', VehicleController::class);
        Route::resource('orders', OrderController::class);

        Route::post('orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

        Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::get('payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');

        Route::get('orders/{order}/payments/create', [PaymentController::class, 'create'])->name('orders.payments.create');
        Route::post('orders/{order}/payments', [PaymentController::class, 'store'])->name('orders.payments.store');
    });

    Route::prefix('staff')->name('staff.')->middleware('role:staff')->group(function () {
        Route::get('orders', [StaffOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [StaffOrderController::class, 'show'])->name('orders.show');
        Route::get('orders/{order}/status', [StaffOrderController::class, 'editStatus'])->name('orders.status.edit');
        Route::patch('orders/{order}/status', [StaffOrderController::class, 'updateStatus'])->name('orders.status.update');
    });
});

require __DIR__.'/auth.php';
