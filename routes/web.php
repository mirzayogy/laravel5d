<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\ReportController;

// Halaman untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    // Maks. 5 percobaan PIN per menit, mencegah tebak-tebakan PIN
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
});

// Halaman yang wajib login
Route::middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('accounts', AccountController::class);
    Route::resource('transactions', TransactionController::class)->except('show');
    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('transfers', TransferController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::get('/anggaran', [BudgetController::class, 'index'])->name('budgets.index');
    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
    Route::view('/saya', 'profile')->name('profile');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
