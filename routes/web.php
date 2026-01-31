<?php

use Illuminate\Support\Facades\Route;

// ده المسار الرئيسي لما تفتح اللينك مباشرة
Route::get('/home', function () {
    return view('home'); // هيفتح ملف home.blade.php
});

// مسار صفحة اللوجن
Route::get('/login', function () {
    return view('login'); // هيفتح ملف login.blade.php
});