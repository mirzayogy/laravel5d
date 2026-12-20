<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $user = $request->user();

        $semua_pesanan = Order::with('user')
            ->withCount('items')
            ->when(! $user->isAdmin(), fn ($query) => $query->where('user_id', $user->id))
            ->when(in_array($status, Order::STATUS, true), fn ($query) => $query->where('status', $status))
            ->latest('ordered_at')
            ->get();

        $semua_status = Order::STATUS;

        return view('pesanan.index', compact('semua_pesanan', 'semua_status', 'status'));
    }

    public function create()
    {
        $semua_pelanggan = User::where('role', 'pelanggan')->orderBy('name')->get();

        // Produk aktif yang masih ada stok, dikelompokkan per kategori
        $produk_per_kategori = Product::with('category')
            ->where('status', 'aktif')
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get()
            ->groupBy(fn ($produk) => $produk->category->name);

        return view('pesanan.create', compact('semua_pelanggan', 'produk_per_kategori'));
    }

    public function store(Request $request)
    {
        // Pelanggan hanya bisa membuat pesanan atas namanya sendiri
        if (! $request->user()->isAdmin()) {
            $request->merge(['user_id' => $request->user()->id]);
        }

        $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'produk' => ['required', 'array', 'min:1'],
            'produk.*' => ['integer', 'distinct', 'exists:products,id'],
            'jumlah' => ['nullable', 'array'],
            'jumlah.*' => ['nullable', 'integer', 'min:1', 'max:1000'],
        ], [
            'user_id.required' => 'Pelanggan wajib dipilih.',
            'user_id.exists' => 'Pelanggan yang dipilih tidak ditemukan.',
            'produk.required' => 'Pilih minimal satu produk.',
            'produk.min' => 'Pilih minimal satu produk.',
            'jumlah.*.integer' => 'Jumlah harus berupa angka bulat.',
            'jumlah.*.min' => 'Jumlah minimal 1.',
        ]);

        $ids = array_map('intval', $request->input('produk'));
        $jumlah = $request->input('jumlah', []);

        $order = DB::transaction(function () use ($request, $ids, $jumlah) {
            $produk = Product::whereIn('id', $ids)->lockForUpdate()->get()->keyBy('id');

            do {
                $nomor = 'ORD-' . now()->format('Ymd') . '-' . str_pad((string) random_int(1, 999), 3, '0', STR_PAD_LEFT);
            } while (Order::where('order_number', $nomor)->exists());

            $order = Order::create([
                'user_id' => $request->input('user_id'),
                'order_number' => $nomor,
                'status' => 'pending',
                'total_amount' => 0,
                'ordered_at' => now(),
            ]);

            $total = 0;

            foreach ($ids as $id) {
                $item = $produk[$id];
                $qty = max(1, (int) ($jumlah[$id] ?? 1));

                if ($item->status !== 'aktif') {
                    throw ValidationException::withMessages(['produk' => "Produk {$item->name} tidak aktif."]);
                }

                if ($qty > $item->stock) {
                    throw ValidationException::withMessages([
                        'produk' => "Stok {$item->name} tidak cukup (tersedia {$item->stock}).",
                    ]);
                }

                $subtotal = $qty * $item->price;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->id,
                    'quantity' => $qty,
                    'unit_price' => $item->price, // harga saat transaksi
                    'subtotal' => $subtotal,
                ]);

                $item->decrement('stock', $qty);
                $total += $subtotal;
            }

            $order->update(['total_amount' => $total]);

            return $order;
        });

        return redirect()->route('pesanan.show', $order)
            ->with('success', 'Pesanan berhasil dibuat. Silakan catat pembayarannya.');
    }

    public function show(Order $pesanan)
    {
        $this->otorisasi($pesanan);

        $order = $pesanan->load(['user.profile', 'products', 'payments']);

        return view('pesanan.show', compact('order'));
    }

    public function ship(Order $pesanan)
    {
        if ($pesanan->status !== 'paid') {
            return back()->with('error', 'Hanya pesanan berstatus Paid yang bisa dikirim.');
        }

        $pesanan->update(['status' => 'shipped']);

        return back()->with('success', 'Pesanan ditandai sudah dikirim.');
    }

    public function complete(Order $pesanan)
    {
        if ($pesanan->status !== 'shipped') {
            return back()->with('error', 'Hanya pesanan berstatus Shipped yang bisa diselesaikan.');
        }

        $pesanan->update(['status' => 'completed']);

        return back()->with('success', 'Pesanan ditandai selesai.');
    }

    public function cancel(Order $pesanan)
    {
        $this->otorisasi($pesanan);

        // Pelanggan hanya bisa membatalkan pesanan yang belum dibayar
        $boleh = auth()->user()->isAdmin() ? ['pending', 'paid'] : ['pending'];

        if (! in_array($pesanan->status, $boleh, true)) {
            return back()->with('error', 'Pesanan dengan status ini tidak bisa dibatalkan.');
        }

        DB::transaction(function () use ($pesanan) {
            // Kembalikan stok setiap item
            foreach ($pesanan->items as $item) {
                Product::whereKey($item->product_id)->increment('stock', $item->quantity);
            }

            $pesanan->update(['status' => 'cancelled']);
        });

        return back()->with('success', 'Pesanan dibatalkan dan stok dikembalikan.');
    }

    // Admin boleh mengakses semua pesanan, pelanggan hanya pesanannya sendiri
    private function otorisasi(Order $pesanan): void
    {
        $user = auth()->user();

        abort_unless($user->isAdmin() || $pesanan->user_id === $user->id, 403);
    }
}
