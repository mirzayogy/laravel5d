<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriLayananController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PengantaranController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\PewangiController;
use App\Http\Controllers\PraktikumController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index']);
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('kategori', KategoriLayananController::class)->except('show');
Route::resource('layanan', LayananController::class);
Route::resource('pewangi', PewangiController::class)->except('show');
Route::resource('pelanggan', PelangganController::class);

Route::resource('transaksi', TransaksiController::class);
Route::patch('/transaksi/{transaksi}/status', [TransaksiController::class, 'updateStatus'])->name('transaksi.status');

Route::resource('pembayaran', PembayaranController::class)->only(['index', 'create', 'store', 'destroy']);
Route::patch('/pembayaran/{pembayaran}/verifikasi', [PembayaranController::class, 'verifikasi'])->name('pembayaran.verifikasi');

Route::resource('pengantaran', PengantaranController::class)->except('show');
Route::patch('/pengantaran/{pengantaran}/status', [PengantaranController::class, 'updateStatus'])->name('pengantaran.status');

// Rute materi praktikum dari repo utama
Route::view('/tables', 'tables')->name('tables');
Route::view('/edit', 'edit')->name('edit');
Route::resource('periode', PeriodeController::class);
Route::get('/laporan/periode', [PeriodeController::class, 'cetak'])->name('laporan.periode');
Route::resource('prodi', ProdiController::class)->except('show');
Route::get('/laporan/prodi', [ProdiController::class, 'cetak'])->name('laporan.prodi');
Route::resource('praktikum', PraktikumController::class)->except('show');
