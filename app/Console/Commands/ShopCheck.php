<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use Illuminate\Console\Command;

class ShopCheck extends Command
{
    protected $signature = 'shop:check';

    protected $description = 'Menampilkan contoh semua relasi Eloquent pada Toko Online Mini';

    public function handle(): int
    {
        $user = User::has('orders')->with(['profile', 'orders'])->first();

        if (! $user) {
            $this->error('Data kosong. Jalankan: php artisan migrate:fresh --seed');

            return self::FAILURE;
        }

        $this->line('');
        $this->info('1. One-to-One: User <-> UserProfile');
        $this->line("   {$user->name} tinggal di {$user->profile->city} (telp {$user->profile->phone})");
        $this->line("   Inverse: profil ini milik {$user->profile->user->name}");

        $this->line('');
        $this->info('2. One-to-Many: Category -> Product');
        $kategori = Category::withCount('products')->with('products')->first();
        $this->line("   Kategori {$kategori->name} memiliki {$kategori->products_count} produk:");
        $this->table(
            ['SKU', 'Produk', 'Harga', 'Stok'],
            $kategori->products->map(fn ($p) => [$p->sku, $p->name, number_format($p->price, 0, ',', '.'), $p->stock])->all()
        );

        $this->info('3. One-to-Many: User -> Order dan Order -> OrderItem');
        $this->line("   {$user->name} memiliki {$user->orders->count()} pesanan:");
        $this->table(
            ['No. Pesanan', 'Status', 'Jumlah Item', 'Total'],
            $user->orders->map(fn (Order $o) => [
                $o->order_number,
                $o->status,
                $o->items()->count(),
                number_format($o->total_amount, 0, ',', '.'),
            ])->all()
        );

        $this->info('4. Many-to-Many dengan data pivot: Order <-> Product (order_items)');
        $order = $user->orders->first()->load('products');
        $this->line("   Pesanan {$order->order_number}:");
        $this->table(
            ['Produk', 'Qty', 'Harga Satuan', 'Subtotal'],
            $order->products->map(fn ($p) => [
                $p->name,
                $p->pivot->quantity,
                number_format($p->pivot->unit_price, 0, ',', '.'),
                number_format($p->pivot->subtotal, 0, ',', '.'),
            ])->all()
        );

        $this->info('5. Has-Many-Through: User -> OrderItem (lewat Order)');
        $items = $user->orderItems;
        $this->line("   Total item dari semua pesanan {$user->name}: {$items->count()} baris, jumlah barang {$items->sum('quantity')}, nilai Rp "
            .number_format($items->sum('subtotal'), 0, ',', '.'));
        $this->line('');

        return self::SUCCESS;
    }
}
