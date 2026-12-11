<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;
use App\Models\Beautician;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Service;

Route::redirect('/', '/dashboard');
Route::view('/home', 'home')->name('home');

Route::get('/dashboard', function () {
    return view('dashboard', [
        'totalBooking'    => Booking::count(),
        'totalService'    => Service::count(),
        'totalBeautician' => Beautician::count(),
        'totalCategory'   => Category::count(),
    ]);
})->name('dashboard');
Route::view('/tables', 'tables')->name('tables');
Route::view('/edit', 'edit')->name('edit');

Route::resource('periode', PeriodeController::class);
Route::get('/laporan/periode', [PeriodeController::class, 'cetak'])->name('laporan.periode');

Route::resource('prodi', ProdiController::class)->except('show');
Route::get('/laporan/prodi', [ProdiController::class, 'cetak'])->name('laporan.prodi');
Route::resource('categories', CategoryController::class)->except('show');
Route::resource('services', ServiceController::class)->except('show');
Route::resource('beauticians', \App\Http\Controllers\BeauticianController::class)->except('show');

Route::resource('bookings', \App\Http\Controllers\BookingController::class)->except('show');
