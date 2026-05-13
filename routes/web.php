<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Middleware\EnsureUserRole;

use App\Models\Lansia;

use App\Http\Controllers\LansiaController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\PetugasDashboardController;

/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/login', function () {

    return view('auth.login');

})->name('login');

Route::post('/login', function (Request $request) {

    $credentials = $request->validate([

        'email' => ['required'],
        'password' => ['required'],

    ]);

    if (auth()->attempt($credentials)) {

        $role = strtolower(trim((string) (auth()->user()->role ?? '')));

        $request->session()->regenerate();

        if ($role === 'admin') {

            return redirect()->route('dashboard');

        }

        if ($role === 'petugas') {

            return redirect()->route('dashboard.petugas');

        }

        // fallback jika role tidak dikenali
        return redirect()->route('dashboard.petugas');

    }

    return back()->withErrors([

        'email' => 'Email atau password salah'

    ]);

})->name('login.post');

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', function (Request $request) {

    auth()->logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect('/login');

})->name('logout');

/*
|--------------------------------------------------------------------------
| DASHBOARD ADMIN
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    return redirect('/dashboard');

});

Route::get('/dashboard', function () {

    if (!auth()->check() || strtolower(trim((string) (auth()->user()->role ?? ''))) !== 'admin') {
        abort(403);
    }



    $lansias = Lansia::all();

    $dikonfirmasi = Lansia::where(
        'status',
        'dikonfirmasi'
    )->count();

    $menunggu = Lansia::where(
        'status',
        'menunggu'
    )->count();

    $ditolak = Lansia::where(
        'status',
        'ditolak'
    )->count();

    $meninggal = Lansia::where(
        'status',
        'meninggal'
    )->count();

    return view('dashboard', compact(

        'lansias',
        'dikonfirmasi',
        'menunggu',
        'ditolak',
        'meninggal'

    ));

})->middleware('auth')->name('dashboard');


/*
|--------------------------------------------------------------------------
| DASHBOARD PETUGAS
|--------------------------------------------------------------------------
*/

Route::get(
    '/dashboard-petugas',
    function () {
        $role = strtolower(trim((string) (auth()->user()->role ?? '')));

        if (!auth()->check() || $role !== 'petugas') {
            abort(403);
        }

        return app(PetugasDashboardController::class)->index();
    }
)->name('dashboard.petugas');


/*
|--------------------------------------------------------------------------
| RESOURCE
|--------------------------------------------------------------------------
*/

Route::resource(
    'lansia',
    LansiaController::class
)->middleware('auth');



Route::resource(
    'pengguna',
    PenggunaController::class
)->middleware('auth');


Route::resource(
    'role',
    RoleController::class
)->middleware('auth');


Route::resource(
    'website',
    WebsiteController::class
)->middleware('auth');




