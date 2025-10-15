<?php

use App\Http\Controllers\Web\Backend\DashboardController;
use App\Http\Controllers\Web\Backend\ShiftController;
use App\Http\Controllers\Web\Backend\DeliveryBoyShiftController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


Route::controller(ShiftController::class)->group(function () {
    Route::get('/shifts', 'index')->name('shifts.index');
    Route::get('/shifts/create', 'create')->name('shifts.create');
    Route::post('/shifts/store', 'store')->name('shifts.store');
    Route::get('/shifts/edit/{id}', 'edit')->name('shifts.edit');
    Route::post('/shifts/update/{id}', 'update')->name('shifts.update');
    Route::get('/shifts/status/{id}', 'status')->name('shifts.status');
    Route::delete('/shifts/destroy/{id}', 'destroy')->name('shifts.destroy');
});

Route::controller(DeliveryBoyShiftController::class)->group(function () {
    Route::get('/delivery-boy-shift', 'index')->name('delivery_boy_shift.index');
    Route::get('/delivery-boy-shift/create', 'create')->name('delivery_boy_shift.create');
    Route::post('/delivery-boy-shift/store', 'store')->name('delivery_boy_shift.store');
    Route::get('/delivery-boy-shift/edit/{id}', 'edit')->name('delivery_boy_shift.edit');
    Route::post('/delivery-boy-shift/update/{id}', 'update')->name('delivery_boy_shift.update');
    Route::delete('/delivery-boy-shift/destroy/{id}', 'destroy')->name('delivery_boy_shift.destroy');
});

