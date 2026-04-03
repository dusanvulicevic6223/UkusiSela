<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\UserMiddleware;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\LoginController;

Route::get('/',[HomeController::class,'index'])->name('home');


Route::get('/products/{id}', [ProductsController::class, 'show'])->name('product');
Route::get('/products',[ProductsController::class,'index'])->name('products');

Route::view('/register','pages.register')->name('registerPage');
Route::post('/register',[RegisterController::class,'store'])->name('register');
Route::view('/login','pages.login')->name('loginPage');
Route::post("/login", [LoginController::class, 'login'])->name('login');
Route::post("/logout", [LoginController::class, 'logout'])->name('logout');

Route::get("/cart",[CartController::class,'index'])->name('cart');
Route::post('/cart/update', [CartController::class, 'update'])->name('update');
Route::post("/cart/{id}",[CartController::class, 'store'])->name('cart.store');
Route::delete("/cart/{id}",[CartController::class, 'delete'])->name('cart.delete');

Route::get('/profile', [UserController::class, 'index'])->middleware(UserMiddleware::class)->name('profile');
Route::post('/profile/update', [UserController::class, 'update'])->middleware(UserMiddleware::class)->name('profile.update');
Route::delete('/profile/delete', [UserController::class, 'delete'])->middleware(UserMiddleware::class)->name('profile.delete');
Route::post('/checkout', [OrderController::class, 'checkout'])->name('order.checkout');


Route::view('/pages','pages.author')->name('author');
Route::view('/contact','pages.contact')->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::prefix('admin')->middleware(AdminMiddleware::class)->name('admin.')->group(function () {
    Route::resource('home', App\Http\Controllers\Admin\ProductsController::class);
    Route::get('/contacts', [App\Http\Controllers\Admin\ContactController::class, 'index'])->name('contacts');
});


