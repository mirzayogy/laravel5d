<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Kamar;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingService
{
    /**
     * Ajukan booking. Kamar belum terkunci sampai staf menyetujuinya.
     *
     * @param  array{kamar_id: int|string, tanggal_masuk_rencana: string, dp: numeric}  $data
     */
    public function buat(array $data, User $user): Booking
    {
        return DB::transaction(function () use ($data, $user) {
            $kamar = Kamar::lockForUpdate()->findOrFail($data['kamar_id']);

            if ($kamar->status !== 'kosong') {
                throw ValidationException::withMessages(['kamar_id' => 'Kamar ini sudah tidak kosong.']);
            }

            if ($kamar->booking()->where('calon_penghuni_id', $user->id)->where('status', 'pending')->exists()) {
                throw ValidationException::withMessages(['kamar_id' => 'Anda sudah mengajukan booking untuk kamar ini.']);
            }

            return $user->booking()->create([...$data, 'status' => 'pending']);
        });
    }

    /**
     * Setujui atau tolak booking. Bila disetujui, kamar dipesankan dan pengajuan lain untuk kamar itu ditolak.
     *
     * @param  'disetujui'|'ditolak'  $status
     */
    public function verifikasi(Booking $booking, string $status): void
    {
        DB::transaction(function () use ($booking, $status) {
            [$booking, $kamar] = $this->kunci($booking);

            if ($booking->status !== 'pending') {
                throw ValidationException::withMessages(['status' => 'Booking ini sudah diproses.']);
            }

            if ($status === 'disetujui') {
                if ($kamar->status !== 'kosong') {
                    throw ValidationException::withMessages(['status' => 'Kamar ini sudah tidak kosong.']);
                }

                $kamar->update(['status' => 'dibooking']);
                $kamar->booking()->where('status', 'pending')->whereKeyNot($booking->id)->update(['status' => 'ditolak']);
            }

            $booking->update(['status' => $status]);
        });
    }

    /**
     * Batalkan booking yang belum menjadi sewa. Kamar yang sudah dipesankan kembali kosong.
     */
    public function batal(Booking $booking): void
    {
        DB::transaction(function () use ($booking) {
            [$booking, $kamar] = $this->kunci($booking);

            if (! $booking->bisaDibatalkan()) {
                throw ValidationException::withMessages(['status' => 'Booking ini tidak dapat dibatalkan.']);
            }

            if ($booking->aktif()) {
                $kamar->update(['status' => 'kosong']);
            }

            $booking->update(['status' => 'batal']);
        });
    }

    /**
     * Kunci kamar lebih dulu, lalu baca ulang booking agar statusnya pasti terbaru.
     *
     * @return array{Booking, Kamar}
     */
    private function kunci(Booking $booking): array
    {
        $kamar = Kamar::lockForUpdate()->findOrFail($booking->kamar_id);
        $booking = Booking::lockForUpdate()->findOrFail($booking->id);

        return [$booking->setRelation('kamar', $kamar), $kamar];
    }
}
