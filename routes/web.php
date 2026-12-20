<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\RentalController;

use App\Http\Controllers\PraktikumController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// Dashboard PenyewaanCamp
Route::get('/', [DashboardController::class, 'index']);
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::view('/tables', 'tables')->name('tables');
Route::view('/edit', 'edit')->name('edit');

// CRUD PenyewaanCamp (P04)
Route::resource('kategori', CategoryController::class)->except('show');
Route::resource('alat', EquipmentController::class)->except('show');
Route::resource('paket', PackageController::class)->except('show');
Route::resource('penyewaan', RentalController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
Route::patch('penyewaan/{penyewaan}/status', [RentalController::class, 'updateStatus'])->name('penyewaan.status');

// Materi dosen
Route::resource('periode', PeriodeController::class);
Route::get('/laporan/periode', [PeriodeController::class, 'cetak'])->name('laporan.periode');

Route::resource('prodi', ProdiController::class)->except('show');
Route::get('/laporan/prodi', [ProdiController::class, 'cetak'])->name('laporan.prodi');

Route::resource('praktikum', PraktikumController::class)->except('show');
