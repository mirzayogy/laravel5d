<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Kamar;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PencarianTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{string, string, string, string}>
     */
    public static function halaman(): array
    {
        return [
            'kos' => ['kos', 'melati', 'Jl. Ahmad Yani', 'Jl. Panglima Batur'],
            'tipe kamar lewat nama kos' => ['tipe-kamar', 'borneo', '<td>Kos Borneo</td>', '<td>Kos Melati</td>'],
            'kamar lewat tipe' => ['kamar', 'vip', 'B05', 'A02'],
            'penghuni lewat nama' => ['penghuni', 'aisyah', 'Aisyah Putri', 'Dewi Lestari'],
            'sewa lewat penghuni' => ['sewa', 'rahmat', 'Rahmat Hidayat', 'Aisyah Putri'],
            'pengguna' => ['user', 'pengelola@', 'Sari Pengelola', 'Dewi Lestari'],
        ];
    }

    #[DataProvider('halaman')]
    public function test_tabel_dapat_dicari(string $menu, string $kata, string $tampil, string $tersembunyi): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::where('email', 'pemilik@kos.test')->firstOrFail());

        $this->get("/{$menu}?cari=".urlencode($kata))->assertOk()->assertSee($tampil, false)->assertDontSee($tersembunyi, false);
        $this->get("/{$menu}?cari=tidakada")->assertOk()->assertSee('Data tidak ditemukan.');
    }

    public function test_pencarian_booking_tidak_membuka_data_orang_lain(): void
    {
        [$milikSendiri, $milikLain] = Booking::factory()->count(2)->create();

        $this->actingAs($milikSendiri->calonPenghuni)->get('/booking?cari=pending')
            ->assertOk()
            ->assertSee($milikSendiri->kamar->nomor_kamar)
            ->assertDontSee($milikLain->kamar->nomor_kamar);
    }

    public function test_kata_kunci_terbawa_ke_halaman_berikutnya(): void
    {
        $kamar = Kamar::factory()->create();
        Kamar::factory()->count(11)->create(['tipe_kamar_id' => $kamar->tipe_kamar_id]);

        $this->actingAs($kamar->kos->pemilik)->get('/kamar?cari=kosong')->assertSee('cari=kosong&amp;page=2', false);
    }
}
