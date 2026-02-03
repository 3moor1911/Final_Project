<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\LoginController;


Route::get('/', function () {
    return view('home');
});


Route::get('/login', function () {
    return view('login');
});



Route::get('/categories', [ProductController::class, 'categories'])->name('categories');

Route::get('/product/read', [ProductController::class, 'read'])->name('product.read');

Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');

// Route::put('/product/update/{id}', [ProductController::class, 'update'])->name('product.update');

Route::get('/product/delete/{id}', [ProductController::class, 'delete'])->name('product.delete');

Route::get('/product/truncate', [ProductController::class, 'truncate'])->name('product.truncate');

// لعرض صفحة اللوجن (GET)
Route::get('/login', function () {
    return view('login'); // تأكد إن اسم الملف login.blade.php
})->name('login');

// لمعالجة بيانات اللوجن عند الإرسال (POST)
Route::post('/login', [LoginController::class, 'login']);