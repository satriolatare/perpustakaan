<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('beranda');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/beranda', function () {
        return view('beranda');
    })->name('beranda');

    // Hanya admin (rute uji untuk middleware role)
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/tes', function () {
            return 'Selamat datang, Admin!';
        })->name('admin.tes');
    });
});