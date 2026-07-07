<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Seller\DashboardController;
use App\Http\Controllers\Seller\OrderController as SellerOrderController;
use App\Http\Controllers\Seller\ProfitController;

// Public routes
Route::get('/menus', [MenuController::class, 'index']);
Route::get('/menus/{id}', [MenuController::class, 'show']);

Route::post('/orders', [OrderController::class, 'store']);
Route::get('/orders', [OrderController::class, 'index']);
Route::get('/orders/{id}', [OrderController::class, 'show']);

// Auth routes
Route::post('/login', [AuthController::class, 'login']);

// Protected routes (Seller)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    Route::get('/seller/dashboard', [DashboardController::class, 'index']);
    
    Route::get('/seller/orders', [SellerOrderController::class, 'index']);
    Route::get('/seller/orders/{id}', [SellerOrderController::class, 'show']);
    Route::put('/seller/orders/{id}/status', [SellerOrderController::class, 'updateStatus']);
    
    Route::get('/seller/profit', [ProfitController::class, 'index']);
    Route::get('/seller/menus', [App\Http\Controllers\Seller\MenuController::class, 'index']);
    Route::post('/seller/menus', [App\Http\Controllers\Seller\MenuController::class, 'store']);
    Route::put('/seller/menus/{id}', [App\Http\Controllers\Seller\MenuController::class, 'update']);
    Route::delete('/seller/menus/{id}', [App\Http\Controllers\Seller\MenuController::class, 'destroy']);
});
