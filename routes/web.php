<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\MaintenanceRequestController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\TenantController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

// ---- Tamu ----
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// ---- Harus login ----
Route::middleware('auth')->group(function () {
    Route::redirect('/', '/dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Urutan penting: rute create/edit harus didaftarkan sebelum rute {id} (show).
    // Hanya admin: master data fasilitas dan kelola penghuni
    Route::middleware(RoleMiddleware::class.':admin')->group(function () {
        Route::resource('facilities', FacilityController::class)->except(['index', 'show']);
        Route::resource('tenants', TenantController::class)->except(['index', 'show']);
    });

    // Admin dan pemilik
    Route::middleware(RoleMiddleware::class.':admin,owner')->group(function () {
        Route::resource('properties', PropertyController::class)->except(['index', 'show']);
        Route::resource('rooms', RoomController::class)->except(['index', 'show']);
        Route::resource('facilities', FacilityController::class)->only(['index', 'show']);
        Route::resource('tenants', TenantController::class)->only(['index', 'show']);

        Route::post('bookings/{booking}/confirm', [BookingController::class, 'confirm'])->name('bookings.confirm');
        Route::post('bookings/{booking}/check-in', [BookingController::class, 'checkIn'])->name('bookings.check-in');
        Route::post('bookings/{booking}/check-out', [BookingController::class, 'checkOut'])->name('bookings.check-out');

        Route::post('payments/{payment}/verify', [PaymentController::class, 'verify'])->name('payments.verify');
        Route::post('payments/{payment}/reject', [PaymentController::class, 'reject'])->name('payments.reject');
        Route::post('payments/{payment}/pay', [PaymentController::class, 'pay'])->name('payments.pay');

        Route::post('maintenance-requests/{maintenance_request}/status', [MaintenanceRequestController::class, 'status'])
            ->name('maintenance-requests.status');

        Route::post('images/{image}/cover', [ImageController::class, 'cover'])->name('images.cover');
        Route::delete('images/{image}', [ImageController::class, 'destroy'])->name('images.destroy');

        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/bookings', [ReportController::class, 'bookings'])->name('reports.bookings');
        Route::get('reports/payments', [ReportController::class, 'payments'])->name('reports.payments');
        Route::get('reports/summary', [ReportController::class, 'summary'])->name('reports.summary');
    });

    // Semua peran: lihat kos/kamar, booking, bayar, lapor kerusakan
    Route::resource('properties', PropertyController::class)->only(['index', 'show']);
    Route::resource('rooms', RoomController::class)->only(['index', 'show']);

    Route::resource('bookings', BookingController::class)->only(['index', 'create', 'store', 'show']);
    Route::post('bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::post('bookings/{booking}/extend', [BookingController::class, 'extend'])->name('bookings.extend');

    Route::resource('payments', PaymentController::class)->only(['index', 'show']);
    Route::post('payments/{payment}/proof', [PaymentController::class, 'proof'])->name('payments.proof');

    Route::resource('maintenance-requests', MaintenanceRequestController::class);
});
