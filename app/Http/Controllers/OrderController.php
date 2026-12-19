<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public const STATUS = ['pending', 'paid', 'shipped', 'completed'];

    public function index(Request $request)
    {
        $status = $request->query('status');

        $semua_pesanan = Order::with('user')
            ->withCount('items')
            ->when(in_array($status, self::STATUS, true), fn ($query) => $query->where('status', $status))
            ->latest('ordered_at')
            ->get();

        $semua_status = self::STATUS;

        return view('pesanan.index', compact('semua_pesanan', 'semua_status', 'status'));
    }

    public function show(Order $order)
    {
        // Many-to-Many dengan data pivot: Order <-> Product lewat order_items
        $order->load(['user.profile', 'products']);

        return view('pesanan.show', compact('order'));
    }
}
