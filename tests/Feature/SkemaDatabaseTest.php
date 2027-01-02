<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Kos;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SkemaDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_mengisi_data_dan_relasi_erd_berfungsi(): void
    {
        $this->seed(DatabaseSeeder::class);

        $kos = Kos::with('kamar.fasilitas', 'tipeKamar', 'pemilik')->firstOrFail();

        $this->assertSame('pemilik', $kos->pemilik->role);
        $this->assertCount(6, $kos->kamar);
        $this->assertCount(2, $kos->tipeKamar);
        $this->assertNotEmpty($kos->kamar->first()->fasilitas);
        $this->assertNotNull(User::where('email', 'penghuni@kos.test')->first()->penghuni);
    }

    public function test_factory_kamar_memakai_kos_dari_tipe_kamar(): void
    {
        $kamar = Kamar::factory()->create();

        $this->assertSame($kamar->tipeKamar->kos_id, $kamar->kos_id);
    }
}
