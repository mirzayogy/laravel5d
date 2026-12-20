<?php

use App\Http\Controllers\AuthController;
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
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// Tamu: login dan registrasi pelanggan
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.proses');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Semua pengguna yang sudah login (admin dan pelanggan)
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index']);
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfileController::class, 'password'])->name('profil.password');

    // Daftar produk (pelanggan hanya melihat produk aktif)
    Route::get('/produk', [ProductController::class, 'index'])->name('produk.index');

    // Pesanan: admin melihat semua, pelanggan hanya miliknya sendiri (dicek di controller)
    Route::resource('pesanan', OrderController::class)->only(['index', 'create', 'store', 'show']);
    Route::post('/pesanan/{pesanan}/batal', [OrderController::class, 'cancel'])->name('pesanan.batal');
    Route::post('/pesanan/{pesanan}/pembayaran', [PaymentController::class, 'store'])->name('pembayaran.store');
});

// Khusus admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::view('/tables', 'tables')->name('tables');
    Route::view('/edit', 'edit')->name('edit');

    Route::resource('periode', PeriodeController::class);
    Route::get('/laporan/periode', [PeriodeController::class, 'cetak'])->name('laporan.periode');

    Route::resource('prodi', ProdiController::class)->except('show');
    Route::get('/laporan/prodi', [ProdiController::class, 'cetak'])->name('laporan.prodi');

    Route::resource('praktikum', PraktikumController::class)->except('show');

    // Toko Online Mini
    Route::resource('kategori', CategoryController::class)->except('show');
    Route::resource('produk', ProductController::class)->except(['index', 'show']);
    Route::resource('pelanggan', CustomerController::class)->except('show');

    // Foto produk (polymorphic)
    Route::post('/produk/{produk}/foto', [ProductImageController::class, 'store'])->name('produk.foto.store');
    Route::patch('/foto/{image}/cover', [ProductImageController::class, 'cover'])->name('foto.cover');
    Route::delete('/foto/{image}', [ProductImageController::class, 'destroy'])->name('foto.destroy');

    // Alur status pesanan dan verifikasi pembayaran
    Route::post('/pesanan/{pesanan}/kirim', [OrderController::class, 'ship'])->name('pesanan.kirim');
    Route::post('/pesanan/{pesanan}/selesai', [OrderController::class, 'complete'])->name('pesanan.selesai');
    Route::post('/pembayaran/{pembayaran}/verifikasi', [PaymentController::class, 'verify'])->name('pembayaran.verifikasi');
    Route::post('/pembayaran/{pembayaran}/tolak', [PaymentController::class, 'reject'])->name('pembayaran.tolak');

    // Laporan PDF toko
    Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pesanan', [ReportController::class, 'pesanan'])->name('laporan.pesanan');
    Route::get('/laporan/pembayaran', [ReportController::class, 'pembayaran'])->name('laporan.pembayaran');
    Route::get('/laporan/pendapatan', [ReportController::class, 'pendapatan'])->name('laporan.pendapatan');
});
