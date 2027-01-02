<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\KosController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PenghuniController;
use App\Http\Controllers\TipeKamarController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:login');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:pemilik,pengelola')->group(function () {
        Route::resource('kos', KosController::class)->except('show')->parameters(['kos' => 'kos']);
        Route::resource('tipe-kamar', TipeKamarController::class)->except('show')->parameters(['tipe-kamar' => 'tipeKamar']);
        Route::resource('kamar', KamarController::class)->except('show')->parameters(['kamar' => 'kamar']);
        Route::resource('penghuni', PenghuniController::class)->except('show')->parameters(['penghuni' => 'penghuni']);

        Route::get('/laporan/kamar', [LaporanController::class, 'kamar'])->name('laporan.kamar');
        Route::get('/laporan/penghuni', [LaporanController::class, 'penghuni'])->name('laporan.penghuni');
    });

    Route::middleware('role:pemilik')->group(function () {
        Route::resource('user', UserController::class)->except('show');
    });
});
