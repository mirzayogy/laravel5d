<?php

use App\Http\Controllers\{AuthController, BimbinganController, DosenController, MahasiswaController, PeriodeController, PraktikumController, ProdiController, ProfilController};
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/daftar', [\App\Http\Controllers\DaftarController::class, 'form'])->name('daftar');
    Route::post('/daftar', [\App\Http\Controllers\DaftarController::class, 'simpan'])->middleware('throttle:5,1');
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::view('/', 'dashboard');
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::get('/notifikasi', function () {
        $notifikasi = auth()->user()->notifications()->limit(30)->get();
        auth()->user()->unreadNotifications()->update(['read_at' => now()]);

        return response()->view('notifikasi', compact('notifikasi'));
    })->name('notifikasi');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profil', [ProfilController::class, 'form'])->name('profil');
    Route::post('/profil', [ProfilController::class, 'simpan'])->name('profil.simpan');
    Route::post('/profil-password', [ProfilController::class, 'password'])->name('profil.password');
    Route::get('/kalender', [\App\Http\Controllers\KalenderController::class, 'index'])->name('kalender');
    Route::get('/profil/foto', [ProfilController::class, 'foto'])->name('profil.foto');
    Route::get('/profil/foto/{user}', [ProfilController::class, 'foto'])->name('profil.foto.user');
    Route::get('/profil/{user}', [ProfilController::class, 'lihat'])->whereNumber('user')->name('profil.lihat');

    Route::controller(BimbinganController::class)->group(function () {
        Route::middleware('role:dosen,mahasiswa')->group(function () {
            Route::get('/bimbingan', 'index')->name('bimbingan');
            Route::get('/booking/{booking}/file', 'file')->name('booking.file');
        });
        Route::middleware('role:dosen')->group(function () {
            Route::post('/jadwal', 'buka')->name('jadwal.buka');
            Route::delete('/jadwal/{jadwal}', 'hapus')->name('jadwal.hapus');
            Route::patch('/booking/{booking}/putuskan', 'putuskan')->name('booking.putuskan');
            Route::patch('/booking/{booking}/selesai', 'selesai')->name('booking.selesai');
            Route::post('/booking/{booking}/revisi', [\App\Http\Controllers\RevisiController::class, 'simpan'])->name('revisi.simpan');
        });
        Route::middleware('role:mahasiswa')->group(function () {
            Route::post('/jadwal/{jadwal}/booking', 'booking')->name('booking.simpan');
            Route::patch('/booking/{booking}/batal', 'batal')->name('booking.batal');
            Route::get('/kartu', [\App\Http\Controllers\RevisiController::class, 'kartu'])->name('kartu');
        });
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('dosen', DosenController::class)->except('show');
        Route::get('/data-prodi', [\App\Http\Controllers\DataProdiController::class, 'index'])->name('data-prodi.index');
        Route::patch('/data-prodi/{mahasiswa}', [\App\Http\Controllers\DataProdiController::class, 'pilih'])->name('data-prodi.pilih');
        Route::get('/belum-aktif', [\App\Http\Controllers\DataProdiController::class, 'belumAktif'])->name('belum-aktif');
        Route::resource('mahasiswa', MahasiswaController::class)->except('show')->parameters(['mahasiswa' => 'mahasiswa']);
        Route::resource('periode', PeriodeController::class)->except('show');
        Route::resource('prodi', ProdiController::class)->except('show');
        Route::get('/laporan/periode', [PeriodeController::class, 'cetak'])->name('laporan.periode');
        Route::get('/laporan/prodi', [ProdiController::class, 'cetak'])->name('laporan.prodi');
    });
});
