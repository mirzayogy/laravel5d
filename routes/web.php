<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BeauticianController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AdminOnly;
use App\Models\Beautician;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Service;
use Illuminate\Support\Facades\Route;

// --- tamu (belum login) ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

// --- harus login (admin dan customer) ---
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::redirect('/', '/dashboard');
    Route::view('/home', 'home')->name('home');

    Route::get('/dashboard', function () {
        $isAdmin = auth()->user()->role === 'admin';

        return view('dashboard', [
            'totalBooking'    => $isAdmin ? Booking::count() : Booking::where('user_id', auth()->id())->count(),
            'totalService'    => Service::count(),
            'totalBeautician' => Beautician::count(),
            'totalCategory'   => Category::count(),
        ]);
    })->name('dashboard');

    Route::resource('bookings', BookingController::class)->except('show');

    // --- khusus admin ---
    Route::middleware(AdminOnly::class)->group(function () {
        Route::view('/tables', 'tables')->name('tables');
        Route::view('/edit', 'edit')->name('edit');

        Route::resource('periode', PeriodeController::class);
        Route::get('/laporan/periode', [PeriodeController::class, 'cetak'])->name('laporan.periode');

        Route::resource('prodi', ProdiController::class)->except('show');
        Route::get('/laporan/prodi', [ProdiController::class, 'cetak'])->name('laporan.prodi');

        Route::resource('categories', CategoryController::class)->except('show');
        Route::resource('services', ServiceController::class)->except('show');
        Route::resource('beauticians', BeauticianController::class)->except('show');
        Route::resource('users', UserController::class)->except('show');
    });
});