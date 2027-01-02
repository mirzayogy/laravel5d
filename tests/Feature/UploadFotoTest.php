<?php

namespace Tests\Feature;

use App\Models\Pembayaran;
use App\Models\Penghuni;
use App\Models\Tagihan;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UploadFotoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);
    }

    private function user(string $nama): User
    {
        return User::where('email', $nama.'@kos.test')->firstOrFail();
    }

    public function test_foto_profil_lama_dihapus_saat_diganti(): void
    {
        $user = $this->user('penghuni');
        $this->actingAs($user);

        $this->put('/profil', ['name' => 'Aisyah', 'foto_profil' => UploadedFile::fake()->image('a.jpg')])->assertSessionHasNoErrors();
        $pertama = $user->refresh()->foto_profil;
        $this->put('/profil', ['name' => 'Aisyah', 'foto_profil' => UploadedFile::fake()->image('b.png')]);

        Storage::disk('local')->assertMissing($pertama);
        Storage::disk('local')->assertExists($user->refresh()->foto_profil);
        $this->get("/berkas/profil/{$user->id}")->assertOk();
        $this->get('/profil')->assertOk()->assertSee('/berkas/profil/');
    }

    public function test_file_bukan_gambar_dan_terlalu_besar_ditolak(): void
    {
        $this->actingAs($this->user('penghuni'));

        $this->put('/profil', ['name' => 'A', 'foto_profil' => UploadedFile::fake()->create('a.pdf', 10, 'application/pdf')])->assertSessionHasErrors('foto_profil');
        $this->put('/profil', ['name' => 'A', 'foto_profil' => UploadedFile::fake()->image('a.jpg')->size(3000)])->assertSessionHasErrors('foto_profil');
    }

    public function test_ganti_password_butuh_password_lama(): void
    {
        $user = $this->user('penghuni');
        $baru = ['name' => 'A', 'password' => 'passwordbaru', 'password_confirmation' => 'passwordbaru'];

        $this->actingAs($user)->put('/profil', $baru)->assertSessionHasErrors('password_lama');
        $this->put('/profil', [...$baru, 'password_lama' => 'password'])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('passwordbaru', $user->refresh()->password));
    }

    public function test_ktp_hanya_dapat_dibuka_yang_berhak(): void
    {
        $penghuni = Penghuni::with('user')->firstOrFail();
        $this->actingAs($this->user('pemilik'))->put("/penghuni/{$penghuni->id}", [
            'name' => $penghuni->user->name, 'email' => $penghuni->user->email, 'no_hp' => '0812', 'nik' => $penghuni->nik,
            'foto_ktp' => UploadedFile::fake()->image('ktp.jpg'),
        ])->assertSessionHasNoErrors();

        $url = "/berkas/ktp/{$penghuni->id}";
        $this->get($url)->assertOk();
        $this->actingAs($penghuni->user)->get($url)->assertOk();
        $this->actingAs($this->user('penghuni2'))->get($url)->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'pemilik']))->get($url)->assertForbidden();
    }

    public function test_penghuni_wajib_melampirkan_bukti_transfer(): void
    {
        $penghuni = $this->user('penghuni');
        $tagihan = Tagihan::untuk($penghuni)->where('status', 'belum_bayar')->firstOrFail();
        $data = ['jumlah_bayar' => $tagihan->jumlah, 'tanggal_bayar' => today()->toDateString(), 'metode' => 'transfer'];

        $this->actingAs($penghuni)->post("/tagihan/{$tagihan->id}/pembayaran", $data)->assertSessionHasErrors('bukti_bayar');
        $this->post("/tagihan/{$tagihan->id}/pembayaran", [...$data, 'bukti_bayar' => UploadedFile::fake()->image('b.jpg')])->assertSessionHasNoErrors();

        $pembayaran = Pembayaran::latest('id')->firstOrFail();
        $this->get("/berkas/bukti/{$pembayaran->id}")->assertOk();
        $this->actingAs($this->user('penghuni2'))->get("/berkas/bukti/{$pembayaran->id}")->assertForbidden();
    }
}
