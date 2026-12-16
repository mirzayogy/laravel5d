<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Profile;
use App\Models\Rental;
use App\Models\RentalReturn;
use App\Models\Review;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CampSeeder extends Seeder
{
    public function run(): void
    {
        Model::unguarded(function () {
            // Kategori
            $categories = [];
            foreach (['Tenda', 'Tas Carrier', 'Alat Masak', 'Sleeping Bag dan Matras', 'Penerangan'] as $name) {
                $categories[$name] = Category::updateOrCreate(
                    ['slug' => str($name)->slug()->toString()],
                    ['name' => $name]
                );
            }

            // Alat camping: [nama, kategori, stok, harga per hari]
            $equipmentData = [
                ['Tenda Dome 2 Orang', 'Tenda', 5, 50000],
                ['Tenda Dome 4 Orang', 'Tenda', 3, 80000],
                ['Carrier 60L', 'Tas Carrier', 6, 35000],
                ['Kompor Portable', 'Alat Masak', 8, 15000],
                ['Nesting Set', 'Alat Masak', 8, 10000],
                ['Sleeping Bag', 'Sleeping Bag dan Matras', 10, 15000],
                ['Matras Gulung', 'Sleeping Bag dan Matras', 10, 8000],
                ['Headlamp', 'Penerangan', 12, 7000],
            ];
            $equipment = [];
            foreach ($equipmentData as [$name, $category, $stock, $price]) {
                $equipment[$name] = Equipment::updateOrCreate(
                    ['name' => $name],
                    [
                        'category_id' => $categories[$category]->id,
                        'description' => $name . ' untuk kegiatan camping.',
                        'stock' => $stock,
                        'price_per_day' => $price,
                        'condition' => 'good',
                    ]
                );
            }

            // Paket sewa (pivot equipment_package + quantity)
            $hemat = Package::updateOrCreate(['name' => 'Paket Hemat 2 Orang'], ['price_per_day' => 110000]);
            $hemat->equipment()->syncWithoutDetaching([
                $equipment['Tenda Dome 2 Orang']->id => ['quantity' => 1],
                $equipment['Sleeping Bag']->id => ['quantity' => 2],
                $equipment['Kompor Portable']->id => ['quantity' => 1],
            ]);
            $keluarga = Package::updateOrCreate(['name' => 'Paket Keluarga 4 Orang'], ['price_per_day' => 210000]);
            $keluarga->equipment()->syncWithoutDetaching([
                $equipment['Tenda Dome 4 Orang']->id => ['quantity' => 1],
                $equipment['Sleeping Bag']->id => ['quantity' => 4],
                $equipment['Kompor Portable']->id => ['quantity' => 1],
                $equipment['Nesting Set']->id => ['quantity' => 1],
            ]);

            // Pengguna (admin dan penyewa) beserta profil
            $admin = User::updateOrCreate(
                ['email' => 'admin@camp.test'],
                ['name' => 'Admin Camp', 'password' => Hash::make('password'), 'role' => 'admin']
            );
            $siti = User::updateOrCreate(
                ['email' => 'siti@camp.test'],
                ['name' => 'Siti Aisyah', 'password' => Hash::make('password'), 'role' => 'customer']
            );
            $budi = User::updateOrCreate(
                ['email' => 'budi@camp.test'],
                ['name' => 'Budi Santoso', 'password' => Hash::make('password'), 'role' => 'customer']
            );
            Profile::updateOrCreate(['user_id' => $siti->id], [
                'nik' => '6371000000000001', 'phone' => '081200000001',
                'address' => 'Banjarbaru, Kalimantan Selatan',
            ]);
            Profile::updateOrCreate(['user_id' => $budi->id], [
                'nik' => '6371000000000002', 'phone' => '081200000002',
                'address' => 'Banjarmasin, Kalimantan Selatan',
            ]);

            // Transaksi sewa: [kode, user, mulai, selesai, status, item [nama => qty]]
            $rentalData = [
                ['RNT-0001', $siti, '2026-11-10', '2026-11-13', 'returned',
                    ['Tenda Dome 2 Orang' => 1, 'Sleeping Bag' => 2, 'Kompor Portable' => 1]],
                ['RNT-0002', $budi, '2026-12-20', '2026-12-23', 'ongoing',
                    ['Tenda Dome 4 Orang' => 1, 'Carrier 60L' => 2, 'Headlamp' => 3]],
            ];
            $rentals = [];
            foreach ($rentalData as [$code, $user, $start, $end, $status, $items]) {
                $days = max(1, (int) Carbon::parse($start)->diffInDays(Carbon::parse($end)));
                $pivot = [];
                $total = 0;
                foreach ($items as $name => $qty) {
                    $price = $equipment[$name]->price_per_day;
                    $subtotal = $price * $qty * $days;
                    $total += $subtotal;
                    $pivot[$equipment[$name]->id] = [
                        'quantity' => $qty,
                        'price_per_day' => $price,
                        'subtotal' => $subtotal,
                    ];
                }
                $rental = Rental::updateOrCreate(['rental_code' => $code], [
                    'user_id' => $user->id,
                    'start_date' => $start,
                    'end_date' => $end,
                    'total_price' => $total,
                    'status' => $status,
                ]);
                $rental->equipment()->syncWithoutDetaching($pivot);
                $rentals[$code] = $rental;
            }

            // Pembayaran
            Payment::updateOrCreate(['rental_id' => $rentals['RNT-0001']->id, 'type' => 'full'], [
                'amount' => $rentals['RNT-0001']->total_price,
                'method' => 'transfer',
                'paid_at' => '2026-11-10 09:00:00',
            ]);
            Payment::updateOrCreate(['rental_id' => $rentals['RNT-0002']->id, 'type' => 'dp'], [
                'amount' => 100000,
                'method' => 'ewallet',
                'paid_at' => '2026-12-18 14:30:00',
            ]);

            // Pengembalian (rental pertama telat 1 hari)
            RentalReturn::updateOrCreate(['rental_id' => $rentals['RNT-0001']->id], [
                'returned_at' => '2026-11-14',
                'late_days' => 1,
                'late_fee' => 20000,
                'condition_notes' => 'Semua alat kembali dalam kondisi baik.',
            ]);

            // Ulasan (pivot reviews: rating, comment, reviewed_at)
            Review::updateOrCreate(
                ['user_id' => $siti->id, 'equipment_id' => $equipment['Tenda Dome 2 Orang']->id],
                ['rating' => 5, 'comment' => 'Tenda bersih dan mudah dipasang.', 'reviewed_at' => '2026-11-15 10:00:00']
            );
            Review::updateOrCreate(
                ['user_id' => $siti->id, 'equipment_id' => $equipment['Kompor Portable']->id],
                ['rating' => 4, 'comment' => 'Kompor berfungsi baik.', 'reviewed_at' => '2026-11-15 10:05:00']
            );
        });
    }
}
