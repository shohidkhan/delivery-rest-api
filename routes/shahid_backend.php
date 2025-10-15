<?php

use App\Http\Controllers\Web\Backend\AssignOrderController;
use App\Http\Controllers\Web\Backend\Category\CategoryController;
use App\Http\Controllers\Web\Backend\DeliverBoyController;
use App\Http\Controllers\Web\Backend\Order\OrderController;
use App\Http\Controllers\Web\Backend\Product\ProductController;
use App\Http\Controllers\Web\Backend\Subcategory\SubcategoryController;
use Illuminate\Support\Facades\Route;

Route::resource('category',CategoryController::class)->names('category');
Route::post('/category/{id}/change-status', [CategoryController::class, 'changeStatus'])->name('category.change-status');



Route::resource('/sub-category', SubcategoryController::class)->names('sub_category');
Route::post('/sub-category/{id}/change-status', [CategoryController::class, 'changeStatus'])->name('sub_category.change-status');


Route::resource('/product', ProductController::class)->names('product');
Route::post('/product/{id}/change-status', [ProductController::class, 'changeStatus'])->name('product.change-status');


Route::controller(DeliverBoyController::class)->group(function () {
   Route::get('/deliver-boy','index')->name('deliver_boy.index');
   Route::get('/deliver-boy/{id}/approve','approve')->name('deliver_boy.approve');
   Route::get('/deliver-boy/{id}/reject','reject')->name('deliver_boy.reject');
});


Route::controller(OrderController::class)->group(function () {
   Route::get('/order','index')->name('order.index');
   Route::get('/order/{id}/show','show')->name('order.show');
});



Route::controller(AssignOrderController::class)->group(function () {
   Route::get('/assign-order','index')->name('assign.order.index');
   Route::post('/assign-order','assignOrder')->name('assign.order');
   Route::get('/assign-order/{id}/edit','assignOrderEdit')->name('assign.order.edit');
   Route::post('/assign-order/{id}/update','assignOrderUpdate')->name('assign.order.update');
});
