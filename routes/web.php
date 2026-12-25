<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrganizerController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\PraktikumController;
use App\Http\Controllers\SpeciesController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class);
Route::get('/dashboard', DashboardController::class)->name('dashboard');

Route::resource('species', SpeciesController::class)->except('show');
Route::resource('organizers', OrganizerController::class)->except('show');

Route::view('/tables', 'tables')->name('tables');
Route::view('/edit', 'edit')->name('edit');

Route::resource('periode', PeriodeController::class);
Route::get('/laporan/periode', [PeriodeController::class, 'cetak'])->name('laporan.periode');

Route::resource('prodi', ProdiController::class)->except('show');
Route::get('/laporan/prodi', [ProdiController::class, 'cetak'])->name('laporan.prodi');

Route::resource('praktikum', PraktikumController::class)->except('show');
