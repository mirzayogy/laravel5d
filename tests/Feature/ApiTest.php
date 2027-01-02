<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Kos;
use App\Models\Tagihan;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    private function masuk(string $email): User
    {
        $user = User::where('email', $email)->firstOrFail();
        Sanctum::actingAs($user);

        return $user;
    }

    public function test_login_memberi_token_dan_logout_mencabutnya(): void
    {
        $this->postJson('/api/v1/login', ['email' => 'pemilik@kos.test', 'password' => 'salah'])->assertUnprocessable();

        $token = $this->postJson('/api/v1/login', ['email' => 'pemilik@kos.test', 'password' => 'password'])->assertOk()->json('token');

        $this->withToken($token)->getJson('/api/v1/me')->assertOk()->assertJsonPath('data.role', 'pemilik');
        $this->withToken($token)->postJson('/api/v1/logout')->assertNoContent();
        $this->assertDatabaseEmpty('personal_access_tokens');
    }

    public function test_tanpa_token_ditolak(): void
    {
        $this->getJson('/api/v1/kamar')->assertUnauthorized();
        $this->getJson('/api/v1/tagihan')->assertUnauthorized();
    }

    public function test_crud_kamar(): void
    {
        $this->masuk('pemilik@kos.test');
        $data = ['tipe_kamar_id' => Kos::first()->tipeKamar->first()->id, 'nomor_kamar' => 'C01', 'lantai' => 3, 'status' => 'kosong'];

        $id = $this->postJson('/api/v1/kamar', $data)->assertCreated()->assertJsonPath('data.nomor_kamar', 'C01')->json('data.id');
        $this->getJson("/api/v1/kamar/{$id}")->assertOk()->assertJsonPath('data.tipe.nama_tipe', 'Standar');
        $this->putJson("/api/v1/kamar/{$id}", [...$data, 'status' => 'maintenance'])->assertOk()->assertJsonPath('data.status', 'maintenance');
        $this->deleteJson("/api/v1/kamar/{$id}")->assertNoContent();

        $this->getJson('/api/v1/kamar?status=terisi')->assertOk()->assertJsonCount(3, 'data');
        $terisi = Kamar::where('status', 'terisi')->first();
        $this->deleteJson("/api/v1/kamar/{$terisi->id}")->assertConflict();
        $this->getJson('/api/v1/kos')->assertOk()->assertJsonPath('data.0.jumlah_kamar', 6);
    }

    public function test_pemilik_lain_tidak_dapat_mengakses_kamar(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => 'pemilik']));
        $kamar = Kamar::first();

        $this->getJson('/api/v1/kamar')->assertOk()->assertJsonCount(0, 'data');
        $this->getJson("/api/v1/kamar/{$kamar->id}")->assertForbidden();
        $this->putJson("/api/v1/kamar/{$kamar->id}", [])->assertForbidden();
        $this->deleteJson("/api/v1/kamar/{$kamar->id}")->assertForbidden();
        $this->getJson("/api/v1/kos/{$kamar->kos_id}")->assertForbidden();
    }

    public function test_penghuni_melihat_dan_membayar_tagihannya(): void
    {
        Storage::fake('local');
        $penghuni = $this->masuk('penghuni@kos.test');
        $tagihan = Tagihan::untuk($penghuni)->where('status', 'belum_bayar')->firstOrFail();
        $tagihanLain = Tagihan::whereNotIn('id', Tagihan::untuk($penghuni)->pluck('id'))->firstOrFail();

        $this->getJson('/api/v1/kamar')->assertForbidden();
        $this->getJson('/api/v1/tagihan?status=belum_bayar')->assertOk()->assertJsonCount(2, 'data');
        $this->getJson("/api/v1/tagihan/{$tagihanLain->id}")->assertForbidden();
        $this->postJson("/api/v1/tagihan/{$tagihan->id}/pembayaran", [
            'jumlah_bayar' => $tagihan->jumlah, 'tanggal_bayar' => today()->toDateString(), 'metode' => 'qris', 'bukti_bayar' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertCreated()->assertJsonPath('data.status_verifikasi', 'menunggu');
    }
}
