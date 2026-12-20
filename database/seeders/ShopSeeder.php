<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ShopSeeder extends Seeder
{
    public function run(): void
    {
        // Kategori dan produk (One-to-Many: Category -> Product)
        $katalog = [
            ['name' => 'Elektronik', 'slug' => 'elektronik', 'description' => 'Perangkat elektronik dan aksesori.', 'products' => [
                ['Headphone Bluetooth', 'ELK-001', 250000, 40],
                ['Power Bank 10000mAh', 'ELK-002', 175000, 60],
                ['Mouse Wireless', 'ELK-003', 95000, 80],
            ]],
            ['name' => 'Fashion', 'slug' => 'fashion', 'description' => 'Pakaian dan aksesori harian.', 'products' => [
                ['Kaos Polos', 'FSH-001', 65000, 100],
                ['Jaket Hoodie', 'FSH-002', 185000, 50],
                ['Topi Baseball', 'FSH-003', 45000, 70],
            ]],
            ['name' => 'Peralatan Rumah', 'slug' => 'peralatan-rumah', 'description' => 'Perlengkapan rumah tangga.', 'products' => [
                ['Botol Minum Stainless', 'RMH-001', 85000, 90],
                ['Lampu Meja LED', 'RMH-002', 120000, 35],
                ['Set Pisau Dapur', 'RMH-003', 150000, 25],
            ]],
        ];

        foreach ($katalog as $data) {
            $kategori = Category::create([
                'name' => $data['name'],
                'slug' => $data['slug'],
                'description' => $data['description'],
            ]);

            foreach ($data['products'] as [$nama, $sku, $harga, $stok]) {
                $kategori->products()->create([
                    'name' => $nama,
                    'sku' => $sku,
                    'price' => $harga,
                    'stock' => $stok,
                ]);
            }
        }

        // Pengguna dan profil (One-to-One: User -> UserProfile)
        $pengguna = [
            ['Budi Santoso', 'budi@example.com', '081234567801', 'Jl. A. Yani Km 5 No. 10', 'Banjarmasin'],
            ['Siti Aminah', 'siti@example.com', '081234567802', 'Jl. Trikora No. 22', 'Banjarbaru'],
            ['Rudi Hartono', 'rudi@example.com', '081234567803', 'Jl. Ahmad Yani No. 7', 'Martapura'],
            ['Dewi Lestari', 'dewi@example.com', '081234567804', 'Jl. Veteran No. 15', 'Banjarmasin'],
        ];

        // Akun admin untuk login (password: password)
        User::create([
            'name' => 'Admin Toko',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $users = [];
        foreach ($pengguna as [$nama, $email, $telepon, $alamat, $kota]) {
            $user = User::create([
                'name' => $nama,
                'email' => $email,
                'password' => Hash::make('password'),
            ]);

            UserProfile::create([
                'user_id' => $user->id,
                'phone' => $telepon,
                'address' => $alamat,
                'city' => $kota,
            ]);

            $users[$email] = $user;
        }

        // Pesanan dan item (One-to-Many dan Many-to-Many dengan data pivot)
        $pesanan = [
            ['budi@example.com', 'ORD-20261201-001', 'completed', '2026-12-01 09:15:00', [['ELK-001', 1], ['ELK-003', 2]]],
            ['budi@example.com', 'ORD-20261205-002', 'shipped', '2026-12-05 14:30:00', [['FSH-001', 3]]],
            ['siti@example.com', 'ORD-20261207-003', 'paid', '2026-12-07 10:00:00', [['RMH-001', 2], ['RMH-002', 1]]],
            ['rudi@example.com', 'ORD-20261210-004', 'pending', '2026-12-10 16:45:00', [['FSH-002', 1], ['FSH-003', 2], ['ELK-002', 1]]],
            ['dewi@example.com', 'ORD-20261212-005', 'completed', '2026-12-12 08:20:00', [['RMH-003', 1]]],
            ['siti@example.com', 'ORD-20261215-006', 'pending', '2026-12-15 19:05:00', [['ELK-002', 2], ['FSH-001', 1]]],
            // Pesanan bulan sebelumnya, agar grafik pendapatan punya beberapa bulan data
            ['budi@example.com', 'ORD-20261015-007', 'completed', '2026-10-15 11:00:00', [['ELK-002', 1], ['FSH-001', 2]]],
            ['dewi@example.com', 'ORD-20261103-008', 'completed', '2026-11-03 13:20:00', [['RMH-002', 2]]],
            ['rudi@example.com', 'ORD-20261118-009', 'shipped', '2026-11-18 09:40:00', [['ELK-001', 1], ['FSH-003', 1]]],
            ['siti@example.com', 'ORD-20261125-010', 'completed', '2026-11-25 15:10:00', [['RMH-001', 3], ['FSH-002', 1]]],
        ];

        foreach ($pesanan as [$email, $nomor, $status, $waktu, $items]) {
            $order = Order::create([
                'user_id' => $users[$email]->id,
                'order_number' => $nomor,
                'status' => $status,
                'total_amount' => 0,
                'ordered_at' => $waktu,
            ]);

            $total = 0;

            foreach ($items as [$sku, $jumlah]) {
                $produk = Product::where('sku', $sku)->firstOrFail();
                $subtotal = $jumlah * $produk->price;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $produk->id,
                    'quantity' => $jumlah,
                    'unit_price' => $produk->price, // harga saat transaksi
                    'subtotal' => $subtotal,
                ]);

                $total += $subtotal;
            }

            $order->update(['total_amount' => $total]);

            // Pembayaran: pesanan yang sudah Paid dan seterusnya punya transfer terverifikasi,
            // satu pesanan Pending punya transfer yang menunggu verifikasi.
            if (in_array($status, ['paid', 'shipped', 'completed'], true)) {
                $order->payments()->create([
                    'method' => 'transfer',
                    'amount' => $total,
                    'status' => 'verified',
                    'note' => 'Data contoh',
                    'paid_at' => $waktu,
                    'verified_at' => $waktu,
                ]);
            } elseif ($nomor === 'ORD-20261210-004') {
                $order->payments()->create([
                    'method' => 'transfer',
                    'amount' => $total,
                    'status' => 'pending',
                    'note' => 'Menunggu verifikasi',
                    'paid_at' => $waktu,
                ]);
            }
        }
    }
}
