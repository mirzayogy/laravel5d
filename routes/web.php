<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\ComplaintResponseController;
use App\Http\Controllers\ComplaintStatusController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\PraktikumController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ===== Sistem Pengaduan =====
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::redirect('/dashboard', '/');

Route::resource('pengaduan', ComplaintController::class)
    ->parameters(['pengaduan' => 'complaint'])
    ->names('complaints');
Route::delete('/pengaduan/{complaint}/lampiran/{attachment}', [ComplaintController::class, 'destroyAttachment'])
    ->name('complaints.attachments.destroy');
Route::patch('/pengaduan/{complaint}/status', [ComplaintStatusController::class, 'update'])
    ->name('complaints.status.update');
Route::post('/pengaduan/{complaint}/tanggapan', [ComplaintResponseController::class, 'store'])
    ->name('complaints.responses.store');
Route::delete('/pengaduan/{complaint}/tanggapan/{response}', [ComplaintResponseController::class, 'destroy'])
    ->name('complaints.responses.destroy');

Route::resource('kategori', CategoryController::class)
    ->parameters(['kategori' => 'category'])
    ->except('show')
    ->names('categories');

Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');

// ===== Bawaan template / mahasiswa lain (jangan dihapus) =====
Route::view('/tables', 'tables')->name('tables');
Route::view('/edit', 'edit')->name('edit');

Route::resource('periode', PeriodeController::class);
Route::get('/laporan/periode', [PeriodeController::class, 'cetak'])->name('laporan.periode');

Route::resource('prodi', ProdiController::class)->except('show');
Route::get('/laporan/prodi', [ProdiController::class, 'cetak'])->name('laporan.prodi');

Route::resource('praktikum', PraktikumController::class)->except('show');