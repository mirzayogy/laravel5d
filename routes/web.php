<?php

use App\Http\Controllers\BirdController;
use App\Http\Controllers\ContestController;
use App\Http\Controllers\ContestEntryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JudgeController;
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
Route::resource('birds', BirdController::class)->except('show');
Route::resource('judges', JudgeController::class)->except('show');
Route::resource('contests', ContestController::class);
Route::get('/laporan/contests/{contest}', [ContestController::class, 'report'])->name('contests.report');

Route::controller(ContestEntryController::class)->prefix('contests/{contest}/entries')->name('contests.entries.')->group(function () {
    Route::post('/', 'store')->name('store');
    Route::put('/', 'update')->name('update');
    Route::delete('/{bird}', 'destroy')->name('destroy')->scopeBindings();
});

Route::view('/tables', 'tables')->name('tables');
Route::view('/edit', 'edit')->name('edit');

Route::resource('periode', PeriodeController::class);
Route::get('/laporan/periode', [PeriodeController::class, 'cetak'])->name('laporan.periode');

Route::resource('prodi', ProdiController::class)->except('show');
Route::get('/laporan/prodi', [ProdiController::class, 'cetak'])->name('laporan.prodi');

Route::resource('praktikum', PraktikumController::class)->except('show');
