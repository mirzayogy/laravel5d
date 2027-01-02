<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Sewa;
use App\Models\Tagihan;
use App\Models\User;
use App\Services\TagihanService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransaksiSewaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['role' => 'pengelola']));
    }

    /**
     * @return array<string, mixed>
     */
    private function dataSewa(): array
    {
        return [
            'penghuni_id' => Penghuni::factory()->create()->id,
            'kamar_id' => Kamar::factory()->create()->id,
            'periode' => 'bulanan',
            'tanggal_mulai' => today()->toDateString(),
            'tagihan' => [
                ['jenis' => 'sewa', 'periode' => '2026-10', 'jumlah' => 800000, 'jatuh_tempo' => today()->addWeek()->toDateString()],
                ['jenis' => 'listrik', 'periode' => '2026-10', 'jumlah' => 100000, 'jatuh_tempo' => today()->addWeek()->toDateString()],
            ],
        ];
    }

    private function buatSewa(): Sewa
    {
        $this->post('/sewa', $this->dataSewa())->assertSessionHasNoErrors();

        return Sewa::latest('id')->firstOrFail();
    }

    public function test_sewa_dan_tagihan_tersimpan_bersama(): void
    {
        $sewa = $this->buatSewa();

        $this->assertEquals(800000, $sewa->harga_sewa);
        $this->assertSame(['TGH-00001-001', 'TGH-00001-002'], $sewa->tagihan->pluck('kode_tagihan')->all());
        $this->assertSame('terisi', $sewa->kamar->status);
        $this->get("/sewa/{$sewa->id}")->assertOk()->assertSee('Rp 900.000');
    }

    public function test_baris_tagihan_salah_membatalkan_semua(): void
    {
        $data = $this->dataSewa();
        $data['tagihan'][1]['jumlah'] = 0;

        $this->post('/sewa', $data)->assertSessionHasErrors('tagihan.1.jumlah');

        $this->assertDatabaseEmpty('sewa');
        $this->assertDatabaseEmpty('tagihan');
    }

    public function test_kamar_terisi_tidak_dapat_disewa_lagi(): void
    {
        $sewa = $this->buatSewa();

        $this->post('/sewa', [...$this->dataSewa(), 'kamar_id' => $sewa->kamar_id])->assertSessionHasErrors('kamar_id');

        $this->assertDatabaseCount('sewa', 1);
    }

    public function test_pembayaran_mengubah_status_tagihan(): void
    {
        $tagihan = $this->buatSewa()->tagihan->first();
        $bayar = ['tanggal_bayar' => today()->toDateString(), 'metode' => 'tunai'];

        $this->post("/tagihan/{$tagihan->id}/pembayaran", [...$bayar, 'jumlah_bayar' => 300000]);
        $this->assertSame('sebagian', $tagihan->refresh()->status);

        $this->post("/tagihan/{$tagihan->id}/pembayaran", [...$bayar, 'jumlah_bayar' => 600000])->assertSessionHasErrors('jumlah_bayar');

        $this->post("/tagihan/{$tagihan->id}/pembayaran", [...$bayar, 'jumlah_bayar' => 500000]);
        $this->assertSame('lunas', $tagihan->refresh()->status);
    }

    public function test_pembayaran_penghuni_menunggu_verifikasi(): void
    {
        $sewa = $this->buatSewa();
        $tagihan = $sewa->tagihan->first();
        $pembayaran = app(TagihanService::class)->bayar($tagihan, [
            'jumlah_bayar' => 800000, 'tanggal_bayar' => today()->toDateString(), 'metode' => 'transfer',
        ], $sewa->penghuni->user);

        $this->assertSame('menunggu', $pembayaran->status_verifikasi);
        $this->assertSame('belum_bayar', $tagihan->refresh()->status);

        $this->patch("/pembayaran/{$pembayaran->id}/verifikasi", ['status' => 'valid'])->assertSessionHas('success');
        $this->assertSame('lunas', $tagihan->refresh()->status);

        $this->patch("/pembayaran/{$pembayaran->id}/verifikasi", ['status' => 'ditolak'])->assertSessionHasErrors('status');
    }

    public function test_mengakhiri_sewa_mengosongkan_kamar(): void
    {
        $sewa = $this->buatSewa();

        $this->patch("/sewa/{$sewa->id}/akhiri", ['status' => 'selesai'])->assertSessionHas('success');

        $this->assertSame('selesai', $sewa->refresh()->status);
        $this->assertSame('kosong', $sewa->kamar->refresh()->status);
    }

    public function test_tagihan_lewat_jatuh_tempo_ditandai_terlambat(): void
    {
        $this->buatSewa();

        $this->travel(8)->days();
        $this->artisan('tagihan:perbarui-status')->assertSuccessful();

        $this->assertSame(2, Tagihan::where('status', 'terlambat')->count());
    }

    public function test_penghuni_hanya_melihat_tagihannya_sendiri(): void
    {
        $this->seed(DatabaseSeeder::class);
        $penghuni = User::where('email', 'penghuni@kos.test')->firstOrFail();
        $tagihanLain = Tagihan::whereHas('sewa', fn ($q) => $q->where('penghuni_id', '!=', $penghuni->penghuni->id))->firstOrFail();

        $this->get('/sewa/create')->assertOk();
        $this->get('/sewa')->assertOk();

        $this->actingAs($penghuni)->get('/tagihan-saya')
            ->assertOk()
            ->assertSee('TGH-00001-')
            ->assertDontSee($tagihanLain->kode_tagihan);
    }
}
