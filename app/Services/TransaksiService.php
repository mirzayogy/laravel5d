<?php

namespace App\Services;

use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Pewangi;
use App\Models\PoinMutasi;
use App\Models\Promo;
use App\Models\Transaksi;
use App\Support\ActivityLogger;
use App\Support\LaundryFormat;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransaksiService
{
    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, array{layanan_id: int, jumlah: float|int|string, catatan?: string|null}>  $items
     * @param  array<string, mixed>|null  $pengantaran
     */
    public function buat(array $data, array $items, int $userId, ?array $pengantaran = null): Transaksi
    {
        return DB::transaction(function () use ($data, $items, $userId, $pengantaran) {
            $pelanggan = Pelanggan::with('kartuMember')->findOrFail($data['pelanggan_id']);
            $pewangi = ! empty($data['pewangi_id']) ? Pewangi::find($data['pewangi_id']) : null;
            $tglMasuk = Carbon::parse($data['tgl_masuk'] ?? today());

            $maxEstimasi = 1;
            $preparedItems = [];
            $itemsTotal = 0.0;

            foreach ($items as $item) {
                $layanan = Layanan::findOrFail($item['layanan_id']);
                $jumlah = (float) $item['jumlah'];
                $hargaSatuan = (float) $layanan->harga;
                $subtotal = round($jumlah * $hargaSatuan, 2);

                $preparedItems[] = [
                    'layanan_id' => $layanan->id,
                    'jumlah' => $jumlah,
                    'harga_satuan' => $hargaSatuan,
                    'subtotal' => $subtotal,
                    'catatan' => $item['catatan'] ?? null,
                ];

                $itemsTotal += $subtotal;
                $maxEstimasi = max($maxEstimasi, (int) $layanan->estimasi_hari);
            }

            $biayaPewangi = (float) ($pewangi?->biaya_tambahan ?? 0);
            $subtotal = $itemsTotal + $biayaPewangi;
            $diskon = round($subtotal * ($pelanggan->diskonAktif() / 100), 2);

            $promo = null;
            $diskonPromo = 0.0;
            $kodePromo = strtoupper(trim((string) ($data['kode_promo'] ?? '')));
            if ($kodePromo !== '') {
                $promo = Promo::where('kode', $kodePromo)->lockForUpdate()->first();
                if (! $promo || ! $promo->isBerlaku($tglMasuk)) {
                    throw ValidationException::withMessages([
                        'kode_promo' => 'Kode promo tidak ditemukan, sudah kedaluwarsa, atau kuota habis.',
                    ]);
                }

                if ($subtotal < (float) $promo->min_transaksi) {
                    throw ValidationException::withMessages([
                        'kode_promo' => 'Subtotal belum memenuhi minimal transaksi promo sebesar Rp ' . number_format((float) $promo->min_transaksi, 0, ',', '.') . '.',
                    ]);
                }

                $diskonPromo = $promo->hitungDiskon(max(0.0, $subtotal - $diskon));
                $promo->increment('terpakai');
            }

            $biayaAntar = $pengantaran ? (float) ($pengantaran['biaya'] ?? 0) : 0.0;
            $totalHarga = max(0.0, $subtotal - $diskon - $diskonPromo + $biayaAntar);

            $transaksi = Transaksi::create([
                'kode_nota' => $this->generateKodeNota($tglMasuk),
                'pelanggan_id' => $pelanggan->id,
                'user_id' => $userId,
                'pewangi_id' => $pewangi?->id,
                'promo_id' => $promo?->id,
                'tgl_masuk' => $tglMasuk->toDateString(),
                'tgl_estimasi_selesai' => $data['tgl_estimasi_selesai']
                    ?? $tglMasuk->copy()->addDays($maxEstimasi)->toDateString(),
                'status' => 'diterima',
                'subtotal' => $subtotal,
                'diskon' => $diskon,
                'diskon_promo' => $diskonPromo,
                'biaya_antar' => $biayaAntar,
                'total_harga' => $totalHarga,
                'catatan' => $data['catatan'] ?? null,
            ]);

            foreach ($preparedItems as $row) {
                $transaksi->detailTransaksis()->create($row);
            }

            if ($pengantaran) {
                $transaksi->pengantaran()->create([
                    'kurir_id' => $pengantaran['kurir_id'] ?? null,
                    'jenis' => $pengantaran['jenis'] ?? 'antar',
                    'alamat_tujuan' => $pengantaran['alamat_tujuan'] ?: ($pelanggan->alamat ?? '-'),
                    'jadwal_antar' => $pengantaran['jadwal_antar'],
                    'status' => 'dijadwalkan',
                    'biaya' => $biayaAntar,
                    'catatan' => $pengantaran['catatan'] ?? null,
                ]);
            }

            if ($pelanggan->kartuMember && $pelanggan->kartuMember->isAktif()) {
                $poinBaru = (int) floor($totalHarga / 10000);
                if ($poinBaru > 0) {
                    $pelanggan->kartuMember->increment('poin', $poinBaru);
                    $kartu = $pelanggan->kartuMember->fresh();
                    PoinMutasi::create([
                        'kartu_member_id' => $kartu->id,
                        'transaksi_id' => $transaksi->id,
                        'user_id' => $userId,
                        'jenis' => 'perolehan',
                        'poin' => $poinBaru,
                        'saldo_setelah' => (int) $kartu->poin,
                        'keterangan' => 'Perolehan poin dari transaksi ' . $transaksi->kode_nota,
                    ]);
                }
            }

            ActivityLogger::catat(
                $userId,
                'transaksi',
                'buat',
                $transaksi->kode_nota,
                'Transaksi dibuat untuk ' . $pelanggan->nama . ' total ' . LaundryFormat::rupiah($totalHarga) . '.'
            );

            return $transaksi->load(['pelanggan.kartuMember', 'kasir', 'pewangi', 'promo', 'detailTransaksis.layanan', 'pengantaran']);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, array{layanan_id: int, jumlah: float|int|string, catatan?: string|null}>  $items
     */
    public function perbarui(Transaksi $transaksi, array $data, array $items): Transaksi
    {
        return DB::transaction(function () use ($transaksi, $data, $items) {
            $transaksi->detailTransaksis()->delete();

            $maxEstimasi = 1;
            foreach ($items as $item) {
                $layanan = Layanan::findOrFail($item['layanan_id']);
                $jumlah = (float) $item['jumlah'];
                $hargaSatuan = (float) $layanan->harga;

                $transaksi->detailTransaksis()->create([
                    'layanan_id' => $layanan->id,
                    'jumlah' => $jumlah,
                    'harga_satuan' => $hargaSatuan,
                    'subtotal' => round($jumlah * $hargaSatuan, 2),
                    'catatan' => $item['catatan'] ?? null,
                ]);

                $maxEstimasi = max($maxEstimasi, (int) $layanan->estimasi_hari);
            }

            $tglMasuk = Carbon::parse($data['tgl_masuk'] ?? $transaksi->tgl_masuk);

            $transaksi->update([
                'pelanggan_id' => $data['pelanggan_id'] ?? $transaksi->pelanggan_id,
                'pewangi_id' => $data['pewangi_id'] ?? null,
                'tgl_masuk' => $tglMasuk->toDateString(),
                'tgl_estimasi_selesai' => $data['tgl_estimasi_selesai']
                    ?? $tglMasuk->copy()->addDays($maxEstimasi)->toDateString(),
                'catatan' => $data['catatan'] ?? null,
            ]);

            $transaksi->refresh()->hitungUlangTotal();

            return $transaksi->load(['pelanggan.kartuMember', 'kasir', 'pewangi', 'promo', 'detailTransaksis.layanan', 'pengantaran']);
        });
    }

    public function generateKodeNota(Carbon $tanggal): string
    {
        $prefix = 'LND-' . $tanggal->format('Ymd') . '-';
        $terakhir = Transaksi::where('kode_nota', 'like', $prefix . '%')
            ->orderByDesc('kode_nota')
            ->value('kode_nota');

        $urut = $terakhir ? ((int) substr($terakhir, -4)) + 1 : 1;

        return $prefix . str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
    }
}
