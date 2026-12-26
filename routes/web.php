<?php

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
