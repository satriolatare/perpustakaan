<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KatalogController;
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
    Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');

    Route::get('/beranda', function () {
        return view('beranda');
    })->name('beranda');

    // Khusus admin
    Route::middleware('role:admin')->group(function () {

        Route::prefix('kategori')->group(function () {
            Route::get('/', [KategoriController::class, 'index'])->name('kategori.index');
            Route::get('/create', [KategoriController::class, 'create'])->name('kategori.create');
            Route::post('/', [KategoriController::class, 'store'])->name('kategori.store');
            Route::get('/{kategori}/edit', [KategoriController::class, 'edit'])->name('kategori.edit');
            Route::put('/{kategori}', [KategoriController::class, 'update'])->name('kategori.update');
            Route::delete('/{kategori}', [KategoriController::class, 'destroy'])->name('kategori.destroy');
        });
                Route::prefix('buku')->group(function () {
            Route::get('/', [BukuController::class, 'index'])->name('buku.index');
            Route::get('/create', [BukuController::class, 'create'])->name('buku.create');
            Route::post('/', [BukuController::class, 'store'])->name('buku.store');
            Route::get('/{buku}/edit', [BukuController::class, 'edit'])->name('buku.edit');
            Route::put('/{buku}', [BukuController::class, 'update'])->name('buku.update');
            Route::delete('/{buku}', [BukuController::class, 'destroy'])->name('buku.destroy');
        });

    });
});