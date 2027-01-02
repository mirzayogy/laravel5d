<?php

namespace App\Http\Resources;

use App\Models\Kos;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Kos
 */
class KosResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama_kos' => $this->nama_kos,
            'alamat' => $this->alamat,
            'kota' => $this->kota,
            'jenis' => $this->jenis,
            'peraturan' => $this->peraturan,
            'jumlah_kamar' => $this->whenCounted('kamar'),
        ];
    }
}
