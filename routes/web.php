<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\KosController;
use App\Http\Controllers\PenghuniController;
use App\Http\Controllers\TipeKamarController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('kos', KosController::class)->except('show')->parameters(['kos' => 'kos']);
Route::resource('tipe-kamar', TipeKamarController::class)->except('show')->parameters(['tipe-kamar' => 'tipeKamar']);
Route::resource('kamar', KamarController::class)->except('show')->parameters(['kamar' => 'kamar']);
Route::resource('penghuni', PenghuniController::class)->except('show')->parameters(['penghuni' => 'penghuni']);
