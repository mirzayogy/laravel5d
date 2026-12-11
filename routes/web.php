<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\MaintenanceRequestController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\TenantController;
use Illuminate\Support\Facades\Route;

// P04: dashboard dan CRUD lengkap. Login dan pembatasan peran ditambahkan pada P05.

Route::redirect('/', '/dashboard');
Route::get('/dashboard', DashboardController::class)->name('dashboard');

Route::resource('properties', PropertyController::class);
Route::resource('rooms', RoomController::class);
Route::resource('facilities', FacilityController::class);
Route::resource('tenants', TenantController::class);

// Booking: tidak ada edit/hapus (harga tersimpan saat booking), hanya tindakan alur sewa
Route::resource('bookings', BookingController::class)->only(['index', 'create', 'store', 'show']);
Route::post('bookings/{booking}/confirm', [BookingController::class, 'confirm'])->name('bookings.confirm');
Route::post('bookings/{booking}/check-in', [BookingController::class, 'checkIn'])->name('bookings.check-in');
Route::post('bookings/{booking}/check-out', [BookingController::class, 'checkOut'])->name('bookings.check-out');
Route::post('bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
Route::post('bookings/{booking}/extend', [BookingController::class, 'extend'])->name('bookings.extend');

// Pembayaran: daftar, detail, dan tindakan verifikasi
Route::resource('payments', PaymentController::class)->only(['index', 'show']);
Route::post('payments/{payment}/proof', [PaymentController::class, 'proof'])->name('payments.proof');
Route::post('payments/{payment}/verify', [PaymentController::class, 'verify'])->name('payments.verify');
Route::post('payments/{payment}/reject', [PaymentController::class, 'reject'])->name('payments.reject');
Route::post('payments/{payment}/pay', [PaymentController::class, 'pay'])->name('payments.pay');

Route::resource('maintenance-requests', MaintenanceRequestController::class);
Route::post('maintenance-requests/{maintenance_request}/status', [MaintenanceRequestController::class, 'status'])
    ->name('maintenance-requests.status');

// Foto (polimorfik)
Route::post('images/{image}/cover', [ImageController::class, 'cover'])->name('images.cover');
Route::delete('images/{image}', [ImageController::class, 'destroy'])->name('images.destroy');
