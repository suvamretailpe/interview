<?php

use App\Http\Controllers\authController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get("/products", function () {
    return view('products.index');
})->name('products.index');

Route::get("/products/edit", function () {
    return view('products.edit');
})->name('products.edit');

Route::get("/products/create", function () {
    return view('products.create');
})->name('products.create');

route::get("/loginform", [authController::class, 'loginform'])->name('loginform');
route::get("/registerform", [authController::class, 'registerform'])->name('registerform');
route::post("/register", [authController::class, 'register'])->name('register');
 route::post("/login", [authController::class, 'login'])->name('login');


// // Auth routes
// Route::get('/auth', function () {
//    return view('auth.auth');
// })->name('auth.auth');
