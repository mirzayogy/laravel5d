<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\PraktikumController;
use App\Http\Controllers\ProdiController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::view('/', 'dashboard');
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('role:admin')->group(function () {
        Route::resource('dosen', DosenController::class)->except('show');
        Route::resource('mahasiswa', \App\Http\Controllers\MahasiswaController::class)->except('show')->parameters(['mahasiswa' => 'mahasiswa']);
        Route::resource('periode', PeriodeController::class)->except('show');
        Route::resource('prodi', ProdiController::class)->except('show');
        Route::resource('praktikum', PraktikumController::class)->except('show');
        Route::get('/laporan/periode', [PeriodeController::class, 'cetak'])->name('laporan.periode');
        Route::get('/laporan/prodi', [ProdiController::class, 'cetak'])->name('laporan.prodi');
    });
});
