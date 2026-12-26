<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->string('cari')->toString();

        $items = Order::with('user')
            ->whereHas('user', fn ($q) => $q->where('name', 'like', "%{$cari}%"))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('orders.index', compact('items', 'cari'));
    }

    public function create()
    {
        return view('orders.create', [
            'addresses' => Address::with('user')->get(),
            'products' => Product::where('stock', '>', 0)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'address_id' => ['required', 'exists:addresses,id'],
            'items' => ['required', 'array'],
            'items.*.product_id' => ['nullable', 'distinct', 'exists:products,id'],
            'items.*.quantity' => ['nullable', 'required_with:items.*.product_id', 'integer', 'min:1'],
        ]);

        $baris = collect($data['items'])->filter(fn ($b) => ! empty($b['product_id']));

        if ($baris->isEmpty()) {
            throw ValidationException::withMessages(['items' => 'Pilih minimal satu produk.']);
        }

        $order = DB::transaction(function () use ($data, $baris) {
            // pelanggan diambil dari alamat, sehingga alamat pasti milik pelanggan tersebut
            $address = Address::findOrFail($data['address_id']);

            $order = Order::create([
                'user_id' => $address->user_id,
                'address_id' => $address->id,
                'order_date' => today(),
            ]);

            $total = 0;

            foreach ($baris as $b) {
                $product = Product::lockForUpdate()->findOrFail($b['product_id']);

                if ($product->stock < $b['quantity']) {
                    throw ValidationException::withMessages(['items' => "Stok {$product->name} tidak cukup."]);
                }

                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $b['quantity'],
                    'price' => $product->price,
                ]);

                $product->decrement('stock', $b['quantity']);
                $total += $product->price * $b['quantity'];
            }

            $order->update(['total' => $total]);

            return $order;
        });

        return redirect()->route('orders.show', $order)->with('success', 'Pesanan berhasil dibuat.');
    }

    public function show(Order $order)
    {
        $order->load('user', 'address', 'items.product', 'payment');

        return view('orders.show', compact('order'));
    }

    public function pay(Request $request, Order $order)
    {
        $data = $request->validate(['method' => ['required', 'in:Transfer,QRIS,Tunai']]);

        DB::transaction(function () use ($order, $data) {
            $order = Order::lockForUpdate()->findOrFail($order->id);
            abort_unless($order->status === 'baru', 409);

            $order->payment()->create($data + [
                'amount' => $order->total,
                'status' => 'lunas',
                'paid_at' => now(),
            ]);

            $order->update(['status' => 'dibayar']);
        });

        return back()->with('success', 'Pembayaran berhasil dicatat.');
    }

    public function cancel(Order $order)
    {
        DB::transaction(function () use ($order) {
            $order = Order::lockForUpdate()->findOrFail($order->id);
            abort_unless($order->status === 'baru', 409);

            foreach ($order->items as $item) {
                $item->product->increment('stock', $item->quantity);
            }

            $order->update(['status' => 'batal']);
        });

        return back()->with('success', 'Pesanan dibatalkan dan stok dikembalikan.');
    }
}
