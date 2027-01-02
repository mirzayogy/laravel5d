<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Kos;
use App\Models\Sewa;
use App\Models\Tagihan;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PolicyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_pemilik_lain_tidak_dapat_membuka_data_kos(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'pemilik']));
        $kos = Kos::first();
        $kamar = Kamar::first();
        $sewa = Sewa::with('tagihan.pembayaran', 'penghuni')->first();

        $this->get("/kos/{$kos->id}/edit")->assertForbidden();
        $this->put("/kos/{$kos->id}", [])->assertForbidden();
        $this->delete("/kos/{$kos->id}")->assertForbidden();
        $this->get("/tipe-kamar/{$kamar->tipe_kamar_id}/edit")->assertForbidden();
        $this->delete("/kamar/{$kamar->id}")->assertForbidden();
        $this->get("/penghuni/{$sewa->penghuni_id}/edit")->assertForbidden();
        $this->get("/sewa/{$sewa->id}")->assertForbidden();
        $this->patch("/sewa/{$sewa->id}/akhiri", ['status' => 'selesai'])->assertForbidden();
        $this->post("/sewa/{$sewa->id}/tagihan", [])->assertForbidden();
        $this->patch("/pembayaran/{$sewa->tagihan->first()->pembayaran->first()->id}/verifikasi", ['status' => 'valid'])->assertForbidden();
    }

    public function test_penghuni_hanya_membayar_tagihannya_sendiri(): void
    {
        $penghuni = User::where('email', 'penghuni@kos.test')->first();
        $milikSendiri = Tagihan::untuk($penghuni)->where('status', 'belum_bayar')->first();
        $milikLain = Tagihan::whereNotIn('id', Tagihan::untuk($penghuni)->pluck('id'))->where('status', 'belum_bayar')->first();

        $this->actingAs($penghuni)->post("/tagihan/{$milikLain->id}/pembayaran", [])->assertForbidden();
        $this->actingAs($penghuni)->post("/tagihan/{$milikSendiri->id}/pembayaran", [])->assertSessionHasErrors('jumlah_bayar');
    }
}
