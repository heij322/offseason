<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'home'])->name('home');
Route::get('/', [App\Http\Controllers\WebController::class, 'index'])->name('index');

Route::get('/catalog', [App\Http\Controllers\WebController::class, 'catalog'])->name('catalog');
Route::get('/cart/{id}', [App\Http\Controllers\WebController::class, 'cart'])->name('index');

Route::get('/admin', [App\Http\Controllers\WebController::class, 'admin'])->name('admin');
Route::post('/admin/product/add', [App\Http\Controllers\WebController::class, 'addProduct'])->name('admin.product.add');
Route::get('/admin/product/{id}/edit', [App\Http\Controllers\WebController::class, 'editProduct'])->name('admin.product.edit');
Route::post('/admin/product/{id}/update', [App\Http\Controllers\WebController::class, 'updateProduct'])->name('admin.product.update');
Route::delete('/admin/product/{id}/delete', [App\Http\Controllers\WebController::class, 'deleteProduct'])->name('admin.product.delete');

Route::POST('/addCategory', [App\Http\Controllers\WebController::class, 'addCategory'])->name('addCategory');
Route::DELETE('/dellCategory', [App\Http\Controllers\WebController::class, 'dellCategory'])->name('dellCategory');

Route::get('/cart', [App\Http\Controllers\WebController::class, 'showCart'])->name('cart');
Route::post('/cart/add/{id}', [App\Http\Controllers\WebController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/remove/{id}', [App\Http\Controllers\WebController::class, 'removeFromCart'])->name('cart.remove');

Route::get('/profile', [App\Http\Controllers\WebController::class, 'profile'])->name('profile')->middleware('auth');
Route::post('/profile/update', [App\Http\Controllers\WebController::class, 'updateProfile'])->name('profile.update')->middleware('auth');
Route::post('/profile/password', [App\Http\Controllers\WebController::class, 'updatePassword'])->name('profile.password')->middleware('auth');

Route::get('/checkout', [App\Http\Controllers\WebController::class, 'checkout'])->name('checkout')->middleware('auth');
Route::post('/checkout', [App\Http\Controllers\WebController::class, 'placeOrder'])->name('checkout.place')->middleware('auth');
Route::get('/orders', [App\Http\Controllers\WebController::class, 'myOrders'])->name('orders')->middleware('auth');

Route::get('/product/{id}', [App\Http\Controllers\WebController::class, 'product'])->name('product.show');
Route::post('/cart/add/{id}', [App\Http\Controllers\WebController::class, 'addToCart'])->name('cart.add');