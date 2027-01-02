<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Sewa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    private function pengelola(): User
    {
        return User::factory()->create(['role' => 'pengelola']);
    }

    private function setujui(Booking $booking): void
    {
        $this->actingAs($booking->kamar->kos->pemilik)
            ->patch("/booking/{$booking->id}/verifikasi", ['status' => 'disetujui'])
            ->assertSessionHasNoErrors();
    }

    /**
     * @return array<string, mixed>
     */
    private function dataSewa(Booking $booking, int $penghuniId): array
    {
        return [
            'penghuni_id' => $penghuniId,
            'kamar_id' => $booking->kamar_id,
            'periode' => 'bulanan',
            'tanggal_mulai' => today()->toDateString(),
            'tagihan' => [['jenis' => 'sewa', 'periode' => '2026-10', 'jumlah' => 800000, 'jatuh_tempo' => today()->toDateString()]],
        ];
    }

    public function test_penghuni_mengajukan_booking_kamar_kosong(): void
    {
        $user = Penghuni::factory()->create()->user;
        $kamar = Kamar::factory()->create();
        $data = ['kamar_id' => $kamar->id, 'tanggal_masuk_rencana' => today()->toDateString(), 'dp' => 200000];

        $this->actingAs($user)->get('/booking/create')->assertOk()->assertSee($kamar->nomor_kamar);
        $this->post('/booking', $data)->assertRedirect('/booking')->assertSessionHas('success');

        $this->assertDatabaseHas('booking', ['kamar_id' => $kamar->id, 'calon_penghuni_id' => $user->id, 'status' => 'pending']);
        $this->assertSame('kosong', $kamar->refresh()->status);

        $this->post('/booking', $data)->assertSessionHasErrors('kamar_id');
        $this->assertDatabaseCount('booking', 1);
    }

    public function test_booking_tidak_valid_ditolak(): void
    {
        $this->actingAs(Penghuni::factory()->create()->user);
        $terisi = Kamar::factory()->create(['status' => 'terisi']);

        $this->post('/booking', ['kamar_id' => $terisi->id, 'tanggal_masuk_rencana' => today()->toDateString(), 'dp' => 0])
            ->assertSessionHasErrors('kamar_id');
        $this->post('/booking', ['kamar_id' => 999, 'tanggal_masuk_rencana' => today()->subDay()->toDateString(), 'dp' => -1])
            ->assertSessionHasErrors(['kamar_id', 'tanggal_masuk_rencana', 'dp']);

        $this->assertDatabaseEmpty('booking');
    }

    public function test_hanya_penghuni_berprofil_yang_dapat_memesan(): void
    {
        $this->actingAs($this->pengelola())->post('/booking', [])->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'penghuni']))->post('/booking', [])->assertForbidden();
    }

    public function test_persetujuan_memesankan_kamar_dan_menolak_pengajuan_lain(): void
    {
        $booking = Booking::factory()->create();
        $pesaing = Booking::factory()->create(['kamar_id' => $booking->kamar_id]);
        $kamarLain = Booking::factory()->create();

        $this->setujui($booking);

        $this->assertSame('disetujui', $booking->refresh()->status);
        $this->assertSame('dibooking', $booking->kamar->refresh()->status);
        $this->assertSame('ditolak', $pesaing->refresh()->status);
        $this->assertSame('pending', $kamarLain->refresh()->status);

        $this->patch("/booking/{$booking->id}/verifikasi", ['status' => 'ditolak'])->assertSessionHasErrors('status');
    }

    public function test_kamar_yang_sudah_terisi_tidak_dapat_disetujui(): void
    {
        $booking = Booking::factory()->create();
        $booking->kamar->update(['status' => 'terisi']);

        $this->actingAs($this->pengelola())->patch("/booking/{$booking->id}/verifikasi", ['status' => 'disetujui'])->assertSessionHasErrors('status');

        $this->assertSame('pending', $booking->refresh()->status);
    }

    public function test_penolakan_tidak_mengubah_kamar(): void
    {
        $booking = Booking::factory()->create();

        $this->actingAs($this->pengelola())->patch("/booking/{$booking->id}/verifikasi", ['status' => 'ditolak'])->assertSessionHas('success');

        $this->assertSame('ditolak', $booking->refresh()->status);
        $this->assertSame('kosong', $booking->kamar->refresh()->status);
    }

    public function test_pembatalan_mengosongkan_kamar(): void
    {
        $booking = Booking::factory()->create();
        $this->setujui($booking);

        $this->actingAs($booking->calonPenghuni)->patch("/booking/{$booking->id}/batal")->assertSessionHas('success');

        $this->assertSame('batal', $booking->refresh()->status);
        $this->assertSame('kosong', $booking->kamar->refresh()->status);
        $this->patch("/booking/{$booking->id}/batal")->assertSessionHasErrors('status');
    }

    public function test_booking_disetujui_menjadi_sewa_milik_pemesan(): void
    {
        $booking = Booking::factory()->create();
        $this->setujui($booking);
        $pemesan = $booking->calonPenghuni->penghuni;

        $this->get("/sewa/create?booking={$booking->id}")->assertOk()
            ->assertSee("<option value=\"{$pemesan->id}\" selected>", false)
            ->assertSee("<option value=\"{$booking->kamar_id}\" selected>", false);

        $this->post('/sewa', $this->dataSewa($booking, Penghuni::factory()->create()->id))->assertSessionHasErrors('kamar_id');
        $this->post('/sewa', $this->dataSewa($booking, $pemesan->id))->assertSessionHasNoErrors();

        $this->assertSame('terisi', $booking->kamar->refresh()->status);
        $this->assertDatabaseCount('sewa', 1);

        // Booking yang sudah menjadi sewa tidak boleh mengosongkan kamar lagi
        $this->patch("/booking/{$booking->id}/batal")->assertSessionHasErrors('status');
        $this->assertSame('terisi', $booking->kamar->refresh()->status);
    }

    public function test_booking_lama_tidak_membatalkan_booking_baru_di_kamar_yang_sama(): void
    {
        $lama = Booking::factory()->create();
        $this->setujui($lama);
        $this->post('/sewa', $this->dataSewa($lama, $lama->calonPenghuni->penghuni->id))->assertSessionHasNoErrors();
        $this->patch('/sewa/'.Sewa::firstOrFail()->id.'/akhiri', ['status' => 'selesai']);

        $baru = Booking::factory()->create(['kamar_id' => $lama->kamar_id]);
        $this->setujui($baru);

        $this->patch("/booking/{$lama->id}/batal")->assertSessionHasErrors('status');
        $this->assertSame('dibooking', $baru->kamar->refresh()->status);
    }

    public function test_pemilik_dapat_menyewakan_ke_pemesan_yang_pernah_menyewa_di_kos_lain(): void
    {
        $sewaLain = Booking::factory()->create();
        $this->setujui($sewaLain);
        $pemesan = $sewaLain->calonPenghuni->penghuni;
        $this->post('/sewa', $this->dataSewa($sewaLain, $pemesan->id))->assertSessionHasNoErrors();

        $booking = Booking::factory()->create(['calon_penghuni_id' => $pemesan->user_id]);
        $this->setujui($booking);

        $this->post('/sewa', $this->dataSewa($booking, $pemesan->id))->assertSessionHasNoErrors();
        $this->assertDatabaseCount('sewa', 2);
    }

    public function test_booking_orang_lain_tidak_terlihat_dan_tidak_dapat_diubah(): void
    {
        $booking = Booking::factory()->create();
        $penghuniLain = Penghuni::factory()->create()->user;
        $pemilikLain = User::factory()->create(['role' => 'pemilik']);

        foreach ([$penghuniLain, $pemilikLain] as $orangLain) {
            $this->actingAs($orangLain)->get('/booking')->assertOk()->assertDontSee($booking->calonPenghuni->name);
            $this->patch("/booking/{$booking->id}/batal")->assertForbidden();
            $this->patch("/booking/{$booking->id}/verifikasi", ['status' => 'disetujui'])->assertForbidden();
        }

        $this->actingAs($booking->calonPenghuni)->patch("/booking/{$booking->id}/verifikasi", ['status' => 'disetujui'])->assertForbidden();
        $this->get('/booking')->assertOk()->assertSee($booking->calonPenghuni->name);
        $this->assertSame('pending', $booking->refresh()->status);
    }

    public function test_status_dibooking_tidak_dapat_diubah_manual(): void
    {
        $booking = Booking::factory()->create();
        $kamar = $booking->kamar;
        $data = ['tipe_kamar_id' => $kamar->tipe_kamar_id, 'nomor_kamar' => $kamar->nomor_kamar, 'lantai' => 1];

        $this->actingAs($this->pengelola())->put("/kamar/{$kamar->id}", [...$data, 'status' => 'dibooking'])->assertSessionHasErrors('status');

        $this->setujui($booking);
        $this->put("/kamar/{$kamar->id}", [...$data, 'status' => 'kosong'])->assertSessionHasErrors('status');
        $this->put("/kamar/{$kamar->id}", [...$data, 'status' => 'dibooking'])->assertSessionHasNoErrors();
    }
}
