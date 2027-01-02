<?php

namespace App\Http\Resources;

use App\Models\TipeKamar;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin TipeKamar
 */
class TipeKamarResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama_tipe' => $this->nama_tipe,
            'harga_bulanan' => (float) $this->harga_bulanan,
            'harga_harian' => $this->harga_harian === null ? null : (float) $this->harga_harian,
            'deposit' => (float) $this->deposit,
            'luas_m2' => $this->luas_m2,
        ];
    }
}
