<?php
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//verb: get, post, put/patch, delete
// Route::get('/products', [ProductController::class, 'index'])->name('products.index');
// Route::get('/products/create/', [ProductController::class, 'create'])->name('products.create');
// Route::get('/products/{pid}/edit/', [ProductController::class, 'edit'])->name('products.edit');
// Route::post('/products/', [ProductController::class, 'store'])->name('products.store');
Route::resource('/products', ProductController::class);



