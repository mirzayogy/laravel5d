<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerkasController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\KosController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PenghuniController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\SewaController;
use App\Http\Controllers\TagihanSayaController;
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

    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

    Route::get('/berkas/profil/{user}', [BerkasController::class, 'profil'])->name('berkas.profil');
    Route::get('/berkas/ktp/{penghuni}', [BerkasController::class, 'ktp'])->name('berkas.ktp');
    Route::get('/berkas/bukti/{pembayaran}', [BerkasController::class, 'bukti'])->name('berkas.bukti');

    Route::post('/tagihan/{tagihan}/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');

    Route::get('/booking', [BookingController::class, 'index'])->name('booking.index');
    Route::patch('/booking/{booking}/batal', [BookingController::class, 'batal'])->name('booking.batal');

    Route::middleware('role:pemilik,pengelola')->group(function () {
        Route::resource('kos', KosController::class)->except('show')->parameters(['kos' => 'kos']);
        Route::resource('tipe-kamar', TipeKamarController::class)->except('show')->parameters(['tipe-kamar' => 'tipeKamar']);
        Route::resource('kamar', KamarController::class)->except('show')->parameters(['kamar' => 'kamar']);
        Route::resource('penghuni', PenghuniController::class)->except('show')->parameters(['penghuni' => 'penghuni']);

        Route::resource('sewa', SewaController::class)->only('index', 'create', 'store', 'show')->parameters(['sewa' => 'sewa']);
        Route::post('/sewa/{sewa}/tagihan', [SewaController::class, 'tambahTagihan'])->name('sewa.tagihan');
        Route::patch('/sewa/{sewa}/akhiri', [SewaController::class, 'akhiri'])->name('sewa.akhiri');
        Route::patch('/pembayaran/{pembayaran}/verifikasi', [PembayaranController::class, 'verifikasi'])->name('pembayaran.verifikasi');
        Route::patch('/booking/{booking}/verifikasi', [BookingController::class, 'verifikasi'])->name('booking.verifikasi');

        Route::get('/laporan/kamar', [LaporanController::class, 'kamar'])->name('laporan.kamar');
        Route::get('/laporan/penghuni', [LaporanController::class, 'penghuni'])->name('laporan.penghuni');
    });

    Route::middleware('role:penghuni')->group(function () {
        Route::get('/tagihan-saya', TagihanSayaController::class)->name('tagihan-saya');
        Route::resource('booking', BookingController::class)->only('create', 'store');
    });

    Route::middleware('role:pemilik')->group(function () {
        Route::resource('user', UserController::class)->except('show');
    });
});
