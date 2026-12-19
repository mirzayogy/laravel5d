<?php

namespace App\Http\Controllers;

use App\Models\User;

class CustomerController extends Controller
{
    public function index()
    {
        $semua_pelanggan = User::with('profile')
            ->withCount('orders')
            ->withSum('orders as total_belanja', 'total_amount')
            ->orderBy('name')
            ->get();

        return view('pelanggan.index', compact('semua_pelanggan'));
    }
}
