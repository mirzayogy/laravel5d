<?php

namespace Database\Seeders;

use App\Models\NotifikasiPengguna;
use App\Models\PengaturanOutlet;
use App\Models\Transaksi;
use App\Models\Ulasan;
use App\Models\User;
use Illuminate\Database\Seeder;

class OutletExperienceSeeder extends Seeder
{
    public function run(): void
    {
        if (PengaturanOutlet::doesntExist()) {
            PengaturanOutlet::create([
                'nama_outlet' => 'LaundryKu',
                'tagline' => 'Sistem Manajemen Outlet Laundry',
                'kota' => 'Banjarbaru, Kalimantan Selatan',
                'alamat' => 'Jl. A. Yani KM 36, Banjarbaru',
                'telepon' => '0811-5000-1001',
                'jam_operasional' => 'Senin - Minggu, 08:00 - 20:00 WITA',
                'biaya_antar_default' => 10000,
                'catatan_nota' => 'Terima kasih telah mempercayakan cucian Anda kepada LaundryKu.',
            ]);
        }

        $admin = User::where('role', 'admin')->first();
        $budiUser = User::where('email', 'budi@laundryku.test')->first();

        if (Ulasan::doesntExist()) {
            $diambilOrders = Transaksi::with('pelanggan')
                ->where('status', 'diambil')
                ->latest('tgl_masuk')
                ->limit(2)
                ->get();

            if ($diambilOrders->count() >= 1) {
                $first = $diambilOrders->get(0);
                Ulasan::create([
                    'transaksi_id' => $first->id,
                    'pelanggan_id' => $first->pelanggan_id,
                    'rating' => 5,
                    'komentar' => 'Hasil setrika sangat rapi dan wangi bertahan lama. Pengambilan juga cepat.',
                    'balasan_outlet' => 'Terima kasih atas kepercayaannya. Kami siap melayani pesanan berikutnya.',
                    'dibalas_oleh' => $admin?->id,
                    'dibalas_pada' => now()->subDays(2),
                ]);
            }

            if ($diambilOrders->count() >= 2) {
                $second = $diambilOrders->get(1);
                Ulasan::create([
                    'transaksi_id' => $second->id,
                    'pelanggan_id' => $second->pelanggan_id,
                    'rating' => 4,
                    'komentar' => 'Cucian bersih dan tepat waktu sesuai estimasi. Semoga makin banyak pilihan pewangi.',
                ]);
            }
        }

        if ($budiUser && NotifikasiPengguna::doesntExist()) {
            NotifikasiPengguna::create([
                'user_id' => $budiUser->id,
                'judul' => 'Selamat datang di LaundryKu',
                'pesan' => 'Pantau status cucian, tukar poin member, dan beri ulasan pesanan Anda langsung dari aplikasi.',
                'tautan' => '/poin',
                'kategori' => 'poin',
                'dibaca_pada' => now()->subHours(6),
            ]);

            $selesai = Transaksi::where('status', 'selesai')
                ->whereHas('pelanggan', fn ($q) => $q->where('user_id', $budiUser->id))
                ->first();

            NotifikasiPengguna::create([
                'user_id' => $budiUser->id,
                'judul' => $selesai ? 'Cucian Selesai ' . $selesai->kode_nota : 'Info Layanan LaundryKu',
                'pesan' => $selesai
                    ? 'Pesanan Anda sudah selesai dan siap diambil sesuai slot rak yang tersedia.'
                    : 'Cek jadwal pengambilan dan penawaran paket langganan kuota terbaru kami.',
                'tautan' => $selesai ? '/transaksi/' . $selesai->id : '/langganan',
                'kategori' => 'cucian',
            ]);
        }
    }
}
