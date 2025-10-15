<?php

use App\Http\Controllers\Api\Attendance\DeliveryBoyAttendanceController;
use App\Http\Controllers\Api\DeliveryBoyOrderManageController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function(){

    Route::post('/checkin',[DeliveryBoyAttendanceController::class,'checkin']);
    Route::get('/today-attendance-details',[DeliveryBoyAttendanceController::class,'todayAttendanceDetails']);

    //Order

    Route::get('/delivery-boy-latest-order',[DeliveryBoyOrderManageController::class,'index']);
    Route::get('/delivery-boy-accept-order/{id}',[DeliveryBoyOrderManageController::class,'acceptOrder']);
    Route::get('/delivery-boy-cancel-order/{id}',[DeliveryBoyOrderManageController::class,'cancelOrder']);
    Route::get('/delivery-boy-deliver-order/{id}',[DeliveryBoyOrderManageController::class,'deliverOrder']);
});
