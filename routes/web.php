<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\ComplaintReportController;
use App\Http\Controllers\ComplaintResponseController;
use App\Http\Controllers\ComplaintStatusController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\PraktikumController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

// ===== Autentikasi (tamu) =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
    Route::get('/daftar', [RegisterController::class, 'create'])->name('register');
    Route::post('/daftar', [RegisterController::class, 'store'])->name('register.store');
});

// ===== Harus login =====
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::redirect('/dashboard', '/');

    // Pengaduan: admin dan user (dibatasi oleh ComplaintPolicy)
    Route::resource('pengaduan', ComplaintController::class)
        ->parameters(['pengaduan' => 'complaint'])
        ->names('complaints');
    Route::delete('/pengaduan/{complaint}/lampiran/{attachment}', [ComplaintController::class, 'destroyAttachment'])
        ->name('complaints.attachments.destroy');
    Route::post('/pengaduan/{complaint}/tanggapan', [ComplaintResponseController::class, 'store'])
        ->name('complaints.responses.store');
    Route::delete('/pengaduan/{complaint}/tanggapan/{response}', [ComplaintResponseController::class, 'destroy'])
        ->name('complaints.responses.destroy');
    Route::get('/pengaduan/{complaint}/tiket', [ComplaintReportController::class, 'tiket'])
        ->name('complaints.ticket');

    // Khusus admin
    Route::middleware(AdminOnly::class)->group(function () {
        Route::patch('/pengaduan/{complaint}/status', [ComplaintStatusController::class, 'update'])
            ->name('complaints.status.update');
        Route::get('/laporan/pengaduan', [ComplaintReportController::class, 'rekap'])
            ->name('reports.complaints');

        Route::resource('kategori', CategoryController::class)
            ->parameters(['kategori' => 'category'])
            ->except('show')
            ->names('categories');

        Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');
    });
});

// ===== Bawaan template / mahasiswa lain (jangan dihapus) =====
Route::view('/tables', 'tables')->name('tables');
Route::view('/edit', 'edit')->name('edit');

Route::resource('periode', PeriodeController::class);
Route::get('/laporan/periode', [PeriodeController::class, 'cetak'])->name('laporan.periode');

Route::resource('prodi', ProdiController::class)->except('show');
Route::get('/laporan/prodi', [ProdiController::class, 'cetak'])->name('laporan.prodi');

Route::resource('praktikum', PraktikumController::class)->except('show');