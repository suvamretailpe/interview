<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//Route::get("/products", [App\Http\Controllers\ProductController::class, 'index'])->name('products.index');
Route::get("/products", function () {
    return view('products.index');
});

//Route::get("/products/{id}", function ($id) {
//    return view('products.show', ['id' => $id]);
//})->name('products.show');

//Route::get("/products/{id}/edit", function ($id) {
//    return view('products.edit', ['id' => $id]);
//});
//})->name('products.edit');

Route::get("/products/edit", function () {
    return view('products.edit');
})->name('products.edit');

Route::get("/products/create", function () {
    return view('products.create');
})->name('products.create');
