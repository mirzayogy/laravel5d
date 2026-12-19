<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\PraktikumController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductImageController;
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

// Toko Online Mini
Route::resource('kategori', CategoryController::class)->except('show');
Route::resource('produk', ProductController::class)->except('show');
Route::resource('pelanggan', CustomerController::class)->except('show');

// Foto produk (polymorphic)
Route::post('/produk/{produk}/foto', [ProductImageController::class, 'store'])->name('produk.foto.store');
Route::patch('/foto/{image}/cover', [ProductImageController::class, 'cover'])->name('foto.cover');
Route::delete('/foto/{image}', [ProductImageController::class, 'destroy'])->name('foto.destroy');

// Pesanan dan alur statusnya
Route::resource('pesanan', OrderController::class)->only(['index', 'create', 'store', 'show']);
Route::post('/pesanan/{pesanan}/kirim', [OrderController::class, 'ship'])->name('pesanan.kirim');
Route::post('/pesanan/{pesanan}/selesai', [OrderController::class, 'complete'])->name('pesanan.selesai');
Route::post('/pesanan/{pesanan}/batal', [OrderController::class, 'cancel'])->name('pesanan.batal');

// Pembayaran
Route::post('/pesanan/{pesanan}/pembayaran', [PaymentController::class, 'store'])->name('pembayaran.store');
Route::post('/pembayaran/{pembayaran}/verifikasi', [PaymentController::class, 'verify'])->name('pembayaran.verifikasi');
Route::post('/pembayaran/{pembayaran}/tolak', [PaymentController::class, 'reject'])->name('pembayaran.tolak');
