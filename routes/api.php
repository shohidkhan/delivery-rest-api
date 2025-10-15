<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\OrderController;


Route::controller(AuthController::class)->group(function(){
	Route::post('/auth/send-otp', 'sendOtp');
	Route::post('/auth/verify-otp', 'verifyOtp');
	Route::post('/auth/delivery-boy-register', 'registerDeliveryBoy');

	Route::middleware('auth:sanctum')->group(function(){
		Route::post('/auth/set-name', 'setName');
    	Route::post('/user/update-location', 'updateLocation');
    	Route::post('/auth/logout', 'logout');
	});
});


Route::middleware('auth:sanctum')->group(function(){
	Route::controller(ProductController::class)->group(function(){
		Route::get('categories','categories');
		Route::get('subcategories', 'subcategories');
		Route::get('products', 'products');
		Route::get('products/{id}','viewProduct');
	});

	Route::controller(CartController::class)->group(function(){
		Route::post('cart/add', 'addToCart');
	    Route::post('cart/remove', 'removeFromCart');
	    Route::get('cart', 'viewCart');
	    Route::post('cart/update-quantity', 'updateQuantity');
	});

	Route::controller(AddressController::class)->group(function(){
	    Route::post('address/add', 'addAddress');
	    Route::post('address/update', 'updateAddress');
	    Route::get('address/list', 'listAddresses');
	});

	Route::controller(OrderController::class)->group(function(){
		Route::post('checkout', 'checkout');
	});
    
});





