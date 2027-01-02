<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Sewa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PerpanjangSewaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-01-31');
        $this->actingAs(User::factory()->create(['role' => 'pengelola']));
    }

    /**
     * @param  array<string, mixed>  $ubah
     * @return array<string, mixed>
     */
    private function dataSewa(array $ubah = []): array
    {
        return [
            'penghuni_id' => Penghuni::factory()->create()->id,
            'kamar_id' => Kamar::factory()->create()->id,
            'periode' => 'bulanan',
            'perpanjang_otomatis' => 1,
            'tanggal_mulai' => '2026-01-31',
            'tagihan' => [['jenis' => 'sewa', 'periode' => '2026-01', 'jumlah' => 800000, 'jatuh_tempo' => '2026-02-07']],
            ...$ubah,
        ];
    }

    private function buatSewa(array $ubah = []): Sewa
    {
        $this->post('/sewa', $this->dataSewa($ubah))->assertSessionHasNoErrors();

        return Sewa::latest('id')->firstOrFail();
    }

    /**
     * @return list<string>
     */
    private function periodeTagihan(Sewa $sewa): array
    {
        return $sewa->tagihan()->orderBy('id')->pluck('periode')->all();
    }

    public function test_tagihan_tiap_bulan_dibuat_sekali_dan_tanggal_selesai_diundur(): void
    {
        $sewa = $this->buatSewa(['tanggal_selesai' => '2026-02-28']);

        $this->artisan('sewa:perpanjang')->assertSuccessful();
        $this->assertSame(['2026-01'], $this->periodeTagihan($sewa));

        $this->travelTo('2026-03-31');
        $this->artisan('sewa:perpanjang')->assertSuccessful();
        $this->artisan('sewa:perpanjang')->assertSuccessful();

        $this->assertSame(['2026-01', '2026-02', '2026-03'], $this->periodeTagihan($sewa));
        $this->assertSame('2026-04-28', $sewa->refresh()->tanggal_selesai->toDateString());

        $terakhir = $sewa->tagihan()->latest('id')->firstOrFail();
        $this->assertEquals(800000, $terakhir->jumlah);
        $this->assertSame('2026-04-07', $terakhir->jatuh_tempo->toDateString());
        $this->assertSame('belum_bayar', $terakhir->status);
    }

    public function test_tagihan_yang_sudah_dibuat_manual_tidak_digandakan(): void
    {
        $sewa = $this->buatSewa();
        $this->post("/sewa/{$sewa->id}/tagihan", ['jenis' => 'sewa', 'periode' => '2026-02', 'jumlah' => 700000, 'jatuh_tempo' => '2026-03-07'])->assertSessionHasNoErrors();

        $this->travelTo('2026-02-28');
        $this->artisan('sewa:perpanjang');

        $this->assertSame(['2026-01', '2026-02'], $this->periodeTagihan($sewa));
    }

    public function test_sewa_tahunan_ditagih_tiap_tahun(): void
    {
        $sewa = $this->buatSewa(['periode' => 'tahunan']);

        $this->travelTo('2027-01-30');
        $this->artisan('sewa:perpanjang');
        $this->assertSame(['2026-01'], $this->periodeTagihan($sewa));

        $this->travelTo('2027-01-31');
        $this->artisan('sewa:perpanjang');
        $this->assertSame(['2026-01', '2027-01'], $this->periodeTagihan($sewa));
        $this->assertEquals(9600000, $sewa->tagihan()->latest('id')->firstOrFail()->jumlah);
    }

    public function test_sewa_berakhir_atau_tanpa_perpanjangan_tidak_ditagih(): void
    {
        $tanpa = $this->buatSewa(['perpanjang_otomatis' => 0]);
        $berakhir = $this->buatSewa();
        $this->patch("/sewa/{$berakhir->id}/akhiri", ['status' => 'selesai']);

        $this->travelTo('2026-04-30');
        $this->artisan('sewa:perpanjang');

        $this->assertSame(['2026-01'], $this->periodeTagihan($tanpa));
        $this->assertSame(['2026-01'], $this->periodeTagihan($berakhir));
    }

    public function test_sewa_harian_tidak_dapat_diperpanjang_otomatis(): void
    {
        $this->post('/sewa', $this->dataSewa(['periode' => 'harian']))->assertSessionHasErrors('perpanjang_otomatis');
        $this->post('/sewa', $this->dataSewa(['periode' => 'harian', 'perpanjang_otomatis' => 0]))->assertSessionHasNoErrors();
    }
}
