<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class LoginController extends Controller
{
    //
        public function login(Request $request)
{
    // 1. Validation - التأكد من البيانات
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    // 2. Attempt Login - محاولة تسجيل الدخول
    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended('home')->with('success_message', 'Login Successfully');
    }

    // 3. Fail - لو البيانات غلط
    return back()->withErrors([
        'invalid_login' => 'Email or Password is incorrect',
    ])->onlyInput('email');
}
}