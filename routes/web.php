<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\GeoController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogController::class, 'index']);
Route::get('/products/{slug}', [CatalogController::class, 'show']);

Route::get('/cart', [CartController::class, 'show']);
Route::post('/cart/items', [CartController::class, 'add']);
Route::post('/cart/items/{item}', [CartController::class, 'update']);
Route::post('/cart/items/{item}/remove', [CartController::class, 'remove']);

Route::get('/checkout', [CheckoutController::class, 'details']);
Route::post('/checkout', [CheckoutController::class, 'saveDetails']);
Route::get('/checkout/shipping', [CheckoutController::class, 'shipping']);
Route::post('/checkout/shipping', [CheckoutController::class, 'saveShipping']);
Route::get('/checkout/payment', [CheckoutController::class, 'payment']);
Route::post('/checkout/payment', [CheckoutController::class, 'placeOrder']);

Route::get('/orders/{token}', [OrderController::class, 'show']);
Route::match(['get', 'post'], '/orders/{token}/payment-return', [OrderController::class, 'paymentReturn']);

Route::get('/geo/provinces', [GeoController::class, 'provinces']);
Route::get('/geo/districts', [GeoController::class, 'districts']);

Route::fallback([CatalogController::class, 'missing']);
