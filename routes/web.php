<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\PraktikumController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ===== Sistem Pengaduan =====
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::redirect('/dashboard', '/');

Route::get('/pengaduan', [ComplaintController::class, 'index'])->name('complaints.index');
Route::get('/pengaduan/{complaint}', [ComplaintController::class, 'show'])->name('complaints.show');
Route::get('/kategori', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');

// ===== Bawaan template / mahasiswa lain (jangan dihapus) =====
Route::view('/tables', 'tables')->name('tables');
Route::view('/edit', 'edit')->name('edit');

Route::resource('periode', PeriodeController::class);
Route::get('/laporan/periode', [PeriodeController::class, 'cetak'])->name('laporan.periode');

Route::resource('prodi', ProdiController::class)->except('show');
Route::get('/laporan/prodi', [ProdiController::class, 'cetak'])->name('laporan.prodi');

Route::resource('praktikum', PraktikumController::class)->except('show');