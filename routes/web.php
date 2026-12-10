<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\MaintenanceRequestController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\TenantController;
use Illuminate\Support\Facades\Route;

// P03: halaman daftar dan detail (baca saja). CRUD ditambahkan pada P04.

Route::redirect('/', '/properties');

Route::resource('properties', PropertyController::class)->only(['index', 'show']);
Route::resource('rooms', RoomController::class)->only(['index', 'show']);
Route::resource('facilities', FacilityController::class)->only(['index', 'show']);
Route::resource('tenants', TenantController::class)->only(['index', 'show']);
Route::resource('bookings', BookingController::class)->only(['index', 'show']);
Route::resource('payments', PaymentController::class)->only(['index', 'show']);
Route::resource('maintenance-requests', MaintenanceRequestController::class)->only(['index', 'show']);
