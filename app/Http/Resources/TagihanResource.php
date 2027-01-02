<?php

namespace App\Http\Resources;

use App\Models\Tagihan;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Tagihan
 */
class TagihanResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kode_tagihan' => $this->kode_tagihan,
            'jenis' => $this->jenis,
            'periode' => $this->periode,
            'jumlah' => (float) $this->jumlah,
            'jatuh_tempo' => $this->jatuh_tempo->toDateString(),
            'status' => $this->status,
            'kamar' => new KamarResource($this->sewa->kamar),
            'pembayaran' => PembayaranResource::collection($this->whenLoaded('pembayaran')),
        ];
    }
}
