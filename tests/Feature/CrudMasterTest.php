<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Kos;
use App\Models\Penghuni;
use App\Models\TipeKamar;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrudMasterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['role' => 'pengelola']));
    }

    public function test_semua_halaman_master_tampil(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/dashboard')->assertOk();

        foreach (['kos' => Kos::first(), 'tipe-kamar' => TipeKamar::first(), 'kamar' => Kamar::first(), 'penghuni' => Penghuni::first()] as $menu => $data) {
            $this->get("/{$menu}")->assertOk()->assertSee('Tambah Data');
            $this->get("/{$menu}/create")->assertOk();
            $this->get("/{$menu}/{$data->id}/edit")->assertOk();
        }
    }

    public function test_kos_dapat_ditambah_diubah_dan_dihapus(): void
    {
        $pemilik = User::factory()->create(['role' => 'pemilik']);
        $data = ['pemilik_id' => $pemilik->id, 'nama_kos' => 'Kos Mawar', 'alamat' => 'Jl. A', 'kota' => 'Banjarbaru', 'jenis' => 'putri'];

        $this->post('/kos', $data)->assertRedirect('/kos')->assertSessionHas('success');
        $kos = Kos::firstOrFail();

        $this->put("/kos/{$kos->id}", [...$data, 'nama_kos' => 'Kos Anggrek'])->assertRedirect('/kos');
        $this->assertDatabaseHas('kos', ['nama_kos' => 'Kos Anggrek']);

        $this->delete("/kos/{$kos->id}")->assertForbidden();
        $this->actingAs($pemilik)->delete("/kos/{$kos->id}")->assertSessionHas('success');
        $this->assertDatabaseEmpty('kos');
    }

    public function test_kos_yang_masih_punya_kamar_tidak_terhapus(): void
    {
        $kamar = Kamar::factory()->create();

        $this->actingAs($kamar->kos->pemilik)->delete("/kos/{$kamar->kos_id}")->assertSessionHas('error');

        $this->assertDatabaseHas('kos', ['id' => $kamar->kos_id]);
    }

    public function test_nomor_kamar_unik_per_kos(): void
    {
        $kamar = Kamar::factory()->create(['nomor_kamar' => 'A01']);
        $data = ['nomor_kamar' => 'A01', 'lantai' => 1, 'status' => 'kosong'];

        $this->post('/kamar', [...$data, 'tipe_kamar_id' => $kamar->tipe_kamar_id])->assertSessionHasErrors('nomor_kamar');

        $tipeLain = TipeKamar::factory()->create();
        $this->post('/kamar', [...$data, 'tipe_kamar_id' => $tipeLain->id])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('kamar', ['nomor_kamar' => 'A01', 'kos_id' => $tipeLain->kos_id]);
    }

    public function test_tambah_penghuni_membuat_akun_login(): void
    {
        $this->post('/penghuni', [
            'name' => 'Ani', 'email' => 'ani@kos.test', 'no_hp' => '0812', 'password' => 'rahasia123', 'nik' => '6372000000000001',
        ])->assertRedirect('/penghuni');

        $this->assertDatabaseHas('users', ['email' => 'ani@kos.test', 'role' => 'penghuni']);
        $this->assertDatabaseHas('penghuni', ['nik' => '6372000000000001']);

        $this->post('/penghuni', ['nik' => '123'])->assertSessionHasErrors(['nik', 'name', 'email', 'password']);
    }
}
