<?php

namespace Tests\Feature;

use App\Models\Komplain;
use App\Models\NotifikasiPengguna;
use App\Models\PengaturanOutlet;
use App\Models\Transaksi;
use App\Models\Ulasan;
use App\Models\User;
use Database\Seeders\LaundrySeeder;
use Database\Seeders\OutletExperienceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewNotificationAndSettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(LaundrySeeder::class);
    }

    public function test_review_submission_ownership_guard_and_staff_reply(): void
    {
        $budiUser = User::where('email', 'budi@laundryku.test')->firstOrFail();
        $sitiUser = User::where('email', 'siti@laundryku.test')->firstOrFail();
        $kasir = User::where('role', 'kasir')->firstOrFail();

        $budiDiambil = Transaksi::where('status', 'diambil')
            ->whereHas('pelanggan', fn ($q) => $q->where('user_id', $budiUser->id))
            ->firstOrFail();
        $budiSelesai = Transaksi::where('status', 'selesai')
            ->whereHas('pelanggan', fn ($q) => $q->where('user_id', $budiUser->id))
            ->firstOrFail();

        // Other customer blocked
        $this->actingAs($sitiUser)->post(route('ulasan.store'), [
            'transaksi_id' => $budiDiambil->id,
            'rating' => 5,
            'komentar' => 'Mencoba mengulas nota orang lain.',
        ])->assertStatus(403);

        // Non-diambil order blocked
        $this->actingAs($budiUser)->post(route('ulasan.store'), [
            'transaksi_id' => $budiSelesai->id,
            'rating' => 4,
            'komentar' => 'Belum diambil tapi dicoba ulas.',
        ])->assertRedirect()->assertSessionHas('error');

        // Valid review submitted
        $this->actingAs($budiUser)->post(route('ulasan.store'), [
            'transaksi_id' => $budiDiambil->id,
            'rating' => 5,
            'komentar' => 'Pelayanan cepat, wangi, dan lipatan rapi.',
        ])->assertRedirect()->assertSessionHas('success');

        $ulasan = Ulasan::where('transaksi_id', $budiDiambil->id)->firstOrFail();

        // Staff replies and triggers notification + audit log
        $this->actingAs($kasir)->patch(route('ulasan.balas', $ulasan), [
            'balasan_outlet' => 'Terima kasih banyak atas ulasan positifnya.',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertNotNull($ulasan->fresh()->balasan_outlet);
        $this->assertDatabaseHas('notifikasi_penggunas', [
            'user_id' => $budiUser->id,
            'kategori' => 'ulasan',
        ]);
        $this->assertDatabaseHas('aktivitas_logs', [
            'modul' => 'ulasan',
            'aksi' => 'balas',
            'referensi' => $budiDiambil->kode_nota,
        ]);
    }

    public function test_workflow_notifications_and_read_isolation(): void
    {
        $kasir = User::where('role', 'kasir')->firstOrFail();
        $budiUser = User::where('email', 'budi@laundryku.test')->firstOrFail();
        $sitiUser = User::where('email', 'siti@laundryku.test')->firstOrFail();

        $trx = Transaksi::whereHas('pelanggan', fn ($q) => $q->where('user_id', $budiUser->id))
            ->where('status', 'selesai')
            ->firstOrFail();

        // Status update creates notification
        $this->actingAs($kasir)->patch(route('transaksi.status', $trx), [
            'status' => 'diambil',
        ])->assertRedirect();

        $notif = NotifikasiPengguna::where('user_id', $budiUser->id)->where('kategori', 'cucian')->firstOrFail();

        // Claim response creates notification
        $komplain = Komplain::create([
            'transaksi_id' => $trx->id,
            'pelapor_id' => $budiUser->id,
            'kategori' => 'noda',
            'deskripsi' => 'Masih terdapat noda tipis pada kerah kemeja.',
            'status' => 'terbuka',
        ]);

        $this->actingAs($kasir)->patch(route('komplain.tanggapi', $komplain), [
            'status' => 'diproses',
            'solusi' => 'cuci_ulang',
            'tanggapan' => 'Akan kami proses cuci ulang hari ini.',
        ])->assertRedirect();

        $this->assertDatabaseHas('notifikasi_penggunas', [
            'user_id' => $budiUser->id,
            'kategori' => 'komplain',
        ]);

        // Unread count shows on dashboard navbar
        $this->actingAs($budiUser)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('2 belum dibaca', false);

        // Other user cannot mark notification read
        $this->actingAs($sitiUser)->patch(route('notifikasi.baca', $notif))->assertStatus(403);

        // Owner marks single notification read
        $this->actingAs($budiUser)->patch(route('notifikasi.baca', $notif))->assertRedirect();
        $this->assertNotNull($notif->fresh()->dibaca_pada);

        // Mark all read
        $this->actingAs($budiUser)->patch(route('notifikasi.baca-semua'))
            ->assertRedirect()->assertSessionHas('success');
        $this->assertSame(0, $budiUser->notifikasiBelumDibacaCount());
    }

    public function test_admin_outlet_settings_propagate_to_estimator_and_nota_pdf(): void
    {
        $this->seed(OutletExperienceSeeder::class);

        $admin = User::where('role', 'admin')->firstOrFail();
        $kasir = User::where('role', 'kasir')->firstOrFail();
        $pelanggan = User::where('role', 'pelanggan')->firstOrFail();
        $trx = Transaksi::firstOrFail();

        $this->actingAs($kasir)->get(route('pengaturan.edit'))->assertStatus(403);
        $this->actingAs($pelanggan)->get(route('pengaturan.edit'))->assertStatus(403);

        $this->actingAs($admin)->put(route('pengaturan.update'), [
            'nama_outlet' => 'LaundryKu Banjarbaru',
            'tagline' => 'Cepat, Bersih, dan Wangi',
            'kota' => 'Banjarbaru',
            'alamat' => 'Jl. Panglima Batur No. 99',
            'telepon' => '0812-0000-9999',
            'jam_operasional' => 'Setiap Hari 07:30 - 21:00 WITA',
            'biaya_antar_default' => 12000,
            'catatan_nota' => 'Garansi cuci ulang 24 jam.',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertSame('LaundryKu Banjarbaru', PengaturanOutlet::aktif()->nama_outlet);

        $this->get(route('estimasi.index'))
            ->assertOk()
            ->assertSee('LaundryKu Banjarbaru')
            ->assertSee('Rp 12.000');

        $this->get(route('tracking.index'))
            ->assertOk()
            ->assertSee('LaundryKu Banjarbaru')
            ->assertSee('0812-0000-9999');

        $pdf = $this->actingAs($admin)->get(route('transaksi.nota', $trx))->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdf->headers->get('Content-Type'));
    }
}
