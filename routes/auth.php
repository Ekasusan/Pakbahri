<?php

use Illuminate\Support\Facades\Route;

// Login routes
Route::middleware('guest')->group(function () {
    Route::get('login', function () {
        return view('auth.login');
    })->name('login');

    // Simple login using Laravel auth guard
    Route::post('login', function (
        \Illuminate\Http\Request $request
    ) {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (
            auth()->guard('web')->attempt([
                'email' => $request->input('email'),
                'password' => $request->input('password'),
            ])
        ) {

            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput();
    })->name('login.post');
});

// Logout route
Route::middleware('auth')->group(function () {
    Route::post('logout', function () {
        auth()->guard('web')->logout();
        return redirect('/');
    })->name('logout');
});


