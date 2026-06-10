<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;

// الرابط الرئيسي للمتجر
Route::get('/', [HomeController::class, 'index']);
Route::get('/product/{id}', [HomeController::class, 'show']);
use App\Http\Controllers\Admin\CategoryController;

Route::get('/admin/category/create', [CategoryController::class, 'create']);
Route::post('/admin/category/store', [CategoryController::class, 'store'])->name('category.store');
Route::get('/admin/category', [CategoryController::class, 'index'])->name('category.index');

use App\Http\Controllers\Admin\ProductController;

// مسارات المنتجات
Route::get('/admin/product/create', [ProductController::class, 'create']);
Route::post('/admin/product/store', [ProductController::class, 'store'])->name('product.store');
Route::get('/admin/product', [ProductController::class, 'index'])->name('product.index');
Route::get('/admin/product/delete/{id}', [ProductController::class, 'destroy']);
Route::get('/admin/product/edit/{id}', [ProductController::class, 'edit']);
Route::post('/admin/product/update/{id}', [ProductController::class, 'update'])->name('product.update');

use App\Http\Controllers\CartController;

// مسار إضافة المنتج إلى السلة
Route::post('/cart/add', [CartController::class, 'store'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index']);

use App\Http\Controllers\CheckoutController;

// حذف منتج من السلة
Route::get('/cart/delete/{id}', [CartController::class, 'destroy']);

// صفحة إتمام الطلب (الدفع)
Route::get('/checkout', [CheckoutController::class, 'index']);
Route::post('/checkout/place', [CheckoutController::class, 'store'])->name('checkout.place');
Route::get('/cart/delete/{id}', [App\Http\Controllers\CartController::class, 'destroy']);
Route::get('/cart/delete/{id}', [App\Http\Controllers\CartController::class, 'destroy']);