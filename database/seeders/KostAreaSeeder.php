<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\MaintenanceRequest;
use App\Models\Profile;
use App\Models\Property;
use App\Models\Room;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Data contoh: 1 admin, 1 pemilik, 2 kos (putra & putri), 10 kamar, 6 penghuni,
 * booking dalam berbagai status, tagihan, dan 2 laporan kerusakan.
 * Semua akun berkata sandi "password".
 */
class KostAreaSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(FacilitySeeder::class);

        $service = app(BookingService::class);

        // Akun
        User::factory()->create(['name' => 'Admin Kost Area', 'email' => 'admin@kostarea.test', 'role' => 'admin']);
        $owner = User::factory()->create(['name' => 'Pemilik Kost Area', 'email' => 'owner@kostarea.test', 'role' => 'owner']);

        // Dua kos: putra dan putri
        $putra = Property::create([
            'owner_id' => $owner->id,
            'name' => 'Kost Area Putra',
            'address' => 'Jl. A. Yani Km. 34, Banjarbaru',
            'city' => 'Banjarbaru',
            'gender_type' => 'male',
            'description' => 'Kos khusus putra dekat kampus, aman dan nyaman.',
        ]);

        $putri = Property::create([
            'owner_id' => $owner->id,
            'name' => 'Kost Area Putri',
            'address' => 'Jl. Trikora No. 12, Banjarbaru',
            'city' => 'Banjarbaru',
            'gender_type' => 'female',
            'description' => 'Kos khusus putri dengan pengawasan CCTV.',
        ]);

        // Fasilitas kos dan 5 kamar per kos
        $roomFacilities = Facility::where('scope', 'room')->get();
        $propertyFacilities = Facility::where('scope', 'property')->get();

        foreach ([$putra, $putri] as $property) {
            $property->facilities()->sync($propertyFacilities->pluck('id')->all());

            foreach (range(1, 5) as $i) {
                $floor = $i <= 3 ? 1 : 2;

                $room = Room::create([
                    'property_id' => $property->id,
                    'room_number' => $floor.'0'.((($i - 1) % 3) + 1),
                    'floor' => $floor,
                    'size_m2' => $i % 2 ? 9 : 12,
                    'price_per_day' => 70000 + ($floor * 10000),
                    'price_per_month' => 800000 + ($floor * 100000),
                    'status' => ($property->is($putri) && $i === 5) ? 'maintenance' : 'available',
                ]);

                $room->facilities()->sync($roomFacilities->random(3)->pluck('id')->all());
            }
        }

        $room = fn (Property $property, string $number) => Room::where('property_id', $property->id)
            ->where('room_number', $number)->firstOrFail();

        // Penghuni beserta profil
        $tenant = function (string $name, string $email, string $gender, string $job) {
            $user = User::factory()->create(['name' => $name, 'email' => $email, 'role' => 'tenant']);

            Profile::create([
                'user_id' => $user->id,
                'gender' => $gender,
                'phone' => '0812'.fake()->numerify('########'),
                'address' => 'Banjarmasin',
                'occupation' => $job,
                'emergency_contact' => '0813'.fake()->numerify('########'),
            ]);

            return $user;
        };

        $budi = $tenant('Budi Santoso', 'budi@kostarea.test', 'male', 'Mahasiswa');
        $rizky = $tenant('Rizky Pratama', 'rizky@kostarea.test', 'male', 'Karyawan');
        $andi = $tenant('Andi Wijaya', 'andi@kostarea.test', 'male', 'Wiraswasta');
        $siti = $tenant('Siti Aminah', 'siti@kostarea.test', 'female', 'Mahasiswa');
        $dewi = $tenant('Dewi Lestari', 'dewi@kostarea.test', 'female', 'Karyawan');
        $nur = $tenant('Nur Aisyah', 'nur@kostarea.test', 'female', 'Mahasiswa');

        // Lunasi semua tagihan yang sudah jatuh tempo
        $payDue = function (Booking $booking) use ($service, $owner) {
            foreach ($booking->payments()->orderBy('id')->get() as $payment) {
                if ($payment->due_date->lte(today())) {
                    $service->markPaid($payment, $owner, 'transfer');
                }
            }

            return $booking->fresh();
        };

        // 1. Budi: sewa bulanan 3 bulan, semua lunas, sedang aktif
        $booking = $service->create($budi, $room($putra, '101'), 'monthly', today()->subMonths(2), 3);
        $service->checkIn($payDue($booking));

        // 2. Rizky: sewa bulanan 3 bulan, bulan kedua belum dibayar -> terlambat + denda
        $booking = $service->create($rizky, $room($putra, '102'), 'monthly', today()->subMonths(2), 3);
        foreach ($booking->payments()->orderBy('id')->take(2)->get() as $payment) {
            $service->markPaid($payment, $owner, 'transfer');
        }
        $service->checkIn($booking->fresh());

        // 3. Andi: sewa harian 3 hari, sudah check-out
        $booking = $service->create($andi, $room($putra, '103'), 'daily', today()->subDays(10), 3);
        $booking = $service->checkIn($this->pay($service, $booking, $owner, 'cash'));
        $service->checkOut($booking);

        // 4. Siti: booking bulanan menunggu pembayaran (pending)
        $service->create($siti, $room($putri, '101'), 'monthly', today()->addDays(7), 2);

        // 5. Dewi: sewa bulanan 1 bulan lalu diperpanjang 2 bulan
        $booking = $service->create($dewi, $room($putri, '102'), 'monthly', today()->subMonth(), 1);
        $booking = $service->checkIn($payDue($booking));
        $service->extend($booking, 2);

        // 6. Nur: bukti bayar QRIS menunggu verifikasi
        $booking = $service->create($nur, $room($putri, '103'), 'monthly', today(), 2);
        $rent = $booking->payments()->where('type', 'rent')->orderBy('id')->first();
        // Berkas contoh dibuat sungguhan agar tautan "Lihat bukti" bisa dibuka (perlu `php artisan storage:link`)
        Storage::disk('public')->put('proofs/contoh-qris.svg', '<svg xmlns="http://www.w3.org/2000/svg" width="360" height="240" viewBox="0 0 360 240"><rect width="360" height="240" fill="#f4f6f9"/><rect x="10" y="10" width="340" height="220" fill="none" stroke="#6c757d" stroke-dasharray="6"/><text x="180" y="105" font-family="Arial" font-size="22" text-anchor="middle" fill="#343a40">Contoh Bukti Bayar</text><text x="180" y="138" font-family="Arial" font-size="16" text-anchor="middle" fill="#6c757d">QRIS - Data contoh</text></svg>');
        $service->submitProof($rent, 'qris', 'proofs/contoh-qris.svg');

        // Otomatisasi: tandai terlambat dan buat denda
        $service->markOverdue();
        $service->applyLateFees();

        // Dua laporan kerusakan
        MaintenanceRequest::create([
            'room_id' => $room($putra, '101')->id,
            'tenant_id' => $budi->id,
            'title' => 'AC tidak dingin',
            'description' => 'AC menyala tetapi tidak mengeluarkan udara dingin sejak dua hari lalu.',
            'priority' => 'high',
            'status' => 'open',
        ]);

        MaintenanceRequest::create([
            'room_id' => $room($putri, '102')->id,
            'tenant_id' => $dewi->id,
            'title' => 'Pipa kamar mandi bocor',
            'description' => 'Air menetes dari pipa di bawah wastafel.',
            'priority' => 'medium',
            'status' => 'in_progress',
        ]);

        // Foto contoh untuk kos dan kamar
        $this->call(ImageSeeder::class);
    }

    /** Lunasi seluruh tagihan sebuah booking (dipakai untuk sewa harian). */
    private function pay(BookingService $service, Booking $booking, User $by, string $method): Booking
    {
        foreach ($booking->payments as $payment) {
            $service->markPaid($payment, $by, $method);
        }

        return $booking->fresh();
    }
}
