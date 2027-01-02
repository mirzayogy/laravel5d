<?php

namespace App\Services;

use App\Models\Pembayaran;
use App\Models\Sewa;
use App\Models\Tagihan;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TagihanService
{
    public function __construct(private BerkasService $berkas) {}

    /**
     * @param  array{jenis: string, periode: string, jumlah: numeric, jatuh_tempo: string}  $data
     */
    public function tambah(Sewa $sewa, array $data): Tagihan
    {
        return DB::transaction(function () use ($sewa, $data) {
            // Kunci sewa agar nomor urut tagihan tidak kembar
            Sewa::lockForUpdate()->findOrFail($sewa->id);
            $urutan = $sewa->tagihan()->count() + 1;

            $tagihan = $sewa->tagihan()->create([
                ...$data,
                'kode_tagihan' => sprintf('TGH-%05d-%03d', $sewa->id, $urutan),
            ]);
            $this->perbaruiStatus($tagihan);

            return $tagihan;
        });
    }

    /**
     * Catat pembayaran. Pembayaran dari staf langsung valid, dari penghuni menunggu verifikasi.
     *
     * @param  array<string, mixed>  $data
     */
    public function bayar(Tagihan $tagihan, array $data, User $user): Pembayaran
    {
        return DB::transaction(function () use ($tagihan, $data, $user) {
            $tagihan = Tagihan::lockForUpdate()->findOrFail($tagihan->id);
            $sisa = $tagihan->sisaBisaDibayar();

            if ((float) $data['jumlah_bayar'] > $sisa) {
                throw ValidationException::withMessages([
                    'jumlah_bayar' => 'Jumlah bayar melebihi sisa tagihan (Rp '.number_format($sisa, 0, ',', '.').').',
                ]);
            }

            if (($data['bukti_bayar'] ?? null) instanceof UploadedFile) {
                $data['bukti_bayar'] = $this->berkas->simpan($data['bukti_bayar'], 'bukti');
            }

            $pembayaran = $tagihan->pembayaran()->create([
                ...$data,
                'status_verifikasi' => $user->isStaf() ? 'valid' : 'menunggu',
                'diverifikasi_oleh' => $user->isStaf() ? $user->id : null,
            ]);
            $this->perbaruiStatus($tagihan);

            return $pembayaran;
        });
    }

    /**
     * @param  'valid'|'ditolak'  $status
     */
    public function verifikasi(Pembayaran $pembayaran, string $status, User $user): void
    {
        DB::transaction(function () use ($pembayaran, $status, $user) {
            $pembayaran = Pembayaran::lockForUpdate()->findOrFail($pembayaran->id);

            if ($pembayaran->status_verifikasi !== 'menunggu') {
                throw ValidationException::withMessages(['status' => 'Pembayaran ini sudah diverifikasi.']);
            }

            $pembayaran->update(['status_verifikasi' => $status, 'diverifikasi_oleh' => $user->id]);
            $this->perbaruiStatus($pembayaran->tagihan);
        });
    }

    /**
     * Hitung ulang status tagihan dari pembayaran yang sudah valid dan jatuh temponya.
     */
    public function perbaruiStatus(Tagihan $tagihan): void
    {
        $dibayar = (float) $tagihan->pembayaran()->where('status_verifikasi', 'valid')->sum('jumlah_bayar');

        $tagihan->update(['status' => match (true) {
            $dibayar >= (float) $tagihan->jumlah => 'lunas',
            $tagihan->jatuh_tempo->lt(today()) => 'terlambat',
            $dibayar > 0 => 'sebagian',
            default => 'belum_bayar',
        }]);
    }
}
