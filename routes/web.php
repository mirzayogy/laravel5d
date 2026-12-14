<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Customer\CustomerController;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;

// ===============================
// REGISTER DAN LOGIN
// ===============================

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

// ===============================
// LOGOUT
// ===============================

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ===============================
// HALAMAN ADMIN
// ===============================

Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/', function () {
        $totalProduk = Product::count();
        $totalKategori = Category::count();
        $totalPesanan = Order::count();
        $totalPelanggan = User::where('role', 'customer')->count();

        return view('dashboard', compact(
            'totalProduk',
            'totalKategori',
            'totalPesanan',
            'totalPelanggan'
        ));
    })->name('dashboard');

    Route::resource('admin/categories', CategoryController::class)
        ->names('admin.categories');

    Route::resource('admin/products', ProductController::class)
        ->names('admin.products');

    Route::resource('admin/orders', OrderController::class)
        ->names('admin.orders');

    Route::view('/tables', 'tables')->name('tables');
    Route::view('/edit', 'edit')->name('edit');
    Route::view('/datatables', 'datatables')->name('datatables');
});

// ===============================
// HALAMAN CUSTOMER
// ===============================

Route::middleware(['auth', 'customer'])->group(function () {
    Route::get('/customer', [CustomerController::class, 'index'])
        ->name('customer.home');
});