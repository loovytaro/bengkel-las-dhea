<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\ProfilPerusahaanController;
use App\Http\Controllers\PemilikController;
use App\Http\Controllers\DashboardController;

// LOGIN - boleh diakses tanpa login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// HALAMAN PRIVAT - wajib login
Route::middleware('auth.admin')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Layanan - Pemilik dan Admin
    Route::resource('layanan', LayananController::class);

    // Galeri - Pemilik dan Admin
    Route::resource('galeri', GaleriController::class);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // KHUSUS PEMILIK
    Route::middleware('pemilik')->group(function () {

        // Pengelolaan pengguna
        Route::resource('pengguna', PemilikController::class);

        // Profil perusahaan
        Route::get('/profil', [ProfilPerusahaanController::class, 'index'])
            ->name('profil.index');

        Route::get('/profil/edit', [ProfilPerusahaanController::class, 'edit'])
            ->name('profil.edit');

        Route::put('/profil', [ProfilPerusahaanController::class, 'update'])
            ->name('profil.update');
    });
});

// PENGUNJUNG - bebas diakses
Route::get('/', function () {
    $layanan = \App\Models\Layanan::orderBy('created_at', 'asc')->take(6)->get();
    $galeri = \App\Models\Galeri::latest()->take(4)->get();
    $profil = \App\Models\ProfilPerusahaan::first();

    return view('pengunjung.utama', compact('layanan', 'galeri', 'profil'));
});

// GALERI PUBLIK
Route::get('/hasil-pekerjaan', [GaleriController::class, 'publik'])
    ->name('galeri.publik');