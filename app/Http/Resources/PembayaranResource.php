<?php

namespace App\Http\Resources;

use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Pembayaran
 */
class PembayaranResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'jumlah_bayar' => (float) $this->jumlah_bayar,
            'tanggal_bayar' => $this->tanggal_bayar->toDateString(),
            'metode' => $this->metode,
            'status_verifikasi' => $this->status_verifikasi,
        ];
    }
}
