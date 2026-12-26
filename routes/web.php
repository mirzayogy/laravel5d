<?php

use App\Http\Controllers\AddressController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard', [
        'ringkasan' => [
            'Kategori' => Category::count(),
            'Produk' => Product::count(),
            'Pesanan' => Order::count(),
        ],
    ]);
})->name('dashboard');

Route::resource('categories', CategoryController::class)->except('show');
Route::resource('products', ProductController::class)->except('show');
Route::resource('customers', CustomerController::class)->except('show');
Route::resource('customers.addresses', AddressController::class)->shallow()->only(['index', 'store', 'destroy']);
Route::resource('orders', OrderController::class)->only(['index', 'create', 'store', 'show']);
Route::post('orders/{order}/bayar', [OrderController::class, 'pay'])->name('orders.pay');
Route::post('orders/{order}/batal', [OrderController::class, 'cancel'])->name('orders.cancel');
Route::get('laporan/produk', [ReportController::class, 'products'])->name('reports.products');
Route::get('laporan/pesanan', [ReportController::class, 'orders'])->name('reports.orders');
