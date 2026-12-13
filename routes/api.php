<?php

use App\Http\Controllers\Api\Admin\AuthController;
use App\Http\Controllers\Api\Admin\CategoryController;
use App\Http\Controllers\Api\Admin\CouponController;
use App\Http\Controllers\Api\Admin\CustomerController;
use App\Http\Controllers\Api\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Api\Admin\ProductController;
use App\Http\Controllers\Api\Admin\SettingController;
use App\Http\Controllers\Api\Admin\TableController;
use App\Http\Controllers\Api\Customer\AccountController;
use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ShopController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

Route::get('menu', [MenuController::class, 'index']);
Route::get('shop', [ShopController::class, 'index']);
Route::post('orders', [OrderController::class, 'store'])->middleware('throttle:20,1');
Route::get('orders/track', [OrderController::class, 'track'])->middleware('throttle:30,1');

// Customer accounts
Route::post('register', [AccountController::class, 'register'])->middleware('throttle:10,1');
Route::post('login', [AccountController::class, 'login'])->middleware('throttle:10,1');
Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AccountController::class, 'logout']);
    Route::get('account', [AccountController::class, 'me']);
});

// Staff
Route::post('admin/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::middleware(['auth:sanctum', EnsureAdmin::class])->prefix('admin')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('orders', [AdminOrderController::class, 'index']);
    Route::patch('orders/{order}', [AdminOrderController::class, 'update']);
    Route::delete('orders/{order}', [AdminOrderController::class, 'destroy']);
    Route::get('products', [ProductController::class, 'index']);
    Route::post('products', [ProductController::class, 'store']);
    Route::post('products/{product}', [ProductController::class, 'update']); // POST + _method=PUT (file uploads)
    Route::delete('products/{product}', [ProductController::class, 'destroy']);
    Route::apiResource('categories', CategoryController::class)->except('show');
    Route::apiResource('coupons', CouponController::class)->except('show');
    Route::apiResource('tables', TableController::class)->except('show');
    Route::get('customers', [CustomerController::class, 'index']);
    Route::delete('customers/{user}', [CustomerController::class, 'destroy']);
    Route::get('settings', [SettingController::class, 'show']);
    Route::put('settings', [SettingController::class, 'update']);
});
