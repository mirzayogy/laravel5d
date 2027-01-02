<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\KamarController;
use App\Http\Controllers\Api\V1\KosController;
use App\Http\Controllers\Api\V1\TagihanController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login');

    Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {
        Route::get('/me', [AuthController::class, 'me'])->name('me');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::apiResource('tagihan', TagihanController::class)->only('index', 'show')->parameters(['tagihan' => 'tagihan']);
        Route::post('/tagihan/{tagihan}/pembayaran', [TagihanController::class, 'bayar'])->name('tagihan.bayar');

        Route::middleware('role:pemilik,pengelola')->group(function () {
            Route::apiResource('kos', KosController::class)->only('index', 'show')->parameters(['kos' => 'kos']);
            Route::apiResource('kamar', KamarController::class)->parameters(['kamar' => 'kamar']);
        });
    });
});
