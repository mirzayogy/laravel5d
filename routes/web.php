<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\PraktikumController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/', [DashboardController::class, 'index']);
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::view('/tables', 'tables')->name('tables');
Route::view('/edit', 'edit')->name('edit');

Route::resource('periode', PeriodeController::class);
Route::get('/laporan/periode', [PeriodeController::class, 'cetak'])->name('laporan.periode');

Route::resource('prodi', ProdiController::class)->except('show');
Route::get('/laporan/prodi', [ProdiController::class, 'cetak'])->name('laporan.prodi');

Route::resource('praktikum', PraktikumController::class)->except('show');

// Toko Online Mini (daftar dan detail, baca saja)
Route::get('/kategori', [CategoryController::class, 'index'])->name('kategori.index');
Route::get('/produk', [ProductController::class, 'index'])->name('produk.index');
Route::get('/pelanggan', [CustomerController::class, 'index'])->name('pelanggan.index');
Route::get('/pesanan', [OrderController::class, 'index'])->name('pesanan.index');
Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('pesanan.show');
