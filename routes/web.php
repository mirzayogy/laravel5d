<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BirdController;
use App\Http\Controllers\ContestController;
use App\Http\Controllers\ContestEntryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JudgeController;
use App\Http\Controllers\OrganizerController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\PraktikumController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\SpeciesController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Admin only. This group comes first so that contests/create is not read as contests/{contest}.
    Route::middleware('level:admin')->group(function () {
        Route::resource('species', SpeciesController::class)->except('show');
        Route::resource('organizers', OrganizerController::class)->except('show');
        Route::resource('judges', JudgeController::class)->except('show');
        Route::resource('contests', ContestController::class)->except(['index', 'show']);
        Route::put('/contests/{contest}/entries', [ContestEntryController::class, 'update'])->name('contests.entries.update');
        Route::resource('users', UserController::class)->except('show');

        // Class samples
        Route::view('/tables', 'tables')->name('tables');
        Route::view('/edit', 'edit')->name('edit');

        Route::resource('periode', PeriodeController::class);
        Route::get('/laporan/periode', [PeriodeController::class, 'cetak'])->name('laporan.periode');

        Route::resource('prodi', ProdiController::class)->except('show');
        Route::get('/laporan/prodi', [ProdiController::class, 'cetak'])->name('laporan.prodi');

        Route::resource('praktikum', PraktikumController::class)->except('show');
    });

    // Admin and bird owner. The controllers limit an owner to their own birds.
    Route::get('/', DashboardController::class);
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('birds', BirdController::class)->except('show');
    Route::resource('contests', ContestController::class)->only(['index', 'show']);
    Route::get('/laporan/contests/{contest}', [ContestController::class, 'report'])->name('contests.report');
    Route::post('/contests/{contest}/entries', [ContestEntryController::class, 'store'])->name('contests.entries.store');
    Route::delete('/contests/{contest}/entries/{bird}', [ContestEntryController::class, 'destroy'])->name('contests.entries.destroy')->scopeBindings();
});
