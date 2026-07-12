<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('admin', function () {
    return view('layouts.admin');
});

Route::get('admin/products/create', [ProductController::class, 'create']);
Route::get('admin/products', [ProductController::class, 'index']);
Route::get('admin/products/edit', [ProductController::class, 'edit']);
Route::post('admin/products', [ProductController::class, 'store']);
Route::post('admin/products/update', [ProductController::class, 'update']);
Route::delete('admin/products/{id}', [ProductController::class, 'destroy']);



Route::get('admin/categories/create', [CategoryController::class, 'create']);
Route::get('admin/categories', [CategoryController::class, 'index']);
Route::get('admin/categories/edit', [CategoryController::class, 'edit']);
Route::post('admin/categories', [CategoryController::class, 'store']);
Route::post('admin/categories/update', [CategoryController::class, 'update']);
Route::delete('admin/categories/{id}', [CategoryController::class, 'destroy']);


Route::get('shop', [ShopController::class, 'index']);
Route::get('shop/product/{id}', [ShopController::class, 'show']);
Route::post('shop/order', [OrderController::class, 'store']);


Route::post('shop/cart/add', [CartController::class, 'add']);
Route::get('shop/cart', [CartController::class, 'index']);
Route::get('shop/cart/remove/{id}', [CartController::class, 'remove']);
Route::post('shop/cart/checkout', [CartController::class, 'checkout']);
Route::get('shop/thank-you', [CartController::class, 'thankYou']);

Route::get('admin/orders', [OrderController::class, 'index']);
